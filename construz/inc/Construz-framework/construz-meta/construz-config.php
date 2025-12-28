<?php

/**
 * Include and setup custom metaboxes and fields. (make sure you copy this file to outside the CMB2 directory)
 *
 * Be sure to replace all instances of 'yourprefix_' with your project's prefix.
 * http://nacin.com/2010/05/11/in-wordpress-prefix-everything/
 *
 * @category YourThemeOrPlugin
 * @package  Demo_CMB2
 * @license  http://www.opensource.org/licenses/gpl-license.php GPL v2.0 (or later)
 * @link     https://github.com/WebDevStudios/CMB2
 */

 /**
 * Only return default value if we don't have a post ID (in the 'post' query variable)
 *
 * @param  bool  $default On/Off (true/false)
 * @return mixed          Returns true or '', the blank default
 */
function construz_set_checkbox_default_for_new_post( $default ) {
	return isset( $_GET['post'] ) ? '' : ( $default ? (string) $default : '' );
}

add_action( 'cmb2_admin_init', 'construz_register_metabox' );

/**
 * Hook in and add a demo metabox. Can only happen on the 'cmb2_admin_init' or 'cmb2_init' hook.
 */

function construz_register_metabox() {

	$prefix = '_construz_';

	$prefixpage = '_construzpage_';

	$construz_post_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'blog_post_control',
		'title'         => esc_html__( 'Post Thumb Controller', 'construz' ),
		'object_types'  => array( 'post' ), // Post type
		'closed'        => true
	) );
	$construz_post_meta->add_field( array(
		'name' => esc_html__( 'Post Format Video', 'construz' ),
		'desc' => esc_html__( 'Use This Field When Post Format Video', 'construz' ),
		'id'   => $prefix . 'post_format_video',
        'type' => 'text_url',
    ) );
	$construz_post_meta->add_field( array(
		'name' => esc_html__( 'Post Format Audio', 'construz' ),
		'desc' => esc_html__( 'Use This Field When Post Format Audio', 'construz' ),
		'id'   => $prefix . 'post_format_audio',
        'type' => 'oembed',
    ) );
	$construz_post_meta->add_field( array(
		'name' => esc_html__( 'Post Thumbnail For Slider', 'construz' ),
		'desc' => esc_html__( 'Use This Field When You Want A Slider In Post Thumbnail', 'construz' ),
		'id'   => $prefix . 'post_format_slider',
        'type' => 'file_list',
    ) );

	$construz_page_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'page_meta_section',
		'title'         => esc_html__( 'Page Meta', 'construz' ),
		'object_types'  => array( 'page' ), // Post type
        'closed'        => true
    ) );

    $construz_page_meta->add_field( array(
		'name' => esc_html__( 'Page Breadcrumb Area', 'construz' ),
		'desc' => esc_html__( 'check to display page breadcrumb area.', 'construz' ),
		'id'   => $prefix . 'page_breadcrumb_area',
        'type' => 'select',
        'default' => '1',
        'options'   => array(
            '1'   => esc_html__('Show','construz'),
            '2'     => esc_html__('Hide','construz'),
        )
    ) );


    $construz_page_meta->add_field( array(
		'name' => esc_html__( 'Page Breadcrumb Settings', 'construz' ),
		'id'   => $prefix . 'page_breadcrumb_settings',
        'type' => 'select',
        'default'   => 'global',
        'options'   => array(
            'global'   => esc_html__( 'Global Settings', 'construz' ),
            'page'     => esc_html__( 'Page Settings', 'construz' ),
        )
	) );

	$construz_page_meta->add_field( array(
	    'name'    => esc_html__( 'Breadcumb Image', 'construz' ),
	    'desc'    => esc_html__( 'Upload an image or enter an URL.', 'construz' ),
	    'id'      => $prefix . 'breadcumb_image',
	    'type'    => 'file',
	    // Optional:
	    'options' => array(
	        'url' => false, // Hide the text input for the url
	    ),
	    'text'    => array(
	        'add_upload_file_text' => __( 'Add File', 'construz' ) // Change upload button text. Default: "Add or Upload File"
	    ),
	    'preview_size' => 'large', // Image size to use when previewing in the admin.
	) );

    $construz_page_meta->add_field( array(
		'name' => esc_html__( 'Page Title', 'construz' ),
		'desc' => esc_html__( 'check to display Page Title.', 'construz' ),
		'id'   => $prefix . 'page_title',
        'type' => 'select',
        'default' => '1',
        'options'   => array(
            '1'   	=> esc_html__( 'Show','construz'),
            '2'     => esc_html__( 'Hide','construz'),
        )
	) );

    $construz_page_meta->add_field( array(
		'name' => esc_html__( 'Page Title Settings', 'construz' ),
		'id'   => $prefix . 'page_title_settings',
        'type' => 'select',
        'options'   => array(
            'default'  => esc_html__('Default Title','construz'),
            'custom'  => esc_html__('Custom Title','construz'),
        ),
        'default'   => 'default'
    ) );

    $construz_page_meta->add_field( array(
		'name' => esc_html__( 'Custom Page Title', 'construz' ),
		'id'   => $prefix . 'custom_page_title',
        'type' => 'text'
    ) );

    $construz_page_meta->add_field( array(
		'name' => esc_html__( 'Breadcrumb', 'construz' ),
		'desc' => esc_html__( 'Select Show to display breadcrumb area', 'construz' ),
		'id'   => $prefix . 'page_breadcrumb_trigger',
        'type' => 'switch_btn',
        'default' => construz_set_checkbox_default_for_new_post( true ),
    ) );

    $construz_layout_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'page_layout_section',
		'title'         => esc_html__( 'Page Layout', 'construz' ),
        'context' 		=> 'side',
        'priority' 		=> 'high',
        'object_types'  => array( 'page' ), // Post type
        'closed'        => true
	) );

	$construz_layout_meta->add_field( array(
		'desc'       => esc_html__( 'Set page layout container,container fluid,fullwidth or both. It\'s work only in template builder page.', 'construz' ),
		'id'         => $prefix . 'custom_page_layout',
		'type'       => 'radio',
        'options' => array(
            '1' => esc_html__( 'Container', 'construz' ),
            '2' => esc_html__( 'Container Fluid', 'construz' ),
            '3' => esc_html__( 'Fullwidth', 'construz' ),
        ),
	) );

	$construz_product_meta = new_cmb2_box( array(
		'id'            => $prefixpage . 'product_meta_section',
		'title'         => esc_html__( 'Swap Image', 'construz' ),
		'object_types'  => array( 'product' ), // Post type
		'closed'        => true,
		'context'		=> 'side',
		'priority'		=> 'default'
	) );

	$construz_product_meta->add_field( array(
		'name' 		=> esc_html__( 'Product Swap Image', 'construz' ),
		'desc' 		=> esc_html__( 'Set Product Swap Image', 'construz' ),
		'id'   		=> $prefix.'product_swap_image',
		'type'    	=> 'file',
		// Optional:
		'options' 	=> array(
			'url' 		=> false, // Hide the text input for the url
		),
		'text'    	=> array(
			'add_upload_file_text' => __( 'Add Swap Image', 'construz' ) // Change upload button text. Default: "Add or Upload File"
		),
	) );
}

