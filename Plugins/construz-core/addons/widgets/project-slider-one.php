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
class Project_Slider_One extends Widget_Base {

	public function get_name() {
		return 'project_slider_one';
	}

	public function get_title() {
		return __( 'Project Slider One', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

        $this->start_controls_section(
			'slider_section',
			[
				'label' 	=> __( 'Slider Settings', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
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
					'{{WRAPPER}} .portfolio-card' => 'margin-right: {{SIZE}}{{UNIT}}; margin-left: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_control(
            'dots',
            [
                'label' => __( 'Dots?', 'construz' ),
                'type' => Controls_Manager::SWITCHER,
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
                'type' => Controls_Manager::SWITCHER,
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
                'type' => Controls_Manager::SWITCHER,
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
                'type' => Controls_Manager::SELECT,
                'label_block' => true,
                'default' => '5000',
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

		$this->start_controls_section(
			'content_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
            'portoflio_center',
            [
                'label' => __('Center?', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
		$this->add_control(
			'center_padding',
			[
				'label' => __( 'Center Padding', 'construz' ),
				'type' => Controls_Manager::TEXT,
				'default' => '250px',
				'description' => __( 'Enter the center padding value (e.g., 250px, 500px).', 'construz' ),
			]
		);
		$psone = new Repeater();

        $psone->add_control(
			'project_image',
			[
				'label' 		=> __( 'Image', 'construz' ),
				'type' 			=> Controls_Manager::MEDIA,
				'default' 		=> [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
		);
        $psone->add_control(
			'project_icon',
			[
				'label' => __('Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-eye-line',
					'library' => 'solid',
				],
			]
		);
        $psone->add_control(
			'project_subtitle',
			[
				'label' => __('Sub Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Building', 'construz')
			]
		);
        $psone->add_control(
			'project_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('General Construction', 'construz')
			]
		);
        $psone->add_control(
			'project_description',
			[
				'label' => __('Description', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __('Building since 09,01,2024', 'construz')
			]
		);
        $psone->add_control(
			'btn_text',
			[
				'label' => __('Button Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Explore Service', 'construz')
			]
		);
        $psone->add_control(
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
        $psone->add_control(
			'details_url',
			[
				'label' => __('Details URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
        $this->add_control(
			'slides',
			[
				'label' 		=> __( 'Projects', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $psone->get_controls(),
				'default' 		=> [
					[
						'project_image' 		=> Utils::get_placeholder_image_src(),
						'project_icon' 		    => __( 'ri-eye-line', 'construz' ),
						'project_subtitle'   	=> __( 'Building', 'construz' ),
						'project_title' 	    => __( 'General Construction', 'construz' ),
						'project_description' 	=> __( 'Building since 09,01,2024', 'construz' ),
						'btn_text' 	            => __( 'Explore Service', 'construz' ),
						'btn_icon' 	        	=> __( 'ri-arrow-right-up-line', 'construz' ),
						'details_url' 		    => __( '#', 'construz' ),
					],
				],
			]
		);
        $this->end_controls_section();

        // Icon Style
        $this->start_controls_section(
			'icon_style',
			[
				'label' 	=> __( 'Icon Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .portfolio-card-thumb .icon-btn i' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .portfolio-card .portfolio-card-thumb .icon-btn svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_bg_color',
			[
				'label' 		=> __( 'Icon bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .portfolio-card-thumb .icon-btn' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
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
					'{{WRAPPER}} .portfolio-card .portfolio-card-thumb .icon-btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .portfolio-card .portfolio-card-thumb .icon-btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'icon_box_size',
			[
				'label' => __('Button Box Size', 'construz'),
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
					'{{WRAPPER}}  .portfolio-card .portfolio-card-thumb .icon-btn' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'icon_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .portfolio-card .portfolio-card-thumb .icon-btn',
			]
		);
        $this->add_responsive_control(
			'icon_border_radius',
			[
				'label' 		=> __( 'Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .portfolio-card .portfolio-card-thumb .icon-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

        //  Subtitle Style
        $this->start_controls_section(
			'subtitle_style',
			[
				'label' 	=> __( 'Subtitle Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'subtitle_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .portfolio-card-subtitle' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'subtitle_bg',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .portfolio-card .portfolio-card-subtitle' => 'background-color: {{VALUE}}',
                ],
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'subtitle_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card .portfolio-card-subtitle',
			]
		);
        $this->add_responsive_control(
            'subtitle_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-card .portfolio-card-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_responsive_control(
            'subtitle_padding',
            [
                'label'      => __( 'Padding', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-card .portfolio-card-subtitle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        //  Title Style
        $this->start_controls_section(
			'title_style',
			[
				'label' 	=> __( 'Title Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .portfolio-card-title a' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'title_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .portfolio-card-title a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card .portfolio-card-title',
			]
		);
        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-card .portfolio-card-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        //  Text Style
        $this->start_controls_section(
			'text_style',
			[
				'label' 	=> __( 'Text Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .portofolio-card-text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card .portofolio-card-text',
			]
		);
        $this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .portfolio-card .portofolio-card-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        //  Button Style
        $this->start_controls_section(
			'btn_style',
			[
				'label' 	=> __( 'Button Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'btn_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .btn' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'btn_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .btn:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'btn_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .btn' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'btn_hover_bg_color',
			[
				'label' 		=> __( 'Hover Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn::after' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .btn::before' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'btn_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card .btn',
			]
		);
        $this->add_responsive_control(
			'btn_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .portfolio-card .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'btn_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .portfolio-card .btn',
			]
		);
        $this->add_control(
			'btn_icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .btn i' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'btn_icon_size',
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
					'{{WRAPPER}} .portfolio-card .btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .portfolio-card .btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();

        // this code course slider option
		$slider_extraSetting = array(
	        'autoplay' => (!empty($settings['autoplay']) && 'yes' === $settings['autoplay']) ? true : false,
            'drag' => (!empty($settings['drag']) && 'yes' === $settings['drag']) ? true : false,
            'dots' => (!empty($settings['dots']) && 'yes' === $settings['dots']) ? true : false,
        	'autoplaytimeout' => !empty($settings['autoplaytimeout']) ? $settings['autoplaytimeout'] : '5000',
			'centerpadding' => !empty($settings['center_padding']) ? $settings['center_padding'] : '250px',
        );
        $slider_settings_json = json_encode($slider_extraSetting);

        $slides = $settings[ 'slides' ];

		if ($settings['portoflio_center'] === '') {
			$slider_class = 'left'; 
		}

		?>
            <div class="portfolio-slider1 overflow-hidden">
                <div class="row gy-30 gx-30 p-slider1 <?php echo esc_attr($slider_class); ?> " data-settings="<?php echo esc_attr($slider_settings_json); ?>">
                    <?php foreach( $slides as $slide  ): ?>
                        <div class="p01-slide-item">
                            <div class="portfolio-card">
                                <div class="portfolio-card-thumb">
                                    <img src="<?php echo esc_url($slide['project_image']['url']) ?>" alt="img">
                                    <a class="icon-btn popup-image" href="<?php echo esc_url($slide['project_image']['url']) ?>">
                                        <?php \Elementor\Icons_Manager::render_icon($slide["project_icon"], ['aria-hidden' => 'true']); ?>
                                    </a>
                                </div>
                                <div class="portfolio-card-details">
                                    <div class="media-left">
                                        <span class="portfolio-card-subtitle"><?php echo esc_html($slide['project_subtitle']); ?></span>
                                        <h4 class="portfolio-card-title">
                                            <a href="<?php echo esc_url($slide['details_url']['url']) ?>">
                                                <?php echo esc_html($slide['project_title']); ?>
                                            </a>
                                        </h4>
                                        <p class="portofolio-card-text">
                                            <?php echo esc_html($slide['project_description']); ?>
                                        </p>
                                    </div>  
                                </div>
                                <a href="<?php echo esc_url($slide['details_url']['url']) ?>" class="btn">
                                    <?php echo esc_html($slide['btn_text']); ?>
                                    <?php \Elementor\Icons_Manager::render_icon($slide["btn_icon"], ['aria-hidden' => 'true']); ?>
                                </a>                          
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Project_Slider_One() );