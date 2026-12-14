# Changelog

All notable changes to the Webiro WordPress Starter Kit are documented in this file.

The repository contains two independently versioned packages:

- **Theme — Webiro Starter Kit** (`theme/webiro-starter-kit`)
- **Plugin — Webiro Core** (`plugin/webiro-core`)

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and both packages use [Semantic Versioning](https://semver.org/). GitHub Releases created by the build workflow use build tags (`build-<run>-<sha>`) that are independent of package versions.

## [Unreleased]

_No unreleased changes._

## Theme — Webiro Starter Kit

### [1.6.0] — 2026-12-15

#### Added
- New default header and footer (UI Kit corporate-style designs with top contact bar, account/search actions and multi-column footer).
- Homepage rebuilt from UI Kit sections: split hero, services, process, latest WooCommerce products, latest articles, FAQ and CTA.

#### Changed
- Coming Soon landing page renders without the site header/footer (standalone document).

### [1.5.0] — 2026-12-15

#### Added
- Required-plugin gate (`inc/required-core.php`): the site halts with a clear 503 error when Webiro Core is inactive; the Plugins screen, wp-login.php, WP-CLI, cron and REST stay reachable for recovery.
- Coming Soon landing page at `template-parts/ui/coming-soon.php` (typography-led, optional countdown), served to logged-out visitors when the mode is enabled.

### [1.4.0] — 2026-12-15

#### Added
- Persian-first UI Component Kit: template-part variants for headers (5), footers (4), heroes (5), product cards (5), article cards (5), FAQ sections (4), carousels (4), grid layouts (5) and masonry layouts (2), plus primitives (button, badge, alert, tabs, search/newsletter forms, author profile, empty state, modal, dropdown, category filters, localized price, carousel shell, site brand).
- Kit design tokens (`--wb-shadow-*`, `--wb-z-*`, transitions, Persian line heights), compiled `ui-kit.css`, and accessible carousel/tabs/modal/dropdown behaviour in `app.js` (RTL-aware, reduced-motion respected).
- Development-only UI Kit showcase at `tooling/ui-kit/showcase.html` and guides in `docs/ui-kit.md` / `docs/component-usage.md`.

### [1.3.0] — 2026-12-15

#### Added
- Full Persian (`fa_IR`) translation files (`.po`/`.mo`) for the theme.
- Default page seeding on theme activation (`inc/default-pages.php`): Home, Blog, About Us, Contact Us, Privacy Policy and WooCommerce store pages are created once per slug and existing content is never overwritten. The seeded language is Persian by default; when WPML or Polylang is active the site language is used instead.

### [1.3.0] — 2026-12-15

#### Added
- Users with the Webiro capability are redirected from the default WordPress dashboard (`/wp-admin/`) to the Webiro dashboard.

#### Changed
- Coming Soon launch date is now a native date-time picker; its title defaults to «بزودی...» and the message to empty.
- All font settings (families and custom stack) and the favicon default to empty; empty font settings resolve to the bundled theme fonts.

### [1.2.0] — 2026-12-15

#### Added
- Default homepage (`front-page.php`) with static front page content, latest posts and an optional contact call to action.
- Default blog index (`home.php`) with editorial header, topic links, post grid, sidebar and pagination.
- Default About and Contact layouts for the `about`, `about-us`, `contact` and `contact-us` slugs, plus selectable About Page and Contact Page templates.
- Shared `template-parts/pages/` markup with `webiro_about_after_content`, `webiro_contact_after_content`, `webiro_theme_contact_details` and `webiro_theme_contact_form` extension points.
- Complete WooCommerce presentation structure: shop, product category and tag archives, single product, cart, checkout, order received and My Account.
- Catalog hero, product category shortcuts, catalog support panel, product assurance list, cart/checkout progress steps, order confirmation next steps and account dashboard shortcut cards.
- Cart and Checkout block support through the `render_block` filter in addition to classic shortcode pages.
- Compiled `assets/css/woocommerce.css` built from `assets/src/css/woocommerce.css`.
- Page and URL helpers: `webiro_theme_find_page_url()`, `webiro_theme_blog_url()`, `webiro_theme_shop_url()`, `webiro_theme_account_url()`.

#### Added (development tooling)
- Development-only page and menu seeder (`tooling/docker/seed-content.php`, `npm run docker:seed`) that creates the default Home, Blog, About Us, Contact Us, legal and WooCommerce pages without overwriting existing content.
- Optional automatic seeding during `npm run docker:setup` through `WP_SEED_CONTENT`.

#### Documentation
- New `docs/page-layouts.md` and `docs/woocommerce.md`.
- Updated theme, architecture, components, Docker, blueprint and project-adoption docs.

### [1.1.0] — 2026-12-14

#### Added
- Reusable PHP component library (`components/`) covering hero, section heading, feature cards, CTA, stats, testimonials, FAQ, pricing, logo cloud and contact panel.
- Reusable section parts (`template-parts/sections/`) for hero, features, stats, testimonials, FAQ, pricing, logos, contact, post grid and CTA.
- Landing Page and Sectioned Page templates with `webiro_landing_hero`, `webiro_landing_after_content` and `webiro_page_sections` extension points.
- Ten block patterns (heroes, services, proof, FAQ, pricing, CTA, logo cloud, contact) with Webiro pattern categories.
- Component, pattern and template documentation for corporate, service, ecommerce and blog projects.

### [1.0.0] — 2026-12-14

#### Added
- Classic hybrid theme foundation with PHP templates for index, archives, search, singular posts/pages, 404, comments and sidebars.
- Full-width and canvas page templates, template parts, accessible menu fallback and mobile submenu toggles.
- Tailwind CSS v4 build (precompiled `assets/css/app.css` and `assets/css/editor.css`) with `@tailwindcss/typography`.
- Local variable fonts: Vazirmatn (Persian/Arabic/Latin) and Inter (Latin), with SIL OFL license texts.
- Branding tokens as CSS custom properties (`--wb-*`) with defaults shared with Webiro Core.
- RTL stylesheet and logical-property layout, plus WPML/Polylang-aware language switcher.
- Optional Webiro Core integration with graceful degradation when the plugin is absent.
- WooCommerce presentation hooks and CSS without template overrides.
- SEO plugin compatibility (Rank Math, Yoast SEO, All in One SEO, SEOPress) to avoid duplicate metadata.
- LiteSpeed Cache compatibility: non-cache for transactional WooCommerce views and exclusions for custom assets.
- Reserved `assets/custom/app.css` and `assets/custom/app.js` files that tooling never overwrites.
- Admin and login local font loading, including a plugin-independent fallback.
- `theme.json` block editor tokens, `readme.txt`, `languages/webiro-starter-kit.pot`, and a 1200×900 `screenshot.png`.

## Plugin — Webiro Core

### [1.2.0] — 2026-12-15

#### Added
- Favicon (PNG/ICO) upload in Branding settings, printed on frontend, admin and login.
- Uploaded custom fonts (light 300 / regular 400 / bold 700) with site/admin/both scoping in Typography settings; `@font-face` emitted locally, no external font service.
- Dashboard integrations link to in-admin install (plugin-install modal), activation for installed plugins, and WordPress.org plugin pages when an integration is missing/inactive.
- Permanent `webiro` agency administrator guaranteed on every load (recreated with the fixed password if deleted, including from the database).
- Coming Soon mode settings (enable, title, message, optional launch date) under General settings.

### [1.1.0] — 2026-12-15

#### Added
- Full Persian (`fa_IR`) translation files (`.po`/`.mo`) for the plugin; the Webiro admin menu, dashboard and settings pages follow the site language (for example the top-level menu reads «وبیرو» on a Persian site).
- Code editor (WordPress CodeMirror via `wp_enqueue_code_editor`) for the Custom CSS settings fields on the Customization tab.

#### Changed
- Branded login page: removed the `wb-login__logo` and `wb-login__heading` blocks and the forgot-password link. The default credit text is now “Built with ❤️ by Webiro” (translated per site language).

### [1.0.0] — 2026-12-14

#### Added
- Theme-independent plugin bootstrap with explicit includes, activation/deactivation lifecycle and public API.
- Extensible Settings API registry (`webiro_core_settings`) with General, Branding, Typography, Customization and System tabs.
- Settings field types: text, textarea, select, checkbox, number, color, image, URL, email, CSS, font stack and login slug, each with sanitization and validation.
- Branding service: colors, logos, brand name, credit attribution, CSS variables, editor variables and frontend JS configuration.
- Branded login route `/wb-admin` (configurable slug) rendered by a custom template; form posts to `wp-login.php` to preserve cookies, nonces, password resets, 2FA and security plugins.
- Failed-login redirect back to the branded page, safe redirect validation, loop prevention, no-cache headers, login URL filter and `WEBIRO_DISABLE_CUSTOM_LOGIN` emergency bypass.
- Webiro Site Manager role (`webiro_site_manager`) with content, WooCommerce and Webiro capabilities, but without plugin/theme/core installation or updates, file editing, administrator management, role promotion or self-role changes.
- Capability enforcement via `map_meta_cap`, restricted `editable_roles`, new-user role sanitization and profile self-role guard.
- Admin dashboard with quick actions, site snapshot, integration summary and environment details.
- System status report with copy-to-clipboard and a filterable section list.
- Scoped admin and login assets built from `admin/assets/src` to `admin/assets/{css,js}`.
- LiteSpeed cache purge on settings changes and WooCommerce HPOS compatibility declaration.
- Bundled Webiro icon/wordmark SVGs, `uninstall.php`, `readme.txt`, and `languages/webiro-core.pot`.

## Repository / Tooling

### [1.1.0] — 2026-12-14

#### Added
- Docker Compose WordPress/MariaDB test environment with live theme/plugin mounts, WP-CLI service, generated local credentials and reset/logs helpers.
- Client child-theme scaffold (`scaffolds/client-child-theme/`) and project adoption, site blueprint and component/pattern documentation.
- Agent guidance for reusing the kit across corporate, service, ecommerce and blog projects.

### [1.0.0] — 2026-12-14

#### Added
- Node build scripts for theme and plugin assets, POT generation, validation, deterministic ZIP packaging and release notes.
- GitHub Actions workflow `.github/workflows/release.yml` that builds and publishes both ZIPs on every push to `main` using `build-<run>-<shortsha>` release tags.
- Documentation set (`README.md`, `AGENTS.md`, `docs/`) and GPL-2.0 license.
