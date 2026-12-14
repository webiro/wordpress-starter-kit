<?php
/**
 * Webiro Site Manager role and capability hardening.
 *
 * The role is maintained by the plugin (never by the theme) and survives theme
 * changes. Restrictions are enforced through capabilities and map_meta_cap,
 * not only by hiding admin menu items.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Roles module.
 */
final class Webiro_Core_Roles {

	/**
	 * Option storing the role schema version that was last applied.
	 */
	private const ROLE_VERSION_OPTION = 'webiro_core_role_version';

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_Roles|null
	 */
	private static $instance = null;

	/**
	 * Capabilities that are explicitly denied to site managers.
	 *
	 * @return string[]
	 */
	public static function denied_capabilities() {
		return array(
			// Plugin/theme installation, updates and file editing.
			'install_plugins',
			'activate_plugins',
			'update_plugins',
			'delete_plugins',
			'edit_plugins',
			'install_themes',
			'update_themes',
			'delete_themes',
			'edit_themes',
			'switch_themes',
			'update_core',
			'edit_files',
			// Option-level and privileged capabilities.
			'manage_options',
			'promote_users',
			'promote_user',
			'remove_users',
			'unfiltered_html',
			'import',
			'export',
			// Multisite / network level.
			'manage_network',
			'manage_sites',
			'manage_network_users',
			'manage_network_plugins',
			'manage_network_themes',
			'manage_network_options',
			'upgrade_network',
			'setup_network',
			'create_sites',
			'delete_sites',
		);
	}

	/**
	 * Capabilities granted to the site manager role.
	 *
	 * @return array<string, bool>
	 */
	public static function site_manager_capabilities() {
		$caps = array(
			// Core.
			'read'                   => true,
			'upload_files'           => true,
			'edit_posts'             => true,
			'edit_others_posts'      => true,
			'edit_published_posts'   => true,
			'publish_posts'          => true,
			'delete_posts'           => true,
			'delete_others_posts'    => true,
			'delete_published_posts' => true,
			'edit_pages'             => true,
			'edit_others_pages'      => true,
			'edit_published_pages'   => true,
			'publish_pages'          => true,
			'delete_pages'           => true,
			'delete_others_pages'    => true,
			'delete_published_pages' => true,
			'manage_categories'      => true,
			'manage_links'           => true,
			'moderate_comments'      => true,
			'edit_comment'           => true,
			// Ordinary user management. No promote_users / remove_users.
			'list_users'             => true,
			'create_users'           => true,
			'edit_users'             => true,
			'delete_users'           => true,
			// Menus, widgets and customizer.
			'edit_theme_options'     => true,
			// Webiro settings and dashboard.
			WEBIRO_CORE_CAPABILITY  => true,
			// WooCommerce products, orders and store settings.
			'manage_woocommerce'                 => true,
			'view_woocommerce_reports'           => true,
			'edit_products'                      => true,
			'edit_others_products'               => true,
			'edit_private_products'              => true,
			'edit_published_products'            => true,
			'publish_products'                   => true,
			'read_private_products'              => true,
			'delete_products'                    => true,
			'delete_others_products'             => true,
			'delete_private_products'            => true,
			'delete_published_products'          => true,
			'manage_product_terms'               => true,
			'edit_product_terms'                 => true,
			'delete_product_terms'               => true,
			'assign_product_terms'               => true,
			'edit_shop_orders'                   => true,
			'edit_others_shop_orders'            => true,
			'edit_private_shop_orders'           => true,
			'edit_published_shop_orders'         => true,
			'publish_shop_orders'                => true,
			'read_private_shop_orders'           => true,
			'delete_shop_orders'                 => true,
			'delete_others_shop_orders'          => true,
			'delete_private_shop_orders'         => true,
			'delete_published_shop_orders'       => true,
			'manage_shop_order_terms'            => true,
			'edit_shop_order_terms'              => true,
			'delete_shop_order_terms'            => true,
			'assign_shop_order_terms'            => true,
		);

		/**
		 * Filter site manager capabilities.
		 *
		 * Denied capabilities are removed afterwards regardless of this filter.
		 *
		 * @param array<string, bool> $caps Capabilities.
		 */
		$caps = apply_filters( 'webiro_core_site_manager_capabilities', $caps );

		foreach ( self::denied_capabilities() as $denied ) {
			unset( $caps[ $denied ] );
		}

		return $caps;
	}

