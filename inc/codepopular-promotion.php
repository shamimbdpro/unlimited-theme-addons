<?php

if ( ! function_exists( 'codepopular_render_dashboard_feed_posts' ) ) {
	/**
	 * Blog post list for dashboard widget.
	 *
	 * @param array<int, array<string, string>> $posts_data Posts from promotion JSON.
	 * @param string                            $utm_source UTM source.
	 */
	function codepopular_render_dashboard_feed_posts( $posts_data, $utm_source ) {
		if ( empty( $posts_data ) || ! is_array( $posts_data ) ) {
			return;
		}

		$items = array();
		foreach ( $posts_data as $post ) {
			if ( ! empty( $post['title'] ) && ! empty( $post['link'] ) ) {
				$items[] = $post;
			}
		}
		if ( empty( $items ) ) {
			return;
		}

		$total = count( $items );
		echo '<div class="codepopular-feed-list" style="margin:0;padding:0;">';
		foreach ( $items as $index => $post ) {
			$is_last  = ( $index === $total - 1 );
			$date_raw = isset( $post['date'] ) ? $post['date'] : '';
			$date     = $date_raw ? gmdate( 'M j, Y', strtotime( $date_raw ) ) : '';
			$excerpt  = isset( $post['excerpt'] ) ? $post['excerpt'] : '';
			$link     = add_query_arg( 'utm_source', $utm_source, $post['link'] );
			$border   = $is_last ? 'none' : '1px solid rgba(0,0,0,0.06)';
			$padding  = $is_last ? '0' : '0 0 12px';
			$margin   = $is_last ? '0' : '0 0 12px';
			?>
			<article class="codepopular-feed-item" style="margin:<?php echo esc_attr( $margin ); ?>;padding:<?php echo esc_attr( $padding ); ?>;border-bottom:<?php echo esc_attr( $border ); ?>;">
				<h4 style="margin:0 0 4px;font-size:13px;line-height:1.4;font-weight:600;">
					<a href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener noreferrer" style="text-decoration:none;color:#2271b1;box-shadow:none;">
						<?php echo esc_html( $post['title'] ); ?>
					</a>
				</h4>
				<?php if ( $date ) : ?>
					<time datetime="<?php echo esc_attr( $date_raw ); ?>" style="display:block;margin:0 0 6px;font-size:11px;line-height:1.3;color:#646970;">
						<?php echo esc_html( $date ); ?>
					</time>
				<?php endif; ?>
				<?php if ( $excerpt ) : ?>
					<p style="margin:0;font-size:12px;line-height:1.5;color:#50575e;">
						<?php echo esc_html( wp_trim_words( wp_strip_all_tags( $excerpt ), 22, '…' ) ); ?>
					</p>
				<?php endif; ?>
			</article>
			<?php
		}
		echo '</div>';
	}
}

