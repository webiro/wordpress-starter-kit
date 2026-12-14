# Component library

Presentation-only PHP components shared by page templates, section parts and
child themes. Each component:

- echoes escaped markup;
- accepts a single array of arguments;
- uses `--wb-*` branding tokens and Tailwind utilities;
- works in RTL and LTR because it uses logical properties;
- never queries content or saves settings.

## Available components

| Function | Purpose |
| --- | --- |
| `webiro_component_hero()` | Hero with eyebrow, title, description, media and up to two CTAs |
| `webiro_component_section_heading()` | Eyebrow, heading and description |
| `webiro_component_feature_card()` | Service/feature card with optional link |
| `webiro_component_cta()` | Call-to-action band (brand or light) |
| `webiro_component_stats()` | Key-figure grid |
| `webiro_component_testimonial()` | Quote card |
| `webiro_component_faq_item()` | Accessible `details`/`summary` FAQ item |
| `webiro_component_pricing_card()` | Pricing plan card |
| `webiro_component_logo_cloud()` | Client/partner logo row |
| `webiro_component_contact_panel()` | Contact details plus optional shortcode area |

## Example

```php
webiro_component_feature_card(
	array(
		'title'       => __( 'Managed hosting', 'client-theme' ),
		'description' => __( 'Fast, monitored hosting on a stack your team knows.', 'client-theme' ),
		'icon'        => '01',
		'link_label'  => __( 'Learn more', 'client-theme' ),
		'link_url'    => home_url( '/hosting/' ),
	)
);
```

## Adding a component

1. Create `components/name.php` with a guarded `webiro_component_name()` function.
2. Add the file name to the `$components` array in `inc/components.php`.
3. Document the arguments in the function docblock and this table.
4. Use `esc_html()`, `esc_attr()`, `esc_url()` or `wp_kses_post()` for output.
5. Run `npm run build` so Tailwind includes new utility classes, then validate.

Project-specific components belong in the child theme or a companion plugin, not
in this shared package. Propose generally useful components upstream instead.
