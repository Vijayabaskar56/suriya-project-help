<?php
/**
 * @Packge     : Construz
 * @Version    : 1.0
 * @Author     : favdevs
 * @Author URI : https://www.favdevs.com/
 *
 */

    // Block direct access
    if( ! defined( 'ABSPATH' ) ){
        exit();
    }

    if( class_exists( 'ReduxFramework' ) ) {
        $construzerrortitle   = construz_opt( 'construz_fof_error_number' );
        $construz404title     = construz_opt( 'construz_fof_title' );
        $construz404subtitle  = construz_opt( 'construz_fof_subtitle' );
        $construz404btntext   = construz_opt( 'construz_fof_btn_text' );
        $construz404placehol  = construz_opt( 'construz_fof_placeholder_text' );
    } else {
        $construzerrortitle   = __( '404', 'construz' );
        $construz404title     = __( 'OOOPS, PAGE NOT FOUND', 'construz' );
        $construz404subtitle  = __( 'We Can\'t Seem to find the page you\'re looking for.', 'construz' );
        $construz404btntext   = __( 'Return To Home', 'construz' );
        $construz404placehol  = __( 'Enter Your Keyword....', 'construz' );
    }


    // get header
    get_header();

    $allowhtml = array(
        'p'         => array(
            'class'     => array()
        ),
        'span'      => array(
            'class'     => array(),
        ),
        'a'         => array(
            'href'      => array(),
            'title'     => array()
        ),
        'br'        => array(),
        'em'        => array(),
        'strong'    => array(),
        'b'         => array(),
        'sup'       => array(),
        'sub'       => array(),
    );

    if( !empty( construz_opt("construz_error_bg") ) ){
        $construz_error_bg_image = construz_opt("construz_error_bg");
        $error_img_url = $construz_error_bg_image['url'];
    }else{
        $error_img_url = '';
    }


    if( !empty( construz_opt("construz_error_left_img") ) ){
        $construz_error_left_img_image = construz_opt("construz_error_left_img");
        $left_img = $construz_error_left_img_image['url'];
    }else{
        $left_img = '';
    }

    echo '<section class="vs-error-wrapper space-top space-bottom background-image" style="background-image: url('. $error_img_url .')">';
        echo '<div class="container">';
            echo '<div class="row gx-100 text-center text-lg-start">';
                if( $left_img ){
                    echo '<div class="col-lg-5 col-xl-auto">';
                        echo  '<img src="'. esc_url( $left_img ).'" alt="shape">';
                    echo '</div>';
                }
                
                echo '<div class="col-lg-7 col-xl">';
                    echo '<div class="error-content">';
                        if( ! empty( $construzerrortitle ) ){
                            echo '<h2 class="error-number">'.wp_kses( $construzerrortitle, $allowhtml ).'</h2>';
                        }
                        if( ! empty( $construz404title ) ){
                            echo '<h3 class="error-title">'.esc_html( $construz404title ).'</h3>';
                        }
                        if( ! empty( $construz404subtitle ) ){
                            echo '<p class="error-text">'.esc_html( $construz404subtitle ).'</p>';
                        }
                        echo '<form action="'.esc_url( home_url('/') ).'" class="search-inline">';
                            echo '<input name="s" type="text" class="form-control" placeholder="'.esc_attr( $construz404placehol ).'">';
                            echo '<button type="submit"><i class="ri-search-line"></i></button>';
                        echo '</form>';
                        if( ! empty( $construz404btntext ) ){
                            echo '<a href="'.esc_url( home_url('/') ).'" class="btn">'.esc_html( $construz404btntext ).'</a>';
                        }
                    echo '</div>';
                echo '</div>';
            echo '</div>';
        echo '</div>';
    echo '</section>';

    //footer
    get_footer();
?>