add_action( 'cmb2_admin_init', 'construz_register_taxonomy_metabox' );
/**
 * Hook in and add a metabox to add fields to taxonomy terms
 */
function construz_register_taxonomy_metabox() {

    $prefix = '_construz_';
	/**
	 * Metabox to add fields to categories and tags
	 */
	$construz_term_meta = new_cmb2_box( array(
		'id'               => $prefix.'term_edit',
		'title'            => esc_html__( 'Category Metabox', 'construz' ),
		'object_types'     => array( 'term' ),
		'taxonomies'       => array( 'category'),
	) );
	$construz_term_meta->add_field( array(
		'name'     => esc_html__( 'Extra Info', 'construz' ),
		'id'       => $prefix.'term_extra_info',
		'type'     => 'title',
		'on_front' => false,
	) );
	$construz_term_meta->add_field( array(
		'name' => esc_html__( 'Category Image', 'construz' ),
		'desc' => esc_html__( 'Set Category Image', 'construz' ),
		'id'   => $prefix.'term_avatar',
        'type' => 'file',
        'text'    => array(
			'add_upload_file_text' => esc_html__('Add Image','construz') // Change upload button text. Default: "Add or Upload File"
		),
	) );



	/**
	 * Metabox to add fields to events
	 */
	$construz_term_events = new_cmb2_box( array(
		'id'               => $prefix.'events',
		'title'            => esc_html__( 'Events Metabox', 'construz' ),
		'object_types'     => array( 'construz_event' ),
	) );
	$construz_term_events->add_field( array(
		'name'     => esc_html__( 'Event Date', 'construz' ),
		'id'       => $prefix.'event_date',
		'type'     => 'text_date_timestamp',
	) );
	$construz_term_events->add_field( array(
		'name'     => esc_html__( 'Event Time', 'construz' ),
		'id'       => $prefix.'event_time',
		'type'     => 'text',
		'default'  => esc_html__( '8:00 AM - 5:00 PM','construz' ),
	) );
	$construz_term_events->add_field( array(
		'name'     => esc_html__( 'Event Type', 'construz' ),
		'id'       => $prefix.'event_type',
		'type'     => 'text',
		'default'  => esc_html__( 'Online','construz' ),
	) );
	$construz_term_events->add_field( array(
		'name'     => esc_html__( 'Event Speaker', 'construz' ),
		'id'       => $prefix.'event_speaker',
		'type'     => 'text',
		'default'  => esc_html__( '20 Speaker','construz' ),
	) );

	

	/**
	 * Metabox to add fields to class widget
	 */
	
	 $construz_term_class = new_cmb2_box( array(
		'id'               => $prefix.'class',
		'title'            => esc_html__( 'class Metabox', 'construz' ),
		'object_types'     => array( 'construz_class' ),
	) );

	$construz_term_class->add_field( array(
		'name'     => esc_html__( 'Class Info', 'construz' ),
		'id'       => $prefix.'class_list',
		'type'     => 'wysiwyg',
		'default'  => esc_html__( '11 - 13 Years','construz' ),
	) );


	$construz_term_class->add_field( array(
		'name'     => esc_html__( 'Price', 'construz' ),
		'id'       => $prefix.'class_price',
		'type'     => 'text',
		'default'  => esc_html__( '$29','construz' ),
	) );
	
	$construz_term_class->add_field( array(
		'name'     => esc_html__( 'Duration', 'construz' ),
		'id'       => $prefix.'class_duration',
		'type'     => 'text',
		'default'  => esc_html__( '/ month','construz' ),
	) );


	/**
	 * Metabox to add fields to Teachers widget
	 */
	
	 $construz_term_teachers = new_cmb2_box( array(
		'id'               => $prefix.'teachers',
		'title'            => esc_html__( 'Teachers Metabox', 'construz' ),
		'object_types'     => array( 'construz_teacher' ),
	) );

	$construz_term_teachers->add_field( array(
		'name'     => esc_html__( 'Designation', 'construz' ),
		'id'       => $prefix.'teachers_designation',
		'type'     => 'text',
		'default'  => esc_html__( 'Principal and Manager','construz' ),
	) );

	$construz_term_teachers->add_field( array(
		'name'     => esc_html__( 'Phone Number', 'construz' ),
		'id'       => $prefix.'teachers_number',
		'type'     => 'text',
		'default'  => esc_html__( '+44 (0) 207 689 7888','construz' ),
	) );

	$profiles_group = $construz_term_teachers->add_field( array(
        'id'          => $prefix . 'profiles',
        'type'        => 'group',
        'description' => __( 'Add social profiles', 'construz' ),
        'options'     => array(
            'group_title'   => __( 'Profile {#}', 'construz' ),
            'add_button'    => __( 'Add Another Profile', 'construz' ),
            'remove_button' => __( 'Remove Profile', 'construz' ),
            'sortable'      => true,
        ),
    ) );

    // Add fields to the repeatable group
    $construz_term_teachers->add_group_field( $profiles_group, array(
        'name' => __( 'Social Network', 'construz' ),
        'id'   => 'network',
        'type' => 'text',
    ) );

    $construz_term_teachers->add_group_field( $profiles_group, array(
        'name' => __( 'Profile URL', 'construz' ),
        'id'   => 'url',
        'type' => 'text_url',
    ) );

}
