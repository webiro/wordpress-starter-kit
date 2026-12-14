# Custom Login

The branded login is a presentation layer at `/wb-admin/` (configurable slug). It does **not** replace WordPress authentication.

## How it works

1. On activation and on settings changes, `Webiro_Core_Login` registers a rewrite rule: `^<slug>/?$` → `index.php?webiro_login=1`.
2. `template_redirect` (priority 1) detects the query var, sends `nocache_headers()` and a LiteSpeed non-cache action, then includes `admin/pages/login.php`.
3. The template loads login assets via `do_action( 'login_enqueue_scripts' )`, prints styles/head, and renders `wp_login_form()`.
4. `wp_login_form()` posts to `wp-login.php` (WordPress default `action`). Standard cookies, nonces, `authenticate` filters, rate limiters, 2FA challenges and security plugin hooks execute exactly as on the default login form.
5. A hidden `webiro_login=1` marker is printed inside the form through the `login_form` action. On `wp_login_failed`, if the marker is present (and the request is not XML-RPC/REST), the visitor is redirected to `/wb-admin/?login=failed` with a generic error message.
6. Logged-in users visiting the login route are redirected to a validated `redirect_to` target or the dashboard.
7. `login_url` is filtered so core-generated login links and `auth_redirect()` point to the branded route with the original `redirect_to`. `wp_lostpassword_url()` links target `wp-login.php?action=lostpassword` with the branded route as return destination.

## Settings

**Webiro → Settings → General → Login access**

- **Enable branded login page** — toggles the route and `login_url` filter.
- **Login slug** — defaults to `wb-admin`. Sanitized with `sanitize_title`; empty and reserved paths are rejected. Changing the slug or enabled state flushes rewrite rules via `update_option_webiro_core_settings`.

On plain permalinks, the URL falls back to `/?webiro_login=1`.

## `wp-login.php` remains available

The plugin never renames, blocks, hides or redirects `wp-login.php`. It stays reachable for:

- emergency administrator access;
- password reset and password reset confirmation;
- 2FA/second-factor challenge screens;
- security plugin rate limiting, CAPTCHA and lockout flows;
- plugin conflict testing.

`wp-login.php` receives the same `webiro-login` stylesheet and `webiro-login-fallback` body class, with CSS selecting the login logo and colors so fallback pages look consistent.

## Failure and loop prevention

- Failed logins from the branded form redirect to the branded page with `?login=failed`. The error message is generic (“The username or password is incorrect”) and does not reveal whether an account exists.
- Failures from `wp-login.php` itself stay on `wp-login.php` (no marker) so core and security plugin error handling is unchanged.
- XML-RPC and REST requests never receive the failure redirect.
- Logged-in visitors to the custom route redirect to `admin_url()` if no safe target exists.
- Redirect targets are validated with `wp_validate_redirect()`, preventing open redirects.
- If the route is disabled or `WEBIRO_DISABLE_CUSTOM_LOGIN` is true, `is_enabled()` returns false: no rewrite rule is registered, `login_url` filtering is skipped and the template refuses to render.

## Emergency recovery

If the branded page or a security plugin conflicts with it:

1. Go directly to `https://example.com/wp-login.php`.
2. Log in and disable the branded login under **Webiro → Settings → General**, **or**
3. Add to `wp-config.php`:

```php
define( 'WEBIRO_DISABLE_CUSTOM_LOGIN', true );
```

This disables the branded route and URL filtering immediately while keeping the plugin, settings and role active. To change the slug without admin access, update the `login_slug` key in the `webiro_core_settings` option (or disable the feature via the constant first), then save permalinks.

If the rewrite rule returns 404 after a migration or permalink change, visit **Settings → Permalinks** and click Save, or deactivate/reactivate the plugin.

## Filters

- `webiro_core_custom_login_enabled` — force enable/disable without changing the setting.
- `webiro_core_login_slug` — filter the resolved slug.
- `webiro_core_login_url` — filter the final branded login URL.

## Custom styling

**Webiro → Settings → Customization → Login CSS** is scoped to the branded login page and the login stylesheet output. Use it for minor brand adjustments; structural changes belong in a project-specific stylesheet or override of `admin/assets/src/css/login.css` with your build.

## Password visibility toggle

`admin/assets/js/login.js` adds an accessible show/hide button next to `#user_pass`. It never reads, stores or transmits credentials and does not intercept form submission. If JavaScript is disabled, the standard password field works normally.
