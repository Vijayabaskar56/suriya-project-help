<?php
/**
 * @Packge     : Construz
 * @Version    : 1.0
 * @Author     : favdevs
 * @Author URI : https://www.favdevs.com/
 *
 */

// Block direct access
if ( ! defined('ABSPATH') ) {
    exit;
}
    // Header
    get_header();

    /**
    *
    * Hook for Blog Start Wrapper
    *
    * Hook construz_blog_start_wrap
    *
    * @Hooked construz_blog_start_wrap_cb 10
    *
    */
    do_action( 'construz_blog_start_wrap' );

    /**
    *
    * Hook for Blog Column Start Wrapper
    *
    * Hook construz_blog_col_start_wrap
    *
    * @Hooked construz_blog_col_start_wrap_cb 10
    *
    */
    do_action( 'construz_blog_col_start_wrap' );
    ?>
    <div class="row search-active filter-activ">
        <?php 
            if ( have_posts() ) {
                while ( have_posts() ) {
                        the_post();
                        // Determine column class based on sidebar presence
                        $column_class = is_active_sidebar( 'construz-blog-sidebar' ) ? 'col-md-12' : 'col-md-6';
                        ?>
                        <div class="<?php echo esc_attr( $column_class ) ?>  filter-item">
                            <div <?php post_class(); ?> >
                                <?php do_action( 'construz_blog_post_thumb' ) ?>
                                <?php do_action( 'construz_blog_post_content' ) ?>
                            </div>
                        </div>
                    <?php 
                }
                wp_reset_postdata();
            } else {
                // Include a template part if no posts are found
                get_template_part( 'templates/content', 'none' );
            }
        ?>
    </div>
    <?php 
    /**
    *
    * Hook for Blog Pagination
    *
    * Hook construz_blog_pagination
    *
    * @Hooked construz_blog_pagination_cb 10
    *
    */
    do_action( 'construz_blog_pagination' );

    /**
    *
    * Hook for Blog Column End Wrapper
    *
    * Hook construz_blog_col_end_wrap
    *
    * @Hooked construz_blog_col_end_wrap_cb 10
    *
    */
    do_action( 'construz_blog_col_end_wrap' );

    /**
    *
    * Hook for Blog Sidebar
    *
    * Hook construz_blog_sidebar
    *
    * @Hooked construz_blog_sidebar_cb 10
    *
    */
    do_action( 'construz_blog_sidebar' );

    /**
    *
    * Hook for Blog End Wrapper
    *
    * Hook construz_blog_end_wrap
    *
    * @Hooked construz_blog_end_wrap_cb 10
    *
    */
    do_action( 'construz_blog_end_wrap' );

    //footer
    get_footer();