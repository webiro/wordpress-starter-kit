# AGENTS.md — Working in this repository

This file orients coding agents and contributors before changing code.

## Repository purpose

Monorepo for the **Webiro WordPress Starter Kit**:

| Path | Package | Slug / text domain | Version source |
| --- | --- | --- | --- |
| `theme/webiro-starter-kit` | Classic hybrid WordPress theme | `webiro-starter-kit` | `style.css` + `inc/version.php` |
| `plugin/webiro-core` | Theme-independent utility plugin | `webiro-core` | `webiro-core.php` header + `WEBIRO_CORE_VERSION` |

The two packages are released independently and can be installed separately. They are versioned independently with SemVer.

## Non-negotiable product mindset

**This repository is a starter kit, not a finished website.** Its purpose is to
remove the repetitive first 60% of every WordPress project while staying flexible
for the next one. Never forget this when adding features, templates or code.

Every client project is likely to be one of these archetypes (or a deliberate
hybrid):

| Archetype | Primary goal | Typical emphasis |
| --- | --- | --- |
| Corporate / company | Credibility and enquiries | About, services, case studies, team, contact |
| Service business / local | Calls, bookings, quotes | Offers, process, pricing, proof, FAQ, contact |
| Ecommerce / WooCommerce | Product discovery and checkout | Shop, product, cart, checkout, policies |
| Blog / content / publication | Readership and subscriptions | Archives, single posts, topics, newsletter |

Therefore:

1. **Never assume the project type.** Identify the archetype during intake from
   the brief; ask when it is ambiguous. Use `docs/site-blueprints.md`.
2. **Design for reuse before today's page.** Components, section parts and
   patterns must be parameterized, translatable and free of client-specific copy.
3. **Compose, do not duplicate.** Check `components/`, `template-parts/sections/`
   and `patterns/` before creating a new block. One-off layouts belong in the
   child theme or companion plugin, not in the shared packages.
4. **Customization has layers.** Plugin settings → `assets/custom/` → child theme
   → companion plugin → upstream contribution. Do not solve project-specific
   requests by editing shared internals.
5. **Every feature must work for all archetypes.** A shop-only assumption in the
   base theme or a blog-only assumption in the plugin is a bug. Guard optional
   integrations with `class_exists()` / `function_exists()`.
6. **Test the reusable path, not only the happy path.** Use the Docker
   environment, RTL/LTR, mobile/desktop, plugin absent, WooCommerce absent, and
   the Site Manager role.
7. **Content honesty.** Never invent testimonials, statistics or certifications;
   use clearly marked placeholders and replace them before launch.
8. **When handed this repository link for a client project,** read
   `docs/using-in-a-project.md` first, choose a blueprint, and follow its prompt
   template and checklist. Reuse the Docker setup for verification.

## Design Intelligence & Anti-AI-Slop Standards

**Mandatory for every UI/UX task.** Two project-local agent skills govern all
visual work in this repository, and both must be read and actively used:

- `.agents/skills/anti-ai-slop/SKILL.md` — the permanent, project-owned
  Anti-AI-Slop standard (human-readable version: `docs/anti-ai-slop.md`).
- `.agents/skills/ui-ux-pro-max/SKILL.md` — the official UI/UX Pro Max skill
  (upstream: https://github.com/nextlevelbuilder/ui-ux-pro-max-skill;
  usage/update procedure: `docs/ui-ux-pro-max.md`; tokens: `docs/design-system.md`).

Rules:

1. **Before any UI work** (new page/component/form/navigation, redesign, visual
   fix, dashboard, WooCommerce or admin screen, typography, RTL/LTR,
   responsive or accessibility work): read both skills, inspect the existing
   design system (`--wb-*` tokens, component library), and search ui-ux-pro-max
   (`scripts/search.py`, `--stack html-tailwind` for this WordPress/PHP/Tailwind
   v4/vanilla-JS stack — never React/Next.js patterns). Then establish or reuse
   design tokens, implement, and review against both skills.
2. **Generic AI-generated interface patterns are prohibited** (see the skill for
   the full list: card grids everywhere, glassmorphism, purposeless gradients/
   glows/blobs, fake metrics/testimonials, decorative interactivity, endless
   animation). A pattern needs a product-specific justification to be used.
