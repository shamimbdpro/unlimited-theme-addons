<?php
/**
 * Settings screen.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Uta_Admin
 */
class Uta_Admin {

	const PAGE = 'unlimited-theme-addons';

	/**
	 * Instance.
	 *
	 * @var Uta_Admin|null
	 */
	private static $instance = null;

	/**
	 * Make instance of the admin class.
	 *
	 * @return Uta_Admin
	 */
	public static function get_instance() {
		if ( ! self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Hooks.
	 *
	 * @return void
	 */
	public function init() {
		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_filter( 'plugin_action_links_' . UTA_PLUGIN_BASENAME, array( $this, 'action_links' ) );
		add_action( 'load-toplevel_page_' . self::PAGE, array( $this, 'prepare_page' ) );
		add_action( 'wp_ajax_uta_toggle_modules', array( $this, 'ajax_toggle' ) );
		add_action( 'wp_ajax_uta_module_form', array( $this, 'ajax_form' ) );
		add_action( 'wp_ajax_uta_save_module', array( $this, 'ajax_save' ) );
	}

	/**
	 * Admin menu.
	 *
	 * @return void
	 */
	public function register_menu() {
		add_menu_page(
			esc_html__( 'Unlimited Theme Addons', 'unlimited-theme-addons' ),
			esc_html__( 'Theme Addons', 'unlimited-theme-addons' ),
			'manage_options',
			self::PAGE,
			array( $this, 'render' ),
			'dashicons-screenoptions',
			58
		);
	}

	/**
	 * Load assets on our screen only. Other plugins' notices are hidden here and nowhere else.
	 *
	 * @return void
	 */
	public function prepare_page() {
		add_action(
			'in_admin_header',
			function () {
				remove_all_actions( 'admin_notices' );
				remove_all_actions( 'all_admin_notices' );
				remove_all_actions( 'user_admin_notices' );
				do_action( 'uta_admin_notices_setup' );
			},
			1000
		);

		add_action(
			'admin_enqueue_scripts',
			function () {
				wp_enqueue_style( 'uta-admin', UTA_PLUGIN_URL . 'assets/admin/admin.css', array(), UTA_PLUGIN_VERSION );
				wp_enqueue_script( 'uta-admin', UTA_PLUGIN_URL . 'assets/admin/admin.js', array(), UTA_PLUGIN_VERSION, true );
				wp_localize_script(
					'uta-admin',
					'utaAdmin',
					array(
						'ajaxUrl' => admin_url( 'admin-ajax.php' ),
						'nonce'   => wp_create_nonce( 'uta-admin' ),
						'i18n'    => array(
							/* translators: %s: module name. */
							'on'     => __( '%s is on.', 'unlimited-theme-addons' ),
							/* translators: %s: module name. */
							'off'    => __( '%s is off.', 'unlimited-theme-addons' ),
							/* translators: %d: number of modules. */
							'bulk'   => __( '%d modules saved.', 'unlimited-theme-addons' ),
							'saved'  => __( 'Settings saved.', 'unlimited-theme-addons' ),
							'error'  => __( 'Not saved. Reload the page and try again.', 'unlimited-theme-addons' ),
							'saving' => __( 'Saving…', 'unlimited-theme-addons' ),
							'save'   => __( 'Save settings', 'unlimited-theme-addons' ),
						),
					)
				);
			}
		);
	}

	/**
	 * Print the page.
	 *
	 * @return void
	 */
	public function render() {
		include UTA_PLUGIN_PATH . 'admin/uta-admin-display.php';
	}

	/**
	 * Stop unless the request is from an administrator on our screen.
	 *
	 * @return void
	 */
	private function verify() {
		check_ajax_referer( 'uta-admin', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You are not allowed to change these settings.', 'unlimited-theme-addons' ) ), 403 );
		}
	}

	/**
	 * Switch one or more modules.
	 *
	 * @return void
	 */
	public function ajax_toggle() {
		$this->verify();
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- Checked in verify().
		$ids = isset( $_POST['modules'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['modules'] ) ) : array();
		$on  = ! empty( $_POST['on'] );
		// phpcs:enable

		$saved = Uta_Modules::set_states( array_fill_keys( $ids, $on ) );
		if ( ! $saved ) {
			wp_send_json_error( array( 'message' => __( 'This module is not available.', 'unlimited-theme-addons' ) ), 400 );
		}
		wp_send_json_success( array( 'saved' => $saved ) );
	}

	/**
	 * Send a module's settings form.
	 *
	 * @return void
	 */
	public function ajax_form() {
		$this->verify();
		$id     = isset( $_POST['module'] ) ? sanitize_key( wp_unslash( $_POST['module'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$module = Uta_Modules::get( $id );
		if ( ! $module || ! $module['available'] || ! $module['settings'] ) {
			wp_send_json_error( array( 'message' => __( 'This module has no settings.', 'unlimited-theme-addons' ) ), 400 );
		}

		ob_start();
		$values = Uta_Modules::settings( $id );
		foreach ( $module['settings'] as $key => $field ) {
			$this->render_field( $key, $field, $values[ $key ] );
		}
		wp_send_json_success(
			array(
				'title' => $module['title'],
				'html'  => ob_get_clean(),
			)
		);
	}

	/**
	 * Save a module's settings.
	 *
	 * @return void
	 */
	public function ajax_save() {
		$this->verify();
		// phpcs:disable WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce checked in verify(); each value is cleaned by its field type in Uta_Modules.
		$id     = isset( $_POST['module'] ) ? sanitize_key( wp_unslash( $_POST['module'] ) ) : '';
		$fields = isset( $_POST['fields'] ) ? (array) wp_unslash( $_POST['fields'] ) : array();
		// phpcs:enable
		if ( ! Uta_Modules::save_settings( $id, $fields ) ) {
			wp_send_json_error( array( 'message' => __( 'This module has no settings.', 'unlimited-theme-addons' ) ), 400 );
		}
		wp_send_json_success();
	}

	/**
	 * Print one settings field.
	 *
	 * @param string $key   Field key.
	 * @param array  $field Field definition.
	 * @param mixed  $value Current value.
	 * @return void
	 */
	private function render_field( $key, $field, $value ) {
		$id       = 'uta-field-' . $key;
		$name     = 'fields[' . $key . ']';
		$help     = isset( $field['help'] ) ? $field['help'] : '';
		$describe = $help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '';
		$locked   = 'code' === $field['type'] && ! current_user_can( 'unfiltered_html' );

		echo '<div class="uta-field uta-field--' . esc_attr( $field['type'] ) . '">';
		if ( 'checkbox' === $field['type'] ) {
			printf(
				'<label><input type="checkbox" id="%s" name="%s" value="1" %s%s> %s</label>',
				esc_attr( $id ),
				esc_attr( $name ),
				checked( ! empty( $value ), true, false ),
				$describe, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
				esc_html( $field['label'] )
			);
		} else {
			printf( '<label for="%s">%s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
			switch ( $field['type'] ) {
				case 'select':
					printf( '<select id="%s" name="%s"%s>', esc_attr( $id ), esc_attr( $name ), $describe ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					foreach ( Uta_Modules::choices( $field ) as $choice => $label ) {
						printf( '<option value="%s" %s>%s</option>', esc_attr( $choice ), selected( (string) $value, (string) $choice, false ), esc_html( $label ) );
					}
					echo '</select>';
					break;
				case 'textarea':
				case 'code':
					printf(
						'<textarea id="%s" name="%s" rows="5"%s%s>%s</textarea>',
						esc_attr( $id ),
						esc_attr( $name ),
						$describe, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						$locked ? ' readonly' : ( 'code' === $field['type'] ? ' spellcheck="false"' : '' ),
						esc_textarea( $value )
					);
					break;
				default:
					$types = array(
						'number' => 'number',
						'color'  => 'color',
						'url'    => 'url',
					);
					printf(
						'<input type="%s" id="%s" name="%s" value="%s" placeholder="%s"%s%s%s%s>',
						esc_attr( isset( $types[ $field['type'] ] ) ? $types[ $field['type'] ] : 'text' ),
						esc_attr( $id ),
						esc_attr( $name ),
						esc_attr( $value ),
						esc_attr( isset( $field['placeholder'] ) ? $field['placeholder'] : '' ),
						isset( $field['min'] ) ? ' min="' . esc_attr( $field['min'] ) . '"' : '',
						isset( $field['max'] ) ? ' max="' . esc_attr( $field['max'] ) . '"' : '',
						isset( $field['step'] ) ? ' step="' . esc_attr( $field['step'] ) . '"' : '',
						$describe // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					);
			}
		}
		if ( $locked ) {
			echo '<p class="uta-field__help">' . esc_html__( 'Your account is not allowed to edit raw code on this site.', 'unlimited-theme-addons' ) . '</p>';
		}
		if ( $help ) {
			printf( '<p class="uta-field__help" id="%s-help">%s</p>', esc_attr( $id ), esc_html( $help ) );
		}
		echo '</div>';
	}

	/**
	 * Links on the Plugins screen.
	 *
	 * @param string[] $links Links.
	 * @return string[]
	 */
	public function action_links( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=' . self::PAGE ) ) . '">' . esc_html__( 'Settings', 'unlimited-theme-addons' ) . '</a>' );
		if ( ! Uta_helpers::is_uta_pro_installed() ) {
			$links[] = '<a href="' . esc_url( Uta_helpers::get_pro_product_url( 'plugins_screen_upgrade' ) ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Upgrade to Pro', 'unlimited-theme-addons' ) . '</a>';
		}
		return $links;
	}
}

Uta_Admin::get_instance()->init();
