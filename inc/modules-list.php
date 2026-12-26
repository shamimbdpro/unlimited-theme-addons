<?php
/**
 * Every module of the plugin. Pro entries only describe what the Pro plugin adds.
 *
 * The ids of older modules are the keys already saved in people's databases: do not rename them.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$uta_w = UTA_PLUGIN_PATH . 'inc/elementor/widgets/';
$uta_a = UTA_PLUGIN_PATH . 'inc/addons/';
$uta_t = UTA_PLUGIN_PATH . 'inc/elementor/Trait/Uta_theme_helper.php';

return array(

	// Elementor widgets.
	'section-title'              => array(
		'type'     => 'widget',
		'title'    => __( 'Section Title', 'unlimited-theme-addons' ),
		'desc'     => __( 'Headings with a subtitle and separator styles.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-heading',
		'files'    => array( $uta_w . 'title/Uta_Title.php' ),
		'class'    => 'Uta_Title',
	),
	'button'                     => array(
		'type'     => 'widget',
		'title'    => __( 'Button', 'unlimited-theme-addons' ),
		'desc'     => __( 'Single or double buttons, with hover styles and video popup.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-button',
		'files'    => array( $uta_w . 'button/Uta_Button.php' ),
		'class'    => 'Uta_Button',
	),
	'infobox'                    => array(
		'type'     => 'widget',
		'title'    => __( 'Infobox', 'unlimited-theme-addons' ),
		'desc'     => __( 'Icon, title and text boxes for services and features.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-info-outline',
		'files'    => array( $uta_w . 'infobox/Uta_Infobox.php' ),
		'class'    => 'Uta_Infobox',
	),
	'pricing'                    => array(
		'type'     => 'widget',
		'title'    => __( 'Pricing Table', 'unlimited-theme-addons' ),
		'desc'     => __( 'Pricing plans with features and a call to action.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-money-alt',
		'files'    => array( $uta_w . 'pricing/Uta_Pricing.php' ),
		'class'    => 'Uta_Pricing',
	),
	'team'                       => array(
		'type'     => 'widget',
		'title'    => __( 'Team Member', 'unlimited-theme-addons' ),
		'desc'     => __( 'Team cards with photo, role and social links.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-groups',
		'files'    => array( $uta_w . 'team/Uta_Team.php' ),
		'class'    => 'Uta_Team',
	),
	'testimonial'                => array(
		'type'     => 'widget',
		'title'    => __( 'Testimonial Slider', 'unlimited-theme-addons' ),
		'desc'     => __( 'Customer reviews with ratings in a slider.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-format-quote',
		'files'    => array( $uta_w . 'testimonials/Uta_Testimonials.php' ),
		'class'    => 'Uta_Testimonials',
	),
	'blockquote'                 => array(
		'type'     => 'widget',
		'title'    => __( 'Blockquote', 'unlimited-theme-addons' ),
		'desc'     => __( 'Styled quotes with an author.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-editor-quote',
		'files'    => array( $uta_w . 'blockquote/Uta_Blockquote.php' ),
		'class'    => 'Uta_Blockquote',
	),
	'accordion'                  => array(
		'type'     => 'widget',
		'title'    => __( 'Accordion', 'unlimited-theme-addons' ),
		'desc'     => __( 'Collapsible content for FAQs and long pages.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-list-view',
		'files'    => array( $uta_w . 'accordion/Uta_Accordion.php' ),
		'class'    => 'Uta_Accordion',
	),
	'counter'                    => array(
		'type'     => 'widget',
		'title'    => __( 'Counter Up', 'unlimited-theme-addons' ),
		'desc'     => __( 'Numbers that count up as they scroll into view.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-chart-bar',
		'files'    => array( $uta_w . 'counterup/Uta_counterup.php' ),
		'class'    => 'Uta_CounterUP',
	),
	'company-logo'               => array(
		'type'     => 'widget',
		'title'    => __( 'Company Logos', 'unlimited-theme-addons' ),
		'desc'     => __( 'Client or partner logos in a slider.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-images-alt2',
		'files'    => array( $uta_w . 'client-logo/Uta_Client_Logo.php' ),
		'class'    => 'Uta_Company_Logo',
	),
	'image-comparison'           => array(
		'type'     => 'widget',
		'title'    => __( 'Image Comparison', 'unlimited-theme-addons' ),
		'desc'     => __( 'Before and after images with a drag handle.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-image-flip-horizontal',
		'files'    => array( $uta_w . 'twentytwenty/Uta_Twentytwenty.php' ),
		'class'    => 'Uta_Twentytwenty',
	),
	'video'                      => array(
		'type'     => 'widget',
		'title'    => __( 'Video Popup', 'unlimited-theme-addons' ),
		'desc'     => __( 'A play button that opens a video in a popup.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-video-alt3',
		'files'    => array( $uta_w . 'video/Uta_Video.php' ),
		'class'    => 'Uta_Video',
	),
	'blog'                       => array(
		'type'     => 'widget',
		'title'    => __( 'Blog Posts', 'unlimited-theme-addons' ),
		'desc'     => __( 'Your latest posts in a grid.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-admin-post',
		'files'    => array( $uta_w . 'blog/Uta_Blog.php' ),
		'class'    => 'Uta_Blog',
	),
	'woocommerce-product-grid'   => array(
		'type'     => 'widget',
		'title'    => __( 'Product Grid', 'unlimited-theme-addons' ),
		'desc'     => __( 'WooCommerce products in a grid, by category or tag.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-grid-view',
		'requires' => array( 'woocommerce' ),
		'files'    => array( $uta_t, $uta_w . 'product-grid/template/Product_Grid.php', $uta_w . 'product-grid/Uta_Product_Gird.php' ),
		'class'    => 'Uta_Product_Grid',
	),
	'woocommerce-product-list'   => array(
		'type'     => 'widget',
		'title'    => __( 'Product List', 'unlimited-theme-addons' ),
		'desc'     => __( 'WooCommerce products in a compact list.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-editor-ul',
		'requires' => array( 'woocommerce' ),
		'files'    => array( $uta_t, $uta_w . 'product-list/template/Uta_Product_List_Display.php', $uta_w . 'product-list/Uta_Product_List.php' ),
		'class'    => 'Uta_Product_List',
	),
	'woocommerce-product-search' => array(
		'type'     => 'widget',
		'title'    => __( 'Product Search', 'unlimited-theme-addons' ),
		'desc'     => __( 'A search box for WooCommerce products.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-search',
		'requires' => array( 'woocommerce' ),
		'files'    => array( $uta_w . 'search/UTA_Search.php' ),
		'class'    => 'Uta_Search',
	),
	'countdown'                  => array(
		'type'     => 'widget',
		'title'    => __( 'Countdown', 'unlimited-theme-addons' ),
		'desc'     => __( 'Countdown timers in five layouts for offers and launches.', 'unlimited-theme-addons' ),
		'category' => 'elementor',
		'icon'     => 'dashicons-clock',
		'plan'     => 'pro',
	),

	// WooCommerce.
	'hide-wc-price'              => array(
		'title'    => __( 'Hide Prices', 'unlimited-theme-addons' ),
		'desc'     => __( 'Hide product prices, for everyone or only for visitors who are not logged in.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-hidden',
		'requires' => array( 'woocommerce' ),
		'files'    => array( $uta_a . 'hide-wc-price/hide-wc-price.php' ),
		'settings' => array(
			'who'  => array(
				'type'    => 'select',
				'label'   => __( 'Hide prices for', 'unlimited-theme-addons' ),
				'default' => 'everyone',
				'choices' => array(
					'everyone' => __( 'Everyone', 'unlimited-theme-addons' ),
					'guests'   => __( 'Visitors who are not logged in', 'unlimited-theme-addons' ),
				),
			),
			'text' => array(
				'type'  => 'text',
				'label' => __( 'Text shown in place of the price', 'unlimited-theme-addons' ),
				'help'  => __( 'Leave empty to show nothing.', 'unlimited-theme-addons' ),
			),
		),
	),
	'wc-hide-add-to-cart'        => array(
		'title'    => __( 'Catalog Mode', 'unlimited-theme-addons' ),
		'desc'     => __( 'Show products without letting anyone buy them.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-store',
		'requires' => array( 'woocommerce' ),
		'files'    => array( $uta_a . 'wc-hide-add-to-cart/wc-hide-add-to-cart.php' ),
	),
	'wc-direct-checkout'         => array(
		'title'    => __( 'Direct Checkout', 'unlimited-theme-addons' ),
		'desc'     => __( 'Send customers to checkout as soon as they add a product.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-controls-forward',
		'requires' => array( 'woocommerce' ),
		'files'    => array( $uta_a . 'wc-direct-checkout/wc-direct-checkout.php' ),
	),
	'wc-hide-related-product'    => array(
		'title'    => __( 'Hide Related Products', 'unlimited-theme-addons' ),
		'desc'     => __( 'Remove the related products section from product pages.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-editor-unlink',
		'requires' => array( 'woocommerce' ),
		'files'    => array( $uta_a . 'wc-hide-related-product/wc-hide-related-product.php' ),
	),
	'wc-empty-stars'             => array(
		'title'    => __( 'Show Empty Star Ratings', 'unlimited-theme-addons' ),
		'desc'     => __( 'Show empty stars on products that have no reviews yet.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-star-empty',
		'requires' => array( 'woocommerce' ),
		'files'    => array( $uta_a . 'wc-empty-stars/wc-empty-stars.php' ),
	),
	'wc-free-shipping-bar'       => array(
		'title'    => __( 'Free Shipping Bar', 'unlimited-theme-addons' ),
		'desc'     => __( 'Tell customers how much more to spend for free shipping.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-car',
		'plan'     => 'pro',
		'requires' => array( 'woocommerce' ),
	),
	'wc-sticky-add-to-cart'      => array(
		'title'    => __( 'Sticky Add to Cart', 'unlimited-theme-addons' ),
		'desc'     => __( 'Keep the buy button in view while customers scroll a product page.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-cart',
		'plan'     => 'pro',
		'requires' => array( 'woocommerce' ),
	),
	'wc-quick-view'              => array(
		'title'    => __( 'Quick View', 'unlimited-theme-addons' ),
		'desc'     => __( 'Let customers see and buy a product without leaving the shop page.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-visibility',
		'plan'     => 'pro',
		'requires' => array( 'woocommerce' ),
	),
	'wc-order-bump'              => array(
		'title'    => __( 'Checkout Order Bump', 'unlimited-theme-addons' ),
		'desc'     => __( 'Offer one more product at checkout, with a discount, in a single tick.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-plus-alt',
		'plan'     => 'pro',
		'requires' => array( 'woocommerce' ),
	),
	'uta-order-country-map'      => array(
		'title'    => __( 'Order Country Map', 'unlimited-theme-addons' ),
		'desc'     => __( 'See on a world map where your orders come from.', 'unlimited-theme-addons' ),
		'category' => 'woocommerce',
		'icon'     => 'dashicons-admin-site-alt3',
		'plan'     => 'pro',
		'requires' => array( 'woocommerce' ),
	),

	// Marketing.
	'whatsapp-chat'              => array(
		'title'    => __( 'WhatsApp Chat Button', 'unlimited-theme-addons' ),
		'desc'     => __( 'A floating button that opens a WhatsApp chat with you.', 'unlimited-theme-addons' ),
		'category' => 'marketing',
		'icon'     => 'dashicons-whatsapp',
		'files'    => array( $uta_a . 'whatsapp-chat/whatsapp-chat.php' ),
		'settings' => array(
			'phone'    => array(
				'type'        => 'text',
				'label'       => __( 'WhatsApp number', 'unlimited-theme-addons' ),
				'help'        => __( 'With the country code. The button stays hidden until a number is set.', 'unlimited-theme-addons' ),
				'placeholder' => '+15551234567',
			),
			'message'  => array(
				'type'  => 'text',
				'label' => __( 'First message, already typed for the visitor', 'unlimited-theme-addons' ),
			),
			'product'  => array(
				'type'    => 'checkbox',
				'label'   => __( 'On product pages, add the product name and link to the message', 'unlimited-theme-addons' ),
				'default' => 1,
			),
			'position' => array(
				'type'    => 'select',
				'label'   => __( 'Position', 'unlimited-theme-addons' ),
				'default' => 'right',
				'choices' => array(
					'right' => __( 'Bottom right', 'unlimited-theme-addons' ),
					'left'  => __( 'Bottom left', 'unlimited-theme-addons' ),
				),
			),
		),
	),
	'sales-notification'         => array(
		'title'    => __( 'Recent Sales Popup', 'unlimited-theme-addons' ),
		'desc'     => __( 'Show real recent orders in a small popup, without customer names.', 'unlimited-theme-addons' ),
		'category' => 'marketing',
		'icon'     => 'dashicons-megaphone',
		'plan'     => 'pro',
		'requires' => array( 'woocommerce' ),
	),

	// Content and editor.
	'uta-template-shortcode'     => array(
		'title'    => __( 'Template Kit', 'unlimited-theme-addons' ),
		'desc'     => __( 'Build a template once and show it anywhere with a shortcode.', 'unlimited-theme-addons' ),
		'category' => 'content',
		'icon'     => 'dashicons-shortcode',
		'files'    => array( $uta_a . 'uta-template-shortcode/uta-template-shortcode.php' ),
	),
	'duplicate-post'             => array(
		'title'    => __( 'Duplicate Posts & Pages', 'unlimited-theme-addons' ),
		'desc'     => __( 'Copy a post, page or Elementor design as a draft in one click.', 'unlimited-theme-addons' ),
		'category' => 'content',
		'icon'     => 'dashicons-admin-page',
		'files'    => array( $uta_a . 'duplicate-post/duplicate-post.php' ),
	),
	'disable-gutenberg'          => array(
		'title'    => __( 'Classic Editor', 'unlimited-theme-addons' ),
		'desc'     => __( 'Edit posts, pages and products in the classic editor.', 'unlimited-theme-addons' ),
		'category' => 'content',
		'icon'     => 'dashicons-edit-large',
		'files'    => array( $uta_a . 'disable-gutenberg/disable-gutenberg.php' ),
		'settings' => array(
			'widgets' => array(
				'type'  => 'checkbox',
				'label' => __( 'Also use the classic widgets screen', 'unlimited-theme-addons' ),
			),
		),
	),
	'disable-comments'           => array(
		'title'    => __( 'Disable Comments', 'unlimited-theme-addons' ),
		'desc'     => __( 'Close comments and hide them everywhere. Product reviews keep working.', 'unlimited-theme-addons' ),
		'category' => 'content',
		'icon'     => 'dashicons-admin-comments',
		'files'    => array( $uta_a . 'disable-comments/disable-comments.php' ),
	),

	// Site and admin tools.
	'hide-admin-bar'             => array(
		'title'    => __( 'Hide Admin Bar', 'unlimited-theme-addons' ),
		'desc'     => __( 'Hide the WordPress bar on the front of the site.', 'unlimited-theme-addons' ),
		'category' => 'site',
		'icon'     => 'dashicons-arrow-up-alt',
		'files'    => array( $uta_a . 'hide-admin-bar/hide-admin-bar.php' ),
		'settings' => array(
			'keep_admins' => array(
				'type'  => 'checkbox',
				'label' => __( 'Keep the bar for administrators', 'unlimited-theme-addons' ),
			),
		),
	),
	'maintenance-mode'           => array(
		'title'    => __( 'Maintenance Mode', 'unlimited-theme-addons' ),
		'desc'     => __( 'Show visitors a "be right back" page while you work. Editors still see the site.', 'unlimited-theme-addons' ),
		'category' => 'site',
		'icon'     => 'dashicons-hammer',
		'files'    => array( $uta_a . 'maintenance-mode/maintenance-mode.php' ),
		'settings' => array(
			'title'   => array(
				'type'    => 'text',
				'label'   => __( 'Heading', 'unlimited-theme-addons' ),
				'default' => __( 'We will be right back', 'unlimited-theme-addons' ),
			),
			'message' => array(
				'type'    => 'textarea',
				'label'   => __( 'Message', 'unlimited-theme-addons' ),
				'default' => __( 'We are making some improvements. Please check back soon.', 'unlimited-theme-addons' ),
			),
			'color'   => array(
				'type'    => 'color',
				'label'   => __( 'Background colour', 'unlimited-theme-addons' ),
				'default' => '#1e1b4b',
			),
		),
	),
	'header-footer-code'         => array(
		'title'    => __( 'Header & Footer Code', 'unlimited-theme-addons' ),
		'desc'     => __( 'Add Analytics, pixels or CSS without editing the theme.', 'unlimited-theme-addons' ),
		'category' => 'site',
		'icon'     => 'dashicons-editor-code',
		'files'    => array( $uta_a . 'header-footer-code/header-footer-code.php' ),
		'settings' => array(
			'head'   => array(
				'type'  => 'code',
				'label' => __( 'Before </head>', 'unlimited-theme-addons' ),
			),
			'body'   => array(
				'type'  => 'code',
				'label' => __( 'After <body>', 'unlimited-theme-addons' ),
			),
			'footer' => array(
				'type'  => 'code',
				'label' => __( 'Before </body>', 'unlimited-theme-addons' ),
			),
		),
	),
	'scroll-to-top'              => array(
		'title'    => __( 'Scroll to Top', 'unlimited-theme-addons' ),
		'desc'     => __( 'A small button that takes visitors back to the top.', 'unlimited-theme-addons' ),
		'category' => 'site',
		'icon'     => 'dashicons-arrow-up-alt2',
		'files'    => array( $uta_a . 'scroll-to-top/scroll-to-top.php' ),
		'settings' => array(
			'color'    => array(
				'type'    => 'color',
				'label'   => __( 'Button colour', 'unlimited-theme-addons' ),
				'default' => '#4f46e5',
			),
			'position' => array(
				'type'    => 'select',
				'label'   => __( 'Position', 'unlimited-theme-addons' ),
				'default' => 'right',
				'choices' => array(
					'right' => __( 'Bottom right', 'unlimited-theme-addons' ),
					'left'  => __( 'Bottom left', 'unlimited-theme-addons' ),
				),
			),
		),
	),

	// Speed and security.
	'performance-tweaks'         => array(
		'title'    => __( 'Clean Up WordPress', 'unlimited-theme-addons' ),
		'desc'     => __( 'Remove emoji scripts, embeds and other extras most sites never use.', 'unlimited-theme-addons' ),
		'category' => 'performance',
		'icon'     => 'dashicons-performance',
		'files'    => array( $uta_a . 'performance-tweaks/performance-tweaks.php' ),
		'settings' => array(
			'emojis'  => array(
				'type'    => 'checkbox',
				'label'   => __( 'Remove emoji scripts', 'unlimited-theme-addons' ),
				'default' => 1,
			),
			'embeds'  => array(
				'type'    => 'checkbox',
				'label'   => __( 'Remove the script that lets other sites embed your posts', 'unlimited-theme-addons' ),
				'default' => 1,
			),
			'version' => array(
				'type'    => 'checkbox',
				'label'   => __( 'Hide the WordPress version', 'unlimited-theme-addons' ),
				'default' => 1,
			),
			'xmlrpc'  => array(
				'type'    => 'checkbox',
				'label'   => __( 'Turn off XML-RPC logins', 'unlimited-theme-addons' ),
				'help'    => __( 'Leave this off if you use the WordPress mobile app or Jetpack.', 'unlimited-theme-addons' ),
				'default' => 0,
			),
		),
	),
);