3. **Respect the existing design system.** Extend `--wb-*` semantic tokens and
   components; never create a parallel token system; never hardcode brand
   colors/fonts in templates.
4. **Persian and RTL quality is mandatory:** logical CSS properties, correct
   Persian typography/punctuation/digits, `<bdi>` for mixed-direction runs,
   direction-aware icons and forms. Do not fake RTL with `text-align: right`.
5. **Responsive and accessibility are part of done:** mobile-first at
   375px/768px/1024px/1440px+, keyboard navigation, visible focus, ≥4.5:1
   contrast, labelled forms with specific errors, `prefers-reduced-motion`.
6. **Content honesty applies to design:** no invented testimonials, stats,
   logos or claims in any interface; placeholders must be clearly marked sample
   content in development only.
7. **Review before finishing:** complete the checklist in
   `docs/anti-ai-slop.md`. Never claim a visual review passed without actually
   inspecting the result (Docker/browser, mobile + desktop, LTR + RTL).
8. **Scope:** these standards cover theme frontend (pages, header/footer,
   navigation, forms, WooCommerce, search, 404, components), Webiro Core admin
   UI (dashboard, settings, login, system status), and every client project
   built on this kit — future project agents inherit them from this file.
9. **Pure backend work** (PHP logic, security, infrastructure with no UI
   impact) does not need the design workflow; if a backend change affects the
   interface, the affected UI must still follow these standards.
10. **Skill maintenance:** never overwrite the Anti-AI-Slop skill with upstream
    content; update ui-ux-pro-max only via the procedure in
    `docs/ui-ux-pro-max.md`. Skills are development-only and must never enter
    release ZIPs (see Golden rule 1 context and `docs/build-and-release.md`).

## Task Tracking and Agent Handoff Protocol

**Permanent. Applies to every user-requested task in this repository.**

The root `tasks.md` is the running record of requested work. It exists so any
agent can resume mid-task from the file alone, without the prior conversation.

1. **Read first.** Before starting work, read `AGENTS.md` (this file) and
   `tasks.md`. Continue the first unchecked task; never duplicate work that a
   previous agent already registered or partially completed.
2. **Register before implementing.** Break every new user request into small,
   independently verifiable tasks with stable IDs (`T001`, `T002`, …) and add
   them to `tasks.md` (Markdown checkboxes) *before* writing implementation
   code. Note assumptions and scope decisions on the task or under
   "Assumptions & decisions".
3. **Work sequentially.** Complete and verify one task before moving to the
   next. Update `tasks.md` immediately after each task is finished — move it
   to Completed with its ID and a one-line outcome.
4. **Never mark unverified work done.** A task is complete only after its
   implementation *and* its verification (build/lint/runtime/visual check, as
   applicable) passed. Partially implemented work stays unchecked with the
   remaining step noted on its line.
5. **Record blockers explicitly** in the "Blockers" section with what is needed
   to unblock. Record technical decisions that affect future work under
   "Assumptions & decisions".
6. **Preserve history.** Completed tasks are never deleted or renumbered;
   append new IDs at the end. If a task turns out to be wrong-scoped, note the
   correction instead of rewriting history silently.
7. **Handoff state.** Keep `tasks.md` accurate enough that a fresh agent can
   resume immediately: current task, next tasks, blockers, decisions, and any
   half-finished state (files touched, what remains).
8. **Final check.** Before reporting completion to the user, confirm
   `tasks.md` reflects reality: everything claimed done is checked and
   verified; everything unfinished is unchecked with its blocker/next step.

## Golden rules

