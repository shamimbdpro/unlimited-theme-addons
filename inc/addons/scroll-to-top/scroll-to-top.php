<?php
/**
 * Scroll to top button.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_footer', 'uta_scroll_to_top' );

/**
 * Print the button.
 *
 * @return void
 */
function uta_scroll_to_top() {
	$settings = Uta_Modules::settings( 'scroll-to-top' );
	$side     = 'left' === $settings['position'] ? 'left' : 'right';

	// Sit above the WhatsApp button when both use the same corner.
	$bottom = 24;
	if ( Uta_Modules::is_active( 'whatsapp-chat' ) ) {
		$chat = Uta_Modules::settings( 'whatsapp-chat' );
		if ( '' !== $chat['phone'] && $chat['position'] === $side ) {
			$bottom = 92;
		}
	}
	?>
	<style>
		.uta-to-top{position:fixed;bottom:<?php echo (int) $bottom; ?>px;<?php echo esc_attr( $side ); ?>:30px;z-index:9989;width:44px;height:44px;padding:0;border:0;border-radius:50%;background:<?php echo esc_attr( $settings['color'] ); ?>;color:#fff;cursor:pointer;opacity:0;visibility:hidden;transition:opacity .2s,visibility .2s}
		.uta-to-top.is-visible{opacity:1;visibility:visible}
		.uta-to-top svg{display:block;width:20px;height:20px;margin:auto;fill:none;stroke:currentColor;stroke-width:2.5}
	</style>
	<button type="button" class="uta-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'unlimited-theme-addons' ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 15l7-7 7 7"/></svg></button>
	<script>
	(function(){
		var b=document.querySelector('.uta-to-top');
		function t(){b.classList.toggle('is-visible',window.scrollY>400);}
		window.addEventListener('scroll',t,{passive:true});t();
		b.addEventListener('click',function(){
			var calm=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			window.scrollTo({top:0,behavior:calm?'auto':'smooth'});
		});
	})();
	</script>
	<?php
}
