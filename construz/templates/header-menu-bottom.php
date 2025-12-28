<?php
/**
 * @Packge     : Construz
 * @Version    : 1.0
 * @Author     : favdevs
 * @Author URI : https://www.favdevs.com/
 *
 */

    // Block direct access
    if( !defined( 'ABSPATH' ) ){
        exit();
    }

    if( defined( 'CMB2_LOADED' )  ){
        if( !empty( construz_meta('page_breadcrumb_area') ) ) {
            $construz_page_breadcrumb_area  = construz_meta('page_breadcrumb_area');
        } else {
            $construz_page_breadcrumb_area = '1';
        }
    }else{
        $construz_page_breadcrumb_area = '1';
    }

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
        'sub'       => array(),
        'sup'       => array(),
    );

    if(  is_page() || is_page_template( 'template-builder.php' )  ) {
        if( $construz_page_breadcrumb_area == '1' ) {
            echo '<!-- Page title -->';
            echo '<div class="breadcumb-wrapper default-breadcrumb">';
                echo '<div class="container z-index-common">';
                    echo '<div class="breadcumb-content">';
                        echo '<div class="row justify-content-center">';
                            echo '<div class="col-lg-6">';
                                if( defined('CMB2_LOADED') || class_exists('ReduxFramework') ) {
                                    if( construz_meta('page_breadcrumb_settings') == 'page' ) {
                                        $construz_page_title_switcher = construz_meta('page_title');
                                    } elseif( construz_opt('construz_page_title_switcher') == true ) {
                                        $construz_page_title_switcher = construz_opt('construz_page_title_switcher');
                                    } else {
                                        $construz_page_title_switcher = '1';
                                    }
                                } else {
                                    $construz_page_title_switcher = '1';
                                }
                    
                                if( $construz_page_title_switcher == '1' ){
                                    if( class_exists( 'ReduxFramework' ) ){
                                        $construz_page_title_tag = construz_opt('construz_page_title_tag');
                                    } else {
                                        $construz_page_title_tag = 'h1';
                                    }
                    
                                    if( defined( 'CMB2_LOADED' ) ){
                                        if( !empty( construz_meta('page_title_settings') ) ) {
                                            $construz_custom_title = construz_meta('page_title_settings');
                                        } else {
                                            $construz_custom_title = 'default';
                                        }
                                    } else {
                                        $construz_custom_title = 'default';
                                    }
                    
                                    if( $construz_custom_title == 'default' ) {
                                        echo construz_heading_tag(
                                            array(
                                                "tag"   => esc_attr( $construz_page_title_tag ),
                                                "text"  => esc_html( get_the_title() ),
                                                'class' => 'breadcumb-title'
                                            )
                                        );
                                    } else {
                                        echo construz_heading_tag(
                                            array(
                                                "tag"   => esc_attr( $construz_page_title_tag ),
                                                "text"  => esc_html( construz_meta('custom_page_title') ),
                                                'class' => 'breadcumb-title'
                                            )
                                        );
                                    }
                                }
                            echo '</div>';
                    
                            echo '<div class="col-12">';
                                if( defined('CMB2_LOADED') || class_exists('ReduxFramework') ) {
                                    if( construz_meta('page_breadcrumb_settings') == 'page' ) {
                                        $construz_breadcrumb_switcher = construz_meta('page_breadcrumb_trigger');
                                    } else {
                                        $construz_breadcrumb_switcher = construz_opt('construz_enable_breadcrumb');
                                    }
                                } else {
                                    $construz_breadcrumb_switcher = '1';
                                }
                    
                                if( $construz_breadcrumb_switcher == '1' && (is_page() || is_page_template('template-builder.php')) ) {
                                    construz_breadcrumbs(
                                        array(
                                            'breadcrumbs_classes' => 'nav',
                                        )
                                    );
                                }
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';            
                echo '</div>';
            echo '</div>';
            echo '<!-- End of Page title -->';
        }
    } else {
        echo '<!-- Page title -->';
        echo '<div class="breadcumb-wrapper default-breadcrumb">';
            echo '<div class="container z-index-common">';
                echo '<div class="breadcumb-content">';
                    echo '<div class="row justify-content-center">';
                        echo '<div class="col-lg-6">';
                            if( class_exists( 'ReduxFramework' )  ){
                                $construz_page_title_switcher  = construz_opt('construz_page_title_switcher');
                            }else{
                                $construz_page_title_switcher = '1';
                            }

                            if( $construz_page_title_switcher ){
                                if( class_exists( 'ReduxFramework' ) ){
                                    $construz_page_title_tag    = construz_opt('construz_page_title_tag');
                                }else{
                                    $construz_page_title_tag    = 'h1';
                                }
                                if ( is_archive() ){
                                    echo construz_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $construz_page_title_tag ),
                                            "text"  => wp_kses( get_the_archive_title(), $allowhtml ),
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }elseif ( is_home() ){
                                    $construz_blog_page_title_setting = construz_opt('construz_blog_page_title_setting');
                                    $construz_blog_page_title_switcher = construz_opt('construz_blog_page_title_switcher');
                                    $construz_blog_page_custom_title = construz_opt('construz_blog_page_custom_title');
                                    if( class_exists('ReduxFramework') ){
                                        if( $construz_blog_page_title_switcher ){
                                            echo construz_heading_tag(
                                                array(
                                                    "tag"   => esc_attr( $construz_page_title_tag ),
                                                    "text"  => !empty( $construz_blog_page_custom_title ) && $construz_blog_page_title_setting == 'custom' ? esc_html( $construz_blog_page_custom_title) : esc_html__( 'Blog', 'construz' ),
                                                    'class' => 'breadcumb-title'
                                                )
                                            );
                                        }
                                    }else{
                                        echo construz_heading_tag(
                                            array(
                                                "tag"   => "h1",
                                                "text"  => esc_html__( 'Blog', 'construz' ),
                                                'class' => 'breadcumb-title',
                                            )
                                        );
                                    }
                                }elseif( is_search() ){
                                    echo construz_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $construz_page_title_tag ),
                                            "text"  => esc_html__( 'Search Result', 'construz' ),
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }elseif( is_404() ){
                                    echo construz_heading_tag(
                                        array(
                                            "tag"   => esc_attr( $construz_page_title_tag ),
                                            "text"  => esc_html__( '404 PAGE', 'construz' ),
                                            'class' => 'breadcumb-title'
                                        )
                                    );
                                }elseif( is_singular( 'construz_class' ) ){
                                    echo construz_heading_tag(
                                        array(
                                            "tag"   => "h1",
                                            "text"  => esc_html__( 'Class Details', 'construz' ),
                                            'class' => 'breadcumb-title',
                                        )
                                    );
                                }elseif( is_singular( 'construz_event' ) ){
                                    echo construz_heading_tag(
                                        array(
                                            "tag"   => "h1",
                                            "text"  => esc_html__( 'Event Details', 'construz' ),
                                            'class' => 'breadcumb-title',
                                        )
                                    );
                                }elseif( is_singular( 'construz_teacher' ) ){
                                    echo construz_heading_tag(
                                        array(
                                            "tag"   => "h1",
                                            "text"  => esc_html__( 'Teacher Details', 'construz' ),
                                            'class' => 'breadcumb-title',
                                        )
                                    );
                                }else{
                                    $posttitle_position  = construz_opt('construz_post_details_title_position');
                                    $postTitlePos = false;
                                    if( is_single() ){
                                        if( class_exists( 'ReduxFramework' ) ){
                                            if( $posttitle_position && $posttitle_position != 'header' ){
                                                $postTitlePos = true;
                                            }
                                        }else{
                                            $postTitlePos = false;
                                        }
                                    }
                                    if( $postTitlePos != true ){
                                        echo construz_heading_tag(
                                            array(
                                                "tag"   => esc_attr( $construz_page_title_tag ),
                                                "text"  => wp_kses( get_the_title( ), $allowhtml ),
                                                'class' => 'breadcumb-title'
                                            )
                                        );
                                    } else {
                                        if( class_exists( 'ReduxFramework' ) ){
                                            $construz_post_details_custom_title  = construz_opt('construz_post_details_custom_title');
                                        }else{
                                            $construz_post_details_custom_title = __( 'Blog Details','construz' );
                                        }

                                        if( !empty( $construz_post_details_custom_title ) ) {
                                            echo construz_heading_tag(
                                                array(
                                                    "tag"   => esc_attr( $construz_page_title_tag ),
                                                    "text"  => wp_kses( $construz_post_details_custom_title, $allowhtml ),
                                                    'class' => 'breadcumb-title'
                                                )
                                            );
                                        }
                                    }
                                }
                            }
                        echo '</div>';

                        echo '<div class="col-12">';
                            if( class_exists('ReduxFramework') ) {
                                $construz_breadcrumb_switcher = construz_opt( 'construz_enable_breadcrumb' );
                            } else {
                                $construz_breadcrumb_switcher = '1';
                            }
                            if( $construz_breadcrumb_switcher == '1' ) {
                                construz_breadcrumbs(
                                    array(
                                        'breadcrumbs_classes' => 'nav',
                                    )
                                );
                            }
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';
        echo '</div>';
        echo '<!-- End of Page title -->';
    }