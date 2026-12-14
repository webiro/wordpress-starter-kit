<?php
/**
 * Blog sidebar.
 *
 * @package Webiro_Starter_Kit
 */

defined( 'ABSPATH' ) || exit;

if ( ! webiro_theme_has_sidebar() ) {
	return;
}
?>
<aside class="w-full shrink-0 lg:w-80" aria-label="<?php esc_attr_e( 'Sidebar', 'webiro-starter-kit' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
