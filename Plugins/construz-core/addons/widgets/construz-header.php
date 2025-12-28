<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Repeater;
use \Elementor\Utils;
/**
 *
 * Button Widget .
 *
 */
class Construz_Header extends Widget_Base {

	public function get_name() {
		return 'construz_header';
	}

	public function get_title() {
		return __( 'Construz Header', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}

    private function get_available_menus() {

        $menus = wp_get_nav_menus();

        $options = [];

        foreach ( $menus as $menu ) {

            $options[$menu->slug] = $menu->name;

        }

        return $options;

    }

	protected function register_controls() {

        // layout
        $this->start_controls_section('layout_section',
            [
                'label' => __('Layout', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'header_layout',
            [
                'label' => esc_html__('Select Layout', 'construz'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'layout-1' => esc_html__('Layout 1', 'construz'),
                    'layout-2' => esc_html__('Layout 2', 'construz'),
                    'layout-3' => esc_html__('Layout 3', 'construz'),
                ],
                'default' => 'layout-1',
            ]
        );
        $this->end_controls_section();

        // Logo
        $this->start_controls_section('logo_section',
            [
                'label' => __('Logo', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
			'logo_type',
			[
				'label' => __( 'Logo Type', 'construz' ),
				'type'  => Controls_Manager::SELECT,
				'default' => 'dark',
				'options' => [
					'dark'   => __( 'Dark', 'construz' ),
					'white'  => __( 'White', 'construz' ),
					'custom' => __( 'Custom', 'construz' ),
				],
			]
        );
        $this->add_control(
            'image',
            [
                'label' => __('Choose logo', 'construz'),
                'type'  => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
                'condition' => [
                    'logo_type' => 'custom',
                ]
            ]
        );
        $this->end_controls_section();

        // header top
        $this->start_controls_section('header_top_section',
            [
                'label' => __('Header Top', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
                'condition' => [
					'header_layout' => 'layout-1',
				],
            ]
        );
        $this->add_control(
            'time_text',
            [
                'label' => esc_html__( 'Email', 'construz' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'Mon - Sat / 8am : 12pm', 'construz' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'address_text',
            [
                'label' => esc_html__( 'Address', 'construz' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( '96 Jones Street, New York, USA', 'construz' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
            'address_url',
            [
                'label' => esc_html__( 'Address link', 'construz' ),
                'type' => Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
                'label_block' => true,
            ]
        );     
        
        $this->start_controls_tabs(
            'social_icon_tabs'
        );
        $this->start_controls_tab(
            'social_icons_tab',
            [
                'label' => esc_html__( 'Social Icons', 'construz' ),
            ]
        );

        $this->add_control(
            'icon01_select',
            [
                'label' => __('Icon select', 'construz'),
                'type' => Controls_Manager::SELECT2,
                'options' => construz_icon_list_options(),
                'default' => 'facebook-fill',
                'label_block' => true,

            ]
        );
        $this->add_control(
            'icon02_select',
            [
                'label' => __('Icon select', 'construz'),
                'type' => Controls_Manager::SELECT2,
                'options' => construz_icon_list_options(),
                'default' => 'twitter-x-fill',
                'label_block' => true,

            ]
        );
        $this->add_control(
            'icon03_select',
            [
                'label' => __('Icon select', 'construz'),
                'type' => Controls_Manager::SELECT2,
                'options' => construz_icon_list_options(),
                'default' => 'instagram-line',
                'label_block' => true,

            ]
        );
        $this->add_control(
            'icon04_select',
            [
                'label' => __('Icon select', 'construz'),
                'type' => Controls_Manager::SELECT2,
                'options' => construz_icon_list_options(),
                'default' => 'linkedin-fill',
                'label_block' => true,

            ]
        );
        $this->end_controls_tab();

        $this->start_controls_tab(
            'social_icon_url_tab',
            [
                'label' => esc_html__( 'Url', 'construz' ),
            ]
        );
        $this->add_control(
            'icon01_url',
            [
                'label' => esc_html__( 'Icon 01 Url', 'construz' ),
                'type' => Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
                'label_block' => true,
            ]
        );
        $this->add_control(
            'icon02_url',
            [
                'label' => esc_html__( 'Icon 02 Url', 'construz' ),
                'type' => Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
                'label_block' => true,
            ]
        );
        $this->add_control(
            'icon03_url',
            [
                'label' => esc_html__( 'Icon 03 Url', 'construz' ),
                'type' => Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
                'label_block' => true,
            ]
        );
        $this->add_control(
            'icon04_url',
            [
                'label' => esc_html__( 'Icon 04 Url', 'construz' ),
                'type' => Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
                'label_block' => true,
            ]
        );
        $this->end_controls_tab();
        $this->end_controls_tabs();   
        $this->end_controls_section();

        // Menu
        $this->start_controls_section('menu_section',
            [
                'label' => __('Menu', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'use_main_menu',
            [
                'label'        => __( 'Use Main Menu', 'construz' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'construz' ),
                'label_off'    => __( 'No', 'construz' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );
        $menus = $this->get_available_menus();

        if ( !empty( $menus ) ) {
            $this->add_control(
                'primary_menu',
                [
                    'label'        => __( 'Menu', 'header-footer-elementor' ),
                    'type'         => Controls_Manager::SELECT,
                    'options'      => $menus,
                    'default'      => array_keys( $menus )[0],
                    'save_default' => true,
                    'separator'    => 'after',
                    'description'  => sprintf( __( 'Go to the <a href="%s" target="_blank">Menus screen</a> to manage your menus.', 'header-footer-elementor' ), admin_url( 'nav-menus.php' ) ),
                    'condition'    => [
                        'use_main_menu!' => 'yes',
                    ],
                ]
            );
        } else {
            $this->add_control(
                'menu',
                [
                    'type'            => Controls_Manager::RAW_HTML,
                    'raw'             => sprintf( __( '<strong>There are no menus in your site.</strong><br>Go to the <a href="%s" target="_blank">Menus screen</a> to create one.', 'header-footer-elementor' ), admin_url( 'nav-menus.php?action=edit&menu=0' ) ),
                    'separator'       => 'after',
                    'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
                ]
            );
        }
        $this->end_controls_section();

        // Button
        $this->start_controls_section('button_section',
            [
                'label' => __('Button', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'btn_text',
            [
                'label' => esc_html__( 'Button Text', 'construz' ),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__( 'GET IN TOUCH ', 'construz' ),
                'label_block' => true,
            ]
        );
        $this->add_control(
			'btn_icon',
			[
				'label' => __('Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-right-up-line',
					'library' => 'solid',
				],
			]
		);
        $this->add_control(
            'btn_url',
            [
                'label' => esc_html__( 'Button link', 'construz' ),
                'type' => Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
                'label_block' => true,
            ]
        );
        $this->end_controls_section();

        // Side info
        $this->start_controls_section('side_info_section',
            [
                'label' => __('Side Info', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'construz_Offcanvas_builder',
            [
                'label'     => __( 'Select Offcanvas', 'construz' ),
                'type'      => Controls_Manager::SELECT,
                'options'   => $this->construz_offcanvas_one(),
                'default'	=> ''
            ]
        );
        $this->end_controls_section();

        // Mobile Menu
        $this->start_controls_section('mobile_menu_section',
            [
                'label' => __('Mobile Menu', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'mobile_menu_logo',
            [
                'label' => esc_html__( 'Mobile Logo', 'construz' ),
                'type' =>  Controls_Manager::MEDIA,
                'default' => [
                    'url' =>  Utils::get_placeholder_image_src(),
                ],
            ]
        );
        $this->end_controls_section();

        // Iconbox 
        $this->start_controls_section('iconbox_section',
            [
                'label' => __('Iconbox', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );
        $this->add_control(
            'iconbox_bg',
            [
                'label' => __('Background Image', 'construz'),
                'type'  => Controls_Manager::MEDIA,
                'default' => [
                    'url' => '',
                ],
            ]
        );
        $this->add_control(
			'icon_text',
			[
				'label' 	=> __( 'Text', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
                'default'  	=> __( 'Call us any time', 'construz' )
			]
        );
        $this->add_control(
			'icon_nmbr',
			[
				'label' 	=> __( 'Number', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
                'default'  	=> __( '+123 556 8824', 'construz' )
			]
        );
        $this->add_control(
			'nmbr_url',
			[
				'label' => __('URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
        $this->end_controls_section();

        // Logo style
        $this->start_controls_section(
			'logo_style',
			[
				'label' 	=> __( 'Logo', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
                'condition' => [
					'header_layout' => 'layout-3',
				],
			]
        );
        $this->add_control(
			'logo_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout4 .menu-area .logo-bg3' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->end_controls_section();

        // Full Header style
        $this->start_controls_section(
			'full_header_style',
			[
				'label' 	=> __( 'Full Header', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
                'condition' => [
					'header_layout' => 'layout-3',
				],
			]
        );
        $this->add_control(
			'full_header_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout4 .sticky-wrapper' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'full_header_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .header-layout4 .sticky-wrapper',

			]
		);
        $this->end_controls_section();

        // Social Icons style
        $this->start_controls_section(
			'social_icon_style',
			[
				'label' 	=> __( 'Social Icons', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
                'condition' => [
					'header_layout' => 'layout-1',
				],
			]
        );
        $this->add_control(
			'social_icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .social-links a i' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .header-layout1 .social-links a svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'social_icon_hover_color',
			[
				'label' 		=> __( 'Icon Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .social-links a:hover i' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .header-layout1 .social-links a:hover svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'social_icon_bg_color',
			[
				'label' 		=> __( 'Icon bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .social-links a' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'social_icon_hover_bg_color',
			[
				'label' 		=> __( 'Hover bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .social-links a:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
			'social_icon_size',
			[
				'label' => esc_html__( 'Size', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 30,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .header-layout1 .social-links a i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .header-layout1 .social-links a svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'social_icon_box_size',
			[
				'label' => __('Icon Box Size', 'construz'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'devices' => ['desktop', 'tablet', 'mobile'],
				'desktop_default' => [
					'size' => 30,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}}  .header-layout1 .social-links a' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_responsive_control(
			'social_icon_border_radius',
			[
				'label' => __('Icon Border Radius', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .header-layout1 .social-links a' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
        $this->end_controls_section();

        // Menu style
        $this->start_controls_section(
			'menu_style',
			[
				'label' 	=> __( 'Menu', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'menu_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .main-menu a' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'menu_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .main-menu > ul > li > a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'menu_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .main-menu a',
			]
		);
        $this->add_responsive_control(
			'menu_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .main-menu > ul > li > a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
        $this->add_responsive_control(
			'menu_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .main-menu > ul > li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
        $this->end_controls_section();

        // Sub Menu style
        $this->start_controls_section(
			'sub_menu_style',
			[
				'label' 	=> __( 'Sub Menu', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'sub_menu_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .main-menu ul.sub-menu a' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'sub_menu_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .main-menu a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'sub_menu_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .main-menu ul.sub-menu a',
			]
		);
        $this->end_controls_section();

        // Header Top style
        $this->start_controls_section(
			'header_top_style',
			[
				'label' 	=> __( 'Header Top', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
                'condition' => [
					'header_layout' => 'layout-1',
				],
			]
        );
        $this->add_control(
			'top_icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-links li > i' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'top_icon_bg_color',
			[
				'label' 		=> __( 'Icon bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-links li > i' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
			'top_icon_size',
			[
				'label' => esc_html__( 'Icon Size', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 30,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .header-links li > i' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'top_icon_box_size',
			[
				'label' => __('Icon Box Size', 'construz'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'devices' => ['desktop', 'tablet', 'mobile'],
				'desktop_default' => [
					'size' => 30,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}}  .header-links li > i' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_control(
			'text_color',
			[
				'label' 		=> __( 'Text Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-links li, .header-links span, .header-links p, .header-links a' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'text_hover_color',
			[
				'label' 		=> __( 'Text Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-links a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Text Typography', 'construz'),
				'selector' => '{{WRAPPER}} .header-links li, .header-links span, .header-links p, .header-links a',
			]
		);
        $this->add_control(
			'top_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .header-top' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'top_box_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .header-layout1 .header-top',

			]
		);
        $this->end_controls_section();

        // Button style
        $this->start_controls_section(
			'button_style_section',
			[
				'label' 	=> __( 'Button Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'button_color',
			[
				'label' 		=> __( 'Button Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_color_hover',
			[
				'label' 		=> __( 'Button Color Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_bg_color',
			[
				'label' 		=> __( 'Button Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_bg_color_hover',
			[
				'label' 		=> __( 'Button Background Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn::after' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .btn::before' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'btn_icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn i' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'btn-icon_size',
			[
				'label' => esc_html__( 'Size', 'construz' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 30,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
            'btn_icon_gap',
            [
                'label' => __( 'Icon Gap', 'construz' ),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'size' => 15,
                ],
                'selectors' => [
                    '{{WRAPPER}} .btn' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'btn_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .btn',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'button_hover_border',
				'label' 	=> __( 'Hover Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .btn:hover',
			]
		);

        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'button_typography',
				'label' 	=> __( 'Button Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .btn',
			]
        );

        $this->add_responsive_control(
			'button_margin',
			[
				'label' 		=> __( 'Button Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
        );

        $this->add_responsive_control(
			'button_padding',
			[
				'label' 		=> __( 'Button Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .header-button .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
        $this->add_responsive_control(
			'button_border_radius',
			[
				'label' 		=> __( 'Button Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' 		=> 'button_box_shadow',
				'label' 	=> __( 'Box Shadow', 'construz' ),
				'selector' 	=> '{{WRAPPER}} .btn',
			]
		);
        $this->end_controls_section();

        // Search style
        $this->start_controls_section(
			'search_style_section',
			[
				'label' 	=> __( 'Search Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'search_icon_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .search-btn.simple-icon i' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'search_icon_color_hover',
			[
				'label' 		=> __( 'Color Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .search-btn.simple-icon i:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'search_icon_size',
			[
				'label' => esc_html__( 'Size', 'construz' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 30,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .search-btn.simple-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

        // Tab style
        $this->start_controls_section(
			'tab_style_section',
			[
				'label' 	=> __( 'Tab Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'tab_icon_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .sidebar-btn.simple-icon i' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'tab_icon_color_hover',
			[
				'label' 		=> __( 'Color Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .sidebar-btn.simple-icon i:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'tab_icon_size',
			[
				'label' => esc_html__( 'Size', 'construz' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 30,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .sidebar-btn.simple-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

        // Iconbox style
        $this->start_controls_section(
			'iconbox_style_section',
			[
				'label' 	=> __( 'Iconbox Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'iconbox_icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .navbar-right-desc .icon-btn i' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'iconbox_icon_bg_color',
			[
				'label' 		=> __( 'Icon bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .navbar-right-desc .icon-btn' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
			'iconbox_icon_size',
			[
				'label' => esc_html__( 'Size', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 30,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .header-layout1 .navbar-right-desc .icon-btn i' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'iconbox_icon_box_size',
			[
				'label' => __('Icon Box Size', 'construz'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'devices' => ['desktop', 'tablet', 'mobile'],
				'selectors' => [
					'{{WRAPPER}}  .header-layout1 .navbar-right-desc .icon-btn' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_control(
			'iconbox_text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .navbar-right-desc .navbar-right-desc-details .title' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'iconbox_text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .header-layout1 .navbar-right-desc .navbar-right-desc-details .title',
			]
		);
        $this->add_responsive_control(
            'iconbox_text_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .header-layout1 .navbar-right-desc .navbar-right-desc-details .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_control(
			'iconbox_nmbr_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .navbar-right-desc .navbar-right-desc-details .link' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'iconbox_nmbr_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .header-layout1 .navbar-right-desc a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'iconbox_nmbr_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .header-layout1 .navbar-right-desc .navbar-right-desc-details .link',
			]
		);
        $this->end_controls_section();



    }

    // Offcanvas Public function
    public function construz_offcanvas_one(){

        $construz_post_query = new \WP_Query( array(
            'post_type'				=> 'construz_off_build',
            'posts_per_page'	    => -1,
        ) );

        $construz_tab_builder_title_title = array();
        $construz_tab_builder_title_title[''] = __( 'Select a Title','construz');

        while( $construz_post_query->have_posts() ) {
            $construz_post_query->the_post();
            $construz_tab_builder_title_title[ get_the_ID() ] =  get_the_title();
        }
        wp_reset_postdata();
        return $construz_tab_builder_title_title;
    }

    // construz get logo  
    public function construz_get_site_logo( $logo_type = 'dark'  ) {
        $logo = '';
        $construz = get_option('construz_opt');
        $logo_url = '';
        if ( 'dark' ==  $logo_type && isset( $construz['logo']['url'] ) ) {
            $logo_url = esc_url($construz['logo']['url']);
            $logo = '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr(get_bloginfo('title')) . '" class="dark-logo">';

        } else if ( 'white' ==  $logo_type && isset($construz['white_logo']['url'])) {
            $logo_url = esc_url($construz['white_logo']['url']);
            $logo = '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr(get_bloginfo('title')) . '" class="white-logo">';
        } else {
            if ( has_custom_logo() ) {
                $core_logo_id = get_theme_mod('custom_logo');
                $logo_url = wp_get_attachment_image_src($core_logo_id, 'full');
                $logo = '<img src="' . esc_url($logo_url[0]) . '" alt="' . esc_attr(get_bloginfo('title')) . '">';
            } else {

                $logo = '<h2 class="navbar-brand__regular">' . get_bloginfo('name') . '</h2>';

            }
        }
        return $logo;
    }

    // Render
	protected function render() {

        $settings = $this->get_settings_for_display();
        $layout = $settings['header_layout'];

        if ( 'yes' == $settings['use_main_menu'] ) {
            $args = [
                'theme_location'  => 'primary-menu',
                'container'      => false, 
                'menu_id'        => false, 
                'menu_class'     => false, 
            ];
        } else {
            $args = [
                // 'theme_location'        => 'main-menu',
                'menu'            => $settings['primary_menu'],
                'container'      => false, 
                'menu_id'        => false, 
                'menu_class'     => false, 
            ];
        }

        ?>
            <?php
                if ( $layout) {
                    include('header/'.$layout.'.php');
                }
            ?> 
    
        <?php
    
    }
    

}
$widgets_manager->register( new \Construz_Header() );