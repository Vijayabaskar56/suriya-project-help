<?php
// File Security Check
if (!defined('ABSPATH')) {
	exit;
}
class ConstruzCustomPosts{

    function __construct()
	{   

        
        /*----------  Event ----------*/
        add_action('init', array($this, 'construz_event'));
        add_action('init', array($this, 'construz_event_category'));
        add_action('init', array($this, 'construz_event_tags'));

        /*----------  Class ----------*/
        add_action('init', array($this, 'construz_class'));
        add_action('init', array($this, 'construz_class_category'));
        add_action('init', array($this, 'construz_class_tags'));


        /*----------  Teachers ----------*/
        add_action('init', array($this, 'construz_teachers'));
        add_action('init', array($this, 'construz_teachers_category'));
        add_action('init', array($this, 'construz_teachers_tags'));
    }

    /*----------  Event ----------*/   
    public function construz_event() 
    {
        $labels = array(
            'name'               => esc_html__( 'Events', 'post Category general name', 'construz' ),
            'singular_name'      => esc_html__( 'Event', 'post Category singular name', 'construz' ),
            'menu_name'          => esc_html__( 'Events', 'admin menu', 'construz' ),
            'name_admin_bar'     => esc_html__( 'Event', 'add new on admin bar', 'construz' ),
            'add_new'            => esc_html__( 'Add New', 'Event', 'construz' ),
            'add_new_item'       => esc_html__( 'Add New Event', 'construz' ),
            'new_item'           => esc_html__( 'New Event', 'construz' ),
            'edit_item'          => esc_html__( 'Edit Event', 'construz' ),
            'view_item'          => esc_html__( 'View Event', 'construz' ),
            'all_items'          => esc_html__( 'All Events', 'construz' ),
            'search_items'       => esc_html__( 'Search Events', 'construz' ),
            'parent_item_colon'  => esc_html__( 'Parent Events:', 'construz' ),
            'not_found'          => esc_html__( 'No Events found.', 'construz' ),
            'not_found_in_trash' => esc_html__( 'No Events found in Trash.', 'construz' ),
        );
    
        $args = array(
            'labels'             => $labels,
            'description'        => esc_html__( 'Description.', 'construz' ),
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'show_in_rest'       => true,
            'menu_icon'          => 'dashicons-admin-tools',
            'supports'           => array( 'title','thumbnail','editor','excerpt','elementor' ),
            'rewrite'            => array( 'slug' => 'all-events' ),
        );
        register_post_type( 'construz_event', $args );
    }

