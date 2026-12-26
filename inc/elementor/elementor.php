<?php
if ( ! defined('ABSPATH')) exit;
/**
 * Class Unlimited_Theme_Addons
 */
//Elementor init

class Unlimited_Theme_Addons
{

    private static $instance = null;
    public static function get_instance() {
        if ( ! self::$instance)
            self::$instance = new self();
        return self::$instance;
    }
    public function init() {
        $this->register_hooks();
    }

    public function uta_add_elementor_widget_categories( $elements_manager ) {
        $elements_manager->add_category(
            'uta-elements',
            [
                'title' => esc_html__('UTA Elements', 'unlimited-theme-addons'),
                'icon'  => 'fa fa-plug',
            ]
        );
    }

    public function register_controls( $controls_manager ) {

        // Include Controls
        require UTA_PLUGIN_PATH . 'inc/elementor/query.php';

        // Register Controls
        $controls_manager->register( new Control_Query() );
    }

    public function register_hooks() {
        add_action('elementor/elements/categories_registered', array( $this, 'uta_add_elementor_widget_categories' ));
        add_action( 'elementor/controls/register', [ $this, 'register_controls' ] );
        add_action('elementor/widgets/register', array( $this, 'widgets_registered' ));
        // Only registers the files. Each widget loads its own on the pages that use it.
        add_action('wp_enqueue_scripts', array( $this, 'load_css_and_js' ), 5);
        if ( is_admin() ) {
            if ( ! empty($_REQUEST['action']) && 'elementor' === $_REQUEST['action'] ) {
                add_action('init', [ $this, 'load_wc_hooks' ], 5);
            }
        }
    }

