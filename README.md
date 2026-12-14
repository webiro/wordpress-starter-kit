# Webiro WordPress Starter Kit

A professional, classic hybrid WordPress starter monorepo containing a reusable **theme** (`webiro-starter-kit`) and an optional, theme-independent **core plugin** (`webiro-core`). Built for client projects that run on ordinary cPanel hosting with no Node.js, Composer, SSH or build tools on the production server.

## Overview

Webiro Starter Kit gives agencies and developers a clean, maintainable foundation instead of a finished-looking demo:

- The **theme** owns layout, templates, frontend styling, local typography and presentation integrations.
- The **plugin** owns persistent functionality: branding settings, the admin dashboard, a branded login route, an extensible Settings API, a restricted site-manager role and diagnostics.
- Each package is installable and usable on its own. The theme works without the plugin; the plugin works with any theme.
- All CSS and JavaScript are precompiled and committed. There are no runtime build steps and no external CDN requests.
- `theme/webiro-starter-kit/assets/custom/app.css` and `app.js` are preserved for project-specific overrides and are never generated or overwritten by tooling.

## Key Features

- Classic PHP template hierarchy with Tailwind CSS v4, vanilla JavaScript and `theme.json` tokens — no headless setup, React or full-site editing requirement.
- **Docker test environment** with WordPress 7.2 (PHP 8.5), MariaDB and WP-CLI, mounting the theme and plugin live for safe local testing.
- **Reusable component library** (`components/`), **section parts** (`template-parts/sections/`) and **block patterns** (`patterns/`) for composing corporate, service, ecommerce and blog pages without starting from scratch.
- Default **Home, Blog, About Us and Contact Us** page layouts, available by slug or as selectable page templates.
- Complete **WooCommerce page structure** — shop, category/tag archives, single product, cart, checkout, order confirmation and My Account endpoints — styled without template overrides.
- **Site blueprints** and a copy-paste agent prompt for adopting the kit in a new client project, plus a child-theme scaffold.
- Local variable fonts: **Vazirmatn** (Persian, Arabic and Latin) and **Inter** (Latin), with OFL license texts included.
- First-class RTL/LTR support using logical CSS properties, with WPML and Polylang compatibility.
- Centralized branding (colors, logos, brand name, attribution) exposed as CSS variables, PHP values and a read-only JavaScript object.
- Custom login page at `/wb-admin` (configurable) that still uses WordPress's standard authentication flow.
- **Webiro Site Manager** role for clients: manage content, menus, orders and Webiro settings without installing plugins/themes, updating core, editing files or managing administrators.
- WooCommerce presentation support without template overrides, plus HPOS compatibility declaration.
- Compatibility layers for Rank Math, Yoast SEO, All in One SEO, SEOPress and LiteSpeed Cache.
- Automated validation and deterministic ZIP packaging through GitHub Actions on every push to `main`.
- Persian, English and Arabic are supported through RTL-aware styling and standard WordPress localization; translation templates (`.pot`) are included.

## Repository Structure

```text
.
├── theme/webiro-starter-kit/     # Installable WordPress theme
├── plugin/webiro-core/           # Installable WordPress plugin
├── scaffolds/client-child-theme/ # Starting point for a client project
├── tooling/build/                # Node build, validation, packaging scripts
├── tooling/docker/               # Local environment bootstrap
├── bin/                          # Docker setup/reset/WP-CLI helpers
├── start.sh                      # One-command local environment (Docker + credentials)
├── compose.yaml                  # WordPress + MariaDB + phpMyAdmin test stack
├── docs/                         # Detailed developer and operator documentation
├── .agents/skills/               # Mandatory agent design skills (anti-ai-slop + ui-ux-pro-max; dev-only, never in ZIPs)
├── .github/workflows/release.yml # CI release pipeline (both ZIPs)
├── AGENTS.md                     # Guidance for coding agents/contributors
├── CHANGELOG.md                  # Per-package changelog
├── LICENSE                       # GPL-2.0
├── package.json                  # Build tooling (dev-only)
└── README.md
```

Build outputs (`dist/`) and dependencies (`node_modules/`) are ignored by git and never committed.

## Requirements

**Production site**

