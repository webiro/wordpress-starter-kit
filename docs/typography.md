# Typography

Webiro bundles fonts locally and never contacts a font CDN.

## Bundled fonts

| Font | File | Coverage | License |
| --- | --- | --- | --- |
| Vazirmatn Variable | `theme/.../assets/fonts/Vazirmatn-Variable.woff2` | Persian, Arabic, Latin | SIL OFL 1.1 (`Vazirmatn-OFL.txt`) |
| Inter Variable | `theme/.../assets/fonts/Inter-Variable.woff2` | Latin | SIL OFL 1.1 (`Inter-LICENSE.txt`) |

Both are registered in `assets/css/fonts.css` with `font-weight: 100 900`, `font-style: normal`, `font-display: swap` and `format("woff2-variations")`. The theme preloads Vazirmatn on the frontend.

## Available stacks

Webiro Core exposes four choices per family (body, heading, admin/login):

| Choice | Resolved stack |
| --- | --- |
| `vazirmatn` (default) | `"Vazirmatn", "Inter", system-ui, -apple-system, "Segoe UI", sans-serif` |
| `inter` | `"Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif` |
| `system` | `system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif` |
| `custom` | Value of `custom_font_stack`; falls back to Vazirmatn if empty |

The custom stack is sanitized to letters, numbers, spaces, commas, hyphens, underscores, dots and quotes. Supply a complete CSS `font-family` value.

Base font size is configurable from 12–24 px (default 16 px) and emitted as `--wb-font-size-base`.

## Where fonts are applied

- **Frontend:** `assets/css/app.css` sets `body` to `--wb-font-body`, headings to `--wb-font-heading`, and base size to `--wb-font-size-base`. Plugin variables override theme defaults.
- **Block editor:** `assets/css/editor.css` mirrors frontend typography inside `.editor-styles-wrapper`; plugin editor variables override defaults.
- **Admin:** The theme enqueues `fonts.css` on `admin_enqueue_scripts`. With the plugin active, `--wb-font-admin` is applied to `body.wp-admin` (disable via `webiro_core_apply_admin_typography`). Without the plugin, the theme applies Vazirmatn to `body.wp-admin`.
- **Login:** The theme enqueues `fonts.css` on `login_enqueue_scripts`. The plugin's login CSS uses `var(--wb-font-admin, …)` for the branded template and `wp-login.php` fallback. Without the plugin the theme applies Vazirmatn to `body.login`.

## Replacing fonts for a project

1. Add WOFF2 files under `assets/fonts/` (keep licenses alongside).
2. Update or extend `@font-face` rules in `assets/css/fonts.css`.
3. Either choose **Custom stack** in **Webiro → Settings → Typography** with `"NewFont", ...`, or update the fallback stacks in `assets/css/branding.css`.
4. Update preload in `inc/enqueue.php` if the primary font changes.
5. Rebuild (`npm run build`) and validate (`npm run validate`) — no remote CDN URLs may be introduced.

## Persian / Arabic / English

Vazirmatn covers Persian and Arabic glyphs and pairs with Inter for Latin. For mixed-direction content, WordPress/RTL locale sets the document direction and `assets/css/rtl.css` corrects direction-specific layout; typography relies on logical properties so line-height and spacing hold in both directions.

## Performance notes

- Only the primary font is preloaded to avoid competing with render-blocking CSS.
- Fonts use `font-display: swap` so text remains readable during load.
- Variable fonts avoid multiple weight files.
- Fonts are served from the local WordPress uploads/theme path with no cross-origin request.
