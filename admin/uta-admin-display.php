<?php
/**
 * Settings screen markup.
 *
 * @package Unlimited_Theme_Addons
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$uta_modules    = Uta_Modules::all();
$uta_categories = Uta_Modules::categories();
$uta_has_pro    = Uta_helpers::is_uta_pro_installed();
$uta_counts     = array_fill_keys( array_keys( $uta_categories ), 0 );
$uta_active     = 0;
$uta_total      = 0;

foreach ( $uta_modules as $uta_id => $uta_module ) {
	if ( isset( $uta_counts[ $uta_module['category'] ] ) ) {
		$uta_counts[ $uta_module['category'] ]++;
	}
	if ( $uta_module['available'] ) {
		$uta_total++;
		$uta_active += Uta_Modules::is_active( $uta_id ) ? 1 : 0;
	}
}

/**
 * Extra tabs: id => array( title, callback ). The Pro plugin adds its licence tab here.
 */
$uta_tabs = apply_filters( 'uta_admin_tabs', array() );
?>
<div class="wrap uta">
	<header class="uta-head">
		<div>
			<h1><?php esc_html_e( 'Unlimited Theme Addons', 'unlimited-theme-addons' ); ?></h1>
			<p>
				<?php
				printf(
					/* translators: 1: active modules, 2: all modules. */
					esc_html__( '%1$s of %2$s modules are on. Modules that are off load nothing.', 'unlimited-theme-addons' ),
					'<strong data-uta-active>' . esc_html( number_format_i18n( $uta_active ) ) . '</strong>',
					'<span>' . esc_html( number_format_i18n( $uta_total ) ) . '</span>'
				);
				?>
			</p>
		</div>
		<div class="uta-head__side">
			<span class="uta-version"><?php echo esc_html( ( $uta_has_pro ? __( 'Pro', 'unlimited-theme-addons' ) . ' · ' : '' ) . 'v' . UTA_PLUGIN_VERSION ); ?></span>
			<?php if ( ! $uta_has_pro ) : ?>
				<a class="uta-btn uta-btn--primary" href="<?php echo esc_url( Uta_helpers::get_pro_product_url( 'settings_header' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See Pro', 'unlimited-theme-addons' ); ?></a>
			<?php endif; ?>
		</div>
	</header>

	<nav class="uta-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'unlimited-theme-addons' ); ?>">
		<button type="button" role="tab" id="uta-tab-modules" aria-controls="uta-panel-modules" aria-selected="true"><?php esc_html_e( 'Modules', 'unlimited-theme-addons' ); ?></button>
		<?php foreach ( $uta_tabs as $uta_tab_id => $uta_tab ) : ?>
			<button type="button" role="tab" id="uta-tab-<?php echo esc_attr( $uta_tab_id ); ?>" aria-controls="uta-panel-<?php echo esc_attr( $uta_tab_id ); ?>" aria-selected="false" tabindex="-1"><?php echo esc_html( $uta_tab['title'] ); ?></button>
		<?php endforeach; ?>
		<button type="button" role="tab" id="uta-tab-help" aria-controls="uta-panel-help" aria-selected="false" tabindex="-1"><?php esc_html_e( 'Help', 'unlimited-theme-addons' ); ?></button>
	</nav>

	<section id="uta-panel-modules" role="tabpanel" aria-labelledby="uta-tab-modules">
		<div class="uta-layout">
			<div class="uta-side" role="group" aria-label="<?php esc_attr_e( 'Categories', 'unlimited-theme-addons' ); ?>">
				<button type="button" class="is-current" data-uta-cat="" aria-pressed="true"><?php esc_html_e( 'All modules', 'unlimited-theme-addons' ); ?><span><?php echo esc_html( number_format_i18n( count( $uta_modules ) ) ); ?></span></button>
				<?php foreach ( $uta_categories as $uta_cat => $uta_label ) : ?>
					<?php if ( $uta_counts[ $uta_cat ] ) : ?>
						<button type="button" data-uta-cat="<?php echo esc_attr( $uta_cat ); ?>" aria-pressed="false"><?php echo esc_html( $uta_label ); ?><span><?php echo esc_html( number_format_i18n( $uta_counts[ $uta_cat ] ) ); ?></span></button>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>

			<div class="uta-main">
				<div class="uta-tools">
					<input type="search" id="uta-search" placeholder="<?php esc_attr_e( 'Search modules', 'unlimited-theme-addons' ); ?>" aria-label="<?php esc_attr_e( 'Search modules', 'unlimited-theme-addons' ); ?>">
					<select id="uta-status" aria-label="<?php esc_attr_e( 'Filter by status', 'unlimited-theme-addons' ); ?>">
						<option value=""><?php esc_html_e( 'On and off', 'unlimited-theme-addons' ); ?></option>
						<option value="on"><?php esc_html_e( 'On', 'unlimited-theme-addons' ); ?></option>
						<option value="off"><?php esc_html_e( 'Off', 'unlimited-theme-addons' ); ?></option>
					</select>
				</div>

				<?php foreach ( $uta_categories as $uta_cat => $uta_label ) : ?>
					<?php
					if ( ! $uta_counts[ $uta_cat ] ) {
						continue;
					}
					?>
					<div class="uta-group" data-uta-group="<?php echo esc_attr( $uta_cat ); ?>">
						<div class="uta-group__head">
							<h2><?php echo esc_html( $uta_label ); ?></h2>
							<?php if ( 'elementor' === $uta_cat ) : // Only widgets are safe to switch together; addons change the live site. ?>
								<button type="button" class="uta-link" data-uta-bulk="1"><?php esc_html_e( 'Turn all on', 'unlimited-theme-addons' ); ?></button>
								<button type="button" class="uta-link" data-uta-bulk="0"><?php esc_html_e( 'Turn all off', 'unlimited-theme-addons' ); ?></button>
							<?php endif; ?>
						</div>
						<ul class="uta-grid">
							<?php
							foreach ( $uta_modules as $uta_id => $uta_module ) :
								if ( $uta_cat !== $uta_module['category'] ) {
									continue;
								}
								$uta_missing = Uta_Modules::missing_requirements( $uta_module );
								$uta_on      = $uta_module['available'] && Uta_Modules::is_enabled( $uta_id );
								$uta_state   = $uta_module['available'] ? ( $uta_on ? 'on' : 'off' ) : 'pro';
								?>
								<li class="uta-card" id="uta-module-<?php echo esc_attr( $uta_id ); ?>" data-id="<?php echo esc_attr( $uta_id ); ?>" data-title="<?php echo esc_attr( $uta_module['title'] ); ?>" data-state="<?php echo esc_attr( $uta_state ); ?>" data-search="<?php echo esc_attr( strtolower( $uta_module['title'] . ' ' . $uta_module['desc'] ) ); ?>"<?php echo $uta_missing ? ' data-blocked' : ''; ?>>
									<span class="uta-card__icon dashicons <?php echo esc_attr( $uta_module['icon'] ); ?>" aria-hidden="true"></span>
									<div class="uta-card__body">
										<h3>
											<?php echo esc_html( $uta_module['title'] ); ?>
											<?php if ( 'pro' === $uta_module['plan'] ) : ?>
												<span class="uta-badge"><?php esc_html_e( 'Pro', 'unlimited-theme-addons' ); ?></span>
											<?php endif; ?>
										</h3>
										<p><?php echo esc_html( $uta_module['desc'] ); ?></p>
										<?php if ( $uta_missing && $uta_module['available'] ) : ?>
											<p class="uta-card__note">
												<?php
												/* translators: %s: plugin names. */
												printf( esc_html__( 'Needs %s to be active.', 'unlimited-theme-addons' ), esc_html( implode( ', ', $uta_missing ) ) );
												?>
											</p>
										<?php endif; ?>
									</div>
									<div class="uta-card__actions">
										<?php if ( $uta_module['available'] ) : ?>
											<label class="uta-switch">
												<input type="checkbox" role="switch" <?php checked( $uta_on ); ?> aria-label="<?php echo esc_attr( $uta_module['title'] ); ?>">
												<span></span>
											</label>
											<?php if ( $uta_module['settings'] ) : ?>
												<button type="button" class="uta-link" data-uta-settings<?php echo $uta_on ? '' : ' hidden'; ?>><?php esc_html_e( 'Settings', 'unlimited-theme-addons' ); ?></button>
											<?php endif; ?>
										<?php elseif ( ! $uta_has_pro ) : ?>
											<a class="uta-link" href="<?php echo esc_url( Uta_helpers::get_pro_product_url( 'module_' . $uta_id ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Learn more', 'unlimited-theme-addons' ); ?></a>
										<?php else : ?>
											<span class="uta-card__note"><?php esc_html_e( 'Update Pro to use this', 'unlimited-theme-addons' ); ?></span>
										<?php endif; ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endforeach; ?>
				<p class="uta-empty" hidden><?php esc_html_e( 'No module matches. Try another word or category.', 'unlimited-theme-addons' ); ?></p>
			</div>
		</div>
	</section>

	<?php foreach ( $uta_tabs as $uta_tab_id => $uta_tab ) : ?>
		<section id="uta-panel-<?php echo esc_attr( $uta_tab_id ); ?>" role="tabpanel" aria-labelledby="uta-tab-<?php echo esc_attr( $uta_tab_id ); ?>" hidden>
			<?php call_user_func( $uta_tab['callback'] ); ?>
		</section>
	<?php endforeach; ?>

	<section id="uta-panel-help" role="tabpanel" aria-labelledby="uta-tab-help" hidden>
		<div class="uta-panel">
			<h2><?php esc_html_e( 'Help', 'unlimited-theme-addons' ); ?></h2>
			<p><?php esc_html_e( 'Elementor widgets appear in the Elementor panel under "UTA Elements". Turning a widget off hides it on pages that already use it; your content is kept and comes back when you turn it on.', 'unlimited-theme-addons' ); ?></p>
			<p>
				<a class="uta-btn" href="https://wordpress.org/support/plugin/unlimited-theme-addons/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Ask in the support forum', 'unlimited-theme-addons' ); ?></a>
				<a class="uta-btn" href="https://codepopular.com/contact/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Contact us', 'unlimited-theme-addons' ); ?></a>
				<a class="uta-btn" href="https://wordpress.org/support/plugin/unlimited-theme-addons/reviews/#new-post" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Write a review', 'unlimited-theme-addons' ); ?></a>
			</p>
		</div>
	</section>

	<dialog class="uta-dialog" id="uta-dialog" aria-labelledby="uta-dialog-title">
		<form>
			<header>
				<h2 id="uta-dialog-title"></h2>
				<button type="button" class="uta-dialog__close" data-uta-close aria-label="<?php esc_attr_e( 'Close', 'unlimited-theme-addons' ); ?>"><span class="dashicons dashicons-no-alt" aria-hidden="true"></span></button>
			</header>
			<div class="uta-dialog__body"></div>
			<footer>
				<button type="button" class="uta-btn" data-uta-close><?php esc_html_e( 'Cancel', 'unlimited-theme-addons' ); ?></button>
				<button type="submit" class="uta-btn uta-btn--primary"><?php esc_html_e( 'Save settings', 'unlimited-theme-addons' ); ?></button>
			</footer>
		</form>
	</dialog>
	<div class="uta-toast" role="status" aria-live="polite"></div>
</div>
