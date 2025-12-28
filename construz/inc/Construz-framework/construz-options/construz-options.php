<?php
    /**
     * ReduxFramework Sample Config File
     * For full documentation, please visit: http://docs.reduxframework.com/
     */

    if ( ! class_exists( 'Redux' ) ) {
        return;
    }

    // This is your option name where all the Redux data is stored.
    $opt_name = "construz_opt";

    // This line is only for altering the demo. Can be easily removed.
    $opt_name = apply_filters( 'redux_demo/opt_name', $opt_name );

    /*
     *
     * --> Used within different fields. Simply examples. Search for ACTUAL DECLARATION for field examples
     *
     */

    $sampleHTML = '';
    if ( file_exists( dirname( __FILE__ ) . '/info-html.html' ) ) {
        Redux_Functions::initWpFilesystem();

        global $wp_filesystem;

        $sampleHTML = $wp_filesystem->get_contents( dirname( __FILE__ ) . '/info-html.html' );
    }


    $alowhtml = array(
        'p' => array(
            'class' => array()
        ),
        'span' => array()
    );


    // Background Patterns Reader
    $sample_patterns_path = ReduxFramework::$_dir . '../sample/patterns/';
    $sample_patterns_url  = ReduxFramework::$_url . '../sample/patterns/';
    $sample_patterns      = array();

    if ( is_dir( $sample_patterns_path ) ) {

        if ( $sample_patterns_dir = opendir( $sample_patterns_path ) ) {
            $sample_patterns = array();

            while ( ( $sample_patterns_file = readdir( $sample_patterns_dir ) ) !== false ) {

                if ( stristr( $sample_patterns_file, '.png' ) !== false || stristr( $sample_patterns_file, '.jpg' ) !== false ) {
                    $name              = explode( '.', $sample_patterns_file );
                    $name              = str_replace( '.' . end( $name ), '', $sample_patterns_file );
                    $sample_patterns[] = array(
                        'alt' => $name,
                        'img' => $sample_patterns_url . $sample_patterns_file
                    );
                }
            }
        }
    }

    /**
     * ---> SET ARGUMENTS
     * All the possible arguments for Redux.
     * For full documentation on arguments, please refer to: https://github.com/ReduxFramework/ReduxFramework/wiki/Arguments
     * */

    $theme = wp_get_theme(); // For use with some settings. Not necessary.

    $args = array(
        // TYPICAL -> Change these values as you need/desire
        'opt_name'             => $opt_name,
        // This is where your data is stored in the database and also becomes your global variable name.
        'display_name'         => $theme->get( 'Name' ),
        // Name that appears at the top of your panel
        'display_version'      => $theme->get( 'Version' ),
        // Version that appears at the top of your panel
        'menu_type'            => 'menu',
        //Specify if the admin menu should appear or not. Options: menu or submenu (Under appearance only)
        'allow_sub_menu'       => true,
        // Show the sections below the admin menu item or not
        'menu_title'           => esc_html__( 'Construz Options', 'construz' ),
        'page_title'           => esc_html__( 'Construz Options', 'construz' ),
        // You will need to generate a Google API key to use this feature.
        // Please visit: https://developers.google.com/fonts/docs/developer_api#Auth
        'google_api_key'       => '',
        // Set it you want google fonts to update weekly. A google_api_key value is required.
        'google_update_weekly' => false,
        // Must be defined to add google fonts to the typography module
        'async_typography'     => false,
        // Use a asynchronous font on the front end or font string
        //'disable_google_fonts_link' => true,                    // Disable this in case you want to create your own google fonts loader
        'admin_bar'            => true,
        // Show the panel pages on the admin bar
        'admin_bar_icon'       => 'dashicons-portfolio',
        // Choose an icon for the admin bar menu
        'admin_bar_priority'   => 50,
        // Choose an priority for the admin bar menu
        'global_variable'      => '',
        // Set a different name for your global variable other than the opt_name
        'dev_mode'             => false,
        // Show the time the page took to load, etc
        'update_notice'        => true,
        // If dev_mode is enabled, will notify developer of updated versions available in the GitHub Repo
        'customizer'           => true,
        // Enable basic customizer support
        //'open_expanded'     => true,                    // Allow you to start the panel in an expanded way initially.
        //'disable_save_warn' => true,                    // Disable the save warning when a user changes a field

        // OPTIONAL -> Give you extra features
        'page_priority'        => null,
        // Order where the menu appears in the admin area. If there is any conflict, something will not show. Warning.
        'page_parent'          => 'themes.php',
        // For a full list of options, visit: http://codex.wordpress.org/Function_Reference/add_submenu_page#Parameters
        'page_permissions'     => 'manage_options',
        // Permissions needed to access the options panel.
        'menu_icon'            => '',
        // Specify a custom URL to an icon
        'last_tab'             => '',
        // Force your panel to always open to a specific tab (by id)
        'page_icon'            => 'icon-themes',
        // Icon displayed in the admin panel next to your menu_title
        'page_slug'            => '',
        // Page slug used to denote the panel, will be based off page title then menu title then opt_name if not provided
        'save_defaults'        => true,
        // On load save the defaults to DB before user clicks save or not
        'default_show'         => false,
        // If true, shows the default value next to each field that is not the default value.
        'default_mark'         => '',
        // What to print by the field's title if the value shown is default. Suggested: *
        'show_import_export'   => true,
        // Shows the Import/Export panel when not used as a field.

        // CAREFUL -> These options are for advanced use only
        'transient_time'       => 60 * MINUTE_IN_SECONDS,
        'output'               => true,
        // Global shut-off for dynamic CSS output by the framework. Will also disable google fonts output
        'output_tag'           => true,
        // Allows dynamic CSS to be generated for customizer and google fonts, but stops the dynamic CSS from going to the head
        // 'footer_credit'     => '',                   // Disable the footer credit of Redux. Please leave if you can help it.

        // FUTURE -> Not in use yet, but reserved or partially implemented. Use at your own risk.
        'database'             => '',
        // possible: options, theme_mods, theme_mods_expanded, transient. Not fully functional, warning!
        'use_cdn'              => true,
        // If you prefer not to use the CDN for Select2, Ace Editor, and others, you may download the Redux Vendor Support plugin yourself and run locally or embed it in your code.

        // HINTS
        'hints'                => array(
            'icon'          => 'el el-question-sign',
            'icon_position' => 'right',
            'icon_color'    => 'lightgray',
            'icon_size'     => 'normal',
            'tip_style'     => array(
                'color'   => 'red',
                'shadow'  => true,
                'rounded' => false,
                'style'   => '',
            ),
            'tip_position'  => array(
                'my' => 'top left',
                'at' => 'bottom right',
            ),
            'tip_effect'    => array(
                'show' => array(
                    'effect'   => 'slide',
                    'duration' => '500',
                    'event'    => 'mouseover',
                ),
                'hide' => array(
                    'effect'   => 'slide',
                    'duration' => '500',
                    'event'    => 'click mouseleave',
                ),
            ),
        )
    );


    Redux::setArgs( $opt_name, $args );

    /*
     * ---> END ARGUMENTS
     */


    /*
     * ---> START HELP TABS
     */

    $tabs = array(
        array(
            'id'      => 'redux-help-tab-1',
            'title'   => esc_html__( 'Theme Information 1', 'construz' ),
            'content' => esc_html__( '<p>This is the tab content, HTML is allowed.</p>', 'construz' )
        ),
        array(
            'id'      => 'redux-help-tab-2',
            'title'   => esc_html__( 'Theme Information 2', 'construz' ),
            'content' => esc_html__( '<p>This is the tab content, HTML is allowed.</p>', 'construz' )
        )
    );
    Redux::set_help_tab( $opt_name, $tabs );

    // Set the help sidebar
    $content = esc_html__( '<p>This is the sidebar content, HTML is allowed.</p>', 'construz' );
    Redux::set_help_sidebar( $opt_name, $content );


    /*
     * <--- END HELP TABS
     */


    /*
     *
     * ---> START SECTIONS
     *
     */


    // -> START General Fields
    Redux::setSection( $opt_name, array(
        'title'            => esc_html__( 'Brand Color', 'construz' ),
        'id'               => 'construz_brand_color',
        'customizer_width' => '450px',
        'icon'             => 'el el-cog',
        'fields'           => array(
            array(
                'id'       => 'construz_primary',
                'type'     => 'color',
                'title'    => esc_html__( 'Primary Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Primary Theme Color', 'construz' ),
                'default'  => '#EA5501',
            ),
            array(
                'id'       => 'construz_heading_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Heading Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Heading Color', 'construz' ),
                'default'  => '#15161C',
            ),
            array(
                'id'       => 'construz_body_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Body Text Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Body Text Color', 'construz' ),
                'default'  => '#737373',
            ),
            array(
                'id'       => 'construz_body_bg',
                'type'     => 'color',
                'title'    => esc_html__( 'White Background', 'construz' ),
                'subtitle' => esc_html__( 'Set White Bg Color', 'construz' ),
                'default'  => '#ffffff',
            ),
            array(
                'id'       => 'light_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Light Color', 'construz' ),
                'default'  => '#9fa2ad',
            ),
            array(
                'id'       => 'black_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Black Color', 'construz' ),
                'default'  => '#202020',
            ),
            array(
                'id'       => 'white_color',
                'type'     => 'color',
                'title'    => esc_html__( 'White Color', 'construz' ),
                'default'  => '#ffffff',
            ),
            array(
                'id'       => 'gray_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Gray Color', 'construz' ),
                'default'  => '#232323',
            ),
            array(
                'id'       => 'construz_smoke',
                'type'     => 'color',
                'title'    => esc_html__( 'Smoke Color', 'construz' ),
                'default'  => '#FAFAFA',
            ),
            array(
                'id'       => 'yellow_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Yellow Color', 'construz' ),
                'default'  =>  '#FFB539',
            ),
            array(
                'id'       => 'success_color',
                'type'     => 'color',
                'title'    => esc_html__( 'success Color', 'construz' ),
                'default'  => '#28a745',
            ),
            array(
                'id'       => 'error_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Error Color', 'construz' ),
                'default'  => '#dc3545',
            ),
            array(
                'id'       => 'border_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Border Color', 'construz' ),
                'default'  => '#15161c26',
            ),

        )

    ) );

    // Start Back to Top
    Redux::setSection( $opt_name, array(
        'title'            => esc_html__( 'Back To Top', 'construz' ),
        'id'               => 'construz_backtotop',
        'subsection'       => false,
        'fields'           => array(
            array(
                'id'       => 'construz_display_bcktotop',
                'type'     => 'switch',
                'title'    => esc_html__( 'Back To Top Button', 'construz' ),
                'subtitle' => esc_html__( 'Switch On to Display back to top button.', 'construz' ),
                'default'  => true,
                'on'       => esc_html__( 'Enabled', 'construz' ),
                'off'      => esc_html__( 'Disabled', 'construz' ),
            ),
            array(
                'id'       => 'construz_bcktotop_bg_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Back To Top Button Background Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Back to top button Background Color.', 'construz' ),
                'required' => array('construz_display_bcktotop','equals','1'),
                'output'   => array( 'background-color' =>'.scroll-top svg' ),
            ),
            array(
                'id'       => 'construz_bcktotop_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Back To Top Icon Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Back to top Icon Color.', 'construz' ),
                'required' => array('construz_display_bcktotop','equals','1'),
                'output'   => array( '.scroll-top:after' ),
            ),
            array(
                'id'       => 'construz_bcktotop_border_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Back To Top Button Border Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Back to top button border Color.', 'construz' ),
                'required' => array('construz_display_bcktotop','equals','1'),
                'output'   => array( 'border-color' =>'.scroll-top:after' ),
            ),
        )
    ) );

    Redux::setSection( $opt_name, array(
        'title'            => esc_html__( 'Preloader', 'construz' ),
        'id'               => 'construz_preloader',
        'subsection'       => true,
        'fields'           => array(
            array(
                'id'       => 'construz_display_preloader',
                'type'     => 'switch',
                'title'    => esc_html__( 'Preloader', 'construz' ),
                'subtitle' => esc_html__( 'Switch Enabled to Display Preloader.', 'construz' ),
                'default'  => true,
                'on'       => esc_html__('Enabled','construz'),
                'off'      => esc_html__('Disabled','construz'),
            ),
            array(
                'id'       => 'construz_preloader_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Preloader Color One', 'construz' ),
                'subtitle' => esc_html__( 'Set Preloader Color One', 'construz' ),
                'output'   => array( '.loader' ),
            ),
        )
    ));

    

    /* End General Fields */

    /* Admin Lebel Fields */
    Redux::setSection( $opt_name, array(
        'title'             => esc_html__( 'Admin Label', 'construz' ),
        'id'                => 'construz_admin_label',
        'customizer_width'  => '450px',
        'subsection'        => true,
        'fields'            => array(
            array(
                'title'     => esc_html__( 'Admin Login Logo', 'construz' ),
                'subtitle'  => esc_html__( 'It belongs to the back-end of your website to log-in to admin panel.', 'construz' ),
                'id'        => 'construz_admin_login_logo',
                'type'      => 'media',
            ),
            array(
                'title'     => esc_html__( 'Custom CSS For admin', 'construz' ),
                'subtitle'  => esc_html__( 'Any CSS your write here will run in admin.', 'construz' ),
                'id'        => 'construz_theme_admin_custom_css',
                'type'      => 'ace_editor',
                'mode'      => 'css',
                'theme'     => 'chrome',
                'full_width'=> true,
            ),
        ),
    ) );

    Redux::setSection( $opt_name, array(
        'icon'             => 'el  el-foursquare',
        'title'            => esc_html__( 'Logo', 'construz' ),
        'id'               => 'logo_settings',
        'customizer_width' => '450px',
        'fields'           => array(
            array(
                'id'       => 'logo',
                'type'     => 'media',
                'title'    => esc_html__( 'Logo', 'construz' ),
                'subtitle' => esc_html__( 'Choose the site Dark logo', 'construz' ),
                'default'  => array(
                    'url' => 'https://wp.framerpeak.com/construz/wp-content/uploads/2024/07/dark-logo.svg',
                ),
            ),
            array(
                'id'       => 'white_logo',
                'type'     => 'media',
                'title'    => esc_html__( 'White Logo', 'construz' ),
                'subtitle' => esc_html__( 'Choose the site White logo', 'construz' ),
                'default'  => array(
                    'url' => 'https://wp.framerpeak.com/construz/wp-content/uploads/2024/07/white-logo.svg',
                ),
            ),
    
        ),
    ) );

    // -> START Basic Fields
    Redux::setSection( $opt_name, array(
        'title'            => esc_html__( 'Header', 'construz' ),
        'id'               => 'construz_header',
        'customizer_width' => '400px',
        'icon'             => 'el el-credit-card',
        'fields'           => array(
            array(
                'id'       => 'construz_header_options',
                'type'     => 'button_set',
                'default'  => '1',
                'options'  => array(
                    "1"   => esc_html__('Prebuilt','construz'),
                    "2"      => esc_html__('Header Builder','construz'),
                ),
                'title'    => esc_html__( 'Header Options', 'construz' ),
                'subtitle' => esc_html__( 'Select header options.', 'construz' ),
            ),
            array(
                'id'       => 'construz_header_select_options',
                'type'     => 'select',
                'data'     => 'posts',
                'args'     => array(
                    'post_type'     => 'construz_header'
                ),
                'title'    => esc_html__( 'Header', 'construz' ),
                'subtitle' => esc_html__( 'Select header.', 'construz' ),
                'required' => array( 'construz_header_options', 'equals', '2' )
            ),

        ),
    ) );
    // -> START Header Logo
    Redux::setSection( $opt_name, array(
        'title'            => esc_html__( 'Header Logo', 'construz' ),
        'id'               => 'construz_header_logo_option',
        'subsection'       => true,
        'fields'           => array(
            array(
                'id'       => 'construz_site_logo',
                'type'     => 'media',
                'url'      => true,
                'title'    => esc_html__( 'Site Logo', 'construz' ),
                'compiler' => 'true',
                'subtitle' => esc_html__( 'Upload your site logo for header ( recommendation png format ).', 'construz' ),
            ),
            array(
                'id'       => 'construz_site_logo_dimensions',
                'type'     => 'dimensions',
                'units'    => array('px'),
                'title'    => esc_html__('Logo Dimensions (Width/Height).', 'construz'),
                'output'   => array('.header-logo .logo img'),
                'subtitle' => esc_html__('Set logo dimensions to choose width, height, and unit.', 'construz'),
            ),
            array(
                'id'       => 'construz_site_logomargin_dimensions',
                'type'     => 'spacing',
                'mode'     => 'margin',
                'output'   => array('.header-logo .logo img'),
                'units_extended' => 'false',
                'units'    => array('px'),
                'title'    => esc_html__('Logo Top and Bottom Margin.', 'construz'),
                'left'     => false,
                'right'    => false,
                'subtitle' => esc_html__('Set logo top and bottom margin.', 'construz'),
                'default'            => array(
                    'units'           => 'px'
                )
            ),
            array(
                'id'       => 'construz_text_title',
                'type'     => 'text',
                'validate' => 'html',
                'title'    => esc_html__( 'Text Logo', 'construz' ),
                'subtitle' => esc_html__( 'Write your logo text use as logo ( You can use span tag for text color ).', 'construz' ),
            )
        )
    ) );
    // -> End Header Logo

    // -> START Header Menu
    Redux::setSection( $opt_name, array(
        'title'            => esc_html__( 'Header Menu', 'construz' ),
        'id'               => 'construz_header_menu_option',
        'subsection'       => true,
        'fields'           => array(
            array(
                'id'       => 'construz_header_menu_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Menu Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Menu Color', 'construz' ),
                'output'   => array( 'color'    =>  '.menu-style1 > ul > li > a' ),
            ),
            array(
                'id'       => 'construz_header_menu_hover_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Menu Hover Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Menu Hover Color', 'construz' ),
                'output'   => array( 'color'    =>  '.menu-style1 > ul > li > a:hover' ),
            ),
            array(
                'id'       => 'construz_header_submenu_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Submenu Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Submenu Color', 'construz' ),
                'output'   => array( 'color'    =>  '.main-menu ul li ul.sub-menu li a' ),
            ),
            array(
                'id'       => 'construz_header_submenu_hover_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Submenu Hover Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Submenu Hover Color', 'construz' ),
                'output'   => array( 'color'    =>  '.main-menu ul li ul.sub-menu li a:hover' ),
            ),
            array(
                'id'       => 'construz_header_submenu_icon_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Submenu Icon Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Submenu Icon Color', 'construz' ),
                'output'   => array( 'color'    =>  '.main-menu ul li ul.sub-menu li a:before' ),
            )            
        )
    ) );
    // -> End Header Menu

     // -> START Mobile Menu
    Redux::setSection( $opt_name, array(
        'title'            => esc_html__( 'Cart Offcanvas', 'construz' ),
        'id'               => 'construz_cart_offcanvas_menu',
        'subsection'       => true,
        'fields'           => array(
            array(
                'id'       => 'construz_offcanvas_panel_bg',
                'type'     => 'background',
                'title'    => esc_html__( 'Offcanvas Panel Background', 'construz' ),
                'output'   => array('.sidemenu-wrapper .sidemenu-content'),
                'subtitle' => esc_html__( 'Set Offcanvas Panel Background Color', 'construz' ),
            ),
            array(
                'id'       => 'construz_offcanvas_product_title_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Product Title Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Product Title color.', 'construz' ),
                'output'   => array( '.widget_shopping_cart .cart_list li.mini_cart_item a' )
            ),
        )
    ) );
    // -> End Mobile Menu

    // -> START Blog Page
    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( 'Blog', 'construz' ),
        'id'         => 'construz_blog_page',
        'icon'  => 'el el-blogger',
        'fields'     => array(

            array(
                'id'       => 'construz_blog_sidebar',
                'type'     => 'image_select',
                'title'    => esc_html__( 'Layout', 'construz' ),
                'subtitle' => esc_html__( 'Choose blog layout from here. If you use this option then you will able to change three type of blog layout ( Default Left Sidebar Layour ). ', 'construz' ),
                'options'  => array(
                    '1' => array(
                        'alt' => esc_attr__('1 Column','construz'),
                        'img' => esc_url( get_template_directory_uri(). '/assets/img/no-sideber.png')
                    ),
                    '2' => array(
                        'alt' => esc_attr__('2 Column Left','construz'),
                        'img' => esc_url( get_template_directory_uri() .'/assets/img/left-sideber.png')
                    ),
                    '3' => array(
                        'alt' => esc_attr__('2 Column Right','construz'),
                        'img' => esc_url(  get_template_directory_uri() .'/assets/img/right-sideber.png' )
                    ),

                ),
                'default'  => '3'
            ),
            array(
                'id'       => 'construz_blog_grid',
                'type'     => 'image_select',
                'title'    => esc_html__( 'Post Column', 'construz' ),
                'subtitle' => esc_html__( 'Select your blog post column from here. If you use this option then you will able to select three type of blog post layout ( Default Two Column ).', 'construz' ),
                //Must provide key => value(array:title|img) pairs for radio options
                'options'  => array(
                    '1' => array(
                        'alt' => esc_attr__('1 Column','construz'),
                        'img' => esc_url( get_template_directory_uri(). '/assets/img/1column.png')
                    ),
                    '2' => array(
                        'alt' => esc_attr__('2 Column Left','construz'),
                        'img' => esc_url( get_template_directory_uri() .'/assets/img/2column.png')
                    ),
                    '3' => array(
                        'alt' => esc_attr__('2 Column Right','construz'),
                        'img' => esc_url(  get_template_directory_uri() .'/assets/img/3column.png' )
                    ),

                ),
                'default'  => '1'
            ),

            array(
                'id'      => 'construz_blog_style',
                'type'     => 'select',
                'options'  => array(
                    'blog_style_one' => esc_html__('Blog Style One','construz'),
                    'blog_style_two' => esc_html__('Blog Style Two','construz'),
                ),
                'default'  => 'blog_style_one',
                'title'   => esc_html__('Blog Style', 'construz'),
            ),
            array(
                'id'       => 'construz_blog_page_title_switcher',
                'type'     => 'switch',
                'default'  => 1,
                'on'       => esc_html__('Show','construz'),
                'off'      => esc_html__('Hide','construz'),
                'title'    => esc_html__('Blog Page Title', 'construz'),
                'subtitle' => esc_html__('Control blog page title show / hide. If you use this option then you will able to show / hide your blog page title ( Default Setting Show ).', 'construz'),
            ),
            array(
                'id'       => 'construz_blog_page_title_setting',
                'type'     => 'button_set',
                'title'    => esc_html__('Blog Page Title Setting', 'construz'),
                'subtitle' => esc_html__('Control blog page title setting. If you use this option then you can able to show default or custom blog page title ( Default Blog ).', 'construz'),
                'options'  => array(
                    "predefine"   => esc_html__('Default','construz'),
                    "custom"      => esc_html__('Custom','construz'),
                ),
                'default'  => 'predefine',
                'required' => array("construz_blog_page_title_switcher","equals","1")
            ),
            array(
                'id'       => 'construz_blog_page_custom_title',
                'type'     => 'text',
                'title'    => esc_html__('Blog Custom Title', 'construz'),
                'subtitle' => esc_html__('Set blog page custom title form here. If you use this option then you will able to set your won title text.', 'construz'),
                'required' => array('construz_blog_page_title_setting','equals','custom')
            ),
            array(
                'id'            => 'construz_blog_postExcerpt',
                'type'          => 'slider',
                'title'         => esc_html__('Blog Posts Excerpt', 'construz'),
                'subtitle'      => esc_html__('Control the number of characters you want to show in the blog page for each post.. If you use this option then you can able to control your blog post characters from here ( Default show 10 ).', 'construz'),
                "default"       => 46,
                "min"           => 0,
                "step"          => 1,
                "max"           => 100,
                'resolution'    => 1,
                'display_value' => 'text',
            ),
            array(
                'id'       => 'construz_blog_readmore_setting',
                'type'     => 'button_set',
                'title'    => esc_html__( 'Read More Text Setting', 'construz' ),
                'subtitle' => esc_html__( 'Control read more text from here.', 'construz' ),
                'options'  => array(
                    "default"   => esc_html__('Default','construz'),
                    "custom"    => esc_html__('Custom','construz'),
                ),
                'default'  => 'default',
            ),
            array(
                'id'       => 'construz_blog_custom_readmore',
                'type'     => 'text',
                'title'    => esc_html__('Read More Text', 'construz'),
                'subtitle' => esc_html__('Set read moer text here. If you use this option then you will able to set your won text.', 'construz'),
                'required' => array('construz_blog_readmore_setting','equals','custom')
            ),
            array(
                'id'       => 'construz_blog_title_color',
                'output'   => array( '.vs-blog .blog-title a'),
                'type'     => 'color',
                'title'    => esc_html__( 'Blog Title Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Blog Title Color.', 'construz' ),
            ),
            array(
                'id'       => 'construz_blog_title_hover_color',
                'output'   => array( '.vs-blog .blog-title a:hover'),
                'type'     => 'color',
                'title'    => esc_html__( 'Blog Title Hover Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Blog Title Hover Color.', 'construz' ),
            ),
            array(
                'id'       => 'construz_blog_contant_color',
                'output'   => array( '.blog-content p'),
                'type'     => 'color',
                'title'    => esc_html__( 'Blog Excerpt / Content Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Blog Excerpt / Content Color.', 'construz' ),
            ),
            array(
                'id'       => 'construz_blog_read_more_button_color',
                'output'   => array( '.blog-content .btn'),
                'type'     => 'color',
                'title'    => esc_html__( 'Read More Button Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Read More Button Color.', 'construz' ),
            ),
            array(
                'id'       => 'construz_blog_read_more_button_hover_color',
                'output'   => array( '.blog-content .btn:hover'),
                'type'     => 'color',
                'title'    => esc_html__( 'Read More Button Hover Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Read More Button Hover Color.', 'construz' ),
            ),
            array(
                'id'      => 'construz_blog_read_more_button_bg_color',
                'type'    => 'color',
                'title'    => esc_html__( 'Read More Button Background Color', 'construz' ),
                'output'  => array('background-color'   => '.blog-content .btn'),
                'subtitle' => esc_html__( 'Set Read More Button Background Color.', 'construz' ),
            ),
            array(
                'id'      => 'construz_blog_read_more_button_hover_bg_color',
                'type'    => 'color',
                'title'    => esc_html__( 'Read More Button Hover Background Color', 'construz' ),
                'output'  => array('background-color'   => '.blog-content .btn::after, .blog-content .btn::before'),
                'subtitle' => esc_html__( 'Set Read More Button Background Color.', 'construz' ),
            ),
            array(
                'id'       => 'construz_blog_pagination_color',
                'output'   => array( '.pagination li a,.pagination a i'),
                'type'     => 'color',
                'title'    => esc_html__('Blog Pagination Color', 'construz'),
                'subtitle' => esc_html__('Set Blog Pagination Color.', 'construz'),
            ),
            array(
                'id'       => 'construz_blog_pagination_hover_color',
                'output'   => array( '.pagination li a:hover,.pagination a i:hover'),
                'type'     => 'color',
                'title'    => esc_html__('Blog Pagination Hover Color', 'construz'),
                'subtitle' => esc_html__('Set Blog Pagination Hover Color.', 'construz'),
            ),
            array(
                'id'      => 'construz_blog_pagination_bg_color',
                'type'    => 'color',
                'title'    => esc_html__( 'Blog Pagination bg Color', 'construz' ),
                'output'  => array('background-color'   => '.pagination span.active, .pagination span:hover, .pagination a.active, .pagination a:hover'),
                'subtitle' => esc_html__( 'Set Blog Pagination bg Color.', 'construz' ),
            ),
        ),
    ) );

    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( 'Single Blog Page', 'construz' ),
        'id'         => 'construz_post_detail_styles',
        'subsection' => true,
        'fields'     => array(

            array(
                'id'       => 'construz_blog_single_sidebar',
                'type'     => 'image_select',
                'title'    => esc_html__( 'Layout', 'construz' ),
                'subtitle' => esc_html__( 'Choose blog single page layout from here. If you use this option then you will able to change three type of blog single page layout ( Default Left Sidebar Layour ). ', 'construz' ),
                'options'  => array(
                    '1' => array(
                        'alt' => esc_attr__('1 Column','construz'),
                        'img' => esc_url( get_template_directory_uri(). '/assets/img/no-sideber.png')
                    ),
                    '2' => array(
                        'alt' => esc_attr__('2 Column Left','construz'),
                        'img' => esc_url( get_template_directory_uri() .'/assets/img/left-sideber.png')
                    ),
                    '3' => array(
                        'alt' => esc_attr__('2 Column Right','construz'),
                        'img' => esc_url(  get_template_directory_uri() .'/assets/img/right-sideber.png' )
                    ),

                ),
                'default'  => '3'
            ),
            array(
                'id'       => 'construz_post_details_title_position',
                'type'     => 'button_set',
                'default'  => 'header',
                'options'  => array(
                    'header'        => esc_html__('On Header','construz'),
                    'below'         => esc_html__('Below Thumbnail','construz'),
                ),
                'title'    => esc_html__('Blog Post Title Position', 'construz'),
                'subtitle' => esc_html__('Control blog post title position from here.', 'construz'),
            ),
            array(
                'id'       => 'construz_post_details_custom_title',
                'type'     => 'text',
                'title'    => esc_html__('Blog Details Custom Title', 'construz'),
                'subtitle' => esc_html__('This title will show in Breadcrumb title.', 'construz'),
                'required' => array('construz_post_details_title_position','equals','below')
            ),
            array(
                'id'       => 'construz_display_post_tags',
                'type'     => 'switch',
                'title'    => esc_html__( 'Tags', 'construz' ),
                'subtitle' => esc_html__( 'Switch On to Display Tags.', 'construz' ),
                'default'  => true,
                'on'        => esc_html__('Enabled','construz'),
                'off'       => esc_html__('Disabled','construz'),
            ),
            array(
                'id'       => 'construz_post_details_share_options',
                'type'     => 'switch',
                'title'    => esc_html__('Share Options', 'construz'),
                'subtitle' => esc_html__('Control post share options from here. If you use this option then you will able to show or hide post share options.', 'construz'),
                'on'        => esc_html__('Show','construz'),
                'off'       => esc_html__('Hide','construz'),
                'default'   => '0',
            ),
            array(
                'id'       => 'construz_post_details_author_desc_trigger',
                'type'     => 'switch',
                'title'    => esc_html__('Biography Info', 'construz'),
                'subtitle' => esc_html__('Control biography info from here. If you use this option then you will able to show or hide biography info ( Default setting Show ).', 'construz'),
                'on'        => esc_html__('Show','construz'),
                'off'       => esc_html__('Hide','construz'),
                'default'   => '0',
            ),
            array(
                'id'       => 'construz_post_details_post_navigation',
                'type'     => 'switch',
                'title'    => esc_html__('Post Navigation', 'construz'),
                'subtitle' => esc_html__('Control post navigation from here. If you use this option then you will able to show or hide post navigation ( Default setting Show ).', 'construz'),
                'on'        => esc_html__('Show','construz'),
                'off'       => esc_html__('Hide','construz'),
                'default'   => false,
            ),
        )
    ));

    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( 'Meta Data', 'construz' ),
        'id'         => 'construz_common_meta_data',
        'subsection' => true,
        'fields'     => array(
            array(
                'id'       => 'construz_blog_meta_icon_color',
                'output'   => array( '.blog-meta span i'),
                'type'     => 'color',
                'title'    => esc_html__('Blog Meta Icon Color', 'construz'),
                'subtitle' => esc_html__('Set Blog Meta Icon Color.', 'construz'),
            ),
            array(
                'id'       => 'construz_blog_meta_text_color',
                'output'   => array( '.blog-meta a,.blog-meta span'),
                'type'     => 'color',
                'title'    => esc_html__( 'Blog Meta Text Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Blog Meta Text Color.', 'construz' ),
            ),
            array(
                'id'       => 'construz_blog_meta_text_hover_color',
                'output'   => array( '.blog-meta a:hover'),
                'type'     => 'color',
                'title'    => esc_html__( 'Blog Meta Hover Text Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Blog Meta Hover Text Color.', 'construz' ),
            ),
            array(
                'id'       => 'construz_display_post_date',
                'type'     => 'switch',
                'title'    => esc_html__( 'Post Date', 'construz' ),
                'subtitle' => esc_html__( 'Switch On to Display Post Date.', 'construz' ),
                'default'  => true,
                'on'        => esc_html__('Enabled','construz'),
                'off'       => esc_html__('Disabled','construz'),
            ),
            array(
                'id'       => 'construz_display_post_author',
                'type'     => 'switch',
                'title'    => esc_html__( 'Post Auhtor', 'construz' ),
                'subtitle' => esc_html__( 'Switch On to Display Post Author.', 'construz' ),
                'default'  => false,
                'on'        => esc_html__( 'Enabled', 'construz'),
                'off'       => esc_html__( 'Disabled', 'construz'),
            ),
            array(
                'id'       => 'construz_display_post_comment',
                'type'     => 'switch',
                'title'    => esc_html__( 'Comment Count', 'construz' ),
                'subtitle' => esc_html__( 'Switch On to Display Comment Count.', 'construz' ),
                'default'  => true,
                'on'        => esc_html__('Enabled','construz'),
                'off'       => esc_html__('Disabled','construz'),
            ),
            array(
                'id'       => 'construz_display_post_views',
                'type'     => 'switch',
                'title'    => esc_html__( 'Views', 'construz' ),
                'subtitle' => esc_html__( 'Switch On to Display Views.', 'construz' ),
                'default'  => true,
                'on'        => esc_html__('Enabled','construz'),
                'off'       => esc_html__('Disabled','construz'),
            ),
            array(
                'id'       => 'construz_display_post_category',
                'type'     => 'switch',
                'title'    => esc_html__( 'Category', 'construz' ),
                'subtitle' => esc_html__( 'Switch On to Display Category.', 'construz' ),
                'default'  => true,
                'on'        => esc_html__('Enabled','construz'),
                'off'       => esc_html__('Disabled','construz'),
            ),
        )
    ));

    /* Sidebar Start */
    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( 'Sidebar Options', 'construz' ),
        'id'         => 'construz_sidebar_options',
        'subsection' => true,
        'fields'     => array(
            array(
                'id'      => 'construz_sidebar_bg_color',
                'type'    => 'color',
                'title'   => esc_html__('Widgets Background Color', 'construz'),
                'output'  => array('background-color'   => '.widget')
            ),
            array(
                'id'      => 'construz_sidebar_padding_margin_box_shadow_trigger',
                'type'    => 'switch',
                'title'   => esc_html__('Widgets Custom Box Shadow/Padding/Margin/border', 'construz'),
                'on'      => esc_html__('Show','construz'),
                'off'     => esc_html__('Hide','construz'),
                'default' => false
            ),
            array(
                'id'      => 'box-shadow',
                'type'    => 'box_shadow',
                'title'   => esc_html__('Box Shadow', 'construz'),
                'units'   => array( 'px', 'em', 'rem' ),
                'output'  => ( '.sidebar-area .widget' ),
                'opacity' => true,
                'rgba'    => true,
                'required'=> array( 'construz_sidebar_padding_margin_box_shadow_trigger', 'equals' , '1' )
            ),
            array(
                'id'      => 'construz_sidebar_widget_margin',
                'type'    => 'spacing',
                'title'   => esc_html__('Widget Margin', 'construz'),
                'units'   => array('em', 'px'),
                'output'  => ( '.sidebar-area .widget' ),
                'mode'    => 'margin',
                'required'=> array( 'construz_sidebar_padding_margin_box_shadow_trigger', 'equals' , '1' )
            ),
            array(
                'id'      => 'construz_sidebar_widget_padding',
                'type'    => 'spacing',
                'title'   => esc_html__('Widget Padding', 'construz'),
                'units'   => array('em', 'px'),
                'output'  => ( '.sidebar-area .widget' ),
                'mode'    => 'padding',
                'required'=> array( 'construz_sidebar_padding_margin_box_shadow_trigger', 'equals' , '1' )
            ),
            array(
                'id'      => 'construz_sidebar_widget_border',
                'type'    => 'border',
                'title'   => esc_html__('Widget Border', 'construz'),
                'units'   => array('em', 'px'),
                'output'  => ( '.sidebar-area .widget' ),
                'all'     => false,
                'required'=> array( 'construz_sidebar_padding_margin_box_shadow_trigger', 'equals' , '1' )
            ),
            array(
                'id'      => 'construz_sidebar_widget_title_heading_tag',
                'type'     => 'select',
                'options'  => array(
                    'h1'        => esc_html__('H1','construz'),
                    'h2'        => esc_html__('H2','construz'),
                    'h3'        => esc_html__('H3','construz'),
                    'h4'        => esc_html__('H4','construz'),
                    'h5'        => esc_html__('H5','construz'),
                    'h6'        => esc_html__('H6','construz'),
                ),
                'default'  => 'h3',
                'title'   => esc_html__('Widget Title Tag', 'construz'),
            ),
            array(
                'id'      => 'construz_sidebar_widget_title_margin',
                'type'    => 'spacing',
                'title'   => esc_html__('Widget Title Margin', 'construz'),
                'mode'    => 'margin',
                'output'  => array('.sidebar-area .widget .widget_title'),
                'units'   => array('em', 'px'),
            ),
            array(
                'id'      => 'construz_sidebar_widget_title_padding',
                'type'    => 'spacing',
                'title'   => esc_html__('Widget Title Padding', 'construz'),
                'mode'    => 'padding',
                'output'  => array('.sidebar-area .widget .widget_title'),
                'units'   => array('em', 'px'),
            ),
            array(
                'id'       => 'construz_sidebar_widget_title_color',
                'output'   =>  array('.sidebar-area .widget .widget_title'),
                'type'     => 'color',
                'title'    => esc_html__('Widget Title Color', 'construz'),
                'subtitle' => esc_html__('Set Widget Title Color.', 'construz'),
            ),
            array(
                'id'       => 'construz_sidebar_widget_text_color',
                'output'   => array('.sidebar-area .widget'),
                'type'     => 'color',
                'title'    => esc_html__('Widget Text Color', 'construz'),
                'subtitle' => esc_html__('Set Widget Text Color.', 'construz'),
            ),
            array(
                'id'       => 'construz_sidebar_widget_anchor_color',
                'type'     => 'color',
                'output'   => array('.sidebar-area .widget a'),
                'title'    => esc_html__('Widget Anchor Color', 'construz'),
                'subtitle' => esc_html__('Set Widget Anchor Color.', 'construz'),
            ),
            array(
                'id'       => 'construz_sidebar_widget_anchor_hover_color',
                'type'     => 'color',
                'output'   => array('.sidebar-area .widget a:hover'),
                'title'    => esc_html__('Widget Hover Color', 'construz'),
                'subtitle' => esc_html__('Set Widget Anchor Hover Color.', 'construz'),
            )
        )
    ));
    /* Sidebar End */

    /* End blog Page */

    // -> START Page Option
    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( 'Page', 'construz' ),
        'id'         => 'construz_page_page',
        'icon'  => 'el el-file',
        'fields'     => array(
            array(
                'id'       => 'construz_page_sidebar',
                'type'     => 'image_select',
                'title'    => esc_html__( 'Select layout', 'construz' ),
                'subtitle' => esc_html__( 'Choose your page layout. If you use this option then you will able to choose three type of page layout ( Default no sidebar ). ', 'construz' ),
                //Must provide key => value(array:title|img) pairs for radio options
                'options'  => array(
                    '1' => array(
                        'alt' => esc_attr__('1 Column','construz'),
                        'img' => esc_url( get_template_directory_uri(). '/assets/img/no-sideber.png')
                    ),
                    '2' => array(
                        'alt' => esc_attr__('2 Column Left','construz'),
                        'img' => esc_url( get_template_directory_uri() .'/assets/img/left-sideber.png')
                    ),
                    '3' => array(
                        'alt' => esc_attr__('2 Column Right','construz'),
                        'img' => esc_url(  get_template_directory_uri() .'/assets/img/right-sideber.png' )
                    ),

                ),
                'default'  => '1'
            ),
            array(
                'id'       => 'construz_page_layoutopt',
                'type'     => 'button_set',
                'title'    => esc_html__('Sidebar Settings', 'construz'),
                'subtitle' => esc_html__('Set page sidebar. If you use this option then you will able to set three type of sidebar ( Default no sidebar ).', 'construz'),
                //Must provide key => value pairs for options
                'options' => array(
                    '1' => esc_html__( 'Page Sidebar', 'construz' ),
                    '2' => esc_html__( 'Blog Sidebar', 'construz' )
                 ),
                'default' => '1',
                'required'  => array('construz_page_sidebar','!=','1')
            ),
            array(
                'id'       => 'construz_page_title_switcher',
                'type'     => 'switch',
                'title'    => esc_html__('Title', 'construz'),
                'subtitle' => esc_html__('Switch enabled to display page title. Fot this option you will able to show / hide page title.  Default setting Enabled', 'construz'),
                'default'  => '1',
                'on'        => esc_html__('Enabled','construz'),
                'off'       => esc_html__('Disabled','construz'),
            ),
            array(
                'id'       => 'construz_page_title_tag',
                'type'     => 'select',
                'options'  => array(
                    'h1'        => esc_html__('H1','construz'),
                    'h2'        => esc_html__('H2','construz'),
                    'h3'        => esc_html__('H3','construz'),
                    'h4'        => esc_html__('H4','construz'),
                    'h5'        => esc_html__('H5','construz'),
                    'h6'        => esc_html__('H6','construz'),
                ),
                'default'  => 'h1',
                'title'    => esc_html__( 'Title Tag', 'construz' ),
                'subtitle' => esc_html__( 'Select page title tag. If you use this option then you can able to change title tag H1 - H6 ( Default tag H1 )', 'construz' ),
                'required' => array("construz_page_title_switcher","equals","1")
            ),
            array(
                'id'       => 'construz_allHeader_title_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Title Color', 'construz' ),
                'subtitle' => esc_html__( 'Set Title Color', 'construz' ),
                'output'   => array( 'color' => '.breadcumb-title' ),
            ),
            array(
                'id'       => 'construz_allHeader_bg',
                'type'     => 'background',
                'title'    => esc_html__( 'Background', 'construz' ),
                'output'   => array('.breadcumb-wrapper'),
                'subtitle' => esc_html__( 'Setting page header background. If you use this option then you will able to set Background Color, Background Image, Background Repeat, Background Size, Background Attachment, Background Position.', 'construz' ),
            ),
            array(
                'id'       => 'construz_breadcrumb_shape',
                'type'     => 'background',
                'title'    => esc_html__( 'Background Shape', 'construz' ),
                'output'   => array('.section-animation-shape1-1'),
                'subtitle' => esc_html__( 'Just for background shape.', 'construz' ),
            ),            
            array(
                'id'       => 'construz_enable_breadcrumb',
                'type'     => 'switch',
                'title'    => esc_html__( 'Breadcrumb Hide/Show', 'construz' ),
                'subtitle' => esc_html__( 'Hide / Show breadcrumb from all pages and posts ( Default settings hide ).', 'construz' ),
                'default'  => '1',
                'on'       => 'Show',
                'off'      => 'Hide',
            ),
            array(
                'id'       => 'construz_allHeader_breadcrumbtextcolor',
                'type'     => 'color',
                'title'    => esc_html__( 'Breadcrumb Color', 'construz' ),
                'subtitle' => esc_html__( 'Choose page header breadcrumb text color here.If you user this option then you will able to set page breadcrumb color.', 'construz' ),
                'required' => array("construz_page_title_switcher","equals","1"),
                'output'   => array( 'color' => '.breadcumb-layout1 .breadcumb-content ul li a' ),
            ),
            array(
                'id'       => 'construz_allHeader_breadcrumbtextactivecolor',
                'type'     => 'color',
                'title'    => esc_html__( 'Breadcrumb Active Color', 'construz' ),
                'subtitle' => esc_html__( 'Choose page header breadcrumb text active color here.If you user this option then you will able to set page breadcrumb active color.', 'construz' ),
                'required' => array( "construz_page_title_switcher", "equals", "1" ),
                'output'   => array( 'color' => '.breadcumb-layout1 .breadcumb-content ul li.active' ),
            ),
            array(
                'id'      => 'construz_allHeader_dividercolor',
                'type'    => 'color',
                'title'    => esc_html__( 'Breadcrumb Divider Color', 'construz' ),
                'output'  => array('background-color'   => '.breadcumb-menu li:before'),
                'subtitle' => esc_html__( 'Choose breadcrumb divider color.', 'construz' ),
            ),
        ),
    ) );
    /* End Page option */

    // -> START 404 Page

    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( '404 Page', 'construz' ),
        'id'         => 'construz_404_page',
        'icon'       => 'el el-ban-circle',
        'fields'     => array(

            array(
                'title'     => esc_html__( '404 Page Background', 'construz' ),
                'subtitle'  => esc_html__( 'Add Your 404 Page Background Image', 'construz' ),
                'id'        => 'construz_error_bg',
                'type'      => 'media',
            ),

            array(
                'title'     => esc_html__( 'Left Side Image', 'construz' ),
                'subtitle'  => esc_html__( 'Add Your 404 Page Left Side Image', 'construz' ),
                'id'        => 'construz_error_left_img',
                'type'      => 'media',
            ),

            array(
                'id'       => 'construz_fof_error_number',
                'type'     => 'text',
                'title'    => esc_html__( 'Page Error Number', 'construz' ),
                'subtitle' => esc_html__( 'Set Page Error Number', 'construz' ),
                'default'  => esc_html__( '404', 'construz' ),
            ),
            array(
                'id'       => 'construz_fof_title',
                'type'     => 'text',
                'title'    => esc_html__( 'Page Title', 'construz' ),
                'subtitle' => esc_html__( 'Set Page Title', 'construz' ),
                'default'  => esc_html__( 'Oops! That page can\'t be found.', 'construz' ),
            ),
            array(
                'id'       => 'construz_fof_subtitle',
                'type'     => 'text',
                'title'    => esc_html__( 'Page Subtitle', 'construz' ),
                'subtitle' => esc_html__( 'Set Page Subtitle ', 'construz' ),
                'default'  => esc_html__( 'The page you\'ve requested is not available.', 'construz' ),
            ),
            array(
                'id'       => 'construz_fof_btn_text',
                'type'     => 'text',
                'title'    => esc_html__( 'Button Text', 'construz' ),
                'subtitle' => esc_html__( 'Set Button Text ', 'construz' ),
                'default'  => esc_html__( 'Return To Home', 'construz' ),
            ),
            array(
                'id'       => 'construz_fof_text_color',
                'type'     => 'color',
                'output'   => array( '.error-content .error-number' ),
                'title'    => esc_html__( 'Title Color', 'construz' ),
                'subtitle' => esc_html__( 'Pick a title color', 'construz' ),
                'validate' => 'color'
            ),
            array(
                'id'       => 'construz_fof_subtitle_color',
                'type'     => 'color',
                'output'   => array( '.error-content .error-title' ),
                'title'    => esc_html__( 'Subtitle Color', 'construz' ),
                'subtitle' => esc_html__( 'Pick a subtitle color', 'construz' ),
                'validate' => 'color'
            ),
            array(
                'id'       => 'construz_fof_btn_color',
                'type'     => 'color',
                'output'   => array( '.btn' ),
                'title'    => esc_html__('Button Color', 'construz'),
                'subtitle' => esc_html__('Pick Button Color', 'construz'),
                'validate' => 'color'
            ),
            array(
                'id'       => 'construz_fof_btn_color_hover',
                'type'     => 'color',
                'output'   => array( '.btn:hover' ),
                'title'    => esc_html__( 'Button Color', 'construz'),
                'subtitle' => esc_html__( 'Pick Button Color', 'construz'),
                'validate' => 'color'
            ),
            array(
                'id'       => 'construz_fof_btn_bg_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Button Background Color', 'construz' ),
                'subtitle' => esc_html__( 'Pick Button Background Color', 'construz' ),
                'output'   => array( 'background-color' => '.btn' ),
                'validate' => 'color'
            ),
            array(
                'id'       => 'construz_fof_btn_hover_bg_color',
                'type'     => 'color',
                'title'    => esc_html__( 'Button Hover Background Color', 'construz' ),
                'subtitle' => esc_html__( 'Pick Button Hover Background Color', 'construz' ),
                'output'   => array( 'background-color' => '.btn::after, .btn::before' ),
                'validate' => 'color'
            ),
        ),
    ) );

    /* End 404 Page */
    

    // -> START Subscribe
    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( 'Subscribe', 'construz' ),
        'id'         => 'construz_subscribe_page',
        'icon'       => 'el el-eject',
        'fields'     => array(

            array(
                'id'       => 'construz_subscribe_apikey',
                'type'     => 'text',
                'title'    => esc_html__( 'Mailchimp API Key', 'construz' ),
                'subtitle' => esc_html__( 'Set mailchimp api key.', 'construz' ),
            ),
            array(
                'id'       => 'construz_subscribe_listid',
                'type'     => 'text',
                'title'    => esc_html__( 'Mailchimp List ID', 'construz' ),
                'subtitle' => esc_html__( 'Set mailchimp list id.', 'construz' ),
            ),
        ),
    ) );

    /* End Subscribe */

    // -> START Social Media

    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( 'Social', 'construz' ),
        'id'         => 'construz_social_media',
        'icon'      => 'el el-globe',
        'desc'      => esc_html__( 'Social', 'construz' ),
        'fields'     => array(
            array(
                'id'          => 'construz_social_links',
                'type'        => 'slides',
                'title'       => esc_html__('Social Profile Links', 'construz'),
                'subtitle'    => esc_html__('Add social icon and url.', 'construz'),
                'show'        => array(
                    'title'          => true,
                    'description'    => true,
                    'progress'       => false,
                    'facts-number'   => false,
                    'facts-title1'   => false,
                    'facts-title2'   => false,
                    'facts-number-2' => false,
                    'facts-title3'   => false,
                    'facts-number-3' => false,
                    'url'            => true,
                    'project-button' => false,
                    'image_upload'   => false,
                ),
                'placeholder'   => array(
                    'icon'          => esc_html__( 'Icon (example: fa fa-facebook) ','construz'),
                    'title'         => esc_html__( 'Social Icon Class', 'construz' ),
                    'description'   => esc_html__( 'Social Icon Title', 'construz' ),
                ),
            ),
        ),
    ) );

    // -> START Footer Gallery Widget
    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( 'Footer Widget', 'construz' ),
        'id'         => 'construz_gallery_media',
        'icon'      => 'el el-camera',
        'desc'      => esc_html__( 'Footer Widget', 'construz' ),
        'fields'     => array(
            array(
                'id'          => 'construz_gallery_image_widget',
                'type'        => 'slides',
                'title'       => esc_html__('Gallery Images', 'construz'),
                'show'        => array(
                    'title'          => false,
                    'description'    => false,
                    'progress'       => false,
                    'facts-number'   => false,
                    'facts-title1'   => false,  
                    'facts-title2'   => false,
                    'facts-number-2' => false,
                    'facts-title3'   => false,
                    'facts-number-3' => false,
                    'url'            => false,
                    'project-button' => false,
                    'image_upload'   => true,
                ),
            ),
        ),
    ) );

    // -> START Footer Media
    Redux::setSection( $opt_name , array(
       'title'            => esc_html__( 'Footer', 'construz' ),
       'id'               => 'construz_footer',
       'desc'             => esc_html__( 'construz Footer', 'construz' ),
       'customizer_width' => '400px',
       'icon'              => 'el el-photo',
   ) );

   Redux::setSection( $opt_name, array(
       'title'      => esc_html__( 'Pre-built Footer / Footer Builder', 'construz' ),
       'id'         => 'construz_footer_section',
       'subsection' => true,
       'fields'     => array(
            array(
               'id'       => 'construz_footer_builder_trigger',
               'type'     => 'button_set',
               'default'  => 'prebuilt',
               'options'  => array(
                   'footer_builder'        => esc_html__('Footer Builder','construz'),
                   'prebuilt'              => esc_html__('Pre-built Footer','construz'),
               ),
               'title'    => esc_html__( 'Footer Builder', 'construz' ),
            ),
            array(
               'id'       => 'construz_footer_builder_select',
               'type'     => 'select',
               'required' => array( 'construz_footer_builder_trigger','equals','footer_builder'),
               'data'     => 'posts',
               'args'     => array(
                   'post_type'     => 'construz_footer'
               ),
               'on'       => esc_html__( 'Enabled', 'construz' ),
               'off'      => esc_html__( 'Disable', 'construz' ),
               'title'    => esc_html__( 'Select Footer', 'construz' ),
               'subtitle' => esc_html__( 'First make your footer from footer custom types then select it from here.', 'construz' ),
            ),
           array(
               'id'       => 'construz_disable_footer_bottom',
               'type'     => 'switch',
               'title'    => esc_html__( 'Footer Bottom?', 'construz' ),
               'default'  => 1,
               'on'       => esc_html__('Enabled','construz'),
               'off'      => esc_html__('Disable','construz'),
               'required' => array('construz_footer_builder_trigger','equals','prebuilt'),
            ),
            array(
               'id'       => 'construz_footer_bottom_background',
               'type'     => 'color',
               'title'    => esc_html__( 'Footer Bottom Background Color', 'construz' ),
               'required' => array( 'construz_disable_footer_bottom','=','1' ),
               'output'   => array( 'background-color'   =>   '.footer-copyright' ),
            ),
            array(
               'id'       => 'construz_copyright_text',
               'type'     => 'text',
               'title'    => esc_html__( 'Copyright Text', 'construz' ),
               'subtitle' => esc_html__( 'Add Copyright Text', 'construz' ),
               'default'  => sprintf( 'Copyright <i class="fas fa-copyright"></i> %s <a  href="%s">%s</a> All Rights Reserved by <a  href="%s">%s</a>',date('Y'),esc_url('#'),__( 'Construz.','construz' ),esc_url('#'),__( 'Favdevs', 'construz' ) ),
               'required' => array( 'construz_disable_footer_bottom','equals','1' ),
            ),
            array(
               'id'       => 'construz_footer_copyright_color',
               'type'     => 'color',
               'title'    => esc_html__( 'Footer Copyright Text Color', 'construz' ),
               'subtitle' => esc_html__( 'Set footer copyright text color', 'construz' ),
               'required' => array( 'construz_disable_footer_bottom','equals','1'),
               'output'   => array( '.copyright-text' ),
            ),
            array(
               'id'       => 'construz_footer_copyright_acolor',
               'type'     => 'color',
               'title'    => esc_html__( 'Footer Copyright Ancor Color', 'construz' ),
               'subtitle' => esc_html__( 'Set footer copyright ancor color', 'construz' ),
               'required' => array( 'construz_disable_footer_bottom','equals','1'),
               'output'   => array( '.copyright-text a' ),
            ),
            array(
               'id'       => 'construz_footer_copyright_a_hover_color',
               'type'     => 'color',
               'title'    => esc_html__( 'Footer Copyright Ancor Hover Color', 'construz' ),
               'subtitle' => esc_html__( 'Set footer copyright ancor Hover color', 'construz' ),
               'required' => array( 'construz_disable_footer_bottom','equals','1'),
               'output'   => array( '.copyright-text a:hover' ),
            ),

       ),
   ) );


    /* End Footer Media */

    // -> START Custom Css
    Redux::setSection( $opt_name, array(
        'title'      => esc_html__( 'Custom Css', 'construz' ),
        'id'         => 'construz_custom_css_section',
        'icon'  => 'el el-css',
        'fields'     => array(
            array(
                'id'       => 'construz_css_editor',
                'type'     => 'ace_editor',
                'title'    => esc_html__('CSS Code', 'construz'),
                'subtitle' => esc_html__('Paste your CSS code here.', 'construz'),
                'mode'     => 'css',
                'theme'    => 'monokai',
            )
        ),
    ) );

    /* End custom css */



    if ( file_exists( dirname( __FILE__ ) . '/../README.md' ) ) {
        $section = array(
            'icon'   => 'el el-list-alt',
            'title'  => __( 'Documentation', 'construz' ),
            'fields' => array(
                array(
                    'id'       => '17',
                    'type'     => 'raw',
                    'markdown' => true,
                    'content_path' => dirname( __FILE__ ) . '/../README.md', // FULL PATH, not relative please
                    //'content' => 'Raw content here',
                ),
            ),
        );
        Redux::setSection( $opt_name, $section );
    }
    /*
     * <--- END SECTIONS
     */


    /*
     *
     * YOU MUST PREFIX THE FUNCTIONS BELOW AND ACTION FUNCTION CALLS OR ANY OTHER CONFIG MAY OVERRIDE YOUR CODE.
     *
     */

    /**
     * This is a test function that will let you see when the compiler hook occurs.
     * It only runs if a field    set with compiler=>true is changed.
     * */
    if ( ! function_exists( 'compiler_action' ) ) {
        function compiler_action( $options, $css, $changed_values ) {
            echo '<h1>The compiler hook has run!</h1>';
            echo "<pre>";
            print_r( $changed_values ); // Values that have changed since the last save
            echo "</pre>";
            //print_r($options); //Option values
            //print_r($css); // Compiler selector CSS values  compiler => array( CSS SELECTORS )
        }
    }

    /**
     * Custom function for the callback validation referenced above
     * */
    if ( ! function_exists( 'redux_validate_callback_function' ) ) {
        function redux_validate_callback_function( $field, $value, $existing_value ) {
            $error   = false;
            $warning = false;

            //do your validation
            if ( $value == 1 ) {
                $error = true;
                $value = $existing_value;
            } elseif ( $value == 2 ) {
                $warning = true;
                $value   = $existing_value;
            }

            $return['value'] = $value;

            if ( $error == true ) {
                $field['msg']    = 'your custom error message';
                $return['error'] = $field;
            }

            if ( $warning == true ) {
                $field['msg']      = 'your custom warning message';
                $return['warning'] = $field;
            }

            return $return;
        }
    }

    /**
     * Custom function for the callback referenced above
     */
    if ( ! function_exists( 'redux_my_custom_field' ) ) {
        function redux_my_custom_field( $field, $value ) {
            print_r( $field );
            echo '<br/>';
            print_r( $value );
        }
    }

    /**
     * Custom function for filtering the sections array. Good for child themes to override or add to the sections.
     * Simply include this function in the child themes functions.php file.
     * NOTE: the defined constants for URLs, and directories will NOT be available at this point in a child theme,
     * so you must use get_template_directory_uri() if you want to use any of the built in icons
     * */
    if ( ! function_exists( 'dynamic_section' ) ) {
        function dynamic_section( $sections ) {
            //$sections = array();
            $sections[] = array(
                'title'  => __( 'Section via hook', 'construz' ),
                'desc'   => __( '<p class="description">This is a section created by adding a filter to the sections array. Can be used by child themes to add/remove sections from the options.</p>', 'construz' ),
                'icon'   => 'el el-paper-clip',
                // Leave this as a blank section, no options just some intro text set above.
                'fields' => array()
            );

            return $sections;
        }
    }

    /**
     * Filter hook for filtering the args. Good for child themes to override or add to the args array. Can also be used in other functions.
     * */
    if ( ! function_exists( 'change_arguments' ) ) {
        function change_arguments( $args ) {
            //$args['dev_mode'] = true;

            return $args;
        }
    }

    /**
     * Filter hook for filtering the default value of any given field. Very useful in development mode.
     * */
    if ( ! function_exists( 'change_defaults' ) ) {
        function change_defaults( $defaults ) {
            $defaults['str_replace'] = 'Testing filter hook!';

            return $defaults;
        }
    }