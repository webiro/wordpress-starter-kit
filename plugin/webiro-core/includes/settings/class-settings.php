<?php
/**
 * Extensible settings registry built on the WordPress Settings API.
 *
 * Extension example (from a companion plugin):
 *
 *     add_action( 'webiro_core_register_settings', function ( $settings ) {
 *         $settings->register_tab( 'client', array( 'label' => 'Client' ) );
 *         $settings->register_section( 'client', 'main', array( 'title' => 'Contact' ) );
 *         $settings->register_field( 'client', 'main', 'client_phone', array(
 *             'label'   => 'Phone',
 *             'type'    => 'text',
 *             'default' => '',
 *         ) );
 *     } );
 *
 * @package Webiro_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings registry, sanitization and rendering.
 */
final class Webiro_Core_Settings {

	/**
	 * Singleton instance.
	 *
	 * @var Webiro_Core_Settings|null
	 */
	private static $instance = null;

	/**
	 * Registered tabs, keyed by tab id.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private $tabs = array();

	/**
	 * Registered sections, keyed by "tab:section".
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private $sections = array();

	/**
	 * Registered fields, keyed by field id.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private $fields = array();

	/**
	 * Whether default schema has been loaded.
	 *
	 * @var bool
	 */
	private $booted = false;

	/**
	 * Get the singleton.
	 *
	 * @return Webiro_Core_Settings
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Private constructor.
	 */
	private function __construct() {}

	/**
	 * Register WordPress hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'init', array( $this, 'boot' ), 5 );
		add_action( 'admin_init', array( $this, 'register_settings_api' ), 10 );
		add_filter( 'option_page_capability_' . WEBIRO_CORE_SETTINGS_GROUP, array( $this, 'option_page_capability' ) );
	}

	/**
	 * Settings pages use Webiro's capability, not manage_options.
	 *
	 * @return string
	 */
	public function option_page_capability() {
		return WEBIRO_CORE_CAPABILITY;
	}

	/**
	 * Load built-in schema and fire the extension hook exactly once.
	 *
	 * @return void
	 */
	public function boot() {
		if ( $this->booted ) {
			return;
		}
		$this->booted = true;

		$schema_files = array( 'general', 'branding', 'typography', 'customization' );

		foreach ( $schema_files as $schema_file ) {
			$schema = require WEBIRO_CORE_DIR . 'includes/settings/schema-' . $schema_file . '.php';
			if ( is_array( $schema ) ) {
				$this->register_schema( $schema );
			}
		}

		$this->register_tab(
			'system',
			array(
				'label'           => __( 'System', 'webiro-core' ),
				'description'     => __( 'Read-only diagnostics for support and hosting checks.', 'webiro-core' ),
				'order'           => 50,
				'render_callback' => array( 'Webiro_Core_System_Status', 'render' ),
			)
		);

		/**
		 * Register additional tabs, sections and fields.
		 *
		 * @param Webiro_Core_Settings $settings Registry instance.
		 */
		do_action( 'webiro_core_register_settings', $this );
	}

	/**
	 * Ensure schema is available outside admin (public API).
	 *
	 * @return void
	 */
	private function ensure_booted() {
		if ( ! $this->booted ) {
			$this->boot();
		}
	}

	/**
	 * Register a schema array in one call.
	 *
	 * @param array<string, mixed> $schema Tab/sections/fields definition.
	 * @return void
	 */
	public function register_schema( $schema ) {
		if ( empty( $schema['tab']['id'] ) ) {
			return;
		}

		$this->register_tab( $schema['tab']['id'], $schema['tab'] );

		if ( empty( $schema['sections'] ) || ! is_array( $schema['sections'] ) ) {
			return;
		}

		foreach ( $schema['sections'] as $section ) {
			if ( empty( $section['id'] ) ) {
				continue;
			}

			$this->register_section( $schema['tab']['id'], $section['id'], $section );

			foreach ( (array) ( $section['fields'] ?? array() ) as $field_id => $field ) {
				$this->register_field( $schema['tab']['id'], $section['id'], $field_id, $field );
			}
		}
	}