- WordPress 6.5 or newer (packages tested up to 7.2)
- PHP 8.1 or newer
- MySQL/MariaDB as required by WordPress
- No Node.js, Composer, WP-CLI, SSH or shell access needed

**Development**

- Node.js 20 or newer (tested on Node 22) and npm
- PHP 8.1+ CLI for linting (`php -l`)
- `git`, `zip` and `unzip`
- Optional: Docker Desktop/Engine with Compose v2 for the local WordPress test stack
- Optional: GNU gettext tools (`msgfmt`) to validate translation templates

## Quick Start

For developers working from source:

```bash
git clone https://github.com/webiro/wordpress-starter-kit.git
cd wordpress-starter-kit
npm install
npm run build
npm run validate
npm run package
```

To test locally with Docker instead of a manual WordPress install:

```bash
./start.sh             # one command: opens Docker, starts the stack, prints credentials
npm run docker:setup   # or the lower-level setup without the friendly wrapper
```

Upload the resulting ZIPs from `dist/`:

- `dist/webiro-starter-kit.zip` → **Appearance → Themes → Add New → Upload Theme**
- `dist/webiro-core.zip` → **Plugins → Add New → Upload Plugin**

Both packages can also be downloaded from the latest GitHub Release without building anything locally.

## Installation: Theme

1. Download `webiro-starter-kit.zip` from a GitHub Release (or run `npm run package` and use `dist/webiro-starter-kit.zip`).
2. In WordPress admin, go to **Appearance → Themes → Add New → Upload Theme**.
3. Select the ZIP, install it and activate **Webiro Starter Kit**.
4. Configure menus under **Appearance → Menus** (`Primary`, `Footer`, `Legal`) and widgets under **Appearance → Widgets**.
5. Set the site logo under **Appearance → Customize → Site Identity** or use the Custom Logo block/theme support.

The ZIP contains a single top-level `webiro-starter-kit/` folder and never includes source files, development docs or `node_modules`.

## Installation: Plugin

1. Download `webiro-core.zip` from a GitHub Release (or use `dist/webiro-core.zip`).
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin**.
3. Select the ZIP, install it and activate **Webiro Core**.
4. Open the **Webiro** menu in the admin sidebar to reach the dashboard and settings.
5. Optionally assign the **Webiro Site Manager** role to a user under **Users → Add New** or **Users → All Users**.

Activation creates the role and registers the login rewrite rule. It never creates a user account, password or administrator.

## Using Both Together

When both packages are active:

- Webiro Core supplies branding values (colors, brand name, logos, fonts, attribution) and prints `--wb-*` CSS variables. The theme's own fallback variables are overridden.
- The theme's customization helpers read plugin values through guarded `function_exists()` calls and expose them to frontend JavaScript as `window.webiroTheme.brand`.
- The plugin adds local fonts to admin and login screens; the theme enqueues the font files and supplies a fallback when the plugin is absent.
- The plugin's role and settings remain available even if the theme is switched. The theme continues to render normally if the plugin is deactivated.

No hard dependency exists in either direction.

### Using this kit in a client project

For a new project, hand the agent or developer this repository URL together with the project brief. They should read [AGENTS.md](AGENTS.md), [docs/using-in-a-project.md](docs/using-in-a-project.md) and [docs/site-blueprints.md](docs/site-blueprints.md), identify the site archetype, and reuse the existing layers instead of rebuilding them.

The copy `scaffolds/client-child-theme/` is a ready child-theme starting point. Keep project-specific templates and logic there, use Webiro Core settings for branding, and only propose changes to the shared theme/plugin when they benefit every future project.

## Theme Architecture

