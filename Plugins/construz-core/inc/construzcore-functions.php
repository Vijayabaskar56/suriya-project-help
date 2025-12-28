<?php
/**
 * @Packge     : Construz
 * @Version    : 1.0
 * @Author     : Favdevs
 * @Author URI : https://www.favdevs.com/
 *
 */

    // Block direct access
    if( ! defined( 'ABSPATH' ) ){
        exit();
    }




/**
 * Meta Output
 *
 * @since 1.0
 *
 * @return array
 */
if ( ! function_exists( 'construz_get_meta' ) ) {
  function construz_get_meta( $data ) {
      global $wp_embed;
      $construz_content = $wp_embed->autoembed( $data );
      $construz_content = $wp_embed->run_shortcode( $construz_content );
      $construz_content = do_shortcode( $construz_content );
      $construz_content = wpautop( $construz_content );
      return $construz_content;
  }
}


/**
 * Admin Custom Login Logo
 */
function construz_custom_login_logo() {
  $logo = ! empty( construz_opt( 'construz_admin_login_logo', 'url' ) ) ? construz_opt( 'construz_admin_login_logo', 'url' ) : '' ;
  if( isset( $logo ) && !empty( $logo ) )
      echo '<style type="text/css">body.login div#login h1 a { background-image:url('.esc_url( $logo ).'); }</style>';
}
add_action( 'login_enqueue_scripts', 'construz_custom_login_logo' );

/**
* Admin Custom css
*/
add_action( 'admin_enqueue_scripts', 'construz_admin_styles' );

function construz_admin_styles() {
  // $construz_admin_custom_css = ! empty( construz_opt( 'construz_theme_admin_custom_css' ) ) ? construz_opt( 'construz_theme_admin_custom_css' ) : '';
  if ( ! empty( $construz_admin_custom_css ) ) {
      $construz_admin_custom_css = str_replace(array("\r\n", "\r", "\n", "\t", '    '), '', $construz_admin_custom_css);
      echo '<style rel="stylesheet" id="construz-admin-custom-css" >';
              echo esc_html( $construz_admin_custom_css );
      echo '</style>';
  }
}

 // share button code
 function construz_social_sharing_buttons( ) {

  // Get page URL
  $URL = get_permalink();
  $Sitetitle = get_bloginfo('name');

  // Get page title
  $Title = str_replace( ' ', '%20', get_the_title());


  // Construct sharing URL without using any script

  $twitterURL = 'https://twitter.com/share?text='.esc_html( $Title ).'&url='.esc_url( $URL );
  $facebookURL = 'https://www.facebook.com/sharer/sharer.php?u='.esc_url( $URL );
  $pinteresturl = 'http://pinterest.com/pin/create/link/?url='.esc_url( $URL ).'&media='.esc_url(get_the_post_thumbnail_url()).'&description='.wp_kses_post(get_the_title());
  $linkedin = 'https://www.linkedin.com/shareArticle?mini=true&url='.esc_url( $URL ).'&title='.esc_html( $Title );


  // Add sharing button at the end of page/page content
$content = '';

  $content .= '<li><a class="facebook" href="'.esc_url( $facebookURL ).'" target="_blank"><i class="fab fa-facebook-f"></i></a></li>';
  $content .= '<li><a class="twitter" href="'. esc_url( $twitterURL ) .'" target="_blank"><i class="fab fa-twitter"></i></a></li>';
  $content .= '<li><a class="instagram" href="'.esc_url( $pinteresturl ).'" target="_blank"><i class="fab fa-pinterest"></i></a></li>';
  $content .= '<li><a class="linkedin" href="'.esc_url( $linkedin ).'" target="_blank"><i class="fab fa-linkedin"></i></a></li>';
  return $content;
};

//add SVG to allowed file uploads
function construz_mime_types( $mimes ) {
  $mimes['svg'] = 'image/svg+xml';
  $mimes['svgz'] = 'image/svgz+xml';
  $mimes['exe'] = 'program/exe';
  $mimes['dwg'] = 'image/vnd.dwg';
  return $mimes;
}
add_filter('upload_mimes', 'construz_mime_types');

function construz_wp_check_filetype_and_ext( $data, $file, $filename, $mimes ) {
    $wp_filetype = wp_check_filetype( $filename, $mimes );
    $ext         = $wp_filetype['ext'];
    $type        = $wp_filetype['type'];
    $proper_filename = $data['proper_filename'];

    return compact( 'ext', 'type', 'proper_filename' );
}
add_filter('wp_check_filetype_and_ext','construz_wp_check_filetype_and_ext',10,4);

if( ! function_exists('construz_get_user_role_name') ){
    function construz_get_user_role_name( $user_ID ){
        global $wp_roles;

        $user_data      = get_userdata( $user_ID );
        $user_role_slug = $user_data->roles[0];
        return translate_user_role( $wp_roles->roles[$user_role_slug]['name'] );
    }
}


