# Anti-AI-Slop standard

The permanent design-quality standard for every interface in this repository.
The machine-readable rule set agents load is
[`.agents/skills/anti-ai-slop/SKILL.md`](../.agents/skills/anti-ai-slop/SKILL.md);
this document is the human-readable version, including the review checklist
that must be completed before UI work is called done.

## Philosophy

Interfaces must look **intentionally designed by an experienced product
designer for this product, this user and this task** — never generated from a
generic AI template. Every visual decision needs a purpose you can state in one
sentence; decoration without a purpose is removed.

Before designing, answer: purpose of the interface, target user and primary
action, what needs attention vs. what recedes, appropriate density, the design
direction that fits this product, and which existing tokens/components are
reused. The starter kit serves four archetypes (corporate, service/local,
ecommerce, blog) — pick the direction per archetype, and let client projects
develop their own identity on the shared token foundation.

## Prohibited anti-patterns

These are defaults to avoid, not absolute bans: a pattern may be used when it
genuinely fits the product and the reason is recorded in the change.

- **Visual:** rounded cards everywhere, identical card grids, glassmorphism,
  purposeless gradients (incl. purple-blue AI gradients), glows/neon, decorative
  blobs and floating shapes, excessive shadows/borders, pill buttons as a
  reflex, generic SaaS hero compositions, fake dashboard metrics, decorative
  icons that communicate nothing.
- **Typography:** habitual generic pairings, too many weights, sizes/line-heights
  off the token scale, excessive uppercase, oversized headings without hierarchy,
  Latin rules forced onto Persian.
- **Content:** generic AI marketing copy, repeated placeholders, empty claims,
  fake testimonials/statistics/logos/activity, lorem ipsum in user-facing UI,
  vague button labels where verb + object would be clear.
- **Interaction:** dead buttons, fake-clickable decoration, animating
  everything, hover transforms that impede the next action, fake progress
  states, unclear or silent form feedback.
- **Layout:** the same composition on every page, purposeless whitespace,
  inconsistent content widths, nested cards, desktop-first layouts that break
  on mobile.

## Content quality

Never invent testimonials, statistics, ratings, certifications, customer
logos or metrics (see the content-honesty rule in `AGENTS.md`). Development
placeholders must be clearly marked sample content. Write specific, honest,
short copy; test layouts with long and short strings in Persian and English.

## Responsive requirements

Design for small mobile, large mobile, tablet, laptop, desktop and wide
desktop — reconsider navigation, hierarchy, tables and forms per range instead
of shrinking. Minimum verification widths: 375px and 1440px (plus 768px for
dashboards and forms). Touch targets ≥ 44px on mobile.

## Accessibility requirements

Semantic HTML, full keyboard support with visible `:focus-visible` states,
contrast ≥ 4.5:1 (3:1 large text/UI), labelled controls, field-associated
errors (`aria-describedby`/`aria-invalid`), live-region status feedback,
no colour-only meaning, focus-trapped dialogs, and `prefers-reduced-motion`
support. Motion only for feedback/navigation/context/state, via CSS
transitions; never block interaction for animation.

## Persian & RTL considerations

- Real RTL layout (direction from WordPress), logical CSS properties
  (`margin-inline`, `padding-inline`, `inset-inline`, `border-inline`,
  `text-align: start/end`) — never `text-align: right` as a substitute.
- Directional icons flip; non-directional icons do not. Icons and controls are
  positioned with logical spacing, not absolute left/right.
- Persian typography: ZWNJ where natural, Persian punctuation (؟ ، ؛) inside
  Persian sentences, «» quoting, locale digits/grouping, generous line-height
  so glyphs are not clipped. Wrap brand/URL/email/phone/price runs in `<bdi>`
  or `dir="ltr"` to keep bidi order correct.
- Bundled local fonts only (Vazirmatn/Inter); no external font services.

## Technical quality

Reuse `--wb-*` tokens and the component library; no CDNs or external assets;
no runtime build steps; customization through plugin settings →
`assets/custom/` → child theme → companion plugin. WordPress/PHP/Tailwind v4
architecture only — no React/Next.js patterns imported into templates.

## Design review checklist

Complete before declaring any substantial UI work done. Do not claim a visual
review passed unless the result was actually inspected.

### Visual quality
- [ ] Looks intentionally designed; no generic AI patterns from the list above
- [ ] Clear hierarchy; consistent spacing/alignment; purposeful colour
- [ ] Typography on the token scale; decorative elements justified

### Usability
- [ ] Primary action obvious; interaction states complete (hover/focus/active/disabled/error)
- [ ] Buttons/links meaningful; form errors specific and recoverable
- [ ] Navigation predictable; feedback consistent

### Responsive
- [ ] Works at 375 / 768 / 1024 / 1440px; tables and forms remain usable small

### Accessibility
- [ ] Keyboard navigation and visible focus; contrast sufficient
- [ ] Semantic, labelled, screen-reader friendly; reduced motion respected

### RTL & typography
- [ ] Persian renders correctly; mixed RTL/LTR handled (`<bdi>`/logical props)
- [ ] Icons positioned/flipped correctly; digits and prices LTR-safe

### Technical
- [ ] Existing tokens/components reused; no parallel systems
- [ ] No new dependencies/CDNs; local fonts/assets; WordPress-compatible
