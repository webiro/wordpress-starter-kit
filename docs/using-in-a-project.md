# Using this starter kit in a client project

This repository is meant to be reused. For a new WordPress project, point the
agent or developer at this repository and give them the project brief. They
should treat the theme and plugin as the shared foundation and build
project-specific work in a child theme or companion plugin.

## Copy-paste prompt for an agent

```text
Use the Webiro WordPress Starter Kit as the base for this project:
https://github.com/webiro/wordpress-starter-kit

Before writing code:
1. Read AGENTS.md, docs/site-blueprints.md, docs/using-in-a-project.md and
   docs/components-and-patterns.md.
2. Identify the site archetype (corporate, service, ecommerce, blog/content,
   or a deliberate hybrid) from the brief below; ask if it is unclear.
3. Inspect the existing theme/webiro-core and theme/webiro-starter-kit packages
   before creating anything new.

Project brief:
- Site type: [corporate / service / ecommerce / blog / hybrid]
- Goals and primary conversion:
- Brand name, colors, fonts and logo:
- Language(s) and direction (LTR/RTL):
- Required pages and navigation:
- WooCommerce needed? [yes/no]
- SEO plugin in use (Rank Math / Yoast / AIOSEO / SEOPress / none):
- Hosting/constraints:

Rules:
- Install the released theme and plugin ZIPs (or the package directories).
- Use Webiro Core settings for branding, typography, login and attribution.
- Compose pages from the bundled components, section parts and block patterns.
- Keep project-specific CSS/JS in the theme's assets/custom files only when
  appropriate; otherwise use the child theme scaffold in scaffolds/.
- Do not edit shared theme/plugin internals for project-specific needs. If an
  upstream improvement is needed, document it as a separate contribution.
- Test with the Docker environment (docs/docker.md) before handover.
- Do not add CDN URLs, runtime build steps, default admin accounts or secrets.
```

## Integration options

### Option A — released packages (recommended for production)

1. Download `webiro-starter-kit.zip` and `webiro-core.zip` from the latest
   GitHub Release (or run `npm run package` from this repository).
2. Install and activate both in WordPress.
3. Copy `scaffolds/client-child-theme/` to `wp-content/themes/<client-slug>/`,
   rename it and activate the child theme.
4. Build pages from patterns/components and configure branding in Webiro Core.
   The theme already provides default Home, Blog, About Us and Contact Us
   layouts once those pages exist — see [page-layouts.md](page-layouts.md).
5. If WooCommerce is enabled, the shop, category/tag, product, cart, checkout
   and My Account structure is styled automatically — see
   [woocommerce.md](woocommerce.md).

Production hosts need no Node, Composer or shell.

### Option B — source checkout as a submodule/vendor copy

For a monorepo that tracks the starter kit source:

```bash
git submodule add https://github.com/webiro/wordpress-starter-kit.git vendor/webiro-starter-kit
```

Then symlink or deploy:

- `vendor/webiro-starter-kit/theme/webiro-starter-kit` → `wp-content/themes/webiro-starter-kit`
- `vendor/webiro-starter-kit/plugin/webiro-core` → `wp-content/plugins/webiro-core`
- a copy of `scaffolds/client-child-theme` → `wp-content/themes/<client-slug>`

Built assets are committed in the packages, so the target site still needs no
build step.

### Option C — local Docker test site

Run the bundled WordPress + MariaDB stack, which mounts the theme and plugin
live from this repository. See [docker.md](docker.md).

## What belongs where

| Change | Put it in |
| --- | --- |
| Brand colors, logos, font choices, login slug, attribution | Webiro Core settings |
| Small frontend CSS/JS tweaks | Parent `assets/custom/app.css` / `app.js` |
| New page layout or structural template override | Child theme |
| New project-only component | Child theme `components/` + a guarded function |
| New reusable section | Child theme or upstream `template-parts/sections/` if generally useful |
| Reusable editor content | Block patterns (child theme `patterns/` or upstream) |
| Business logic, custom post types, integrations | Companion plugin |
| Role/capability changes | Companion plugin using documented Webiro filters |

## Project workflow

1. **Intake** — choose an archetype from [site-blueprints.md](site-blueprints.md)
   and list the pages, conversion action and integrations.
2. **Configure** — install packages, activate the child theme, set brand tokens
   and permalinks, assign menus and widgets.
3. **Compose** — build page skeletons from block patterns or section parts;
   do not start from a blank canvas unless the design demands it. Use the
   default Home, Blog, About Us and Contact Us layouts and the WooCommerce
   store structure before creating new page types.
4. **Customize** — add project CSS/JS, child templates or a companion plugin,
   keeping shared packages clean.
5. **Test** — Docker smoke test: frontend, admin, branded login, password
   reset, RTL/LTR, Site Manager restrictions, WooCommerce if enabled, forms.
6. **Package** — deploy release ZIPs plus the child theme and companion plugin;
   never deploy `node_modules` or build sources.
7. **Handover** — create a Site Manager account for the client (never share
   the administrator account), document custom settings and cache notes.

## Updating the starter kit later

- Replace the parent theme and plugin with newer release ZIPs.
- Keep the child theme and project `assets/custom` edits — updates should not
  overwrite them.
- Review `CHANGELOG.md` for breaking changes and run the Docker smoke test.
- Re-check login recovery (`wp-login.php` and `WEBIRO_DISABLE_CUSTOM_LOGIN`) and
  Site Manager role restrictions after major updates.

## Customization checklist

- [ ] Site archetype and page map agreed
- [ ] Child theme copied and renamed
- [ ] Brand colors/logo/fonts set in Webiro Core
- [ ] Primary, footer and legal menus assigned
- [ ] Patterns/sections used for landing, services, about, contact, FAQ/pricing
- [ ] RTL and LTR checked on mobile and desktop
- [ ] Login success, failure, logout and lost-password flows tested
- [ ] Site Manager test account verified against direct URLs and REST
- [ ] Home, Blog, About Us and Contact Us pages present and assigned
- [ ] WooCommerce shop, product, category/tag, cart, checkout and My Account tested if enabled
- [ ] My Account orders, payment methods, addresses, downloads and account details tested
- [ ] No remote CDN requests and no console errors
- [ ] Backup and update policy agreed
