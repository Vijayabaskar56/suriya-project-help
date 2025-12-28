<?php
/**
 * @Packge     : Construz
 * @Version    : 1.0
 * @Author     : favdevs
 * @Author URI : https://www.favdevs.com/
 *
 */

// Block direct access
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

/**
 *
 * Define constant
 *
 */

// Base URI
if ( ! defined( 'CONSTRUZ_DIR_URI' ) ) {
    define('CONSTRUZ_DIR_URI', get_parent_theme_file_uri().'/' );
}

// Assist URI
if ( ! defined( 'CONSTRUZ_DIR_ASSIST_URI' ) ) {
    define( 'CONSTRUZ_DIR_ASSIST_URI', get_theme_file_uri('/assets/') );
}


// Css File URI
if ( ! defined( 'CONSTRUZ_DIR_CSS_URI' ) ) {
    define( 'CONSTRUZ_DIR_CSS_URI', get_theme_file_uri('/assets/css/') );
}

// Skin Css File
if ( ! defined( 'CONSTRUZ_DIR_SKIN_CSS_URI' ) ) {
    define( 'CONSTRUZ_DIR_SKIN_CSS_URI', get_theme_file_uri('/assets/css/skins/') );
}


// Js File URI
if (!defined('CONSTRUZ_DIR_JS_URI')) {
    define('CONSTRUZ_DIR_JS_URI', get_theme_file_uri('/assets/js/'));
}


// External PLugin File URI
if (!defined('CONSTRUZ_DIR_PLUGIN_URI')) {
    define('CONSTRUZ_DIR_PLUGIN_URI', get_theme_file_uri( '/assets/plugins/'));
}

// Base Directory
if (!defined('CONSTRUZ_DIR_PATH')) {
    define('CONSTRUZ_DIR_PATH', get_parent_theme_file_path() . '/');
}

//Inc Folder Directory
if (!defined('CONSTRUZ_DIR_PATH_INC')) {
    define('CONSTRUZ_DIR_PATH_INC', CONSTRUZ_DIR_PATH . 'inc/');
}

//CONSTRUZ framework Folder Directory
if (!defined('CONSTRUZ_DIR_PATH_FRAM')) {
    define('CONSTRUZ_DIR_PATH_FRAM', CONSTRUZ_DIR_PATH_INC . 'construz-framework/');
}

//Classes Folder Directory
if (!defined('CONSTRUZ_DIR_PATH_CLASSES')) {
    define('CONSTRUZ_DIR_PATH_CLASSES', CONSTRUZ_DIR_PATH_INC . 'classes/');
}

//Hooks Folder Directory
if (!defined('CONSTRUZ_DIR_PATH_HOOKS')) {
    define('CONSTRUZ_DIR_PATH_HOOKS', CONSTRUZ_DIR_PATH_INC . 'hooks/');
}

//Demo Data Folder Directory Path
if( !defined( 'CONSTRUZ_DEMO_DIR_PATH' ) ){
    define( 'CONSTRUZ_DEMO_DIR_PATH', CONSTRUZ_DIR_PATH_INC.'demo-data/' );
}
    
//Demo Data Folder Directory URI
if( !defined( 'CONSTRUZ_DEMO_DIR_URI' ) ){
    define( 'CONSTRUZ_DEMO_DIR_URI', CONSTRUZ_DIR_URI.'inc/demo-data/' );
}