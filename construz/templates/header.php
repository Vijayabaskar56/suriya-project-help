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

    if( class_exists( 'ReduxFramework' ) && defined('ELEMENTOR_VERSION') ) {
        if( is_page() || is_page_template('template-builder.php') ) {
            $construz_post_id = get_the_ID();

            // Get the page settings manager
            $construz_page_settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers( 'page' );

            // Get the settings model for current post
            $construz_page_settings_model = $construz_page_settings_manager->get_model( $construz_post_id );

            // Retrieve the color we added before
            $construz_header_style = $construz_page_settings_model->get_settings( 'construz_header_style' );
            $construz_header_builder_option = $construz_page_settings_model->get_settings( 'construz_header_builder_option' );

            if( $construz_header_style == 'header_builder'  ) {

                if( !empty( $construz_header_builder_option ) ) {
                    $construzheader = get_post( $construz_header_builder_option );
                    echo '<header class="header">';
                        echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $construzheader->ID );
                    echo '</header>';
                }
            } else {
                // global options
                $construz_header_builder_trigger = construz_opt('construz_header_options');
                if( $construz_header_builder_trigger == '2' ) {
                    echo '<header>';
                    $construz_global_header_select = get_post( construz_opt( 'construz_header_select_options' ) );
                    $header_post = get_post( $construz_global_header_select );
                    echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $header_post->ID );
                    echo '</header>';
                } else {
                    // wordpress Header
                    construz_global_header_option();
                }
            }
        } else {
            $construz_header_options = construz_opt('construz_header_options');
            if( $construz_header_options == '1' ) {
                construz_global_header_option();
            } else {
                $construz_header_select_options = construz_opt('construz_header_select_options');
                $construzheader = get_post( $construz_header_select_options );
                echo '<header class="header">';
                    echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $construzheader->ID );
                echo '</header>';
            }
        }
    } else {
        construz_global_header_option();
    }