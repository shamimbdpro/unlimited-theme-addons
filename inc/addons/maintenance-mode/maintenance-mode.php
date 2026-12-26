<?php
/**
 * Maintenance page for visitors.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'template_redirect', 'uta_maintenance_page', 0 );
add_action( 'admin_bar_menu', 'uta_maintenance_bar', 1000 );

/**
 * Show the page to everyone who cannot edit. Login, admin, Ajax and cron are not affected.
 *
 * @return void
 */
function uta_maintenance_page() {
	if ( current_user_can( 'edit_posts' ) || is_robots() ) {
		return;
	}

	$settings = Uta_Modules::settings( 'maintenance-mode' );

	// 503 tells search engines this is temporary, so rankings are kept.
	status_header( 503 );
	header( 'Retry-After: 3600' );
	header( 'Content-Type: text/html; charset=' . get_bloginfo( 'charset' ) );
	nocache_headers();
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<meta name="robots" content="noindex">
	<title><?php echo esc_html( $settings['title'] . ' - ' . get_bloginfo( 'name' ) ); ?></title>
	<style>
		body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:<?php echo esc_attr( $settings['color'] ); ?>;color:#fff;font:18px/1.6 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;text-align:center}
		main{max-width:620px;padding:32px}
		h1{font-size:clamp(30px,6vw,48px);line-height:1.15;margin:0 0 16px}
		a{color:inherit}
	</style>
</head>
<body>
	<main>
		<h1><?php echo esc_html( $settings['title'] ); ?></h1>
		<?php echo wp_kses_post( wpautop( $settings['message'] ) ); ?>
	</main>
</body>
</html>
	<?php
	exit;
}

/**
 * Remind editors that visitors cannot see the site.
 *
 * @param WP_Admin_Bar $bar Admin bar.
 * @return void
 */
function uta_maintenance_bar( $bar ) {
	if ( current_user_can( 'manage_options' ) ) {
		$bar->add_node(
			array(
				'id'    => 'uta-maintenance',
				'title' => esc_html__( 'Maintenance mode is on', 'unlimited-theme-addons' ),
				'href'  => admin_url( 'admin.php?page=unlimited-theme-addons&module=maintenance-mode' ),
				'meta'  => array( 'class' => 'uta-maintenance-on' ),
			)
		);
	}
}
