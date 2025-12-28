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


    // preloader hook function
    if( ! function_exists( 'construz_preloader_wrap_cb' ) ) {
        function construz_preloader_wrap_cb() {
            $preloader_display              =  construz_opt('construz_display_preloader');

            if( class_exists('ReduxFramework') ){
                if( $preloader_display ){
                    echo '<div class="preloader">';
                        echo '<button class="btn preloaderCls">'.esc_html__( 'Cancel Preloader', 'construz' ).'</button>';
                        echo '<div class="preloader-inner">';
                            echo '<span class="loader"></span>';
                        echo '</div>';
                    echo '</div>';
                }
            }else{
                echo '<div class="preloader">';
                    echo '<button class="btn preloaderCls">'.esc_html__( 'Cancel Preloader', 'construz' ).'</button>';
                    echo '<div class="preloader-inner">';
                        echo '<span class="loader"></span>';
                    echo '</div>';
                echo '</div>';
            }
        }
    }

    // Header Hook function
    if( !function_exists('construz_header_cb') ) {
        function construz_header_cb( ) {
            get_template_part('templates/header');
            get_template_part('templates/header-menu-bottom');
        }
    }

    // back top top hook function
    if( ! function_exists( 'construz_back_to_top_cb' ) ) {
        function construz_back_to_top_cb( ) {
            $backtotop_trigger = construz_opt('construz_display_bcktotop');
            $custom_bcktotop   = construz_opt('construz_custom_bcktotop');
            if( class_exists( 'ReduxFramework' ) ) {
                if( $backtotop_trigger ) {
                    if( $custom_bcktotop ) {
                        echo '<!-- Back to Top Button -->';
                        echo '<div class="scroll-top">';
                            echo '<svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                                    <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;"></path>
                                  </svg>';
                        echo '</div>';
                        echo '<!-- End of Back to Top Button -->';
                    } else {
                        echo '<!-- Back to Top Button -->';
                        echo '<div class="scroll-top">';
                            echo '<svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                                    <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;"></path>
                                  </svg>';
                        echo '</div>';
                        echo '<!-- End of Back to Top Button -->';
                    }
                }
            }

        }
    }

    // Blog Start Wrapper Function
    if( !function_exists('construz_blog_start_wrap_cb') ) {
        function construz_blog_start_wrap_cb() {
            echo '<section class="blog-area space-top space-extra-bottom arrow-wrap">';
                echo '<div class="container">';
                    if( is_active_sidebar( 'construz-blog-sidebar' ) ){
                        $construz_gutter_class = 'gx-60';
                    }else{
                        $construz_gutter_class = '';
                    }
                    echo '<div class="row '.esc_attr( $construz_gutter_class ).'">';
        }
    }

    // Blog End Wrapper Function
    if( !function_exists('construz_blog_end_wrap_cb') ) {
        function construz_blog_end_wrap_cb() {
                    echo '</div>';
                echo '</div>';
            echo '</section>';
        }
    }

    // Blog Column Start Wrapper Function
    if( !function_exists('construz_blog_col_start_wrap_cb') ) {
        function construz_blog_col_start_wrap_cb() {
            if( class_exists('ReduxFramework') ) {
                $construz_blog_sidebar = construz_opt('construz_blog_sidebar');
                if( $construz_blog_sidebar == '2' && is_active_sidebar('construz-blog-sidebar') ) {
                    echo '<div class="col-xxl-8 col-lg-7 order-lg-last">';
                } elseif( $construz_blog_sidebar == '3' && is_active_sidebar('construz-blog-sidebar') ) {
                    echo '<div class="col-xxl-8 col-lg-7">';
                } else {
                    echo '<div class="col-xxl-12">';
                }

            } else {
                if( is_active_sidebar('construz-blog-sidebar') ) {
                    echo '<div class="col-xxl-8 col-lg-7">';
                } else {
                    echo '<div class="col-xxl-12">';
                }
            }
        }
    }
    // Blog Column End Wrapper Function
    if( !function_exists('construz_blog_col_end_wrap_cb') ) {
        function construz_blog_col_end_wrap_cb() {
            echo '</div>';
        }
    }

    // Blog Sidebar
    if( !function_exists('construz_blog_sidebar_cb') ) {
        function construz_blog_sidebar_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $construz_blog_sidebar = construz_opt('construz_blog_sidebar');
            } else {
                $construz_blog_sidebar = 2;
            }
            if( $construz_blog_sidebar != 1 && is_active_sidebar('construz-blog-sidebar') ) {
                // Sidebar
                get_sidebar();
            }
        }
    }


    if( !function_exists('construz_blog_details_sidebar_cb') ) {
        function construz_blog_details_sidebar_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $construz_blog_single_sidebar = construz_opt('construz_blog_single_sidebar');
            } else {
                $construz_blog_single_sidebar = 4;
            }
            if( $construz_blog_single_sidebar != 1 ) {
                // Sidebar
                get_sidebar();
            }

        }
    }

    // Blog Pagination Function
    if( !function_exists('construz_blog_pagination_cb') ) {
        function construz_blog_pagination_cb( ) {
            get_template_part('templates/pagination');
        }
    }

    // Blog Content Function
    if( !function_exists('construz_blog_content_cb') ) {
        function construz_blog_content_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $construz_blog_grid = construz_opt('construz_blog_grid');
            } else {
                $construz_blog_grid = '1';
            }

            if( $construz_blog_grid == '1' ) {
                $construz_blog_grid_class = 'col-lg-12';
            } elseif( $construz_blog_grid == '2' ) {
                $construz_blog_grid_class = 'col-sm-6';
            } else {
                $construz_blog_grid_class = 'col-lg-4 col-sm-6';
            }

            echo '<div class="row">';
                if( have_posts() ) {
                    while( have_posts() ) {
                        the_post();
                        echo '<div class="'.esc_attr($construz_blog_grid_class).'">';
                            get_template_part('templates/content',get_post_format());
                        echo '</div>';
                    }
                    wp_reset_postdata();
                } else{
                    get_template_part('templates/content','none');
                }
            echo '</div>';
        }
    }

    // footer content Function
    if( !function_exists('construz_footer_content_cb') ) {
        function construz_footer_content_cb( ) {

            if( class_exists('ReduxFramework') && did_action( 'elementor/loaded' )  ){
                if( is_page() || is_page_template('template-builder.php') ) {
                    $post_id = get_the_ID();

                    // Get the page settings manager
                    $page_settings_manager = \Elementor\Core\Settings\Manager::get_settings_managers( 'page' );

                    // Get the settings model for current post
                    $page_settings_model = $page_settings_manager->get_model( $post_id );

                    // Retrieve the Footer Style
                    $footer_settings = $page_settings_model->get_settings( 'construz_footer_style' );

                    // Footer Local
                    $footer_local = $page_settings_model->get_settings( 'construz_footer_builder_option' );

                    // Footer Enable Disable
                    $footer_enable_disable = $page_settings_model->get_settings( 'construz_footer_choice' );

                    if( $footer_enable_disable == 'yes' ){
                        if( $footer_settings == 'footer_builder' ) {
                            // local options
                            $construz_local_footer = get_post( $footer_local );
                            echo '<footer>';
                            echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $construz_local_footer->ID );
                            echo '</footer>';
                        } else {
                            // global options
                            $construz_footer_builder_trigger = construz_opt('construz_footer_builder_trigger');
                            if( $construz_footer_builder_trigger == 'footer_builder' ) {
                                echo '<footer>';
                                $construz_global_footer_select = get_post( construz_opt( 'construz_footer_builder_select' ) );
                                $footer_post = get_post( $construz_global_footer_select );
                                echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $footer_post->ID );
                                echo '</footer>';
                            } else {
                                // wordpress widgets
                                construz_footer_global_option();
                            }
                        }
                    }
                } else {
                    // global options
                    $construz_footer_builder_trigger = construz_opt('construz_footer_builder_trigger');
                    if( $construz_footer_builder_trigger == 'footer_builder' ) {
                        echo '<footer>';
                        $construz_global_footer_select = get_post( construz_opt( 'construz_footer_builder_select' ) );
                        $footer_post = get_post( $construz_global_footer_select );
                        echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display( $footer_post->ID );
                        echo '</footer>';
                    } else {
                        // wordpress widgets
                        construz_footer_global_option();
                    }
                }
            } else {
                echo '<div class="footer-copyright text-center bg-black py-3 link-inherit z-index-common">';
                    echo '<div class="container">';
                    $allowhtml = array(
                        'p'         => array(
                            'class'     => array()
                        ),
                        'span'      => array(),
                        'a'         => array(
                            'href'      => array(),
                            'title'     => array(),
                            'class'     => array(),
                        ),
                        'br'        => array(),
                        'em'        => array(),
                        'strong'    => array(),
                        'b'         => array(),
                    );
                    if ( ! empty( construz_opt( 'construz_copyright_text' ) ) ) {
                        echo '<p class="copyright-text mb-0 text-white">' . wp_kses( construz_opt( 'construz_copyright_text' ), $allowhtml ) . '</p>';
                    } else {
                        echo '<p class="copyright-text mb-0 text-white">' . sprintf( 'Copyright <i class="fas fa-copyright"></i> %s <a href="%s">%s</a> All Rights Reserved by <a href="%s">%s</a>', date('Y'), esc_url('#'), __( 'Construz.', 'construz' ), esc_url('#'), __( 'Favdevs', 'construz' ) ) . '</p>';
                    }                    
                    echo '</div>';
                echo '</div>';
            }

        }
    }

    // blog details wrapper start hook function
    if( !function_exists('construz_blog_details_wrapper_start_cb') ) {
        function construz_blog_details_wrapper_start_cb( ) {
            echo '<section class="blog-area blog-details space-top space-extra-bottom">';
                echo '<div class="container">';
                    if( is_active_sidebar( 'construz-blog-sidebar' ) ){
                        $construz_gutter_class = 'gx-60';
                    }else{
                        $construz_gutter_class = '';
                    }
                    echo '<div class="row '.esc_attr( $construz_gutter_class ).'">';
        }
    }

    // blog details column wrapper start hook function
    if( !function_exists('construz_blog_details_col_start_cb') ) {
        function construz_blog_details_col_start_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $construz_blog_single_sidebar = construz_opt('construz_blog_single_sidebar');
                if( $construz_blog_single_sidebar == '2' && is_active_sidebar('construz-blog-sidebar') ) {
                    echo '<div class="col-xxl-8 col-lg-7 order-last">';
                } elseif( $construz_blog_single_sidebar == '3' && is_active_sidebar('construz-blog-sidebar') ) {
                    echo '<div class="col-xxl-8 col-lg-7">';
                } else {
                    echo '<div class="col-xxl-12">';
                }

            } else {
                if( is_active_sidebar('construz-blog-sidebar') ) {
                    echo '<div class="col-xxl-8 col-lg-7">';
                } else {
                    echo '<div class="col-xxl-12">';
                }
            }
        }
    }

    // blog details post meta hook function
    if( !function_exists('construz_blog_post_meta_cb') ) {
        function construz_blog_post_meta_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $construz_display_post_author    =  construz_opt('construz_display_post_author');
                $construz_display_post_category   =  construz_opt('construz_display_post_category');
                $construz_display_post_comment   =  construz_opt('construz_display_post_comment');
                $construz_display_post_views   =  construz_opt('construz_display_post_views');

            } else {
                $construz_display_post_author    = '1';
                $construz_display_post_category   = '1';
                $construz_display_post_comment   = '1';
                $construz_display_post_views   = '1';
            }

            echo '<!-- Blog Meta -->';
            echo '<div class="blog-meta">';
                if( $construz_display_post_author ){
                    echo construz_anchor_tag( array(
                        "text"  => wp_kses_post( 'BY '.ucwords( get_the_author() ) ),
                        "url"   => esc_url( get_author_posts_url( get_the_author_meta('ID') ) )
                    ) );
                }

                if( $construz_display_post_views ){
                    echo '<a href="' . esc_url( get_permalink() ) . '">';
                        echo esc_html( construz_get_post_views(get_the_ID()) );
                    echo '</a>';
                }                                

                if( $construz_display_post_category ){
                    $categories = get_the_category();
                    if ( ! empty( $categories ) ) {
                        echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a>';
                    }
                }

                if( $construz_display_post_comment ){
                    if( get_comments_number() == 1 ){
                        $comment_text = __( ' Comment', 'construz' );
                    }else{
                        $comment_text = __( ' Comments', 'construz' );
                    }
                    echo '<a href="'.esc_url( get_comments_link( get_the_ID() ) ).'">'.esc_html( get_comments_number() ).''.$comment_text.'</a>';
                }

                

            echo '</div>';

        }
    }

    // blog details share options hook function
    if( !function_exists('construz_blog_details_share_options_cb') ) {
        function construz_blog_details_share_options_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $construz_post_details_share_options = construz_opt('construz_post_details_share_options');
            } else {
                $construz_post_details_share_options = false;
            }
            if( function_exists( 'construz_social_sharing_buttons' ) && $construz_post_details_share_options ) {
                echo '<div class="col-xl-auto text-xl-end">';
                    echo '<ul class="social-links">';
                        echo construz_social_sharing_buttons();
                    echo '</ul>';
                    echo '<!-- End Social Share -->';
                echo '</div>';
            }
        }
    }

    // blog details post navigation hook function
    if( !function_exists('construz_blog_details_post_navigation_cb') ) {
        function construz_blog_details_post_navigation_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $construz_post_details_post_navigation = construz_opt('construz_post_details_post_navigation');
            } else {
                $construz_post_details_post_navigation = true;
            }

            $prevpost = get_previous_post();
            $nextpost = get_next_post();

            if( $construz_post_details_post_navigation && ! empty( $prevpost ) || !empty( $nextpost ) ) {
                echo '<!-- Post Navigation -->';
                echo '<div class="post-pagination">';
                    echo '<div class="row justify-content-between align-items-center">';
                        echo '<div class="col-6">';
                        if( ! empty( $prevpost ) ) {
                            echo '<!-- Nav Previous -->';
                            
                            echo '<div class="post-pagi-box prev">';
                                echo '<a href="'.esc_url( get_permalink( $prevpost->ID ) ).'">';
                                    echo  '<i class="fas fa-angle-double-left"></i>';
                                    echo esc_html__( 'Previous Post', 'construz' );
                                echo '</a>';
                            echo '</div>';
                        }
                        echo '</div>';
                        echo '<!-- End Nav Previous -->';
                        
                        echo '<div class="col-6">';
                        if( !empty( $nextpost ) ) {
                                echo '<div class="post-pagi-box next">';
                                    echo '<a href="'.esc_url( get_permalink( $nextpost->ID ) ).'">';
                                        echo  '<i class="fas fa-angle-double-right"></i>';
                                        echo esc_html__( 'Next Post', 'construz' );
                                    echo '</a>';
                                echo '</div>';
                            }
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
                echo '<!-- End Post Navigation -->';
            }
        }
    }
    // blog details author bio hook function
    if( !function_exists('construz_blog_details_author_bio_cb') ) {
        function construz_blog_details_author_bio_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $postauthorbox =  construz_opt( 'construz_post_details_author_desc_trigger' );
            } else {
                $postauthorbox = '1';
            }
            if( !empty( get_the_author_meta('description')  ) && $postauthorbox == '1' ) {
                echo '<!-- Post Author -->';
                echo '<div class="blog-author bg-smoke">';
                    echo '<!-- Author Thumb -->';
                    echo '<div class="auhtor-img">';
                        echo construz_img_tag( array(
                            "url"   => esc_url( get_avatar_url( get_the_author_meta('ID'), array(
                            "size"  => 160
                            ) ) ),
                        ) );
                    echo '</div>';
                    echo '<!-- End of Author Thumb -->';
                    echo '<div class="media-body">';
                        echo construz_heading_tag( array(
                            "tag"   => "h3",
                            "text"  => construz_anchor_tag( array(
                                "text"  => esc_html( ucwords( get_the_author() ) ),
                                "url"   => esc_url( get_author_posts_url( get_the_author_meta('ID') ) ),
                            ) ),
                            'class' => 'author-name',
                        ) );

                        // designation 
                        echo '<span class="author-desig">';
                            echo esc_html__( 'CEO of Construz', 'construz' );
                        echo '</span>';

                        
                        if( ! empty( get_the_author_meta('description') ) ) {
                            echo '<p class="author-text">';
                                echo esc_html( get_the_author_meta('description') );
                            echo '</p>';
                        };
                        if( function_exists( 'construz_social_icon' ) ){
                            construz_social_icon();
                        }
                    echo '</div>';
                echo '</div>';
                echo '<!-- End of Post Author -->';
            }

        }
    }

    // Blog Details Comments hook function
    if( !function_exists('construz_blog_details_comments_cb') ) {
        function construz_blog_details_comments_cb( ) {
            if ( ! comments_open() ) {
                echo '<div class="blog-comment-area">';
                    echo construz_heading_tag( array(
                        "tag"   => "h3",
                        "text"  => esc_html__( 'Comments are closed', 'construz' ),
                        "class" => "inner-title"
                    ) );
                echo '</div>';
            }

            // comment template.
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }
        }
    }

    // Blog Details Column end hook function
    if( !function_exists('construz_blog_details_col_end_cb') ) {
        function construz_blog_details_col_end_cb( ) {
            echo '</div>';
        }
    }

    // Blog Details Wrapper end hook function
    if( !function_exists('construz_blog_details_wrapper_end_cb') ) {
        function construz_blog_details_wrapper_end_cb( ) {
                    echo '</div>';
                echo '</div>';
            echo '</section>';
        }
    }

    // page start wrapper hook function
    if( !function_exists('construz_page_start_wrap_cb') ) {
        function construz_page_start_wrap_cb( ) {
            if( is_page( 'cart' ) ){
                $section_class = "vs-cart-wrapper space-top space-extra-bottom";
            }elseif( is_page( 'checkout' ) ){
                $section_class = "vs-checkout-wrapper space-top space-extra-bottom";
            }else{
                $section_class = "space-top space-extra-bottom";
            }
            echo '<section class="'.esc_attr( $section_class ).'">';
                echo '<div class="container">';
                    echo '<div class="row">';
        }
    }

    // page wrapper end hook function
    if( !function_exists('construz_page_end_wrap_cb') ) {
        function construz_page_end_wrap_cb( ) {
                    echo '</div>';
                echo '</div>';
            echo '</section>';
        }
    }

    // page column wrapper start hook function
    if( !function_exists('construz_page_col_start_wrap_cb') ) {
        function construz_page_col_start_wrap_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $construz_page_sidebar = construz_opt('construz_page_sidebar');
            }else {
                $construz_page_sidebar = '1';
            }
            if( $construz_page_sidebar == '2' && is_active_sidebar('construz-page-sidebar') ) {
                echo '<div class="col-lg-8 order-last">';
            } elseif( $construz_page_sidebar == '3' && is_active_sidebar('construz-page-sidebar') ) {
                echo '<div class="col-lg-8">';
            } else {
                echo '<div class="col-lg-12">';
            }

        }
    }

    // page column wrapper end hook function
    if( !function_exists('construz_page_col_end_wrap_cb') ) {
        function construz_page_col_end_wrap_cb( ) {
            echo '</div>';
        }
    }

    // page sidebar hook function
    if( !function_exists('construz_page_sidebar_cb') ) {
        function construz_page_sidebar_cb( ) {
            if( class_exists('ReduxFramework') ) {
                $construz_page_sidebar = construz_opt('construz_page_sidebar');
            }else {
                $construz_page_sidebar = '1';
            }

            if( class_exists('ReduxFramework') ) {
                $construz_page_layoutopt = construz_opt('construz_page_layoutopt');
            }else {
                $construz_page_layoutopt = '3';
            }

            if( $construz_page_layoutopt == '1' && $construz_page_sidebar != 1 ) {
                get_sidebar('page');
            } elseif( $construz_page_layoutopt == '2' && $construz_page_sidebar != 1 ) {
                get_sidebar();
            }
        }
    }

    // page content hook function
    if( !function_exists('construz_page_content_cb') ) {
        function construz_page_content_cb( ) {
            echo '<div class="page--content clearfix">';

                the_content();

                // Link Pages
                construz_link_pages();

            echo '</div>';
            // comment template.
            if ( comments_open() || get_comments_number() ) {
                comments_template();
            }

        }
    }
    if( !function_exists('construz_blog_post_thumb_cb') ) {
        function construz_blog_post_thumb_cb( ) {
            if( get_post_format() ) {
                $format = get_post_format();
            }else{
                $format = 'standard';
            }

            $construz_post_slider_thumbnail = construz_meta( 'post_format_slider' );

            if( !empty( $construz_post_slider_thumbnail ) ){
                    echo '<div class="blog-img vs-carousel" data-arrows="true" data-slide-show="1" data-fade="true">';
                        foreach( $construz_post_slider_thumbnail as $single_image ){
                            if( ! is_single() ){
                                echo '<a href="'.esc_url( get_permalink() ).'" class="post-thumbnail">';
                            }
                            echo construz_img_tag( array(
                                'url'   => esc_url( $single_image )
                            ) );
                            if( ! is_single() ){
                                echo '</a>';
                            }
                        }
                    echo '</div>';
            }elseif( has_post_thumbnail() && $format == 'standard' ) {
                echo '<!-- Post Thumbnail -->';
                echo '<div class="blog-img">';
                    the_post_thumbnail();

                    // Post Date start
                    if( class_exists('ReduxFramework') ) {
                        $construz_display_post_date      =  construz_opt('construz_display_post_date');
        
                    } else {
                        $construz_display_post_date      = '1';
                    }
                    if( $construz_display_post_date ){
                        echo '<div class="blog-date">';
                            echo '<a href="'.esc_url( get_permalink() ).'"><span>' . esc_html( get_the_date('d') ) . '</span>' . esc_html( strtoupper( get_the_date('M') ) ) . '</a>';
                            echo '<div class="year">' . esc_html( get_the_date('Y') ) . '</div>';
                        echo '</div>';
                    }
                    // Post Date end
                   
                echo '</div>';
                echo '<!-- End Post Thumbnail -->';
            }elseif( $format == 'video' ){
                if( has_post_thumbnail() && !empty ( construz_meta( 'post_format_video' ) ) ){
                    echo '<div class="blog-video blog-img">';
                        the_post_thumbnail();

                        // Post Date start
                        if( class_exists('ReduxFramework') ) {
                            $construz_display_post_date      =  construz_opt('construz_display_post_date');
            
                        } else {
                            $construz_display_post_date      = '1';
                        }
                        if( $construz_display_post_date ){
                            echo '<div class="blog-date">';
                                echo '<a href="'.esc_url( get_permalink() ).'"><span>' . esc_html( get_the_date('d') ) . '</span>' . esc_html( strtoupper( get_the_date('M') ) ) . '</a>';
                                echo '<div class="year">' . esc_html( get_the_date('Y') ) . '</div>';
                            echo '</div>';
                        }
                        // Post Date end

                        echo '<a href="'.esc_url( construz_meta( 'post_format_video' ) ).'" class="play-btn popup-video">';
                          echo '<i class="fas fa-play"></i>';
                        echo '</a>';
                       
                    echo '</div>';
                }elseif( ! has_post_thumbnail() && ! is_single() ){
                    echo '<div class="blog-video">';
                        if( ! is_single() ){
                            echo '<a href="'.esc_url( get_permalink() ).'" class="post-thumbnail">';
                        }
                            echo construz_embedded_media( array( 'video', 'iframe' ) );
                        if( ! is_single() ){
                            echo '</a>';
                        }
                       
                    echo '</div>';
                }
            }elseif( $format == 'audio' ){
                $construz_audio = construz_meta( 'post_format_audio' );
                if( !empty( $construz_audio ) ){
                    echo '<div class="blog-audio blog-image">';
                            echo wp_oembed_get( $construz_audio );
                           
                    echo '</div>';
                }elseif( !is_single() ){
                    echo '<div class="blog-audio blog-image">';
                            echo construz_embedded_media( array( 'audio', 'iframe' ) );
                           
                    echo '</div>';
                }
            }

        }
    }

    if( !function_exists( 'construz_blog_post_content_cb' ) ) {
        function construz_blog_post_content_cb( ) {
            $allowhtml = array(
                'p'         => array(
                    'class'     => array()
                ),
                'span'      => array(),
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
            echo '<!-- blog-content -->';

            echo '<div class="blog-content">';

                // Blog Post Meta
                do_action( 'construz_blog_post_meta' );

                if( ! is_single() ){
                    echo '<!-- Post Title -->';
                    echo '<h2 class="blog-title"><a href="'.esc_url( get_permalink() ).'">'.wp_kses( get_the_title(), $allowhtml ).'</a></h2>';
                    echo '<!-- End Post Title -->';
                }

                // Excerpt And Read More Button
                do_action( 'construz_blog_postexcerpt_read_content' );

            echo '</div>';
            echo '<!-- End Post Content -->';
        }
    }

    if( ! function_exists( 'construz_blog_postexcerpt_read_content_cb') ) {
        function construz_blog_postexcerpt_read_content_cb( ) {
            if( class_exists( 'ReduxFramework' ) ) {
                $construz_excerpt_length = construz_opt('construz_blog_postExcerpt');
            } else {
                $construz_excerpt_length = '24';
            }
            $allowhtml = array(
                'p'         => array(
                    'class'     => array()
                ),
                'span'      => array(),
                'a'         => array(
                    'href'      => array(),
                    'title'     => array()
                ),
                'br'        => array(),
                'em'        => array(),
                'strong'    => array(),
                'b'         => array(),
            );

            if( class_exists( 'ReduxFramework' ) ) {
                $construz_blog_admin = construz_opt( 'construz_blog_post_author' );
                $construz_blog_readmore_setting_val = construz_opt('construz_blog_readmore_setting');
                if( $construz_blog_readmore_setting_val == 'custom' ) {
                    $construz_blog_readmore_setting = construz_opt('construz_blog_custom_readmore');
                } else {
                    $construz_blog_readmore_setting = __( 'Read More', 'construz' );
                }
            } else {
                $construz_blog_readmore_setting = __( 'Read More', 'construz' );
                $construz_blog_admin = true;
            }

            echo '<!-- Post Summary -->';
                echo construz_paragraph_tag( array(
                    "text"  => wp_kses( wp_trim_words( get_the_excerpt(), $construz_excerpt_length, '' ), $allowhtml ),
                    "class" => 'blog-text',
                ) );
            echo '<!-- End Post Summary -->';

            if( $construz_blog_admin || !empty( $construz_blog_readmore_setting ) ){
                if( !empty( $construz_blog_readmore_setting ) ){
                    echo '<!-- Button -->';
                        echo '<a href="'.esc_url( get_permalink() ).'" class="btn">'.esc_html( $construz_blog_readmore_setting ).'</a>';
                    echo '<!-- End Button -->';
                }
            }
        }
    }