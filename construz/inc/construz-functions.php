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
    exit;
}

 // theme option callback
function construz_opt( $id = null, $url = null ){
    global $construz_opt;

    if( $id && $url ){

        if( isset( $construz_opt[$id][$url] ) && $construz_opt[$id][$url] ){
            return $construz_opt[$id][$url];
        }
    }else{
        if( isset( $construz_opt[$id] )  && $construz_opt[$id] ){
            return $construz_opt[$id];
        }
    }
}


// theme logo
function construz_theme_logo() {
    // escaping allow html
    $allowhtml = array(
        'a'    => array(
            'href' => array()
        ),
        'span' => array(),
        'i'    => array(
            'class' => array()
        )
    );
    $siteUrl = home_url('/');
    if( has_custom_logo() ) {
        $custom_logo_id = get_theme_mod( 'custom_logo' );
        $siteLogo = '';
        $siteLogo .= '<a class="logo" href="'.esc_url( $siteUrl ).'">';
        $siteLogo .= construz_img_tag( array(
            "class" => "img-fluid logo-img",
            "url"   => esc_url( wp_get_attachment_image_url( $custom_logo_id, 'full') )
        ) );
        $siteLogo .= '</a>';

        return $siteLogo;
    } elseif( !construz_opt('construz_text_title') && construz_opt('construz_site_logo', 'url' )  ){

        $siteLogo = '<img class="img-fluid logo-img" src="'.esc_url( construz_opt('construz_site_logo', 'url' ) ).'" alt="'.esc_attr__( 'logo', 'construz' ).'" />';
        return '<a class="logo" href="'.esc_url( $siteUrl ).'">'.$siteLogo.'</a>';


    }elseif( construz_opt('construz_text_title') ){
        return '<h3 class="mb-0"><a class="logo" href="'.esc_url( $siteUrl ).'">'.wp_kses( construz_opt('construz_text_title'), $allowhtml ).'</a></h3>';
    }else{
        return '<h3 class="mb-0"><a class="logo" href="'.esc_url( $siteUrl ).'">'.esc_html( get_bloginfo('name') ).'</a></h3>';
    }
}

// Construz Coming Soon Logo
function construz_coming_soon_logo() {
    // escaping allow html
    $allowhtml = array(
        'a'    => array(
            'href' => array()
        ),
        'span' => array(),
        'i'    => array(
            'class' => array()
        )
    );
    $siteUrl = home_url('/');
    // site logo
    if( construz_opt( 'construz_coming_logo', 'url' )  ){

        $siteLogo = '<img src="'.esc_url( construz_opt('construz_coming_logo', 'url' ) ).'" alt="'.esc_attr__( 'logo', 'construz' ).'" />';

        return '<a class="logo" href="'.esc_url( $siteUrl ).'">'.$siteLogo.'</a>';

    }elseif( construz_opt('construz_coming_site_title') ){
        return '<h2 class="mb-0"><a class="text-logo" href="'.esc_url( $siteUrl ).'">'.wp_kses( construz_opt('construz_coming_site_title'), $allowhtml ).'</a></h2>';
    }else{
        return '<h2 class="mb-0"><a class="text-logo" href="'.esc_url( $siteUrl ).'">'.esc_html( get_bloginfo('name') ).'</a></h2>';
    }
}

// custom meta id callback
function construz_meta( $id = '' ){
    $value = get_post_meta( get_the_ID(), '_construz_'.$id, true );
    return $value;
}


// Blog Date Permalink
function construz_blog_date_permalink() {
    $year  = get_the_time('Y');
    $month_link = get_the_time('m');
    $day   = get_the_time('d');
    $link = get_day_link( $year, $month_link, $day);
    return $link;
}

//audio format iframe match
function construz_iframe_match() {
    $audio_content = construz_embedded_media( array('audio', 'iframe') );
    $iframe_match = preg_match("/\iframe\b/i",$audio_content, $match);
    return $iframe_match;
}


//Post embedded media
function construz_embedded_media( $type = array() ){
    $content = do_shortcode( apply_filters( 'the_content', get_the_content() ) );
    $embed   = get_media_embedded_in_content( $content, $type );


    if( in_array( 'audio' , $type) ){
        if( count( $embed ) > 0 ){
            $output = str_replace( '?visual=true', '?visual=false', $embed[0] );
        }else{
           $output = '';
        }

    }else{
        if( count( $embed ) > 0 ){
            $output = $embed[0];
        }else{
           $output = '';
        }
    }
    return $output;
}


