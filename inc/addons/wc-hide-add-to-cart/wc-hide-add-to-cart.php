<?php
/**
 * Catalog mode: products can be seen but not bought.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'woocommerce_is_purchasable', '__return_false' );
add_filter( 'woocommerce_variation_is_purchasable', '__return_false' );
