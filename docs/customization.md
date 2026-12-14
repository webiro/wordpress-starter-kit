# Customization

This guide describes safe ways to adapt the starter kit per client project without blocking future upstream updates.

## Preferred order of customization

1. **Settings** — branding colors, logos, typography, login, custom admin/login CSS, attribution.
2. **Preserved custom assets** — `theme/webiro-starter-kit/assets/custom/app.css` and `app.js`.
3. **Components, sections and patterns** — compose pages from the bundled library before writing new layouts.
4. **Child theme** — copy `scaffolds/client-child-theme/` for template overrides and project-only code.
5. **Companion plugin** — business logic, custom post types, settings extensions.
6. **Fork/upstream patch** — only for changes that must ship to all projects; follow the repo build and release process.

## Start from the child theme scaffold

```bash
cp -R scaffolds/client-child-theme wp-content/themes/<client-slug>
```

Rename the folder and update `Theme Name` / `Text Domain`. The child inherits
templates, components, section parts and patterns automatically. See
[using-in-a-project.md](using-in-a-project.md) for the full intake and handover
workflow.

## Preserved custom assets

```text
theme/webiro-starter-kit/assets/custom/app.css
theme/webiro-starter-kit/assets/custom/app.js
```

- Enqueued after compiled theme assets (`webiro-app`).
- `app.css` is scanned by Tailwind during `npm run build`, so utility classes used only there are included in `assets/css/app.css`.
- `app.js` is plain browser JavaScript; it loads after `assets/js/app.js` and has access to `window.webiroTheme`.
- Tooling never writes these files. Do not move project CSS into `assets/src/`.
- Both are excluded from LiteSpeed CSS/JS combination.

Example `app.css`:

```css
/* WEBIRO CUSTOM — project overrides */
.wb-site-header {
  box-shadow: 0 8px 24px rgb(2 8 23 / 0.08);
}

@media (max-width: 640px) {
  .wb-hero-title {
    font-size: 2rem;
  }
}
```

## Careful with Tailwind utilities in custom files

Tailwind v4 scans `assets/custom/app.js` and PHP templates. If you add a utility class only through a PHP filter or external script, add a matching `@source` entry or write the rule in `app.css` as plain CSS.

## Child theme

```text
wp-content/themes/client-theme/
├── style.css
├── functions.php
└── (overridden templates)
```

Start from `scaffolds/client-child-theme/`; the example below shows the minimum
required header if you create one manually.

`style.css`:

```css
/*
Theme Name: Client Theme
Template: webiro-starter-kit
Version: 1.0.0
Text Domain: client-theme
*/
```

Override only the templates you must change; inherited templates continue to use the parent theme. The parent's `assets/custom/` files still load from the parent directory. If you prefer child-only overrides, enqueue your own `assets/custom.css` from the child `functions.php` after the parent styles.

## Hooks for common changes

| Goal | Hook |
| --- | --- |
| Change container width | Filter/override `webiro_theme_container_class()` or adjust `--wb-container` in custom CSS |
| Hide/show sidebar | `webiro_theme_has_sidebar` |
| Change excerpt length | `webiro_theme_excerpt_length` |
| Add localized frontend data | `webiro_theme_localized_data` |
| Override branding values from code | `webiro_theme_branding` (theme) / `webiro_core_branding` (plugin) |
| Add settings | `webiro_core_register_settings` |
| Add system diagnostics | `webiro_core_system_status` |
| Adjust login URL/slug | `webiro_core_login_url`, `webiro_core_login_slug` |
| Adjust admin typography application | `webiro_core_apply_admin_typography` |
| Set contact email, phone, address and hours | `webiro_theme_contact_details` |
| Add a contact form shortcode | `webiro_theme_contact_form` |
| Add sections after the front page content | `webiro_front_page_after_content` |
| Add sections after About/Contact content | `webiro_about_after_content`, `webiro_contact_after_content` |

## Coming Soon mode

**Webiro → Settings → General → Coming Soon mode** can be toggled without code:

- **Enable** — logged-out visitors receive the Coming Soon landing page
  (`template-parts/ui/coming-soon.php` in the theme) with HTTP 503 instead of
  the site. Logged-in users always see the real site; wp-admin, login,
  WP-CLI, cron and REST are never intercepted.
- **Title / message** — heading and intro text shown on the landing page.
- **Launch date (optional)** — when set, a countdown (days/hours/minutes/
  seconds) is rendered; leave empty to hide it.

The landing page is overrideable per variant rules: copy
`template-parts/ui/coming-soon.php` into a child theme to restyle it.

## Adding custom CSS without code editing

**Webiro → Settings → Customization** provides:

- **Admin CSS** — scoped to `.webiro-admin`; intended for minor adjustments to Webiro admin screens only. Do not use it to hide security/update controls.
- **Login CSS** — applied on branded and fallback login pages; scope selectors to `.wb-login` / `body.login`.

For frontend project CSS, always use `assets/custom/app.css`.

## Adding a custom page template

1. Create `page-templates/landing.php` in a child theme (or project fork) with `Template Name: Landing` and `Template Post Type: page`.
2. Use `get_header()`/`get_footer()` or a standalone document if a canvas layout is needed.
3. Escape output and reuse helper classes where possible.
4. Run `npm run build` so Tailwind picks up new classes in the template.

## Settings extension example

See [settings-api.md](settings-api.md) for the full example. Keep field ids globally unique and prefixed for project-specific fields (`client_phone`, not `phone`), because all fields share one option array.

## Branding a client project checklist

- [ ] Replace `brand_name`, logos and palette in Webiro settings.
- [ ] Verify credit text/URL or disable attribution.
- [ ] Add project CSS/JS to `assets/custom/`.
- [ ] Test RTL and LTR on mobile and desktop.
- [ ] Test login success, failure, logout and lost password.
- [ ] Verify Site Manager restrictions with a test account.
- [ ] Check WooCommerce cart/checkout if the store is enabled.
- [ ] Clear LiteSpeed/other caches.
- [ ] Run `npm run validate` and inspect package contents before deployment.
