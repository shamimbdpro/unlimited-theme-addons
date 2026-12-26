<?php
/**
 * Print the code from the settings in the header, body and footer.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_head', 'uta_header_code', 99 );
add_action( 'wp_body_open', 'uta_body_code', 1 );
add_action( 'wp_footer', 'uta_footer_code', 99 );

/**
 * Print one block. Only users with the unfiltered_html capability can save this code.
 *
 * @param string $where head | body | footer.
 * @return void
 */
function uta_print_site_code( $where ) {
	$settings = Uta_Modules::settings( 'header-footer-code' );
	if ( '' !== trim( $settings[ $where ] ) ) {
		echo "\n" . $settings[ $where ] . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Raw code is the purpose.
	}
}

/** Header code. */
function uta_header_code() {
	uta_print_site_code( 'head' );
}

/** Body code. */
function uta_body_code() {
	uta_print_site_code( 'body' );
}

/** Footer code. */
function uta_footer_code() {
	uta_print_site_code( 'footer' );
}