    // Event Category
    public function construz_event_category() {

        $labels = array(
            'name'                       => esc_html__( 'Categories', 'taxonomy general name', 'construz' ),
            'singular_name'              => esc_html__( 'Category', 'taxonomy singular name', 'construz' ),
            'search_items'               => esc_html__( 'Search Categorys', 'construz' ),
            'popular_items'              => esc_html__( 'Popular Categorys', 'construz' ),
            'all_items'                  => esc_html__( 'All Categorys', 'construz' ),
            'parent_item'                => null,
            'parent_item_colon'          => null,
            'edit_item'                  => esc_html__( 'Edit Category', 'construz' ),
            'update_item'                => esc_html__( 'Update Category', 'construz' ),
            'add_new_item'               => esc_html__( 'Add New Category', 'construz' ),
            'new_item_name'              => esc_html__( 'New Category Name', 'construz' ),
            'separate_items_with_commas' => esc_html__( 'Separate Categorys with commas', 'construz' ),
            'add_or_remove_items'        => esc_html__( 'Add or remove Categorys', 'construz' ),
            'choose_from_most_used'      => esc_html__( 'Choose from the most used Categorys', 'construz' ),
            'not_found'                  => esc_html__( 'No Categorys found.', 'construz' ),
            'menu_name'                  => esc_html__( 'Categories', 'construz' ),
        );
    
        $args = array(
            'hierarchical'          => true,
            'labels'                => $labels,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'update_count_callback' => '_update_post_term_count',
            'query_var'             => true,
            'show_in_rest'          => true,
            'rewrite'               => array( 'slug' => 'event-category' ),
        );
        register_taxonomy( 'event_category', 'construz_event', $args );
    }
    // Add new taxonomy, NOT hierarchical (like tags)
    public function construz_event_tags(){
       
        $labels = array(
            'name'                       => esc_html__( 'Tags', 'taxonomy general name', 'construz' ),
            'singular_name'              => esc_html__( 'Tag', 'taxonomy singular name', 'construz' ),
            'search_items'               => esc_html__( 'Search Tags', 'construz' ),
            'popular_items'              => esc_html__( 'Popular Tags', 'construz' ),
            'all_items'                  => esc_html__( 'All Tags', 'construz' ),
            'parent_item'                => null,
            'parent_item_colon'          => null,
            'edit_item'                  => esc_html__( 'Edit Tag', 'construz' ),
            'update_item'                => esc_html__( 'Update Tag', 'construz' ),
            'add_new_item'               => esc_html__( 'Add New Tag', 'construz' ),
            'new_item_name'              => esc_html__( 'New Tag Name', 'construz' ),
            'separate_items_with_commas' => esc_html__( 'Separate Tags with commas', 'construz' ),
            'add_or_remove_items'        => esc_html__( 'Add or remove Tags', 'construz' ),
            'choose_from_most_used'      => esc_html__( 'Choose from the most used Tags', 'construz' ),
            'not_found'                  => esc_html__( 'No Tags found.', 'construz' ),
            'menu_name'                  => esc_html__( 'Tags', 'construz' ),
        );

        $args = array(
            'hierarchical'          => false,
            'labels'                => $labels,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'update_count_callback' => '_update_post_term_count',
            'query_var'             => true,
            'show_in_rest'          => true,
            'rewrite'               => array( 'slug' => 'event-tag' ),
        );
        register_taxonomy( 'event_tag', 'construz_event', $args );
    }



    
    /*----------  Class ----------*/ 
    public function construz_class() 
    {
        $labels = array(
            'name'               => esc_html__( 'Classs', 'post Category general name', 'construz' ),
            'singular_name'      => esc_html__( 'Class', 'post Category singular name', 'construz' ),
            'menu_name'          => esc_html__( 'Classs', 'admin menu', 'construz' ),
            'name_admin_bar'     => esc_html__( 'Class', 'add new on admin bar', 'construz' ),
            'add_new'            => esc_html__( 'Add New', 'Class', 'construz' ),
            'add_new_item'       => esc_html__( 'Add New Class', 'construz' ),
            'new_item'           => esc_html__( 'New Class', 'construz' ),
            'edit_item'          => esc_html__( 'Edit Class', 'construz' ),
            'view_item'          => esc_html__( 'View Class', 'construz' ),
            'all_items'          => esc_html__( 'All Classs', 'construz' ),
            'search_items'       => esc_html__( 'Search Classs', 'construz' ),
            'parent_item_colon'  => esc_html__( 'Parent Classs:', 'construz' ),
            'not_found'          => esc_html__( 'No Classs found.', 'construz' ),
            'not_found_in_trash' => esc_html__( 'No Classs found in Trash.', 'construz' ),
        );

        $args = array(
            'labels'             => $labels,
            'description'        => esc_html__( 'Description.', 'construz' ),
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'show_in_rest'       => true,
            'menu_icon'          => 'dashicons-admin-tools',
            'supports'           => array( 'title','thumbnail','editor','excerpt','elementor' ),
            'rewrite'            => array( 'slug' => 'all-classs' ),
        );
        register_post_type( 'construz_class', $args );
    }