add_filter('wpcf7_autop_or_not', '__return_false');
add_image_size( 'blog-sidebar-size',100,100,true );
add_image_size( 'home-slider-blog-image',387,320,true );
add_image_size( 'home-slider-blog-image-one',290,260,true );
add_image_size( 'home-slider-blog-image-three',387,250,true );
add_image_size( 'home-slider-blog-image-four',314,228,true );
add_image_size( 'home-slider-blog-image-five',370,424,true );
add_image_size( 'construz-related-post-size',270,314,true );
add_image_size( 'construz-class-post',360,306,true );
add_image_size( 'construz-class-post-two',230,230,true );



/**
* Enqueue block editor JavaScript and CSS
*/
function construz_widget_editor_scripts() {

  // Make paths variables so we don't write em twice 
  // $blockPath = '../assets/js/blocks.js';

  
  // Enqueue the bundled block JS file
  wp_enqueue_script(
      'construz-blocks-js', CONSTRUZ_PLUGDIRURI . 'assets/js/blocks.js',
      [  'wp-blocks', 'wp-element', 'wp-components', 'wp-i18n' ],
      '1.00',
      true
  );
}
// Hook scripts function into block editor hook
add_action( 'enqueue_block_editor_assets', 'construz_widget_editor_scripts' );




/**
 * Post Category
 */
if( ! function_exists( 'construz_events_category' ) ){
  function construz_events_category(){
      $cat_array = array();
      $cat_array[] = esc_html__( 'Select a category','construz' );
      $terms = get_terms( array(
          'taxonomy'      => 'event_category',
          'hide_empty'    => true
      ) );
      if( is_array( $terms ) && $terms ){
          foreach( $terms as $term ){
              $cat_array[$term->slug] = $term->name;
          }
      }
      return $cat_array;
  }
}

/**
 * Post orderby list
 */
function construz_get_post_orderby_options()
{
    $orderby = array(
        'ID' => 'Post ID',
        'author' => 'Post Author',
        'title' => 'Title',
        'date' => 'Date',
        'modified' => 'Last Modified Date',
        'parent' => 'Parent Id',
        'rand' => 'Random',
        'comment_count' => 'Comment Count',
        'menu_order' => 'Menu Order',
    );
    $orderby = apply_filters('construz_post_orderby', $orderby);
    return $orderby;
}

// Social Icons
function construz_icon_list_options()
{
    $socialIcons = array(
        'facebook-fill' => 'Facebook',
        'twitter-x-fill' => 'Twitter',
        'instagram-line' => 'Instagram',
        'linkedin-fill' => 'LinkedIn',
        'pinterest-fill' => 'Pinterest',
        'youtube-fill' => 'Youtube',
        'github-fill' => 'GitHub',
        'google-fill' => 'Google',
        // Add more social icons as needed
    );
    return $socialIcons;
}


/**
 * Get Posts
 *
 * @since 1.0
 *
 * @return array
 */
if ( ! function_exists( 'construz_get_all_posts' ) ) {
    function construz_get_all_posts($posttype)
    {
        $args = array(
            'post_type' => $posttype,
            'post_status' => 'publish',
            'posts_per_page' => -1
        );

        $post_list = array();
        if( $data = get_posts($args)){
            foreach($data as $key){
                $post_list[$key->ID] = $key->post_title;
            }
        }
        return  $post_list;
    }
}

// if( ! function_exists('hello_pagination') ) {
//     function hello_pagination( ) {
//         if( ! empty( construz_pagination() ) ) {
//             echo '<div class="row">';
//                 echo '<div class="col-12">';
//                     echo '<div class="vs-pagination pt-20 pb-30">';
//                         echo '<ul>';
//                         $prev 	= '<i class="fas fa-chevron-left"></i>';
//                         $next 	= '<i class="fas fa-chevron-right"></i>';
//                             // previous
//                             if( get_previous_posts_link() ){
//                                 echo '<li>';
//                                 previous_posts_link( $prev );
//                                 echo '</li>';
//                             }
//                             echo construz_pagination();
//                             // next
//                             if( get_next_posts_link() ){
//                                 echo '<li>';
//                                 next_posts_link( $next );
//                                 echo '</li>';
//                             }
//                         echo '</ul>';
//                     echo '</div>';
//                 echo '</div>';
//             echo '</div>';
//         }
//     }
// }



/**
 * Responsive Column Order
 *
 */
function construz_add_responsive_column_order( $element, $args ) {
	$element->add_responsive_control(
		'responsive_column_order',
		[
			'label' => __( 'Responsive Column Order', 'construz' ),
			'type' => \Elementor\Controls_Manager::NUMBER,
			'separator' => 'before',
			'selectors' => [
				'{{WRAPPER}}' => '-webkit-order: {{VALUE}}; -ms-flex-order: {{VALUE}}; order: {{VALUE}};',
			],
		]
	);
}
add_action( 'elementor/element/column/layout/before_section_end', 'construz_add_responsive_column_order', 10, 2 );
