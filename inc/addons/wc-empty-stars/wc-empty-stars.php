<?php
/**
 * Show empty stars on products without reviews.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'woocommerce_product_get_rating_html', 'uta_empty_stars_markup', 10, 3 );

/**
 * Print the star row for a product that has no rating.
 *
 * @param string $html   Rating HTML.
 * @param float  $rating Average rating.
 * @param int    $count  Number of ratings.
 * @return string
 */
function uta_empty_stars_markup( $html, $rating, $count ) {
	if ( 0 == $rating ) { // phpcs:ignore Universal.Operators.StrictComparisons -- "0", 0 and 0.0 all occur.
		$html = '<div class="star-rating">' . wc_get_star_rating_html( $rating, $count ) . '</div>';
	}
	return $html;
}
