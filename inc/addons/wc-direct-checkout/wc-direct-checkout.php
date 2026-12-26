<?php
/**
 * Send customers to checkout after they add a product.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'woocommerce_add_to_cart_redirect', 'uta_direct_checkout_redirect' );

/**
 * Checkout address as the add to cart redirect.
 *
 * @return string
 */
function uta_direct_checkout_redirect() {
	return wc_get_checkout_url();
}

// Shop page buttons add by Ajax, which ignores the redirect above, so make them normal links.
add_filter( 'woocommerce_product_supports', 'uta_direct_checkout_no_ajax', 10, 2 );

/**
 * Turn off Ajax add to cart.
 *
 * @param bool   $supports Whether the product supports the feature.
 * @param string $feature  Feature name.
 * @return bool
 */
function uta_direct_checkout_no_ajax( $supports, $feature ) {
	return 'ajax_add_to_cart' === $feature ? false : $supports;
}
