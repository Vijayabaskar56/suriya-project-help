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
class Hero_Slider_Two extends Widget_Base {

	public function get_name() {
		return 'hero_slider_two';
	}

	public function get_title() {
		return __( 'Hero Slider Two', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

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
				'label' => __('Hero Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('RECONSTRUCTION', 'construz')
			]
		);
        $repeater->add_control(
			'hero_year',
			[
				'label' => __('Year', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('2024', 'construz')
			]
		);
        $repeater->add_control(
			'hero_img',
			[
				'label'    => __( 'Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $repeater->add_control(
			'hero_text',
			[
				'label' => __('Text', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __('We craft unique digital experiences. With more than 7 years of expertise we design and code clean websites.', 'construz')
			]
		);
		$repeater->add_control(
			'circle_img',
			[
				'label'    => __( 'Circle Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
			]
		);
        $repeater->add_control(
			'btn_url',
			[
				'label' => __('Circle Button URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
		$repeater->add_control(
			'slider_nmbr',
			[
				'label' => __('Slider Number 01', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('1. Construction', 'construz')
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
						'hero_title' 		=> __( 'RECONSTRUCTION', 'construz' ),
                        'hero_year'         => __( '2024', 'construz' ),
						'hero_img' 	        => Utils::get_placeholder_image_src(),
                        'hero_text'         => __( 'We craft unique digital experiences. With more than 7 years of expertise we design and code clean websites.', 'construz' ),
						'btn_url' 		    => __( '#', 'construz' ),
						'slider_nmbr'       => __( '1. Construction', 'construz' ),
					],
				],
			]
		);
        $this->end_controls_section();

        // Content
		$this->start_controls_section(
			'Content_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'hero_slider_img',
			[
				'label'    => __( 'Slider Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'shape_img_01',
			[
				'label'    => __( 'Shape Image 01', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'shape_img_02',
			[
				'label'    => __( 'Shape Image 02', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'shape_img_03',
			[
				'label'    => __( 'Shape Image 03', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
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
					'{{WRAPPER}} .hero-style2 .hero-title' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style2 .hero-title',
			]
		);
		$this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .hero-style2 .hero-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

		// Year Style
        $this->start_controls_section(
			'year_style',
			[
				'label' 	=> __( 'Year', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'year_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-style2 .hero-title span' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'year_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style2 .hero-title span',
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
					'{{WRAPPER}} .hero-style2 .hero-text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style2 .hero-text',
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
					'{{WRAPPER}} .hero-style2 .hero-tag .hero-tag_icon' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'arrow_icon_bg_color',
			[
				'label' 		=> __( 'Icon bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-style2 .hero-tag .hero-tag_icon' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->end_controls_section();

		// Number Style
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
					'{{WRAPPER}} .hero-2 .hero-number-slider2 .slider-number' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'nmbr_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-2 .hero-number-slider2 .slider-number',
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>
            <div class="hero-wrapper hero-2" id="hero">
                <div class="section-animation-shape1-1 shape-mockup animation-infinite" 
                    style="background-image: url('<?php echo esc_url($settings['hero_slider_img']['url']); ?>');">
                </div>
                <div class="hero-slider2">
                    <?php foreach( $slides as $slide  ): ?>
                        <div class="hero-slide">
                            <div class="container">
                                <div class="hero-style2">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <h1 class="hero-title" data-ani="slider-custom-anim-left" data-ani-delay="0.1s">
                                                <?php echo esc_html($slide['hero_title']); ?>
                                                <span class="year">
                                                    <?php echo esc_html($slide['hero_year']); ?>
                                                </span>
                                            </h1>
                                        </div>
                                        <div class="col-lg-7">
                                            <div class="hero-thumb text-center" data-ani="slideinleft" data-ani-delay="0.4s">
                                                <img src="<?php echo esc_url($slide['hero_img']['url']); ?>" alt="img">
                                            </div>
                                        </div>
                                        <div class="col-lg-5">
                                            <p class="hero-text" data-ani="slider-custom-anim-left" data-ani-delay="0.2s">
                                                <?php echo esc_html($slide['hero_text']); ?>
											</p>
											
											<?php if( !empty( $slide['circle_img']['url'] ) ): ?>
												<div class="hero-tag" data-ani="slideinup" data-ani-delay="0.4s">
													<span class="circle">
														<img src="<?php echo esc_url( $slide['circle_img']['url'] ); ?>" alt="">
													</span>
													<a href="<?php echo esc_url($slide['btn_url']['url']); ?>" class="hero-tag_icon">
														<i class="ri-arrow-right-up-line"></i>
													</a>
												</div>
											<?php endif; ?>
                                        </div>
                                    </div>
                                </div>                
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="container">
                    <div class="row hero-number-slider2">
						<?php foreach( $slides as $slide  ): ?>
							<div class="col-lg-auto">
								<div class="slider-number">
									<?php echo esc_html($slide['slider_nmbr']); ?>
								</div>
							</div>
						<?php endforeach; ?>
                    </div> 
                </div>
                <div class="hero-shape2-1 shape-mockup jump-reverse d-lg-block d-none">
                    <img src="<?php echo esc_url($settings['shape_img_01']['url']); ?>" alt="img">
                </div>
                <div class="hero-shape2-2 shape-mockup jump d-sm-block d-none">
                    <img src="<?php echo esc_url($settings['shape_img_02']['url']); ?>" alt="img">
                </div>
                <div class="hero-shape2-3 shape-mockup jump-reverse d-xl-block d-none">
                    <img src="<?php echo esc_url($settings['shape_img_03']['url']); ?>" alt="img">
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Hero_Slider_Two() );