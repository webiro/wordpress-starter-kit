# Page templates

| File | Template name | Use |
| --- | --- | --- |
| `full-width.php` | Full Width | Pages that need the container but no narrow content column |
| `canvas.php` | Canvas | Blank landing pages without header/footer |
| `landing.php` | Landing Page | Marketing page with hero from title/excerpt plus editable content |
| `sectioned.php` | Sectioned Page | Content plus reusable section parts registered through `webiro_page_sections` |

Page templates are PHP files in this directory with a `Template Name:` header.
WordPress lists them in the page editor. Keep page-template-specific markup here
and put reusable building blocks in `../components/` or `../template-parts/sections/`.
