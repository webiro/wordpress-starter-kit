# UI Kit

Reusable, Persian-first frontend component kit for the Webiro Starter Kit
theme. It extends the existing component library (`components/` +
`template-parts/sections/`) with categorized template parts for headers,
footers, heroes, cards, layouts, carousels and UI primitives — all built on
the `--wb-*` tokens, Tailwind v4 utilities and native WordPress template
parts. Design rules: [design-system.md](design-system.md) and the mandatory
[anti-ai-slop.md](anti-ai-slop.md) standard (plus the ui-ux-pro-max skill).
PHP usage examples: [component-usage.md](component-usage.md).

## Architecture

| Layer | Location | Notes |
| --- | --- | --- |
| PHP render functions | `theme/.../components/*.php` (`webiro_component_*`) | Single array arg, escaped output, no queries/settings |
| Template parts | `template-parts/headers/`, `footers/`, `heroes/`, `cards/{products,articles}/`, `layouts/`, `ui/carousels/`, `sections/faq-*` | One file per variant; child themes override per variant |
| Kit CSS | `assets/src/css/ui-kit.css` → compiled `assets/css/ui-kit.css` | Only what Tailwind cannot express (scroll-snap, details/dialog polish, RTL icon mirroring) |
| Behaviour | `assets/src/js/app.js` (vanilla, no dependencies) | Nav toggle (existing), carousel controls, tabs, modal, dropdown close |
| Tokens | `assets/css/branding.css` (`--wb-*`) + Webiro Core branding settings | Semantic only — see design-system.md |

Variants are separate files on purpose: override one variant in a child theme
without forking the rest. Components never hardcode product/post data — cards
accept explicit args and fall back to the current post/product in scope.

## Categories and variants

- **Headers** (`template-parts/headers/`): `minimal`, `corporate` (dropdown
  navigation), `editorial` (magazine), `shop` (search + account + cart),
  `transparent` (over hero media). Optional announcement bar + CTA via args.
  Uses the `primary` menu location and the theme's existing mobile-nav JS.
- **Footers** (`template-parts/footers/`): `minimal`, `corporate`
  (multi-column + contact), `newsletter` (signup + contact), `editorial`.
  Menus from `footer`/`legal` locations; social/contact via args.
- **Heroes** (`template-parts/heroes/`): `image`, `split`, `editorial`,
  `typography`, `promo`. No autoplay anywhere; media is lazy-loaded.
- **Product cards** (`template-parts/cards/products/`): `minimal`, `discount`
  (badge + old price), `editorial`, `horizontal`, `compact`. WooCommerce-aware
  via `product_id` (native APIs, guarded by `function_exists`); manual args
  work without WooCommerce. Prices render through
  `webiro_component_price()` with `number_format_i18n()`.
- **Article cards** (`template-parts/cards/articles/`): `standard`,
  `editorial`, `horizontal`, `text-only`, `featured` — author, category, date
  and reading time derived from the post when not passed.
- **FAQ** (`template-parts/sections/faq-{accordion,two-column,bordered,editorial}.php`):
  native `<details>` via `webiro_component_faq_item()` — keyboard accessible
  without JS.
- **Carousels** (`template-parts/ui/carousels/`): `products`, `articles`,
  `testimonials`, `gallery` — scroll-snap track + prev/next buttons,
  keyboard-scrollable track, position status, RTL-aware scrolling,
  `prefers-reduced-motion` respected, autoplay only when explicitly enabled
  (and never under reduced motion).
- **Layouts** (`template-parts/layouts/`): `grid-2`, `grid-3`, `grid-4`,
  `grid-asymmetric`, `grid-featured`, `masonry-editorial`,
  `masonry-gallery` (CSS columns — no masonry JS).
- **Primitives** (`components/`): `button`, `badge`, `alert`, `tabs`,
  `search-form`, `newsletter-form`, `author-profile`, `empty-state`,
  `modal` (native `<dialog>`), `dropdown` (native `<details>`),
  `category-filters`, `price`, `carousel`, `site-brand` — plus the existing
  `section-heading`, `hero`, `feature-card`, `cta`, `stats`, `testimonial`,
  `faq-item`, `pricing-card`, `logo-cloud`, `contact-panel`.

## Persian-first & RTL/LTR

- Layout is built with logical CSS properties and Tailwind logical utilities
  (`ms-`, `ps-`, `start-*`); physical left/right only where inherently
  directional (carousel arrow glyphs are mirrored under `[dir="rtl"]`).
- Direction comes from WordPress (`language_attributes()`, `is_rtl()`,
  `rtl.css`); the same markup renders correctly in fa_IR and en_US.
- Prices use locale digits/grouping; currency codes, emails and phone numbers
  are wrapped in `<bdi>`/`dir="ltr"` so bidi order never breaks.
- Persian reading rhythm: kit tokens `--wb-line-height-body` (1.9) and
  `--wb-line-height-heading` (1.45) are applied to hero/body text blocks.
- Local fonts only (Vazirmatn/Inter) — no external font services or CDNs.

## Showcase

`tooling/ui-kit/showcase.html` is a development-only, standalone page
(open it directly in a browser) that renders representative variants with
realistic Persian content and an RTL/LTR toggle, using the theme's compiled
assets. It is tooling: never packaged into the release ZIPs, never part of
the production frontend.

## Accessibility & performance

Semantic landmarks, labelled controls, visible `:focus-visible`, aria-current
on active filters/menu items, `aria-expanded` nav/submenu states, focus-trapped
native `<dialog>`, tabs with roving tabindex and RTL-aware arrow keys,
lazy images with fixed aspect containers (no layout shift), no autoplay by
default, no console errors, no external requests. Verify at 375px and 1440px.

## Adding / overriding components

1. New primitive → add `components/<name>.php` with a `webiro_component_<name>()`
   function (single array arg, escaped), register it in `inc/components.php`,
   document it in `components/README.md` and this guide.
2. New variant → add one template-part file under the category folder; keep
   the args contract of its siblings.
3. Override in a child theme by copying the single template part into the
   child theme (standard WordPress behaviour) — never edit shared internals
   for one-off layouts.
4. After adding utility classes, run `npm run build` (Tailwind scans all
   theme PHP) and commit the compiled assets.
