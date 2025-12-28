<?php

/**
 * @Packge 	   : Construz
 * @Version    : 1.0
 * @Author 	   : favdevs
 * @Author URI : https://www.favdevs.com/
 *
 */

// Block direct access
if( !defined( 'ABSPATH' ) ){
    exit;
}
?>
<div class="col-lg-12 mb-4 pb-1 filter-item">
	<h2 class="nof-title mb-2"><?php esc_html_e( 'Nothing Found', 'construz' ); ?></h2>

	<?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>

	    <p  class="nof-desc mb-0"><?php echo sprintf( __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'construz' ), esc_url( admin_url( 'post-new.php' ) ) ); ?></p>

	<?php elseif ( is_search() ) : ?>

	    <p class="nof-desc mb-0"><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'construz' ); ?></p>
    	<div class="content-none-search">
			<div class="widget widget_search">
				<?php get_search_form(); ?>
			</div>
		</div>

	<?php else : ?>

	    <p class="nof-desc mb-0"><?php echo esc_html__( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'construz' ); ?></p>
		<?php get_search_form(); ?>

	<?php endif; ?>
</div>