// WP post link pages
function construz_link_pages(){
    wp_link_pages( array(
        'before'      => '<div class="page-links"><span class="page-links-title">' . esc_html__( 'Pages:', 'construz' ) . '</span>',
        'after'       => '</div>',
        'link_before' => '<span>',
        'link_after'  => '</span>',
        'pagelink'    => '<span class="screen-reader-text">' . esc_html__( 'Page', 'construz' ) . ' </span>%',
        'separator'   => '<span class="screen-reader-text">, </span>',
    ) );
}


// Data Background image attr
function construz_data_bg_attr( $imgUrl = '' ){
    return 'data-bg-img="'.esc_url( $imgUrl ).'"';
}

// image alt tag
function construz_image_alt( $url = '' ){
    if( $url != '' ){
        // attachment id by url
        $attachmentid = attachment_url_to_postid( esc_url( $url ) );
       // attachment alt tag
        $image_alt = get_post_meta( esc_html( $attachmentid ) , '_wp_attachment_image_alt', true );
        if( $image_alt ){
            return $image_alt ;
        }else{
            $filename = pathinfo( esc_url( $url ) );
            $alt = str_replace( '-', ' ', $filename['filename'] );
            return $alt;
        }
    }else{
       return;
    }
}


// Flat Content wysiwyg output with meta key and post id

function construz_get_textareahtml_output( $content ) {
    global $wp_embed;

    $content = $wp_embed->autoembed( $content );
    $content = $wp_embed->run_shortcode( $content );
    $content = wpautop( $content );
    $content = do_shortcode( $content );

    return $content;
}

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */

function construz_pingback_header() {
    if ( is_singular() && pings_open() ) {
        echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
    }
}
add_action( 'wp_head', 'construz_pingback_header' );


// Excerpt More
function construz_excerpt_more( $more ) {
    return '...';
}

add_filter( 'excerpt_more', 'construz_excerpt_more' );


// construz comment template callback
function construz_comment_callback( $comment, $args, $depth ) {
        $add_below = 'comment';
    ?>
    <li <?php comment_class( array('comment-item') ); ?>>
        <div id="comment-<?php comment_ID() ?>" class="post-comment">
            <?php
                if( get_avatar( $comment, 110 )  ) :
            ?>
            <!-- Author Image -->
            <div class="comment-avater">
                <?php
                    if ( $args['avatar_size'] != 0 ) {
                        echo get_avatar( $comment, 110 );
                    }
                ?>
            </div>
            <!-- Author Image -->
            <?php
                endif;
            ?>
            <!-- Comment Content -->
            <div class="comment-content">
                <h3 class="name"><?php echo esc_html( ucwords( get_comment_author() ) ); ?></h3>
                <span class="commented-on"> 
                    <?php printf( esc_html__('%1$s', 'construz'), get_comment_date() ); ?> 
                </span>
                <?php comment_text(); ?>
                <div class="reply_and_edit">
                    <?php
                        comment_reply_link(array_merge( $args, array( 'add_below' => $add_below, 'depth' => 1, 'max_depth' => 5, 'reply_text' => 'Reply<i class="ri-arrow-right-up-line"></i>' ) ) );
                    ?>
                    <span class="comment-edit-link pl-10"><?php edit_comment_link( '<i class="fas fa-pencil"></i>'.esc_html__( 'Edit', 'construz' ), '  ', '' ); ?></span>
                </div>

                <?php if ( $comment->comment_approved == '0' ) : ?>
                <p class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'construz' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <!-- Comment Content -->
<?php
}

//body class
add_filter( 'body_class', 'construz_body_class' );
function construz_body_class( $classes ) {
    if( class_exists('ReduxFramework') ) {
        $construz_blog_single_sidebar = construz_opt('construz_blog_single_sidebar');
        if( ($construz_blog_single_sidebar != '2' && $construz_blog_single_sidebar != '3' ) || ! is_active_sidebar('construz-blog-sidebar') ) {
            $classes[] = 'no-sidebar';
        }
    } else {
        if( !is_active_sidebar('construz-blog-sidebar') ) {
            $classes[] = 'no-sidebar';
        }
    }
    return $classes;
}


