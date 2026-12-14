<?php
/**
 * Branding resolution and output.
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Central branding service.
 */
final class Webiro_Core_Branding {

	/**
	 * Bundled font stacks.
	 *
	 * @var array<string, string>
	 */
	private const FONT_STACKS = array(
		'vazirmatn' => '"Vazirmatn", "Inter", system-ui, -apple-system, "Segoe UI", sans-serif',
		'inter'     => '"Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
		'system'    => 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif',
	);

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_Branding|null
	 */
	private static $instance = null;

	/**
	 * Get singleton.
	 *
	 * @return Webiro_Core_Branding
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public function init() {
		if ( '' !== (string) webiro_core_get_option( 'favicon', '' ) ) {
			remove_action( 'wp_head', 'wp_site_icon', 99 );
		}
		add_action( 'wp_head', array( $this, 'print_favicon' ), 1 );
		add_action( 'admin_head', array( $this, 'print_favicon' ), 1 );
		add_action( 'login_head', array( $this, 'print_favicon' ), 1 );
		add_action( 'wp_head', array( $this, 'print_css_vars' ), 5 );
		add_action( 'admin_head', array( $this, 'print_css_vars' ), 5 );
		add_action( 'enqueue_block_editor_assets', array( $this, 'print_editor_css_vars' ), 20 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_js_config' ), 20 );
	}

	/**
	 * Resolve a font choice to a CSS stack.
	 *
	 * @param string $choice Font choice key.
	 * @return string
	 */
	public function resolve_font( $choice ) {
		if ( '' === $choice ) {
			// Empty setting = bundled theme fonts (Vazirmatn stack).
			return self::FONT_STACKS['vazirmatn'];
		}
		if ( 'custom' === $choice ) {
			$custom = trim( (string) webiro_core_get_option( 'custom_font_stack', '' ) );
			if ( '' !== $custom ) {
				return $custom;
			}
			$choice = 'vazirmatn';
		}

		return self::FONT_STACKS[ $choice ] ?? self::FONT_STACKS['system'];
	}

	/**
	 * Resolved branding array.
	 *
	 * @return array<string, mixed>
	 */
	public function get_all() {
		$size = (int) webiro_core_get_option( 'base_font_size', 16 );

		$branding = array(
			'brand_name'             => (string) webiro_core_get_option( 'brand_name', 'Webiro' ),
			'brand_logo'             => (string) webiro_core_get_option( 'brand_logo', '' ),
			'login_logo'             => (string) webiro_core_get_option( 'login_logo', '' ),
			'primary_color'          => (string) webiro_core_get_option( 'primary_color', '#0b1f3a' ),
			'secondary_color'        => (string) webiro_core_get_option( 'secondary_color', '#12365f' ),
			'accent_color'           => (string) webiro_core_get_option( 'accent_color', '#16a3a3' ),
			'login_background_color' => (string) webiro_core_get_option( 'login_background_color', '#0b1f3a' ),
			'font_body'              => $this->resolve_font( (string) webiro_core_get_option( 'body_font', '' ) ),
			'font_heading'           => $this->resolve_font( (string) webiro_core_get_option( 'heading_font', '' ) ),
			'font_admin'             => $this->resolve_font( (string) webiro_core_get_option( 'admin_font', '' ) ),
			'font_size_base'         => max( 12, min( 24, $size ) ) . 'px',
			'credit_text'            => (string) webiro_core_get_option( 'credit_text', __( 'Built with ❤️ by Webiro', 'webiro-core' ) ),
			'credit_url'             => (string) webiro_core_get_option( 'credit_url', 'https://webiro.ir' ),
			'favicon'                => (string) webiro_core_get_option( 'favicon', '' ),
			'custom_font_light'      => (string) webiro_core_get_option( 'custom_font_light', '' ),
			'custom_font_regular'    => (string) webiro_core_get_option( 'custom_font_regular', '' ),
			'custom_font_bold'       => (string) webiro_core_get_option( 'custom_font_bold', '' ),
			'custom_font_apply'      => (string) webiro_core_get_option( 'custom_font_apply', 'both' ),
			'show_credit'            => (bool) webiro_core_get_option( 'show_credit', true ),
		);

		// Migrate the previous hardcoded credit wording to the current default.
		if ( 'Designed & Developed by Webiro' === $branding['credit_text'] ) {
			$branding['credit_text'] = __( 'Built with ❤️ by Webiro', 'webiro-core' );
		}

		// Uploaded custom font: when a regular file exists, the custom family
		// leads the stacks for the targets selected in settings.
		$custom_stack = $this->get_custom_font_stack( $branding );
		if ( $custom_stack ) {
			if ( in_array( $branding['custom_font_apply'], array( 'site', 'both' ), true ) ) {
				$branding['font_body']    = $custom_stack;
				$branding['font_heading'] = $custom_stack;
			}
			if ( in_array( $branding['custom_font_apply'], array( 'admin', 'both' ), true ) ) {
				$branding['font_admin'] = $custom_stack;
			}
		}

		/**
		 * Filter resolved branding values.
		 *
		 * @param array<string, mixed> $branding Branding.
		 */
		return apply_filters( 'webiro_core_branding', $branding );
	}

