# Compatibility

The starter kit is designed to sit alongside common WordPress plugins without taking over their responsibilities.

## WooCommerce

**Theme (`inc/woocommerce/`, `assets/css/woocommerce.css`)**

- Loaded only when `class_exists( 'WooCommerce' )`.
- No template overrides under `woocommerce/`; presentation is handled through hooks and CSS.
- `inc/woocommerce/setup.php` declares WooCommerce theme support and adjusts wrappers/columns.
- `inc/woocommerce/template-hooks.php` removes the default sidebar on store pages and adds consistent wrappers/breadcrumbs.
- CSS styles product grids, single product layout, cart, checkout, notices, tabs and account navigation using the `--wb-*` tokens.

**Plugin (`includes/integrations/class-woocommerce.php` + roles)**

- Declares HPOS compatibility (`custom_order_tables`) for `webiro-core.php` through `FeaturesUtil::declare_compatibility()` on `before_woocommerce_init`.
- Fires `webiro_core_woocommerce_loaded` on `plugins_loaded` priority 20 when WooCommerce is present.
- Grants store capabilities to the Site Manager role. WooCommerce capabilities that do not exist are harmless role entries; WooCommerce's own checks remain authoritative.
- Neither package processes payments, stores orders, changes checkout logic or overrides Woo templates.

## SEO plugins

Supported detections: Rank Math (`RANK_MATH_VERSION`), Yoast SEO (`WPSEO_VERSION`), All in One SEO (`AIOSEO_VERSION`), SEOPress (`SEOPRESS_VERSION`).

`inc/compatibility/seo.php` exposes `webiro_theme_seo_plugin()` and prevents duplicate metadata output when a supported plugin is active. Core WordPress behavior remains: `title-tag` support, feeds, canonical redirects and pingback headers. Open Graph/Twitter cards, sitemaps and schema are left to the SEO plugin.

Webiro Core's System status and dashboard report the detected SEO plugin without loading or modifying it.

## WPML and Polylang

- `inc/compatibility/multilingual.php` detects WPML (`ICL_SITEPRESS_VERSION`) and Polylang (`pll_current_language`).
- `webiro_language_switcher()` template tag is guarded and renders language links when a supported plugin is active; it is silent otherwise.
- Text strings use standard localization functions and `.pot` files are provided; WordPress locale determines `is_rtl()` and `language_attributes()`.
- Layout uses logical properties; `rtl.css` loads on RTL locales.
- Neither package registers its own translation mechanism or duplicates plugin language switchers.

## LiteSpeed Cache

**Theme (`inc/compatibility/litespeed.php`)**

- `webiro_theme_litespeed_nocache()` marks WooCommerce cart, checkout and account pages non-cacheable via `do_action( 'litespeed_control_set_nocache', ... )` when LiteSpeed is active.
- `webiro-custom` and `webiro-custom-js` are excluded from CSS/JS combination via `litespeed_optimize_css_excludes` and `litespeed_optimize_js_excludes` so project overrides are not baked into combined assets.
- User-specific content (cart counts, logged-in state) is not embedded in shared frontend cacheable markup.

**Plugin**

- `Webiro_Core_LiteSpeed` purges all caches (`litespeed_purge_all`) after Webiro settings change so branding CSS updates appear promptly.
- The login route sends `nocache_headers()` and a LiteSpeed non-cache action.
- No custom cache layer or `.htaccess` manipulation is performed.

## Other caching and optimization plugins

The plugin uses standard WordPress APIs (`wp_enqueue_*`, `nocache_headers`, nonce-checked Settings API). Any page cache should exclude logged-in admin pages and `/wb-admin` automatically because WordPress sends no-cache headers; if a host-level cache ignores headers, exclude the login slug manually.

## Multisite

Both packages can be network-activated. Settings are per-site options. The plugin's role and capability logic avoids network capabilities for site managers. Uninstall attempts per-site option cleanup.

## Hosting constraints

- Works on shared/cPanel hosting with no shell access.
- No `exec()`, Composer autoloader or filesystem writes at runtime.
- All assets are local; no outbound HTTP requests are made by the theme or plugin (except normal links rendered in HTML).
- File timestamps are used only for cache-busting query strings.

## Known limitations

- Theme testing is focused on classic WordPress themes; block theme features (Site Editor templates) are not provided.
- WooCommerce block-based cart/checkout styling depends on WooCommerce block styles; the theme's CSS targets classic and common block layouts through tokens.
- Login branding relies on `wp_login_form()`; a security plugin that replaces the login form entirely with its own shortcode/template may bypass the branded error redirect but continues to authenticate normally.
- SEO detection uses plugin constants; a custom or unsupported SEO plugin is treated as “none detected” and the theme outputs no duplicate metadata.