function construz_footer_global_option(){

    // Construz Footer Bottom Enable Disable
    if( class_exists( 'ReduxFramework' ) ){
        $construz_footer_bottom_active = construz_opt( 'construz_disable_footer_bottom' );
    }else{
        $construz_footer_bottom_active = '1';
    }

    $allowhtml = array(
        'p'         => array(
            'class'     => array()
        ),
        'span'      => array(
            'class'     => array(),
        ),
        'a'         => array(
            'href'      => array(),
            'title'     => array()
        ),
        'br'        => array(),
        'em'        => array(),
        'strong'    => array(),
        'b'         => array(),
    );

    if( $construz_footer_bottom_active == '1' ){
        echo '<!-- Footer -->';
        echo '<footer class="footer-wrapper footer-layout1  text-center">';

            if( $construz_footer_bottom_active == '1' ){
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
                echo '<div class="copyright-wrap">';
                    echo '<div class="container">';
                        echo '<div class="row align-items-center">';
                            if( ! empty( construz_opt( 'construz_copyright_text' ) ) ){
                                echo '<p class="copyright-text">'.wp_kses( construz_opt( 'construz_copyright_text' ), $allowhtml ).'</p>';
                            }
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            }
        echo '</footer>';
        echo '<!-- End Footer -->';
    }
}

function construz_social_icon(){
    $construz_social_icon = construz_opt( 'construz_social_links' );
    if( ! empty( $construz_social_icon ) && isset( $construz_social_icon ) ){
        echo '<div class="social-btn style4">';
        foreach( $construz_social_icon as $social_icon ){
            if( ! empty( $social_icon['title'] ) ){
                echo '<a href="'.esc_url( $social_icon['url'] ).'"><i class="'.esc_attr( $social_icon['title'] ).'"></i>'.esc_html( $social_icon['description'] ).'</a>';
            }
        }
        echo '</div>';
    }
}

// global header
function construz_global_header_option() {
    echo '<div class="global-header-wrapper">';

        construz_global_header();

        echo '<div class="popup-search-boxx">';
            echo '<button class="searchClose"><i class="ri-close-line"></i></button>';
            echo '<form action="'.esc_url( home_url() ).'" class="header-search" method="get">';
                echo '<input name="s" type="text" placeholder="'.esc_html( 'Search Here...', 'construz' ).'">';
                echo '<button type="submit" aria-label="search-button"><i class="ri-search-line"></i></button>';
            echo '</form>';
        echo '</div>';

        echo '<header class="header-layout1 header-default">';
            echo '<div class="sticky-active py-lg-0">';
                echo '<div class="container position-relative">';
                    echo '<div class="row align-items-center justify-content-between">';
                        echo '<div class="col-auto align-self-center">';
                            echo '<div class="header-logo">';
                                echo construz_theme_logo();
                            echo '</div>';
                        echo '</div>';
                        echo '<div class="col text-center">';
                            if( has_nav_menu( 'primary-menu' ) ){
                                echo '<nav class="main-menu menu-style1 d-none d-lg-block">';
                                    wp_nav_menu( array(
                                        "theme_location"    => 'primary-menu',
                                        "container"         => '',
                                        "menu_class"        => ''
                                    ) );
                                echo '</nav>';
                            }
                            
                        echo '</div>';
                        
                        echo '<div class="col-auto  d-inline-block d-lg-none">';
                            echo '<button type="button" class="menu-toggle icon-btn"><i class="ri-menu-line"></i></button>';
                        echo '</div>';


                    echo '</div>';
                echo '</div>';
            echo '</div>';
        echo '</header>';

    echo '</div>';

}

// Construz Default Header
if( ! function_exists( 'construz_global_header' ) ){
    function construz_global_header(){
        // Mobile Menu
        echo '<div class="mobile-menu-wrapper">';
            echo '<div class="mobile-menu-area">';
                echo '<div class="mobile-logo">';
                    echo construz_theme_logo();
                    echo '<button class="menu-toggle"><i class="ri-close-line"></i></button>';
                echo '</div>';
                if( has_nav_menu( 'mobile-menu' ) ){
                    echo '<div class="mobile-menu">';
                        wp_nav_menu( array(
                            "theme_location"    => 'mobile-menu',
                            "container"         => '',
                            "menu_class"        => ''
                        ) );
                    echo '</div>';
                }
            echo '</div>';
        echo '</div>';
    }
}


//Fire the wp_body_open action.
if ( ! function_exists( 'wp_body_open' ) ) {
	function wp_body_open() {
		do_action( 'wp_body_open' );
	}
}

//Remove Tag-Clouds inline style
add_filter( 'wp_generate_tag_cloud', 'construz_remove_tagcloud_inline_style',10,1 );
function construz_remove_tagcloud_inline_style( $input ){
   return preg_replace('/ style=("|\')(.*?)("|\')/','',$input );
}