	/**
	 * Register a settings tab.
	 *
	 * @param string               $id   Sanitized tab id.
	 * @param array<string, mixed> $args Label, description, order, render_callback.
	 * @return void
	 */
	public function register_tab( $id, $args = array() ) {
		$id = sanitize_key( $id );
		if ( '' === $id ) {
			return;
		}

		$this->tabs[ $id ] = wp_parse_args(
			$args,
			array(
				'id'              => $id,
				'label'           => ucfirst( $id ),
				'description'     => '',
				'order'           => 20,
				'render_callback' => null,
			)
		);
	}

	/**
	 * Register a section inside a tab.
	 *
	 * @param string               $tab_id     Tab id.
	 * @param string               $section_id Section id.
	 * @param array<string, mixed> $args       Title/description.
	 * @return void
	 */
	public function register_section( $tab_id, $section_id, $args = array() ) {
		$tab_id     = sanitize_key( $tab_id );
		$section_id = sanitize_key( $section_id );

		if ( '' === $tab_id || '' === $section_id ) {
			return;
		}

		$this->sections[ $tab_id . ':' . $section_id ] = wp_parse_args(
			$args,
			array(
				'id'          => $section_id,
				'title'       => '',
				'description' => '',
			)
		);
	}

	/**
	 * Register a field inside a section.
	 *
	 * @param string               $tab_id     Tab id.
	 * @param string               $section_id Section id.
	 * @param string               $field_id   Field id / storage key.
	 * @param array<string, mixed> $args       Field definition.
	 * @return void
	 */
	public function register_field( $tab_id, $section_id, $field_id, $args = array() ) {
		$field_id = sanitize_key( $field_id );
		if ( '' === $field_id ) {
			return;
		}

		$args = wp_parse_args(
			$args,
			array(
				'id'                => $field_id,
				'key'               => $field_id,
				'label'             => $field_id,
				'description'       => '',
				'type'              => 'text',
				'default'           => '',
				'options'           => array(),
				'sanitize_callback' => null,
				'validate_callback' => null,
				'render_callback'   => null,
				'rows'              => 5,
				'min'               => null,
				'max'               => null,
				'placeholder'       => '',
			)
		);

		$args['tab']     = sanitize_key( $tab_id );
		$args['section'] = sanitize_key( $section_id );

		$this->fields[ $field_id ] = $args;
	}

	/**
	 * Registered tabs, sorted by order.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public function get_tabs() {
		$this->ensure_booted();

		$tabs = $this->tabs;
		uasort(
			$tabs,
			static function ( $a, $b ) {
				return ( (int) $a['order'] ) <=> ( (int) $b['order'] );
			}
		);

		return $tabs;
	}

	/**
	 * Sections registered for a tab.
	 *
	 * @param string $tab_id Tab id.
	 * @return array<string, array<string, mixed>>
	 */
	public function get_sections( $tab_id ) {
		$this->ensure_booted();

		$sections = array();
		foreach ( $this->sections as $key => $section ) {
			if ( 0 === strpos( $key, $tab_id . ':' ) ) {
				$sections[ $section['id'] ] = $section;
			}
		}

		return $sections;
	}

	/**
	 * Fields registered for a tab and section.
	 *
	 * @param string $tab_id     Tab id.
	 * @param string $section_id Section id.
	 * @return array<string, array<string, mixed>>
	 */
	public function get_fields( $tab_id, $section_id ) {
		$this->ensure_booted();

		$fields = array();
		foreach ( $this->fields as $field ) {
			if ( $tab_id === $field['tab'] && $section_id === $field['section'] ) {
				$fields[ $field['id'] ] = $field;
			}
		}

		return $fields;
	}

