# Architecture

## Goals

The repository separates **presentation** (theme) from **persistent site functionality** (plugin) so that:

- a site keeps its branding, settings, login route and roles even if the theme is switched;
- the theme remains usable as a standalone starter without the plugin;
- each package can be versioned, tested and released independently;
- production hosts need no build tooling.

## Layers

```text
┌─────────────────────────────────────────────────────────┐
│ WordPress core (auth, REST, Settings API, roles)        │
├──────────────────────────┬──────────────────────────────┤
│ Theme                    │ Plugin                       │
│ templates, CSS, JS       │ settings, branding, login,   │
│ menus, Woo presentation  │ roles, diagnostics, admin UI │
├──────────────────────────┴──────────────────────────────┤
│ Theme presentation library                              │
│ components/ · template-parts/ · patterns/ · templates/  │
│ inc/woocommerce/ · assets/css/woocommerce.css           │
├─────────────────────────────────────────────────────────┤
│ Optional third-party plugins (Woo, SEO, WPML, LiteSpeed) │
└─────────────────────────────────────────────────────────┘
```

The presentation library is deliberately shared across project archetypes:
corporate, service, ecommerce and blog sites compose different pages from the
same parameterized components and patterns. Client-specific layouts belong in a
child theme, not in this shared layer.

The only allowed direction of dependency is **theme → plugin via guarded calls**. The plugin never calls theme functions.

## Theme request flow

1. `functions.php` defines `WEBIRO_THEME_DIR` / `WEBIRO_THEME_URI`, loads `inc/version.php`, then requires feature files if readable.
2. `inc/setup.php` registers supports, menus, image sizes, sidebars and editor styles on `after_setup_theme`.
3. `inc/enqueue.php` loads local fonts and built CSS/JS, preloads the primary font, localizes `window.webiroTheme`, and loads admin/login fonts.
4. `inc/integrations/core.php` merges plugin branding into theme branding under the `webiro_theme_localized_data` filter when Webiro Core is active.
5. `header.php` / templates / `footer.php` render semantic markup using shared container/helper functions.
6. Compatibility files mark transactional views non-cacheable or suppress duplicate SEO metadata when a supported plugin is present.

## Plugin request flow

1. `webiro-core.php` defines constants and explicitly requires every module.
2. On `plugins_loaded`, `webiro_core_bootstrap()` initializes modules and fires `webiro_core_loaded`.
3. Settings boot on `init` (priority 5), registering schema and the `webiro_core_register_settings` extension hook.
4. `admin_init` registers the Settings API option/sections/fields and applies role upgrades.
5. `template_redirect` (priority 1) detects the `webiro_login` query var and renders the branded login template, then exits.
6. Admin modules register the Webiro menu, scope assets to its screens and replace admin/login attribution.
7. Activation installs the role, grants `manage_webiro` to administrators and flushes rewrite rules. Deactivation only flushes rules; uninstall performs opt-in cleanup.

## Data ownership

| Data | Storage | Owner |
| --- | --- | --- |
| Branding, typography, login, custom CSS | `webiro_core_settings` option | Plugin |
| Role definition version | `webiro_core_role_version` option | Plugin |
| Theme default tokens | `assets/css/branding.css` | Theme |
| Project overrides | `assets/custom/app.{css,js}` | Project |
| Frontend build output | `assets/css/app.css`, `editor.css`, `assets/js/app.js` | Theme tooling |
| Plugin admin build output | `admin/assets/{css,js}/` | Plugin tooling |

The option is a single array, so a settings save from one tab preserves keys belonging to other tabs. Schema defaults are merged at read time; saved values win.

## Why the login is not a custom authenticator

Custom login implementations frequently break password resets, two-factor plugins, cookies and rate limiting. This project renders a branded page but submits the form to `wp-login.php` through `wp_login_form()`. WordPress core and security plugins continue to own authentication. `wp-login.php` is never blocked, renamed or hidden by a redirect.

## Extension seams

- `webiro_core_register_settings` — add tabs/sections/fields.
- `webiro_core_branding`, `webiro_core_branding_css`, `webiro_core_options` — adjust resolved values.
- `webiro_core_login_url`, `webiro_core_login_slug`, `webiro_core_custom_login_enabled` — adjust login routing.
- `webiro_core_site_manager_capabilities` — add capabilities (denied capabilities are still removed afterward).
- `webiro_theme_localized_data`, `webiro_theme_branding`, `webiro_theme_has_sidebar` — adjust theme output.
- `webiro_core_system_status` — add diagnostics rows.
- `webiro_landing_hero`, `webiro_landing_after_content`, `webiro_page_sections` — compose landing and sectioned pages.
- `webiro_front_page_after_content`, `webiro_about_after_content`, `webiro_contact_after_content` — compose default pages.
- `webiro_theme_contact_details`, `webiro_theme_contact_form` — Contact page details and form.
- `components/`, `template-parts/`, `patterns/`, `templates/` — reusable presentation layers documented in [components-and-patterns.md](components-and-patterns.md) and [page-layouts.md](page-layouts.md).
- `inc/woocommerce/` — WooCommerce presentation through hooks; see [woocommerce.md](woocommerce.md).

## Non-goals

- No page cache, object cache or CDN implementation.
- No payment processing or order storage.
- No page-builder replacement or full-site-editing theme.
- No automatic user creation, production demo content import or license checks. The Docker seeder is development-only tooling.
