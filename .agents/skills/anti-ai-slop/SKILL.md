---
name: anti-ai-slop
description: "Mandatory anti-generic-AI design standard for Webiro Starter Kit. Use whenever building, designing, redesigning, reviewing or fixing any user interface: frontend pages, components, forms, navigation, WooCommerce screens, WordPress Admin screens, dashboards, the branded login, typography, RTL/Persian layout, responsive behavior or accessibility. Prevents generic AI-generated visual patterns, fake content and purposeless decoration. Always read together with the ui-ux-pro-max skill for UI/UX work."
---

# Anti-AI-Slop Design Standard — Webiro Starter Kit

## Core principle

Design interfaces that look **intentionally designed by an experienced product
designer for this specific product and user** — never generated from a generic
AI template. Every visual decision must serve a functional or aesthetic purpose
that can be explained in one sentence. If you cannot explain why an element,
pattern or effect exists, remove it.

These rules are a permanent, mandatory standard for this repository. They apply
to the theme frontend, WooCommerce presentation, reusable components, and every
Webiro Core admin interface (dashboard, settings, login, system status).

## Before designing — answer these questions

Do not write markup before you can answer:

1. What is the purpose of this interface?
2. Who is the target user, and what is their primary action?
3. What information needs the most attention, and what can recede?
4. What visual density fits the task (focused reading, browsing, dense data work)?
5. What design direction fits *this product* (editorial, minimalist, structured
   enterprise, commerce-first, content-first, asymmetric)?
6. Which existing tokens (`--wb-*`), components and patterns must be reused?

Choose the direction from the product, not from habit. A conventional layout
that is more usable always beats a forced avant-garde one.

## Mandatory workflow for UI work

1. Read this skill **and** the `ui-ux-pro-max` skill.
2. Identify the stack: WordPress + PHP templates + Tailwind CSS v4 + vanilla JS.
   Never import React/Next.js patterns into this codebase.
3. Inspect the existing design system (`docs/design-system.md`,
   `assets/css/branding.css`, component styles) — extend it, do not fork it.
4. Search ui-ux-pro-max for applicable guidance before inventing decisions:
   `python3 .agents/skills/ui-ux-pro-max/scripts/search.py "<query>" --stack html-tailwind`
   and `--domain ux|style|typography|product` as relevant.
5. Reuse or extend semantic tokens; never create a parallel token system.
6. Implement, then review against the checklist in `docs/anti-ai-slop.md`.
   Do not claim a visual review passed unless you actually inspected the result
   (browser/Docker at mobile and desktop widths, LTR and RTL).

## Prohibited patterns (anti-patterns, not absolute bans)

Use one of these only with a clear, product-specific justification recorded in
the change. Default is *do not*.

### Visual
- Rounded cards around everything; identical card grids with no hierarchy
- Glassmorphism, blur panels and translucent overlays as decoration
- Purple-blue (or any) gradient backgrounds without a brand reason
- Glows, neon colors, decorative blobs, floating abstract shapes
- Excessive shadows, borders and outlines on every element
- Pill-shaped buttons everywhere; oversized radii as a default style
- Generic SaaS landing composition (centered hero + 3 feature cards + logos)
- Decorative icons/photos/illustrations that communicate nothing
- Fake dashboard metrics, charts or activity feeds

### Typography
- Generic font pairings applied by habit; more than needed weights
- Random font sizes / line heights not on the token scale
- Excessive uppercase labels; headings sized by drama instead of hierarchy
- Latin typography rules forced onto Persian text (see RTL section)

### Content
- Generic AI marketing copy, repeated placeholder descriptions, empty claims
- Invented testimonials, statistics, ratings, logos, user counts, prices
- Lorem ipsum in anything user-facing (dev placeholders must be clearly marked
  sample content and replaced before launch — see AGENTS.md content honesty)
- Unnatural button labels ("Get Started", "Learn More" with no destination
  context) where a verb + object is clearer ("دانلود فایل", "مشاهده محصولات")

### Interaction
- Buttons with no real action; elements that look clickable but are not
- Animating everything: scroll fade-ins, parallax, perpetual loops
- Hover transforms that move layout or delay the user's next click
- Fake progress bars/spinners that do not reflect real state
- Forms without inline, specific, recoverable error messages
- Inconsistent feedback: some actions confirm, others silently reload

### Layout
- The same section composition pasted onto every page
- Whitespace used as decoration instead of grouping (use proximity, then rules)
- Inconsistent content widths between sibling pages
- Nested cards inside cards; cards used where plain layout would do
- Desktop-first grids that merely shrink and break on mobile

## Distinctive, intentional design