    public function load_css_and_js() {

        //----------- Load Library CSS ---------------//
        // Fonts Awesome.
        wp_register_style(
            'font-awesome',
            UTA_PLUGIN_URL . 'assets/frontend/css/library/font-awesome.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Magnific Popup.
        wp_register_style(
            'magnific-popup',
            UTA_PLUGIN_URL . 'assets/frontend/css/library/magnific-popup.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Slick Theme.
        wp_register_style(
            'slick-theme',
            UTA_PLUGIN_URL . 'assets/frontend/css/library/slick-theme.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Slick Slider.
        wp_register_style(
            'slick',
            UTA_PLUGIN_URL . 'assets/frontend/css/library/slick.min.css',
            array( 'slick-theme' ),
            UTA_PLUGIN_VERSION
        );

        // Twentytwenty Image comparison.
        wp_register_style(
            'twentytwenty',
            UTA_PLUGIN_URL . 'assets/frontend/css/library/twentytwenty.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );


        //----------- Load Widget CSS ---------------//

        // Accordion.
        wp_register_style(
            'uta-blockquote',
            UTA_PLUGIN_URL . 'assets/frontend/css/blockquote.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Accordion.
        wp_register_style(
            'uta-accordion',
            UTA_PLUGIN_URL . 'assets/frontend/css/accordion.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Button.
        wp_register_style(
            'uta-button',
            UTA_PLUGIN_URL . 'assets/frontend/css/button.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Company Logo.
        wp_register_style(
            'uta-company-logo',
            UTA_PLUGIN_URL . 'assets/frontend/css/company-logo.min.css',
            array( 'slick' ),
            UTA_PLUGIN_VERSION
        );


        // Counter Up.
        wp_register_style(
            'uta-odometer',
            UTA_PLUGIN_URL . 'assets/frontend/css/library/odometer.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );


        // Counter Up.
        wp_register_style(
            'uta-counter-up',
            UTA_PLUGIN_URL . 'assets/frontend/css/counterup.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );



        // Infobox.
        wp_register_style(
            'uta-infobox',
            UTA_PLUGIN_URL . 'assets/frontend/css/infobox.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Post.
        wp_register_style(
            'uta-blog',
            UTA_PLUGIN_URL . 'assets/frontend/css/post.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Pricing.
        wp_register_style(
            'uta-pricing',
            UTA_PLUGIN_URL . 'assets/frontend/css/pricing.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Product Grid.
        wp_register_style(
            'uta-product-grid',
            UTA_PLUGIN_URL . 'assets/frontend/css/product-grid.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Product List.
        wp_register_style(
            'uta-product-list',
            UTA_PLUGIN_URL . 'assets/frontend/css/product-list.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Search.
        wp_register_style(
            'uta-product-search',
            UTA_PLUGIN_URL . 'assets/frontend/css/search.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Tab.
        wp_register_style(
            'uta-tab',
            UTA_PLUGIN_URL . 'assets/frontend/css/tab.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Team.
        wp_register_style(
            'uta-team',
            UTA_PLUGIN_URL . 'assets/frontend/css/team.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Testimonial.
        wp_register_style(
            'uta-testimonial',
            UTA_PLUGIN_URL . 'assets/frontend/css/testimonial.min.css',
            array( 'slick' ),
            UTA_PLUGIN_VERSION
        );

        // Section Title.
        wp_register_style(
            'uta-title',
            UTA_PLUGIN_URL . 'assets/frontend/css/title.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );

        // Video.
        wp_register_style(
            'uta-video',
            UTA_PLUGIN_URL . 'assets/frontend/css/video.min.css',
            array(),
            UTA_PLUGIN_VERSION
        );




        //----------- Load JS ---------------//

        // video Popup.
        wp_register_script(
            'uta-magnific-popup',
            UTA_PLUGIN_URL . 'assets/frontend/js/library/magnific-popup/magnific-popup.min.js',
            array( 'jquery' ),
            UTA_PLUGIN_VERSION,
            true
        );

        // Slick Slider.
        wp_register_script(
            'uta-slick',
            UTA_PLUGIN_URL . 'assets/frontend/js/library/slick/slick.min.js',
            array( 'jquery' ),
            UTA_PLUGIN_VERSION,
            true
        );

        // Image Comparison Slider.
        wp_register_script(
            'uta-jquery-event-move',
            UTA_PLUGIN_URL . 'assets/frontend/js/library/twentytwenty/jquery.event.move.min.js',
            array( 'jquery' ),
            UTA_PLUGIN_VERSION,
            true
        );

        // Counter
        wp_register_script(
            'uta-jquery-appear',
            UTA_PLUGIN_URL . 'assets/frontend/js/library/counterup/jquery.appear.min.js',
            array( 'jquery' ),
            UTA_PLUGIN_VERSION,
            true
        );

        // Counter
        wp_register_script(
            'uta-odometer',
            UTA_PLUGIN_URL . 'assets/frontend/js/library/counterup/odometer.min.js',
            array( 'jquery', 'uta-jquery-appear' ),
            UTA_PLUGIN_VERSION,
            true
        );

        // Image Comparison Slider.
        wp_register_script(
            'uta-twentytwenty',
            UTA_PLUGIN_URL . 'assets/frontend/js/library/twentytwenty/jquery.twentytwenty.min.js',
            array( 'jquery', 'uta-jquery-event-move' ),
            UTA_PLUGIN_VERSION,
            true
        );

        // Unlimited Theme Addons Main JS.
        wp_register_script(
            'uta-main',
            UTA_PLUGIN_URL . 'assets/frontend/js/main.js',
            array( 'jquery' ),
            UTA_PLUGIN_VERSION,
            true
        );
    }

    /**
     * Register every active widget.
     *
     * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager.
     * @return void
     */
    public function widgets_registered( $widgets_manager ) {
        foreach ( Uta_Modules::all() as $id => $module ) {
            if ( 'widget' !== $module['type'] || ! Uta_Modules::is_active( $id ) ) {
                continue;
            }
            foreach ( $module['files'] as $file ) {
                if ( is_readable( $file ) ) {
                    include_once $file;
                }
            }
            $class = '\\Elementor\\' . $module['class'];
            if ( class_exists( $class ) ) {
                $widgets_manager->register( new $class() );
            }
        }
    }

    public function load_wc_hooks() {
        if ( class_exists('WooCommerce') ) {
            wc()->frontend_includes();
        }
    }
}

Unlimited_Theme_Addons::get_instance()->init();
