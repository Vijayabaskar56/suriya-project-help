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
?>

<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="search-form">
    <input name="s" required value="<?php echo esc_attr( get_search_query() ); ?>" type="search" class="form-control" placeholder="<?php echo esc_attr( 'Search Here', 'construz' ); ?>">
    <button type="submit" class="submit-btn"><i class="fas fa-search"></i></button>
</form>


