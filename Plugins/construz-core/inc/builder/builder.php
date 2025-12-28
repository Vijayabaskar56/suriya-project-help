<?php
    /**
     * Class For Builder
     */
    class ConstruzBuilder{

        function __construct(){
            // register admin menus
        	add_action( 'admin_menu', [$this, 'register_settings_menus'] );

            // Custom Footer Builder With Post Type
			add_action( 'init',[ $this,'post_type' ],0 );

 		    add_action( 'elementor/frontend/after_enqueue_scripts', [ $this,'widget_scripts'] );

			add_filter( 'single_template', [ $this, 'load_canvas_template' ] );

            add_action( 'elementor/element/wp-page/document_settings/after_section_end', [ $this,'construz_add_elementor_page_settings_controls' ],10,2 );

		}

		public function widget_scripts( ) {
			wp_enqueue_script( 'construz-core',CONSTRUZ_PLUGDIRURI.'assets/js/construz-core.js',array( 'jquery' ),'1.0',true );
		}


        public function construz_add_elementor_page_settings_controls( \Elementor\Core\DocumentTypes\Page $page ){

			$page->start_controls_section(
                'construz_header_option',
                [
                    'label'     => __( 'Header Option', 'construz' ),
                    'tab'       => \Elementor\Controls_Manager::TAB_SETTINGS,
                ]
            );


            $page->add_control(
                'construz_header_style',
                [
                    'label'     => __( 'Header Option', 'construz' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => [
    					'prebuilt'             => __( 'Pre Built', 'construz' ),
    					'header_builder'       => __( 'Header Builder', 'construz' ),
    				],
                    'default'   => 'prebuilt',
                ]
			);

            $page->add_control(
                'construz_header_builder_option',
                [
                    'label'     => __( 'Header Name', 'construz' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => $this->construz_header_choose_option(),
                    'condition' => [ 'construz_header_style' => 'header_builder'],
                    'default'	=> ''
                ]
            );

            $page->end_controls_section();

            $page->start_controls_section(
                'construz_footer_option',
                [
                    'label'     => __( 'Footer Option', 'construz' ),
                    'tab'       => \Elementor\Controls_Manager::TAB_SETTINGS,
                ]
            );
            $page->add_control(
    			'construz_footer_choice',
    			[
    				'label'         => __( 'Enable Footer?', 'construz' ),
    				'type'          => \Elementor\Controls_Manager::SWITCHER,
    				'label_on'      => __( 'Yes', 'construz' ),
    				'label_off'     => __( 'No', 'construz' ),
    				'return_value'  => 'yes',
    				'default'       => 'yes',
    			]
    		);
            $page->add_control(
                'construz_footer_style',
                [
                    'label'     => __( 'Footer Style', 'construz' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => [
    					'prebuilt'             => __( 'Pre Built', 'construz' ),
    					'footer_builder'       => __( 'Footer Builder', 'construz' ),
    				],
                    'default'   => 'prebuilt',
                    'condition' => [ 'construz_footer_choice' => 'yes' ],
                ]
            );
            $page->add_control(
                'construz_footer_builder_option',
                [
                    'label'     => __( 'Footer Name', 'construz' ),
                    'type'      => \Elementor\Controls_Manager::SELECT,
                    'options'   => $this->construz_footer_choose_option(),
                    'condition' => [ 'construz_footer_style' => 'footer_builder','construz_footer_choice' => 'yes' ],
                    'default'	=> ''
                ]
            );

			$page->end_controls_section();

        }

		public function register_settings_menus(){
			add_menu_page(
				esc_html__( 'Construz Builder', 'construz' ),
            	esc_html__( 'Construz Builder', 'construz' ),
				'manage_options',
				'construz',
				[$this,'register_settings_contents__settings'],
				'dashicons-admin-site',
				2
			);

			add_submenu_page('construz', esc_html__('Footer Builder', 'construz'), esc_html__('Footer Builder', 'construz'), 'manage_options', 'edit.php?post_type=construz_footer');
			add_submenu_page('construz', esc_html__('Header Builder', 'construz'), esc_html__('Header Builder', 'construz'), 'manage_options', 'edit.php?post_type=construz_header');
			add_submenu_page('construz', esc_html__('Tab Builder', 'construz'), esc_html__('Tab Builder', 'construz'), 'manage_options', 'edit.php?post_type=construz_tab_build');
			add_submenu_page('construz', esc_html__('OFF Canvas Builder', 'construz'), esc_html__('OFF Canvas Builder', 'construz'), 'manage_options', 'edit.php?post_type=construz_off_build');
		}

		// Callback Function
		public function register_settings_contents__settings(){
            echo '<h2>';
			    echo esc_html__( 'Welcome To Header And Footer Builder Of This Theme','construz' );
            echo '</h2>';
		}

		public function post_type() {

			$labels = array(
				'name'               => __( 'Footer', 'construz' ),
				'singular_name'      => __( 'Footer', 'construz' ),
				'menu_name'          => __( 'Construz Footer Builder', 'construz' ),
				'name_admin_bar'     => __( 'Footer', 'construz' ),
				'add_new'            => __( 'Add New', 'construz' ),
				'add_new_item'       => __( 'Add New Footer', 'construz' ),
				'new_item'           => __( 'New Footer', 'construz' ),
				'edit_item'          => __( 'Edit Footer', 'construz' ),
				'view_item'          => __( 'View Footer', 'construz' ),
				'all_items'          => __( 'All Footer', 'construz' ),
				'search_items'       => __( 'Search Footer', 'construz' ),
				'parent_item_colon'  => __( 'Parent Footer:', 'construz' ),
				'not_found'          => __( 'No Footer found.', 'construz' ),
				'not_found_in_trash' => __( 'No Footer found in Trash.', 'construz' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);

			register_post_type( 'construz_footer', $args );

			$labels = array(
				'name'               => __( 'Header', 'construz' ),
				'singular_name'      => __( 'Header', 'construz' ),
				'menu_name'          => __( 'Construz Header Builder', 'construz' ),
				'name_admin_bar'     => __( 'Header', 'construz' ),
				'add_new'            => __( 'Add New', 'construz' ),
				'add_new_item'       => __( 'Add New Header', 'construz' ),
				'new_item'           => __( 'New Header', 'construz' ),
				'edit_item'          => __( 'Edit Header', 'construz' ),
				'view_item'          => __( 'View Header', 'construz' ),
				'all_items'          => __( 'All Header', 'construz' ),
				'search_items'       => __( 'Search Header', 'construz' ),
				'parent_item_colon'  => __( 'Parent Header:', 'construz' ),
				'not_found'          => __( 'No Header found.', 'construz' ),
				'not_found_in_trash' => __( 'No Header found in Trash.', 'construz' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);

			register_post_type( 'construz_header', $args );

            $labels = array(
				'name'               => __( 'Tab Builder', 'construz' ),
				'singular_name'      => __( 'Tab Builder', 'construz' ),
				'menu_name'          => __( 'Construz Tab Builder', 'construz' ),
				'name_admin_bar'     => __( 'Tab Builder', 'construz' ),
				'add_new'            => __( 'Add New', 'construz' ),
				'add_new_item'       => __( 'Add New Tab Builder', 'construz' ),
				'new_item'           => __( 'New Tab Builder', 'construz' ),
				'edit_item'          => __( 'Edit Tab Builder', 'construz' ),
				'view_item'          => __( 'View Tab Builder', 'construz' ),
				'all_items'          => __( 'All Tab Builder', 'construz' ),
				'search_items'       => __( 'Search Tab Builder', 'construz' ),
				'parent_item_colon'  => __( 'Parent Tab Builder:', 'construz' ),
				'not_found'          => __( 'No Tab Builder found.', 'construz' ),
				'not_found_in_trash' => __( 'No Tab Builder found in Trash.', 'construz' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);
			register_post_type( 'construz_tab_build', $args );

			//Off Canvas builder
            $labels = array(
				'name'               => __( 'Off Canvas Builder', 'construz' ),
				'singular_name'      => __( 'Off Canvas Builder', 'construz' ),
				'menu_name'          => __( 'Construz Off Canvas Builder', 'construz' ),
				'name_admin_bar'     => __( 'Off Canvas Builder', 'construz' ),
				'add_new'            => __( 'Add New', 'construz' ),
				'add_new_item'       => __( 'Add New Off Canvas Builder', 'construz' ),
				'new_item'           => __( 'New Off Canvas Builder', 'construz' ),
				'edit_item'          => __( 'Edit Off Canvas Builder', 'construz' ),
				'view_item'          => __( 'View Off Canvas Builder', 'construz' ),
				'all_items'          => __( 'All Off Canvas Builder', 'construz' ),
				'search_items'       => __( 'Search Off Canvas Builder', 'construz' ),
				'parent_item_colon'  => __( 'Parent Off Canvas Builder:', 'construz' ),
				'not_found'          => __( 'No Off Canvas Builder found.', 'construz' ),
				'not_found_in_trash' => __( 'No Off Canvas Builder found in Trash.', 'construz' ),
			);

			$args = array(
				'labels'              => $labels,
				'public'              => true,
				'rewrite'             => false,
				'show_ui'             => true,
				'show_in_menu'        => false,
				'show_in_nav_menus'   => false,
				'exclude_from_search' => true,
				'capability_type'     => 'post',
				'hierarchical'        => false,
				'supports'            => array( 'title', 'elementor' ),
			);
			register_post_type( 'construz_off_build', $args );

		}

		function load_canvas_template( $single_template ) {

			global $post;

			if ( 'construz_footer' == $post->post_type || 'construz_header' == $post->post_type || 'construz_tab_build' == $post->post_type || 'construz_off_build' == $post->post_type  ) {

				$elementor_2_0_canvas = ELEMENTOR_PATH . '/modules/page-templates/templates/canvas.php';

				if ( file_exists( $elementor_2_0_canvas ) ) {
					return $elementor_2_0_canvas;
				} else {
					return ELEMENTOR_PATH . '/includes/page-templates/canvas.php';
				}
			}

			return $single_template;
		}

        public function construz_footer_choose_option(){

			$construz_post_query = new WP_Query( array(
				'post_type'			=> 'construz_footer',
				'posts_per_page'	    => -1,
			) );

			$construz_builder_post_title = array();
			$construz_builder_post_title[''] = __('Select a Footer','Construz');

			while( $construz_post_query->have_posts() ) {
				$construz_post_query->the_post();
				$construz_builder_post_title[ get_the_ID() ] =  get_the_title();
			}
			wp_reset_postdata();

			return $construz_builder_post_title;

		}

		public function construz_header_choose_option(){

			$construz_post_query = new WP_Query( array(
				'post_type'			=> 'construz_header',
				'posts_per_page'	    => -1,
			) );

			$construz_builder_post_title = array();
			$construz_builder_post_title[''] = __('Select a Header','Construz');

			while( $construz_post_query->have_posts() ) {
				$construz_post_query->the_post();
				$construz_builder_post_title[ get_the_ID() ] =  get_the_title();
			}
			wp_reset_postdata();

			return $construz_builder_post_title;

        }

    }

    $builder_execute = new ConstruzBuilder();