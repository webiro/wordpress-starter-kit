# Page layouts

The starter kit ships default layouts for the pages almost every project needs.
They are deliberately neutral: they use the site title, tagline, menu and page
content, and avoid invented testimonials, statistics or client copy.

## Default page map

| Page | Template | What it renders |
| --- | --- | --- |
| Home | `front-page.php` | Kit split hero, static front page content if set, services, process, latest products (WooCommerce), latest articles, FAQ and contact CTA — all built from UI Kit components |
| Blog | `home.php` | Editorial header, topic links, post card grid, sidebar, pagination |
| About | `page-about.php`, `page-about-us.php`, `templates/about.php` | Hero with title/excerpt/featured image, page content, `webiro_about_after_content` |
| Contact | `page-contact.php`, `page-contact-us.php`, `templates/contact.php` | Hero, page content, contact details panel, optional form shortcode |
| Shop | WooCommerce `archive-product.php` | Catalog hero, category chips, product grid, support panel |
| Product category / tag | WooCommerce `archive-product.php` | Term hero with description, product grid, support panel |
| Single product | WooCommerce `single-product.php` | Gallery, summary, assurances, tabs, related products |
| Cart | WooCommerce cart shortcode or Cart block | Progress steps, cart table, totals, support link |
| Checkout | WooCommerce checkout shortcode or Checkout block | Progress steps, fields, order review, confirmation note |
| Order received | WooCommerce thank-you page | Progress steps, order overview, next steps |
| My Account | WooCommerce `[woocommerce_my_account]` | Account navigation, dashboard cards, endpoint content |
| Orders | My Account endpoint | Order table, actions, support note |
| Payment methods | My Account endpoint | Saved payment methods |
| Addresses | My Account endpoints | Billing and shipping address forms |
| Account details | My Account endpoint | Name, email, password form |
| Downloads | My Account endpoint | Available downloads |
| Landing Page | `templates/landing.php` | Hero from title/excerpt, content, `webiro_landing_after_content` |
| Sectioned Page | `templates/sectioned.php` | Content plus sections from `webiro_page_sections` |
| Full Width / Canvas | `templates/full-width.php`, `templates/canvas.php` | Structural page variants |

## Homepage

`front-page.php` works in two modes:

1. **Static front page assigned** — uses the page title, excerpt, featured image
   and content, then latest posts and a contact CTA when a contact page exists.
2. **No static page** — falls back to a centered hero with the site title,
   tagline and links to the shop/blog/about/contact pages that exist.

The homepage does not hardcode client copy. Add project content through the
front page, patterns or a child theme. Use `webiro_front_page_after_content` to
append sections after the static page content.

## Blog

`home.php` is used when a page is assigned under **Settings → Reading → Posts
page**. It adds an editorial header, category links, the shared card grid and
the optional blog sidebar. `index.php` remains the fallback for other archives.

## About and Contact

The slug templates apply automatically to `about`, `about-us`, `contact` and
`contact-us`. Projects using another slug can select **About Page** or
**Contact Page** in the page editor.

Contact details come from `webiro_theme_contact_details`:

```php
add_filter(
	'webiro_theme_contact_details',
	function ( $details ) {
		$details['phone']   = '+1 555 000 0000';
		$details['address'] = 'Street 1, City';
		$details['hours']   = 'Monday–Friday, 9:00–17:00';
		return $details;
	}
);
```

The form area accepts a plugin shortcode:

```php
add_filter( 'webiro_theme_contact_form', function () {
	return '[contact-form-7 id="123"]';
} );
```

Call-to-action links are discovered from page slugs, so no URL is hardcoded. If
a contact page is missing, contact links are hidden rather than pointing to a
404.

## Seeding the default pages

Activating the theme seeds Home, Blog, About Us, Contact Us and the legal
page (plus the WooCommerce store pages when WooCommerce is active) through
`inc/default-pages.php`. The seeded language is Persian (`fa_IR`) by default;
when WPML or Polylang is active the site language is used instead. Existing
pages are never overwritten, and the front/posts pages are only assigned when
unset. The Docker seeder additionally builds the navigation menus on top of
the same page set:

```bash
npm run docker:setup   # seeds unless WP_SEED_CONTENT=0
npm run docker:seed    # run again after installing WooCommerce
```

See [docker.md](docker.md).

## Related documents

- [WooCommerce](woocommerce.md)
- [Components and patterns](components-and-patterns.md)
- [Site blueprints](site-blueprints.md)
- [Using in a project](using-in-a-project.md)
