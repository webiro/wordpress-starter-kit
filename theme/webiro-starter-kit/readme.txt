=== Webiro Starter Kit ===
Contributors: webiro
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.6.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A reusable WordPress theme foundation with Tailwind CSS, local fonts, RTL/LTR support and optional Webiro Core integration.

== Description ==

Webiro Starter Kit is a hybrid classic theme intended as a development base, not a finished design. It provides the WordPress template hierarchy, Tailwind CSS v4 (precompiled), local variable fonts, accessible navigation, WooCommerce presentation, SEO-plugin compatibility and a clean hook architecture.

Persistent functionality (roles, settings, login, branding) belongs to the companion Webiro Core plugin. The theme works without that plugin and uses conservative defaults when it is absent.

== Installation ==

1. Upload `webiro-starter-kit.zip` via Appearance → Themes → Add New → Upload Theme.
2. Activate the theme.
3. Optionally install and activate `webiro-core.zip` for branding, settings and role management.
4. Assign menus under Appearance → Menus.

No Node.js, Composer or shell access is needed on the production server. Assets are precompiled and included in the package.

== Changelog ==

= 1.6.0 =
* Redesigned the default header and footer (UI Kit corporate variants) and rebuilt the homepage from kit sections: hero, services, process, latest products/articles, FAQ and CTA.
* Coming Soon landing has no site header/footer; its launch-date setting is now a date picker.

= 1.5.0 =
* The site now halts with a clear 503 error when Webiro Core is inactive (recovery paths stay reachable).
* Added the Coming Soon landing page (`template-parts/ui/coming-soon.php`) served to logged-out visitors when the mode is enabled in settings.

= 1.4.0 =
* Added the Persian-first UI Kit: header, footer, hero, product-card, article-card, FAQ, carousel, grid/masonry template-part variants plus button, badge, alert, tabs, forms, modal, dropdown and price components.
* Added kit design tokens and ui-kit.css, accessible carousel/tabs/modal behaviour in app.js, and full fa_IR translations for the new strings.

= 1.3.0 =
* Added Persian (fa_IR) translations for the whole theme and admin-facing strings.
* The theme now seeds its default pages on activation in Persian by default (unless WPML/Polylang is active), without overwriting existing pages.

= 1.2.0 =
* Added default Home, Blog, About Us and Contact Us layouts with slug templates and selectable About/Contact page templates.
* Added complete WooCommerce presentation for shop, category/tag archives, single product, cart, checkout, order received and My Account without template overrides.
* Added compiled WooCommerce stylesheet, Cart/Checkout block support and account dashboard shortcut cards.
* Added a development-only Docker page and menu seeder.

= 1.1.0 =
* Added reusable PHP component library, section parts, landing/sectioned page templates and block patterns for corporate, service, ecommerce and blog projects.
* Added component and pattern documentation and a client child-theme workflow.

= 1.0.0 =
* Initial release: template hierarchy, Tailwind CSS v4 build, local fonts, RTL/LTR, WooCommerce presentation, SEO and LiteSpeed compatibility, Webiro Core integration hooks.

== Copyright ==

Webiro Starter Kit is distributed under the terms of the GNU GPL v2 or later.
Bundled fonts: Vazirmatn (SIL OFL 1.1) and Inter (SIL OFL 1.1). License texts are included in assets/fonts/.
