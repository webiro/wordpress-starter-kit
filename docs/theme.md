# Theme Reference

Package: `theme/webiro-starter-kit` · Text domain: `webiro-starter-kit` · Version: `1.2.0`

## Templates

| File | Role |
| --- | --- |
| `header.php` | Document head, skip link, site branding, primary navigation |
| `footer.php` | Footer widget columns, legal/footer menus, attribution |
| `front-page.php` | Default homepage: static content, latest posts, contact CTA |
| `home.php` | Blog posts index with editorial header and topic links |
| `index.php` | Blog index / fallback loop |
| `archive.php` | Archive title and loop |
| `search.php` | Search heading, form and results |
| `single.php` | Single post with navigation and comments |
| `page.php` | Page content |
| `page-about.php`, `page-about-us.php` | Automatic About layouts for common slugs |
| `page-contact.php`, `page-contact-us.php` | Automatic Contact layouts for common slugs |
| `404.php` | Not-found message with search and home link |
| `comments.php` | Comment list and form |
| `sidebar.php` | Blog sidebar widget area |
| `searchform.php` | Accessible search form |
| `templates/full-width.php` | Page template: full-width main container |
| `templates/canvas.php` | Page template: blank canvas without header/footer |
| `templates/landing.php` | Page template: hero + content + `webiro_landing_after_content` hook |
| `templates/sectioned.php` | Page template: content + sections from `webiro_page_sections` |
| `templates/about.php` | Selectable About layout |
| `templates/contact.php` | Selectable Contact layout |
| `template-parts/content*.php` | Post card, page, search result and empty state |
| `template-parts/pages/about.php` | Shared About page markup |
| `template-parts/pages/contact.php` | Shared Contact page markup and filters |
| `template-parts/content-none.php` | No-results message |
| `template-parts/sections/*.php` | Reusable section parts (hero, features, stats, testimonials, FAQ, pricing, logos, contact, post grid, CTA) |
| `components/*.php` | PHP component library loaded by `inc/components.php` |
| `patterns/*.php` | Auto-registered block patterns with Webiro categories |

See [components-and-patterns.md](components-and-patterns.md) for component arguments, section-part examples and pattern descriptions. Default page layouts are documented in [page-layouts.md](page-layouts.md).

WooCommerce presentation lives in `inc/woocommerce/` (setup, template hooks, archive, single product, cart/checkout, My Account) with compiled styles in `assets/css/woocommerce.css`. See [woocommerce.md](woocommerce.md). WooCommerce templates are not overridden.

## Helpers

- `webiro_theme_get_branding()` — defaults merged with plugin branding when active.
- `webiro_theme_default_branding()` — filterable defaults.
- `webiro_theme_has_core()` — whether Webiro Core is active.
- `webiro_theme_has_sidebar()` — sidebar visibility (singular views and 404 default to hidden).
- `webiro_theme_content_classes()`, `webiro_theme_container_class()`, `webiro_theme_card_classes()`, `webiro_theme_grid_classes()` — shared utility class strings.
- `webiro_theme_asset_version( $relative )` — `filemtime()` cache busting with version fallback.
- `webiro_theme_find_page_url( $slugs, $fallback )` — first published page URL from candidate slugs.
- `webiro_theme_blog_url()`, `webiro_theme_shop_url()`, `webiro_theme_account_url()` — safe default links.
- `webiro_component_*()` — presentation components under `components/` (see [components-and-patterns.md](components-and-patterns.md)).

Template tags in `inc/template-tags.php` cover posted-on metadata, pagination, breadcrumbs and a guarded multilingual language switcher.

## Asset loading

Frontend (`wp_enqueue_scripts`):

- `webiro-fonts` — `assets/css/fonts.css`
- `webiro-app` — built `assets/css/app.css` (depends on fonts)
- `webiro-rtl` — only when `is_rtl()`
- `webiro-woocommerce` — only when `WooCommerce` class exists
- `webiro-custom` — `assets/custom/app.css`
- `webiro-app` script — built `assets/js/app.js` (deferred)
- `webiro-custom` script — `assets/custom/app.js` (deferred, depends on app)
- `comment-reply` — when needed

`Vazirmatn-Variable.woff2` is preloaded in `wp_head`.

Admin: `webiro_theme_enqueue_admin_fonts()` loads local fonts on `admin_enqueue_scripts`; when Webiro Core is absent it also applies the font to `body.wp-admin`. Login: `webiro_theme_enqueue_login_fonts()` does the same on `login_enqueue_scripts`. When Webiro Core is active, its settings control `--wb-font-admin` and the plugin stylesheet applies it.

Editor: `add_editor_style( 'assets/css/editor.css' )` plus `webiro_theme_editor_assets()` injecting branding variables on `enqueue_block_editor_assets`.

## Hooks and filters

- Actions: `webiro_theme_*` hooks in templates are standard WordPress hooks; custom actions are limited to documented filters below.
- Filters:
  - `webiro_theme_branding` — final branding array.
  - `webiro_theme_default_branding` — fallback values without plugin.
  - `webiro_theme_has_sidebar` — force sidebar visibility.
  - `webiro_theme_excerpt_length`, `webiro_theme_content_width`.
  - `webiro_theme_localized_data` — data passed to `window.webiroTheme` (plugin adds `brand` and `hasCore`).
  - `webiro_landing_hero` — hero arguments on the Landing Page template.
  - `webiro_page_sections` — section definitions on the Sectioned Page template.
  - `webiro_landing_after_content` — action after landing page content.
  - `webiro_front_page_after_content` — action after static front page content.
  - `webiro_about_after_content`, `webiro_contact_after_content` — page section hooks.
  - `webiro_theme_contact_details` — email, phone, address and hours for the Contact page.
  - `webiro_theme_contact_form` — shortcode rendered in the Contact page form area.

## Menus and widgets

- Menu locations: `primary`, `footer`, `legal`.
- Widget areas: `sidebar-1` (`Blog Sidebar`), `footer-1` to `footer-3`.
- Without an assigned menu, `inc/nav-fallback.php` renders a `wp_page_menu()` fallback.

## Child themes

Create `wp-content/themes/my-child/style.css` with `Template: webiro-starter-kit` and a `functions.php` that enqueues the parent style if needed. The parent already enqueues its own CSS; override templates by copying files into the child theme. Parent PHP helpers remain available. Because `assets/custom/` is enqueued from the parent path, child projects can override selectors in the child stylesheet or use the parent's custom files when the child is not used.

## Browser behaviour

`assets/src/js/app.js` adds:

- mobile navigation toggle with `aria-expanded` and focus management;
- submenu disclosure buttons on small screens;
- closing the mobile menu on Escape;
- graceful operation when elements are absent.

No JavaScript framework, no external requests.
