# Development

## Setup

```bash
git clone https://github.com/webiro/wordpress-starter-kit.git
cd wordpress-starter-kit
npm install
npm run build
npm run validate
```

Use a local WordPress environment (Local, Docker, MAMP, Valet, etc.) and symlink or copy:

- `theme/webiro-starter-kit` → `wp-content/themes/webiro-starter-kit`
- `plugin/webiro-core` → `wp-content/plugins/webiro-core`

Symlinks are convenient during development; release ZIPs contain real files.

## Commands

| Command | Purpose |
| --- | --- |
| `npm run build` | Theme Tailwind/JS + plugin admin assets |
| `npm run build:theme` | Theme only |
| `npm run build:plugin` | Plugin admin assets only |
| `npm run dev` | Watch mode for both packages |
| `npm run validate` | Versions, required files, changelog, CDN scan |
| `npm run package` | Build deterministic ZIPs in `dist/` |
| `npm run release:notes` | Preview GitHub Release Markdown |
| `node tooling/build/make-pot.mjs` | Regenerate `.pot` files |
| `npm run docker:setup` | Start WordPress/MariaDB and install/activate both packages |
| `npm run docker:down` / `docker:reset` | Stop the test site / destroy its volumes |
| `npm run docker:wp -- <args>` | Run WP-CLI inside the test site |

The Docker stack is documented in [docker.md](docker.md). It mounts the theme and plugin directly from the checkout.

## PHP checks

```bash
find theme plugin -name '*.php' -print0 | xargs -0 -n1 php -l
```

Run this before committing any PHP change. The repository intentionally has no PHPUnit suite; test behaviour in a real WordPress install, including:

- theme with plugin inactive;
- plugin with a default theme;
- login success, failure, logout, lost password;
- Site Manager restrictions (direct URLs and REST);
- RTL locale rendering;
- WooCommerce cart/checkout if WooCommerce is active.

## Coding conventions

- PHP: WordPress Coding Standards style — tabs, Yoda conditions where practical, `defined( 'ABSPATH' ) || exit;`, prefixed functions (`webiro_*`), guarded includes, docblocks on public functions.
- JavaScript: vanilla ES2020, IIFE bundles, no framework, progressive enhancement.
- CSS: Tailwind utilities in templates, component rules in the Tailwind source, logical properties for directionality, no hardcoded brand colors (use `var(--wb-*)`).
- Templates: escape output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`); do not echo raw settings.
- Text domain: `webiro-starter-kit` or `webiro-core`; never reuse another package's domain.
- Avoid remote URLs for fonts, scripts, styles or images.

## Asset workflow

Theme sources:

```text
assets/src/css/tailwind.css  -> assets/css/app.css
assets/src/css/editor.css    -> assets/css/editor.css
assets/src/js/app.js         -> assets/js/app.js
```

Plugin sources:

```text
admin/assets/src/css/*.css   -> admin/assets/css/*.css
admin/assets/src/js/*.js     -> admin/assets/js/*.js
```

Built files are committed for cPanel deployment. Sources are excluded from release ZIPs. The `assets/custom/` files are never build outputs; edit them by hand.

## Reusing components and patterns

Before creating a new layout, check `components/`, `template-parts/sections/` and
`patterns/` (see [components-and-patterns.md](components-and-patterns.md)). Add a
new reusable component only when the existing set cannot express the design;
otherwise keep the layout in the client child theme.

## Adding a template

1. Create the PHP file following the hierarchy (`archive-{post_type}.php`, `single-{post_type}.php`, etc.).
2. Use `get_header()`, `get_footer()`, `get_template_part()` and existing helpers.
3. Escape all dynamic output.
4. Test with no sidebar, with sidebar, RTL and long titles.
5. Run the build so Tailwind includes new utility classes, then validate.

Page templates live in `templates/` with a `Template Name:` header. Reusable
section parts live in `template-parts/sections/` and accept `$args` through
`get_template_part( ..., null, $args )`.

## Adding a settings field

See [settings-api.md](settings-api.md). Add fields to a schema file or register them from a companion plugin on `webiro_core_register_settings`. Never bypass sanitization by writing the option directly.

## Adding a public function

Add it to `plugin/includes/functions.php` only if it is a stable integration surface. Prefix with `webiro_core_`, document parameters and return values, and keep backward compatibility.

## Commit style

Conventional Commits, one concern per commit:

```text
feat(theme): add archive template
fix(core): prevent self role changes
docs: document login recovery
build: update Tailwind to 4.3.5
ci: upload both ZIPs on release
```

Do not commit `node_modules/`, `dist/`, `.DS_Store`, ZIP archives, credentials or generated editor caches.
