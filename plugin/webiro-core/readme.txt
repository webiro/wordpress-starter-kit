=== Webiro Core ===
Contributors: webiro
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shared Webiro functionality: branded admin dashboard, extensible settings, branding, custom login, site manager role and diagnostics.

== Description ==

Webiro Core is theme-independent. It provides the Webiro admin menu, centralized branding, typography configuration, a branded login route, an extensible Settings API, a restricted Webiro Site Manager role, system diagnostics and integration hooks for SEO, WooCommerce and LiteSpeed Cache.

The branded login posts to WordPress's standard authentication flow. wp-login.php remains available for recovery, password resets and two-factor authentication plugins.

No administrator account and no password is created on activation.

== Installation ==

1. Upload `webiro-core.zip` via Plugins → Add New → Upload Plugin.
2. Activate the plugin.
3. Open the Webiro menu in the admin sidebar.
4. Configure branding, typography and login settings.

== Frequently Asked Questions ==

= How do I recover access if the custom login page breaks? =

Use wp-login.php directly, or add `define( 'WEBIRO_DISABLE_CUSTOM_LOGIN', true );` to wp-config.php.

= Does this plugin install or update themes/plugins? =

No. It intentionally does not include installer or update functionality.

== Changelog ==

= 1.3.0 =
* Webiro-capable users landing on /wp-admin/ are redirected to the Webiro dashboard.
* Coming Soon launch date is a date picker; title defaults to «بزودی...» and message to empty.
* All font settings default to empty (bundled theme fonts), favicon defaults to empty.

= 1.2.0 =
* Added favicon (PNG) upload and uploaded custom font files (light/regular/bold) with site/admin/both scoping.
* Dashboard integrations now link to install/activate actions and the WordPress.org plugin pages for inactive integrations.
* The permanent `webiro` agency administrator is guaranteed on every load (recreated if deleted).
* Added Coming Soon mode settings (enable, title, message, optional launch-date countdown).

= 1.1.0 =
* Added full Persian (fa_IR) translations; the Webiro admin menu and settings panel follow the site language.
* Custom CSS settings fields now use the WordPress code editor (CodeMirror) on Webiro settings screens.
* Branded login: removed the logo and heading blocks and the forgot-password link; credit now defaults to "Built with ❤️ by Webiro".

= 1.0.0 =
* Initial release: admin dashboard, settings API, branding, typography, custom login, site manager role, system status, LiteSpeed and WooCommerce integration hooks.

== Copyright ==

Webiro Core is distributed under the terms of the GNU GPL v2 or later.