```text
theme/webiro-starter-kit/
├── functions.php                 # Wiring only; loads feature files
├── inc/
│   ├── version.php               # WEBIRO_THEME_VERSION (single PHP source)
│   ├── setup.php                 # Supports, menus, image sizes, sidebars
│   ├── enqueue.php               # Frontend/admin/login/editor assets
│   ├── template-functions.php    # Branding resolution and layout helpers
│   ├── template-tags.php         # Posted-on, pagination, breadcrumbs, language switcher
│   ├── nav-fallback.php          # Accessible menu fallback
│   ├── hooks.php                 # Small focused output filters
│   ├── components.php            # Loads the reusable component library
│   ├── block-patterns.php        # Registers pattern categories
│   ├── compatibility/            # SEO, LiteSpeed, WPML/Polylang bridges
│   ├── integrations/core.php     # Guarded Webiro Core integration
│   └── woocommerce/              # WooCommerce setup and presentation hooks
├── components/                   # Reusable PHP components (hero, cards, FAQ…)
├── patterns/                     # Editor block patterns for common sections
├── templates/                    # Full-width, canvas, landing, sectioned pages
├── template-parts/               # Content parts + reusable sections/
├── assets/
│   ├── src/                      # Tailwind and JS sources (development only)
│   ├── css/                      # Built app.css/editor.css + fonts/branding/rtl/woo
│   ├── js/app.js                 # Built navigation script
│   ├── fonts/                    # Local woff2 files and license texts
│   └── custom/                   # Hand-maintained project overrides
├── theme.json                    # Block editor design tokens
├── style.css                     # Theme header + minimal base metadata
└── readme.txt
```

## Template Hierarchy

The theme implements the standard classic hierarchy:

- `index.php` — blog index and fallback
- `front-page.php` — default homepage (static content, latest posts, contact CTA)
- `home.php` — blog posts index with editorial header and topic links
- `archive.php` — category, tag, date, author and custom taxonomy archives
- `search.php` — search results
- `single.php` — single posts (with `template-parts/content.php` and `comments.php`)
- `page.php` — pages (with `template-parts/content-page.php`)
- `page-about.php`, `page-about-us.php` — automatic About layouts by slug
- `page-contact.php`, `page-contact-us.php` — automatic Contact layouts by slug
- `404.php` — not found
- `sidebar.php` and `searchform.php` — reusable sidebar and search form
- `templates/full-width.php` — page template without the content max-width constraint
- `templates/canvas.php` — blank canvas page template for standalone campaigns
- `templates/landing.php` — marketing landing page with hero from title/excerpt
- `templates/sectioned.php` — content plus reusable section parts via `webiro_page_sections`
- `templates/about.php`, `templates/contact.php` — selectable About and Contact layouts
- `template-parts/pages/` — shared About and Contact markup with filters
- `template-parts/sections/` — hero, features, stats, testimonials, FAQ, pricing, logos, contact, post grid and CTA
- `template-parts/content-none.php` and `content-search.php` — empty and search result parts

The reusable component library (`components/`) and block patterns (`patterns/`) are documented in [docs/components-and-patterns.md](docs/components-and-patterns.md). Default pages are documented in [docs/page-layouts.md](docs/page-layouts.md).

The `webiro_theme_has_sidebar()` helper controls sidebar visibility for singular views and is filterable.

## Styling and Tailwind CSS

- Source: `theme/webiro-starter-kit/assets/src/css/tailwind.css` and `editor.css`.
- Build: Tailwind CSS v4 CLI with `@tailwindcss/typography`, compiled to `assets/css/app.css` and `assets/css/editor.css`.
- Tailwind scans all theme PHP (templates, `components/`, `template-parts/`, `patterns/`) plus `assets/custom/app.css` and `assets/custom/app.js` for class names.
- Base tokens are mapped to CSS variables (`--wb-color-primary`, `--wb-font-body`, etc.) through `@theme inline`.
- `assets/css/branding.css` provides theme fallback tokens; `fonts.css` defines local `@font-face` rules; `rtl.css` holds RTL-specific fixes; `woocommerce.css` styles store presentation.
- No CDN is used. WordPress emoji remote assets and `s.w.org` DNS prefetch hints are removed.

## Branding and Design Tokens

Branding is stored in the single option `webiro_core_settings` when the plugin is active. Defaults:

| Token | Default |
| --- | --- |
| Primary color | `#0b1f3a` |
| Secondary color | `#12365f` |
| Accent color | `#16a3a3` |
| Login background | `#0b1f3a` |
| Body / heading font | Vazirmatn, Inter, system fallbacks |
| Base font size | `16px` |
| Attribution | `Designed & Developed by Webiro — https://webiro.ir` |

Values are emitted as CSS custom properties in `:root` on the frontend and admin, as inline editor variables, and through `window.webiroBranding` in JavaScript. Without the plugin, the theme uses its own defaults and `get_bloginfo( 'name' )`.

