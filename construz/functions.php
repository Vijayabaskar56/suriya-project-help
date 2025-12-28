<?php
/**
 * @Packge     : Construz
 * @Version    : 1.0
 * @Author     : favdevs
 * @Author URI : https://www.favdevs.com/
 *
 */

// Block direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Include File
 *
 */

// Constants
require_once get_parent_theme_file_path() . '/inc/construz-constants.php';

//theme setup
require_once CONSTRUZ_DIR_PATH_INC . 'theme-setup.php';

//essential scripts
require_once CONSTRUZ_DIR_PATH_INC . 'essential-scripts.php';

// plugin activation
require_once CONSTRUZ_DIR_PATH_INC . 'Construz-framework/plugins-activation/construz-active-plugins.php';

// meta options
require_once CONSTRUZ_DIR_PATH_INC . 'Construz-framework/construz-meta/construz-config.php';

// page breadcrumbs
require_once CONSTRUZ_DIR_PATH_INC . 'construz-breadcrumbs.php';

// sidebar register
require_once CONSTRUZ_DIR_PATH_INC . 'construz-widgets-reg.php';

//construz elementor integration
require_once CONSTRUZ_DIR_PATH_INC . 'construz-elementor-integration.php';

//essential functions
require_once CONSTRUZ_DIR_PATH_INC . 'construz-functions.php';

// theme dynamic css
require_once CONSTRUZ_DIR_PATH_INC . 'construz-commoncss.php';

// helper function
require_once CONSTRUZ_DIR_PATH_INC . 'wp-html-helper.php';

// Demo Data
require_once CONSTRUZ_DEMO_DIR_PATH . 'demo-import.php';

// pagination
require_once CONSTRUZ_DIR_PATH_INC . 'wp_bootstrap_pagination.php';

// construz options
require_once CONSTRUZ_DIR_PATH_INC . 'Construz-framework/construz-options/construz-options.php';

// hooks
require_once CONSTRUZ_DIR_PATH_HOOKS . 'hooks.php';

// hooks funtion
require_once CONSTRUZ_DIR_PATH_HOOKS . 'hooks-functions.php';



