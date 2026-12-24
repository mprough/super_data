# SuperData for Zen Cart

[Super Data Markup in the Zen Cart Plugins Library](https://www.zen-cart.com/plugins/super-data-markup-vb1984) | [Official support thread](https://www.zen-cart.com/threads/207592)

SuperData adds Product and Offer JSON-LD, business details, breadcrumbs, Facebook Open Graph metadata and Twitter Cards to Zen Cart without changing the visible product page.

Current source version: **3.1.2**

Melanie Prough of [PRO-Webs, Inc.](https://pro-webs.net/) created **Super Data Markup** for Zen Cart. The [original release history](https://github.com/mprough/super_data/blob/5de3680b429e8cf72cfe69e922ecac629d056f24/readme.txt#L53-L56) records the first beta on February 3, 2015 and version 1.1.0 on April 9, 2015. Version 3 brings PRO-Webs' original work and the project's subsequent community development together in one maintained package for current and legacy Zen Cart stores.

If an imported product lacks a name in the shopper's language, SuperData skips that product in category markup. Add the missing translation to restore its product markup. Other translated items stay visible.

The [configuration reference](docs/configuration-reference.md) lists every current admin setting, its configuration key, and its installation default.

## What SuperData generates

Depending on the page and enabled settings, SuperData can generate:

- `Organization`, `OnlineBusiness`, or `LocalBusiness`
- `WebSite` and page information
- `BreadcrumbList`
- `Product`, including `countryOfOrigin` when supplied by Google Product Loader
- `Offer` or `AggregateOffer`
- product reviews and aggregate ratings
- `OfferShippingDetails`
- `MerchantReturnPolicy`
- Facebook Open Graph metadata
- Twitter Card metadata

SuperData supports simple products, products priced by attributes, attribute price ranges, and Products' Options' Stock Manager offers.

## Version 3 highlights

- One consistent enhancement path for every supported Offer type
- Scheduled sale dates and regular prices on eligible discounted offers
- `shippingDetails` with destination and delivery timing
- Merchant Center, free-shipping, and exact flat-rate modes
- store-wide `hasMerchantReturnPolicy` on the business without invalid Offer duplication
- configurable `refundType`
- business `image` with automatic logo fallback
- two-decimal Offer prices
- Plugin Manager package for Zen Cart 2.x
- traditional files and SQL installer for legacy Zen Cart
- migration of matching values from former `PLUGIN_SDATA_*` settings
- automated PHP compatibility and required-field checks

## Compatibility

| Package | Zen Cart | PHP | Installation method |
| --- | --- | --- | --- |
| Plugin Manager | 2.0.x, 2.1.x, 2.2.x | 8.0 through 8.6 | Admin > Modules > Plugin Manager |
| Legacy | 1.5.6, 1.5.7, 1.5.8, 1.5.8a | 7.3 through 8.5 | Template files and SQL patch |

The Plugin Manager manifest declares the Zen Cart 2.0, 2.1, and 2.2 families. The legacy edition deliberately avoids PHP 8-only syntax and functions.

Use a PHP version supported by your Zen Cart release. The PHP range covers the family as a whole.

Always test on a development copy first. Back up the store files and database before installing, upgrading, or removing any plugin.

## Package layout

Both editions are v3.1.2. Choose one package for your Zen Cart version. In the combined distribution, enter the matching version folder before following the paths below. Never upload both editions.

For Zen Cart 2.x upgrades, back up the store and database. Upload `files/zc_plugins/SuperData/v3.1.2/` alongside the installed version under `zc_plugins/SuperData/`. Select **Upgrade** in Plugin Manager. Verify saved settings before removing the prior folder.

## Install on Zen Cart 2.x

1. Back up the store files and database.
2. Copy the contents of `files/zc_plugins` into the store's existing `zc_plugins` directory.
3. Sign in to Zen Cart Admin.
4. Open **Modules > Plugin Manager**.
5. Locate **SuperData 3.1.2** and select **Install**.
6. Open **Configuration > SuperData**.
7. Review every store-specific value.
8. Clear any template, page, opcode, or CDN cache.
9. Validate representative products using the checklist below.

The scripted installer creates the configuration group and registers its Admin page. When a former Structured Data installation is detected, matching `PLUGIN_SDATA_*` values are copied into the new `PLUGIN_SUPERDATA_*` settings. The original values are retained for rollback.

If installation reports an existing Structured Data file, SuperData leaves that file untouched. Back it up, rename or remove it, and run the installation again. The installer will not silently delete a customized store file.

## Replace an encapsulated Structured Data installation

Use this order when Structured Data is already installed through Zen Cart Plugin Manager:

1. Back up the store files and database.
2. Open the old Structured Data configuration and disable its storefront output.
3. Do not uninstall Structured Data yet. Its `PLUGIN_SDATA_*` settings must still exist when SuperData is installed.
4. Copy the SuperData `zc_plugins` files into the store and install SuperData through **Modules > Plugin Manager**.
5. Open **Configuration > SuperData** and confirm that the matching old settings were migrated.
6. Review all new SuperData settings and validate representative products.
7. After SuperData is confirmed working, uninstall the old Structured Data plugin through Plugin Manager.
8. Remove the old Structured Data directory from `zc_plugins` only after Plugin Manager confirms the uninstall.
9. Clear any template, page, opcode, or CDN cache.

Do not enable both plugins at the same time. Running both storefront outputs can create duplicate Product, Organization, breadcrumb, Open Graph, and Twitter markup.

Uninstalling the old plugin before installing SuperData can remove the `PLUGIN_SDATA_*` values that SuperData is designed to migrate. SuperData uses its own `PLUGIN_SUPERDATA_*` settings, so uninstalling the old plugin after migration does not remove the new configuration.

## Install on Zen Cart 1.5.6, 1.5.7, 1.5.8 or 1.5.8a

### Storefront files

Copy:

```text
files/legacy/includes/templates/YOUR_TEMPLATE/jscript/jscript_super_data.php
files/legacy/includes/templates/YOUR_TEMPLATE/jscript/SuperDataSale.php
```

to:

```text
includes/templates/ACTUAL_TEMPLATE/jscript/jscript_super_data.php
includes/templates/ACTUAL_TEMPLATE/jscript/SuperDataSale.php
```

Replace `ACTUAL_TEMPLATE` with the active template directory. Do not upload a folder literally named `YOUR_TEMPLATE`.

### Admin file

Copy:

```text
files/legacy/YOUR_ADMIN/includes/extra_datafiles/super_data.php
```

to:

```text
ACTUAL_ADMIN/includes/extra_datafiles/super_data.php
```

Replace `ACTUAL_ADMIN` with the store's renamed Admin directory. Do not upload a folder literally named `YOUR_ADMIN`.

### Database settings

1. Sign in to Zen Cart Admin.
2. Open **Tools > Install SQL Patches**.
3. Paste or upload `files/legacy/sql/install.sql`.
4. Run the patch once.
5. Open **Configuration > SuperData** and review every value.

### Prevent duplicate markup

Remove or rename the former Structured Data storefront output before enabling SuperData. Common names include `jscript_structured_data.php` and `jscript_plugin_structured_data.php`.

Running both plugins can create duplicate Product, Organization, breadcrumb, Open Graph, and Twitter markup.

## Upgrade an existing legacy installation

Upload both storefront files (including SuperDataSale.php) and the admin file. Use Tools > Install SQL Patches for upgrades. Do not run install.sql on an existing store.

- From 3.1.1, run only `files/legacy/sql/upgrade_to_3.1.2.sql`.
- From 3.1.0, run `upgrade_to_3.1.1.sql` and then `upgrade_to_3.1.2.sql`.
- From 3.0.18 or 3.0.20, run `upgrade_to_3.1.0.sql`, `upgrade_to_3.1.1.sql` and then `upgrade_to_3.1.2.sql` from the same directory.

From older releases, upload these three files and apply only the missing patches in order:

1. `files/legacy/sql/upgrade_to_3.0.2.sql`
2. `files/legacy/sql/upgrade_to_3.0.3.sql`
3. `files/legacy/sql/upgrade_to_3.0.5.sql`
4. `files/legacy/sql/upgrade_to_3.0.7.sql`
5. `files/legacy/sql/upgrade_to_3.0.8.sql`
6. `files/legacy/sql/upgrade_to_3.0.9.sql`
7. `files/legacy/sql/upgrade_to_3.0.10.sql`
8. `files/legacy/sql/upgrade_to_3.0.11.sql`
9. `files/legacy/sql/upgrade_to_3.0.12.sql`
10. `files/legacy/sql/upgrade_to_3.0.13.sql`
11. `files/legacy/sql/upgrade_to_3.0.14.sql`
12. `files/legacy/sql/upgrade_to_3.0.15.sql`
13. `files/legacy/sql/upgrade_to_3.0.16.sql`
14. `files/legacy/sql/upgrade_to_3.0.17.sql`
15. `files/legacy/sql/upgrade_to_3.0.18.sql`
16. `files/legacy/sql/upgrade_to_3.0.20.sql`
17. `files/legacy/sql/upgrade_to_3.1.0.sql`
18. `files/legacy/sql/upgrade_to_3.1.1.sql`
19. `files/legacy/sql/upgrade_to_3.1.2.sql`

The upgrade patches add missing settings and refresh Admin instructions without resetting existing values. Back up the database before applying them.

## Essential configuration

SuperData cannot infer the store's legal identity, shipping promises, or return rules. Installation creates the fields; the store owner must enter truthful values.

| Area | Settings to review | Guidance |
| --- | --- | --- |
| Output | Enable SuperData, Schema, Open Graph, Twitter Cards | Disable only output types the store does not use. |
| Business | Organization Type, LocalBusiness Type, Name, Legal Name, Description | Most online-only stores should use `OnlineBusiness`. Use `LocalBusiness` only when representing a physical business location. |
| Images | Business Image, Logo | Use complete HTTPS URLs. If Business Image is blank, Logo supplies the Schema `image`. |
| Address | Street, city, region, postal code, country | Country must be a two-letter ISO code such as `US`, `CA`, or `GB`. |
| Contact | Email, telephone, languages, area served, hours | Use a customer-service number in international format. |
| Products | Currency, product price tax mode, condition, weight, out-of-stock status | Currency must be a three-letter code such as `USD`. Tax mode defaults to `Never`. |
| Offers | validFrom, shippingDetails, rate mode, destination, handling and transit | Follow the shipping guidance below. |
| Returns | Policy, days, method, fee, refund type, applicable country | Applicable Country is required to publish the policy. |
| Custom fields | Google Product Category, GTIN, POSM GTIN, POSM MPN | Enter real database column names only when those optional columns exist. |

## Product price tax mode

SuperData applies one tax rule consistently to Schema Product offers, WebPage product offers, and Open Graph product prices.

| Mode | Published product price |
| --- | --- |
| `Never` | Zen Cart's product price without tax. This is the default. |
| `Always` | Product price plus the tax rate Zen Cart resolves for the current visitor. |
| `LoggedInTaxZone` | Product price plus tax only when the customer is logged in. Zen Cart resolves the rate from that customer's country and zone, so no state or tax percentage is hard-coded. |

If `LoggedInTaxZone` is selected and Zen Cart finds no applicable tax rate for the logged-in customer's address, the published price remains tax-free.

## Shipping configuration

### Offer shippingDetails

Keep **Offer shippingDetails** enabled when shipping information should appear in product Offers. SuperData publishes the destination and delivery timing with `OfferShippingDetails` and `ShippingDeliveryTime`.

This setting does not request a checkout quote. It publishes the shipping rule configured by the store owner inside SuperData.

### Shipping rate mode

| Mode | Published output | Correct use |
| --- | --- | --- |
| `RateTables` | Up to five destination rate tables | Shipping varies by destination, product weight, displayed price, or number of items. |
| `Free` | Destination, delivery times, and a `0.00` rate | Shipping is genuinely free for every product and destination represented by the rule. |
| `FlatRate` | Destination, delivery times, and the exact configured charge | The same exact charge applies to every covered product for that destination. |

Do not enter an average, estimate, or preferred marketing amount as a flat rate. Structured data must agree with the price a shopper would actually encounter.

Enter `6.50` for a $6.50 rate. SuperData also tolerates a leading currency symbol, such as `$6.50`, and removes thousands separators, but storing the plain decimal amount is recommended. The mode must still be set to `FlatRate`; entering an amount by itself does not activate flat-rate output.

### Shipping rate tables

Each of the five rate tables independently supports three Google Merchant Center-style calculation methods:

- **weight:** compares the product's shipping weight with the configured tiers.
- **price:** compares the product's displayed offer price with the configured tiers.
- **item:** calculates the rate for one product because the markup describes the product-page Offer, not a completed cart.

Each table has its own destination country, optional state or region codes, rate type, tiers, and handling charge. Enter inclusive upper-limit:rate pairs separated by commas. For example, `1:5.95,3:7.95,5:9.95,*:12.95` charges 5.95 through 1 unit, 7.95 through 3 units, 9.95 through 5 units, and 12.95 above 5.

The optional Zone Table handling charge is added after the tier is selected. Keep these manual tiers synchronized with the store's actual shipping charges. If no tier covers the product and no wildcard is present, SuperData retains the destination and delivery timing in `shippingDetails` but omits only `shippingRate` instead of publishing an inaccurate amount.

### Shipping timing

- **Destination country:** two-letter ISO country code.
- **Handling minimum/maximum:** normal business days before shipment.
- **Transit minimum/maximum:** normal business days after shipment.

Minimum values must not exceed the corresponding maximum values.

## Sale prices and dates

Zen Cart supplies the active Offer price. For a confirmed discount, SuperData marks the regular price as a StrikethroughPrice in a UnitPriceSpecification using the same currency, tax mode and precision. Display both prices on the product page.

Specials and SaleMaker use their scheduled dates. Stacked discounts use the overlapping period. Zen Cart expiration dates are cutoffs, so validThrough is the final second before that date in the store timezone. Open dates and ambiguous schedules are omitted. There is no automatic December 31 expiry.

Offer validFrom controls the start date only. Ordinary offers keep their existing availability or product creation date behavior. Product creation is never substituted for a missing sale start. Free products, call-for-price products and independently priced POSM variants receive no inferred original price. Coupons and cart discounts are excluded.

## Return policy configuration

SuperData adds the store-wide `hasMerchantReturnPolicy` to the business when **Returns - Applicable Country** contains at least one country code. It does not duplicate that policy under every Offer; Google's offer-level return-policy support is more limited and is intended for product-specific exceptions.

| Setting | Meaning |
| --- | --- |
| Returns - Policy | Finite, unlimited, or not permitted |
| Returns - Days | Return window when the policy is finite |
| Returns - Methods | Mail, store, or kiosk |
| Returns - Type | Free returns or the applicable return fee type |
| Returns - Refund Type | Full refund, store credit, or same-product exchange |
| Returns - Applicable Country | Country where the policy applies; required to publish it |
| Returns - Return Destination Country | Optional country to which returns must be sent |

`FullRefund`, `StoreCreditRefund`, and `ExchangeRefund` map to their corresponding Schema.org refund types. Return Destination Country is optional and no longer controls whether the policy appears.

Choose **ReturnFeesCustomerResponsibility** when the customer arranges and pays the carrier for return shipping. A **Returns - Fee** of `0` means the store charges no separate return or restocking fee; it does not mean return shipping is free. Google requires SuperData to omit `returnShippingFeesAmount` for this policy.

Choose **ReturnShippingFees** only when the store charges the customer a known, non-zero return-shipping amount. SuperData then publishes `returnShippingFeesAmount`; enter `6.50` for $6.50. A leading currency symbol and thousands separators are tolerated, but the plain decimal value is recommended. Choose **FreeReturn** only when the customer pays nothing to return the product.

## Optional product fields

Zen Cart does not provide every Google product field as a core database column. SuperData checks configured columns before using them.

Common defaults are:

- Google Product Category: `products_google_product_category`
- GTIN: `products_gtin`
- POSM GTIN: `pos_gtin`
- POSM MPN: `pos_mpn`

SuperData does not automatically create these product columns. Entering a nonexistent column name does not install it.

## Stores with Google Product Search Feeder or Google Merchant Center Feeder

SuperData and a Google product-feed plugin perform different jobs and can normally run together:

- The feeder creates an XML or TXT product feed submitted to Google Merchant Center.
- SuperData places JSON-LD and social metadata in the storefront page source.

Installing SuperData does **not** require uninstalling Google Product Search Feeder II, Red Headed Stepchild/Reimagined GPF, or another working Merchant Center feeder. SuperData does not replace feed generation, scheduled feed jobs, feed files, Merchant Center submissions, or the feeder's Admin tools.

### Before installing SuperData

1. Back up the complete store database and files.
2. Record the installed feeder and its version.
3. Record the configured Google Product Category and GTIN column names.
4. Confirm whether `products_google_product_category`, `products_gtin`, or another custom products-table column already exists.
5. Generate and save one known-good feed before changing anything.
6. Do not uninstall or delete the feeder merely because SuperData is being installed.

### Shared product columns

SuperData can read fields installed or populated by a feeder. It does not take ownership of those columns, alter their definitions, or delete their product data.

| Existing feeder data | SuperData setting | Action |
| --- | --- | --- |
| `products_google_product_category` | Custom Product Field - Google Product Category | Leave the SuperData default when this is the feeder's active category column. |
| Another Google category column | Custom Product Field - Google Product Category | Enter the exact existing column name. Do not install a duplicate column. |
| `products_gtin` | Custom Product Field - GTIN | Leave the default when this is the store's GTIN column. |
| Another GTIN column | Custom Product Field - GTIN | Enter the exact existing column name. |
| `products_mpn` | Product MPN | SuperData uses this existing field when present in the product data. |
| Feeder-only fields such as material, age group, color, gender, or custom labels | No matching SuperData setting required | Leave them in place for the feeder. SuperData does not remove them. |

If the configured SuperData column does not exist, SuperData skips it safely. That does not mean the feeder column should be removed; it means the SuperData field name must be corrected.

### What may need to be removed

Remove or disable only code that also generates storefront structured data, Open Graph tags, or Twitter Cards. A normal Google feed generator does not conflict with SuperData merely because both use product data.

Potential conflicts include old storefront files named like:

```text
includes/templates/YOUR_TEMPLATE/jscript/jscript_structured_data.php
includes/templates/YOUR_TEMPLATE/jscript/jscript_plugin_structured_data.php
```

Back up a conflicting file before renaming or removing it. The modern SuperData installer reports known conflicting Structured Data files and stops; it does not silently delete them.

Do **not** remove these solely to install SuperData:

- feeder catalog generator classes
- feeder Admin pages or language files
- feed output directories or cron jobs still in use
- `products_google_product_category`, `products_gtin`, or other populated product columns
- Google Merchant Center shipping configuration

### If the feeder was uninstalled previously

An earlier feeder may have left useful product columns and data behind. This is normal and often intentional.

1. Inspect the products table or former feeder documentation to identify the columns.
2. Point SuperData to useful existing Google category and GTIN columns.
3. Leave unrelated feeder columns in place unless there is a separate, deliberate database-cleanup plan.
4. Never drop a product column without a verified database backup and confirmation that no installed code uses it.

### If the feeder is being removed intentionally

Follow that feeder's own uninstall instructions separately. First disable its cron job and Merchant Center fetch schedule, then remove its files and configuration as directed by its documentation.

Do not automatically drop optional or custom product columns. The current Reimagined GPF intentionally leaves those columns and data intact during uninstall because automatic removal could destroy product information.

After removal, validate SuperData on a product containing Google category, GTIN, and MPN data. Confirm Merchant Center still receives products through the replacement feed method; SuperData JSON-LD is not a substitute for a Merchant Center product feed.

## Always Free Shipping addressed in 3.0.10

Version 3.0.10 recognizes Zen Cart's per-product Always Free Shipping flag. Applicable shipping destinations and delivery timing remain published, while each configured destination receives an exact `0.00` shipping rate instead of a rate-table or flat-rate charge.

## Product weight precision addressed in 3.0.15

Version 3.0.15 formats Product and attribute `QuantitativeValue` weights as compact decimal strings before JSON encoding. This prevents server precision settings from expanding a stored value such as `0.4000` into a long binary floating point representation. Shipping calculations and stored product weights are unchanged.

## Product country of origin added in 3.0.16

Version 3.0.16 adds Schema.org `countryOfOrigin` to Product JSON-LD. When Google Product Loader is installed, SuperData uses its `gpsf_get_product_country_of_origin()` helper so the product override and store default entered for the feed are also used by the structured data. No duplicate country entry is required.

The shared product field is `products_country_of_origin`. If the Google Product Loader helper is unavailable, SuperData safely checks the same field and the same `GPSF_DEFAULT_COUNTRY_OF_ORIGIN` fallback. The property is omitted when neither value is configured.

Version 3.0.17 makes this feature independent. Without Google Product Loader, SuperData installs the shared field, adds a per-product country selector, and provides **Default Product Country of Origin** under **Configuration > SuperData**. When Google Product Loader is installed, its product editor and default take precedence. SuperData marks its own default as managed by Google Product Loader instead of presenting a second editable country value.

## Priced-by-attributes offers and availability dates addressed in 3.0.14

Version 3.0.14 uses Zen Cart's complete calculated “Starting at” price for products priced by attributes instead of treating individual attribute components as independently purchasable offers. POSM single-option variants use Zen Cart's complete calculated variant price and follow the configured product-price tax mode. Backorder and preorder dates now use Schema.org's recognized `availabilityStarts` property and are published only when the applicable product or variant is out of stock.

## Product price tax handling addressed in 3.0.12 and 3.0.13

Version 3.0.12 corrects product prices that previously received Zen Cart's tax rate unconditionally. The new Product price tax mode defaults to `Never`, and optionally supports `Always` or `LoggedInTaxZone` without hard-coding a store location, customer location, or tax percentage. Version 3.0.13 casts Zen Cart's numeric product-price string to a float before rounding, preventing a PHP 8 `TypeError` when tax is excluded.

## Configuration layout addressed in 3.0.9

Version 3.0.9 corrects overlapping configuration sort orders so all five shipping zones remain together and each zone consistently displays rate type, country, regions, rates, and handling charge. Product condition, default weight, and out-of-stock settings now follow the complete shipping section.

## Offer consistency and price precision addressed in 3.0.8

Version 3.0.8 retains `shippingDetails` for every applicable Offer, including out-of-stock products and products that fall outside the configured rate tiers. When a rate cannot be calculated truthfully, only `shippingRate` is omitted. Product Offer prices, low prices, and high prices are normalized to the configured number of decimal places before JSON encoding.

On Zen Cart 2.2.2 and 2.2.3, SuperData excludes unchanged fields from the Configuration page's Save All request. This preserves the native Save All behavior while avoiding the duplicated, oversized POST generated when a large configuration group submits both every current value and every original value.

## Shipping rates addressed in 3.0.7

Version 3.0.7 removes Merchant Center as an on-page shipping rate mode. SuperData now supports Free, FlatRate, and five Merchant Center-style RateTables using price, weight, or item tiers. It also displays the installed SuperData version on the configuration page.

## Google fields addressed in 3.0.6

Version 3.0.6 removes the store-wide return policy from individual Offers while preserving it on the business. This prevents Google from requiring offer-level fields that do not apply when the customer arranges and pays for return postage.

Every supported Offer path uses the same enhancement logic. The following recommendations are addressed when their related settings are configured:

- Missing field `validFrom` in `offers`
- Missing field `shippingDetails` in `offers`
- Store-wide `hasMerchantReturnPolicy` incorrectly duplicated in `offers`
- Missing field `refundType`
- Missing business `image`

`shippingDetails` includes the destination, handling time, transit time, and the rate selected by Free, FlatRate, or RateTables mode.

## Validation checklist

Use both:

- [Google Rich Results Test](https://search.google.com/test/rich-results)
- [Schema Markup Validator](https://validator.schema.org/)

Test at least:

- a normal in-stock product
- an out-of-stock product
- a product with attributes at one price
- a product with an attribute price range
- a POSM product, if installed
- products with and without reviews

View the rendered source and search for `application/ld+json`. Confirm there is one intended Product block rather than two plugins producing competing output.

Review the Offer's price, currency, availability, condition, URL, `validFrom`, `shippingDetails`, return policy, SKU, MPN, and GTIN as applicable.

Google describes some recommended-field warnings as non-critical. That means the item can remain valid, not that the store should ignore an available and accurate enhancement.

## Troubleshooting

### No configuration menu

- On Zen Cart 2.x, confirm SuperData is installed in Plugin Manager.
- On legacy Zen Cart, confirm the Admin file is under the actual renamed Admin directory and `install.sql` completed.
- Sign out and back into Admin if menu permissions were cached.

### No markup in page source

- Enable SuperData generation and Schema markup.
- Confirm the storefront file is in the active template.
- Clear template, page, opcode, and CDN caches.
- Check Zen Cart's `/logs` directory.

### Duplicate Product or Organization objects

Disable the previous structured-data output. Do not run SuperData and Structured Data simultaneously.

### shippingDetails or shippingRate is missing

- Enable **Offer shippingDetails**.
- Install the current storefront file.
- Clear caches and search the source for `OfferShippingDetails`.
- Configure Free, FlatRate, or a RateTables tier that covers the product.
- For RateTables, confirm the destination, rate type, tier syntax, and optional wildcard tier.

### hasMerchantReturnPolicy is missing

Enter a two-letter code such as `US` under **Returns - Applicable Country**. Return Destination Country alone does not activate the policy.

### refundType is missing

Confirm a return policy is being published and select **Returns - Refund Type**. It is ignored when returns are not permitted.

### Business image is missing

Enter a complete HTTPS URL under **Business Image** or **Logo**.

## Uninstall and rollback

### Zen Cart 2.x

Use **Modules > Plugin Manager** to uninstall SuperData. Remove package files only after Plugin Manager confirms the uninstall. The products_country_of_origin column and its data remain in the products table so other plugins can continue to use them.

### Legacy Zen Cart

1. Back up the database.
2. Run `files/legacy/sql/uninstall.sql` through **Tools > Install SQL Patches**.
3. Remove the installed storefront and Admin PHP files.
4. Clear caches.

Migration does not delete former `PLUGIN_SDATA_*` values, allowing rollback without reconstructing the previous configuration. Never enable the old and new output files together.

## Zen Cart plugin-package compliance

The modern package follows the official [Zen Cart plugin documentation](https://docs.zen-cart.com/dev/plugins/):

- complete, versioned fileset under `zc_plugins/SuperData/v3.1.2`
- `manifest.php` containing name, version, description, authors, Plugin Library ID, supported Zen Cart versions, changelog, and repository
- class-based `Installer/ScriptedInstaller.php` for installation, upgrades, and uninstall
- installer-only language definitions under `Installer/languages/english/main.php`
- no Zen Cart core-file edits
- observer-based storefront integration
- standard `admin` and `catalog` encapsulated directories
- full legacy `YOUR_ADMIN` and `YOUR_TEMPLATE` layout
- GPL license included at repository root
- complete install, upgrade, validation, troubleshooting, and uninstall documentation
- prior authors and contributors acknowledged
- no obfuscated code, advertising, donation buttons, affiliate links, bundled jQuery, or call-home behavior

The legacy SQL files do not hard-code a database prefix. Each distributed edition is a complete installation and does not require an older download first.

## Project history

The 2015 Super Data file headers credit Facebook Open Graph by Numinix (2014) as a starting point.

SuperData has a longer history than the version 3 name suggests.

### 2015: original Super Data Markup

PRO-Webs released the original Super Data project for Zen Cart. The early releases combined product and business structured data with Facebook Open Graph, Google publisher information, Pinterest Rich Pins, and Twitter Cards.

- **1.0.0, February 2015:** initial PRO-Webs release
- **1.1.0, April 2015:** extensive update for new Google and Google Shopping requirements
- **1.1.1, April 2015:** bug fixes

The historical listing remains at [Super Data Markup in the Zen Cart Plugins Library](https://www.zen-cart.com/plugins/super-data-markup-vb1984).

### 2017: Structured Data for Zen Cart

In February 2017, torvista introduced Structured Data for Zen Cart. The author documented that it began with Super Data code plus reviews and breadcrumbs from Zen4All, then grew into a substantial rewrite producing Schema JSON-LD, Facebook Open Graph, and Twitter markup.

The [earlier Structured Data thread](https://www.zen-cart.com/threads/198512) records the public development history, testing, bug reports, and fixes.

### 2017 through 2024: community development

Development continued through image handling, reviews, MySQL and PHP compatibility, product descriptions, identifiers, attributes, pricing, weights, breadcrumbs, availability, product types, and return policies.

### 2025 and 2026: modern architecture

The project became an encapsulated Plugin Manager package for modern Zen Cart. Version 2.1 expanded business types, Merchant Return Policy support, Schema values, configuration controls, JSON-LD coverage, and PHP 8 compatibility.

Contributors across the project's life include PRO-Webs/mprough, torvista, Zen4All, ZenExpert, DrByte, lat9, brittainmark, mc12345678, and additional community members recorded in Git history.

### 2026: SuperData version 3

The project returned to the SuperData name and moved to its independent home at [mprough/super_data](https://github.com/mprough/super_data). Version 3 unifies modern and legacy editions, preserves migration from Structured Data settings, and concentrates on accurate Google Product and Offer markup.

Version 3.0.5 completed the work around `validFrom`, `shippingDetails`, business images, merchant return policies, and `refundType` across every supported Offer path. Version 3.0.6 keeps the standard return policy on the business and removes its duplicate from individual Offers so Google applies the correct organization-level validation rules. Version 3.0.7 adds manual product-page shipping tiers and removes Merchant Center as an on-page rate mode. Version 3.0.8 keeps shipping details consistent across product availability and rate-tier boundaries while normalizing Offer prices. Version 3.0.12 restores configurable product-price tax handling and defaults structured-data prices to tax-free output. Version 3.0.13 corrects strict PHP 8 rounding of Zen Cart's numeric price string. Version 3.0.14 corrects priced-by-attributes offers and availability start dates. Version 3.0.15 preserves compact product-weight precision. Version 3.0.16 adds Product country-of-origin markup using Google Product Loader's effective value. The rename recognizes the original project while preserving the work and authorship that carried it forward for more than a decade.

## Bug reports and support

Before reporting a software defect:

1. Confirm the current version is installed.
2. Reproduce the problem on an unmodified product when possible.
3. Check the Zen Cart `/logs` directory.
4. Include Zen Cart version, PHP version, template, product type, relevant settings, and the validator message.
5. Remove passwords, tokens, private customer data, and private server paths.

For help, use the [Super Data Markup support thread](https://www.zen-cart.com/threads/207592). Submit reproducible software defects through the [SuperData issue tracker](https://github.com/mprough/super_data/issues).

Store-specific installation, configuration, data repair, customization, and one-on-one support are separate professional services and are not included with the source-code download.

## License and warranty

SuperData is distributed under the GNU General Public License version 2 (GPL v2). See `LICENSE` for the complete license text.

The shared Structured Data code carries GPL v2 file notices. The [upstream PHP sources](https://github.com/torvista/Zen_Cart-Structured_Data/tree/ada4c028b19ef58c1b4e64169a95f5c70b477116/files/zc_plugins/StructuredData/v2.1.0) include these notices in the manifest, installer, installer language file, admin menu, observer and storefront script. The upstream repository also contains a separate GPL v3 license file. This release follows the individual source notices, as did SuperData's PHP headers in 3.0.20.

The software is provided without warranty. Back up the store, test away from production, and verify output against the store's actual products, shipping rules, return policy, and business information.