	/**
	 * Find a field definition by storage key.
	 *
	 * @param string $key Storage key.
	 * @return array<string, mixed>|null
	 */
	public function get_field_by_key( $key ) {
		$this->ensure_booted();

		foreach ( $this->fields as $field ) {
			if ( $key === $field['key'] ) {
				return $field;
			}
		}

		return null;
	}

	/**
	 * Default values from the registered schema.
	 *
	 * @return array<string, mixed>
	 */
	public function get_defaults() {
		$this->ensure_booted();

		$defaults = array();
		foreach ( $this->fields as $field ) {
			$defaults[ $field['key'] ] = $field['default'];
		}

		return $defaults;
	}

	/**
	 * All options: schema defaults merged with saved values.
	 *
	 * @return array<string, mixed>
	 */
	public function get_options() {
		$this->ensure_booted();

		$saved = get_option( WEBIRO_CORE_OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}

		$options = array_merge( $this->get_defaults(), $saved );

		/**
		 * Filter resolved Webiro options.
		 *
		 * @param array<string, mixed> $options Options.
		 */
		return apply_filters( 'webiro_core_options', $options );
	}

	/**
	 * Read one option.
	 *
	 * @param string $key     Key.
	 * @param mixed  $default Fallback.
	 * @return mixed
	 */
	public function get_option( $key, $default = null ) {
		$options = $this->get_options();

		if ( array_key_exists( $key, $options ) ) {
			return $options[ $key ];
		}

		return $default;
	}

