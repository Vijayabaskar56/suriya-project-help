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
 * Pricing Widget .
 *
 */
class Construz_Pricing_Box extends Widget_Base {

	public function get_name() {
		return 'construz_pricing_box';
	}

	public function get_title() {
		return __( 'Construz Pricing Box', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		// Tab
		$this->start_controls_section(
			'tab_section',
			[
				'label' 	=> __( 'Tab', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
            'want_price_tab',
            [
                'label' => __('Price Tab?', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$this->add_control(
			'plan01_text',
			[
				'label' => __('Plan 01 Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Monthly Plan', 'construz')
			]
		);
		$this->add_control(
			'plan02_text',
			[
				'label' => __('Plan 01 Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Yearly Plan', 'construz')
			]
		);
        $this->end_controls_section();

		// Price
		$this->start_controls_section(
			'pricing_section',
			[
				'label' 	=> __( 'Pricing', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$repeater = new Repeater();

		$repeater->add_control(
			'pricing_bg',
			[
				'label'    => __( 'Background Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'pricing_title',
			[
				'label' => __('Pricing Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Basic Plan', 'construz')
			]
		);
		$repeater->add_control(
			'pricing_text',
			[
				'label' => __('Pricing Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('What you will get in this plan', 'construz')
			]
		);
		$repeater->add_control(
			'pricing_currency',
			[
				'label' => __('Currency', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('$', 'construz')
			]
		);
		$repeater->add_control(
			'pricing_price',
			[
				'label' => __('Price', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('299', 'construz')
			]
		);
		$repeater->add_control(
			'yearly_pricing_price',
			[
				'label' => __('Yearly Price', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('599', 'construz')
			]
		);
		$repeater->add_control(
			'pricing_duration',
			[
				'label' => __('Duration', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('Month', 'construz')
			]
		);
		$repeater->add_control(
			'yearly_pricing_duration',
			[
				'label' => __('Yearly Duration', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('YEAR', 'construz')
			]
		);
		$repeater->add_control(
            'available_feature01',
            [
                'label' => __('Feature01 Unavailable?', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$repeater->add_control(
			'feature01_text',
			[
				'label' => __('Feature 01 Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('Prepare Documentation', 'construz')
			]
		);
		$repeater->add_control(
            'available_feature02',
            [
                'label' => __('Feature02 Unavailable?', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$repeater->add_control(
			'feature02_text',
			[
				'label' => __('Feature 02 Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('Brand Consistency', 'construz')
			]
		);
		$repeater->add_control(
            'available_feature03',
            [
                'label' => __('Feature03 Unavailable?', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$repeater->add_control(
			'feature03_text',
			[
				'label' => __('Feature 03 Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('Quality Control System', 'construz')
			]
		);
		$repeater->add_control(
            'available_feature04',
            [
                'label' => __('Feature04 Unavailable?', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$repeater->add_control(
			'feature04_text',
			[
				'label' => __('Feature 04 Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('Floor Plan Design', 'construz')
			]
		);
		$repeater->add_control(
            'available_feature05',
            [
                'label' => __('Feature05 Unavailable?', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$repeater->add_control(
			'feature05_text',
			[
				'label' => __('Feature 05 Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('Great Customer Support', 'construz')
			]
		);
		$repeater->add_control(
			'btn_text',
			[
				'label' => __('Button Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('GET START NOW', 'construz')
			]
		);
		$repeater->add_control(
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
		$repeater->add_control(
			'btn_url',
			[
				'label' => __('URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
		$repeater->add_control(
            'need_popular_plan',
            [
                'label' => __('Popular Plan?', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$repeater->add_control(
			'popular_plan_bg',
			[
				'label'    => __( 'Popular Plan Icon', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'popular_plan_text',
			[
				'label' => __('Popular Plan Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'default' => __('POPULAR', 'construz')
			]
		);
		$this->add_control(
			'prices',
			[
				'label' 		=> __( 'List Item', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
			]
		);
        $this->end_controls_section();

		// Tab Style
        $this->start_controls_section(
			'tab_style',
			[
				'label' 	=> __( 'Tab Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'tab_text_color',
			[
				'label' 		=> __( 'Text Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-tabs .nav-item .nav-link' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'tab_bg_color',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .pricing-tabs .nav-item .nav-link' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'tab_active_text_color',
			[
				'label' 		=> __( 'Active Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-tabs .nav-item .nav-link.active' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'tab_active_bg_color',
			[
				'label' 	=> __( 'Active Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .pricing-tabs .nav-item .nav-link.active' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'tab_typography',
				'label' 	=> __( 'Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .pricing-tabs .nav-item .nav-link',
			]
        );
		$this->add_responsive_control(
			'tab_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .pricing-tabs .nav-item .nav-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'tab_box_padding',
			[
				'label' 		=> __( 'Box Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .pricing-tabs' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'tab_border',
				'label' 	=> __( 'Box Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .pricing-tabs',
			]
		);
		$this->add_responsive_control(
            'tab_box_margin',
            [
                'label'      => __( 'Box Margin', 'construz' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .pricing-tabs' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

		// Pricing Box
        $this->start_controls_section(
			'pricing_box_style',
			[
				'label' 	=> __( 'Pricing Box', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'pricing_box_bg_color',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .pricing-card' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'pricing_box_hover_bg_color',
			[
				'label' 	=> __( 'Hover Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .pricing-card:hover' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_responsive_control(
			'pricing_box_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .pricing-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'pricing_box_border',
				'label' 	=> __( 'Box Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .pricing-card',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'pricing_box_hover_border',
				'label' 	=> __( 'Hover Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .pricing-card:hover',
			]
		);
        $this->end_controls_section();

		// Pricing Title
        $this->start_controls_section(
			'pricing_title_style',
			[
				'label' 	=> __( 'Pricing Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'pricing_title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card .pricing-card_title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'pricing_title_typography',
				'label' 	=> __( 'Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .pricing-card .pricing-card_title',
			]
        );
		$this->add_responsive_control(
            'pricing_title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .pricing-card .pricing-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

		// Pricing Text
        $this->start_controls_section(
			'pricing_text_style',
			[
				'label' 	=> __( 'Pricing Text', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'pricing_text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card .pricing-card_text' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'pricing_text_typography',
				'label' 	=> __( 'Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .pricing-card .pricing-card_text',
			]
        );
		$this->add_responsive_control(
            'pricing_text_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .pricing-card .pricing-card_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

		// Pricing Price
        $this->start_controls_section(
			'pricing_price_style',
			[
				'label' 	=> __( 'Price', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'pricing_currency_color',
			[
				'label' 		=> __( 'Currency Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card .pricing-card_currency' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'pricing_currency_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .pricing-card .pricing-card_currency',
			]
		);
		$this->add_control(
			'pricing_price_color',
			[
				'label' 		=> __( 'Price Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card .pricing-card_price' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'pricing_price_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .pricing-card .pricing-card_price',
			]
		);
		$this->add_control(
			'pricing_duration_color',
			[
				'label' 		=> __( 'Duration Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card .pricing-card_duration' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'pricing_duration_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .pricing-card .pricing-card_duration',
			]
		);
        $this->end_controls_section();

		// Popular Price
        $this->start_controls_section(
			'pricing_popular_style',
			[
				'label' 	=> __( 'Popular', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'pricing_popular_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card .pricing-card-icon .tag' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'popular_bg_color',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .pricing-card .pricing-card-icon .tag' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'pricing_popular_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .pricing-card .pricing-card-icon .tag',
			]
		);
		$this->add_responsive_control(
			'popular_icon_size',
			[
				'label' => esc_html__( 'Width', 'construz' ),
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
					'{{WRAPPER}} .pricing-card-icon .icon img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// Feature List
        $this->start_controls_section(
			'feature_list_style',
			[
				'label' 	=> __( 'Feature List', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'feature_list_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card .checklist li' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'feature_list_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card:hover .checklist li' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'feature_list_bg_color',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .pricing-card .pricing-card-details' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'feature_list_hover_bg_color',
			[
				'label' 	=> __( 'Hover Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .pricing-card:hover .pricing-card-details' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'feature_list_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .pricing-card .checklist li',
			]
		);
		$this->add_responsive_control(
			'feature_list_item_margin',
			[
				'label' 		=> __( 'Item Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .pricing-card .checklist li' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'feature_list_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .pricing-card .pricing-card-details' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'feature_list_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .pricing-card .pricing-card-details' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

		// Button Style
        $this->start_controls_section(
			'button_style',
			[
				'label' 	=> __( 'Button', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'btn_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card .btn-with-icon' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'btn_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .pricing-card .btn-with-icon:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'btn_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .pricing-card .btn-with-icon',
			]
		);
		$this->add_control(
			'icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn-with-icon .btn-icon i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .btn-with-icon .btn-icon svg path' => 'path: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_hover_color',
			[
				'label' 		=> __( 'Icon Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn-with-icon:hover .btn-icon i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .btn-with-icon:hover .btn-icon svg path' => 'path: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_bg_color',
			[
				'label' 		=> __( 'Icon Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn-with-icon .btn-icon' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_hover_bg_color',
			[
				'label' 		=> __( 'Icon Hover Bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn-with-icon:hover .btn-icon' => 'background-color: {{VALUE}}',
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
					'{{WRAPPER}} .btn-with-icon .btn-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .btn-with-icon .btn-icon svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'icon_box_size',
			[
				'label' => esc_html__( 'Width', 'construz' ),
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
					'{{WRAPPER}} .btn-with-icon .btn-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

    }

	protected function render() {
		
        $settings = $this->get_settings_for_display();
        $prices = $settings[ 'prices' ];

		?>
			<?php if($settings['want_price_tab'] == 'yes'): ?>
				<ul class="pricing-tabs nav nav-tabs" role=tablist>
					<li class="nav-item">
						<button class="nav-link active" id="monthly-tab" 
							data-bs-toggle="tab" data-bs-target="#monthly" type="button" 
							role="tab" aria-controls="monthly" aria-selected="true">
							<?php echo esc_html($settings['plan01_text']); ?>
						</button>
					</li>
					<li class="nav-item">
						<button class="nav-link" id="yearly-tab" 
							data-bs-toggle="tab" data-bs-target="#yearly" type="button" 
							role="tab" aria-controls="yearly" aria-selected="false">
							<?php echo esc_html($settings['plan02_text']); ?>
						</button>
					</li>
				</ul>
			<?php endif; ?>

			<div class="tab-content">
                <div class="tab-pane fade show active" id="monthly" role="tabpanel" aria-labelledby="monthly-tab">
                    <div class="row gy-4 justify-content-center">
						<?php foreach( $prices as $price  ): ?>
							<div class="col-xl-4 col-md-6">  
								<div class="pricing-card" style="background-image: url('<?php echo esc_url($price['pricing_bg']['url']); ?>');">
									<h4 class="pricing-card_title">
										<?php echo esc_html($price['pricing_title']); ?>
									</h4>
									<p class="pricing-card_text">
										<?php echo esc_html($price['pricing_text']); ?>
									</p>
									<h4 class="pricing-card_price">
										<span class="pricing-card_currency">
											<?php echo esc_html($price['pricing_currency']); ?>
										</span>
										<?php echo esc_html($price['pricing_price']); ?>
										<span class="pricing-card_duration">
											<?php echo esc_html($price['pricing_duration']); ?>
										</span>
									</h4>
									<div class="pricing-card-details">
										<?php if($price['need_popular_plan'] == 'yes'): ?>
											<div class="pricing-card-icon">
												<div class="icon">
													<img src="<?php echo esc_url($price['popular_plan_bg']['url']); ?>" alt="img">
												</div>
												<div class="tag"><?php echo esc_html($price['popular_plan_text']); ?></div>
											</div>
										<?php endif; ?>

										<div class="checklist">
											<ul>
												<li <?php 
													$class01 = "";
													if ($price['available_feature01'] == 'yes'){
														$class01 = "unavailable";
													}
													?> class="<?php echo esc_attr($class01); ?>">
													<?php echo esc_html($price['feature01_text']); ?>
												</li>
												<li <?php 
													$class02 = "";
													if ($price['available_feature02'] == 'yes'){
														$class02 = "unavailable";
													}
													?> class="<?php echo esc_attr($class02); ?>">
													<?php echo esc_html($price['feature02_text']); ?>
												</li>
												<li <?php 
													$class03 = "";
													if ($price['available_feature03'] == 'yes'){
														$class03 = "unavailable";
													}
													?> class="<?php echo esc_attr($class03); ?>">
													<?php echo esc_html($price['feature03_text']); ?>
												</li>
												<li <?php 
													$class04 = "";
													if ($price['available_feature04'] == 'yes'){
														$class04 = "unavailable";
													}
													?> class="<?php echo esc_attr($class04); ?>">
													<?php echo esc_html($price['feature04_text']); ?>
												</li>
												<li <?php 
													$class05 = "";
													if ($price['available_feature05'] == 'yes'){
														$class05 = "unavailable";
													}
													?> class="<?php echo esc_attr($class05); ?>">
													<?php echo esc_html($price['feature05_text']); ?>
												</li>
											</ul>
										</div>
									</div>    
									<a href="<?php echo esc_url($price['btn_url']['url']); ?>" class="btn-with-icon" tabindex="-1">
										<?php echo esc_html($price['btn_text']); ?>
										<span class="btn-icon">
											<?php \Elementor\Icons_Manager::render_icon($price["btn_icon"], ['aria-hidden' => 'true']); ?>	
										</span>                                        
									</a>                    
								</div>
							</div>
						<?php endforeach; ?>
                    </div>
                </div>
                <div class="tab-pane fade" id="yearly" role="tabpanel" aria-labelledby="yearly-tab">
                    <div class="row gy-4 justify-content-center">
						<?php foreach( $prices as $price  ): ?>
							<div class="col-xl-4 col-md-6">
								<div class="pricing-card" style="background-image: url('<?php echo esc_url($price['pricing_bg']['url']); ?>');">
									<h4 class="pricing-card_title">
										<?php echo esc_html($price['pricing_title']); ?>
									</h4>
									<p class="pricing-card_text">
										<?php echo esc_html($price['pricing_text']); ?>
									</p>
									<h4 class="pricing-card_price">
										<span class="pricing-card_currency">
											<?php echo esc_html($price['pricing_currency']); ?>
										</span>
										<?php echo esc_html($price['yearly_pricing_price']); ?>
										<span class="pricing-card_duration">
											<?php echo esc_html($price['yearly_pricing_duration']); ?>
										</span>
									</h4>
									<div class="pricing-card-details">
										<?php if($price['need_popular_plan'] == 'yes'): ?>
											<div class="pricing-card-icon">
												<div class="icon">
													<img src="<?php echo esc_url($price['popular_plan_bg']['url']); ?>" alt="img">
												</div>
												<div class="tag"><?php echo esc_html($price['popular_plan_text']); ?></div>
											</div>
										<?php endif; ?>
										
										<div class="checklist">
											<ul>
											<li <?php 
													$class01 = "";
													if ($price['available_feature01'] == 'yes'){
														$class01 = "unavailable";
													}
													?> class="<?php echo esc_attr($class01); ?>">
													<?php echo esc_html($price['feature01_text']); ?>
												</li>
												<li <?php 
													$class02 = "";
													if ($price['available_feature02'] == 'yes'){
														$class02 = "unavailable";
													}
													?> class="<?php echo esc_attr($class02); ?>">
													<?php echo esc_html($price['feature02_text']); ?>
												</li>
												<li <?php 
													$class03 = "";
													if ($price['available_feature03'] == 'yes'){
														$class03 = "unavailable";
													}
													?> class="<?php echo esc_attr($class03); ?>">
													<?php echo esc_html($price['feature03_text']); ?>
												</li>
												<li <?php 
													$class04 = "";
													if ($price['available_feature04'] == 'yes'){
														$class04 = "unavailable";
													}
													?> class="<?php echo esc_attr($class04); ?>">
													<?php echo esc_html($price['feature04_text']); ?>
												</li>
												<li <?php 
													$class05 = "";
													if ($price['available_feature05'] == 'yes'){
														$class05 = "unavailable";
													}
													?> class="<?php echo esc_attr($class05); ?>">
													<?php echo esc_html($price['feature05_text']); ?>
												</li>
											</ul>
										</div>
									</div>    
									<a href="<?php echo esc_url($price['btn_url']['url']); ?>" class="btn-with-icon" tabindex="-1">
										<?php echo esc_html($price['btn_text']); ?>
										<span class="btn-icon">
											<?php \Elementor\Icons_Manager::render_icon($price["btn_icon"], ['aria-hidden' => 'true']); ?>
										</span>                                        
									</a>                    
								</div>                    
							</div>
						<?php endforeach; ?>
                    </div>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Construz_Pricing_Box() );