## Design Standards & AI Skills

Every interface in this kit — theme frontend, WooCommerce screens, reusable
components and all Webiro Core admin UI (dashboard, settings, branded login) —
follows two permanent, mandatory design standards that every AI coding agent
must read and actively use before UI work:

- **Anti-AI-Slop** (project-owned skill at `.agents/skills/anti-ai-slop/SKILL.md`):
  prevents generic AI-generated patterns — card-grid-everywhere layouts,
  glassmorphism, purposeless gradients/glows, fake metrics and testimonials,
  decorative interactivity — and enforces intentional hierarchy, realistic
  content, motion discipline, responsive design, accessibility, and rigorous
  Persian/RTL quality (logical CSS properties, Persian typography, bidi-safe
  mixed text). Human-readable standard + review checklist:
  [docs/anti-ai-slop.md](docs/anti-ai-slop.md).
- **UI/UX Pro Max** (official skill installed locally at
  `.agents/skills/ui-ux-pro-max/`, upstream:
  https://github.com/nextlevelbuilder/ui-ux-pro-max-skill): searchable design
  intelligence — styles, palettes, typography pairings, UX guidelines and
  stack guidance (`html-tailwind` for this stack) via its bundled
  `scripts/search.py`. Usage, stack mapping and the update procedure:
  [docs/ui-ux-pro-max.md](docs/ui-ux-pro-max.md).

Token architecture and conventions all design work must reuse (never fork a
parallel system): [docs/design-system.md](docs/design-system.md). The reusable
Persian-first component kit built on those standards (headers, footers,
heroes, product/article cards, carousels, layouts, FAQ variants and UI
primitives, with an RTL/LTR dev showcase) is documented in
[docs/ui-kit.md](docs/ui-kit.md) with PHP examples in
[docs/component-usage.md](docs/component-usage.md). The root
`AGENTS.md` contains the mandatory activation rules for agents, including
client projects built on this kit. Both skills are development-time resources
and are never included in the release ZIPs.

## Typography and Local Fonts

- **Vazirmatn** covers Persian, Arabic and Latin glyphs; **Inter** is the Latin companion. Both are bundled as variable WOFF2 files under `assets/fonts/` with their license texts.
- The theme preloads Vazirmatn on the frontend and enqueues local fonts on admin and login screens.
- Font choices in **Webiro → Settings → Typography** include Vazirmatn, Inter, system UI and a custom CSS font stack. The custom stack is sanitized to permitted font-family characters.
- No external font service is contacted. Replace font files and update `fonts.css` / branding variables per project if a different typeface is required.

## RTL, LTR and Multilingual Support

- Templates use logical properties (`margin-inline`, `padding-inline`, `inset-inline`) and Tailwind logical utilities where possible.
- `assets/css/rtl.css` is enqueued automatically when `is_rtl()` is true, and the body receives `webiro-rtl` or `webiro-ltr`.
- The login and admin CSS use logical properties and RTL direction fixes for third-party login plugins.
- WPML and Polylang are detected; the theme exposes a guarded `webiro_language_switcher()` template tag and declares compatibility through its multilingual bridge.
- Persian, English and Arabic content work with the bundled fonts and WordPress locale files. `.pot` templates are included for creating `.po`/`.mo` translations.

## WooCommerce

- Presentation only: the theme does not override WooCommerce templates. Layout changes happen through hooks (`inc/woocommerce/`) and CSS (`assets/css/woocommerce.css`).
- The theme declares support for WooCommerce features and removes the default sidebar on store pages where appropriate.
- The store structure covers shop, product category and tag archives, single product, cart, checkout, order confirmation and every My Account endpoint.
- Catalog heroes, category shortcuts, product assurances, cart/checkout progress steps, account dashboard cards and support links are added through WooCommerce hooks.
- Classic shortcode pages and the Cart/Checkout blocks are both supported.
- Webiro Core declares compatibility with High-Performance Order Storage (HPOS) and grants store-related capabilities to the Site Manager role.
- Neither package processes payments, stores payment data or replaces WooCommerce functionality.
- Transactional pages (cart, checkout, account) are marked non-cacheable for LiteSpeed Cache when WooCommerce is active.

See [docs/woocommerce.md](docs/woocommerce.md) for the page map, hooks and testing checklist.

## SEO Plugin Compatibility

The theme detects Rank Math, Yoast SEO, All in One SEO and SEOPress and avoids outputting duplicate metadata that those plugins already manage. Core WordPress title tags, feeds, pingbacks and canonical behavior remain intact. `webiro_theme_seo_plugin()` exposes the detected plugin to diagnostics and companion code.

## LiteSpeed Cache Compatibility

- The theme marks WooCommerce transactional views as non-cacheable using the public `litespeed_control_set_nocache` action when LiteSpeed is active.
- `assets/custom/app.css` and `assets/custom/app.js` are excluded from LiteSpeed CSS/JS combination so project overrides remain independent across deploys.
- Webiro Core purges LiteSpeed caches when settings change and marks the branded login page as non-cacheable.
- No custom cache layer is implemented; LiteSpeed's own page cache and exclusions remain authoritative.

## Webiro Core Plugin

```text
plugin/webiro-core/
├── webiro-core.php               # Header, constants, explicit includes, lifecycle
├── uninstall.php                 # Opt-in cleanup on plugin deletion
├── includes/
│   ├── functions.php             # Public API
│   ├── settings/                 # Registry + schema-*.php definitions
│   ├── branding/                 # Branding service and CSS/JS output
│   ├── login/                    # Branded route, auth compatibility
│   ├── roles/                    # Site Manager role and capability hardening
│   ├── system/                   # Diagnostics report
│   ├── admin/                    # Menu, scoped assets, admin branding
│   ├── compatibility/            # LiteSpeed
│   └── integrations/             # WooCommerce
├── admin/
│   ├── pages/                    # dashboard.php, settings.php, login.php
│   └── assets/                   # Built CSS/JS + SVG images (src is source-only)
├── languages/webiro-core.pot
└── readme.txt
```

Public API:

```php
webiro_core_get_option( $key, $default = null );
webiro_core_get_settings();
webiro_core_get_branding( $key = null );
webiro_core_get_brand_name();
webiro_core_login_url( $redirect = '' );
webiro_core_is_custom_login_enabled();
webiro_core_get_credit_html();
webiro_core_update_option( $key, $value );
```

## Admin Dashboard

The **Webiro** top-level menu (capability `manage_webiro`) contains:

- **Dashboard** — brand header, configurable introduction, quick links to settings tabs, site snapshot, integration status, environment summary and attribution.
- **Settings** — tabbed settings screen with General, Branding, Typography, Customization and System tabs.
- **System** — read-only diagnostics with a copy-to-clipboard report.

Admin assets are enqueued only on Webiro screens. The admin body class `webiro-admin-page` and `.webiro-admin` scope keep third-party plugin interfaces unaffected. Menu icon and fallback wordmark SVGs are bundled locally.

## Settings and Settings API

Settings are stored in one option (`webiro_core_settings`) and registered with the WordPress Settings API under the group `webiro_core_settings_group`. The settings page capability is filtered to `manage_webiro` so site managers can use Webiro settings without gaining `manage_options`.

Built-in tabs:

- **General** — custom login enable/disable and slug, dashboard introduction.
- **Branding** — brand name, logos, palette, login background, attribution.
- **Typography** — body/heading/admin font choice, custom stack, base font size.
- **Customization** — admin and login custom CSS.
- **System** — read-only status report.

Supported field types: `text`, `textarea`, `select`, `checkbox`, `number`, `color`, `image`, `url`, `email`, `css`, `font_stack`, `login_slug`, plus `readonly` rendering. The sanitizer preserves keys that are not part of the submitted tab.

Companion plugins can extend the registry:

```php
add_action( 'webiro_core_register_settings', function ( $settings ) {
    $settings->register_tab( 'client', array( 'label' => 'Client' ) );
    $settings->register_section( 'client', 'main', array( 'title' => 'Contact' ) );
    $settings->register_field( 'client', 'main', 'client_phone', array(
        'label'   => 'Phone',
        'type'    => 'text',
        'default' => '',
    ) );
} );
```

See [docs/settings-api.md](docs/settings-api.md) for the full field reference and hooks.

## Custom Login

- Enable/disable under **Webiro → Settings → General**. Default slug: `wb-admin`, resolving to `/wb-admin/` with pretty permalinks or `/?webiro_login=1` with plain permalinks.
- The branded template renders `wp_login_form()` which posts to `wp-login.php`. Core authentication cookies, nonces, password resets, rate-limiting plugins and two-factor authentication flows remain in effect.
- `login_url` is filtered so unauthenticated admin requests land on the branded route; `redirect_to` is validated with `wp_validate_redirect()`.
- Failed submissions from the branded form return to the branded page with a generic error message (`?login=failed`), without exposing whether a username exists.
- Logged-in visitors to the login route are safely redirected; the login page sends `nocache_headers()` and a LiteSpeed non-cache signal.
- `wp-login.php` remains publicly available for password reset, 2FA challenges, security plugins and emergency recovery.
- Emergency bypass: add `define( 'WEBIRO_DISABLE_CUSTOM_LOGIN', true );` to `wp-config.php`, or use `wp-login.php` directly.
- Custom login CSS is scoped to the branded login template; the fallback `wp-login.php` styling uses `webiro-login-fallback`.

See [docs/login.md](docs/login.md) for recovery procedures and plugin compatibility notes.

## Webiro Site Manager Role

The `webiro_site_manager` role is created/refreshed by the plugin (never by the theme). It grants:

- Content: posts, pages, media, categories, links, comments moderation.
- Users: `list_users`, `create_users`, `edit_users`, `delete_users` for non-administrator accounts.
- Presentation: `edit_theme_options` (menus, widgets, customizer).
- Webiro settings: `manage_webiro`.
- WooCommerce: product/order management and `manage_woocommerce` when WooCommerce is active.

It is explicitly denied and blocked via `map_meta_cap` and role guards:

- Plugin/theme installation, activation of plugins, updates and deletion.
- Core updates, `edit_files`, `edit_plugins`, `edit_themes`, `switch_themes`.
- `manage_options`, `promote_users`, `promote_user`, `remove_users`, `unfiltered_html`, import/export and network capabilities.
- Editing, deleting or removing administrators; changing their own role.

`editable_roles` hides roles above content roles, new-user data is forced to a safe role if a crafted request supplies a privileged role, and self role changes are rejected during profile updates. See [docs/roles-and-capabilities.md](docs/roles-and-capabilities.md).

## System Status

**Webiro → Settings → System** (and the dashboard snapshot) reports without external network calls:

- Webiro version, active theme (and parent), login status and URL, site manager user count, permalink structure.
- WordPress, PHP, database, locale, timezone, HTTPS, environment type, memory/upload/post/execution limits, object cache and loaded PHP extensions.
- WooCommerce, detected SEO plugin, WPML/Polylang, LiteSpeed Cache and active plugin list.
- Hardening indicators: `WP_DEBUG`, `WP_DEBUG_LOG`, `DISALLOW_FILE_EDIT`, `DISALLOW_FILE_MODS` and SSL.

The report contains no secrets and can be copied for support requests. Extend it with the `webiro_core_system_status` filter.

## Customization Workflow

1. Start from the released theme; keep the built CSS/JS pipeline intact for upstream merges.
2. Copy `scaffolds/client-child-theme/` into the project as `wp-content/themes/<client-slug>/` and rename it. Use the child theme for structural overrides and project-only code.
3. Compose pages from `components/`, `template-parts/sections/` and `patterns/` before creating new layouts. See [docs/components-and-patterns.md](docs/components-and-patterns.md) and [docs/site-blueprints.md](docs/site-blueprints.md).
4. Put project-specific selectors and utilities in `theme/webiro-starter-kit/assets/custom/app.css` (Tailwind scans this file for class names) and behaviour in `assets/custom/app.js`.
5. Use Webiro Core settings for branding, typography, custom admin/login CSS and attribution.
6. Prefer hooks/filters listed in `AGENTS.md` over modifying vendored package files. Business logic, custom post types and integrations belong in a companion plugin.
7. Document client-specific decisions in the project repository/changelog and test RTL/LTR at mobile and desktop widths.

## Preserved Custom Assets

The following files are intentionally excluded from all generation and build logic:

- `theme/webiro-starter-kit/assets/custom/app.css`
- `theme/webiro-starter-kit/assets/custom/app.js`

They ship with the theme, are enqueued after generated assets, and must only be edited by hand. `npm run build` writes only `assets/css/app.css`, `assets/css/editor.css` and `assets/js/app.js` for the theme, and `admin/assets/{css,js}/dashboard.*` and `login.*` for the plugin.

## Build Tooling

- `tooling/build/build-theme.mjs` — runs Tailwind v4 CLI (`--minify`) for `tailwind.css` and `editor.css`, then esbuild bundles/minifies `assets/src/js/app.js`.
- `tooling/build/build-plugin.mjs` — esbuild minifies plugin admin CSS and JS from `admin/assets/src/`.
- `tooling/build/validate.mjs` — enforces version sync, required files, package headers, changelog entries and scans production files for forbidden CDN references.
- `tooling/build/package.mjs` — stages both packages with exclusions (`assets/src`, `.md` docs, maps, OS files), normalizes timestamps to the last commit time and creates the ZIPs with asserted top-level folders.
- `tooling/build/make-pot.mjs` — regenerates both `.pot` translation templates.
- `tooling/build/release-notes.mjs` — generates the Markdown release body from build metadata and changed files.
- `tooling/docker/init.mjs` and `bin/docker-*.sh` — create a local `.env`, start WordPress/MariaDB, install the packages and expose WP-CLI.

Tooling dependencies are development-only and are never shipped in the ZIPs.

## Local Development

```bash
npm install       # install Tailwind, typography plugin and esbuild
npm run dev       # watch theme Tailwind/JS and plugin admin assets
npm run build     # one-off production build of both packages
npm run validate  # run integrity checks
npm run package   # build dist/*.zip
```

### Docker test environment

```bash
npm start              # one command: Docker, WordPress, admin account and credentials
npm run docker:setup   # create .env, start WordPress + MariaDB, install and activate
npm run docker:wp -- plugin list
npm run docker:seed    # create default pages and menus (idempotent)
npm run docker:down
npm run docker:reset   # destroy local database/uploads
```

The stack mounts the theme and plugin directly from this checkout, so PHP/CSS/JS changes are reflected immediately (run `npm run build` for compiled assets). Database passwords are generated into the gitignored `.env`; `start.sh` pins and prints the local administrator account and also exposes phpMyAdmin on `http://localhost:8081`. See [docs/docker.md](docs/docker.md) for ports, credentials, WP-CLI and troubleshooting.

`npm run dev` rebuilds assets as source files change. There is no hot-reload server; use the Docker stack above or another local WordPress environment and reload the browser.

## Validation and Packaging

`npm run validate` fails the process when:

- Theme `style.css` version and `WEBIRO_THEME_VERSION` differ.
- Plugin header version and `WEBIRO_CORE_VERSION` differ.
- Required runtime files, built assets, `.pot` files, `screenshot.png`, `uninstall.php` or the release workflow are missing.
- `CHANGELOG.md` lacks entries for the current package versions.
- Production files reference forbidden remote CDNs (Google Fonts, jsDelivr, cdnjs, unpkg, BootstrapCDN, Font Awesome CDNs, Tailwind CDN).

`npm run package` produces:

```text
dist/webiro-starter-kit.zip  ->  webiro-starter-kit/...
dist/webiro-core.zip         ->  webiro-core/...
```

The packager rejects archives with OS metadata or anything other than one top-level directory.

## Release Workflow

`.github/workflows/release.yml` runs automatically on every push to `main` (and can be run manually):

1. Checks out full history and installs Node dependencies.
2. Runs `npm run build`, `npm run validate` and `npm run package`.
3. Computes the release tag `build-<run_number>-<short_sha>` (reruns of the same run append `-r<attempt>`).
4. Generates release notes with `tooling/build/release-notes.mjs`.
5. Creates a GitHub Release with the tag and uploads both `webiro-starter-kit.zip` and `webiro-core.zip` via the GitHub CLI, using the workflow's `GITHUB_TOKEN` (`contents: write`).

There is no manual approval step. Each release contains both ZIPs even when only one package changed; the release notes group changed files by theme, plugin and repository/tooling.

## Versioning and Changelog

- The theme and plugin follow **Semantic Versioning** independently.
- Theme version lives in `style.css` and `inc/version.php`; plugin version lives in the `webiro-core.php` header and `WEBIRO_CORE_VERSION`.
- The validator ensures both pairs match.
- GitHub Release tags describe repository builds, not package versions; package versions are reported in release notes.
- Record changes in `CHANGELOG.md` under the appropriate package heading and update each package's `readme.txt`.

## Security Notes

- **Authentication:** The branded login is a presentation layer over standard `wp_login_form()`/`wp-login.php`; it does not implement custom password handling, tokens or sessions.
- **Settings:** All settings are sanitized through field-specific callbacks; color, URL, email and login slug values are validated. Custom CSS is restricted to trusted `manage_webiro` users and tags are stripped.
- **Output escaping:** Templates use `esc_html`, `esc_attr`, `esc_url` and `wp_kses_post` where appropriate.
- **Capabilities:** Site-manager restrictions are enforced at capability/meta-capability level and role-assignment guards, not only by hiding menus. REST and direct admin URLs therefore hit the same checks.
- **Recovery:** `wp-login.php` is always functional. `WEBIRO_DISABLE_CUSTOM_LOGIN` disables the branded route without deactivating the plugin.
- **No credentials:** Activation never creates users, passwords or default admin accounts.
- **No remote assets:** Fonts, icons and scripts are local; production packages contain no third-party CDN URLs.
- **Uninstall:** Deleting the plugin removes Webiro options and administrator capability; the Site Manager role is removed only if no user is assigned to it, preventing accidental capability loss for client accounts.

If you discover a security issue, please report it privately to the maintainers rather than opening a public exploit report.

## Troubleshooting and Recovery

| Problem | Recovery |
| --- | --- |
| Branded login page fails or redirects in a loop | Visit `/wp-login.php` directly, then disable the branded login in **Webiro → Settings → General** or add `define( 'WEBIRO_DISABLE_CUSTOM_LOGIN', true );` to `wp-config.php`. |
| `/wb-admin` returns 404 | Go to **Settings → Permalinks** and save to flush rewrite rules, or deactivate/reactivate the plugin. On plain permalinks use `/?webiro_login=1`. |
| Password reset or 2FA flow | Continue through `wp-login.php`; the links on the branded page point to the standard lost-password flow and 2FA challenges are handled on `wp-login.php`. |
| Branding colors not updating | Clear page cache (LiteSpeed purges automatically on save); verify `--wb-*` variables are not overridden in `assets/custom/app.css`. |
| Custom CSS or JS missing | Confirm edits are in `assets/custom/app.css` / `app.js` (not `assets/src`) and clear caches. |
| Site Manager cannot access a screen | Check that the plugin is active and role version refreshed under **Webiro → Settings → System**. Remember the role intentionally excludes plugin/theme/core management. |
| Build fails due to missing binary | Run `npm install` from the repository root; the theme build expects `node_modules/.bin/tailwindcss`. |
| Missing fonts on production | Verify `assets/fonts/*.woff2` exist in the deployed theme ZIP; they are bundled with no external requests. |
| Docker test site unreachable or DB error | See [docs/docker.md](docs/docker.md); change `WP_PORT`, check logs, and run `npm run docker:reset` after changing database credentials. |
| Need a new project built from this kit | Follow [docs/using-in-a-project.md](docs/using-in-a-project.md) and choose a blueprint in [docs/site-blueprints.md](docs/site-blueprints.md). |

More detail is available in [docs/troubleshooting.md](docs/troubleshooting.md).

## License and Credits

- **Webiro Starter Kit (theme)** and **Webiro Core (plugin)** are licensed under the **GNU General Public License v2.0 or later**. See [LICENSE](LICENSE).
- Bundled fonts: **Vazirmatn** and **Inter**, both under the **SIL Open Font License 1.1**; license texts are included in `theme/webiro-starter-kit/assets/fonts/`.
- Designed & Developed by [Webiro](https://webiro.ir).
- Additional documentation: [AGENTS.md](AGENTS.md), [CHANGELOG.md](CHANGELOG.md), and the [docs/](docs/README.md) directory.
