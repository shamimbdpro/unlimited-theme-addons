<?php
/**
 * Use the classic editor.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'use_block_editor_for_post', '__return_false', 10 );

$uta_classic_settings = Uta_Modules::settings( 'disable-gutenberg' );
if ( ! empty( $uta_classic_settings['widgets'] ) ) {
	add_filter( 'use_widgets_block_editor', '__return_false' );
}
