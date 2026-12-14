<?php
/**
 * Component: author profile.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'webiro_component_author_profile' ) ) {
	/**
	 * Render an author profile card. Pass a user ID/name/avatar explicitly, or
	 * omit to use the current post's author.
	 *
	 * @param array<string, mixed> $args user_id (int), name, bio, avatar_url, url, role_label, class.
	 * @return void
	 */
	function webiro_component_author_profile( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'user_id'    => 0,
				'name'       => '',
				'bio'        => '',
				'avatar_url' => '',
				'url'        => '',
				'role_label' => '',
				'class'      => '',
			)
		);

		$user_id = (int) $args['user_id'];
		if ( ! $user_id && function_exists( 'get_the_author_meta' ) ) {
			$user_id = (int) get_the_author_meta( 'ID' );
		}
		$name = $args['name'] ? $args['name'] : ( $user_id ? get_the_author_meta( 'display_name', $user_id ) : '' );
		$bio  = $args['bio'] ? $args['bio'] : ( $user_id ? get_the_author_meta( 'description', $user_id ) : '' );
		$url  = $args['url'] ? $args['url'] : ( $user_id ? get_author_posts_url( $user_id ) : '' );
		$avatar = $args['avatar_url'] ? $args['avatar_url'] : ( $user_id ? get_avatar_url( $user_id, array( 'size' => 96 ) ) : '' );

		if ( '' === $name ) {
			return;
		}
		$name_html = $url
			? '<a class="font-bold text-[var(--wb-color-primary)] hover:underline" href="' . esc_url( $url ) . '">' . esc_html( $name ) . '</a>'
			: '<span class="font-bold text-[var(--wb-color-primary)]">' . esc_html( $name ) . '</span>';
		?>
		<div class="flex items-start gap-4 <?php echo esc_attr( $args['class'] ); ?>">
			<?php if ( $avatar ) : ?>
				<img class="h-14 w-14 shrink-0 rounded-full object-cover" src="<?php echo esc_url( $avatar ); ?>" alt="" width="56" height="56" loading="lazy" decoding="async">
			<?php endif; ?>
			<div class="min-w-0">
				<p><?php echo $name_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></p>
				<?php if ( '' !== $args['role_label'] ) : ?>
					<p class="text-xs text-[var(--wb-color-muted)]"><?php echo esc_html( $args['role_label'] ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $bio ) : ?>
					<p class="mt-1 text-sm leading-7 text-[var(--wb-color-muted)]"><?php echo esc_html( $bio ); ?></p>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
