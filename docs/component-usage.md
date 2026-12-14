# UI Kit component usage

Practical PHP usage for the UI Kit (`docs/ui-kit.md`). Template parts receive
an `$args` array via `get_template_part( $slug, null, $args )`; render
functions are called directly. All strings shown are examples — pass real
content from posts/products/settings, never hardcode business data in
templates.

## Headers and footers

```php
get_template_part( 'template-parts/headers/shop', null, array(
	'announcement' => 'ارسال رایگان برای سفارش‌های بالای ۵۰۰ هزار تومان',
	'cta_label'    => 'مشاهده تخفیف‌ها',
	'cta_url'      => home_url( '/shop/' ),
) );

get_template_part( 'template-parts/footers/newsletter', null, array(
	'tagline'       => 'هر هفته، یک ایمیل کوتاه درباره‌ی محصول و مقالات تازه.',
	'contact_email' => 'info@example.ir',
	'social'        => array( 'اینستاگرام' => 'https://instagram.com/example' ),
) );
```

Menus come from the `primary` / `footer` / `legal` theme locations. Assign
them under Appearance → Menus; fallbacks render a page list when no menu is
assigned (primary only).

## Heroes

```php
get_template_part( 'template-parts/heroes/split', null, array(
	'eyebrow'         => 'آژانس خدمات دیجیتال',
	'title'           => 'وب‌سایتی می‌سازیم که مشتری بیاورد',
	'description'     => 'طراحی و توسعه‌ی وب‌سایت‌های شرکتی و فروشگاهی با تمرکز بر سرعت و تجربه‌ی کاربری فارسی‌زبان.',
	'primary_label'   => 'مشاوره‌ی رایگان',
	'primary_url'     => home_url( '/contact-us/' ),
	'secondary_label' => 'مشاهده نمونه‌کارها',
	'secondary_url'   => home_url( '/portfolio/' ),
	'image_id'        => get_theme_mod( 'hero_image_id' ),
	'image_alt'       => '',
) );
```

Variants: `image`, `split`, `editorial`, `typography`, `promo` (same args).

## Product cards

With WooCommerce (values from the product, args override):

```php
get_template_part( 'template-parts/cards/products/discount', null, array(
	'product_id' => $product->get_id(),
	'show_cart'  => true,
) );
```

Without WooCommerce (explicit data):

```php
get_template_part( 'template-parts/cards/products/minimal', null, array(
	'name'       => 'هدفون بی‌سیم سونی WH-1000XM5',
	'url'        => home_url( '/product/sony-wh-1000xm5/' ),
	'image_url'  => 'https://example.com/images/headphones.jpg',
	'price'      => 14500000,
	'old_price'  => 16900000,
	'currency'   => 'تومان',
	'rating'     => 4.5,
	'rating_count' => 128,
) );
```

Variants: `minimal`, `discount`, `editorial`, `horizontal`, `compact`.

## Article cards

Inside a loop no args are needed (current post is used):

```php
while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/cards/articles/standard' );
}
```

Explicit data (e.g. a featured section):

```php
get_template_part( 'template-parts/cards/articles/featured', null, array(
	'post_id' => $featured_id,
) );
```

Variants: `standard`, `editorial`, `horizontal`, `text-only`, `featured`.

## Layouts

Render cards to strings, then hand them to a layout part:

```php
$items = array();
foreach ( $featured_posts as $post_id ) {
	ob_start();
	get_template_part( 'template-parts/cards/articles/featured', null, array( 'post_id' => $post_id ) );
	$items[] = ob_get_clean();
}
get_template_part( 'template-parts/layouts/grid-featured', null, array( 'items' => $items ) );
```

Layouts: `grid-2`, `grid-3`, `grid-4`, `grid-asymmetric`, `grid-featured`,
`masonry-editorial`, `masonry-gallery`.

## FAQ, carousels and sections

```php
get_template_part( 'template-parts/sections/faq-two-column', null, array(
	'heading' => 'پرسش‌های متداول',
	'items'   => array(
		array( 'question' => 'سفارش چه زمانی ارسال می‌شود؟', 'answer' => 'سفارش‌های قبل از ساعت ۱۴ همان روز کاری پست می‌شوند.', 'open' => true ),
		array( 'question' => 'امکان بازگشت کالا هست؟', 'answer' => 'تا ۷ روز پس از تحویل، بدون باز کردن پلمب.' ),
	),
) );

get_template_part( 'template-parts/ui/carousels/products', null, array(
	'heading'     => 'پرفروش‌ترین محصولات',
	'product_ids' => $best_seller_ids,
	// 'autoplay' => false, // default; enables only when explicitly set
) );
```

FAQ variants: `faq-accordion`, `faq-two-column`, `faq-bordered`,
`faq-editorial`. Carousel variants: `products`, `articles`, `testimonials`,
`gallery` (the last two are usually fed via `items`).

## Primitives (components/)

```php
webiro_component_button( array( 'label' => 'دانلود کاتالوگ', 'url' => $catalog_url, 'variant' => 'primary', 'size' => 'lg' ) );
webiro_component_badge( array( 'label' => 'موجود در انبار', 'variant' => 'success' ) );
webiro_component_price( array( 'amount' => 19920000, 'old_amount' => 24900000, 'currency' => 'تومان' ) );
webiro_component_alert( array( 'type' => 'success', 'title' => 'ثبت شد', 'message' => 'درخواست شما با موفقیت ثبت شد.' ) );
webiro_component_tabs( array( 'id' => 'product-info', 'tabs' => array(
	'description' => array( 'label' => 'توضیحات', 'content' => $description_html ),
	'shipping'    => array( 'label' => 'ارسال و بازگشت', 'content' => $shipping_html ),
) ) );
webiro_component_search_form();
webiro_component_newsletter_form( array( 'title' => 'عضویت در خبرنامه' ) );
webiro_component_author_profile( array( 'user_id' => $author_id ) );
webiro_component_empty_state( array( 'title' => 'محصولی پیدا نشد', 'message' => 'فیلترها را تغییر دهید و دوباره تلاش کنید.', 'action_label' => 'مشاهده همه محصولات', 'action_url' => home_url( '/shop/' ) ) );
webiro_component_modal( array( 'id' => 'video-modal', 'title' => 'ویدیوی معرفی', 'content' => $video_html, 'trigger_label' => 'تماشای ویدیو' ) );
webiro_component_dropdown( array( 'label' => 'مرتب‌سازی', 'items' => array( 'جدیدترین' => $newest_url, 'ارزان‌ترین' => $cheap_url ) ) );
webiro_component_category_filters( array( 'taxonomy' => 'category' ) );
```

Newsletter forms are presentation-only (nonce + honeypot included): handle
the submission in a companion plugin via `admin_post` or the form `action`
arg. The contact section already exposes
`webiro_theme_contact_details` / `webiro_theme_contact_form` filters — prefer
those over a second contact form.

## Customizing

- Brand colors/fonts: Webiro → Settings → Branding/Typography (tokens), or
  `assets/custom/app.css` for project CSS.
- One variant's markup: copy that single template part into the child theme.
- Kit behaviour CSS: extend via `assets/custom/app.css`; JS hooks use
  `data-webiro-*` attributes (see `assets/src/js/app.js`).
