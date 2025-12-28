<?php
// Block direct access
if( !defined( 'ABSPATH' ) ){
    exit();
}
/**
 * @Packge     : Construz
 * @Version    : 1.0
 * @Author     : favdevs
 * @Author URI : https://www.favdevs.com/
 *
 */

// enqueue css
function construz_common_custom_css(){
	wp_enqueue_style( 'construz-color-schemes', get_template_directory_uri().'/assets/css/color.schemes.css' );

    $CustomCssOpt  = construz_opt( 'construz_css_editor' );
	if( $CustomCssOpt ){
		$CustomCssOpt = $CustomCssOpt;
	}else{
		$CustomCssOpt = '';
	}

    $customcss = "";

    if( get_header_image() ){
        $construz_header_bg =  get_header_image();
    }else{
        if( construz_meta( 'page_breadcrumb_settings' ) == 'page' && is_page() ){
            if( ! empty( construz_meta( 'breadcumb_image' ) ) ){
                $construz_header_bg = construz_meta( 'breadcumb_image' );
            }
        }
    }

    if( !empty( $construz_header_bg ) ){
        $customcss .= ".breadcumb-wrapper{
            background-image:url('{$construz_header_bg}')!important;
        }";
    }


	// Breadcrumb shape
	if( get_header_image() ){
        $construz_header_bg =  get_header_image();
    }else{
        if( construz_meta( 'page_breadcrumb_settings' ) == 'page' && is_page() ){
            if( ! empty( construz_meta( 'breadcumb_image' ) ) ){
                $construz_header_bg = construz_meta( 'breadcumb_image' );
            }
        }
    }

    if( !empty( $construz_header_bg ) ){
        $customcss .= ".section-animation-shape1-1{
            background-image:url('{$construz_header_bg}')!important;
        }";
    }


	// theme color
	$construz_primary 	    = construz_opt('construz_primary');
	$construz_heading_color = construz_opt('construz_heading_color');
	$construz_body_color    = construz_opt('construz_body_color');
	$construz_body_bg       = construz_opt('construz_body_bg');
	$light_color            = construz_opt('light_color');
	$black_color            = construz_opt('black_color');
	$white_color            = construz_opt('white_color');
	$gray_color             = construz_opt('gray_color');
	$construz_smoke         = construz_opt('construz_smoke'); 
	$yellow_color           = construz_opt('yellow_color');
	$success_color          = construz_opt('success_color');
	$error_color            = construz_opt('error_color');
	$border_color           = construz_opt('border_color');

	
	if( !empty( $construz_primary ) ) {
		$customcss .= ":root {
		  --theme-color: {$construz_primary};
		}";
	}

	if( !empty( $construz_heading_color ) ) {
		$customcss .= ":root {
			--title-color: {$construz_heading_color};
		}";
	}

	if( !empty( $construz_body_color ) ) {
		$customcss .= ":root {
			--body-color: {$construz_body_color};
		}";
	}

	if( !empty( $construz_body_bg ) ) {
		$customcss .= ":root {
			--body-bg: {$construz_body_bg};
		}";
	}

	if( !empty( $light_color ) ) {
		$customcss .= ":root {
			--light-color: {$light_color};
		}";
	}

	if( !empty( $construz_smoke ) ) {
		$customcss .= ":root {
			--smoke-color: {$construz_smoke};
		}";
	}

	if( !empty( $black_color ) ) {
		$customcss .= ":root {
			--black-color: {$black_color};
		}";
	}

	if( !empty( $white_color  ) ) {
		$customcss .= ":root {
			--white-color: {$white_color };
		}";
	}

	if( !empty( $gray_color  ) ) {
		$customcss .= ":root {
			--gray-color: {$gray_color };
		}";
	}

	if( !empty( $success_color ) ) {
		$customcss .= ":root {
			--success-color: {$success_color};
		}";
	}

	if( !empty( $error_color ) ) {
		$customcss .= ":root {
			--error-color: {$error_color};
		}";
	}

	if( !empty( $border_color ) ) {
		$customcss .= ":root {
			--border-color: {$border_color};
		}";
	}

	if( !empty( $CustomCssOpt ) ){
		$customcss .= $CustomCssOpt;
	}

    wp_add_inline_style( 'construz-color-schemes', $customcss );
}
add_action( 'wp_enqueue_scripts', 'construz_common_custom_css', 100 );