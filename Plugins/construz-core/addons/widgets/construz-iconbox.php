<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\HEADING;
use \Elementor\Repeater;
/**
 *
 * Image Widget .
 *
 */
class Construz_IconBox extends Widget_Base {

	public function get_name() {
		return 'construz_iconbox';
	}
 
	public function get_title() {
		return __( 'Construz Iconbox', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'iconbox_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'box_layout',
			[
				'label' => __( 'Style', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'style-one',
				'options' => [
					'style-one' => __( 'Style 1', 'construz' ),
					'style-two' => __( 'Style 2', 'construz' ),
                    'style-three' => __( 'Style 3', 'construz' ),
                    'style-four' => __( 'Style 4', 'construz' ),
                    'style-five' => __( 'Style 5', 'construz' ),
				],
			]
		);
		$this->add_responsive_control(
			'icon_position',
			[
				'label' => __( 'Icon Position', 'construz' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'row' => [
						'title' => __( 'Left', 'construz' ),
						'icon' => 'eicon-h-align-left',
					],
					'column' => [
						'title' => __( 'Top', 'construz' ),
						'icon' => 'eicon-v-align-top',
					],
					'row-reverse' => [
						'title' => __( 'Right', 'construz' ),
						'icon' => 'eicon-h-align-right',
					],
				],
				'default' => 'row',
				'selectors' => [
					'{{WRAPPER}} .iconbox-style01' => 'flex-direction: {{VALUE}};',
					'{{WRAPPER}} .about-grid-wrap' => 'flex-direction: {{VALUE}};',
				],
				'condition' => [
					'box_layout' => ['style-one', 'style-two'],
				],
			]
		);
		$this->add_responsive_control(
			'icon_alignment',
			[
				'label' => __( 'Icon Alignment', 'construz' ),
				'type' => \Elementor\Controls_Manager::CHOOSE,
				'options' => [
					'flex-start' => [
						'title' => __( 'Top', 'construz' ),
						'icon' => 'eicon-v-align-top',
					],
					'center' => [
						'title' => __( 'Center', 'construz' ),
						'icon' => 'eicon-v-align-middle',
					],
					'flex-end' => [
						'title' => __( 'Bottom', 'construz' ),
						'icon' => 'eicon-v-align-bottom',
					],
				],
				'default' => 'center',
				'selectors' => [
					'{{WRAPPER}} .iconbox-style01' => 'align-items: {{VALUE}};',
					'{{WRAPPER}} .about-grid-wrap' => 'align-items: {{VALUE}};',
				],
				'condition' => [
					'box_layout' => ['style-one', 'style-two'],
				],
			]
		);
        $this->add_control(
			'icon',
			[
				'label' => __('Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'fas fa-star',
					'library' => 'solid',
				],
				'condition' => [
					'box_layout' => 'style-one',
				],
			]
		);
        $this->add_control(
			'image',
			[
				'label'    => __( 'Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'box_layout' => ['style-two', 'style-three', 'style-five'],
				],
			]
		);	
		$this->add_control(
			'icon_number',
			[
				'label' => __('Number', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('01', 'construz'),
				'condition' => [
					'box_layout' => ['style-four', 'style-three'],
				],
			]
		);
        $this->add_responsive_control(
			'title_position',
			[
				'label' => __( 'Title Position', 'construz' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'column' => [
						'title' => __( 'Top', 'construz' ),
						'icon' => 'eicon-v-align-top',
					],
					'column-reverse' => [
						'title' => __( 'Bottom', 'construz' ),
						'icon' => 'eicon-v-align-bottom',
					],
				],
				'default' => 'column',
				'selectors' => [
					'{{WRAPPER}} .iconbox-content' => 'flex-direction: {{VALUE}};',
					'{{WRAPPER}} .about-grid-details' => 'flex-direction: {{VALUE}};',
					'{{WRAPPER}} .process-grid-details' => 'flex-direction: {{VALUE}};',
					'{{WRAPPER}} .service-card_content' => 'flex-direction: {{VALUE}};',
					'{{WRAPPER}} .service-card_content' => 'flex-direction: {{VALUE}};',
				],
				'condition' => [
					'box_layout' => ['style-one', 'style-two', 'style-four', 'style-five'],
				],
			]
		);
        $this->add_control(
			'title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Easy Intragition', 'construz')
			]
		);
        $this->add_control(
			'title_url',
			[
				'label' => __('URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
		$this->add_control(
			'description',
			[
				'label' => __('Description', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __('Lorem ipsum dolor sit amet, consetetur sadipscing elitr love it', 'construz')
			]
		);
        $this->add_responsive_control(
			'alignment',
			[
				'label' 	=> __( 'Alignment', 'construz' ),
				'type' 		=> Controls_Manager::CHOOSE,
				'options' 	=> [
					'left' 		=> [
						'title' 	=> __( 'Left', 'construz' ),
						'icon' 		=> 'fa fa-align-left',
					],
					'center' 	=> [
						'title' 	=> __( 'Center', 'construz' ),
						'icon' 		=> 'fa fa-align-center',
					],
					'right' 	=> [
						'title' 	=> __( 'Right', 'construz' ),
						'icon' 		=> 'fa fa-align-right',
					],
				],
				'selectors' 	=> [
					'{{WRAPPER}} .iconbox-style01' => 'text-align: {{VALUE}}',
					'{{WRAPPER}} .about-grid-wrap' => 'text-align: {{VALUE}}',
					'{{WRAPPER}} .process-grid' => 'text-align: {{VALUE}}',
					'{{WRAPPER}} .service-card style4' => 'text-align: {{VALUE}}',
				],
				'toggle' 		=> true,
				'condition' => [
					'box_layout' => ['style-one', 'style-two', 'style-four', 'style-five'],
				],
			]
		);
		$this->end_controls_section();

		// Icon style
        $this->start_controls_section(
			'icon_style_section',
			[
				'label' 	=> __( 'Icon', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
					'box_layout' => 'style-one',
				],
			]
        );
        $this->add_control(
			'icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .iconbox-style01 .iconbox-icon i' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .iconbox-style01 .iconbox-icon svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_hover_color',
			[
				'label' 		=> __( 'Icon Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .iconbox-style01 .iconbox-icon:hover i' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .iconbox-style01 .iconbox-icon:hover svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_bg_color',
			[
				'label' 		=> __( 'Icon bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .iconbox-style01 .iconbox-icon' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_hover_bg_color',
			[
				'label' 		=> __( 'Hover bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .iconbox-style01 .iconbox-icon:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
			'icon_size',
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
					'{{WRAPPER}} .iconbox-style01 .iconbox-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .iconbox-style01 .iconbox-icon svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'icon_box_size',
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
					'{{WRAPPER}}  .iconbox-style01 .iconbox-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_responsive_control(
			'icon_border_radius',
			[
				'label' => __('Icon Border Radius', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'default'	=>	[
					'top' => '10',
					'right' => '10',
					'bottom' => '10',
					'left' => '10'
				],
				'selectors' => [
					'{{WRAPPER}} .iconbox-style01 .iconbox-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
        $this->add_responsive_control(
			'icon_gap',
			[
				'label' => __('Gap', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'default'	=>	[
					'top' => '10',
					'right' => '10',
					'bottom' => '10',
					'left' => '10'
				],
				'selectors' => [
					'{{WRAPPER}} .iconbox-style01 .iconbox-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

		// Image style
		$this->start_controls_section(
			'img_style_section',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
					'box_layout' => 'style-two',
				],
			]
        );
		$this->add_responsive_control(
			'img_width',
			[
				'label' 		=> __( 'Image Width', 'construz' ),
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
					'{{WRAPPER}} .about-grid-wrap .icon img' => 'width: {{SIZE}}{{UNIT}};',
                ],

			]
		);
		$this->add_responsive_control(
			'img_box_size',
			[
				'label' => __('Image Box Size', 'construz'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'devices' => ['desktop', 'tablet', 'mobile'],
				'desktop_default' => [
					'size' => 50,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}}  .about-grid-wrap .icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				]
			]
		);
		$this->add_responsive_control(
			'img_box_width',
			[
				'label' => __('Image Box Width', 'construz'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'devices' => ['desktop', 'tablet', 'mobile'],
				'selectors' => [
					'{{WRAPPER}}  .about-grid-wrap .icon' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'img_box_height',
			[
				'label' => __('Image Box Height', 'construz'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'devices' => ['desktop', 'tablet', 'mobile'],
				'selectors' => [
					'{{WRAPPER}}  .about-grid-wrap .icon' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
            'enable_filter',
            [
                'label' => __( 'Default Hover Color', 'construz' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'construz' ),
                'label_off' => __( 'No', 'construz' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$this->add_control(
			'img_box_bg',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .about-grid-wrap .icon' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'img_box_bg_hover',
			[
				'label' 	=> __( 'Background Hover Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .about-grid-wrap:hover .icon' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'img_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .about-grid-wrap .icon',
			]
		);
		$this->add_responsive_control(
			'img_box_border_radius',
			[
				'label' 		=> __( 'Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .about-grid-wrap .icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'img_box_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .about-grid-wrap .icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'img_box_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .about-grid-wrap .icon' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->end_controls_section();

		// Icon Number style
        $this->start_controls_section(
			'icon_number_style',
			[
				'label' 	=> __( 'Number', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
					'box_layout' => ['style-three', 'style-four'],
				],
			]
        );
		$this->add_control(
			'icon_number_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card.style5 .service-card-number' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'icon_number_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card.style5 .service-card-number',
			]
		);
		$this->end_controls_section();

		// Title Style
        $this->start_controls_section(
			'title_style_section',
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
					'{{WRAPPER}} .iconbox-style01 .iconbox-content h4, .iconbox-style01 .iconbox-content h4 a' => 'color: {{VALUE}}',
					'{{WRAPPER}} .about-grid-wrap .about-grid-details h4, .about-grid-wrap .about-grid-details h4 a' => 'color: {{VALUE}}',
					'{{WRAPPER}} .process-grid .process-grid-title, .process-grid .process-grid-title a' => 'color: {{VALUE}}',
					'{{WRAPPER}} .service-card_title, .service-card_title a' => 'color: {{VALUE}}',
					'{{WRAPPER}} .service-card.style5 .service-card_title, .service-card.style5 .service-card_title a' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'title_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .iconbox-style01 .iconbox-content h4:hover, .iconbox-style01 .iconbox-content h4 a:hover' => 'color: {{VALUE}}',
					'{{WRAPPER}} .about-grid-wrap .about-grid-details h4:hover, .about-grid-wrap .about-grid-details h4 a:hover' => 'color: {{VALUE}}',
					'{{WRAPPER}} .process-grid .process-grid-title:hover, .process-grid .process-grid-title a:hover' => 'color: {{VALUE}}',
					'{{WRAPPER}} .service-card_title:hover, .service-card_title a:hover' => 'color: {{VALUE}}',
					'{{WRAPPER}} .service-card.style5 .service-card_title:hover, .service-card.style5 .service-card_title a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Title Typography', 'construz'),
				'selector' => '{{WRAPPER}} .iconbox-style01 .iconbox-content h4',
				'condition' => [
					'box_layout' => 'style-one',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography_stwo',
				'label' => __('Title Typography', 'construz'),
				'selector' => '{{WRAPPER}} .about-grid-wrap .about-grid-details h4',
				'condition' => [
					'box_layout' => 'style-two',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography_sthree',
				'label' => __('Title Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card.style5 .service-card_title',
				'condition' => [
					'box_layout' => 'style-three',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography_sfour',
				'label' => __('Title Typography', 'construz'),
				'selector' => '{{WRAPPER}} .process-grid .process-grid-title',
				'condition' => [
					'box_layout' => 'style-four',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography_sfive',
				'label' => __('Title Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card_title',
				'condition' => [
					'box_layout' => 'style-five',
				],
			]
		);
        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Title margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .iconbox-style01 .iconbox-content h4' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .about-grid-wrap .about-grid-details h4' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .process-grid .process-grid-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .service-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .service-card.style5 .service-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->end_controls_section();

		// Text Style
        $this->start_controls_section(
			'text_style_section',
			[
				'label' 	=> __( 'Description', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .iconbox-style01 .iconbox-content p' => 'color: {{VALUE}}',
					'{{WRAPPER}} .about-grid-wrap .about-grid-details p' => 'color: {{VALUE}}',
					'{{WRAPPER}} .process-grid .process-grid-text' => 'color: {{VALUE}}',
					'{{WRAPPER}} .service-card.style4 .service-card_text' => 'color: {{VALUE}}',
					'{{WRAPPER}} .service-card.style5 .service-card_text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .iconbox-style01 .iconbox-content p',
				'condition' => [
					'box_layout' => 'style-one',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography_stwo',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .about-grid-wrap .about-grid-details p',
				'condition' => [
					'box_layout' => 'style-two',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography_sthree',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card.style5 .service-card_text',
				'condition' => [
					'box_layout' => 'style-three',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography_sfour',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .process-grid .process-grid-text',
				'condition' => [
					'box_layout' => 'style-four',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography_sfive',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card.style4 .service-card_text',
				'condition' => [
					'box_layout' => 'style-five',
				],
			]
		);
        $this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .iconbox-style01 .iconbox-content p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .about-grid-wrap .about-grid-details p' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .process-grid .process-grid-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .service-card.style4 .service-card_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .service-card.style5 .service-card_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->end_controls_section();

		// Box Style
        $this->start_controls_section(
			'box_style_section',
			[
				'label' 	=> __( 'Box', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
					'box_layout' => ['style-one', 'style-two', 'style-five'],
				],
			]
        );
		$this->add_control(
			'box_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .about-grid-wrap' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .iconbox-style01' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .service-card.style4' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .about-grid-wrap',
                'selector' 	=> '{{WRAPPER}} .iconbox-style01',
                'selector' 	=> '{{WRAPPER}} .service-card.style4',

			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_hover_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .about-grid-wrap:hover',
                'selector' 	=> '{{WRAPPER}} .iconbox-style01:hover',
                'selector' 	=> '{{WRAPPER}} .service-card.style4:hover',

			]
		);
		$this->add_responsive_control(
			'box_border_radius',
			[
				'label' 		=> __( 'Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .about-grid-wrap' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .iconbox-style01' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .service-card.style4' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
		$this->add_responsive_control(
			'box_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .about-grid-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .iconbox-style01' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .service-card.style4' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' 		=> 'box_shadow',
				'label' 	=> __( 'Box Shadow', 'construz' ),
				'selector' 	=> '{{WRAPPER}} .iconbox-style01',
				'selector' 	=> '{{WRAPPER}} .service-card.style4',
				'selector' 	=> '{{WRAPPER}} .about-grid-wrap',
			]
		);
		$this->end_controls_section();

	}

	protected function render() {
        $settings = $this->get_settings_for_display();
        $box_style = $settings['box_layout'];
        $target = isset($settings['title_url']['is_external']) && $settings['title_url']['is_external'] ? 'target="_blank"' : '';
		$nofollow = isset($settings['title_url']['nofollow']) ? ' rel="nofollow"' : '';
		$title_url = !empty($settings['title_url']['url']) ? $settings['title_url']['url'] : '';

		?>
            <?php
                if ($box_style) {
                    include('iconbox/'.$box_style.'.php');
                }
            ?>
	    <?php
	}
}
$widgets_manager->register( new \Construz_IconBox() );