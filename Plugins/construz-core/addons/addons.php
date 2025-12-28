<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Main Construz Core Class
 *
 * The main class that initiates and runs the plugin.
 *
 * @since 1.0.0
 */
final class Construz_Extension {

	/**
	 * Plugin Version
	 *
	 * @since 1.0.0
	 *
	 * @var string The plugin version.
	 */
	const VERSION = '1.0.0';

	/**
	 * Minimum Elementor Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum Elementor version required to run the plugin.
	 */
	const MINIMUM_ELEMENTOR_VERSION = '2.0.0';

	/**
	 * Minimum PHP Version
	 *
	 * @since 1.0.0
	 *
	 * @var string Minimum PHP version required to run the plugin.
	 */
	const MINIMUM_PHP_VERSION = '7.0';

	/**
	 * Instance
	 *
	 * @since 1.0.0
	 *
	 * @access private
	 * @static
	 *
	 * @var Elementor_Test_Extension The single instance of the class.
	 */
	private static $_instance = null;

	/**
	 * Instance
	 *
	 * Ensures only one instance of the class is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 * @static
	 *
	 * @return Elementor_Test_Extension An instance of the class.
	 */
	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;

	}

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function __construct() {
		add_action( 'plugins_loaded', [ $this, 'init' ] );

	}


	/**
	 * Initialize the plugin
	 *
	 * Load the plugin only after Elementor (and other plugins) are loaded.
	 * Checks for basic plugin requirements, if one check fail don't continue,
	 * if all check have passed load the files required to run the plugin.
	 *
	 * Fired by `plugins_loaded` action hook.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function init() {

		// Check if Elementor installed and activated
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		// Check for required Elementor version
		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return;
		}

		// Check for required PHP version
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}

		// Add Plugin actions
		add_action( 'elementor/widgets/register', [ $this, 'init_widgets' ] );

        // Register widget scripts
		add_action( 'elementor/frontend/after_enqueue_scripts', [ $this, 'widget_scripts' ]);

        // category register
		add_action( 'elementor/elements/categories_registered',[ $this, 'construz_elementor_widget_categories' ] );

	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have Elementor installed or activated.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_missing_main_plugin() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'construz' ),
			'<strong>' . esc_html__( 'Construz Core', 'construz' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'construz' ) . '</strong>'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );

	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required Elementor version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_elementor_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor 3: Required Elementor version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'construz' ),
			'<strong>' . esc_html__( 'Construz Core', 'construz' ) . '</strong>',
			'<strong>' . esc_html__( 'Elementor', 'construz' ) . '</strong>',
			 self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );

	}

	/**
	 * Admin notice
	 *
	 * Warning when the site doesn't have a minimum required PHP version.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function admin_notice_minimum_php_version() {

		if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );

		$message = sprintf(
			/* translators: 1: Plugin name 2: PHP 3: Required PHP version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'construz' ),
			'<strong>' . esc_html__( 'Construz Core', 'construz' ) . '</strong>',
			'<strong>' . esc_html__( 'PHP', 'construz' ) . '</strong>',
			 self::MINIMUM_PHP_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );

	}

	/**
	 * Init Widgets
	 *
	 * Include widgets files and register them
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function init_widgets() {

		$widgets_manager = \Elementor\Plugin::instance()->widgets_manager;


		// Include Widget files
	 	require_once( CONSTRUZ_ADDONS . '/widgets/dual-heading.php' );


		// Footer Elements


		// genarel widget
		require_once( CONSTRUZ_ADDONS . '/widgets/blog-post.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-image-box.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/section-title.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-media-box.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/button.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/schedule-box.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-cta.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-feature-box.php' );
		// require_once( CONSTRUZ_ADDONS . '/widgets/construz-brand-logo.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/horizontal-shape.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/vertical-shape.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-countdown-box.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-infot-list.php' );
		// Common Widget
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-featured-image.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-list-icon.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-iconbox.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/video-box.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/service-one.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/project-slider-one.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/project-slider-two.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/testimonial-slider-one.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/team-member-one.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/image-slider.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/service-two.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/testimonial-slider-two.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/progress-bar.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/video-popup.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/accordion.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/image-box-two.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/hero-slider-one.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/hero-slider-two.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/hero-slider-four.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/hero-slider-five.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/service-three.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/testimonial-slider-three.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-pricing-box.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/team-member-two.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/blur-image.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/service-four.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-tab-builder.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/service-slider.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/testimonial-slider-four.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-award.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/project-three.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/construz-header.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/project-slider-three.php' );
		require_once( CONSTRUZ_ADDONS . '/widgets/service-tab.php' );

	}

    public function widget_scripts() {
        wp_enqueue_script(
            'construz-frontend-script',
            CONSTRUZ_PLUGDIRURI . 'assets/js/construz-frontend.js',
            array('jquery'),
            false,
            true
		);
		wp_enqueue_style(
            'construz-widget-style',
            CONSTRUZ_PLUGDIRURI . 'assets/css/style.css',
			microtime()
		);
	}
    function construz_elementor_widget_categories( $elements_manager ) {
        $elements_manager->add_category(
            'construz',
            [
                'title' => __( 'Construz', 'construz' ),
                'icon' 	=> 'fa fa-plug',
            ]
        );
        $elements_manager->add_category(
            'construz_footer_elements',
            [
                'title' => __( 'Construz Footer Elements', 'construz' ),
                'icon' 	=> 'fa fa-plug',
            ]
		);
		$elements_manager->add_category(
            'construz_header_elements',
            [
                'title' => __( 'Construz Header Elements', 'construz' ),
                'icon' 	=> 'fa fa-plug',
            ]
        );

	}

}
Construz_Extension::instance();