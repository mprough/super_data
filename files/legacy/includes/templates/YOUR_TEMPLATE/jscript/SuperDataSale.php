<?php
// SPDX-License-Identifier: GPL-2.0-only
declare(strict_types=1);
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== false) {
    die('Illegal Access');
}

// Only publish prices corroborated by the active Zen Cart promotion records.
final class SuperDataSale
{
    public static function lookup($db, int $id, float $base, float $actual): array
    {
        if ($actual <= 0 || $actual >= $base) {
            return [];
        }
        $details = $db->Execute("SELECT products_model, master_categories_id FROM " . TABLE_PRODUCTS . " WHERE products_id = $id", 1);
        if ($details->EOF) {
            return [];
        }
        $product = $details->fields;
        $special = $db->Execute("SELECT specials_new_products_price, specials_date_available, expires_date
            FROM " . TABLE_SPECIALS . " WHERE products_id = $id AND status = 1", 1);
        $row = $special->EOF ? [] : $special->fields;
        $sales = [];
        if (strpos((string)($product['products_model'] ?? ''), 'GIFT') !== 0) {
            $category = (int)$product['master_categories_id'];
            $rules = $db->Execute("SELECT sale_date_start, sale_date_end, sale_specials_condition,
                sale_deduction_type, sale_deduction_value FROM " . TABLE_SALEMAKER_SALES . "
                WHERE sale_categories_all LIKE '%,$category,%' AND sale_status = 1
                AND (sale_date_start <= NOW() OR sale_date_start <= '0001-01-01')
                AND (sale_date_end >= NOW() OR sale_date_end <= '0001-01-01')
                AND (sale_pricerange_from <= '$base' OR sale_pricerange_from = 0)
                AND (sale_pricerange_to >= '$base' OR sale_pricerange_to = 0)");
            foreach ($rules as $rule) {
                $sales[] = $rule;
            }
        }
        return self::resolve($base, $actual, $row, $sales, new DateTimeImmutable('now'));
    }

    public static function resolve(float $base, float $actual, array $special, array $rules, DateTimeImmutable $now): array
    {
        if ($actual <= 0 || $actual >= $base) {
            return [];
        }
        $sp = (float)($special['specials_new_products_price'] ?? 0);
        $matches = [];
        foreach ($rules ?: [null] as $rule) {
            $mode = $sp > 0 ? (int)($rule['sale_specials_condition'] ?? 1) : 0;
            $useSale = $rule !== null && $mode !== 1;
            $useSpecial = $sp > 0 && (!$useSale || $mode === 2);
            $price = $useSpecial ? $sp : $base;
            $windows = [];
            if ($useSale) {
                $value = (float)$rule['sale_deduction_value'];
                switch ((int)$rule['sale_deduction_type']) {
                    case 0: $price -= $value; break;
                    case 1: $price -= $price * $value / 100; break;
                    case 2: $price = $value; $useSpecial = false; break;
                    default: continue 2;
                }
                $windows[] = [$rule['sale_date_start'], $rule['sale_date_end']];
            }
            if ($useSpecial) {
                $windows[] = [$special['specials_date_available'], $special['expires_date']];
            }
            if (!$windows || round($price, 4) !== round($actual, 4)) {
                continue;
            }
            $dates = self::window($windows, $now);
            if ($dates !== null) {
                $matches[] = $dates;
            }
        }
        if (!$matches) {
            return [];
        }
        // Equal prices from different promotions do not identify a unique schedule.
        $dates = count(array_unique(array_map('serialize', $matches))) === 1 ? $matches[0] : [];
        return ['regular' => $base, 'dates' => $dates];
    }

    private static function window(array $windows, DateTimeImmutable $now): ?array
    {
        $start = $end = null;
        foreach ($windows as $pair) {
            foreach ($pair as $index => $raw) {
                $day = substr((string)$raw, 0, 10);
                if (in_array($day, ['', '0000-00-00', '0001-01-01'], true)) {
                    continue;
                }
                $date = DateTimeImmutable::createFromFormat('!Y-m-d', $day, $now->getTimezone());
                if (!$date || $date->format('Y-m-d') !== $day) {
                    return null;
                }
                if ($index === 0) {
                    $start = $start === null || $date > $start ? $date : $start;
                } else {
                    $end = $end === null || $date < $end ? $date : $end;
                }
            }
        }
        if (($start && $now < $start) || ($end && $now >= $end)) {
            return null;
        }
        $dates = [];
        if ($start) {
            $dates['validFrom'] = $start->format(DATE_ATOM);
        }
        if ($end) {
            $dates['validThrough'] = $end->modify('-1 second')->format(DATE_ATOM);
        }
        return $dates;
    }

    public static function apply(array $offer, array $sale, float $taxFactor, int $precision, bool $showStart): array
    {
        unset($offer['validFrom']);
        if (!$sale || empty($offer['priceCurrency'])) {
            return $offer;
        }
        $regular = number_format(round($sale['regular'] * $taxFactor, 2), $precision, '.', '');
        if ((float)$regular <= (float)$offer['price'] || (float)$offer['price'] <= 0) {
            return $offer;
        }
        $offer['priceSpecification'] = [
            '@type' => 'UnitPriceSpecification',
            'priceType' => 'https://schema.org/StrikethroughPrice',
            'price' => $regular,
            'priceCurrency' => $offer['priceCurrency'],
        ];
        foreach ($sale['dates'] as $key => $date) {
            if ($key !== 'validFrom' || $showStart) {
                $offer[$key] = $date;
            }
        }
        return $offer;
    }
}