	/**
	 * Programmatic single-value update using the field sanitizer.
	 *
	 * @param string $key   Key.
	 * @param mixed  $value Raw value.
	 * @return bool
	 */
	public function update_option( $key, $value ) {
		$this->ensure_booted();

		$field = $this->get_field_by_key( $key );
		if ( $field ) {
			$value = $this->sanitize_value( $value, $field );
			if ( is_wp_error( $value ) ) {
				return false;
			}
		}

		$saved = get_option( WEBIRO_CORE_OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		$saved[ $key ] = $value;

		return update_option( WEBIRO_CORE_OPTION, $saved );
	}

	/**
	 * Register the option and all fields with the Settings API.
	 *
	 * @return void
	 */
	public function register_settings_api() {
		$this->boot();

		register_setting(
			WEBIRO_CORE_SETTINGS_GROUP,
			WEBIRO_CORE_OPTION,
			array(
				'type'              => 'array',
				'description'       => __( 'Webiro Core settings', 'webiro-core' ),
				'sanitize_callback' => array( $this, 'sanitize' ),
				'default'           => array(),
				'show_in_rest'      => false,
			)
		);

		foreach ( $this->get_tabs() as $tab ) {
			if ( ! empty( $tab['render_callback'] ) ) {
				continue;
			}

			$page = 'webiro-settings-' . $tab['id'];

			foreach ( $this->get_sections( $tab['id'] ) as $section ) {
				$section_uid = $tab['id'] . '__' . $section['id'];

				add_settings_section(
					$section_uid,
					$section['title'],
					array( $this, 'render_section_description' ),
					$page,
					array( 'description' => $section['description'] )
				);

				foreach ( $this->get_fields( $tab['id'], $section['id'] ) as $field ) {
					add_settings_field(
						'webiro_field_' . $field['id'],
						$field['label'],
						array( $this, 'render_field' ),
						$page,
						$section_uid,
						$field
					);
				}
			}
		}
	}

	/**
	 * Render a section description.
	 *
	 * @param array<string, mixed> $args Section args.
	 * @return void
	 */
	public function render_section_description( $args ) {
		if ( ! empty( $args['description'] ) ) {
			echo '<p>' . esc_html( $args['description'] ) . '</p>';
		}
	}

	/**
	 * Render a field based on its type.
	 *
	 * @param array<string, mixed> $field Field definition.
	 * @return void
	 */
	public function render_field( $field ) {
		$key   = $field['key'];
		$value = $this->get_option( $key, $field['default'] );
		$name  = WEBIRO_CORE_OPTION . '[' . $key . ']';
		$id    = 'webiro-field-' . $field['id'];

		if ( ! empty( $field['render_callback'] ) && is_callable( $field['render_callback'] ) ) {
			call_user_func( $field['render_callback'], $value, $field );
			$this->render_description( $field );
			return;
		}

		echo '<div class="webiro-field webiro-field--' . esc_attr( $field['type'] ) . '">';

		switch ( $field['type'] ) {
			case 'checkbox':
				echo '<input type="hidden" name="' . esc_attr( $name ) . '" value="0">';
				printf(
					'<label class="webiro-checkbox"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> <span>%4$s</span></label>',
					esc_attr( $id ),
					esc_attr( $name ),
					checked( (bool) $value, true, false ),
					esc_html( $field['label'] )
				);
				break;

			case 'textarea':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="%3$d" class="large-text code" placeholder="%4$s">%5$s</textarea>',
					esc_attr( $id ),
					esc_attr( $name ),
					(int) $field['rows'],
					esc_attr( $field['placeholder'] ),
					esc_textarea( (string) $value )
				);
				break;

			case 'css':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="%3$d" class="large-text code webiro-code-field" data-webiro-code-editor="css" data-webiro-code-rows="%3$d" spellcheck="false" autocapitalize="off" autocomplete="off" placeholder="%4$s">%5$s</textarea>',
					esc_attr( $id ),
					esc_attr( $name ),
					(int) $field['rows'],
					esc_attr( $field['placeholder'] ),
					esc_textarea( (string) $value )
				);
				break;

			case 'select':
				printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
				foreach ( (array) $field['options'] as $option_value => $option_label ) {
					printf(
						'<option value="%1$s" %2$s>%3$s</option>',
						esc_attr( $option_value ),
						selected( (string) $value, (string) $option_value, false ),
						esc_html( $option_label )
					);
				}
				echo '</select>';
				break;

			case 'number':
				printf(
					'<input type="number" id="%1$s" name="%2$s" value="%3$s" class="small-text" %4$s %5$s>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					null !== $field['min'] ? 'min="' . esc_attr( (string) $field['min'] ) . '"' : '',
					null !== $field['max'] ? 'max="' . esc_attr( (string) $field['max'] ) . '"' : ''
				);
				break;

			case 'color':
				printf(
					'<span class="webiro-color-wrap"><input type="color" id="%1$s" name="%2$s" value="%3$s" class="webiro-color-input"> <code>%3$s</code></span>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value )
				);
				break;

			case 'font':
				printf(
					'<div class="webiro-image-field" data-webiro-font-field>%1$s<input type="url" id="%2$s" name="%3$s" value="%4$s" class="regular-text" placeholder="https://"> <button type="button" class="button" data-webiro-media-select>%5$s</button> <button type="button" class="button-link" data-webiro-media-clear>%6$s</button></div>',
					$value ? '<span class="webiro-font-field__name">' . esc_html( basename( (string) wp_parse_url( $value, PHP_URL_PATH ) ) ) . '</span>' : '',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_html__( 'Select font', 'webiro-core' ),
					esc_html__( 'Remove', 'webiro-core' )
				);
				break;

			case 'favicon':
			case 'image':
				$preview = $value ? '<img src="' . esc_url( $value ) . '" alt="" style="max-width:180px;height:auto;display:block;margin-bottom:8px">' : '';
				printf(
					'<div class="webiro-image-field" data-webiro-image-field>%1$s<input type="url" id="%2$s" name="%3$s" value="%4$s" class="regular-text" placeholder="https://"> <button type="button" class="button" data-webiro-media-select>%5$s</button> <button type="button" class="button-link" data-webiro-media-clear>%6$s</button></div>',
					$preview, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- URL escaped above.
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_html__( 'Select image', 'webiro-core' ),
					esc_html__( 'Remove', 'webiro-core' )
				);
				break;

			case 'datetime':
				$datetime_value = (string) $value;
				if ( '' !== $datetime_value && false !== strtotime( $datetime_value ) ) {
					$datetime_value = wp_date( 'Y-m-d\\TH:i', strtotime( $datetime_value ) );
				}
				printf(
					'<input type="datetime-local" id="%1$s" name="%2$s" value="%3$s" class="regular-text">',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $datetime_value )
				);
				break;

