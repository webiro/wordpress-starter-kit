# Components and patterns

The starter kit has three reusable layers:

| Layer | Location | Best for |
| --- | --- | --- |
| PHP components | `theme/webiro-starter-kit/components/` | Classic templates, section parts, child themes |
| Section parts | `theme/webiro-starter-kit/template-parts/sections/` | Composing pages in PHP with data arrays |
| Block patterns | `theme/webiro-starter-kit/patterns/` | Editors composing pages visually in Gutenberg |

Use the lightest layer that fits. A component is a single building block; a
section part combines components and a container; a pattern is editable content
for the block editor.

## Components

Components are guarded functions named `webiro_component_*`. They echo escaped
markup and accept one associative array.

```php
webiro_component_hero(
	array(
		'eyebrow'         => __( 'For growing teams', 'client-theme' ),
		'title'           => __( 'A clear promise goes here', 'client-theme' ),
		'description'     => __( 'One or two sentences of supporting copy.', 'client-theme' ),
		'primary_label'   => __( 'Book a call', 'client-theme' ),
		'primary_url'     => home_url( '/contact/' ),
		'secondary_label' => __( 'See services', 'client-theme' ),
		'secondary_url'   => home_url( '/services/' ),
		'image_id'        => 123,
		'align'           => 'start',
	)
);
```

Available components and arguments are documented in
`theme/webiro-starter-kit/components/README.md`. Key conventions:

- Use `esc_html()`, `esc_attr()`, `esc_url()` or `wp_kses_post()` for output.
- Accept attachment IDs for images rather than raw URLs when possible.
- Use `--wb-*` tokens instead of hardcoded brand colors.
- Use logical properties (`ms-*`, `me-*`, `text-start`, `text-end`) for RTL.
- Keep components free of queries, settings writes and business logic.

## Section parts

Section parts live in `template-parts/sections/` and can be included with data:

```php
get_template_part(
	'template-parts/sections/features',
	null,
	array(
		'eyebrow' => __( 'What we do', 'client-theme' ),
		'title'   => __( 'Services built around outcomes', 'client-theme' ),
		'items'   => array(
			array(
				'icon'        => '01',
				'title'       => __( 'Strategy', 'client-theme' ),
				'description' => __( 'Clarify the audience and offer.', 'client-theme' ),
			),
			array(
				'icon'        => '02',
				'title'       => __( 'Design', 'client-theme' ),
				'description' => __( 'Compose from reusable components.', 'client-theme' ),
			),
		),
	)
);
```

Included parts: `hero`, `features`, `stats`, `testimonials`, `faq`, `pricing`,
`logos`, `contact`, `post-grid`, `cta`.

The **Sectioned Page** template (`templates/sectioned.php`) renders content and
then sections returned by the `webiro_page_sections` filter. A child theme or
companion plugin can map page slugs to section definitions. See the scaffold at
`scaffolds/client-child-theme/functions.php`.

## Block patterns

Patterns are auto-registered from `patterns/` and appear in the block inserter
under **Webiro: Hero**, **Webiro: Sections**, **Webiro: Commerce** and
**Webiro: Calls to action**.

| Pattern | Use |
| --- | --- |
| Hero — Centered | Statement or campaign hero |
| Hero — Split | Product/visual hero |
| Services — Three cards | Core services or features |
| Proof — Key figures | Quantified proof |
| Proof — Testimonials | Customer quotes |
| FAQ — Accordion | Objection handling |
| Pricing — Three plans | Packages or plans |
| CTA — Brand band | Closing conversion section |
| Proof — Logo cloud | Client/partner names |
| Contact — Split | Contact details and form |

Pattern content is placeholder copy. Replace it with verified project content.
Patterns are plain PHP/HTML and are scanned by Tailwind during the build, so no
separate pattern build step exists.

## Page templates

| Template | Purpose |
| --- | --- |
| Full Width | Container without the narrow content column |
| Canvas | No header/footer; use for standalone campaigns |
| Landing Page | Hero from title/excerpt, content, `webiro_landing_after_content` hook |
| Sectioned Page | Content plus `webiro_page_sections` |
| About Page | Hero, featured image, content and `webiro_about_after_content` |
| Contact Page | Hero, content, contact details and optional form shortcode |

Default home, blog, about and contact layouts are documented in
[page-layouts.md](page-layouts.md). WooCommerce page structure is documented in
[woocommerce.md](woocommerce.md).

## Adding something new

1. Check the component/pattern/section tables first; reuse before creating.
2. If it is project-specific, add it to the child theme or companion plugin.
3. If it is generally useful, add it upstream with docs, translation-ready
   strings, escaping, RTL support and a changelog entry.
4. Run `npm run build` (Tailwind class discovery) and `npm run validate`.
5. Test with the Docker stack in both LTR and RTL, at mobile and desktop widths.

## Naming

- Components: `webiro_component_<name>()`.
- Section parts: `template-parts/sections/<name>.php`.
- Patterns: slug `webiro-starter-kit/<name>`, file `<name>.php`.
- Project-only functions: prefix with the project slug, not `webiro_`.
- Translation domain: the package or child theme that owns the string.

## Accessibility

- One `h1` per page; section headings start at `h2`.
- Buttons and links have visible focus styles.
- FAQ uses native `details`/`summary`.
- Images require meaningful `alt` text; decorative images use empty alt.
- Color is never the only signal; text and icons carry meaning.
- Motion respects `prefers-reduced-motion` where animation is added.
