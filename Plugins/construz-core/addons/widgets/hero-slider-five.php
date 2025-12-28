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
class Hero_Slider_Five extends Widget_Base {

	public function get_name() {
		return 'hero_slider_five';
	}

	public function get_title() {
		return __( 'Hero Slider Five', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'hero_section',
			[
				'label' 	=> __( 'Hero', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'hero_shape_img',
			[
				'label'    => __( 'Shape', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater = new Repeater();

        $repeater->add_control(
			'hero_bg_img',
			[
				'label'    => __( 'Background Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'google_img',
			[
				'label'    => __( 'Google Logo', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'google_text',
			[
				'label' => __('Google Rating', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('4.9 Rating', 'construz')
			]
		);
		$repeater->add_control(
			'fb_img',
			[
				'label'    => __( 'Fb Logo', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'fb_text',
			[
				'label' => __('Fb Rating', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('5.0 Rating', 'construz')
			]
		);
		$repeater->add_control(
			'theme_img',
			[
				'label'    => __( 'Theme Logo', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'theme_text',
			[
				'label' => __('Theme Rating', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('A+ Rating', 'construz')
			]
		);
        $repeater->add_control(
			'hero_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('We Are Unsurpassed Roofing', 'construz')
			]
		);
        $repeater->add_control(
			'hero_title02',
			[
				'label' => __('Second Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Services Agency', 'construz')
			]
		);
        $repeater->add_control(
			'hero_text',
			[
				'label' => __('Text', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default' => __('We craft unique digital experiences. With more than 7 years of expertise we design and code clean websites.', 'construz')
			]
		);
        $repeater->add_control(
			'btn_text',
			[
				'label' => __('Button Text', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default' => __('REQUEST A FREE ESTIMATE ', 'construz')
			]
		);
        $this->add_control(
			'slides',
			[
				'label' 		=> __( 'Slider Item', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
			]
		);
        $this->end_controls_section();

        // Rating Text Style
        $this->start_controls_section(
			'rating_text_style',
			[
				'label' 	=> __( 'Rating Text', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'rating_text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-style5 .hero-rating-wrap .single-rating-wrap .rating-text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'rating_text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style5 .hero-rating-wrap .single-rating-wrap .rating-text',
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
					'{{WRAPPER}} .hero-style5 .hero-title' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style5 .hero-title',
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
					'{{WRAPPER}} .hero-style5 .hero-text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style5 .hero-text',
			]
		);
		$this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .hero-style5 .hero-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

		// Button Style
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
        $this->end_controls_section();

		// Dot Style
        $this->start_controls_section(
			'dot_style',
			[
				'label' 	=> __( 'Dot', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'dot_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-slider5 .slick-dots li button' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'active_dot_color',
			[
				'label' 		=> __( 'Active Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-slider5 .slick-dots li.slick-active button' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>
            <div class="hero-wrapper hero-5" id="hero">
                <div class="hero_shape_5_1">
                    <img src="<?php echo esc_url($settings['hero_shape_img']['url']); ?>" alt="img">
                </div>
                <div class="hero-slider5">
                    <?php foreach( $slides as $slide  ): ?>
                        <div class="hero-slide" style="background-image: url('<?php echo esc_url($slide['hero_bg_img']['url']); ?>');">
                            <div class="container">
                                <div class="hero-style5">
                                    <div class="row align-items-center">
                                        <div class="col-xl-8">
                                            <div class="hero-rating-wrap" data-ani="slider-custom-anim-left" data-ani-delay="0.1s">
                                                <div class="single-rating-wrap">
                                                    <div class="rating">
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                    </div>
                                                    <div class="rating-text">
                                                        <img src="<?php echo esc_url($slide['google_img']['url']); ?>" alt="img">
														<?php echo esc_html($slide['google_text']); ?>
                                                    </div>
                                                </div>
                                                <div class="single-rating-wrap">
                                                    <div class="rating">
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                    </div>
                                                    <div class="rating-text">
                                                        <img src="<?php echo esc_url($slide['fb_img']['url']); ?>" alt="img"> 
														<?php echo esc_html($slide['fb_text']); ?>
                                                    </div>
                                                </div>
                                                <div class="single-rating-wrap">
                                                    <div class="rating">
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                        <i class="ri-star-fill"></i>
                                                    </div>
                                                    <div class="rating-text">
                                                        <img src="<?php echo esc_url($slide['theme_img']['url']); ?>" alt="img"> 
														<?php echo esc_html($slide['theme_text']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <h1 class="hero-title" data-ani="slider-custom-anim-left" data-ani-delay="0.1s">
                                                <?php echo esc_html($slide['hero_title']); ?>
                                            </h1>
                                            <h1 class="hero-title" data-ani="slider-custom-anim-left" data-ani-delay="0.2s">
                                                <?php echo esc_html($slide['hero_title02']); ?>
                                            </h1>
                                            <p class="hero-text" data-ani="slider-custom-anim-left" data-ani-delay="0.2s">
                                                <?php echo esc_html($slide['hero_text']); ?>
                                            </p>
                                            <div class="btn-group" data-ani="slider-custom-anim-left" data-ani-delay="0.4s">
                                                <a href="about.html" class="btn style2">
                                                    <?php echo esc_html($slide['btn_text']); ?>
													<i class="ri-arrow-right-up-line"></i>
                                                </a>
                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>                
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Hero_Slider_Five() );