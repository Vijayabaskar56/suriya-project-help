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

    construz_setPostViews( get_the_ID() );

    ?>
    <div <?php post_class(); ?> >
    <?php
        if( class_exists('ReduxFramework') ) {
            $construz_post_details_title_position = construz_opt('construz_post_details_title_position');
        } else {
            $construz_post_details_title_position = 'header';
        }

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

        // Blog Post Thumbnail
        do_action( 'construz_blog_post_thumb' );
        

        echo '<div class="blog-content">';

           
            // Blog Post Meta
            do_action( 'construz_blog_post_meta' );

            //title
            if( $construz_post_details_title_position != 'header' ) {
                echo '<h2 class="blog-title">'.wp_kses( get_the_title(), $allowhtml ).'</h2>';
            }

            // Blog COntent
            the_content();
            // Link Pages
            construz_link_pages();

        echo '</div>';



        $construz_post_tag = get_the_tags();

        if( class_exists('ReduxFramework') ) {
            $construz_post_details_share_options = construz_opt('construz_post_details_share_options');
        } else {
            $construz_post_details_share_options = false;
        }

        if( ! empty( $construz_post_tag ) || ( function_exists( 'construz_social_sharing_buttons' ) && $construz_post_details_share_options ) ){
            echo '<!-- Share Links Area -->';
            echo '<div class="share-links clearfix">';
                echo '<div class="row justify-content-between">';
                    if( function_exists( 'construz_social_sharing_buttons' ) && $construz_post_details_share_options ){
                        $construz_tag_col = "col-xl-auto";
                    }else{
                        $construz_tag_col = "col-md-auto";
                    }
                    if( is_array( $construz_post_tag ) && ! empty( $construz_post_tag ) ){
                        echo '<div class="'.esc_attr( $construz_tag_col ).'">';
                            echo '<div class="tagcloud">';
                                foreach( $construz_post_tag as $tags ){
                                    echo '<a href="'.esc_url( get_tag_link( $tags->term_id ) ).'">'.esc_html( $tags->name ).'</a>';
                                }
                            echo '</div>';
                        echo '</div>';
                    }
                    /**
                    *
                    * Hook for Blog Details Share Options
                    *
                    * Hook construz_blog_details_share_options
                    *
                    * @Hooked construz_blog_details_share_options_cb 10
                    *
                    */
                    do_action( 'construz_blog_details_share_options' );

                    echo '<!-- Share Links Area end -->';
                echo '</div>';
            echo '</div>';
        }

        /**
        *
        * Hook for Blog Details Author Bio
        *
        * Hook construz_blog_details_author_bio
        *
        * @Hooked construz_blog_details_author_bio_cb 10
        *
        */
        do_action( 'construz_blog_details_author_bio' );

    echo '</div>';

    /**
    *
    * Hook for Blog Details Post Navigation Options
    *
    * Hook construz_blog_details_post_navigation
    *
    * @Hooked construz_blog_details_post_navigation_cb 10
    *
    */
    // do_action( 'construz_blog_details_post_navigation' );

    /**
    *
    * Hook for Blog Details Comments
    *
    * Hook construz_blog_details_comments
    *
    * @Hooked construz_blog_details_comments_cb 10
    *
    */
    do_action( 'construz_blog_details_comments' );