	/**
	 * Get one branding value.
	 *
	 * @param string|null $key Optional key.
	 * @return mixed
	 */
	public function get( $key = null ) {
		$branding = $this->get_all();

		if ( null === $key ) {
			return $branding;
		}

		return $branding[ $key ] ?? '';
	}

	/**
	 * Login logo URL with graceful fallback chain.
	 *
	 * @return string
	 */
	public function get_login_logo() {
		$branding = $this->get_all();

		if ( ! empty( $branding['login_logo'] ) ) {
			return $branding['login_logo'];
		}
		if ( ! empty( $branding['brand_logo'] ) ) {
			return $branding['brand_logo'];
		}

		return WEBIRO_CORE_URL . 'admin/assets/images/webiro-logo.svg';
	}

	/**
	 * Admin logo URL.
	 *
	 * @return string
	 */
	public function get_admin_logo() {
		$branding = $this->get_all();

		if ( ! empty( $branding['brand_logo'] ) ) {
			return $branding['brand_logo'];
		}

		return WEBIRO_CORE_URL . 'admin/assets/images/webiro-logo.svg';
	}

	/**
	 * Attribution HTML (safe for admin footer / login footer).
	 *
	 * @return string
	 */
	public function get_credit_html() {
		$branding = $this->get_all();

		if ( empty( $branding['show_credit'] ) ) {
			return '';
		}

		$text = trim( (string) $branding['credit_text'] );
		$url  = (string) $branding['credit_url'];

		if ( '' === $text && '' === $url ) {
			return '';
		}

		$html = esc_html( $text );

		if ( '' !== $url ) {
			$html .= ' — <a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( preg_replace( '#^https?://#', '', untrailingslashit( $url ) ) ) . '</a>';
		}

		return $html;
	}

	/**
	 * CSS stack leading with the uploaded custom font family.
	 *
	 * @param array<string, mixed> $branding Branding values.
	 * @return string Empty when no regularfont file is uploaded.
	 */
	private function get_custom_font_stack( $branding ) {
		if ( empty( $branding['custom_font_regular'] ) ) {
			return '';
		}
		$fallback = $branding['font_body'] ? $branding['font_body'] : self::FONT_STACKS['vazirmatn'];
		return '"Webiro Custom Font", ' . $fallback;
	}