if ( ! function_exists( 'codepopular_dashboard_feed_footer' ) ) {
	/**
	 * Footer nav for dashboard blog widget.
	 *
	 * @param string $utm_source UTM source slug.
	 */
	function codepopular_dashboard_feed_footer( $utm_source ) {
		static $styles_printed = false;

		$site  = 'https://codepopular.com';
		$utm   = rawurlencode( $utm_source );
		$links = array(
			array(
				'label' => __( 'Hire', 'unlimited-theme-addons' ),
				'url'   => $site . '/contact/?utm_source=' . $utm . '&utm_medium=dashboard_feed_nav&utm_campaign=hire',
			),
			array(
				'label' => __( 'Products', 'unlimited-theme-addons' ),
				'url'   => $site . '/product/?utm_source=' . $utm . '&utm_medium=dashboard_feed_nav&utm_campaign=products',
			),
			array(
				'label' => __( 'Help', 'unlimited-theme-addons' ),
				'url'   => $site . '/contact/?utm_source=' . $utm . '&utm_medium=dashboard_feed_nav&utm_campaign=help',
			),
			array(
				'label' => __( 'Blog', 'unlimited-theme-addons' ),
				'url'   => $site . '/blog/?utm_source=' . $utm . '&utm_medium=dashboard_feed_nav&utm_campaign=blog',
			),
		);

		?>
		<?php if ( ! $styles_printed ) : ?>
			<?php $styles_printed = true; ?>
			<style>
				.codepopular-feed-footer__nav .codepopular-feed-footer__btn {
					display: inline-flex;
					align-items: center;
					justify-content: center;
					flex: 1 1 0;
					min-width: 0;
					min-height: 32px;
					padding: 0 6px;
					border-radius: 6px;
					text-decoration: none;
					font-size: 11px;
					font-weight: 500;
					line-height: 1.2;
					white-space: nowrap;
					color: #3c434a;
					background: #fff;
					border: 1px solid rgba(0, 0, 0, 0.1);
					box-shadow: none;
					transition: background 0.15s ease, border-color 0.15s ease, color 0.15s ease;
				}
				.codepopular-feed-footer__nav .codepopular-feed-footer__btn:hover,
				.codepopular-feed-footer__nav .codepopular-feed-footer__btn:focus {
					background: rgba(var(--wp-admin-theme-color--rgb, 34, 113, 177), 0.14);
					border-color: rgba(var(--wp-admin-theme-color--rgb, 34, 113, 177), 0.38);
					color: var(--wp-admin-theme-color, #2271b1);
					outline: none;
					box-shadow: none;
				}
			</style>
		<?php endif; ?>
		<div class="codepopular-feed-footer" style="margin-top:12px;padding-top:12px;border-top:1px solid rgba(0,0,0,0.08);">
			<p style="margin:0 0 8px;font-size:11px;font-weight:600;letter-spacing:0.06em;text-transform:uppercase;color:#646970;">
				<?php esc_html_e( 'Explore CodePopular', 'unlimited-theme-addons' ); ?>
			</p>
			<nav class="codepopular-feed-footer__nav" aria-label="<?php esc_attr_e( 'CodePopular links', 'unlimited-theme-addons' ); ?>" style="display:flex;flex-direction:row;flex-wrap:nowrap;gap:5px;">
				<?php foreach ( $links as $link ) : ?>
					<a class="codepopular-feed-footer__btn" href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<?php echo esc_html( $link['label'] ); ?>
					</a>
				<?php endforeach; ?>
			</nav>
		</div>
		<?php
	}
}

if ( ! function_exists( 'codepopular_add_dashboard_widgets' ) ) {
	/**
	 * Add a widget to the dashboard.
	 *
	 * This function is hooked into the 'wp_dashboard_setup' action below.
	 */
	function codepopular_add_dashboard_widgets() {
		global $wp_meta_boxes;

		add_meta_box( 'codepopular_latest_news_dashboard_widget', __( 'Latest from CodePopular', 'unlimited-theme-addons' ), 'codepopular_dashboard_widget_render', 'dashboard', 'side', 'high' );

	}
	add_action( 'wp_dashboard_setup', 'codepopular_add_dashboard_widgets', 1 );
}

if ( ! function_exists( 'codepopular_dashboard_widget_render' ) ) {
	/**
	 * Function to get dashboard widget data.
	 */
	function codepopular_dashboard_widget_render() {

		$data = get_transient( 'codepopular_promo_data_uta' );

		if ( false === $data ) {
			$data     = array();
			$response = wp_remote_get(
				'https://raw.githubusercontent.com/shamimbdpro/promotion/main/promotion.json',
				array(
					'timeout'   => 5,
					'sslverify' => true,
				)
			);

			if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
				$decoded = json_decode( wp_remote_retrieve_body( $response ), true );
				if ( is_array( $decoded ) ) {
					$data = $decoded;
					set_transient( 'codepopular_promo_data_uta', $data, 2 * HOUR_IN_SECONDS );
				} else {
					set_transient( 'codepopular_promo_data_uta', array(), 15 * MINUTE_IN_SECONDS );
				}
			} else {
				set_transient( 'codepopular_promo_data_uta', array(), 15 * MINUTE_IN_SECONDS );
			}
		}

		if ( ! is_array( $data ) ) {
			$data = array();
		}

		if ( isset( $data['active'] ) && 'yes' === $data['active'] && ! empty( $data['square_banner'] ) && ! empty( $data['link'] ) ) {
			?>
			<div class="codepopular-pro-widget" style="margin-bottom:14px;">
				<a href="<?php echo esc_url( $data['link'] ); ?>?utm_source=uta_dashboard_feed_banner" target="_blank">
					<img src="<?php echo esc_url( $data['square_banner'] ); ?>" alt="CodePopular" style="width: 100%;"/>
				</a>
			</div>
			<?php
		}

		$posts = ! empty( $data['posts'] ) && is_array( $data['posts'] ) ? $data['posts'] : array();

		if ( empty( $posts ) ) {
			echo '<p class="description">' . esc_html__( 'News feed is temporarily unavailable. Your site is working normally.', 'unlimited-theme-addons' ) . '</p>';
			codepopular_dashboard_feed_footer( 'uta_dashboard_feed' );
			return;
		}

		codepopular_render_dashboard_feed_posts( $posts, 'uta_dashboard_feed' );
		codepopular_dashboard_feed_footer( 'uta_dashboard_feed' );
	}
}
