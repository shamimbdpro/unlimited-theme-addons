<?php
/**
 * Hide the admin bar on the front of the site.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'show_admin_bar', 'uta_hide_admin_bar' );

/**
 * Hide the bar, unless administrators keep it.
 *
 * @param bool $show Whether to show the bar.
 * @return bool
 */
function uta_hide_admin_bar( $show ) {
	$settings = Uta_Modules::settings( 'hide-admin-bar' );
	return ! empty( $settings['keep_admins'] ) && current_user_can( 'manage_options' ) ? $show : false;
}