	/**
	 * @font-face rules for uploaded custom font weights.
	 *
	 * @param array<string, mixed> $branding Branding values.
	 * @return string
	 */
	private function get_font_face_css( $branding ) {
		$weights = array(
			300 => $branding['custom_font_light'] ?? '',
			400 => $branding['custom_font_regular'] ?? '',
			700 => $branding['custom_font_bold'] ?? '',
		);
		$formats = array(
			'woff2' => 'woff2',
			'woff'  => 'woff',
			'ttf'   => 'truetype',
			'otf'   => 'opentype',
			'eot'   => 'embedded-opentype',
		);
		$css = '';
		foreach ( $weights as $weight => $url ) {
			if ( '' === (string) $url ) {
				continue;
			}
			$ext = strtolower( pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
			if ( ! isset( $formats[ $ext ] ) ) {
				continue;
			}
			$css .= '@font-face{font-family:"Webiro Custom Font";src:url("' . esc_url( $url ) . '") format("' . $formats[ $ext ] . '");font-weight:' . (int) $weight . ';font-style:normal;font-display:swap;}';
		}
		return $css;
	}

	/**
	 * Favicon URL (uploaded PNG/ICO or WordPress site icon).
	 *
	 * @return string
	 */
	public function get_favicon_url() {
		$branding = $this->get_all();
		if ( ! empty( $branding['favicon'] ) ) {
			return (string) $branding['favicon'];
		}
		return (string) get_site_icon_url();
	}

	/**
	 * Print the favicon link tags (frontend, admin, login).
	 *
	 * @return void
	 */
	public function print_favicon() {
		$url = $this->get_favicon_url();
		if ( '' === $url ) {
			return;
		}
		$ext  = strtolower( pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
		$type = 'ico' === $ext ? 'image/x-icon' : 'image/png';
		printf( '<link rel="icon" href="%s" type="%s" sizes="any">' . "\n", esc_url( $url ), esc_attr( $type ) );
	}

	/**
	 * Build the CSS custom-property block.
	 *
	 * @param bool $include_admin_rules Whether to include admin-scoped rules.
	 * @return string
	 */
	public function get_css_vars( $include_admin_rules = false ) {
		$b = $this->get_all();

		$css  = $this->get_font_face_css( $b );
		$css .= ':root{';
		$css .= '--wb-color-primary:' . $b['primary_color'] . ';';
		$css .= '--wb-color-secondary:' . $b['secondary_color'] . ';';
		$css .= '--wb-color-accent:' . $b['accent_color'] . ';';
		$css .= '--wb-color-login-bg:' . $b['login_background_color'] . ';';
		$css .= '--wb-font-body:' . $b['font_body'] . ';';
		$css .= '--wb-font-heading:' . $b['font_heading'] . ';';
		$css .= '--wb-font-admin:' . $b['font_admin'] . ';';
		$css .= '--wb-font-size-base:' . $b['font_size_base'] . ';';
		$css .= '--wb-brand-name:"' . esc_attr( $b['brand_name'] ) . '";';
		$css .= '}';

		if ( $include_admin_rules ) {
			$css .= 'body.wp-admin{font-family:var(--wb-font-admin);}';
		}

		/**
		 * Filter generated branding CSS.
		 *
		 * @param string               $css      CSS.
		 * @param array<string, mixed> $branding Branding values.
		 */
		return apply_filters( 'webiro_core_branding_css', $css, $b );
	}

	/**
	 * Print CSS variables in frontend/admin head.
	 *
	 * @return void
	 */
	public function print_css_vars() {
		$include_admin = is_admin() && apply_filters( 'webiro_core_apply_admin_typography', true );
		$css           = $this->get_css_vars( $include_admin );

		if ( '' === $css ) {
			return;
		}

		printf( '<style id="webiro-branding-vars">%s</style>' . "\n", $css ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitized values, CSS output.
	}

	/**
	 * Editor CSS variables.
	 *
	 * @return void
	 */
	public function print_editor_css_vars() {
		wp_register_style( 'webiro-core-editor-branding', false, array(), WEBIRO_CORE_VERSION );
		wp_enqueue_style( 'webiro-core-editor-branding' );
		wp_add_inline_style( 'webiro-core-editor-branding', $this->get_css_vars( false ) );
	}

	/**
	 * Expose read-only branding configuration to frontend JavaScript.
	 *
	 * @return void
	 */
	public function enqueue_js_config() {
		$b = $this->get_all();

		wp_register_script( 'webiro-core-branding', '', array(), WEBIRO_CORE_VERSION, true );
		wp_enqueue_script( 'webiro-core-branding' );

		$data = array(
			'brandName'    => $b['brand_name'],
			'colors'       => array(
				'primary'   => $b['primary_color'],
				'secondary' => $b['secondary_color'],
				'accent'    => $b['accent_color'],
			),
			'fonts'        => array(
				'body'    => $b['font_body'],
				'heading' => $b['font_heading'],
			),
			'fontSizeBase' => $b['font_size_base'],
		);

		wp_add_inline_script(
			'webiro-core-branding',
			'window.webiroBranding = ' . wp_json_encode( $data ) . ';',
			'after'
		);
	}
}
