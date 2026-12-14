# Tasks

Running record of user-requested work for this repository. Protocol:
`AGENTS.md` → "Task Tracking and Agent Handoff Protocol". Rules: register work
here **before** implementation, mark tasks complete only after implementation
**and** verification, update status immediately, preserve history, record
blockers/assumptions explicitly. Resume from the first unchecked task.

## In Progress

- None. Resume at T010 (docs/version/commits — docs written, verification passed; commit + push remaining).

## Pending

- [ ] T010 — Docs (`docs/ui-kit.md`, `docs/component-usage.md`, design-system update, README), version bump, commits and push. Docs and 1.4.0 bump are written; remaining: commit and push.

## Completed

- [x] T000 — Initialize task tracking (`tasks.md`) and add the permanent Task Tracking and Agent Handoff Protocol to `AGENTS.md`.
- [x] T001 — Inspect repository architecture, existing component library (`components/`, `template-parts/sections/`, `patterns/`), tokens and build pipeline. Decision: extend existing `webiro_component_*` + template-parts architecture; kit parts under `template-parts/{headers,footers,heroes,cards,layouts,ui}/` plus new `components/*.php`; kit CSS in `assets/src/css/ui-kit.css` compiled like `woocommerce.css`.
- [x] T002 — Persian-first tokens extended in `branding.css` (radius-sm, shadows, z-index, transitions, line-heights); existing values unchanged.
- [x] T003 — Headers: 5 variants (minimal, corporate dropdown, editorial, shop, transparent) under `template-parts/headers/`, reusing existing nav-toggle JS and the `primary` menu location. Verified rendering in live WordPress (T009).
- [x] T004 — Footers: 4 variants (minimal, corporate multi-column, newsletter/contact, editorial) under `template-parts/footers/`. Verified at T009.
- [x] T005 — Heroes: 5 variants (image, split, editorial, typography, promo) under `template-parts/heroes/`; no autoplay. Verified at T009.
- [x] T006 — Product cards: 5 variants (minimal, discount, editorial, horizontal, compact) under `template-parts/cards/products/`; WooCommerce-aware via optional `product_id`, Persian price formatting via `webiro_component_price()`. Verified at T009.
- [x] T007 — Article cards: 5 variants (standard, editorial, horizontal, text-only, featured) under `template-parts/cards/articles/`; defaults from current post in loops. Verified at T009.
- [x] T008 — FAQ variants (4), carousels (4; scroll-snap + vanilla JS, RTL-aware, reduced-motion, autoplay opt-in only), grid layouts (2/3/4/asymmetric/featured), masonry (2, CSS columns), and additional components (button, badge, alert, tabs, search/newsletter forms, author profile, empty state, modal, dropdown, category filters, price, carousel, site brand). Verified at T009.
- [x] T009 — Verification: `npm run build`, `npm run validate`, `npm run package` pass; `php -l` clean on all new/changed PHP; `node --check` clean; live render smoke test (`tooling/ui-kit/render-test.php`) rendered all 39 template-part variants + component functions in the Persian Docker site; front page 200 with `ui-kit.css` enqueued; release ZIP contains kit assets and no dev tooling/showcase; `assets/custom/` untouched.
- [x] T011 — Component showcase: dev-only `tooling/ui-kit/showcase.html` with realistic Persian content and RTL/LTR toggle, using compiled theme assets. Never packaged (verified in ZIP listing).

## Blockers

- None.

## Assumptions & decisions

- Variants are separate template-part files (not one mega-template) so child
  themes can override a single variant, per existing theme conventions.
- Product/article cards accept explicit args; when args are omitted they fall
  back to the current post/product in scope. No fake data is hardcoded in
  components — sample data exists only in the dev showcase and docs examples.
- Interactive behaviours (nav toggle exists already) added to
  `assets/src/js/app.js`: carousel controls, tabs, modal (`<dialog>`),
  dropdowns. All keyboard-operable and `prefers-reduced-motion` aware.
- Persian price formatting uses `number_format_i18n()` (locale-aware digits)
  wrapped in `<bdi>`-safe markup where Latin currency codes appear.
- Testimonial/gallery carousels are fed via the `items` arg (rendered
  testimonial components / gallery markup by the calling template); the
  `post_ids`/`product_ids` shortcuts cover article/product carousels.
