<?php
/**
* Plugin Name: Unlimited Theme Addons
* Plugin URI: https://codepopular.com/unlimited-theme-addons
* Description: Elementor widgets, WooCommerce tools and site features in one plugin. Switch on only what you need; nothing else loads.
* Version: 1.3.0
* Author: codepopular
* Author URI: https://www.codepopular.com
* Text Domain: unlimited-theme-addons
* License: GPL-2.0-or-later
* Domain Path: /languages
* WP Requirement & Test
* Requires at least: 6.0
* Tested up to: 7.2
* Requires PHP: 7.4
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define('UTA_PLUGIN_FILE', __FILE__);
define('UTA_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('UTA_PLUGIN_PATH', trailingslashit(plugin_dir_path(__FILE__)));
define('UTA_PLUGIN_URL', trailingslashit(plugins_url('/', __FILE__)));
define('UTA_PLUGIN_VERSION', '1.3.0');

/**----------------------------------------------------------------*/
/* Include all file
/*-----------------------------------------------------------------*/

/**
 * Remember that this is a new install, so the upgrade step below is skipped.
 *
 * @return void
 */
function uta_plugin_activate() {
    if ( false === get_option( 'uta_version' ) && false === get_option( 'unlimited_theme_addons_active_widgets' ) && false === get_option( 'unlimited_theme_addons_active_addons' ) ) {
        update_option( 'uta_version', UTA_PLUGIN_VERSION );
    }
}
register_activation_hook( __FILE__, 'uta_plugin_activate' );

/**
 * Keep sites looking the same after an update.
 *
 * Before 1.3.0 empty stars were always shown on unrated products. That is a module now,
 * so it is switched on for sites that had it and stays off on new sites.
 *
 * @return void
 */
function uta_plugin_upgrade() {
    $version = get_option( 'uta_version' );
    if ( UTA_PLUGIN_VERSION === $version ) {
        return;
    }
    if ( false === $version ) {
        Uta_Modules::set_states( array( 'wc-empty-stars' => true ) );
    }
    update_option( 'uta_version', UTA_PLUGIN_VERSION );
}
add_action( 'after_setup_theme', 'uta_plugin_upgrade', 19 );

include_once(dirname( __FILE__ ). '/inc/Uta_Loader.php');

if ( function_exists( 'unlimited_theme_addons_run' ) ) {
    unlimited_theme_addons_run();
}

//Appsero Tracker
require __DIR__ . '/vendor/autoload.php';

/**
 * Initialize the plugin tracker
 *
 * @return void
 */
function appsero_init_tracker_unlimited_theme_addons() {

    if ( ! class_exists( 'Appsero\Client' ) ) {
        require_once __DIR__ . '/appsero/src/Client.php';
    }

    $client = new Appsero\Client( '24144baa-67c4-4dd9-9528-3ad0aa7f33f7', 'Unlimited Theme Addon For Elementor and WooCommerce', __FILE__ );

    // Active insights
    $client->insights()->init();

}

add_action('init', 'appsero_init_tracker_unlimited_theme_addons');
