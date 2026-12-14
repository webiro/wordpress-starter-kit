# Page templates

| File | Template name | Use |
| --- | --- | --- |
| `full-width.php` | Full Width | Pages that need the container but no narrow content column |
| `canvas.php` | Canvas | Blank landing pages without header/footer |
| `landing.php` | Landing Page | Marketing page with hero from title/excerpt plus editable content |
| `sectioned.php` | Sectioned Page | Content plus reusable section parts registered through `webiro_page_sections` |
| `about.php` | About Page | About layout with hero, featured image and content |
| `contact.php` | Contact Page | Contact layout with details panel and optional form shortcode |

Page templates are PHP files in this directory with a `Template Name:` header.
WordPress lists them in the page editor. Keep page-template-specific markup here
and put reusable building blocks in `../components/` or `../template-parts/sections/`.

## Automatic slug layouts

These root templates apply without selecting a page template:

| File | Applies to |
| --- | --- |
| `front-page.php` | Homepage (static front page or latest posts) |
| `home.php` | Page assigned as the Posts page |
| `page-about.php` | Page with slug `about` |
| `page-about-us.php` | Page with slug `about-us` |
| `page-contact.php` | Page with slug `contact` |
| `page-contact-us.php` | Page with slug `contact-us` |

WooCommerce pages are handled by WooCommerce templates and the presentation
hooks in `../inc/woocommerce/`. See `docs/woocommerce.md`.
