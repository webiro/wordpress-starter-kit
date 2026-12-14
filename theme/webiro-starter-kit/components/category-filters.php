<?php
/**
 * Component: category filters.
 *
 * Renders filter links; the active term (from the current query / archive)
 * is marked with aria-current. Filtering itself is link/query based — no JS
 * dependency.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_category_filters' ) ) {
	/**
	 * Render category filter chips/links.
	 *
	 * @param array<string, mixed> $args taxonomy, terms (WP_Term[]|null), all_label, all_url, variant (chips|list), class.
	 * @return void
	 */
	function webiro_component_category_filters( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'taxonomy'  => 'category',
				'terms'     => null,
				'all_label' => '',
				'all_url'   => '',
				'variant'   => 'chips',
				'class'     => '',
			)
		);
		$terms = $args['terms'];
		if ( null === $terms ) {
			$terms = get_terms(
				array(
					'taxonomy'   => $args['taxonomy'],
					'hide_empty' => true,
				)
			);
		}
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return;
		}
		$queried = get_queried_object();
		$is_chips = 'chips' === $args['variant'];
		?>
		<nav aria-label="<?php esc_attr_e( 'Categories', 'webiro-starter-kit' ); ?>" class="<?php echo esc_attr( $args['class'] ); ?>">
			<ul class="<?php echo $is_chips ? 'flex flex-wrap gap-2' : 'space-y-1'; ?>">
				<?php if ( '' !== $args['all_url'] ) : ?>
					<li>
						<a class="<?php echo $is_chips ? 'inline-flex rounded-full border border-[var(--wb-color-border)] bg-white px-3 py-1.5 text-sm hover:border-[var(--wb-color-accent)]' : 'text-sm hover:underline'; ?>"
							href="<?php echo esc_url( $args['all_url'] ); ?>" <?php echo ! $queried instanceof WP_Term ? 'aria-current="page"' : ''; ?>>
							<?php echo esc_html( $args['all_label'] ? $args['all_label'] : __( 'All', 'webiro-starter-kit' ) ); ?>
						</a>
					</li>
				<?php endif; ?>
				<?php foreach ( $terms as $term ) : ?>
					<?php
					$is_current = $queried instanceof WP_Term && (int) $queried->term_id === (int) $term->term_id;
					?>
					<li>
						<a class="<?php echo $is_chips ? 'inline-flex items-center gap-1 rounded-full border px-3 py-1.5 text-sm ' . ( $is_current ? 'border-[var(--wb-color-accent)] bg-[var(--wb-color-accent)] font-semibold text-white' : 'border-[var(--wb-color-border)] bg-white hover:border-[var(--wb-color-accent)]' ) : 'text-sm ' . ( $is_current ? 'font-bold text-[var(--wb-color-primary)]' : 'hover:underline' ); ?>"
							href="<?php echo esc_url( get_term_link( $term ) ); ?>" <?php echo $is_current ? 'aria-current="page"' : ''; ?>>
							<?php echo esc_html( $term->name ); ?>
							<span class="text-xs opacity-70">(<?php echo esc_html( number_format_i18n( $term->count ) ); ?>)</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<?php
	}
}
