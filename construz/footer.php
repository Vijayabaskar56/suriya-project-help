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
    /**
    *
    * Hook for Footer Content
    *
    * Hook construz_footer_content
    *
    * @Hooked construz_footer_content_cb 10
    *
    */
    do_action( 'construz_footer_content' );

    if( !is_404(  ) ) {
        /**
        *
        * Hook for Back to Top Button
        *
        * Hook construz_back_to_top
        *
        * @Hooked construz_back_to_top_cb 10
        *
        */
        do_action( 'construz_back_to_top' );
    }

    wp_footer();
    ?>
</body>
</html>