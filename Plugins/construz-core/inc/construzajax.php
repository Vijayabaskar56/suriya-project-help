<?php
/**
 * @Packge     : Construz
 * @Version    : 1.0
 * @Author     : Vecurosoft
 * @Author URI : https://www.vecurosoft.com/
 *
 */


// Blocking direct access
if( ! defined( 'ABSPATH' ) ) {
    exit;
}

function construz_core_essential_scripts( ) {
    wp_enqueue_script('construz-ajax',CONSTRUZ_PLUGDIRURI.'assets/js/construz.ajax.js',array( 'jquery' ),'1.0',true);
    wp_localize_script(
    'construz-ajax',
    'construzajax',
        array(
            'action_url' => admin_url( 'admin-ajax.php' ),
            'nonce'	     => wp_create_nonce( 'construz-nonce' ),
        )
    );
}

add_action('wp_enqueue_scripts','construz_core_essential_scripts');


// construz Section subscribe ajax callback function
add_action( 'wp_ajax_construz_subscribe_ajax', 'construz_subscribe_ajax' );
add_action( 'wp_ajax_nopriv_construz_subscribe_ajax', 'construz_subscribe_ajax' );

function construz_subscribe_ajax( ){
  $apiKey = construz_opt('construz_subscribe_apikey');
  $listid = construz_opt('construz_subscribe_listid');
   if( ! wp_verify_nonce($_POST['security'], 'construz-nonce') ) {
    echo '<div class="alert alert-danger mt-2" role="alert">'.esc_html__('You are not allowed.', 'construz').'</div>';
   }else{
       if( !empty( $apiKey ) && !empty( $listid )  ){
           $MailChimp = new DrewM\MailChimp\MailChimp( $apiKey );

           $result = $MailChimp->post("lists/{$listid}/members",[
               'email_address'    => esc_attr( $_POST['sectsubscribe_email'] ),
               'status'           => 'subscribed',
           ]);

           if ($MailChimp->success()) {
               if( $result['status'] == 'subscribed' ){
                   echo '<div class="alert alert-success mt-2" role="alert">'.esc_html__('Thank you, you have been added to our mailing list.', 'construz').'</div>';
               }
           }elseif( $result['status'] == '400' ) {
               echo '<div class="alert alert-danger mt-2" role="alert">'.esc_html__('This Email address is already exists.', 'construz').'</div>';
           }else{
               echo '<div class="alert alert-danger mt-2" role="alert">'.esc_html__('Sorry something went wrong.', 'construz').'</div>';
           }
        }else{
           echo '<div class="alert alert-danger mt-2" role="alert">'.esc_html__('Apikey Or Listid Missing.', 'construz').'</div>';
        }
   }

   wp_die();

}