    // Class Category
    public function construz_class_category() {

        $labels = array(
            'name'                       => esc_html__( 'Categories', 'taxonomy general name', 'construz' ),
            'singular_name'              => esc_html__( 'Category', 'taxonomy singular name', 'construz' ),
            'search_items'               => esc_html__( 'Search Categorys', 'construz' ),
            'popular_items'              => esc_html__( 'Popular Categorys', 'construz' ),
            'all_items'                  => esc_html__( 'All Categorys', 'construz' ),
            'parent_item'                => null,
            'parent_item_colon'          => null,
            'edit_item'                  => esc_html__( 'Edit Category', 'construz' ),
            'update_item'                => esc_html__( 'Update Category', 'construz' ),
            'add_new_item'               => esc_html__( 'Add New Category', 'construz' ),
            'new_item_name'              => esc_html__( 'New Category Name', 'construz' ),
            'separate_items_with_commas' => esc_html__( 'Separate Categorys with commas', 'construz' ),
            'add_or_remove_items'        => esc_html__( 'Add or remove Categorys', 'construz' ),
            'choose_from_most_used'      => esc_html__( 'Choose from the most used Categorys', 'construz' ),
            'not_found'                  => esc_html__( 'No Categorys found.', 'construz' ),
            'menu_name'                  => esc_html__( 'Categories', 'construz' ),
        );

        $args = array(
            'hierarchical'          => true,
            'labels'                => $labels,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'update_count_callback' => '_update_post_term_count',
            'query_var'             => true,
            'show_in_rest'          => true,
            'rewrite'               => array( 'slug' => 'class-category' ),
        );
        register_taxonomy( 'class_category', 'construz_class', $args );
    }
    // Add new taxonomy, NOT hierarchical (like tags)
    public function construz_class_tags(){
    
        $labels = array(
            'name'                       => esc_html__( 'Tags', 'taxonomy general name', 'construz' ),
            'singular_name'              => esc_html__( 'Tag', 'taxonomy singular name', 'construz' ),
            'search_items'               => esc_html__( 'Search Tags', 'construz' ),
            'popular_items'              => esc_html__( 'Popular Tags', 'construz' ),
            'all_items'                  => esc_html__( 'All Tags', 'construz' ),
            'parent_item'                => null,
            'parent_item_colon'          => null,
            'edit_item'                  => esc_html__( 'Edit Tag', 'construz' ),
            'update_item'                => esc_html__( 'Update Tag', 'construz' ),
            'add_new_item'               => esc_html__( 'Add New Tag', 'construz' ),
            'new_item_name'              => esc_html__( 'New Tag Name', 'construz' ),
            'separate_items_with_commas' => esc_html__( 'Separate Tags with commas', 'construz' ),
            'add_or_remove_items'        => esc_html__( 'Add or remove Tags', 'construz' ),
            'choose_from_most_used'      => esc_html__( 'Choose from the most used Tags', 'construz' ),
            'not_found'                  => esc_html__( 'No Tags found.', 'construz' ),
            'menu_name'                  => esc_html__( 'Tags', 'construz' ),
        );

        $args = array(
            'hierarchical'          => false,
            'labels'                => $labels,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'update_count_callback' => '_update_post_term_count',
            'query_var'             => true,
            'show_in_rest'          => true,
            'rewrite'               => array( 'slug' => 'class-tag' ),
        );
        register_taxonomy( 'class_tag', 'construz_class', $args );
        
    }

    /*----------  Teachers ----------*/ 
    public function construz_teachers() 
    {
        $labels = array(
            'name'               => esc_html__( 'Teachers', 'post Category general name', 'construz' ),
            'singular_name'      => esc_html__( 'Teacher', 'post Category singular name', 'construz' ),
            'menu_name'          => esc_html__( 'Teachers', 'admin menu', 'construz' ),
            'name_admin_bar'     => esc_html__( 'Teacher', 'add new on admin bar', 'construz' ),
            'add_new'            => esc_html__( 'Add New', 'Teacher', 'construz' ),
            'add_new_item'       => esc_html__( 'Add New Teacher', 'construz' ),
            'new_item'           => esc_html__( 'New Teacher', 'construz' ),
            'edit_item'          => esc_html__( 'Edit Teacher', 'construz' ),
            'view_item'          => esc_html__( 'View Teacher', 'construz' ),
            'all_items'          => esc_html__( 'All Teachers', 'construz' ),
            'search_items'       => esc_html__( 'Search Teachers', 'construz' ),
            'parent_item_colon'  => esc_html__( 'Parent Teachers:', 'construz' ),
            'not_found'          => esc_html__( 'No Teachers found.', 'construz' ),
            'not_found_in_trash' => esc_html__( 'No Teachers found in Trash.', 'construz' ),
        );

        $args = array(
            'labels'             => $labels,
            'description'        => esc_html__( 'Description.', 'construz' ),
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => null,
            'show_in_rest'       => true,
            'menu_icon'          => 'dashicons-businessman',
            'supports'           => array( 'title','thumbnail','editor','excerpt','elementor' ),
            'rewrite'            => array( 'slug' => 'all-teachers' ),
        );
        register_post_type( 'construz_teacher', $args );
    }

