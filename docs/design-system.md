# Design system

How visual decisions are made in the Webiro Starter Kit: which tokens exist,
where they live, and how new work extends them instead of inventing parallels.
Design *quality rules* live in [anti-ai-slop.md](anti-ai-slop.md); the external
searchable guidance lives in [ui-ux-pro-max.md](ui-ux-pro-max.md).

## Token architecture

One semantic token layer, three sources — never a fourth:

| Layer | Where | Role |
| --- | --- | --- |
| Theme fallback tokens | `theme/webiro-starter-kit/assets/css/branding.css` | `:root` defaults so the theme is fully styled without the plugin |
| Plugin values | Webiro Core → **Settings → Branding / Typography**, printed by `Webiro_Core_Branding::get_css_vars()` | From-DB overrides of the same variable names on frontend, admin, editor and login |
| Tailwind mapping | `@theme inline` in `assets/src/css/tailwind.css` | Maps `--wb-*` vars to Tailwind utilities (`font-sans`, `text-primary`, `bg-surface`, `rounded-card`, …) |

Rules:

- Templates and components reference **semantic** tokens (`--wb-color-primary`,
  `--wb-color-surface`, `--wb-color-text`, `--wb-color-muted`,
  `--wb-color-border`, `--wb-font-body`, `--wb-font-heading`,
  `--wb-font-size-base`, `--wb-radius`, `--wb-container`). Never hardcode brand
  hex values, font names or radii in templates.
- Adding a token means adding it to the theme fallback **and** (when it is a
  setting) to the plugin schema + `get_css_vars()`. The admin/login scoped
  variants (`--wb-login-*`, body class prefixes) follow the same names.
- Project customization goes through the documented layers — plugin settings →
  `assets/custom/app.css` → child theme → companion plugin — never by forking
  the token layer per page.

## Default palette

| Token | Default | Use |
| --- | --- | --- |
| `--wb-color-primary` | `#0b1f3a` | Brand/navy identity, headings, primary surfaces |
| `--wb-color-secondary` | `#12365f` | Supporting brand depth |
| `--wb-color-accent` | `#16a3a3` | Interactive emphasis, focus, links states, selection |
| `--wb-color-surface` | `#f8fafc` | Page background |
| `--wb-color-text` | `#1e293b` | Body text (≥ 12:1 on surface) |
| `--wb-color-muted` | `#64748b` | Secondary text — verify contrast per context before use for essential text |
| `--wb-color-border` | `#e2e8f0` | Hairlines, inputs, dividers |

These are starting defaults for the starter kit, not a brand imposed on client
projects. A project picks its own palette (ui-ux-pro-max can be searched for
industry-appropriate options), stores it in Webiro Core branding settings, and
the whole stack — frontend, admin, login, WooCommerce — follows.

## UI Kit structural tokens

`branding.css` also defines the UI Kit's structural tokens (defaults;
project-tunable via child theme/custom CSS): `--wb-radius-sm` (0.375rem,
controls), `--wb-shadow-card` / `--wb-shadow-raised`, z-index layers
(`--wb-z-header: 40`, `--wb-z-dropdown: 60`, `--wb-z-modal: 100`),
`--wb-transition-fast/base` (150/220ms ease-out), and Persian reading rhythm
`--wb-line-height-body: 1.9` / `--wb-line-height-heading: 1.45`. Component
inventory and variants: [ui-kit.md](ui-kit.md); usage:
[component-usage.md](component-usage.md).

## Typography

- Bundled local variable fonts only (no external font service): **Vazirmatn**
  (Persian/Arabic/Latin) and **Inter** (Latin companion) under `assets/fonts/`,
  declared in `fonts.css`. See [typography.md](typography.md).
- `--wb-font-body` / `--wb-font-heading` / `--wb-font-admin` select stacks;
  `--wb-font-size-base` (default 16px, clamped 12–24px in settings) drives the
  root size. Tailwind's default scale (`text-sm` … `text-5xl`) is derived from
  it via the `@theme inline` mapping.