- Give each surface a clear identity within one coherent system: hierarchy from
  real content priority, not from decoration.
- Vary composition deliberately: editorial, minimalist, structured dashboard,
  asymmetric, typography-led, data-dense, commerce-first or content-first —
  chosen per product, per archetype (corporate / service / ecommerce / blog).
- Prefer restraint: fewer, stronger elements. One memorable, justified visual
  idea per screen beats ten effects.
- Reuse the component library (`components/`, `template-parts/sections/`,
  `patterns/`) before creating new components; parameterize, do not duplicate.

## Content realism

- Never invent testimonials, stats, certifications, customer logos, reviews or
  metrics. Use clearly marked placeholders in dev seeding only.
- Write copy a real product manager would approve: specific, short, honest.
- Test layouts with long and short real strings, Persian and English, with and
  without numbers/prices — never tune a layout to one sample string.

## Motion

Motion must improve feedback, navigation, context or perceived state change.
Otherwise delete it. Prefer CSS transitions (150–250ms, ease-out) over JS
animation libraries. Always honour `prefers-reduced-motion`. Never animate
layout properties, never block interaction for animation, and make interrupted
animations end in the correct final state.

## Responsive

Design *for* each range, do not shrink desktop: small mobile, large mobile,
tablet, laptop, desktop, wide desktop. Reconsider navigation, hierarchy,
tables, forms and data presentation per range. Touch targets ≥ 44px on mobile.
Test at 375px and 1440px minimum before calling work done.

## Accessibility & usability (non-negotiable)

- Semantic HTML first (`nav`, `main`, `article`, `header`, `footer`, real
  `<button>`/`<a>` semantics, labelled form controls).
- Visible `:focus-visible` states everywhere; full keyboard operability.
- Contrast ≥ 4.5:1 for normal text (3:1 for large text and UI components).
- Errors announced and associated with fields (`aria-describedby`,
  `aria-invalid`); status feedback via live regions where appropriate.
- No information by color alone. No `div`-buttons. Dialogs trap focus.
- Honour `prefers-reduced-motion` and forced-colors where practical.

## Persian & RTL quality (mandatory for Webiro projects)

- Set direction properly: `dir` from `language_attributes()` / `is_rtl()`;
  the whole layout mirrors — never fake RTL with `text-align: right` alone.
- Use logical CSS properties: `margin-inline`, `padding-inline`,
  `inset-inline`, `border-inline-start`, `text-align: start/end`.
  Avoid hardcoded `left`/`right` except for genuinely physical cases
  (e.g. LTR code editors, media timelines) with a comment saying why.
- Icons: directional icons (arrows, chevrons, back/forward) flip in RTL;
  non-directional icons (search, settings) do not. Position icons with
  logical spacing (`gap`, inline-start), never absolute left/right hacks.
- Persian typography: ZWNJ (نیم‌فاصله) where natural, Persian punctuation
  (؟ ، ؛) inside Persian sentences, «» quotes, correct ellipsis (…). Keep
  Latin punctuation only inside Latin fragments via `<bdi>`/`<span dir="ltr">`.
- Numbers: use the locale's digits and grouping consistently; prices and
  phone numbers render LTR-safe (`dir="ltr"`), never mirrored digit order.
- Mixed RTL/LTR runs: wrap brand names, URLs, emails and code in `<bdi>` or
  `dir="ltr"` spans so punctuation does not jump across the strong boundary.
- Fonts: Vazirmatn (bundled locally) for Persian/Arabic/Latin; never load
  external font services. Check line-height for Persian glyphs (avoid clipping
  diacritics/descenders; ~1.8 for Persian body text where the token says so).
- Forms: labels and inputs align to inline-start; validation icons and error
  text sit at inline-start; placeholders are hints, never labels.

## Technical guardrails (this repository)

- No runtime build steps, no CDNs, no external asset URLs — all assets are
  local and precompiled. No animation/icon libraries added for decoration.
- Tokens live in `assets/css/branding.css` (theme fallback) and are printed by
  Webiro Core from settings. Templates use `var(--wb-*)`, never brand hex values.
- Customization layers: plugin settings → `assets/custom/` → child theme →
  companion plugin. Do not solve a one-off layout by editing shared internals.
- Never touch `theme/webiro-starter-kit/assets/custom/app.css` / `app.js`
  with tooling; they are hand-edited project overrides.

## Pre-delivery review

Complete every section of the checklist in `docs/anti-ai-slop.md` (visual
quality, usability, responsive, accessibility, RTL/typography, technical)
before declaring UI work done. If any item fails, fix it or state the trade-off
explicitly — never silently ship generic output.
