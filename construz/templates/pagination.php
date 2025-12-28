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

    if( !empty( construz_pagination() ) ) :
?>
<!-- Post Pagination -->
<div class="pagination justify-content-center">

        <?php 
        
    
        
        add_filter('next_posts_link_attributes', 'posts_link_attributes');
        add_filter('previous_posts_link_attributes', 'posts_link_attributes');
        function posts_link_attributes(){
            return 'class="pagi-btn"';
        };


        ?>

        <?php
            $prev 	= esc_html__( 'Prev', 'construz' );
            $next 	= esc_html__( 'Next', 'construz' );
            // previous
            if( get_previous_posts_link() ){
                previous_posts_link( $prev );
            }
        ?>
         <ul>
            <?php 
                echo construz_pagination();
            ?>
         </ul>
        <?php 
        // next
        if( get_next_posts_link() ){
            next_posts_link( $next );
        }
    ?>
</div>
<!-- End of Post Pagination -->
<?php 
    endif;