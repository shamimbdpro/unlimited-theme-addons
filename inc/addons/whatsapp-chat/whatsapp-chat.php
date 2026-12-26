<?php
/**
 * Floating WhatsApp button.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_footer', 'uta_whatsapp_chat_button' );

/**
 * Print the button.
 *
 * @return void
 */
function uta_whatsapp_chat_button() {
	$settings = Uta_Modules::settings( 'whatsapp-chat' );
	$phone    = preg_replace( '/\D+/', '', $settings['phone'] );
	if ( '' === $phone ) {
		return;
	}

	$message = $settings['message'];
	if ( $settings['product'] && function_exists( 'is_product' ) && is_product() ) {
		$message = trim( $message . " " . wp_strip_all_tags( get_the_title( get_queried_object_id() ) ) . ' ' . get_permalink( get_queried_object_id() ) );
	}

	$url = 'https://wa.me/' . $phone;
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( html_entity_decode( $message, ENT_QUOTES, 'UTF-8' ) );
	}
	$side = 'left' === $settings['position'] ? 'left' : 'right';
	?>
	<style>
		.uta-whatsapp{position:fixed;bottom:24px;<?php echo esc_attr( $side ); ?>:24px;z-index:9990;display:flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:50%;background:#25d366;box-shadow:0 4px 14px rgba(0,0,0,.25);transition:transform .15s}
		.uta-whatsapp:hover,.uta-whatsapp:focus-visible{transform:scale(1.07)}
		.uta-whatsapp svg{width:30px;height:30px;fill:#fff}
	</style>
	<a class="uta-whatsapp" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Chat on WhatsApp', 'unlimited-theme-addons' ); ?>">
		<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 15L2 22l5.13-1.35A9.96 9.96 0 1 0 12.04 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.15l-.3-.18-3.04.8.81-2.97-.2-.3a8.25 8.25 0 1 1 6.93 3.8Zm4.52-6.17c-.25-.12-1.47-.72-1.7-.8-.22-.09-.39-.13-.55.12-.17.25-.64.8-.78.97-.14.16-.29.18-.54.06a6.75 6.75 0 0 1-3.35-2.93c-.25-.44.25-.4.72-1.35.08-.17.04-.31-.02-.43-.06-.13-.55-1.34-.76-1.83-.2-.48-.4-.42-.55-.42h-.47c-.16 0-.43.06-.66.31-.22.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74 1.57.68 2.19.74 2.97.62.48-.07 1.47-.6 1.68-1.18.2-.58.2-1.07.14-1.18-.06-.1-.22-.16-.47-.28Z"/></svg>
	</a>
	<?php
}
