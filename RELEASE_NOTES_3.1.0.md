# SuperData 3.1.0

## Storefront fixes

- Keep category pagination within the available pages, including zero and very large page numbers.
- Shorten names and descriptions before JSON encoding to keep Unicode characters intact. Invalid limits fall back to 150 and 5000 characters respectively.
- Handle imported products with a NULL model or image and images without file extensions.
- Escape angle brackets in JSON-LD and remove internal attribute comments.
- Fall back to the store currency when the currency field is blank. Omit offers and Open Graph prices for call-for-price products.

## Administration and upgrades

- New installs leave the placeholder review disabled. Upgrades preserve your selection. Switch off "No Review - Add One?" if it is enabled and you only want real reviews.
- Repair a missing configuration menu entry on an authenticated admin visit. Use the core country list if the plugin is disabled. Clear SuperData profile mappings on uninstall.
- Fix the legacy installer, 3.0.7 patch and uninstaller for stores with a table prefix.
- Include Zen Cart 2.2.0 in the manifest. Version 3.1.0 sorts above 3.0.5 on older Plugin Managers that compare version strings.
- PHP license references now point to the existing LICENSE file. Historical contributor credits remain in place.

Back up files and database before testing. See README.md for the instructions for your edition. Do not upload both editions.

## Legacy storefront compatibility

Use the 1.5.x breadcrumb trail, category language and weight unit. Load product details in time for head markup on 1.5.6 and recognize its category listings. No core changes are required.
