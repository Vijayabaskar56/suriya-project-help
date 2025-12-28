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
class Hero_Slider_One extends Widget_Base {

	public function get_name() {
		return 'hero_slider_one';
	}

	public function get_title() {
		return __( 'Hero Slider One', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'Hero_top_section',
			[
				'label' 	=> __( 'Hero Top', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'hero_bg_img',
			[
				'label'    => __( 'Background Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'hero_slider_img01',
			[
				'label'    => __( 'Slider Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->end_controls_section();

        // Slider Item
        $this->start_controls_section(
			'slider_item_section',
			[
				'label' 	=> __( 'Slider Item', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$repeater = new Repeater();

        $repeater->add_control(
			'hero_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Build Your dream buildings for the future', 'construz')
			]
		);
        $repeater->add_control(
			'hero_text',
			[
				'label' => __('Text', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __('We craft unique digital experiences. With more than 7 years of
                                    expertise we design and code clean websites.', 'construz')
			]
		);
        $repeater->add_control(
			'hero_btn_text',
			[
				'label' => __('Button Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Discover More', 'construz')
			]
		);
        $repeater->add_control(
			'hero_btn_icon',
			[
				'label' => __('Button Icon', 'construz'),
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
			'hero_img',
			[
				'label'    => __( 'Hero Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'slides',
			[
				'label' 		=> __( 'Slider Item', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'hero_title' 		=> __( 'Build Your dream buildings for the future', 'construz' ),
						'hero_text' 		=> __( 'We craft unique digital experiences. With more than 7 years of
                                                    expertise we design and code clean websites.', 'construz' ),
                        'hero_btn_text'     => __( 'Discover More', 'construz' ),
						'hero_btn_icon' 	=> __( 'Button', 'construz' ),
						'btn_url' 		    => __( '#', 'construz' ),
						'hero_img' 	        => Utils::get_placeholder_image_src(),
					],
				],
			]
		);
        $this->end_controls_section();

        // Hero Bottom
        $this->start_controls_section(
			'hero_bottom_section',
			[
				'label' 	=> __( 'Hero Bottom', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'hero_slider_img02',
			[
				'label'    => __( 'Slider Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'moving_shape',
			[
				'label'    => __( 'Moving Shape', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'slider_nmbr',
			[
				'label' => __('Slider Number', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('01', 'construz')
			]
		);
        $this->add_control(
			'left_arrow_icon',
			[
				'label' => __('Arrow Left Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-left-down-line',
					'library' => 'solid',
				],
			]
		);
        $this->add_control(
			'right_arrow_icon',
			[
				'label' => __('Arrow Right Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-right-up-line',
					'library' => 'solid',
				],
			]
		);
        $this->end_controls_section();

        // Image Box
        $this->start_controls_section(
			'hero_imgbox_section',
			[
				'label' 	=> __( 'Image Box', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'imgbox_bg',
			[
				'label'    => __( 'Background Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'shadow_text',
			[
				'label' => __('Shadow Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Business Experience', 'construz')
			]
		);
        $this->add_control(
			'imgbox_icon',
			[
				'label'    => __( 'Icon', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'counter_nmbr',
			[
				'label' => __('Counter Number', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('40', 'construz')
			]
		);
        $this->add_control(
			'counter_nmbr_suffix',
			[
				'label' => __('Suffix', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('+', 'construz')
			]
		);
        $this->add_control(
			'counter_text',
			[
				'label' => __('Counter Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Years we have been doing this', 'construz')
			]
		);
        $this->add_control(
			'imgbox_img',
			[
				'label'    => __( 'Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'link_text',
			[
				'label' => __('Link Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Lets work together', 'construz')
			]
		);
        $this->add_control(
			'link_icon',
			[
				'label'    => __( 'Link Icon', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'imgbox_icon_url',
			[
				'label' => __('URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
        $this->end_controls_section();
        // END TAB CONTENT

        // Start Style Controls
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
					'{{WRAPPER}} .hero-title' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-title',
			]
		);
		$this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .hero-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .hero-style1 .hero-text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style1 .hero-text',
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
					'{{WRAPPER}} .btn.style2:active, .btn.style2:focus, .btn.style2:hover' => 'color: {{VALUE}}',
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
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'button_typography',
				'label' 	=> __( 'Button Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .btn',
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

		// Counter Style
		$this->start_controls_section(
			'counter_style',
			[
				'label' 	=> __( 'Counter', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'counter_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-experience-wrap .hero-experience-counter' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'counter_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-experience-wrap .hero-experience-counter',
			]
		);
        $this->end_controls_section();

		// Arrow Style
		$this->start_controls_section(
			'arrow_style',
			[
				'label' 	=> __( 'Arrow', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'arrow_icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-1 .slider-btn-wrap .icon-box .slick-arrow i' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .hero-1 .slider-btn-wrap .icon-box .slick-arrow svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'arrow_icon_hover_color',
			[
				'label' 		=> __( 'Icon Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-1 .slider-btn-wrap .icon-box .slick-arrow:hover i' => 'color: {{VALUE}}',
                    '{{WRAPPER}} .hero-1 .slider-btn-wrap .icon-box .slick-arrow:hover svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'arrow_icon_bg_color',
			[
				'label' 		=> __( 'Icon bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-1 .slider-btn-wrap .icon-box .slick-arrow' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'arrow_icon_hover_bg_color',
			[
				'label' 		=> __( 'Hover bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-1 .slider-btn-wrap .icon-box .slick-arrow:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
			'arrow_icon_size',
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
					'{{WRAPPER}} .hero-1 .slider-btn-wrap .icon-box .slick-arrow i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .hero-1 .slider-btn-wrap .icon-box .slick-arrow svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'arrow_icon_box_size',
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
					'{{WRAPPER}}  .hero-1 .slider-btn-wrap .icon-box .slick-arrow' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_responsive_control(
			'arrow_icon_border_radius',
			[
				'label' => __('Icon Border Radius', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .hero-1 .slider-btn-wrap .icon-box .slick-arrow' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>
            <div class="hero-wrapper hero-1" id="hero" style="background-image: url('<?php echo esc_url($settings['hero_bg_img']['url']); ?>');">
                <div class="hero-bg-shape1-1"></div>
                <div class="hero-bg-shape1-2"></div>
                <div class="section-animation-shape1-1 shape-mockup animation-infinite" 
                    style="background-image: url('<?php echo esc_url($settings['hero_slider_img01']['url']); ?>');">
                </div>
                <div class="section-animation-shape1-2 shape-mockup animation-infinite" 
                    style="background-image: url('<?php echo esc_url($settings['hero_slider_img02']['url']); ?>');">
                </div>

				<!-- START FOREACH -->
                <div class="hero-slider1">
                    <?php foreach( $slides as $slide  ): ?>
                        <div class="hero-slide">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="hero-style1">
                                            <h1 class="hero-title text-white">
                                                <?php echo esc_html($slide['hero_title']); ?>
                                            </h1>
                                            <p class="hero-text text-white">
                                                <?php echo esc_html($slide['hero_text']); ?>
                                            </p>
                    
                                            <div class="btn-group">
                                                <a href="<?php echo esc_url($slide['btn_url']['url']); ?>" class="btn style2">
                                                    <?php echo esc_html($slide['hero_btn_text']); ?>
                                                    <?php \Elementor\Icons_Manager::render_icon($slide["hero_btn_icon"], ['aria-hidden' => 'true']); ?>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>                
                            </div>
                            <div class="hero-thumb text-center">
                                <img src="<?php echo esc_url($slide['hero_img']['url']); ?>" alt="img">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
				<!-- END FOREACH -->
				 
                <div class="slider-controller-wrap">
                    <div class="slider-btn-wrap">
                        <div class="icon-box">
                            <button data-slick-prev=".hero-slider1" class="slick-arrow default">
                                <?php \Elementor\Icons_Manager::render_icon($settings["left_arrow_icon"], ['aria-hidden' => 'true']); ?>
                            </button>
                            <button data-slick-next=".hero-slider1" class="slick-arrow default">
                                <?php \Elementor\Icons_Manager::render_icon($settings["right_arrow_icon"], ['aria-hidden' => 'true']); ?>
                            </button>
                        </div>
                        <div class="slides-numbers">
                            <span class="active">
                                <?php echo esc_html($settings['slider_nmbr']); ?>
                            </span> 
                            <?php echo esc_html__('/', 'construz'); ?> 
                            <span class="total"></span>
                        </div>
                    </div>
                </div>
                <div class="hero-shape1-1 shape-mockup movingX">
                    <img src="<?php echo esc_url($settings['moving_shape']['url']); ?>" alt="img">
                </div>

				<!-- Image Box -->
                <div class="hero-experience-wrap" 
                    style="background-image: url('<?php echo esc_url($settings['imgbox_bg']['url']); ?>');">
                    <span class="shadow-text">
                        <?php echo esc_html($settings['shadow_text']); ?>
                    </span>
                    <div class="hero-experience-icon">
                        <img src="<?php echo esc_url($settings['imgbox_icon']['url']); ?>" alt="img">
                    </div>
                    <h2 class="hero-experience-counter">
                        <span class="counter-number">
                            <?php echo esc_html($settings['counter_nmbr']); ?>
                        </span>
                        <?php echo esc_html($settings['counter_nmbr_suffix']); ?>
                    </h2>
                    <p class="hero-experience-text">
                        <?php echo esc_html($settings['counter_text']); ?>
                    </p>
                    <div class="media">
                        <div class="icon">
                            <img src="<?php echo esc_url($settings['imgbox_img']['url']); ?>" alt="img">
                        </div>
                        <a class="link-btn" href="<?php echo esc_url($settings['imgbox_icon_url']['url']); ?>">
                            <?php echo esc_html($settings['link_text']); ?>
                            <img src="<?php echo esc_url($settings['link_icon']['url']); ?>" alt="img">
                        </a>
                    </div>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Hero_Slider_One() );