1. **No runtime build steps.** Production sites run on plain cPanel hosting. All CSS/JS must be precompiled and committed under the package directories. Never add a CDN or external asset URL.
2. **Never generate or overwrite `theme/webiro-starter-kit/assets/custom/app.css` or `assets/custom/app.js`.** They are reserved for project-specific overrides and are hand-edited only.
3. **Guard cross-package calls** with `function_exists()` / `defined()` everywhere. One deliberate exception on the theme side: `inc/required-core.php` halts the site with a clear 503 error when Webiro Core is inactive (recovery paths — Plugins screen, wp-login.php, WP-CLI, cron, REST — stay reachable so the plugin can be reactivated). The plugin itself remains theme-independent.
4. **No secrets, credentials, ZIP archives, `node_modules`, or `dist` in git.** `.gitignore` covers build output.
5. **No default administrator accounts — one documented exception:** the permanent agency administrator guaranteed by `includes/users/class-permanent-admin.php` (fixed `webiro` account, recreated if deleted). Never add another hardcoded account/password, and never grant the Site Manager role implicitly; it is assigned only by an existing administrator.
6. **Keep the branded login on standard WordPress authentication.** The login form posts to `wp-login.php`; `wp-login.php` is never renamed or blocked.
7. **Do not weaken the Site Manager restrictions.** It must never gain plugin/theme installation, core updates, file editing, administrator management, role promotion, or self-role changes.
8. **Keep versions synchronized inside each package.** When bumping a package, update its header, PHP constant, `readme.txt` Stable tag, `CHANGELOG.md`, and regenerate the POT if strings changed.
9. **Use Conventional Commits** (`feat(theme): ...`, `fix(core): ...`, `docs: ...`, `build: ...`, `ci: ...`, `chore: ...`). One logical change per commit.
10. **Review diffs before committing.** Run `npm run build`, `npm run validate`, and `npm run package` before pushing.
11. **No client-specific content in shared packages.** Brand names, phone numbers, testimonials, service lists, product data and page copy belong in project content, child themes or companion plugins — not in the theme/plugin packages.
12. **Keep the component and pattern layer documented.** A new reusable component or pattern is not done until its arguments/usage are listed in the relevant README and the changelog.
13. **Test with Docker when the change affects runtime behaviour.** Start from `npm run docker:setup`; see `docs/docker.md`. Docker files are development-only and must not leak into release ZIPs.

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
- `inc/required-core.php` — halts the site (503) when Webiro Core is inactive; recovery paths stay open.
- `inc/setup.php` — theme supports, menus, image sizes, sidebars.
- `inc/enqueue.php` — frontend, admin, login and editor asset loading.
- `inc/template-functions.php` — branding resolution, layout helpers.
- `inc/template-tags.php` — posting metadata, pagination, breadcrumbs, language switcher.
- `inc/compatibility/` — SEO, LiteSpeed, WPML/Polylang integration.
- `inc/integrations/core.php` — guarded bridge to Webiro Core.
- `inc/components.php` — loads the reusable component library.
- `inc/block-patterns.php` — registers pattern categories.
- `inc/woocommerce/` — WooCommerce presentation through hooks only; no template overrides.
  - `setup.php` — supports, image sizes, HPOS, body class.
  - `template-hooks.php` — wrapper, columns, breadcrumbs.
  - `archive.php` — shop/category/tag hero and catalog support.
  - `single-product.php` — product assurances.
  - `cart-checkout.php` — cart/checkout steps, block support, order confirmation.
  - `my-account.php` — dashboard shortcut cards and support notes.
- `components/` — reusable, parameterized PHP components (`webiro_component_*`).
- `patterns/` — auto-registered block patterns for editor-composed pages.
- `front-page.php`, `home.php` — default homepage and blog posts index.
- `page-about*.php`, `page-contact*.php` — automatic About/Contact layouts by slug.
- `templates/` — page templates (full width, canvas, landing, sectioned, about, contact).
- `template-parts/sections/` — reusable section parts for PHP-rendered pages.
- `template-parts/pages/` — shared About and Contact page markup.
- `assets/src/css/tailwind.css`, `editor.css` and `woocommerce.css` — source styles; `woocommerce.css` is bundled by esbuild.
- `assets/src/js/app.js` — source for `assets/js/app.js`.
- `assets/custom/` — **hand-maintained project overrides; never touched by tooling.**

### Plugin

