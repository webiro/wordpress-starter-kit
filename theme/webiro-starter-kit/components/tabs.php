<?php
/**
 * Component: tabs.
 *
 * Accessible tablist (ARIA tabs pattern). Panels are rendered server-side;
 * assets/src/js/app.js wires keyboard interaction (arrows/Home/End, RTL-aware
 * via physical arrow keys mapping to next/previous visually).
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_tabs' ) ) {
	/**
	 * Render tabs.
	 *
	 * @param array<string, mixed> $args tabs (array of id=>label,content), id (string prefix), class.
	 * @return void
	 */
	function webiro_component_tabs( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'tabs'  => array(),
				'id'    => 'wb-tabs',
				'class' => '',
			)
		);
		if ( empty( $args['tabs'] ) ) {
			return;
		}
		$prefix = sanitize_html_class( $args['id'] );
		$first  = true;
		?>
		<div class="<?php echo esc_attr( $args['class'] ); ?>" data-webiro-tabs>
			<div role="tablist" aria-label="<?php esc_attr_e( 'Tabs', 'webiro-starter-kit' ); ?>" class="flex flex-wrap gap-1 border-b border-[var(--wb-color-border)]">
				<?php foreach ( $args['tabs'] as $tab_id => $tab ) : ?>
					<?php
					$tab_slug = sanitize_html_class( $tab_id );
					$label    = is_array( $tab ) ? ( $tab['label'] ?? '' ) : (string) $tab;
					?>
					<button type="button" role="tab" id="<?php echo esc_attr( $prefix . '-' . $tab_slug . '-tab' ); ?>"
						aria-controls="<?php echo esc_attr( $prefix . '-' . $tab_slug ); ?>"
						aria-selected="<?php echo $first ? 'true' : 'false'; ?>"
						tabindex="<?php echo $first ? '0' : '-1'; ?>"
						class="wb-tab-btn px-4 py-2 text-sm font-semibold text-[var(--wb-color-muted)] transition hover:text-[var(--wb-color-primary)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[var(--wb-color-accent)] aria-selected:text-[var(--wb-color-primary)] aria-selected:shadow-[inset_0_-2px_0_var(--wb-color-accent)]">
						<?php echo esc_html( $label ); ?>
					</button>
					<?php $first = false; ?>
				<?php endforeach; ?>
			</div>
			<?php $first = true; ?>
			<?php foreach ( $args['tabs'] as $tab_id => $tab ) : ?>
				<?php
				$tab_slug = sanitize_html_class( $tab_id );
				$content  = is_array( $tab ) ? ( $tab['content'] ?? '' ) : '';
				?>
				<div role="tabpanel" id="<?php echo esc_attr( $prefix . '-' . $tab_slug ); ?>"
					aria-labelledby="<?php echo esc_attr( $prefix . '-' . $tab_slug . '-tab' ); ?>"
					tabindex="0" class="py-4 text-sm leading-8 text-[var(--wb-color-text)]" <?php echo $first ? '' : 'hidden'; ?>>
					<?php echo wp_kses_post( wpautop( $content ) ); ?>
				</div>
				<?php $first = false; ?>
			<?php endforeach; ?>
		</div>
		<?php
	}
}
