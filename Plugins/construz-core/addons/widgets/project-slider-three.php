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
class Project_Slider_Three extends Widget_Base {

	public function get_name() {
		return 'project_slider_three';
	}

	public function get_title() {
		return __( 'Project Slider Three', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

        // Content Section
        $this->start_controls_section(
			'content_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'section_subtitle',
			[
				'label' => __('Sub Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Recent Projects ', 'construz')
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
				'default' => __('Architecture heavy project solutions', 'construz')
			]
		);
        $this->end_controls_section();

        // List Item
        $this->start_controls_section(
			'list_item_section',
			[
				'label' 	=> __( 'List Item', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$repeater = new Repeater();

        $repeater->add_control(
			'project_image',
			[
				'label' 		=> __( 'Image', 'construz' ),
				'type' 			=> Controls_Manager::MEDIA,
				'default' 		=> [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);
        $repeater->add_control(
			'project_nmbr',
			[
				'label' => __('Number', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('N.01', 'construz')
			]
		);
        $repeater->add_control(
			'project_subtitle',
			[
				'label' => __('Sub Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Architecture', 'construz')
			]
		);
        $repeater->add_control(
			'project_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('News Office Building', 'construz')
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
				'label' => __('Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-right-line',
					'library' => 'solid',
				],
			]
		);
        $this->add_control(
			'slides',
			[
				'label' 		=> __( 'Projects', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'project_image' 		=> Utils::get_placeholder_image_src(),
						'project_nmbr'   	    => __( 'N.01', 'construz' ),
						'project_subtitle'   	=> __( 'Architecture', 'construz' ),
						'project_title' 	    => __( 'News Office Building', 'construz' ),
						'details_url' 		    => __( '#', 'construz' ),
						'btn_icon' 	        	=> __( 'ri-arrow-right-line', 'construz' ),
					],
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

        // Button Icon
        $this->start_controls_section(
			'button_style_section',
			[
				'label' 	=> __( 'Arrow Icon', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'button_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_color_hover',
			[
				'label' 		=> __( 'Color Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_bg_color_hover',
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

        // Number Style
        $this->start_controls_section(
			'number_style',
			[
				'label' 	=> __( 'Number Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'number_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .portfolio-card-thumb .portfolio-card-number' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'number_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .portfolio-card-thumb .portfolio-card-number' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'number_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card.style4 .portfolio-card-thumb .portfolio-card-number',
			]
		);
        $this->end_controls_section();

        // Project Subtitle Style
        $this->start_controls_section(
			'project_subtitle_style',
			[
				'label' 	=> __( 'Project Subtitle', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'project_subtitle_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .portfolio-card-details .portfolio-card-subtitle' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'project_subtitle_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .portfolio-card-details .portfolio-card-subtitle' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'project_subtitle_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card.style4 .portfolio-card-details .portfolio-card-subtitle',
			]
		);
        $this->end_controls_section();

        // Project Title Style
        $this->start_controls_section(
			'project_title_style',
			[
				'label' 	=> __( 'Project Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'project_title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .portfolio-card-details .portfolio-card-title a' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'project_hover_title_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .portfolio-card-details .portfolio-card-title:hover a' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'project_title_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .portfolio-card-details .portfolio-card-title' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'project_title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card.style4 .portfolio-card-details .portfolio-card-title',
			]
		);
        $this->end_controls_section();

        // Project Icon
        $this->start_controls_section(
			'project_style_section',
			[
				'label' 	=> __( 'Project Icon', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'project_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .icon-btn' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'project_color_hover',
			[
				'label' 		=> __( 'Color Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .icon-btn:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'project_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .icon-btn' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'project_bg_color_hover',
			[
				'label' 		=> __( 'Background Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card.style4 .icon-btn:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'project_icon_size',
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
					'{{WRAPPER}} .portfolio-card.style4 .icon-btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .portfolio-card.style4 .icon-btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'project_icon_box_size',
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
					'{{WRAPPER}}  .portfolio-card.style4 .icon-btn' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>
            <div class="portfolio-area-4">
                <div class="container">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-lg-7">
                            <div class="title-area text-lg-start text-center">
                                <span class="sub-title text-theme">
                                    <?php echo esc_html($settings['section_subtitle']); ?>
                                    <?php \Elementor\Icons_Manager::render_icon($settings["section_title_icon"], ['aria-hidden' => 'true']); ?>
                                </span>
                                <h2 class="sec-title">
                                    <?php echo esc_html($settings['section_title']); ?>
                                </h2>
                            </div>
                        </div>
                        <div class="col-lg-auto">
                            <div class="sec-btn">
                                <div class="icon-box">
                                    <button data-slick-prev=".portfolio-slider4" class="slick-arrow default style2"><i class="ri-arrow-left-line"></i></button>
                                    <button data-slick-next=".portfolio-slider4" class="slick-arrow default style2"><i class="ri-arrow-right-line"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-hidden">
                        <div class="row gy-30 gx-30 portfolio-slider4">
                            <?php foreach( $slides as $slide  ): ?>
                                <div class="col-lg-4">
                                    <div class="portfolio-card style4">
                                        <div class="portfolio-card-thumb">
                                            <img src="<?php echo esc_url($slide['project_image']['url']) ?>" alt="img">
                                            <span class="portfolio-card-number">
                                                <?php echo esc_html($slide['project_nmbr']); ?>
                                            </span>
                                        </div>
                                        <div class="portfolio-card-details">
                                            <span class="portfolio-card-subtitle">
                                                <?php echo esc_html($slide['project_subtitle']); ?>
                                            </span>
                                            <h4 class="portfolio-card-title">
                                                <a href="<?php echo esc_url($slide['details_url']['url']) ?>">
                                                    <?php echo esc_html($slide['project_title']); ?>
                                                </a>
                                            </h4>                     
                                        </div>
                                        <a href="<?php echo esc_url($slide['details_url']['url']) ?>" class="icon-btn">
                                            <?php \Elementor\Icons_Manager::render_icon($slide["btn_icon"], ['aria-hidden' => 'true']); ?>
                                        </a> 
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Project_Slider_Three() );