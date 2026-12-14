# Branding

Branding values are stored by Webiro Core in `webiro_core_settings` and resolved by `Webiro_Core_Branding`. The theme ships matching fallback tokens so both packages look consistent when used independently.

## Defaults

| Key | Default | Purpose |
| --- | --- | --- |
| `brand_name` | `Webiro` (theme fallback: site title) | Admin, login, dashboard, JS config |
| `brand_logo` | `''` | Admin/dashboard wordmark; login fallback |
| `login_logo` | `''` | Branded login logo; falls back to brand logo, then bundled SVG |
| `primary_color` | `#0b1f3a` | `--wb-color-primary` |
| `secondary_color` | `#12365f` | `--wb-color-secondary` |
| `accent_color` | `#16a3a3` | `--wb-color-accent` |
| `login_background_color` | `#0b1f3a` | `--wb-color-login-bg` |
| `credit_text` | `Designed & Developed by Webiro` | Admin/login footer |
| `credit_url` | `https://webiro.ir` | Linked from credit |
| `show_credit` | `1` | Toggle attribution output |

## CSS custom properties

Webiro Core prints a `<style id="webiro-branding-vars">` block on `wp_head` and `admin_head`:

```css
:root {
  --wb-color-primary: #0b1f3a;
  --wb-color-secondary: #12365f;
  --wb-color-accent: #16a3a3;
  --wb-color-login-bg: #0b1f3a;
  --wb-font-body: "Vazirmatn", "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
  --wb-font-heading: "Vazirmatn", "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
  --wb-font-admin: "Vazirmatn", "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
  --wb-font-size-base: 16px;
  --wb-brand-name: "Webiro";
}
```

In admin, when `webiro_core_apply_admin_typography` is true, it also prints `body.wp-admin { font-family: var(--wb-font-admin); }`. Editor variables are injected via an inline stylesheet on `enqueue_block_editor_assets`. The login stylesheet receives the variables inline via `wp_add_inline_style()`.

Theme fallback tokens live in `theme/webiro-starter-kit/assets/css/branding.css` and include surface, text, muted, border, radius and container variables not managed by the plugin.

## JavaScript

Frontend receives two objects:

- `window.webiroBranding` (plugin): `brandName`, `colors.{primary,secondary,accent}`, `fonts.{body,heading}`, `fontSizeBase`.
- `window.webiroTheme` (theme): `homeUrl`, `isRtl`, `messages`, `brand.{name,primary,secondary,accent,fontBody,fontHeading}`, `hasCore`.

Both are generated with `wp_json_encode` / `wp_localize_script` and contain no secrets.

## Logos

- Admin/dashboard logo: `brand_logo` → bundled `admin/assets/images/webiro-logo.svg`.
- Login logo: `login_logo` → `brand_logo` → bundled `admin/assets/images/webiro-logo.svg`.
- Frontend logo: standard WordPress custom logo (**Appearance → Customize → Site Identity**), not the plugin option.

Use the Media Library picker in **Webiro → Settings → Branding**. SVG uploads require WordPress's normal SVG handling or an uploaded PNG.

## Attribution

Rendered by `webiro_core_get_credit_html()` when `show_credit` is enabled:

```html
Designed & Developed by Webiro — <a href="https://webiro.ir" target="_blank" rel="noopener noreferrer">webiro.ir</a>
```

The admin footer is filtered via `admin_footer_text`. The branded login page and the `wp-login.php` fallback display the same HTML. Disable it by turning off **Show attribution** or filtering `webiro_core_branding` (`show_credit => false`).

## Per-project palette changes

1. Change colors under **Webiro → Settings → Branding** (preferred).
2. Or filter `webiro_core_branding` in a project plugin.
3. Update fallback values in `assets/css/branding.css` only if the theme is also used without the plugin.
4. After changing settings, LiteSpeed caches are purged automatically; clear any other page cache manually.

## Favicon and uploaded fonts

- **Favicon (PNG):** Settings → Branding → Identity accepts a PNG/ICO from the
  Media Library. When set it replaces the WordPress site icon on the frontend,
  admin and login (`<link rel="icon">`, printed by the branding module).
- **Uploaded custom font:** Settings → Typography → "Uploaded custom font"
  accepts WOFF2/WOFF/TTF/OTF files for weights 300/400/700 plus an
  apply-to scope (site frontend, admin & login, or both). The plugin emits
  `@font-face` rules for family `Webiro Custom Font` and leads the relevant
  `--wb-font-*` stacks with it. Files stay in the Media Library; nothing is
  loaded from external font services.
