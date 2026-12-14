# WooCommerce page structure

WooCommerce owns products, orders, payments, emails, taxes, shipping and
customer data. The theme adds a consistent presentation layer around those
features without copying WooCommerce templates. That keeps the starter kit
compatible with WooCommerce updates and HPOS.

## Where the code lives

| Path | Purpose |
| --- | --- |
| `inc/woocommerce/setup.php` | Product image sizes, gallery support, HPOS declaration, body class |
| `inc/woocommerce/template-hooks.php` | Content wrapper, columns, related products, breadcrumbs, empty cart |
| `inc/woocommerce/archive.php` | Shop/category/tag hero, category chips, result context, support panel |
| `inc/woocommerce/single-product.php` | Order assurances below add to cart |
| `inc/woocommerce/cart-checkout.php` | Progress steps, order confirmation, support notes, block support |
| `inc/woocommerce/my-account.php` | Dashboard shortcut cards, order support note |
| `assets/src/css/woocommerce.css` | Source styles compiled to `assets/css/woocommerce.css` |
| `woocommerce/` | Intentionally empty; only add an override for a concrete project need |

WooCommerce templates are never overridden in the shared theme. Product and
archive markup comes from WooCommerce; the theme styles it and adds content
through documented hooks.

## Page map

### Shop archive

- Catalog hero wraps WooCommerce's own title and description, including term
  descriptions on category/tag archives.
- Product category chips appear on the main shop page.
- The default result count and sorting controls stay in place and are styled.
- A support panel links to My Account and the contact page when those pages
  exist.
- Product grids use the same card language as the blog: image, title, rating,
  price and full-width add-to-cart button.

### Product category and tag archives

They use the same hero and product grid. The hero shows the term name and
description from WooCommerce, so no duplicate title is printed. Add category
images and descriptions in **Products → Categories** for a richer archive.

### Single product

- Gallery, summary, price, short description and add-to-cart form are styled.
- A short assurance list appears below the add-to-cart form: email confirmation,
  order tracking in My Account, contact link and the store terms page when set.
- Tabs, product meta and related products are styled.
- Variable products use the normal WooCommerce variation form.

### Cart and checkout

- A three-step progress bar (Cart → Checkout → Confirmation) is printed for both
  classic shortcode pages and the Cart/Checkout blocks.
- Cart tables, quantity fields, coupons, totals and the checkout order review
  are styled as cards.
- Support links appear only when a contact page exists.
- Checkout notes state that an order confirmation email is sent after ordering.
- The theme does not implement payment logic; gateways and their settings remain
  in WooCommerce.

### Order received

- Shows the progress bar, the standard order overview and a "What happens next"
  panel with the order number, account link and support link.
- Order details, totals and payment instructions remain WooCommerce output.

### My Account

The My Account page uses WooCommerce's endpoint system. The theme styles the
navigation as a sidebar and adds dashboard shortcut cards for:

- Orders (with order count)
- Downloads (with available file count)
- Addresses (billing and shipping)
- Payment methods
- Account details
- Support (when a contact page exists)

The endpoint pages themselves — orders, view order, payment methods, addresses,
account details, downloads, lost password and logout — are WooCommerce
templates styled by the theme. No custom endpoint logic is added.

## Extension points

Use WooCommerce's own hooks first. The theme adds these presentation hooks:

| Hook | Type | Use |
| --- | --- | --- |
| `webiro_theme_wc_catalog_hero_start` | action | Replace or extend the catalog hero opening markup |
| `webiro_theme_wc_catalog_hero_end` | action | Close/replace the catalog hero |
| `webiro_theme_wc_shop_categories` | action | Category shortcut list |
| `webiro_theme_wc_catalog_support` | action | Support panel after the loop |
| `webiro_theme_wc_product_assurances` | action | Assurance list on single products |
| `webiro_theme_wc_steps` | function | Render the cart/checkout progress bar |
| `webiro_theme_wc_order_received` | action | Order confirmation next steps |
| `webiro_theme_wc_account_dashboard_cards` | action | Account dashboard shortcut grid |

Project-specific store changes belong in the client child theme or a companion
plugin. For example:

```php
remove_action( 'woocommerce_after_shop_loop', 'webiro_theme_wc_catalog_support', 20 );

add_action( 'woocommerce_after_shop_loop', function () {
	echo '<p class="mt-8 text-sm text-slate-500">Delivery estimates are shown at checkout.</p>';
} );
```

## Theme settings

WooCommerce uses the same branding tokens as the rest of the theme:

- `--wb-color-primary` — buttons, prices, active account navigation
- `--wb-color-secondary` — button hover, gradients
- `--wb-color-accent` — sale badges, highlights, stars
- `--wb-radius` — reserved for project radius extensions

Set these under **Webiro Core → Branding**. Without the plugin the theme's
fallback palette is used.

## Testing checklist

Run the Docker stack with WooCommerce installed:

```bash
npm run docker:setup
npm run docker:wp -- plugin install woocommerce --activate
npm run docker:seed
```

Then verify:

- [ ] Shop, category and tag archives show the hero and product grid
- [ ] Product search and sorting still work
- [ ] Simple, variable and out-of-stock products render correctly
- [ ] Add to cart, cart update, coupon and remove item work
- [ ] Classic cart/checkout and block cart/checkout show the progress bar
- [ ] Checkout validation, order placement and confirmation email
- [ ] My Account dashboard cards and every endpoint
- [ ] Orders, payment methods, addresses, downloads and account details
- [ ] Logged-out login, registration and lost password forms
- [ ] RTL locale and mobile widths
- [ ] HPOS compatibility declaration is visible under **WooCommerce → Status**

Do not add payment credentials, API secrets or downloaded plugin ZIPs to git.
Use the Docker volumes for temporary store data and reset them when needed.