- Type scale convention: body 1rem/1.6, small 0.875rem, captions 0.8125rem;
  display sizes step up for `h1/h2` only where hierarchy demands it. Persian
  body text needs generous line-height (1.6–1.9) so ascenders/diacritics are
  never clipped — test with real Persian copy.
- At most two families and three weights per project unless a data-dense admin
  screen justifies a tabular/mono face for numbers or code.

## Spacing, radius, elevation

- Spacing follows Tailwind's 4px-based scale (`p-4`, `gap-6`, …). Grouping by
  proximity first; borders/shadows second.
- `--wb-radius: 0.75rem` is the card/control radius token (`rounded-card`).
  Smaller controls use half steps. Radius is a brand decision — keep it
  consistent per project instead of mixing pill, square and round randomly.
- Elevation is restrained: hairline borders by default, one soft shadow level
  for raised surfaces (menus, dialogs, login panel). No stacked/glowing shadows.
- Layout width: `--wb-container: 80rem` (1280px) content column; admin screens
  use WordPress's own widths. Keep sibling pages on the same column.

## Responsive breakpoints

Tailwind v4 defaults, mobile-first:

| Utility prefix | Min width | Typical use |
| --- | --- | --- |
| (base) | 0 | Small phones — single column, stacked nav, full-width actions |
| `sm:` | 640px | Large phones |
| `md:` | 768px | Tablets — two-column content, horizontal forms |
| `lg:` | 1024px | Laptops/small desktops — sidebars, multi-column grids |
| `xl:` | 1280px | Desktops — full container |
| `2xl:` | 1536px | Wide desktops — cap content, do not stretch reading lines |

Verify every UI change at 375px and 1440px (plus 768px for dashboards/forms).
Tables collapse or scroll with sticky headers on small screens; never squeeze
columns until text is unreadable.

## Component conventions

- **Compose, do not duplicate.** Check `components/` (`webiro_component_*`),
  `template-parts/sections/` and `patterns/` before creating anything new. New
  reusable pieces are parameterized, translatable, documented in
  `components/README.md` / `docs/components-and-patterns.md`, and added to the
  changelog.
- State coverage is part of the component: default, hover, `:focus-visible`,
  active, disabled, loading (where async) and error (forms) — in both light
  surfaces and on dark/brand backgrounds when used there.
- Icons are inline SVG (theme) or the plugin's bundled set; decorative icons
  get `aria-hidden="true"`, icon-only controls get an accessible name. Icons
  that imply direction flip under RTL (see below).
- WooCommerce presentation is hooks + the compiled `woocommerce.css` only —
  no template overrides. Cart/Checkout blocks and classic shortcodes are both
  styled through the same tokens.
- Motion: CSS transitions 150–250ms ease-out for feedback/state only;
  `prefers-reduced-motion` disables smooth scroll and non-essential animation.

## RTL / LTR conventions

- Direction comes from WordPress (`language_attributes()`, `is_rtl()`,
  `assets/css/rtl.css`, `webiro-rtl` body class) — never hand-rolled.
- Use logical properties everywhere (`margin-inline`, `padding-inline`,
  `inset-inline-start`, `border-inline-end`, `text-align: start`) and Tailwind
  logical utilities (`ms-`, `me-`, `ps-`, `pe-`, `start-`, `end-`).
  Physical `left/right` only for inherently directional visuals (code, media
  timelines) with an explanatory comment.
- Directional icons mirror in RTL; non-directional ones do not. Mixed-direction
  strings (brand, URL, email, phone, price) are wrapped in `<bdi>` / `dir="ltr"`
  so punctuation and digits stay in the right order.
- Persian typography: ZWNJ where natural, Persian punctuation inside Persian
  sentences, locale-consistent digits/grouping. See
  [anti-ai-slop.md](anti-ai-slop.md) for the full checklist.

## Branding customization

Per project: set brand name, colors, fonts and base size in
**Webiro → Settings → Branding/Typography** (plugin) — every surface updates
without code changes. Project CSS goes in `assets/custom/app.css` (hand-edited
only, never generated), layout changes in a child theme. Dark mode is not part
of the starter defaults; if a project needs it, it extends the same semantic
tokens with a `data-theme` block rather than a parallel stylesheet.
