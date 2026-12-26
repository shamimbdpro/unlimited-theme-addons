<?php
/**
 * Turn off comments everywhere except product reviews.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'comments_open', 'uta_disable_comments_open', 20, 2 );
add_filter( 'pings_open', 'uta_disable_comments_open', 20, 2 );
add_filter( 'comments_array', 'uta_disable_comments_list', 20, 2 );
add_action( 'admin_menu', 'uta_disable_comments_menu', 99 );
add_action( 'admin_bar_menu', 'uta_disable_comments_bar', 99 );
add_action( 'init', 'uta_disable_comments_support', 99 );

/**
 * Close comments and pings, but not product reviews.
 *
 * @param bool $open    Whether comments are open.
 * @param int  $post_id Post id.
 * @return bool
 */
function uta_disable_comments_open( $open, $post_id ) {
	return 'product' === get_post_type( $post_id ) ? $open : false;
}

/**
 * Hide existing comments. Nothing is deleted.
 *
 * @param array $comments Comments.
 * @param int   $post_id  Post id.
 * @return array
 */
function uta_disable_comments_list( $comments, $post_id ) {
	return 'product' === get_post_type( $post_id ) ? $comments : array();
}

/**
 * Remove comment boxes from the editors.
 *
 * @return void
 */
function uta_disable_comments_support() {
	foreach ( get_post_types() as $type ) {
		if ( 'product' !== $type ) {
			remove_post_type_support( $type, 'comments' );
			remove_post_type_support( $type, 'trackbacks' );
		}
	}
}

/**
 * Hide the Comments menu. Shops keep it, because reviews may need it.
 *
 * @return void
 */
function uta_disable_comments_menu() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		remove_menu_page( 'edit-comments.php' );
	}
}

/**
 * Hide the comments bubble in the admin bar.
 *
 * @param WP_Admin_Bar $bar Admin bar.
 * @return void
 */
function uta_disable_comments_bar( $bar ) {
	$bar->remove_node( 'comments' );
}
