# Block patterns

WordPress auto-registers every PHP file in this directory as a block pattern.
Each file starts with a `Title:`, `Slug:` and `Categories:` header.

| Pattern | Category | Use |
| --- | --- | --- |
| `hero-centered.php` | Hero | Centered landing-page hero |
| `hero-split.php` | Hero | Two-column hero with visual panel |
| `features-grid.php` | Sections | Three service/feature cards |
| `stats.php` | Sections | Four proof points |
| `testimonials.php` | Sections | Three customer quotes |
| `faq.php` | Sections | Accessible details/summary FAQ |
| `pricing.php` | Sections, Commerce | Three pricing plans |
| `cta-band.php` | CTA | Brand closing call to action |
| `logo-cloud.php` | Sections | Client/partner names |
| `contact-split.php` | Sections, CTA | Contact details and form area |

Patterns use core blocks, Tailwind utility classes and `--wb-*` tokens. Replace
placeholder copy with project content in the editor. For a different layout,
duplicate the pattern into the child theme or register a new pattern from a
companion plugin rather than editing the shared package.
