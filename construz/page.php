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
    
    //header
    get_header();

    /**
    * 
    * Hook for Page Start Wrapper
    *
    * Hook construz_page_start_wrap
    *
    * @Hooked construz_page_start_wrap_cb 10
    *  
    */
    do_action( 'construz_page_start_wrap' );

    /**
    * 
    * Hook for Column Start Wrapper
    *
    * Hook construz_page_col_start_wrap
    *
    * @Hooked construz_page_col_start_wrap_cb 10
    *  
    */
    do_action( 'construz_page_col_start_wrap' );

    if( have_posts() ){
      while( have_posts() ){
        the_post();
        // Post Contant
        get_template_part( 'templates/content', 'page' );
      }
      // Reset Data
      wp_reset_postdata();
    }else{
      get_template_part( 'templates/content', 'none' );
    }

    /**
    * 
    * Hook for Column End Wrapper
    *
    * Hook construz_page_col_end_wrap
    *
    * @Hooked construz_page_col_end_wrap_cb 10
    *  
    */
    do_action( 'construz_page_col_end_wrap' );

    /**
    * 
    * Hook for Page Sidebar
    *
    * Hook construz_page_sidebar
    *
    * @Hooked construz_page_sidebar_cb 10
    *  
    */
    do_action( 'construz_page_sidebar' );

    /**
    * 
    * Hook for Page End Wrapper
    *
    * Hook construz_page_end_wrap
    *
    * @Hooked construz_page_end_wrap_cb 10
    *  
    */
    do_action( 'construz_page_end_wrap' );

    //footer
    get_footer();