<?php
/**
 * Module registry: the single list of every widget and addon.
 *
 * Everything the settings screen shows, and everything that is loaded, comes from here.
 * Other plugins (such as the Pro plugin) add or replace modules with the `uta_modules` filter.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Uta_Modules
 */
class Uta_Modules {

	const WIDGETS_OPTION  = 'unlimited_theme_addons_active_widgets';
	const ADDONS_OPTION   = 'unlimited_theme_addons_active_addons';
	const SETTINGS_OPTION = 'uta_module_settings';

	/**
	 * Cached list of modules.
	 *
	 * @var array|null
	 */
	private static $modules = null;

	/**
	 * Hook the loader. `after_setup_theme` is the first moment translations may load, comes
	 * after every plugin and theme could add modules, and is still before Elementor starts.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'after_setup_theme', array( __CLASS__, 'load_active_addons' ), 20 );
	}

	/**
	 * Module categories, in display order.
	 *
	 * @return array<string,string>
	 */
	public static function categories() {
		return array(
			'elementor'   => __( 'Elementor widgets', 'unlimited-theme-addons' ),
			'woocommerce' => __( 'WooCommerce', 'unlimited-theme-addons' ),
			'marketing'   => __( 'Marketing', 'unlimited-theme-addons' ),
			'content'     => __( 'Content & editor', 'unlimited-theme-addons' ),
			'site'        => __( 'Site & admin tools', 'unlimited-theme-addons' ),
			'performance' => __( 'Speed & security', 'unlimited-theme-addons' ),
		);
	}

	/**
	 * All modules, keyed by id.
	 *
	 * @return array<string,array>
	 */
	public static function all() {
		if ( null !== self::$modules ) {
			return self::$modules;
		}

		$modules = apply_filters( 'uta_modules', require UTA_PLUGIN_PATH . 'inc/modules-list.php' );
		$ready   = array();

		foreach ( (array) $modules as $id => $module ) {
			$module = wp_parse_args(
				$module,
				array(
					'type'     => 'addon', // addon | widget.
					'title'    => $id,
					'desc'     => '',
					'category' => 'site',
					'icon'     => 'dashicons-admin-plugins',
					'plan'     => 'free',  // free | pro.
					'requires' => array(), // woocommerce, elementor.
					'files'    => array(), // Absolute paths, loaded in order when the module is on.
					'class'    => '',      // Widgets only: the class to register with Elementor.
					'settings' => array(),
				)
			);

			if ( 'widget' === $module['type'] && ! in_array( 'elementor', $module['requires'], true ) ) {
				$module['requires'][] = 'elementor';
			}

			// A Pro module without files is only described here; the code ships with the Pro plugin.
			$module['available'] = ! empty( $module['files'] );
			$module['id']        = $id;
			$ready[ $id ]        = $module;
		}

		// Before this point other plugins may still add modules, so an earlier list must not be kept.
		if ( did_action( 'after_setup_theme' ) ) {
			self::$modules = $ready;
		}

		return $ready;
	}

	/**
	 * One module.
	 *
	 * @param string $id Module id.
	 * @return array|null
	 */
	public static function get( $id ) {
		$modules = self::all();
		return isset( $modules[ $id ] ) ? $modules[ $id ] : null;
	}

	/**
	 * Saved on/off list for a module type.
	 *
	 * @param string $type widget | addon.
	 * @return array<string,string>
	 */
	private static function states( $type ) {
		$states = get_option( 'widget' === $type ? self::WIDGETS_OPTION : self::ADDONS_OPTION, array() );
		return is_array( $states ) ? $states : array();
	}

	/**
	 * Is the switch on? Widgets are on until switched off, addons are off until switched on.
	 *
	 * @param string $id Module id.
	 * @return bool
	 */
	public static function is_enabled( $id ) {
		$module = self::get( $id );
		if ( ! $module ) {
			return false;
		}
		$states = self::states( $module['type'] );
		if ( empty( $states[ $id ] ) ) {
			return 'widget' === $module['type'];
		}
		return 'off' !== $states[ $id ];
	}

	/**
	 * Is the module switched on, present, and are the plugins it needs active?
	 *
	 * @param string $id Module id.
	 * @return bool
	 */
	public static function is_active( $id ) {
		$module = self::get( $id );
		return $module && $module['available'] && self::is_enabled( $id ) && ! self::missing_requirements( $module );
	}

	/**
	 * Names of the plugins a module needs that are not active.
	 *
	 * @param array $module Module.
	 * @return string[]
	 */
	public static function missing_requirements( $module ) {
		$missing = array();
		if ( in_array( 'woocommerce', $module['requires'], true ) && ! class_exists( 'WooCommerce' ) ) {
			$missing[] = 'WooCommerce';
		}
		if ( in_array( 'elementor', $module['requires'], true ) && ! defined( 'ELEMENTOR_VERSION' ) ) {
			$missing[] = 'Elementor';
		}
		return $missing;
	}

