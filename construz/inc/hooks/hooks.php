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

	/**
	* Hook for preloader
	*/
	add_action( 'construz_preloader_wrap', 'construz_preloader_wrap_cb', 10 );

	/**
	* Hook for offcanvas cart
	*/
	add_action( 'construz_main_wrapper_start', 'construz_main_wrapper_start_cb', 10 );

	/**
	* Hook for Header
	*/
	add_action( 'construz_header', 'construz_header_cb', 10 );

	/**
	* Hook for Blog Start Wrapper
	*/
	add_action( 'construz_blog_start_wrap', 'construz_blog_start_wrap_cb', 10 );

	/**
	* Hook for Blog Column Start Wrapper
	*/
    add_action( 'construz_blog_col_start_wrap', 'construz_blog_col_start_wrap_cb', 10 );

	/**
	* Hook for Service Column Start Wrapper
	*/
    add_action( 'construz_service_col_start_wrap', 'construz_service_col_start_wrap_cb', 10 );

	/**
	* Hook for Blog Column End Wrapper
	*/
    add_action( 'construz_blog_col_end_wrap', 'construz_blog_col_end_wrap_cb', 10 );

	/**
	* Hook for Blog Column End Wrapper
	*/
    add_action( 'construz_blog_end_wrap', 'construz_blog_end_wrap_cb', 10 );

	/**
	* Hook for Blog Pagination
	*/
    add_action( 'construz_blog_pagination', 'construz_blog_pagination_cb', 10 );

    /**
	* Hook for Blog Content
	*/
	add_action( 'construz_blog_content', 'construz_blog_content_cb', 10 );

    /**
	* Hook for Blog Sidebar
	*/
	add_action( 'construz_blog_sidebar', 'construz_blog_sidebar_cb', 10 );


    /**
	* Hook for Service Sidebar
	*/
	add_action( 'construz_service_sidebar', 'construz_service_sidebar_cb', 10 );

    /**
	* Hook for Blog Details Sidebar
	*/
	add_action( 'construz_blog_details_sidebar', 'construz_blog_details_sidebar_cb', 10 );

	/**
	* Hook for Blog Details Wrapper Start
	*/
	add_action( 'construz_blog_details_wrapper_start', 'construz_blog_details_wrapper_start_cb', 10 );

	/**
	* Hook for Blog Details Post Meta
	*/
	add_action( 'construz_blog_post_meta', 'construz_blog_post_meta_cb', 10 );

	/**
	* Hook for Blog Details Post Share Options
	*/
	add_action( 'construz_blog_details_share_options', 'construz_blog_details_share_options_cb', 10 );

	/**
	* Hook for Blog Details post navigation
	*/
	add_action( 'construz_blog_details_post_navigation', 'construz_blog_details_post_navigation_cb', 10 );



	/**
	* Hook for Blog Details Post Author Bio
	*/
	add_action( 'construz_blog_details_author_bio', 'construz_blog_details_author_bio_cb', 10 );

	/**
	* Hook for Blog Details Tags and Categories
	*/
	add_action( 'construz_blog_details_tags_and_categories', 'construz_blog_details_tags_and_categories_cb', 10 );

	/**
	* Hook for Blog Deatils Comments
	*/
	add_action( 'construz_blog_details_comments', 'construz_blog_details_comments_cb', 10 );

	/**
	* Hook for Blog Deatils Column Start
	*/
	add_action('construz_blog_details_col_start','construz_blog_details_col_start_cb');

	/**
	* Hook for Blog Deatils Column End
	*/
	add_action('construz_blog_details_col_end','construz_blog_details_col_end_cb');

	/**
	* Hook for Blog Deatils Wrapper End
	*/
	add_action('construz_blog_details_wrapper_end','construz_blog_details_wrapper_end_cb');

	/**
	* Hook for Blog Post Thumbnail
	*/
	add_action('construz_blog_post_thumb','construz_blog_post_thumb_cb');

	/**
	* Hook for Blog Post Content
	*/
	add_action('construz_blog_post_content','construz_blog_post_content_cb');


	/**
	* Hook for Blog Post Excerpt And Read More Button
	*/
	add_action('construz_blog_postexcerpt_read_content','construz_blog_postexcerpt_read_content_cb');

	/**
	* Hook for footer content
	*/
	add_action( 'construz_footer_content', 'construz_footer_content_cb', 10 );

	/**
	* Hook for main wrapper end
	*/
	add_action( 'construz_main_wrapper_end', 'construz_main_wrapper_end_cb', 10 );

	/**
	* Hook for Back to Top Button
	*/
	add_action( 'construz_back_to_top', 'construz_back_to_top_cb', 10 );

	/**
	* Hook for Page Start Wrapper
	*/
	add_action( 'construz_page_start_wrap', 'construz_page_start_wrap_cb', 10 );

	/**
	* Hook for Page End Wrapper
	*/
	add_action( 'construz_page_end_wrap', 'construz_page_end_wrap_cb', 10 );

	/**
	* Hook for Page Column Start Wrapper
	*/
	add_action( 'construz_page_col_start_wrap', 'construz_page_col_start_wrap_cb', 10 );

	/**
	* Hook for Page Column End Wrapper
	*/
	add_action( 'construz_page_col_end_wrap', 'construz_page_col_end_wrap_cb', 10 );

	/**
	* Hook for Page Column End Wrapper
	*/
	add_action( 'construz_page_sidebar', 'construz_page_sidebar_cb', 10 );

	/**
	* Hook for Page Content
	*/
	add_action( 'construz_page_content', 'construz_page_content_cb', 10 );