    // Teacher Category
    public function construz_teachers_category() {

        $labels = array(
            'name'                       => esc_html__( 'Categories', 'taxonomy general name', 'construz' ),
            'singular_name'              => esc_html__( 'Category', 'taxonomy singular name', 'construz' ),
            'search_items'               => esc_html__( 'Search Categorys', 'construz' ),
            'popular_items'              => esc_html__( 'Popular Categorys', 'construz' ),
            'all_items'                  => esc_html__( 'All Categorys', 'construz' ),
            'parent_item'                => null,
            'parent_item_colon'          => null,
            'edit_item'                  => esc_html__( 'Edit Category', 'construz' ),
            'update_item'                => esc_html__( 'Update Category', 'construz' ),
            'add_new_item'               => esc_html__( 'Add New Category', 'construz' ),
            'new_item_name'              => esc_html__( 'New Category Name', 'construz' ),
            'separate_items_with_commas' => esc_html__( 'Separate Categorys with commas', 'construz' ),
            'add_or_remove_items'        => esc_html__( 'Add or remove Categorys', 'construz' ),
            'choose_from_most_used'      => esc_html__( 'Choose from the most used Categorys', 'construz' ),
            'not_found'                  => esc_html__( 'No Categorys found.', 'construz' ),
            'menu_name'                  => esc_html__( 'Categories', 'construz' ),
        );

        $args = array(
            'hierarchical'          => true,
            'labels'                => $labels,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'update_count_callback' => '_update_post_term_count',
            'query_var'             => true,
            'show_in_rest'          => true,
            'rewrite'               => array( 'slug' => 'teacher-category' ),
        );
        register_taxonomy( 'teacher_category', 'construz_teacher', $args );
    }
    // Add new taxonomy, NOT hierarchical (like tags)
    public function construz_teachers_tags(){
    
        $labels = array(
            'name'                       => esc_html__( 'Tags', 'taxonomy general name', 'construz' ),
            'singular_name'              => esc_html__( 'Tag', 'taxonomy singular name', 'construz' ),
            'search_items'               => esc_html__( 'Search Tags', 'construz' ),
            'popular_items'              => esc_html__( 'Popular Tags', 'construz' ),
            'all_items'                  => esc_html__( 'All Tags', 'construz' ),
            'parent_item'                => null,
            'parent_item_colon'          => null,
            'edit_item'                  => esc_html__( 'Edit Tag', 'construz' ),
            'update_item'                => esc_html__( 'Update Tag', 'construz' ),
            'add_new_item'               => esc_html__( 'Add New Tag', 'construz' ),
            'new_item_name'              => esc_html__( 'New Tag Name', 'construz' ),
            'separate_items_with_commas' => esc_html__( 'Separate Tags with commas', 'construz' ),
            'add_or_remove_items'        => esc_html__( 'Add or remove Tags', 'construz' ),
            'choose_from_most_used'      => esc_html__( 'Choose from the most used Tags', 'construz' ),
            'not_found'                  => esc_html__( 'No Tags found.', 'construz' ),
            'menu_name'                  => esc_html__( 'Tags', 'construz' ),
        );

        $args = array(
            'hierarchical'          => false,
            'labels'                => $labels,
            'show_ui'               => true,
            'show_admin_column'     => true,
            'update_count_callback' => '_update_post_term_count',
            'query_var'             => true,
            'show_in_rest'          => true,
            'rewrite'               => array( 'slug' => 'teacher-tag' ),
        );
        register_taxonomy( 'teacher_tag', 'construz_teacher', $args );
    }

}
$Construz_StydyInstance = new ConstruzCustomPosts;

