<?php

if ( ! defined( 'ABSPATH' ) ) exit; // If this file is called directly, abort.

use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Border;
use \Elementor\Control_Media;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Icons_Manager;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Widget_Base;

class Construz_List_group extends Widget_Base {

	public function get_name() {
		return 'construz-list-groups';
	}

	public function get_title() {
		return esc_html__( 'List Group', 'construz' );
	}

	public function get_icon() {
		return 'eicon-editor-list-ol construz';
	}

	public function get_categories() {
		return [ 'construz' ];
	}

	public function get_keywords() {
		return [ 'construz', 'information', 'group', 'list', 'icon', 'socail' ];
	}

	protected function register_controls() {

		/*
		* Icon List Content
		*/
		$this->start_controls_section(
			'construz_section_list_content',
			[
				'label' => esc_html__( 'Content', 'construz' )
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
            'construz_list_icon_type',
            [
                'label' => __( 'Media Type', 'construz' ),
                'type' => Controls_Manager::CHOOSE,
                'default' => 'icon',
				'options' => [
					'icon' => [
						'title' => __( 'Icon', 'construz' ),
						'icon' => 'eicon-star',
					],
					'number' => [
						'title' => __( 'Number', 'construz' ),
						'icon' => 'eicon-number-field',
					],
					'image' => [
						'title' => __( 'Image', 'construz' ),
						'icon' => 'eicon-image',
					],
				],
				'toggle' => false,
                'style_transfer' => true,
            ]
        );

		$repeater->add_control(
			'construz_list_icon',
			[
				'label'       => __( 'Icon', 'construz' ),
				'type'        => Controls_Manager::ICONS,
				'label_block' => true,
				'separator'   =>'after',
				'default'     => [
					'value'   => 'far fa-check-circle',
					'library' => 'fa-regular'
				],
				'condition' =>[
					'construz_list_icon_type' => 'icon'
				]
			]
		);

		$repeater->add_control(
			'construz_list_icon_number',
			[
				'label'   => esc_html__( 'Number', 'construz' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( '1', 'construz' ),
				'separator'   =>'after',
				'condition' =>[
					'construz_list_icon_type' => 'number'
				]
			]
		);

		$repeater->add_control(
			'construz_list_icon_number_image',
			[
				'label' => __( 'Choose Image', 'construz' ),
				'type' => Controls_Manager::MEDIA,
				'default' => [
					'url' => Utils::get_placeholder_image_src(),
				],
				'separator'   =>'after',
				'dynamic' => [
					'active' => true,
				],
				'condition' =>[
					'construz_list_icon_type' => 'image'
				]
			]
		);

        $repeater->add_control(
			'construz_list_text',
			[
				'label'   => esc_html__( 'Text', 'construz' ),
				'type'    => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => esc_html__( 'List Text', 'construz' ),
				'dynamic' => [ 'active' => true ]
			]
		);

		$repeater->add_control(
			'construz_list_link',
			[
				'label' => __( 'List URL', 'construz' ),
				'type' => Controls_Manager::URL,
				'placeholder' => __( 'https://your-link.com', 'construz' ),
				'show_external' => true,
				'default' => [
					'url' => '',
					'is_external' => true,
					'nofollow' => true,
				],
			]
		);

		$this->add_control(
			'construz_list_group',
			[
				'label' => __( 'List Items', 'elementor' ),
				'type' 		=> Controls_Manager::REPEATER,
				'fields' 	=> $repeater->get_controls(),
				'default' => [
					[
						'construz_list_text' => __( 'List Item #1', 'elementor' ),
						'construz_list_icon' => [
							'value' => 'fas fa-check',
							'library' => 'fa-solid',
						],
					],
					[
						'construz_list_text' => __( 'List Item #2', 'elementor' ),
						'construz_list_icon' => [
							'value' => 'fas fa-check',
							'library' => 'fa-solid',
						],
					],
					[
						'construz_list_text' => __( 'List Item #3', 'elementor' ),
						'construz_list_icon' => [
							'value' => 'fas fa-check',
							'library' => 'fa-solid',
						],
					],
				],
				'title_field' => '{{{ elementor.helpers.renderIcon( this, construz_list_icon, {}, "i", "panel" ) }}}{{{ construz_list_text }}}'
			]
		);

		$this->end_controls_section();

		/*
		* Icon List Content
		*/
		$this->start_controls_section(
			'construz_section_list_style',
			[
				'label' => esc_html__( 'Container', 'construz' ),
				'tab'   => Controls_Manager::TAB_STYLE
			]
		);

		$this->add_control(
			'construz_section_list_layout',
			[
				'label' => __( 'Layout', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'layout_1',
				'options' => [
					'layout_1' => __( 'Layout 1', 'construz' ),
					'layout_2' => __( 'Layout 2', 'construz' ),
					'layout_3' => __( 'Layout 3', 'construz' ),
					'layout_4' => __( 'Layout 4', 'construz' ),
				],
			]
		);

		$this->add_responsive_control(
			'construz_section_list_alignment',
			[
				'label'       => esc_html__( 'Alignment', 'construz' ),
				'type'        => Controls_Manager::CHOOSE,
				'toggle'      => false,
				'label_block' => false,
				'options'     => [
					'construz-list-group-left'   => [
						'title' => esc_html__( 'Left', 'construz' ),
						'icon'  => 'eicon-text-align-left'
					],
					'construz-list-group-center' => [
						'title' => esc_html__( 'Center', 'construz' ),
						'icon'  => 'eicon-text-align-center'
					],
					'construz-list-group-right'  => [
						'title' => esc_html__( 'Right', 'construz' ),
						'icon'  => 'eicon-text-align-right'
					]
				],
				'selectors_dictionary' => [
					'construz-list-group-left' => 'justify-content: flex-start; text-align: left;',
					'construz-list-group-center' => 'justify-content: center; text-align: center;',
					'construz-list-group-right' => 'justify-content: flex-end; text-align: right;',
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper' => '{{VALUE}};',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item' => '{{VALUE}};',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item a' => '{{VALUE}};',
				],
				'default'     => 'construz-list-group-left',
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'            => 'construz_section_list_group_background',
				'types'           => [ 'classic', 'gradient' ],
				'selector'        => '{{WRAPPER}} .construz-list-group',
			]
		);

		$this->add_responsive_control(
			'construz_section_list_group_padding',
			[
				'label'      => __( 'Padding', 'construz' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'default'    => [
                    'top'      => '0',
                    'right'    => '0',
                    'bottom'   => '0',
                    'left'     => '0',
                    'unit'     => 'px',
                    'isLinked' => true
                ],
				'selectors'  => [
					'{{WRAPPER}} .construz-list-group' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'construz_section_list_group_border',
				'selector'  => '{{WRAPPER}} .construz-list-group'
			]
		);

		$this->add_responsive_control(
			'construz_section_list_group_radius',
			[
				'label'        => __( 'Border Radius', 'construz' ),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => [ 'px', '%', 'em' ],
				'default'      => [
					'top'      => '0',
					'right'    => '0',
					'bottom'   => '0',
					'left'     => '0',
					'unit'     => 'px'
				],
				'selectors'    => [
					'{{WRAPPER}} .construz-list-group' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'construz_section_list_group_shadow',
				'selector' => '{{WRAPPER}} .construz-list-group'
			]
		);

		$this->end_controls_section();

		/*
		* Icon List Content
		*/
		$this->start_controls_section(
			'construz_section_list_item_style',
			[
				'label' => esc_html__( 'List Item', 'construz' ),
				'tab'   => Controls_Manager::TAB_STYLE
			]
		);

		$this->add_responsive_control(
			'construz_section_list_item_padding',
			[
				'label'        => __( 'Item Margin', 'construz' ),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => [ 'px', '%', 'em' ],
				'default'      => [
					'top'      => '10',
					'right'    => '10',
					'bottom'   => '10',
					'left'     => '10',
					'unit'     => 'px'
				],
				'selectors'    => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				]
			]
		);

		$this->add_control(
			'construz_section_list_item_separator',
            [
				'label'        => __( 'Item Separator', 'construz' ),
				'type'         =>  Controls_Manager::SWITCHER,
				'label_on'     => __( 'Show', 'construz' ),
				'label_off'    => __( 'Hide', 'construz' ),
				'return_value' => 'yes',
				'default'      => 'no',
				'condition'    => [
					'construz_section_list_layout!' => 'layout_3'
				]
			]
        );

		$this->add_responsive_control(
			'construz_section_list_item_separator_height',
			[
				'label' => __( 'Separator Height', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 10,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 1,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_1 .construz-list-group-item:not(:last-child):after' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_2 .construz-list-group-item:not(:last-child):after' => 'width: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'construz_section_list_item_separator' => 'yes',
					'construz_section_list_layout!' => 'layout_3'
				]
			]
		);

		$this->add_control(
			'construz_section_list_item_separator_color',
			[
				'label' => __( 'Separator Color', 'construz' ),
				'type' => Controls_Manager::COLOR,
				'default' => '#e5e5e5',
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_1 .construz-list-group-item:not(:last-child):after' => 'background: {{VALUE}}',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_2 .construz-list-group-item:not(:last-child):after' => 'background: {{VALUE}}',
				],
				'condition' => [
					'construz_section_list_item_separator' => 'yes',
					'construz_section_list_layout!' => 'layout_3'
				]
			]
		);

		$this->add_responsive_control(
			'construz_list_item_spacing',
			[
				'label' => __( 'Item Spacing', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 50,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 10,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_3 .construz-list-group-item:not(:last-child)' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'construz_section_list_layout' => 'layout_3'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'            => 'construz_list_item_background',
				'types'           => [ 'classic', 'gradient' ],
				'selector'        => '{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_3 .construz-list-group-item',
				'condition' => [
					'construz_section_list_layout' => 'layout_3'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'construz_list_item_border',
				'selector'  => '{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_3 .construz-list-group-item',
				'fields_options'  => [
                    'border' 	  => [
                        'default' => 'solid'
                    ],
                    'width'  	  => [
                        'default' 	 => [
                            'top'    => '1',
                            'right'  => '1',
                            'bottom' => '1',
                            'left'   => '1'
                        ]
                    ],
                    'color' 	  => [
                        'default' => '#e5e5e5',
                    ]
                ],
				'condition' => [
					'construz_section_list_layout' => 'layout_3'
				]
			]
		);

		$this->add_responsive_control(
			'construz_list_item_radius',
			[
				'label'        => __( 'Border Radius', 'construz' ),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => [ 'px', '%', 'em' ],
				'default'      => [
					'top'      => '10',
					'right'    => '10',
					'bottom'   => '10',
					'left'     => '10',
					'unit'     => 'px'
				],
				'selectors'    => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_3 .construz-list-group-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				],
				'condition' => [
					'construz_section_list_layout' => 'layout_3'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'construz_list_item_shadow',
				'selector' => '{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_3 .construz-list-group-item',
				'condition' => [
					'construz_section_list_layout' => 'layout_3'
				]
			]
		);

		$this->end_controls_section();

		/*
		* Icon List Icon Style
		*/
		$this->start_controls_section(
			'construz_section_list_icon_style',
			[
				'label' => esc_html__( 'Icon', 'construz' ),
				'tab'   => Controls_Manager::TAB_STYLE
			]
		);

		$this->add_responsive_control(
			'construz_list_icon_position',
			[
				'label'       => esc_html__( 'Icon Position', 'construz' ),
				'type'        => Controls_Manager::CHOOSE,
				'toggle'      => false,
				'label_block' => false,
				'options'     => [
					'construz-icon-left'   => [
						'title' => esc_html__( 'Left', 'construz' ),
						'icon'  => 'eicon-h-align-left'
					],
					'construz-icon-center' => [
						'title' => esc_html__( 'Center', 'construz' ),
						'icon'  => 'eicon-v-align-top'
					],
					'construz-icon-right'  => [
						'title' => esc_html__( 'Right', 'construz' ),
						'icon'  => 'eicon-h-align-right'
					]
				],
				'default'     => 'construz-icon-left'
			]
		);

		$this->add_responsive_control(
			'construz_list_icon_alignment',
			[
				'label'       => esc_html__( 'Icon Vertical Alignment', 'construz' ),
				'type'        => Controls_Manager::CHOOSE,
				'toggle'      => false,
				'label_block' => false,
				'options'     => [
					'construz-icon-align-left'   => [
						'title' => esc_html__( 'Top', 'construz' ),
						'icon'  => 'eicon-v-align-top'
					],
					'construz-icon-align-center' => [
						'title' => esc_html__( 'Center', 'construz' ),
						'icon'  => 'eicon-v-align-middle'
					],
					'construz-icon-align-right'  => [
						'title' => esc_html__( 'Bottom', 'construz' ),
						'icon'  => 'eicon-v-align-bottom'
					]
				],
				'default'     => 'construz-icon-align-left',
				'selectors_dictionary' => [
					'construz-icon-align-left' => 'align-items: flex-start;',
					'construz-icon-align-center' => 'align-items: center;',
					'construz-icon-align-right' => 'align-items: flex-end;',
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item' => '{{VALUE}};',
				],
				'condition' => [
					'construz_list_icon_position!' => 'construz-icon-center'
				]
			]
		);

		$this->add_responsive_control(
			'construz_list_icon_top_alignment',
			[
				'label'       => esc_html__( 'Icon Alignment', 'construz' ),
				'type'        => Controls_Manager::CHOOSE,
				'toggle'      => false,
				'label_block' => false,
				'options'     => [
					'construz-icon-top-align-left'   => [
						'title' => esc_html__( 'Left', 'construz' ),
						'icon'  => 'eicon-v-align-top'
					],
					'construz-icon-top-align-center' => [
						'title' => esc_html__( 'Center', 'construz' ),
						'icon'  => 'eicon-v-align-middle'
					],
					'construz-icon-top-align-right'  => [
						'title' => esc_html__( 'Right', 'construz' ),
						'icon'  => 'eicon-v-align-bottom'
					]
				],
				'default'     => 'construz-icon-left',
				'selectors_dictionary' => [
					'construz-icon-top-align-left' => 'text-align: left; margin-right: auto;',
					'construz-icon-top-align-center' => 'text-align: center; margin-left: auto; margin-right: auto;',
					'construz-icon-top-align-right' => 'text-align: right; margin-left: auto;',
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon' => '{{VALUE}};',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon .construz-list-group-icon-image' => '{{VALUE}};',
				],
				'condition' => [
					'construz_list_icon_position' => 'construz-icon-center'
				]
			]
		);

		$this->add_responsive_control(
			'construz_section_list_item_icon_spacing',
			[
				'label' => __( 'Icon Right Spacing', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 10,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-text' => 'padding-left: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'construz_list_icon_position' => 'construz-icon-left'
				]
			]
		);

		$this->add_responsive_control(
			'construz_section_list_item_icon_hover_spacing',
			[
				'label' => __( 'Icon Hover Right Spacing', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 10,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item:hover .construz-list-group-text' => 'padding-left: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'construz_section_list_layout' => 'layout_4'
				]
			]
		);

		$this->add_responsive_control(
			'construz_section_list_item_icon_margin_top',
			[
				'label' => __( 'Icon Top Spacing', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 0,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group-icon' => 'margin-top: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'construz_section_list_item_icon_margin_bottom',
			[
				'label' => __( 'Icon Bottom Spacing', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 0,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group-icon' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'construz_section_list_item_icon_left_spacing',
			[
				'label' => __( 'Icon Left Spacing', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 10,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon' => 'margin-left: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'construz_list_icon_position' => 'construz-icon-right'
				]
			]
		);
		$this->add_responsive_control(
			'construz_section_list_item_icon_bottom_spacing',
			[
				'label' => __( 'Icon Bottom Spacing', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 10,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'construz_list_icon_position' => 'construz-icon-center'
				]
			]
		);

		$this->add_responsive_control(
			'construz_section_list_item_icon_size',
			[
				'label' => __( 'Icon Size', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 16,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon svg' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon .construz-list-group-icon-image' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'construz_section_list_item_icon_hover_size',
			[
				'label' => __( 'Icon Hover Size', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 16,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item:hover .construz-list-group-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item:hover .construz-list-group-icon svg' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item:hover .construz-list-group-icon .construz-list-group-icon-image' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'construz_section_list_layout' => 'layout_4'
				]
			]
		);

		$this->add_control(
			'construz_section_list_item_icon_color',
			[
				'label' => __( 'Icon Color', 'construz' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon svg path' => 'fill: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'construz_section_list_item_icon_color_hover',
			[
				'label' => __( 'Icon Color Hover', 'construz' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon:hover i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon:hover svg path' => 'fill: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'construz_section_list_item_icon_bg_color_hover',
			[
				'label' => __( 'Icon Background Hover', 'construz' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon.yes:hover' => 'background-color: {{VALUE}} !important',
				],
			]
		);

		$this->add_control(
			'construz_section_list_item_icon_border color_hover',
			[
				'label' => __( 'Icon Border Hover', 'construz' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon.yes:hover' => 'border-color: {{VALUE}} !important',
				],
			]
		);


		$this->add_responsive_control(
			'construz_section_list_item_image_radius',
			[
				'label'        => __( 'Image Radius', 'construz' ),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => [ 'px', '%', 'em' ],
				'default'      => [
					'top'      => '0',
					'right'    => '0',
					'bottom'   => '0',
					'left'     => '0',
					'unit'     => 'px'
				],
				'selectors'    => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon .construz-list-group-icon-image img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				],
			]
		);

		$this->add_control(
			'construz_list_item_icon_box_enable',
			[
				'label' => __( 'Enable Icon Box', 'construz' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => __( 'Show', 'construz' ),
				'label_off' => __( 'Hide', 'construz' ),
				'return_value' => 'yes',
				'default' => 'no',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'construz_list_item_icon_box_width',
			[
				'label' => __( 'Icon Box Width', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 40,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon.yes' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_1 .construz-list-group-item .construz-list-group-text' => 'width: calc( 100% - {{SIZE}}{{UNIT}} );',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_2 .construz-list-group-item .construz-list-group-text' => 'width: calc( 100% - {{SIZE}}{{UNIT}} );',
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper.layout_3 .construz-list-group-item .construz-list-group-text' => 'width: calc( 100% - {{SIZE}}{{UNIT}} );',
				],
				'condition' => [
					'construz_list_item_icon_box_enable' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'construz_list_item_icon_box_height',
			[
				'label' => __( 'Icon Box Height', 'construz' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
						'step' => 1,
					]
				],
				'default' => [
					'unit' => 'px',
					'size' => 40,
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon.yes' => 'height: {{SIZE}}{{UNIT}};',
				],
				'condition' => [
					'construz_list_item_icon_box_enable' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'            => 'construz_list_item_icon_box_background',
				'types'           => [ 'classic', 'gradient' ],
				'selector'        => '{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon.yes',
				'condition' => [
					'construz_list_item_icon_box_enable' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name'            => 'construz_list_item_icon_box_background_hover',
				'types'           => [ 'classic', 'gradient' ],
				'selector'        => '{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon.yes:hover',
				'condition' => [
					'construz_list_item_icon_box_enable' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'construz_list_item_icon_box_border',
				'selector'  => '{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon.yes',
				'condition' => [
					'construz_list_item_icon_box_enable' => 'yes'
				]
			]
		);

		$this->add_responsive_control(
			'construz_list_item_icon_box_radius',
			[
				'label'        => __( 'Border Radius', 'construz' ),
				'type'         => Controls_Manager::DIMENSIONS,
				'size_units'   => [ 'px', '%', 'em' ],
				'default'      => [
					'top'      => '0',
					'right'    => '0',
					'bottom'   => '0',
					'left'     => '0',
					'unit'     => 'px'
				],
				'selectors'    => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon.yes' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'
				],
				'condition' => [
					'construz_list_item_icon_box_enable' => 'yes'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'     => 'construz_list_item_icon_box_shadow',
				'selector' => '{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-icon.yes',
				'condition' => [
					'construz_list_item_icon_box_enable' => 'yes'
				]
			]
		);

		$this->end_controls_section();

		/*
		* Icon List Text
		*/
		$this->start_controls_section(
			'construz_section_list_text_style',
			[
				'label' => esc_html__( 'Text', 'construz' ),
				'tab'   => Controls_Manager::TAB_STYLE
			]
		);

		$this->add_responsive_control(
			'construz_section_list_text_alignment',
			[
				'label'       => esc_html__( 'Text Alignment', 'construz' ),
				'type'        => Controls_Manager::CHOOSE,
				'toggle'      => false,
				'label_block' => false,
				'options'     => [
					'construz-text-align-left'   => [
						'title' => esc_html__( 'Left', 'construz' ),
						'icon'  => 'eicon-text-align-left'
					],
					'construz-text-align-center' => [
						'title' => esc_html__( 'Center', 'construz' ),
						'icon'  => 'eicon-text-align-left'
					],
					'construz-text-align-right'  => [
						'title' => esc_html__( 'Right', 'construz' ),
						'icon'  => 'eicon-text-align-left'
					]
				],
				'default'     => 'construz-text-align-left',
				'selectors_dictionary' => [
					'construz-text-align-left' => 'text-align: left;',
					'construz-text-align-center' => 'text-align: center;',
					'construz-text-align-right' => 'text-align: right;',
				],
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-text' => '{{VALUE}};',
				],
				'condition' => [
					'construz_list_icon_position' => 'construz-icon-center'
				]
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'construz_section_list_text_typography',
				'label' => __( 'Typography', 'construz' ),
				'selector' => '{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-text',
			]
		);

		$this->add_control(
			'construz_section_list_text_color',
			[
				'label' => __( 'Text Color', 'construz' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item .construz-list-group-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'construz_section_list_text_hover_color',
			[
				'label' => __( 'Text Color Hover', 'construz' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .construz-list-group .construz-list-group-wrapper .construz-list-group-item:hover .construz-list-group-text' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();

	}
	protected function render() {
		$settings = $this->get_settings_for_display();

		?>
		<div class="construz-list-group">
			<ul class="construz-list-group-wrapper <?php echo $settings['construz_section_list_layout']; ?>">
				<?php foreach( $settings['construz_list_group'] as $list ) : ?>
				<?php
					$target = $list['construz_list_link']['is_external'] ? ' target="_blank"' : '';
					$nofollow = $list['construz_list_link']['nofollow'] ? ' rel="nofollow"' : '';
				?>
					<li class="construz-list-group-item <?php echo $settings['construz_list_icon_position']?>">
						<?php if ( !empty( $list['construz_list_link']['url'] ) ) { ?>
						<a href="<?php echo $list['construz_list_link']['url']; ?>" <?php echo $target; ?> <?php echo $nofollow; ?> >
						<?php } ?>
							<div class="construz-list-group-icon <?php echo $settings['construz_list_item_icon_box_enable']; ?>">
								<?php if ( $list['construz_list_icon_type'] === 'icon' && !empty($list['construz_list_icon']) ){ ?>
									<?php Icons_Manager::render_icon( $list['construz_list_icon'], [ 'aria-hidden' => 'true' ] ); ?>
								<?php } ?>
								<?php if ( $list['construz_list_icon_type'] === 'number' && !empty($list['construz_list_icon_type']) ){ ?>
									<div class="construz-list-group-icon-number">
										<?php echo $list['construz_list_icon_number']; ?>
									</div>
								<?php } ?>
								<?php if ( $list['construz_list_icon_type'] === 'image' && !empty($list['construz_list_icon_type']) ){ ?>
									<div class="construz-list-group-icon-image">
										<img src="<?php echo $list['construz_list_icon_number_image']['url'] ?>" alt="<?php echo $list['construz_list_text']; ?>">
									</div>
								<?php } ?>
							</div>
							<?php if ( !empty( $list['construz_list_text'] ) ) { ?> 
								<span class="construz-list-group-text">
									<?php echo $list['construz_list_text']; ?>
								</span>
							<?php } ?>
						<?php if ( !empty( $list['construz_list_link']['url'] ) ) { ?>
						</a>
						<?php } ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}
};
$widgets_manager->register( new \Construz_List_group() );