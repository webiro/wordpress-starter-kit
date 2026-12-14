<?php
/**
 * Component: carousel shell.
 *
 * Renders a scroll-snap track with previous/next controls. Items are trusted
 * HTML strings produced by the calling template part (cards). Behaviour
 * (buttons, keyboard, reduced-motion) lives in assets/src/js/app.js;
 * autoplay only when $args['autoplay'] is truthy and reduced motion is off.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_carousel' ) ) {
	/**
	 * Render a carousel.
	 *
	 * @param array<string, mixed> $args items (string[] html), label (accessible name), id, autoplay (bool), class, item_class.
	 * @return void
	 */
	function webiro_component_carousel( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'items'      => array(),
				'label'      => '',
				'id'         => 'wb-carousel',
				'autoplay'   => false,
				'class'      => '',
				'item_class' => 'w-[82%] shrink-0 sm:w-[46%] lg:w-[31.5%]',
			)
		);
		if ( empty( $args['items'] ) ) {
			return;
		}
		$id = sanitize_html_class( $args['id'] );
		$label = $args['label'] ? $args['label'] : __( 'Carousel', 'webiro-starter-kit' );
		?>
		<section class="wb-carousel <?php echo esc_attr( $args['class'] ); ?>" data-webiro-carousel data-autoplay="<?php echo $args['autoplay'] ? '1' : '0'; ?>" aria-roledescription="carousel" aria-label="<?php echo esc_attr( $label ); ?>">
			<div class="flex items-center justify-between gap-3">
				<div class="flex gap-2">
					<button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[var(--wb-color-border)] bg-white text-lg hover:bg-[var(--wb-color-surface)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--wb-color-accent)]" data-wb-carousel-prev aria-label="<?php esc_attr_e( 'Previous', 'webiro-starter-kit' ); ?>">
						<span aria-hidden="true" class="wb-icon-prev">←</span>
					</button>
					<button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[var(--wb-color-border)] bg-white text-lg hover:bg-[var(--wb-color-surface)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--wb-color-accent)]" data-wb-carousel-next aria-label="<?php esc_attr_e( 'Next', 'webiro-starter-kit' ); ?>">
						<span aria-hidden="true" class="wb-icon-next">→</span>
					</button>
				</div>
				<p class="text-xs text-[var(--wb-color-muted)]" data-wb-carousel-status aria-live="polite"></p>
			</div>
			<div id="<?php echo esc_attr( $id ); ?>" class="wb-carousel__track mt-4 flex gap-4 overflow-x-auto pb-2" tabindex="0" aria-label="<?php echo esc_attr( $label ); ?>">
				<?php foreach ( $args['items'] as $webiro_item_html ) : ?>
					<div class="wb-carousel__item <?php echo esc_attr( $args['item_class'] ); ?>" role="group" aria-roledescription="slide">
						<?php echo $webiro_item_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- produced by card template parts with escaped args. ?>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
