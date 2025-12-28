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
    exit;
}

function construz_widgets_init() {

    if( class_exists('ReduxFramework') ) {
        $construz_sidebar_widget_title_heading_tag = construz_opt('construz_sidebar_widget_title_heading_tag');
    } else {
        $construz_sidebar_widget_title_heading_tag = 'h3';
    }

    //sidebar widgets register
    register_sidebar( array(
        'name'          => esc_html__( 'Blog Sidebar', 'construz' ),
        'id'            => 'construz-blog-sidebar',
        'description'   => esc_html__( 'Add Blog Sidebar Widgets Here.', 'construz' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<'.esc_attr($construz_sidebar_widget_title_heading_tag).' class="widget_title">',
        'after_title'   => '</'.esc_attr($construz_sidebar_widget_title_heading_tag).'>',
    ) );

    // page sidebar widgets register
    register_sidebar( array(
        'name'          => esc_html__( 'Page Sidebar', 'construz' ),
        'id'            => 'construz-page-sidebar',
        'description'   => esc_html__( 'Add Page Sidebar Widgets Here.', 'construz' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget_title">',
        'after_title'   => '</h3>',
    ) );

}

add_action( 'widgets_init', 'construz_widgets_init' );