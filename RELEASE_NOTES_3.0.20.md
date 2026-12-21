# SuperData 3.0.20

## Sale prices and dates

Zen Cart supplies the active Offer price. For a confirmed discount, SuperData marks the regular price as a StrikethroughPrice in a UnitPriceSpecification using the same currency, tax mode and precision. Display both prices on the product page.

Specials and SaleMaker use their scheduled dates. Stacked discounts use the overlapping period. Zen Cart expiration dates are cutoffs, so validThrough is the final second before that date in the store timezone. Open dates and ambiguous schedules are omitted. There is no automatic December 31 expiry.

Offer validFrom controls the start date only. Ordinary offers keep their existing availability or product creation date behavior. Product creation is never substituted for a missing sale start. Free products, call-for-price products and independently priced POSM variants receive no inferred original price. Coupons and cart discounts are excluded.

Zen Cart 2.x uses Modules > Plugin Manager with no manual SQL. Zen Cart 1.5.6 and 1.5.7 use the legacy files and SQL. Both editions include the same sale pricing changes. See README.md for upgrade instructions. Clear cached product pages and compare the visible regular and sale prices with the Product JSON-LD.