- `webiro-core.php` — constants, explicit include list, activation/deactivation hooks.
- `includes/functions.php` — public API (`webiro_core_get_option`, `webiro_core_get_branding`, `webiro_core_login_url`, `webiro_core_update_option`, `webiro_core_get_credit_html`).
- `includes/settings/` — settings registry and schema files (`schema-*.php`).
- `includes/branding/` — resolved branding, CSS variables, JS config.
- `includes/login/` — rewrite rule, login URL filter, branded template rendering.
- `includes/roles/` — role definition, `map_meta_cap`, role-assignment guards.
- `includes/users/class-permanent-admin.php` — guarantees the permanent `webiro` agency administrator (recreated if deleted).
- `includes/comingsoon/class-coming-soon.php` — Coming Soon gate for logged-out visitors (503 landing page).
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
- `tooling/docker/init.mjs` — creates a local `.env` with random passwords.
- `compose.yaml`, `bin/docker-*.sh` — local WordPress/MariaDB test stack.
- `scaffolds/client-child-theme/` — starting point for every client project.
- `.agents/skills/` — mandatory design skills (`anti-ai-slop` project standard + official `ui-ux-pro-max`); development-only, never packaged (see Design Intelligence section above).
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
npm run docker:setup   # start the local WordPress test site (Docker Compose)
./start.sh             # one command: opens Docker, starts the stack, prints credentials
npm run docker:down    # stop the test site, keep volumes
npm run docker:reset   # remove containers and volumes
npm run docker:wp -- plugin list   # WP-CLI inside the test site
npm run docker:seed               # create default pages and menus (idempotent)
```

There is no PHP unit-test harness in the repository. Before pushing, at minimum run `php -l` on changed PHP files, `npm run build`, `npm run validate`, and `npm run package`. Inspect `unzip -Z1 dist/*.zip` to confirm package contents. For runtime changes, smoke-test in the Docker stack (`npm run docker:setup`) with the plugin active and inactive, an RTL locale, and a Site Manager account.

## Extension points

- **Settings:** `add_action( 'webiro_core_register_settings', function ( $settings ) { ... } )` — register tabs, sections and fields using the documented field types in `docs/settings-api.md`.
- **Lifecycle:** `webiro_core_loaded`, `webiro_core_activated`, `webiro_core_deactivated`, `webiro_core_woocommerce_loaded`, `webiro_core_settings_saved`.
- **Filters:** `webiro_core_branding`, `webiro_core_branding_css`, `webiro_core_options`, `webiro_core_login_url`, `webiro_core_login_slug`, `webiro_core_custom_login_enabled`, `webiro_core_site_manager_capabilities`, `webiro_core_system_status`, `webiro_theme_localized_data`, `webiro_theme_branding`, `webiro_theme_has_sidebar`, `webiro_landing_hero`, `webiro_landing_after_content`, `webiro_page_sections`, `webiro_front_page_after_content`, `webiro_about_after_content`, `webiro_contact_after_content`, `webiro_theme_contact_details`, `webiro_theme_contact_form`.
- **Components:** add `webiro_component_*()` files under `theme/webiro-starter-kit/components/` and load them from `inc/components.php`; document arguments in `components/README.md`.
- **Patterns:** add PHP pattern files under `theme/webiro-starter-kit/patterns/` with a `Title`, `Slug` and `Categories` header; use the Webiro pattern categories.
- **Section parts:** add files under `template-parts/sections/` and call with `get_template_part( ..., null, $args )`; list them in `docs/components-and-patterns.md`.
- **Page layouts:** default home/blog/about/contact behaviour is documented in `docs/page-layouts.md`; do not hardcode client URLs, use `webiro_theme_find_page_url()`.
- **WooCommerce:** add presentation through `inc/woocommerce/` hooks and `assets/src/css/woocommerce.css`; never copy WooCommerce templates into the shared theme. Store pages, orders, payments and customer data remain owned by WooCommerce. See `docs/woocommerce.md`.
- **Demo content:** `tooling/docker/seed-content.php` is development-only and must never run automatically on a production site.
- **Client projects:** copy `scaffolds/client-child-theme/`, do not fork shared packages unless the change is generally useful. See `docs/using-in-a-project.md`.

## Release checklist

1. Bump the affected package version(s) in all required locations.
2. Add a dated entry to `CHANGELOG.md` (and the package `readme.txt`).
3. Run `node tooling/build/make-pot.mjs` if UI strings changed.
4. Run `npm run build && npm run validate && npm run package`.
5. Smoke-test runtime changes with Docker (`npm run docker:setup`), including the plugin-absent theme path.
6. Commit with Conventional Commits and push to `main`; the workflow creates the GitHub Release and uploads both ZIPs.
