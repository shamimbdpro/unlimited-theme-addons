<?php
/**
 * Duplicate posts, pages, products and Elementor designs.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'post_row_actions', 'uta_duplicate_post_link', 10, 2 );
add_filter( 'page_row_actions', 'uta_duplicate_post_link', 10, 2 );
add_action( 'admin_action_uta_duplicate_post', 'uta_duplicate_post_run' );
add_action( 'admin_notices', 'uta_duplicate_post_notice' );

/**
 * May the current user copy this post? They must be able to edit it and to create new ones.
 *
 * @param WP_Post $post Post.
 * @return bool
 */
function uta_duplicate_post_allowed( $post ) {
	$type = get_post_type_object( $post->post_type );

	// WooCommerce has its own Duplicate link, and orders must never be copied.
	if ( ! $type || ! $type->show_ui || in_array( $post->post_type, array( 'product', 'shop_order', 'shop_coupon', 'attachment' ), true ) ) {
		return false;
	}
	return current_user_can( 'edit_post', $post->ID ) && current_user_can( $type->cap->create_posts );
}

/**
 * Add the Duplicate link.
 *
 * @param string[] $actions Row actions.
 * @param WP_Post  $post    Post.
 * @return string[]
 */
function uta_duplicate_post_link( $actions, $post ) {
	if ( 'trash' !== $post->post_status && uta_duplicate_post_allowed( $post ) ) {
		$url = wp_nonce_url( admin_url( 'admin.php?action=uta_duplicate_post&post=' . $post->ID ), 'uta_duplicate_' . $post->ID );

		$actions['uta_duplicate'] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Duplicate', 'unlimited-theme-addons' ) . '</a>';
	}
	return $actions;
}

/**
 * Copy the post as a draft and go back to the list.
 *
 * @return void
 */
function uta_duplicate_post_run() {
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
	check_admin_referer( 'uta_duplicate_' . $post_id );

	$post = get_post( $post_id );
	if ( ! $post || ! uta_duplicate_post_allowed( $post ) ) {
		wp_die( esc_html__( 'You are not allowed to duplicate this item.', 'unlimited-theme-addons' ), 403 );
	}

	$new_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'      => $post->post_type,
				/* translators: %s: title of the original post. */
				'post_title'     => sprintf( __( '%s (copy)', 'unlimited-theme-addons' ), $post->post_title ),
				'post_content'   => $post->post_content,
				'post_excerpt'   => $post->post_excerpt,
				'post_parent'    => $post->post_parent,
				'post_password'  => $post->post_password,
				'menu_order'     => $post->menu_order,
				'comment_status' => $post->comment_status,
				'ping_status'    => $post->ping_status,
				'post_status'    => 'draft',
				'post_author'    => get_current_user_id(),
			)
		),
		true
	);
	if ( is_wp_error( $new_id ) ) {
		wp_die( esc_html( $new_id->get_error_message() ) );
	}

	foreach ( get_object_taxonomies( $post->post_type ) as $taxonomy ) {
		$terms = wp_get_object_terms( $post_id, $taxonomy, array( 'fields' => 'ids' ) );
		if ( ! is_wp_error( $terms ) ) {
			wp_set_object_terms( $new_id, $terms, $taxonomy );
		}
	}

	// Elementor's generated CSS belongs to the old post; it is built again for the copy.
	$skip = array( '_edit_lock', '_edit_last', '_wp_old_slug', '_wp_old_date', '_elementor_css', '_elementor_page_assets', '_elementor_element_cache' );
	foreach ( get_post_meta( $post_id ) as $key => $values ) {
		if ( in_array( $key, $skip, true ) ) {
			continue;
		}
		delete_post_meta( $new_id, $key );
		foreach ( $values as $value ) {
			add_post_meta( $new_id, $key, wp_slash( maybe_unserialize( $value ) ) );
		}
	}

	$list = 'post' === $post->post_type ? admin_url( 'edit.php' ) : admin_url( 'edit.php?post_type=' . $post->post_type );
	wp_safe_redirect( add_query_arg( 'uta_duplicated', $new_id, $list ) );
	exit;
}

/**
 * Say that the copy was made.
 *
 * @return void
 */
function uta_duplicate_post_notice() {
	$new_id = isset( $_GET['uta_duplicated'] ) ? absint( $_GET['uta_duplicated'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only prints a message.
	if ( ! $new_id || ! current_user_can( 'edit_post', $new_id ) ) {
		return;
	}
	printf(
		'<div class="notice notice-success is-dismissible"><p>%s <a href="%s">%s</a></p></div>',
		esc_html__( 'Copy saved as a draft.', 'unlimited-theme-addons' ),
		esc_url( get_edit_post_link( $new_id ) ),
		esc_html__( 'Edit the copy', 'unlimited-theme-addons' )
	);
}
