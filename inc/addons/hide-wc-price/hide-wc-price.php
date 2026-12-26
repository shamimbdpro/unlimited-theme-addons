<?php
/**
 * Hide WooCommerce prices.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'woocommerce_get_price_html', 'uta_hide_wc_price' );

/**
 * Replace the price with the chosen text.
 *
 * @param string $price Price HTML.
 * @return string
 */
function uta_hide_wc_price( $price ) {
	$settings = Uta_Modules::settings( 'hide-wc-price' );

	// Shop staff still need prices on the admin product screens.
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $price;
	}
	if ( 'guests' === $settings['who'] && is_user_logged_in() ) {
		return $price;
	}
	return '' === $settings['text'] ? '' : '<span class="uta-price-text">' . esc_html( $settings['text'] ) . '</span>';
}
