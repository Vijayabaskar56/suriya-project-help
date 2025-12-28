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

if( class_exists( 'ReduxFramework' )){
    $construz_blog_style = construz_opt('construz_blog_style');

    if('blog_style_one' == $construz_blog_style ){
        get_template_part( 'templates/blog-style-one' );
    }elseif('blog_style_two' == $construz_blog_style ){
        get_template_part( 'templates/blog-style-two' );
    }
}else{
    get_template_part( 'templates/blog-style-one' );
}