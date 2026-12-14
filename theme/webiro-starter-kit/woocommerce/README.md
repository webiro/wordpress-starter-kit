# WooCommerce template overrides

This directory is intentionally empty. Webiro Starter Kit uses WooCommerce's
own templates and styles them through hooks (see `inc/woocommerce/`).

Only add a template here when a concrete project requires a change that cannot
be achieved with a hook or filter. If you do override a template, copy it from
`woocommerce/templates/`, keep the `@version` header, and record the change in
the project changelog so future WooCommerce updates can be reviewed.
