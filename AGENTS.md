# AGENTS.md — Working in this repository

This file orients coding agents and contributors before changing code.

## Repository purpose

Monorepo for the **Webiro WordPress Starter Kit**:

| Path | Package | Slug / text domain | Version source |
| --- | --- | --- | --- |
| `theme/webiro-starter-kit` | Classic hybrid WordPress theme | `webiro-starter-kit` | `style.css` + `inc/version.php` |
| `plugin/webiro-core` | Theme-independent utility plugin | `webiro-core` | `webiro-core.php` header + `WEBIRO_CORE_VERSION` |

The two packages are released independently and can be installed separately. They are versioned independently with SemVer.

## Golden rules

1. **No runtime build steps.** Production sites run on plain cPanel hosting. All CSS/JS must be precompiled and committed under the package directories. Never add a CDN or external asset URL.
2. **Never generate or overwrite `theme/webiro-starter-kit/assets/custom/app.css` or `assets/custom/app.js`.** They are reserved for project-specific overrides and are hand-edited only.
3. **The theme must work without the plugin**, and the plugin must work without the theme. Guard every cross-package call with `function_exists()` / `defined()`.
4. **No secrets, credentials, ZIP archives, `node_modules`, or `dist` in git.** `.gitignore` covers build output.
5. **Never create default administrator accounts or hardcoded passwords.** The Site Manager role is granted only by an existing administrator.
6. **Keep the branded login on standard WordPress authentication.** The login form posts to `wp-login.php`; `wp-login.php` is never renamed or blocked.
7. **Do not weaken the Site Manager restrictions.** It must never gain plugin/theme installation, core updates, file editing, administrator management, role promotion, or self-role changes.
8. **Keep versions synchronized inside each package.** When bumping a package, update its header, PHP constant, `readme.txt` Stable tag, `CHANGELOG.md`, and regenerate the POT if strings changed.
9. **Use Conventional Commits** (`feat(theme): ...`, `fix(core): ...`, `docs: ...`, `build: ...`, `ci: ...`, `chore: ...`). One logical change per commit.
10. **Review diffs before committing.** Run `npm run build`, `npm run validate`, and `npm run package` before pushing.

## Package ownership boundaries

| Concern | Theme | Plugin |
| --- | --- | --- |
| Layout, templates, frontend assets | ✅ | — |
| Local font files and frontend typography | ✅ | — |
| Theme design tokens / CSS fallbacks | ✅ | — |
| Branding settings, admin branding, login branding | fallback defaults | ✅ |
| Settings API, admin dashboard, system status | — | ✅ |
| Custom login route (`/wb-admin`) | font loading only | ✅ |
| Roles and capability hardening | — | ✅ |
| WooCommerce presentation (templates + CSS) | ✅ | role caps + HPOS declaration |
| SEO plugin compatibility | ✅ | diagnostics only |

## Where things live

### Theme

- `functions.php` — wires feature files, no logic.
- `inc/setup.php` — theme supports, menus, image sizes, sidebars.
- `inc/enqueue.php` — frontend, admin, login and editor asset loading.
- `inc/template-functions.php` — branding resolution, layout helpers.
- `inc/template-tags.php` — posting metadata, pagination, breadcrumbs, language switcher.
- `inc/compatibility/` — SEO, LiteSpeed, WPML/Polylang integration.
- `inc/integrations/core.php` — guarded bridge to Webiro Core.
- `inc/woocommerce/` — hooks and CSS only; no template overrides.
- `assets/src/css/tailwind.css` and `editor.css` — Tailwind v4 sources.
- `assets/src/js/app.js` — source for `assets/js/app.js`.
- `assets/custom/` — **hand-maintained project overrides; never touched by tooling.**

### Plugin

- `webiro-core.php` — constants, explicit include list, activation/deactivation hooks.
- `includes/functions.php` — public API (`webiro_core_get_option`, `webiro_core_get_branding`, `webiro_core_login_url`, `webiro_core_update_option`, `webiro_core_get_credit_html`).
- `includes/settings/` — settings registry and schema files (`schema-*.php`).
- `includes/branding/` — resolved branding, CSS variables, JS config.
- `includes/login/` — rewrite rule, login URL filter, branded template rendering.
- `includes/roles/` — role definition, `map_meta_cap`, role-assignment guards.
- `includes/system/` — read-only diagnostics.
- `includes/admin/` — menu registration, scoped assets, admin branding.
- `includes/compatibility/` and `includes/integrations/` — LiteSpeed and WooCommerce.
- `admin/pages/` — dashboard, settings and login templates.
- `admin/assets/src/` — **source** CSS/JS; `admin/assets/{css,js}/` are built and committed outputs.

### Tooling

- `tooling/build/build-theme.mjs` — Tailwind v4 CLI + esbuild for the theme.
- `tooling/build/build-plugin.mjs` — esbuild minification for plugin admin assets.
- `tooling/build/validate.mjs` — versions, required files, forbidden remote asset scan.
- `tooling/build/package.mjs` — builds ZIPs with one top-level folder and normalized timestamps.
- `tooling/build/make-pot.mjs` — regenerates both `.pot` files.
- `tooling/build/release-notes.mjs` — GitHub Release body.
- `.github/workflows/release.yml` — builds and publishes both ZIPs on every push to `main`.

## Common commands

```bash
npm install            # first time only
npm run build          # compile theme + plugin assets
npm run build:theme
npm run build:plugin
npm run validate       # integrity checks; must pass before push
npm run package        # creates dist/webiro-starter-kit.zip and dist/webiro-core.zip
npm run release:notes  # local preview of release notes (requires GITHUB_* env vars)
```

There is no PHP test harness in the repository. Before pushing, at minimum run `php -l` on changed PHP files, `npm run build`, `npm run validate`, and `npm run package`. Inspect `unzip -l dist/*.zip` to confirm package contents.

## Extension points

- **Settings:** `add_action( 'webiro_core_register_settings', function ( $settings ) { ... } )` — register tabs, sections and fields using the documented field types in `docs/settings-api.md`.
- **Lifecycle:** `webiro_core_loaded`, `webiro_core_activated`, `webiro_core_deactivated`, `webiro_core_woocommerce_loaded`, `webiro_core_settings_saved`.
- **Filters:** `webiro_core_branding`, `webiro_core_branding_css`, `webiro_core_options`, `webiro_core_login_url`, `webiro_core_login_slug`, `webiro_core_custom_login_enabled`, `webiro_core_site_manager_capabilities`, `webiro_core_system_status`, `webiro_theme_localized_data`, `webiro_theme_branding`, `webiro_theme_has_sidebar`.

## Release checklist

1. Bump the affected package version(s) in all required locations.
2. Add a dated entry to `CHANGELOG.md` (and the package `readme.txt`).
3. Run `node tooling/build/make-pot.mjs` if UI strings changed.
4. Run `npm run build && npm run validate && npm run package`.
5. Commit with Conventional Commits and push to `main`; the workflow creates the GitHub Release and uploads both ZIPs.