// password protected form
add_filter('the_password_form','construz_password_form',10,1);
function construz_password_form( $output ) {
    $output = '<form action="' . esc_url( site_url( 'wp-login.php?action=postpass', 'login_post' ) ) . '" class="post-password-form" method="post"><div class="theme-input-group">
        <input name="post_password" type="password" class="theme-input-style" placeholder="'.esc_attr__( 'Enter Password','construz' ).'">
        <button type="submit" class="submit-btn btn-fill">'.esc_html__( 'Enter','construz' ).'</button></div></form>';
    return $output;
}

function construz_setPostViews( $postID ) {
    $count_key  = 'post_views_count';
    $count      = get_post_meta( $postID, $count_key, true );
    if( $count == '' ){
        $count = 0;
        delete_post_meta( $postID, $count_key );
        add_post_meta( $postID, $count_key, '0' );
    }else{
        $count++;
        update_post_meta( $postID, $count_key, $count );
    }
}

function construz_getPostViews( $postID ){
    $count_key  = 'post_views_count';
    $count      = get_post_meta( $postID, $count_key, true );
    if( $count == '' ){
        delete_post_meta( $postID, $count_key );
        add_post_meta( $postID, $count_key, '0' );
        return __( '0', 'construz' );
    }
    return $count;
}


/* This code filters the Categories widget to include the post count inside the link */
function construz_cat_add_count_span($output) {
    // Modify the category list output to include count in a <span> element
    $output = preg_replace('/<\/a>\s*\(([0-9]+)\)/', ' <span>$1</span></a>', $output);
    return $output;
}
add_filter('wp_list_categories', 'construz_cat_add_count_span');


/* This code filters the Archives widget to include the post count inside the link */
function construz_archive_add_count_span($output) {
    // Modify the archive list output to include count in a <span> element
    $output = preg_replace('/<\/a>&nbsp;\(([0-9]+)\)/', ' <span>$1</span></a>', $output);
    return $output;
}
add_filter('get_archives_link', 'construz_archive_add_count_span');



// Blog Category
if( ! function_exists( 'construz_blog_category' ) ){
    function construz_blog_category(){
        if( class_exists( 'ReduxFramework' ) ){
            $construz_display_post_category =  construz_opt('construz_display_post_category');
        }else{
            $construz_display_post_category = '1';
        }


        if( $construz_display_post_category ){
            $construz_post_categories = get_the_category();
            if( is_array( $construz_post_categories ) && ! empty( $construz_post_categories ) ){
                echo '<div class="blog-category ">';
                    echo ' <a href="'.esc_url( get_term_link( $construz_post_categories[0]->term_id ) ).'">'.esc_html( $construz_post_categories[0]->name ).'</a> ';
                echo '</div>';
            }
        }
    }
}

// Add Extra Class On Comment Reply Button
function construz_custom_comment_reply_link( $content ) {
    $extra_classes = 'replay-btn';
    return preg_replace( '/comment-reply-link/', 'comment-reply-link ' . $extra_classes, $content);
}

add_filter('comment_reply_link', 'construz_custom_comment_reply_link', 99);

// Add Extra Class On Edit Comment Link
function construz_custom_edit_comment_link( $content ) {
    $extra_classes = 'replay-btn';
    return preg_replace( '/comment-edit-link/', 'comment-edit-link ' . $extra_classes, $content);
}

add_filter('edit_comment_link', 'construz_custom_edit_comment_link', 99);


function construz_post_classes( $classes, $class, $post_id ) {
    if ( get_post_type() === 'post' ) {
        if( ! is_single() ){
            if( construz_opt( 'construz_blog_style' ) == '3' ){
                $classes[] = "vs-blog blog-grid grid-wide";
            }else{
                $classes[] = "vs-blog blog-single";
            }
        }else{
            $classes[] = "vs-blog blog-single";
        }
    }elseif( get_post_type() === 'product' ){
        // Return Class
    }elseif( get_post_type() === 'page' ){
        $classes[] = "page--item";
    }

    return $classes;
}
add_filter( 'post_class', 'construz_post_classes', 10, 3 );


// Post View Function start
// Track and increment post views
function construz_track_post_views($postID) {
    if (is_single()) {
        $count = (int) get_post_meta($postID, 'construz_post_views_count', true) + 1;
        update_post_meta($postID, 'construz_post_views_count', $count);
    }
}
add_action('wp_head', function() {
    if (is_single()) {
        construz_track_post_views(get_the_ID());
    }
});

// Get post views
function construz_get_post_views($postID) {
    return (int) get_post_meta($postID, 'construz_post_views_count', true) . ' Views';
}
// Post View Function end

