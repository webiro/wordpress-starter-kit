# Settings API

Webiro Core stores all settings in the single option `webiro_core_settings` and registers it with the WordPress Settings API under group `webiro_core_settings_group`. The option is an associative array keyed by field id.

## Extending

Use the `webiro_core_register_settings` action, which fires once on `init` after built-in tabs/schemas are registered:

```php
add_action( 'webiro_core_register_settings', function ( Webiro_Core_Settings $settings ) {
    $settings->register_tab( 'client', array(
        'label'       => __( 'Client', 'my-plugin' ),
        'description' => __( 'Project-specific options.', 'my-plugin' ),
        'order'       => 35,
    ) );

    $settings->register_section( 'client', 'contact', array(
        'title'       => __( 'Contact details', 'my-plugin' ),
        'description' => __( 'Shown in the footer.', 'my-plugin' ),
    ) );

    $settings->register_field( 'client', 'contact', 'support_email', array(
        'label'       => __( 'Support email', 'my-plugin' ),
        'type'        => 'email',
        'default'     => '',
        'description' => __( 'Leave empty to hide.', 'my-plugin' ),
    ) );

    $settings->register_field( 'client', 'contact', 'show_phone', array(
        'label'   => __( 'Show phone number', 'my-plugin' ),
        'type'    => 'checkbox',
        'default' => 0,
    ) );
} );
```

Registered fields automatically appear on the matching tab, are saved through the shared option and receive default sanitization. Companion plugins can read them with `webiro_core_get_option( 'support_email' )`.

## Registry methods

- `register_tab( string $id, array $args )` — `label`, `description`, `order`, `render_callback` (if set, the tab renders custom content instead of a form).
- `register_section( string $tab_id, string $section_id, array $args )` — `title`, `description`.
- `register_field( string $tab_id, string $section_id, string $field_id, array $args )` — field definition.
- `get_tabs()`, `get_sections( $tab_id )`, `get_fields( $tab_id, $section_id )`, `get_field_by_key( $key )`, `get_defaults()`, `get_options()`, `get_option( $key, $default )`, `update_option( $key, $value )`.

Tab, section and field ids are sanitized with `sanitize_key()`. Field id doubles as the option storage key.

## Field definition

| Key | Default | Notes |
| --- | --- | --- |
| `id` / `key` | field id | Storage key is `key` |
| `label` | field id | Rendered in the table header and checkbox label |
| `description` | `''` | Allowed HTML via `wp_kses_post` |
| `type` | `text` | See types below |
| `default` | `''` | Merged at read time |
| `options` | `[]` | `value => label` for `select` |
| `sanitize_callback` | `null` | Receives `( $value, $field )`; may return `WP_Error` |
| `validate_callback` | `null` | Receives `( $value, $field )`; may return `WP_Error` |
| `render_callback` | `null` | Receives `( $value, $field )`; bypasses built-in input |
| `rows` | `5` | Textarea rows |
| `min` / `max` | `null` | Numeric bounds |
| `placeholder` | `''` | Input placeholder |

## Field types

| Type | Input | Default sanitization |
| --- | --- | --- |
| `text` | Text input | `sanitize_text_field` |
| `textarea` | Textarea | `sanitize_textarea_field` |
| `select` | Select | Must match an `options` key, else default |
| `checkbox` | Checkbox + hidden `0` | Boolean |
| `number` | Number input | Cast and clamped to `min`/`max`; non-numeric falls back to default |
| `color` | Color picker + hex code | `sanitize_hex_color`; invalid → `WP_Error` |
| `image` | URL + Media Library picker | `esc_url_raw`; invalid non-empty → `WP_Error` |
| `url` | Text input | `esc_url_raw`; invalid non-empty → `WP_Error` |
| `email` | Email input | `sanitize_email`; invalid non-empty → `WP_Error` |
| `css` | Textarea | `wp_strip_all_tags` (trusted `manage_webiro` users) |
| `font_stack` | Text input | Strips characters outside letters, numbers, spaces, commas, hyphens, underscores, dots, quotes |
| `login_slug` | Text input | `sanitize_title`; rejects empty and reserved paths (`wp-admin`, `wp-login`, `wp-content`, `wp-includes`, `admin`, `login`, `feed`, `xmlrpc`, `wp-json`) |
| `font` | Media-library URL field | Font files only (woff2/woff/ttf/otf/eot); used for uploaded custom fonts |
| `favicon` | Media-library URL field | PNG/ICO only; uploaded favicon overriding the site icon |
| `readonly` | Code display | Not intended for editable fields |

Checkbox fields render a hidden input with value `0` before the checkbox (`1`), so an unchecked box submits `0` rather than being absent.

## Save behaviour

1. `options.php` validates the nonce and checks `manage_webiro` through `option_page_capability_webiro_core_settings_group`.
2. `Webiro_Core_Settings::sanitize()` receives the submitted array.
3. For each registered field present in the input, the value is sanitized (then validated); invalid values add a settings error and leave the previous value unchanged.
4. Keys not present in the submission are preserved, so saving one tab never clears another tab's settings.
5. `webiro_core_settings_saved` fires with `( $sanitized, $raw_input )`.

## Option and branding filters

- `webiro_core_options` — all resolved options after defaults merge.
- `webiro_core_branding` — resolved branding array (colors, fonts, logos, credit).
- `webiro_core_branding_css` — generated CSS variable block.
- `webiro_core_apply_admin_typography` — return `false` to stop applying `--wb-font-admin` to `body.wp-admin`.
- `webiro_core_settings_saved` — side effects after save (use with care; runs during sanitization).

## Security notes

- Custom CSS is limited to users with `manage_webiro` and strips HTML tags to prevent breaking out of `<style>`.
- URL/email/color validation returns `WP_Error` messages surfaced via `add_settings_error`.
- The option is registered with `show_in_rest => false`.
- Never write the option directly without sanitization; use the Settings screen or `webiro_core_update_option()`.
