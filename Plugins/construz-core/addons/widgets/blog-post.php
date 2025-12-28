<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Utils;
/**
 *
 * Button Widget .
 *
 */
class Construz_Blog_Post extends Widget_Base {

	public function get_name() {
		return 'construz_blog_post';
	}

	public function get_title() {
		return __( 'Blog Post', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'blog_settings',
			[
				'label' 	=> __( 'Blog Settings', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
			'blog_layout',
			[
				'label' => __( 'Layout', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'style-one',
				'options' => [
					'style-one' => __( 'Style 1', 'construz' ),
					'style-two' => __( 'Style 2', 'construz' ),
				],
			]
		);
		$this->add_control(
            'show_slider_settings',
            [
                'label' => __('Slider Active', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$this->add_responsive_control('per_line', [
            'label'              => __('Columns per row', 'construz'),
            'type'               => Controls_Manager::SELECT,
            'default'            => '3',
            'tablet_default'     => '6',
            'mobile_default'     => '12',
            'options'            => [
                '12' => '1',
                '6'  => '2',
                '4'  => '3',
                '3'  => '4',
            ],
            'frontend_available' => true,
            'condition'   => [ 'show_slider_settings' => '', ]
        ]);


        $this->add_responsive_control(
            'gap_bottom',
            [
                'label'          => __('Gap Bottom', 'construz'),
                'type'           => Controls_Manager::SLIDER,
                'size_units'     => ['px', '%'],
                'range'          => [
                    'px' => [
                        'min' => 0,
                        'max' => 1000,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors'      => [
                    '{{WRAPPER}} .blog-card' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
		$this->add_control(
            'blog_per_page',
            [
                'label'       => __('Numbar Of Post', 'construz'),
                'type'        => Controls_Manager::NUMBER,
                'default'     => '',
                'description' => 'use empty value show all posts',
            ]
        );
		$this->add_control(
            'post_by',
            [
                'label' => __('Post By:', 'construz'),
                'type' => Controls_Manager::SELECT,
                'default' => 'latest',
                'label_block' => true,
                'options' => array(
                    'latest'   =>   __('Latest Post', 'construz'),
                    'selected' =>   __('Selected posts', 'construz'),
                ),
            ]
        );
        $this->add_control(
            'post__in',
            [
                'label' => __('Post In', 'construz'),
                'type' => Controls_Manager::SELECT2,
                'options' => construz_get_all_posts('post'),
                'multiple' => true,
                'label_block' => true,
                'condition'   => [
					'post_by' => 'selected',
				]
            ]
        );
       
        $this->add_control(
            'orderby',
            [
                'label' => __('Order By', 'construz'),
                'type' => Controls_Manager::SELECT,
                'options' => construz_get_post_orderby_options(),
                'default' => 'date',
                'label_block' => true,

            ]
        );
        $this->add_control(
            'order',
            [
                'label' => __('Order', 'construz'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'asc' => 'Ascending',
                    'desc' => 'Descending',
                ],
                'default' => 'desc',
                'label_block' => true,

            ]
        );
        $this->end_controls_section();
		
		// Slider Settings
		$this->start_controls_section(
			'slider_settings',
			[
				'label' 	=> __( 'Slider Settings', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_responsive_control(
            'per_coulmn',
            [
                'label' => __( 'Slider Items', 'construz' ),
                'type' => Controls_Manager::SELECT,
                'default'            => 3,
                'tablet_default'     => 2,
                'mobile_default'     => 1,
                'options'            => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'frontend_available' => true,
            ]
        );
        $this->add_responsive_control(
			'gap_right_left',
			[
				'label'          => __('Row Gap(Right-Left)', 'construz'),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => ['px', '%'],
				'range'          => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'      => [
					'{{WRAPPER}} .blog-card' => 'margin-right: {{SIZE}}{{UNIT}}; margin-left: {{SIZE}}{{UNIT}};',
				],
			]
		);	
        $this->add_control(
            'dots',
            [
                'label' => __( 'Dots?', 'construz' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'construz' ),
                'label_off' => __( 'Hide', 'construz' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'drag',
            [
                'label' => __( 'Drag?', 'construz' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'construz' ),
                'label_off' => __( 'Hide', 'construz' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'autoplay',
            [
                'label' => __( 'Auto Play?', 'construz' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'construz' ),
                'label_off' => __( 'Hide', 'construz' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'autoplaytimeout',
            [
                'label' => __( 'Autoplay Timeout', 'construz' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'label_block' => true,
                'default' => '8000',
                'options' => [
                    '1000'  => __( '1 Second', 'construz' ),
                    '2000'  => __( '2 Second', 'construz' ),
                    '3000'  => __( '3 Second', 'construz' ),
                    '4000'  => __( '4 Second', 'construz' ),
                    '5000'  => __( '5 Second', 'construz' ),
                    '6000'  => __( '6 Second', 'construz' ),
                    '7000'  => __( '7 Second', 'construz' ),
                    '8000'  => __( '8 Second', 'construz' ),
                    '9000'  => __( '9 Second', 'construz' ),
                    '10000' => __( '10 Second', 'construz' ),
                    '11000' => __( '11 Second', 'construz' ),
                    '12000' => __( '12 Second', 'construz' ),
                    '13000' => __( '13 Second', 'construz' ),
                    '14000' => __( '14 Second', 'construz' ),
                    '15000' => __( '15 Second', 'construz' ),
                ],
                'condition' => [
                    'autoplay' => 'yes',
                ],
            ]
        );
        $this->end_controls_section();

		// Content Section
        $this->start_controls_section(
			'content_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
				'condition' => [
                    'blog_layout' => 'style-two',
                ],
			]
        );
        $this->add_control(
			'section_subtitle',
			[
				'label' => __('Sub Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Journal', 'construz')
			]
		);
        $this->add_control(
			'section_title_icon',
			[
				'label' => __('Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-right-down-line',
					'library' => 'solid',
				],
			]
		);
        $this->add_control(
			'section_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('News and Article', 'construz')
			]
		);
        $this->end_controls_section();

		// Blog Content
		$this->start_controls_section(
			'blog_content',
			[
				'label' 	=> __( 'Blog Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
            'show_date',
            [
                'label' => __( 'Date?', 'construz' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'construz' ),
                'label_off' => __( 'Hide', 'construz' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$this->add_control(
            'date_year',
            [
                'label' => __( 'Date Year?', 'construz' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'construz' ),
                'label_off' => __( 'Hide', 'construz' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$this->add_control(
            'show_excerpt',
            [
                'label' => __( 'Show Excerpt', 'construz' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'construz' ),
                'label_off' => __( 'Hide', 'construz' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$this->add_control(
            'show_btn',
            [
                'label' => __( 'Show Button', 'construz' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'construz' ),
                'label_off' => __( 'Hide', 'construz' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$this->add_control(
			'button_text',
			[
				'label' 	=> __( 'Button Text', 'construz' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'default'  	=> __( 'More Details', 'construz' ),
				'condition'   => [
					'show_btn' => 'yes',
				]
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
				'condition'   => [
					'show_btn' => 'yes',
				]
			]
		);
        $this->end_controls_section();

		// Image Style
        $this->start_controls_section(
			'img_style',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_responsive_control(
			'img_height',
			[
				'label' 		=> __( 'Height', 'construz' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' 	=> [ 'px', '%' ],
				'range' 		=> [
					'px' 			=> [
						'min' 			=> 0,
						'max' 			=> 1000,
						'step'			=> 1,
					],
					'%' 			=> [
						'min' 			=> 0,
						'max' 			=> 100,
						'step'			=> 1,
					],
				],
				'selectors'     => [
					'{{WRAPPER}} .blog-card .blog-img img' => 'height: {{SIZE}}{{UNIT}};',
                ],

			]
		);
        $this->end_controls_section();

		// Box Style
        $this->start_controls_section(
			'box_style',
			[
				'label' 	=> __( 'Box', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'box_bg_color',
			[
				'label' 		=> __( 'Box bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'box_hover_bg_color',
			[
				'label' 		=> __( 'Box Hover bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'box_hover_all_color',
			[
				'label' 		=> __( 'Hover All Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card:hover .blog-meta a, .blog-card:hover .blog-meta span, .blog-card:hover .blog-meta span:before, .blog-card:hover .blog-meta a:before, .blog-card:hover .blog-title a, .blog-card:hover p' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'box_hover_gradient',
			[
				'label' => __( 'Title Hover Gradient', 'construz' ),
				'type' => Controls_Manager::TEXT,
				'default' => '#ffffff,#000000', // Default gradient colors
                'label_block' => true,
				'description' => __( 'Enter two colors separated by a comma. Example: #ffffff,#ffffff', 'construz' ),
				'selectors' => [
					'{{WRAPPER}} .blog-card:hover .blog-title a' => 'background-image: linear-gradient(to left, {{VALUE}});',
				],
			]
		);
		$this->add_responsive_control(
			'box_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
        $this->end_controls_section();

		// Content Box Style
        $this->start_controls_section(
			'content_box_style',
			[
				'label' 	=> __( 'Content Box', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'content_box_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-content' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_responsive_control(
			'content_box_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
        $this->end_controls_section();

		// Date Style
        $this->start_controls_section(
			'date_style',
			[
				'label' 	=> __( 'Date', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'date_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-img .blog-date a' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'date_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-img .blog-date a' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'date_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .blog-card .blog-img .blog-date a',
			]
		);
		$this->add_responsive_control(
			'date_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-img .blog-date a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
		$this->add_responsive_control(
			'date_width',
			[
				'label' => __('Width', 'construz'),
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
					'{{WRAPPER}}  .blog-card .blog-img .blog-date a' => 'width: {{SIZE}}{{UNIT}};',
				]
			]
		);
		$this->add_responsive_control(
			'date_height',
			[
				'label' => __('Height', 'construz'),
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
					'{{WRAPPER}}  .blog-card .blog-img .blog-date a' => 'height: {{SIZE}}{{UNIT}};',
				]
			]
		);
		$this->add_responsive_control(
			'date_position_dimensions',
			[
				'label' => __( 'Position Dimensions', 'construz' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} .blog-card .blog-img .blog-date' => 'position: absolute; top: {{TOP}}{{UNIT}}; left: {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'year_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-img .blog-date .year' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'year_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-img .blog-date .year' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'year_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .blog-card .blog-img .blog-date .year',
			]
		);
        $this->end_controls_section();

		// Author Style
        $this->start_controls_section(
			'author_style',
			[
				'label' 	=> __( 'Author', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'author_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-meta a' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'author_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-meta a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'author_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .blog-meta a',
			]
		);
        $this->end_controls_section();

		// Category Style
        $this->start_controls_section(
			'category_style',
			[
				'label' 	=> __( 'Category', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'category_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-meta a' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'category_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-meta a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'category_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .blog-meta a',
			]
		);
        $this->end_controls_section();

		// Title Style
        $this->start_controls_section(
			'title_style',
			[
				'label' 	=> __( 'Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-title a' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'title_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-title a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'title_hover_gradient',
			[
				'label' => __( 'Title Hover Gradient', 'construz' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'default' => '#ffffff,#ffffff', // Default gradient colors
                'label_block' => true,
				'description' => __( 'Enter two colors separated by a comma. Example: #ffffff,#ffffff', 'construz' ),
				'selectors' => [
					'{{WRAPPER}} .blog-card:hover .blog-title a' => 'background-image: linear-gradient(to left, {{VALUE}});',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .blog-card .blog-title',
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .blog-card .blog-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

		// Text Style
        $this->start_controls_section(
			'text_style',
			[
				'label' 	=> __( 'Text', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .blog-content p' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .blog-card .blog-content p',
			]
		);
		$this->add_responsive_control(
			'text_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .blog-card .blog-content p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

		// Button Style
        $this->start_controls_section(
			'btn_style',
			[
				'label' 	=> __( 'Button', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'button_color',
			[
				'label' 		=> __( 'Button Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .btn' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_color_hover',
			[
				'label' 		=> __( 'Button Color Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .btn:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_bg_color',
			[
				'label' 		=> __( 'Button Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .btn' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_bg_color_hover',
			[
				'label' 		=> __( 'Button Background Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .btn::after' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .blog-card .btn::before' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'button_typography',
				'label' 	=> __( 'Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .blog-card .btn',
			]
        );
		$this->add_responsive_control(
			'button_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .blog-card .btn',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'hover_border',
				'label' 	=> __( 'Hover Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .blog-card .btn:hover',
			]
		);
		$this->add_control(
			'icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .blog-card .btn i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .blog-card .btn svg path' => 'path: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'icon_size',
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
					'{{WRAPPER}} .blog-card .btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .blog-card .btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// Section Subtitle style
        $this->start_controls_section(
			'section_subtitle_style',
			[
				'label' 	=> __( 'Section Subtitle', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
                    'blog_layout' => 'style-two',
                ],
			]
        );
		$this->add_control(
			'section_subtitle_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .title-area .sub-title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'section_subtitle_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .title-area .sub-title',
			]
		);
        $this->add_responsive_control(
            'section_subtitle_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .title-area .sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Section Title style
        $this->start_controls_section(
			'section_title_style',
			[
				'label' 	=> __( 'Section Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
                    'blog_layout' => 'style-two',
                ],
			]
        );
		$this->add_control(
			'section_title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .title-area .sec-title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'section_title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .title-area .sec-title',
			]
		);
        $this->end_controls_section();

        // Button Icon
        $this->start_controls_section(
			'button_style_section',
			[
				'label' 	=> __( 'Arrow Icon', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
                    'blog_layout' => 'style-two',
                ],
			]
        );
        $this->add_control(
			'section_button_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'section_button_color_hover',
			[
				'label' 		=> __( 'Color Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'section_button_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'section_button_bg_color_hover',
			[
				'label' 		=> __( 'Background Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_icon_size',
			[
				'label' => esc_html__( 'Size', 'construz' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 50,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .slick-arrow i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .slick-arrow svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'button_icon_box_size',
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
					'{{WRAPPER}}  .slick-arrow' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_responsive_control(
			'button_icon_border_radius',
			[
				'label' => __('Icon Border Radius', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .slick-arrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
        $this->end_controls_section();

    }

	protected function render() {

        $settings = $this->get_settings_for_display();

		 //this code course slider option
		 $slider_extraSetting = array(
	        'autoplay' => (!empty($settings['autoplay']) && 'yes' === $settings['autoplay']) ? true : false,
            'drag' => (!empty($settings['drag']) && 'yes' === $settings['drag']) ? true : false,
            'dots' => (!empty($settings['dots']) && 'yes' === $settings['dots']) ? true : false,
        	'autoplaytimeout' => !empty($settings['autoplaytimeout']) ? $settings['autoplaytimeout'] : '8000',

        	//this a responsive layout
            'per_coulmn' =>        (!empty($settings['per_coulmn'])) ? $settings['per_coulmn'] : 3,
            'per_coulmn_tablet' => (!empty($settings['per_coulmn_tablet'])) ? $settings['per_coulmn_tablet'] : 2,
            'per_coulmn_mobile' => (!empty($settings['per_coulmn_mobile'])) ? $settings['per_coulmn_mobile'] : 1
        );
        $jasondecode = wp_json_encode($slider_extraSetting);


        if ( ( 'yes' == $settings['show_slider_settings'] ) ) {
            $this->add_render_attribute('blog_version', 'class', ['row blog-slider']);
            $this->add_render_attribute('blog_version', 'data-settings', $jasondecode);
            $this->add_render_attribute('blog_gride_classes', 'class', ['item']);
        } else {
            $this->add_render_attribute('blog_version', 'class', ['row']);
            //gride class
            $grid_classes = [];
            $grid_classes[] = 'col-xl-' . $settings['per_line'];
            $grid_classes[] = 'col-md-' . $settings['per_line_tablet'];
            $grid_classes[] = 'col-sm-' . $settings['per_line_mobile'];
            $grid_classes = implode(' ', $grid_classes);
            $this->add_render_attribute('blog_gride_classes', 'class', [$grid_classes]);
        }


        ?>

		<?php
		// Query
		$numabr_of_post = !empty($settings['blog_per_page']) ? $settings['blog_per_page'] : -1;

		$query_args = [
			'post_type'           => 'post',
			'orderby' => $settings['orderby'],
			'order'   => $settings['order'],
			'posts_per_page'      => $numabr_of_post,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => 1,
		];

		// get_type
		if ( 'selected' === $settings['post_by'] ) {
			$query_args['post__in'] = (array)$settings['post__in'];
		}

		$the_query = new \WP_Query($query_args);

        $blog_style = $settings['blog_layout'];

		?>
			<?php
                if ($blog_style) {
                    include('blog/'.$blog_style.'.php');
                }
            ?>

		<?php

	}

}
$widgets_manager->register( new \Construz_Blog_Post() );