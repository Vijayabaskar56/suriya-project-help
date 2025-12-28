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
 * Enqueue scripts and styles.
 */
function construz_essential_scripts() {

	wp_enqueue_style( 'construz-style', get_stylesheet_uri() ,array(), wp_get_theme()->get( 'Version' ) );

    // google font
    wp_enqueue_style( 'construz-fonts', construz_google_fonts() ,array(), wp_get_theme()->get( 'Version' ) );

    // Font Awesome Five
    wp_enqueue_style( 'fontawesome', get_theme_file_uri( '/assets/css/fontawesome.min.css' ) ,array(), '5.15.2' );

    // nice select
    wp_enqueue_style( 'nice-select', get_theme_file_uri( '/assets/css/nice-select.min.css' ) ,array(), wp_get_theme()->get( 'Version' ) );

    // Slick css
    wp_enqueue_style( 'slick', get_theme_file_uri( '/assets/css/slick.min.css' ) ,array(), '4.0.13' );

    // Bootstrap Min
    wp_enqueue_style( 'bootstrap', get_theme_file_uri( '/assets/css/bootstrap.min.css' ) ,array(), '5.0.0' );


    // Magnific Popup
    wp_enqueue_style( 'magnific-popup', get_theme_file_uri( '/assets/css/magnific-popup.min.css' ), array(), '1.0' );

    // remix icon
    wp_enqueue_style( 'remix-icon', get_theme_file_uri( '/assets/css/remixicon.css' ), array(), '4.2.0' );

    // construz custom css
    wp_enqueue_style( 'construz-custom-css', get_theme_file_uri('/assets/css/construz-custom.css') ,array(), wp_get_theme()->get( 'Version' ) );

    // construz unit css
    wp_enqueue_style( 'construz-unit-css', get_theme_file_uri('/assets/css/construz-unit.css') ,array(), wp_get_theme()->get( 'Version' ) );

    // construz app style
    wp_enqueue_style( 'construz-main-style', get_theme_file_uri('/assets/css/style.css') ,array(), wp_get_theme()->get( 'Version' ) );

    // Load Js

    // Bootstrap
    wp_enqueue_script( 'bootstrap', get_theme_file_uri( '/assets/js/bootstrap.min.js' ), array( 'jquery' ), '5.0.0', true );

    // circle progress
    wp_enqueue_script( 'circle-progress', get_theme_file_uri( '/assets/js/circle-progress.js' ), array( 'jquery' ), '1.2.2', true );

    // counter js
    wp_enqueue_script( 'counter', get_theme_file_uri( '/assets/js/counter.js' ), array('jquery'), wp_get_theme()->get( 'Version' ), true );

    // jquery ccounter
    wp_enqueue_script( 'jquery.counterup', get_theme_file_uri( '/assets/js/jquery.counterup.min.js' ), array('jquery'), '4.0.0', true );

    // Slick
    wp_enqueue_script( 'slick', get_theme_file_uri( '/assets/js/slick.min.js' ), array('jquery'), '1.0.0', true );

    // magnific popup
    wp_enqueue_script( 'magnific-popup', get_theme_file_uri( '/assets/js/jquery.magnific-popup.min.js' ), array('jquery'), '1.1.0', true );

    // jquery marquee
    wp_enqueue_script( 'jquery-marquee', get_theme_file_uri( '/assets/js/jquery.marquee.min.js' ), array('jquery'), wp_get_theme()->get( 'Version' ), true );

    // nice select
    wp_enqueue_script( 'nice-select-js', get_theme_file_uri( '/assets/js/nice-select.min.js' ), array('jquery'), '1.0', true );

    // twinmax
    wp_enqueue_script( 'twinmax', get_theme_file_uri( '/assets/js/twinmax.js' ), array('jquery'), '1.20.2', true );

    // waypoints
    wp_enqueue_script( 'waypoints', get_theme_file_uri( '/assets/js/waypoints.min.js' ), array('jquery'), wp_get_theme()->get( 'Version' ), true );

    // Isotope
    wp_enqueue_script( 'isototpe-pkgd', get_theme_file_uri( '/assets/js/isotope.pkgd.min.js' ), array( 'jquery' ), '1.0.0', true );

    // Isotope Imagesloaded
    wp_enqueue_script( 'imagesloaded' );

    // wow script
    wp_enqueue_script( 'construz-wow', get_theme_file_uri( '/assets/js/wow.min.js' ), array('jquery'), wp_get_theme()->get( 'Version' ), true );

    // main script
    wp_enqueue_script( 'construz-main-script', get_theme_file_uri( '/assets/js/main.js' ), array('jquery'), wp_get_theme()->get( 'Version' ), true );

    // comment reply
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'construz_essential_scripts',99 );


function construz_block_editor_assets( ) {
    // Add custom fonts.
	wp_enqueue_style( 'construz-editor-fonts', construz_google_fonts(), array(), null );
}

add_action( 'enqueue_block_editor_assets', 'construz_block_editor_assets' );
 
function construz_google_fonts() {
    $font_families = array(
        'Titillium Web:400,500,600,700',
        'Archivo:400,500,600,700',
    );

    $familyArgs = array(
        'family' => urlencode( implode( '|', $font_families ) ),
        'subset' => urlencode( 'latin,latin-ext' ),
    );

    $fontUrl = add_query_arg( $familyArgs, '//fonts.googleapis.com/css' );

    return esc_url_raw( $fontUrl );
}