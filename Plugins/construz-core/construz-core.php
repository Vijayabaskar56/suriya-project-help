<?php
/**
 * Plugin Name: Construz Core
 * Description: This is a helper plugin of construz theme
 * Version:     1.0.0
 * Author:      Favdevs
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Domain Path: /languages
 * Text Domain: construz
 */
 // Blocking direct access
if( ! defined( 'ABSPATH' ) ) {
    exit();
}

//Defined Constants
if (!defined('CONSTRUZ_BADGE')) {
    define('CONSTRUZ_BADGE', '<span class="construz-badge"></span>');
}



// Define Constant
define( 'CONSTRUZ_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'CONSTRUZ_PLUGIN_INC_PATH', plugin_dir_path( __FILE__ ) . 'inc/' );
define( 'CONSTRUZ_PLUGIN_CMB2EXT_PATH', plugin_dir_path( __FILE__ ) . 'cmb2-ext/' );
define( 'CONSTRUZ_PLUGIN_WIDGET_PATH', plugin_dir_path( __FILE__ ) . 'inc/widgets/' );
define( 'CONSTRUZ_PLUGDIRURI', plugin_dir_url( __FILE__ ) );
define( 'CONSTRUZ_ADDONS', plugin_dir_path( __FILE__ ) .'addons/' );

// load textdomain
load_plugin_textdomain( 'construz', false, basename( dirname( __FILE__ ) ) . '/languages' );

//include file.
require_once CONSTRUZ_PLUGIN_INC_PATH .'construzcore-functions.php';
require_once CONSTRUZ_PLUGIN_INC_PATH .'builder/builder.php';

require_once CONSTRUZ_PLUGIN_CMB2EXT_PATH . 'cmb2ext-init.php';

//Widget
require_once CONSTRUZ_PLUGIN_WIDGET_PATH . 'recent-post-widget.php';
require_once CONSTRUZ_PLUGIN_WIDGET_PATH . 'social-widget.php';
require_once CONSTRUZ_PLUGIN_WIDGET_PATH . 'about-us-widget.php';
require_once CONSTRUZ_PLUGIN_WIDGET_PATH . 'about-me-widget.php';
require_once CONSTRUZ_PLUGIN_WIDGET_PATH . 'newsletter-widget.php';
require_once CONSTRUZ_PLUGIN_WIDGET_PATH . 'gallery-widget.php';
require_once CONSTRUZ_PLUGIN_WIDGET_PATH . 'event-widget.php';
require_once CONSTRUZ_PLUGIN_WIDGET_PATH . 'video-box-widget.php';

// Custom CSS & Positioning
require_once CONSTRUZ_PLUGIN_INC_PATH .'modules/custom-css/custom-css.php';
require_once CONSTRUZ_PLUGIN_INC_PATH .'modules/custom-position/custom-position.php';

//addons
require_once CONSTRUZ_ADDONS . 'addons.php';


class Construz_elementor {
    private static $instance = null;

    // Private constructor to prevent creating a new instance with 'new'
    private function __construct() {
        add_action('elementor/editor/after_enqueue_scripts', [$this, 'editor_scripts'], 100);
    }

    // Method to get the single instance of the class
    public static function instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Method to enqueue scripts and styles
    public function editor_scripts() {
        wp_enqueue_script('mas-addons-editor', plugins_url('/assets/js/editor.js', __FILE__), ['jquery'], '1.0.0', true);
        wp_enqueue_style('mas-addons-styles-editor', plugins_url('assets/css/editor.css', __FILE__), ['elementor-editor'], '1.0.0');
    }
}
// Initialize the singleton instance
Construz_elementor::instance();