	/**
	 * Get singleton.
	 *
	 * @return Webiro_Core_Roles
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Roles a Webiro Site Manager may assign to other users.
	 *
	 * `create_users` alone does not stop a crafted request from assigning the
	 * administrator role, so the role list is restricted here as well.
	 *
	 * @return string[]
	 */
	public static function assignable_roles() {
		return array( 'subscriber', 'contributor', 'author', 'editor' );
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'admin_init', array( $this, 'maybe_upgrade_role' ), 5 );
		add_filter( 'map_meta_cap', array( $this, 'map_meta_cap' ), 10, 4 );
		add_filter( 'editable_roles', array( $this, 'filter_editable_roles' ) );
		add_filter( 'wp_pre_insert_user_data', array( $this, 'filter_new_user_role' ), 10, 3 );
		add_action( 'user_profile_update_errors', array( $this, 'block_self_role_change' ), 10, 3 );
	}

	/**
	 * Activation routine.
	 *
	 * @return void
	 */
	public static function activate() {
		self::install_role();
		self::grant_administrator_capability();
		update_option( self::ROLE_VERSION_OPTION, WEBIRO_CORE_VERSION, false );
	}

	/**
	 * Re-apply the role definition after plugin updates.
	 *
	 * @return void
	 */
	public function maybe_upgrade_role() {
		if ( get_option( self::ROLE_VERSION_OPTION ) === WEBIRO_CORE_VERSION ) {
			return;
		}

		self::activate();
	}

	/**
	 * Create or refresh the role and its capabilities.
	 *
	 * @return void
	 */
	public static function install_role() {
		$caps = self::site_manager_capabilities();
		$role = get_role( WEBIRO_CORE_ROLE );

		if ( ! $role ) {
			add_role( WEBIRO_CORE_ROLE, __( 'Webiro Site Manager', 'webiro-core' ), $caps );
		} else {
			foreach ( $caps as $cap => $grant ) {
				$role->add_cap( $cap, $grant );
			}
		}

		$role = get_role( WEBIRO_CORE_ROLE );
		if ( $role ) {
			foreach ( self::denied_capabilities() as $cap ) {
				$role->remove_cap( $cap );
			}
		}
	}

	/**
	 * Give administrators access to Webiro screens.
	 *
	 * @return void
	 */
	public static function grant_administrator_capability() {
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->add_cap( WEBIRO_CORE_CAPABILITY );
		}
	}

	/**
	 * Whether a user is a site manager without administrator privileges.
	 *
	 * @param WP_User $user User.
	 * @return bool
	 */
	public static function is_restricted_site_manager( $user ) {
		if ( ! $user instanceof WP_User ) {
			return false;
		}

		$roles = (array) $user->roles;

		return in_array( WEBIRO_CORE_ROLE, $roles, true ) && ! in_array( 'administrator', $roles, true );
	}

	/**
	 * Hide roles a site manager must not assign.
	 *
	 * @param array<string, array<string, mixed>> $roles Editable roles.
	 * @return array<string, array<string, mixed>>
	 */
	public function filter_editable_roles( $roles ) {
		$user = wp_get_current_user();

		if ( ! self::is_restricted_site_manager( $user ) ) {
			return $roles;
		}

		$allowed = self::assignable_roles();

		foreach ( array_keys( $roles ) as $role ) {
			if ( ! in_array( $role, $allowed, true ) ) {
				unset( $roles[ $role ] );
			}
		}

		return $roles;
	}

	/**
	 * Force a safe role on users created by a site manager.
	 *
	 * This closes the gap where a crafted POST or REST request supplies
	 * `role=administrator` while the actor only has `create_users`.
	 *
	 * @param array<string, mixed> $userdata User data.
	 * @param bool                 $update   Whether this is an update.
	 * @param int                  $user_id  User id (0 for new users).
	 * @return array<string, mixed>
	 */
	public function filter_new_user_role( $userdata, $update, $user_id ) {
		if ( $update ) {
			return $userdata;
		}

		$user = wp_get_current_user();
		if ( ! self::is_restricted_site_manager( $user ) ) {
			return $userdata;
		}

		$role = isset( $userdata['role'] ) ? (string) $userdata['role'] : (string) get_option( 'default_role', 'subscriber' );

		if ( ! in_array( $role, self::assignable_roles(), true ) ) {
			$userdata['role'] = 'subscriber';
		}

		return $userdata;
	}

	/**
	 * Block a site manager from changing their own role via profile.php.
	 *
	 * @param WP_Error $errors Validation errors.
	 * @param bool     $update Whether this is an update.
	 * @param WP_User  $user   User being edited.
	 * @return void
	 */
	public function block_self_role_change( $errors, $update, $user ) {
		if ( ! $update || ! $user instanceof WP_User ) {
			return;
		}

		if ( (int) $user->ID !== get_current_user_id() ) {
			return;
		}

		if ( ! self::is_restricted_site_manager( wp_get_current_user() ) ) {
			return;
		}

		$requested = isset( $_POST['role'] ) ? sanitize_key( wp_unslash( $_POST['role'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- profile update nonce is verified by core before this action.
		$stored    = get_userdata( (int) $user->ID );
		$existing  = $stored ? (array) $stored->roles : array();

		if ( '' !== $requested && ! in_array( $requested, $existing, true ) ) {
			$errors->add( 'webiro_role_change', __( 'You cannot change your own role.', 'webiro-core' ) );
		}
	}

	/**
	 * Harden meta capabilities for site managers.
	 *
	 * @param string[] $caps    Required primitive capabilities.
	 * @param string   $cap     Meta cap being checked.
	 * @param int      $user_id User being checked.
	 * @param array    $args    Additional arguments (e.g. target user id).
	 * @return string[]
	 */
	public function map_meta_cap( $caps, $cap, $user_id, $args ) {
		$user = get_userdata( $user_id );
		if ( ! $user || ! self::is_restricted_site_manager( $user ) ) {
			return $caps;
		}

		if ( in_array( $cap, self::denied_capabilities(), true ) ) {
			return array( 'do_not_allow' );
		}

		switch ( $cap ) {
			case 'promote_user':
				// A site manager can never change any role, including their own.
				return array( 'do_not_allow' );

			case 'edit_user':
			case 'delete_user':
			case 'remove_user':
				$target_id = isset( $args[0] ) ? (int) $args[0] : 0;

				if ( $target_id > 0 && $target_id !== (int) $user_id ) {
					// Never edit, delete or remove administrators/super admins.
					if ( user_can( $target_id, 'manage_options' ) || user_can( $target_id, 'activate_plugins' ) || is_super_admin( $target_id ) ) {
						return array( 'do_not_allow' );
					}
				}

				if ( $target_id === (int) $user_id && in_array( $cap, array( 'delete_user', 'remove_user' ), true ) ) {
					return array( 'do_not_allow' );
				}
				break;
		}

		return $caps;
	}
}