			case 'email':
				printf(
					'<input type="email" id="%1$s" name="%2$s" value="%3$s" class="regular-text" placeholder="%4$s">',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_attr( $field['placeholder'] )
				);
				break;

			case 'readonly':
				printf( '<code id="%1$s">%2$s</code>', esc_attr( $id ), esc_html( (string) $value ) );
				break;

			default:
				printf(
					'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="regular-text" placeholder="%4$s">',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( (string) $value ),
					esc_attr( $field['placeholder'] )
				);
				break;
		}

		$this->render_description( $field );
		echo '</div>';
	}

	/**
	 * Render field description.
	 *
	 * @param array<string, mixed> $field Field definition.
	 * @return void
	 */
	private function render_description( $field ) {
		if ( empty( $field['description'] ) ) {
			return;
		}

		echo '<p class="description">' . wp_kses_post( $field['description'] ) . '</p>';
	}

	/**
	 * Sanitize the whole option array on save.
	 *
	 * Missing keys are preserved (other tabs are not part of the submitted form).
	 *
	 * @param mixed $input Raw input.
	 * @return array<string, mixed>
	 */
	public function sanitize( $input ) {
		$this->ensure_booted();

		$saved = get_option( WEBIRO_CORE_OPTION, array() );
		if ( ! is_array( $saved ) ) {
			$saved = array();
		}
		if ( ! is_array( $input ) ) {
			return $saved;
		}

		foreach ( $this->fields as $field ) {
			$key = $field['key'];
			if ( ! array_key_exists( $key, $input ) ) {
				continue;
			}

			$value = $this->sanitize_value( $input[ $key ], $field );

			if ( is_wp_error( $value ) ) {
				add_settings_error(
					WEBIRO_CORE_OPTION,
					'webiro_field_' . $field['id'],
					$value->get_error_message(),
					'error'
				);
				continue;
			}

			if ( ! empty( $field['validate_callback'] ) && is_callable( $field['validate_callback'] ) ) {
				$validated = call_user_func( $field['validate_callback'], $value, $field );
				if ( is_wp_error( $validated ) ) {
					add_settings_error(
						WEBIRO_CORE_OPTION,
						'webiro_field_' . $field['id'],
						$validated->get_error_message(),
						'error'
					);
					continue;
				}
				$value = $validated;
			}

			$saved[ $key ] = $value;
		}

		/**
		 * Fires after Webiro settings are sanitized and before they are saved.
		 *
		 * @param array<string, mixed> $saved Sanitized values.
		 * @param array<string, mixed> $input Raw input.
		 */
		do_action( 'webiro_core_settings_saved', $saved, $input );

		return $saved;
	}

	/**
	 * Sanitize one value according to its field type.
	 *
	 * @param mixed                $value Raw value.
	 * @param array<string, mixed> $field Field definition.
	 * @return mixed|WP_Error
	 */
	private function sanitize_value( $value, $field ) {
		if ( ! empty( $field['sanitize_callback'] ) && is_callable( $field['sanitize_callback'] ) ) {
			return call_user_func( $field['sanitize_callback'], $value, $field );
		}

		switch ( $field['type'] ) {
			case 'checkbox':
				return (bool) $value;

			case 'number':
				$number = is_numeric( $value ) ? (float) $value : (float) $field['default'];
				if ( null !== $field['min'] ) {
					$number = max( (float) $field['min'], $number );
				}
				if ( null !== $field['max'] ) {
					$number = min( (float) $field['max'], $number );
				}
				return (int) $number;

			case 'color':
				$color = sanitize_hex_color( (string) $value );
				if ( ! $color ) {
					/* translators: %s: field label. */
					return new WP_Error( 'invalid_color', sprintf( __( '%s must be a valid hex color.', 'webiro-core' ), $field['label'] ) );
				}
				return $color;

			case 'font':
				$url = esc_url_raw( trim( (string) $value ) );
				if ( '' !== trim( (string) $value ) ) {
					$ext = strtolower( pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
					if ( '' === $url || ! in_array( $ext, array( 'woff2', 'woff', 'ttf', 'otf', 'eot' ), true ) ) {
						/* translators: %s: field label. */
						return new WP_Error( 'invalid_font', sprintf( __( '%s must be a font file (woff2, woff, ttf or otf).', 'webiro-core' ), $field['label'] ) );
					}
				}
				return $url;

			case 'favicon':
				$url = esc_url_raw( trim( (string) $value ) );
				if ( '' !== trim( (string) $value ) ) {
					$ext = strtolower( pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
					if ( '' === $url || ! in_array( $ext, array( 'png', 'ico' ), true ) ) {
						/* translators: %s: field label. */
						return new WP_Error( 'invalid_favicon', sprintf( __( '%s must be a PNG or ICO image.', 'webiro-core' ), $field['label'] ) );
					}
				}
				return $url;

			case 'image':
			case 'url':
				$url = esc_url_raw( trim( (string) $value ) );
				if ( '' !== trim( (string) $value ) && '' === $url ) {
					/* translators: %s: field label. */
					return new WP_Error( 'invalid_url', sprintf( __( '%s must be a valid URL.', 'webiro-core' ), $field['label'] ) );
				}
				return $url;

			case 'email':
				$email = sanitize_email( (string) $value );
				if ( '' !== trim( (string) $value ) && ! is_email( $email ) ) {
					/* translators: %s: field label. */
					return new WP_Error( 'invalid_email', sprintf( __( '%s must be a valid email address.', 'webiro-core' ), $field['label'] ) );
				}
				return $email;

			case 'select':
				$options = (array) $field['options'];
				return array_key_exists( (string) $value, $options ) ? (string) $value : (string) $field['default'];

			case 'textarea':
				return sanitize_textarea_field( (string) $value );

			case 'css':
				// Trusted administrators only; strip tags to prevent breaking out of <style>.
				return wp_strip_all_tags( (string) $value );

			case 'datetime':
				$datetime_value = trim( (string) $value );
				if ( '' === $datetime_value ) {
					return '';
				}
				$timestamp = strtotime( $datetime_value );
				if ( false === $timestamp ) {
					/* translators: %s: field label. */
					return new WP_Error( 'invalid_datetime', sprintf( __( '%s must be a valid date and time.', 'webiro-core' ), $field['label'] ) );
				}
				return wp_date( 'Y-m-d H:i:s', $timestamp );

			case 'font_stack':
				$stack = preg_replace( '/[^A-Za-z0-9\s,\-_\."\']/', '', (string) $value );
				return trim( $stack );

			case 'login_slug':
				$slug = sanitize_title( (string) $value );
				$reserved = array( 'wp-admin', 'wp-login', 'wp-content', 'wp-includes', 'admin', 'login', 'feed', 'xmlrpc', 'wp-json' );
				if ( '' === $slug || in_array( $slug, $reserved, true ) ) {
					return new WP_Error(
						'invalid_login_slug',
						__( 'Choose a login slug that is not empty and not a reserved WordPress path (for example: wb-admin).', 'webiro-core' )
					);
				}
				return $slug;

			case 'text':
			default:
				return sanitize_text_field( (string) $value );
		}
	}
}
