# WooCommerce template overrides

This directory is intentionally empty. Webiro Starter Kit uses WooCommerce's
own templates and styles them through hooks. The complete presentation layer
lives in:

- `inc/woocommerce/setup.php` — feature support, image sizes, HPOS
- `inc/woocommerce/template-hooks.php` — wrapper, columns, breadcrumbs
- `inc/woocommerce/archive.php` — shop and taxonomy heroes, category chips
- `inc/woocommerce/single-product.php` — product assurances
- `inc/woocommerce/cart-checkout.php` — progress steps, confirmation, blocks
- `inc/woocommerce/my-account.php` — dashboard cards and support notes
- `assets/src/css/woocommerce.css` → `assets/css/woocommerce.css`

Only add a template here when a concrete project requires a change that cannot
be achieved with a hook or filter. If you do override a template, copy it from
`woocommerce/templates/`, keep the `@version` header, and record the change in
the project changelog so future WooCommerce updates can be reviewed.