	/**
	 * Switch modules on or off. Unknown ids and modules that are not installed are skipped.
	 *
	 * @param array<string,bool> $changes Module id => on.
	 * @return string[] Ids that were saved.
	 */
	public static function set_states( $changes ) {
		$lists = array(
			'widget' => self::states( 'widget' ),
			'addon'  => self::states( 'addon' ),
		);
		$saved = array();

		foreach ( $changes as $id => $on ) {
			$module = self::get( $id );
			if ( ! $module || ! $module['available'] ) {
				continue;
			}
			$lists[ $module['type'] ][ $id ] = $on ? 'on' : 'off';
			$saved[]                         = $id;
		}

		if ( $saved ) {
			update_option( self::WIDGETS_OPTION, $lists['widget'] );
			update_option( self::ADDONS_OPTION, $lists['addon'] );
			do_action( 'uta_modules_changed', $saved );
		}

		return $saved;
	}

	/**
	 * Load the files of every active addon.
	 *
	 * @return void
	 */
	public static function load_active_addons() {
		foreach ( self::all() as $id => $module ) {
			if ( 'addon' === $module['type'] && self::is_active( $id ) ) {
				foreach ( $module['files'] as $file ) {
					if ( is_readable( $file ) ) {
						include_once $file;
					}
				}
			}
		}
	}

	/**
	 * A module's settings, with defaults filled in.
	 *
	 * @param string $id Module id.
	 * @return array<string,mixed>
	 */
	public static function settings( $id ) {
		$module = self::get( $id );
		if ( ! $module ) {
			return array();
		}
		$all   = get_option( self::SETTINGS_OPTION, array() );
		$saved = is_array( $all ) && isset( $all[ $id ] ) && is_array( $all[ $id ] ) ? $all[ $id ] : array();
		$out   = array();
		foreach ( $module['settings'] as $key => $field ) {
			$out[ $key ] = array_key_exists( $key, $saved ) ? $saved[ $key ] : ( isset( $field['default'] ) ? $field['default'] : '' );
		}
		return $out;
	}

	/**
	 * Clean and save a module's settings.
	 *
	 * @param string $id    Module id.
	 * @param array  $input Raw values, already unslashed.
	 * @return bool False when the module has no settings.
	 */
	public static function save_settings( $id, $input ) {
		$module = self::get( $id );
		if ( ! $module || ! $module['available'] || ! $module['settings'] ) {
			return false;
		}

		$current = self::settings( $id );
		$clean   = array();
		foreach ( $module['settings'] as $key => $field ) {
			// Raw code may only be changed by people WordPress trusts with unfiltered HTML.
			if ( 'code' === $field['type'] && ! current_user_can( 'unfiltered_html' ) ) {
				$clean[ $key ] = $current[ $key ];
				continue;
			}
			$clean[ $key ] = self::sanitize_field( $field, isset( $input[ $key ] ) ? $input[ $key ] : null );
		}

		$all = get_option( self::SETTINGS_OPTION, array() );
		if ( ! is_array( $all ) ) {
			$all = array();
		}
		$all[ $id ] = $clean;
		update_option( self::SETTINGS_OPTION, $all );
		do_action( 'uta_module_settings_saved', $id, $clean );

		return true;
	}

	/**
	 * Clean one value by its field type.
	 *
	 * @param array $field Field definition.
	 * @param mixed $value Raw value.
	 * @return mixed
	 */
	private static function sanitize_field( $field, $value ) {
		$default = isset( $field['default'] ) ? $field['default'] : '';
		if ( 'checkbox' === $field['type'] ) {
			return empty( $value ) ? 0 : 1;
		}
		if ( ! is_scalar( $value ) ) {
			return $default;
		}
		$value = (string) $value;

		switch ( $field['type'] ) {
			case 'number':
				if ( ! is_numeric( $value ) ) {
					return $default;
				}
				$number = $value + 0;
				if ( isset( $field['min'] ) ) {
					$number = max( $field['min'], $number );
				}
				if ( isset( $field['max'] ) ) {
					$number = min( $field['max'], $number );
				}
				return $number;
			case 'color':
				$color = sanitize_hex_color( $value );
				return $color ? $color : $default;
			case 'select':
				return array_key_exists( $value, self::choices( $field ) ) ? $value : $default;
			case 'url':
				return esc_url_raw( $value );
			case 'slug':
				return sanitize_title( $value );
			case 'textarea':
				return wp_kses_post( $value );
			case 'code':
				return $value;
			default:
				return sanitize_text_field( $value );
		}
	}

	/**
	 * Choices of a select field; a callable is resolved only when it is needed.
	 *
	 * @param array $field Field definition.
	 * @return array<string,string>
	 */
	public static function choices( $field ) {
		$choices = isset( $field['choices'] ) ? $field['choices'] : array();
		return is_callable( $choices ) ? (array) call_user_func( $choices ) : (array) $choices;
	}
}

Uta_Modules::init();
