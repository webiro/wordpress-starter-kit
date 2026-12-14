# Site blueprints

The starter kit is not a single website template. It is a foundation for
several common project types. Choose the closest archetype during intake, then
compose pages from the bundled components, section parts and patterns. A project
can be a deliberate hybrid (for example a service company with a small shop).

The default Home, Blog, About Us and Contact Us layouts are described in
[page-layouts.md](page-layouts.md). The complete shop, product, cart, checkout
and My Account structure is described in [woocommerce.md](woocommerce.md).

## Corporate / company site

**Primary goal:** credibility and qualified enquiries.

| Page | Pattern / section | Notes |
| --- | --- | --- |
| Home | Hero — Split, Logo cloud, Services — Three cards, Proof — Key figures, Testimonials, CTA — Brand band | Lead with the outcome, not the company history |
| About | Sectioned Page + custom content | Team, story, values; add real photos |
| Services | Services — Three cards → dedicated service pages | One page per service with its own CTA |
| Work / Case studies | Post grid or custom post type | Use a project-specific CPT in the companion plugin |
| Contact | Contact — Split | Short form, direct email/phone, map if useful |
| Legal | Content only | Privacy, terms, cookies |

Menus: `Primary` (Home, About, Services, Work, Contact), `Footer`, `Legal`.
Settings: brand palette, logo, credit, login slug. SEO plugin recommended.

## Service business / local service

**Primary goal:** calls, bookings or quote requests.

| Page | Pattern / section | Notes |
| --- | --- | --- |
| Home | Hero — Centered/Split, Services, How it works, Pricing, Testimonials, FAQ, CTA | Repeat the primary action near the top and bottom |
| Services | One page per service | Include scope, process, proof and pricing guidance |
| Pricing | Pricing — Three plans | Or a single "request a quote" page |
| About | Sectioned Page | Trust: team, certifications, service area |
| Contact / Book | Contact — Split | Form, phone, hours, service area |
| FAQ | FAQ — Accordion | Reduce repetitive support questions |
| Legal | Content only | Terms, privacy, cancellation policy |

Menus: `Primary` (Home, Services, Pricing, About, Contact), `Footer`, `Legal`.
Add local business schema through the SEO plugin, not the theme. If the project
is local, verify NAP consistency and Google Business Profile.

## Ecommerce / WooCommerce store

**Primary goal:** product discovery and checkout completion.

| Page | Pattern / section | Notes |
| --- | --- | --- |
| Home | Hero — Split, Featured products, Categories, Proof, FAQ, CTA | Keep the path to shop/categories obvious |
| Shop | WooCommerce shop archive | No template override; theme styles and hooks only |
| Product | WooCommerce single product | Use WooCommerce templates, not copies |
| Cart / Checkout | WooCommerce pages | Transactional pages are marked non-cacheable |
| About | Sectioned Page | Brand story and trust signals |
| FAQ / Shipping | FAQ — Accordion + content | Shipping, returns, sizing, payment |
| Contact | Contact — Split | Support expectations and response time |
| Legal | Content only | Terms, privacy, returns, cookies |

Menus: `Primary` (Shop, Categories, About, FAQ, Contact), `Footer`, `Legal`.
Enable WooCommerce, HPOS and the Site Manager role's store capabilities.
Do not add payment logic to the theme/plugin. Test cart, checkout, emails,
coupons, tax and shipping in the Docker environment or staging.

## Blog / content / publication

**Primary goal:** repeat readership and subscriptions.

| Page | Pattern / section | Notes |
| --- | --- | --- |
| Home | Hero — Centered, Latest posts, Topic list, Newsletter CTA | Editorial, not a corporate hero |
| Blog index | Standard `index.php` / archive templates | Sidebar appears when widgets exist |
| Single post | `single.php` | Reading width, author, date, related posts optional |
| Category / tag | Archive template | Clear title and description |
| About | Sectioned Page | Author/editorial policy |
| Contact | Contact — Split | Tips, corrections, partnerships |
| Newsletter | Landing Page or CTA | Use the email provider's form |

Menus: `Primary` (Home, Topics, About, Contact), `Footer`, `Legal`.
Typography and reading comfort matter more than decorative sections. Keep
images optimized and avoid heavy animation.

## Hybrid projects

Combine archetypes only when the business needs it:

- **Service + store** — keep service pages and shop separate; use one primary
  navigation and distinct CTAs.
- **Corporate + blog** — use the corporate home but a proper blog index and
  single-post layout; do not bury articles under "News".
- **Store + content** — product education articles should link to products and
  vice versa; keep transactional pages out of content caches.

## Choosing sections

1. Write the page's single job in one sentence.
2. Pick the hero that matches the proof available (split for a product/visual,
   centered for a statement).
3. Add only the sections that answer the next objection: services, process,
   proof, pricing, FAQ, CTA.
4. Remove placeholder sections rather than filling them with generic copy.
5. Reuse the same section order across similar pages for consistency.

## Content-first rule

Do not invent testimonials, statistics, certifications or client logos. Use
clearly marked placeholders during development and replace them with verified
content before launch. Honest empty states are better than fabricated proof.

## Related documents

- [Components and patterns](components-and-patterns.md)
- [Using in a project](using-in-a-project.md)
- [Docker test environment](docker.md)
- [Customization](customization.md)
