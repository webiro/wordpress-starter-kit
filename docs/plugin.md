# Plugin Reference

Package: `plugin/webiro-core` · Text domain: `webiro-core` · Version: `1.0.0`

## Constants

| Constant | Value |
| --- | --- |
| `WEBIRO_CORE_VERSION` | `1.0.0` |
| `WEBIRO_CORE_FILE` | Main plugin file path |
| `WEBIRO_CORE_DIR` | Plugin directory with trailing slash |
| `WEBIRO_CORE_URL` | Plugin URL with trailing slash |
| `WEBIRO_CORE_BASENAME` | Plugin basename |
| `WEBIRO_CORE_OPTION` | `webiro_core_settings` |
| `WEBIRO_CORE_SETTINGS_GROUP` | `webiro_core_settings_group` |
| `WEBIRO_CORE_ROLE` | `webiro_site_manager` |
| `WEBIRO_CORE_CAPABILITY` | `manage_webiro` |

## Lifecycle

- **Activation** (`webiro_core_activate`): installs/refreshes the Site Manager role, grants `manage_webiro` to administrators, registers and flushes the login rewrite rule, fires `webiro_core_activated`.
- **Deactivation** (`webiro_core_deactivate`): flushes rewrite rules, fires `webiro_core_deactivated`; keeps settings and roles.
- **Bootstrap** (`plugins_loaded` priority 10): loads text domain, initializes modules, fires `webiro_core_loaded` with the settings registry.

## Modules

| Class | Responsibility |
| --- | --- |
| `Webiro_Core_Settings` | Schema registry, Settings API registration, sanitization |
| `Webiro_Core_Branding` | Resolved branding, CSS variables, JS config, logos |
| `Webiro_Core_Roles` | Role creation and capability hardening |
| `Webiro_Core_Login` | Route, login URL filter, template rendering, failure redirect |
| `Webiro_Core_System_Status` | Read-only diagnostics and System tab |
| `Webiro_Core_Admin_Menu` | Webiro menu, dashboard/settings routing, body class |
| `Webiro_Core_Admin_Assets` | Scoped admin/login assets and localization |
| `Webiro_Core_Admin_Branding` | Admin footer, login header/body/fallback styling |
| `Webiro_Core_LiteSpeed` | Cache purge after settings changes |
| `Webiro_Core_WooCommerce` | HPOS compatibility declaration, loaded action |

## Public API

Defined in `includes/functions.php`:

```php
webiro_core_get_option( string $key, mixed $default = null ): mixed
webiro_core_get_settings(): array
webiro_core_get_branding( ?string $key = null ): mixed
webiro_core_get_brand_name(): string
webiro_core_login_url( string $redirect = '' ): string
webiro_core_is_custom_login_enabled(): bool
webiro_core_get_credit_html(): string
webiro_core_update_option( string $key, mixed $value ): bool
```

`webiro_core_update_option()` sanitizes using the field definition when the key is registered and preserves other keys. Prefer it over `update_option( 'webiro_core_settings', ... )`.

## Admin pages

- **Webiro** top-level menu (capability `manage_webiro`, icon `admin/assets/images/webiro-icon.svg`, position 3).
- Dashboard: `admin/pages/dashboard.php`.
- Settings: `admin/pages/settings.php`; tabs are driven by the settings registry.
- System tab rendered by `Webiro_Core_System_Status::render()`.

Capability checks occur in `add_menu_page`, `render_dashboard`, `render_settings` and `render()`. Settings saves via `options.php` are protected by the WordPress Settings API nonce and option-page capability filter returning `manage_webiro`.

## Default attribution

`credit_text` default is `Designed & Developed by Webiro`, `credit_url` default is `https://webiro.ir`, joined with an em dash when rendered:

```text
Designed & Developed by Webiro — https://webiro.ir
```

## Uninstall

`uninstall.php` runs only on plugin deletion (guarded by `WP_UNINSTALL_PLUGIN`):

- deletes `webiro_core_settings` and `webiro_core_role_version`;
- removes `manage_webiro` from the administrator role;
- removes `webiro_site_manager` only when no user is assigned to it;
- repeats option cleanup for each site on multisite.

It does not delete content, users or third-party data.

## Integration with the theme

The plugin has no theme dependency. The theme calls `webiro_core_get_branding()` only after `function_exists()` checks. Theme modules do not affect plugin admin screens.
