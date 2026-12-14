# Troubleshooting

## Login

### Branded login page returns 404

- Pretty permalinks are required for `/wb-admin/`. Visit **Settings → Permalinks** and click Save to flush rewrite rules.
- On plain permalinks use `/?webiro_login=1`.
- Confirm Webiro Core is active and **Enable branded login page** is on.
- If the slug was changed, ensure it is not reserved (`admin`, `login`, `wp-admin`, etc.). The sanitizer rejects reserved slugs and keeps the old value with an error notice.

### Redirect loop on login

- Visit `/wp-login.php` directly.
- Disable branded login under **Webiro → Settings → General**, or add `define( 'WEBIRO_DISABLE_CUSTOM_LOGIN', true );` to `wp-config.php`.
- Check for a security plugin that redirects all `wp-login.php` requests or renames the login URL. Leave the security plugin's login URL intact or disable branded login.
- Ensure the `home` and `siteurl` options match the actual domain (including HTTPS and www/non-www).

### Login error message not shown / stays on wp-login.php

The failure redirect only applies to submissions from the branded template (hidden `webiro_login` marker). Submissions from `wp-login.php` or a third-party login form use core/plugin error handling by design. If 2FA is active, the challenge typically renders on `wp-login.php`; complete it there.

### Password reset link opens wp-login.php

Expected. Password reset and reset confirmation deliberately use WordPress core screens so security plugins and email flows work. Links on the branded page point to the standard lost-password flow.

### Custom login CSS not applied

- Confirm CSS is saved in **Webiro → Settings → Customization → Login CSS** and saved with `manage_webiro`.
- Clear page caches; `/wb-admin` sends no-cache headers but a host-level proxy might cache it.
- Check selectors: the branded form uses `#webiro-login-form`, fallback uses `body.login` / `#loginform`.

### Site manager cannot open Webiro settings

- Account must have the `webiro_site_manager` role and the plugin must be active.
- Check **Webiro → Settings → System** for the role version/user count.
- Re-activate or update the plugin to refresh capabilities if the role was manually modified.

## Branding and styling

### Colors or fonts did not update

- LiteSpeed is purged automatically on Webiro settings save. Other caches (host, Cloudflare, optimization plugins) must be cleared manually.
- Confirm `assets/custom/app.css` does not override `--wb-*` variables or use `!important` color rules.
- Without Webiro Core the theme ignores plugin-like settings and uses `assets/css/branding.css`; install the plugin or edit the fallback tokens.

### Fonts render as system fallback

- Verify `assets/fonts/Vazirmatn-Variable.woff2` and `Inter-Variable.woff2` exist in the deployed theme.
- Check browser DevTools Network for 404s on `assets/css/fonts.css` and the font files.
- If using a custom stack, ensure the font family is installed locally or bundled by the project; sanitization strips disallowed characters.

### Tailwind classes in custom PHP/JS are missing

- Tailwind scans PHP files and `assets/custom/app.js`; classes added dynamically only through filters or remote scripts are not detected. Add `@source` entries in `assets/src/css/tailwind.css` or write plain CSS in `assets/custom/app.css`.
- Rebuild with `npm run build:theme` after editing sources.

## Admin dashboard

### Webiro menu is missing

- The current user needs `manage_webiro`. Administrators receive it on activation. Check role/capability plugins that may strip capabilities.
- Ensure Webiro Core is active and `plugins_loaded` bootstrap ran; look for PHP fatals in the error log.

### Media picker/image fields do nothing

- The settings page enqueues `wp_enqueue_media()`. A plugin that deregisters admin scripts or blocks `wp.media` can break it.
- Enter an image URL manually as a fallback; the URL is validated on save.

### Settings save shows “not allowed” / capability error

- The option-page capability is `manage_webiro`. Confirm the user's role has it.
- Ensure a security plugin is not blocking `options.php` for non-administrators.

## Site Manager restrictions

### Site manager can see update/plugin screens but actions fail

Capabilities hide or reject actions; direct URLs and REST still checks capabilities and `map_meta_cap`. If an action succeeds that should not, inspect custom role-manager or membership plugins that may add capabilities back, and verify Webiro Core is active.

### Site manager cannot edit an administrator

This is intentional. `map_meta_cap` denies `edit_user`, `delete_user` and `remove_user` against users with `manage_options`, `activate_plugins` or super-admin status. Use an administrator account.

### Site manager cannot change their own role

Intentional. `promote_user` is denied for site managers and profile updates reject role changes.

## WooCommerce

### Store pages show the sidebar or odd layout

- Ensure `inc/woocommerce/` files are present and WooCommerce is active when the theme loads.
- Child theme overrides may conflict; disable overrides temporarily.
- Clear WooCommerce transients/caches after template changes.

### Cart/checkout pages cached

- Verify LiteSpeed is detected and that `litespeed_control_set_nocache` is honored; exclude the pages in LiteSpeed settings if another optimization plugin or proxy caches them.
- Do not cache logged-in user pages.

## Build and release

| Symptom | Fix |
| --- | --- |
| `Cannot find module 'tailwindcss'` | Run `npm install` from repo root. |
| `node_modules/.bin/tailwindcss` missing | Reinstall dependencies; build script requires the local binary. |
| Validation: version mismatch | Sync `style.css`/`inc/version.php` or plugin header/`WEBIRO_CORE_VERSION`. |
| Validation: changelog missing | Add `[version]` entry for theme or plugin version in `CHANGELOG.md`. |
| Validation: forbidden remote URL | Remove CDN reference and use local bundled asset. |
| Packaging: top-level folder error | Ensure ZIP staging was not manually modified; rerun `npm run package` from a clean `dist/`. |
| Workflow fails on `npm ci` | Commit an in-sync `package-lock.json` or run `npm install`. |
| Release not created | Check Actions permissions (`contents: write`), branch is `main`, and `gh release create` logs. |

## Diagnostics

**Webiro → Settings → System** shows Webiro/theme/plugin versions, PHP, database, limits, HTTPS status, hardening flags, detected integrations and active plugins. Use **Copy report** when requesting support; it contains no secrets.

For PHP errors, enable `WP_DEBUG` and `WP_DEBUG_LOG` temporarily on staging, reproduce, then read `wp-content/debug.log` and revert the constants. Never leave debug display enabled in production.
