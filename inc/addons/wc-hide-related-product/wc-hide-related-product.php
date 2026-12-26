<?php
/**
 * Remove related products.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// wp_loaded runs after both WooCommerce and the theme have added the section.
add_action( 'wp_loaded', 'uta_hide_related_products' );

/**
 * Remove the section.
 *
 * @return void
 */
function uta_hide_related_products() {
	remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
}
