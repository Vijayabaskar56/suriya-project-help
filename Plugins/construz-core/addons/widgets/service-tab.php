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
class Construz_Service_Tab extends Widget_Base {

	public function get_name() {
		return 'construz_service_tab';
	}

	public function get_title() {
		return __( 'Construz Service Tab', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'content_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'section_bg_img',
			[
				'label' 	=> __( 'Background Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'section_subtitle',
			[
				'label' => __('Sub Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('What we do', 'construz')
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
				'type' => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default' => __('We provide excellent service to our customers', 'construz')
			]
		);
        $this->end_controls_section();

        // List Item
        $this->start_controls_section(
			'list_item_section',
			[
				'label' 	=> __( 'Service Item', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$repeater = new Repeater();

        $repeater->add_control(
			'service_tab_title',
			[
				'label' => __('Tab Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('General construction', 'construz')
			]
		);
        $repeater->add_control(
			'service_img',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);
        $repeater->add_control(
			'service_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Service', 'construz')
			]
		);
        $repeater->add_control(
			'service_nmbr',
			[
				'label' => __('Number', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('01', 'construz')
			]
		);
        $repeater->add_control(
			'service_item_title',
			[
				'label' => __('Item Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('About this Service', 'construz')
			]
		);
        $repeater->add_control(
			'service_item_text',
			[
				'label' => __('Text', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default' => __('We craft unique digital experiences. With more than 7 years of expertise we design and code clean websites we have been the trusted name in heating, air conditioning and plumbing businesses.', 'construz')
			]
		);
        $repeater->add_control(
			'service_icon_img',
			[
				'label' 	=> __( 'Icon', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);
        $repeater->add_control(
			'service_checklist_text',
			[
				'label' => __('Checklist Text', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default' => __('Regularly Maintaining and Organizing your Tools', 'construz')
			]
		);
        $repeater->add_control(
			'btn_text',
			[
				'label' => __('Button Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('More Details', 'construz')
			]
		);
		$repeater->add_control(
			'details_url',
			[
				'label' => __('Details URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
		$repeater->add_control(
			'btn_icon',
			[
				'label' => __('Button Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-right-up-line',
					'library' => 'solid',
				],
			]
		);
        $this->add_control(
			'items',
			[
				'label' 		=> __( 'Service List', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
			]
		);
        $this->end_controls_section();

        // Section Subtitle style
        $this->start_controls_section(
			'section_subtitle_style',
			[
				'label' 	=> __( 'Section Subtitle', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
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

        // Tab Title
        $this->start_controls_section(
			'tab_title_style',
			[
				'label' 	=> __( 'Tab Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'tab_title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .why-tab-wrap .nav-item .nav-link' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'tab_active_title_color',
			[
				'label' 		=> __( 'Active Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .why-tab-wrap .nav-item .nav-link.active' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'tab_title_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .why-tab-wrap .nav-item .nav-link' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'tab_title_bg_active_color',
			[
				'label' 		=> __( 'Active Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .why-tab-wrap .nav-item .nav-link.active' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'tab_title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .why-tab-wrap .nav-item .nav-link',
			]
		);
        $this->add_responsive_control(
			'tab_title_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .why-tab-wrap .nav-item .nav-link' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

        // Box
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
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .why-thumb-wrap3-1' => 'background-color: {{VALUE}}',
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
					'{{WRAPPER}}  .why-thumb-wrap3-1' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

        // title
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
					'{{WRAPPER}} .why-thumb-wrap3-1 .why-text-wrap .title' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .why-thumb-wrap3-1 .why-text-wrap .title',
			]
		);
        $this->end_controls_section();

        // Number
        $this->start_controls_section(
			'nmbr_style',
			[
				'label' 	=> __( 'Number', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'nmbr_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .why-thumb-wrap3-1 .why-text-wrap .number' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'nmbr_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .why-thumb-wrap3-1 .why-text-wrap .number',
			]
		);
        $this->end_controls_section();

        // Item Title
        $this->start_controls_section(
			'item_title_style',
			[
				'label' 	=> __( 'Item Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'item_title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .why-content-wrap .title' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'item_title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .why-content-wrap .title',
			]
		);
        $this->add_responsive_control(
			'item_title_margin',
			[
				'label' 		=> __( 'margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .why-content-wrap .title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

        // Item Tab Title
        $this->start_controls_section(
			'item_tab_title_style',
			[
				'label' 	=> __( 'Item Tab Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'item_tab_title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .why-content-wrap .subtitle' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'item_tab_title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .why-content-wrap .subtitle',
			]
		);
        $this->add_responsive_control(
			'item_tab_title_margin',
			[
				'label' 		=> __( 'margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .why-content-wrap .subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

        // Item Text
        $this->start_controls_section(
			'item_text_style',
			[
				'label' 	=> __( 'Item Text', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'item_text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .why-content-wrap .text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'item_text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .why-content-wrap .text',
			]
		);
        $this->add_responsive_control(
			'item_text_margin',
			[
				'label' 		=> __( 'margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .why-content-wrap .text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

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
			'icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn i' => 'color: {{VALUE}}',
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
					'{{WRAPPER}} .btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
            'icon_gap',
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
				'name' 		=> 'border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .btn',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'hover_border',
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
					'{{WRAPPER}} .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'name' 		=> 'box_shadow',
				'label' 	=> __( 'Box Shadow', 'construz' ),
				'selector' 	=> '{{WRAPPER}} .btn',
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $items = $settings[ 'items' ];

		?>
            <div class="why-area-3 space-top overflow-hidden">
                <div class="why-sec-bg3-1" style="background-image: url('<?php echo esc_url($settings['section_bg_img']['url']); ?>');"></div>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="title-area text-center">
                                <span class="sub-title text-theme">
                                    <?php echo esc_html($settings['section_subtitle']); ?>
                                    <?php \Elementor\Icons_Manager::render_icon($settings["section_title_icon"], ['aria-hidden' => 'true']); ?>
                                </span>
                                <h2 class="sec-title">
                                    <?php echo esc_html($settings['section_title']); ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="row gy-50">
                        <div class="col-xl-4">
                            <ul class="why-tab-wrap nav nav-pills" role="tablist">
                                <?php foreach( $items as $index => $item  ): ?>
                                    <li class="nav-item" role="presentation">
                                        <button 
                                            class="nav-link <?php echo $index === 0 ? 'active' : ''; ?>" 
                                            id="why-pill-<?php echo $index; ?>-tab" 
                                            data-bs-toggle="pill" 
                                            data-bs-target="#why-pill-<?php echo $index; ?>" 
                                            type="button" 
                                            role="tab" 
                                            aria-controls="why-pill-<?php echo $index; ?>" 
                                            aria-selected="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                                            <?php echo esc_html($item['service_tab_title']); ?>
                                            <i class="ri-arrow-right-down-line"></i>
                                        </button>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <div class="col-xl-8">
                            <div class="tab-content">
                                <?php foreach( $items as $index => $item  ): ?>
                                    <div 
                                        class="tab-pane fade <?php echo $index === 0 ? 'show active' : ''; ?>" 
                                        id="why-pill-<?php echo $index; ?>" 
                                        role="tabpanel" 
                                        aria-labelledby="why-pill-<?php echo $index; ?>-tab">
                                        <div class="row gx-80 gy-40 align-items-center">
                                            <div class="col-lg-5">
                                                <div class="why-thumb-wrap3-1">
                                                    <div class="why-tab-thumb">
                                                        <img src="<?php echo esc_url($item['service_img']['url']); ?>" alt="img">
                                                    </div>
                                                    <div class="why-text-wrap">
                                                        <h4 class="title"><?php echo esc_html($item['service_title']); ?></h4>
                                                        <hr class="line">
                                                        <div class="number"><?php echo esc_html($item['service_nmbr']); ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-7">
                                                <div class="why-content-wrap">
                                                    <h4 class="title"><?php echo esc_html($item['service_item_title']); ?></h4>
                                                    <h5 class="subtitle"><?php echo esc_html($item['service_tab_title']); ?></h5>
                                                    <p class="text"><?php echo esc_html($item['service_item_text']); ?></p>
                                                    <div class="checklist mb-35">
                                                        <ul>
                                                            <li>
                                                                <img src="<?php echo esc_url($item['service_icon_img']['url']); ?>" alt="img">
                                                                <?php echo esc_html($item['service_checklist_text']); ?>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="btn-group mt-35">
                                                        <a href="<?php echo esc_url($item['details_url']['url']) ?>" class="btn style3">
                                                            <?php echo esc_html($item['btn_text']); ?> 
                                                            <?php \Elementor\Icons_Manager::render_icon($item["btn_icon"], ['aria-hidden' => 'true']); ?>
                                                        </a>
                                                    </div>
                                                </div>                                
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Construz_Service_Tab() );