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
class Hero_Slider_Four extends Widget_Base {

	public function get_name() {
		return 'hero_slider_four';
	}

	public function get_title() {
		return __( 'Hero Slider Four', 'construz' );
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
			'shadow_text',
			[
				'label' => __('Shadow Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Architecture', 'construz')
			]
		);
        $repeater->add_control(
			'shadow_text02',
			[
				'label' => __('Shadow Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Contact Info ', 'construz')
			]
		);
        $repeater->add_control(
			'shadow_arrow_img',
			[
				'label'    => __( 'Shadow Arrow', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $repeater->add_control(
			'shadow_text03',
			[
				'label' => __('Shadow Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __(' Scroll Down', 'construz')
			]
		);
        $repeater->add_control(
			'hero_subtitle',
			[
				'label' => __('Subtitle', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Our Vision ', 'construz')
			]
		);
        $repeater->add_control(
			'subtitle_arrow_img',
			[
				'label'    => __( 'Shadow Arrow', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $repeater->add_control(
			'hero_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Comprehensive', 'construz')
			]
		);
        $repeater->add_control(
			'hero_title02',
			[
				'label' => __('Second Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('architectural solutions', 'construz')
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
			'circle_img',
			[
				'label'    => __( 'Circle Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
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

        // Sub Title Style
        $this->start_controls_section(
			'subtitle_style',
			[
				'label' 	=> __( 'Subtitle', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'subtitle_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-style4 .hero-subtitle' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'subtitle_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style4 .hero-subtitle',
			]
		);
		$this->add_responsive_control(
            'subtitle_margin',
            [
                'label'      => __( 'margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .hero-style4 .hero-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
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
					'{{WRAPPER}} .hero-style4 .hero-title' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style4 .hero-title',
			]
		);
		$this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .hero-style4 .hero-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .hero-style4 .hero-text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-style4 .hero-text',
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
					'{{WRAPPER}} .hero-style4 .hero-tag .hero-tag_icon' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'arrow_icon_bg_color',
			[
				'label' 		=> __( 'Icon bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-style4 .hero-tag .hero-tag_icon' => 'background-color: {{VALUE}}',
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
					'{{WRAPPER}} .hero-4 .hero-4-number-tab .tab-btn' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'active_nmbr_color',
			[
				'label' 		=> __( 'Active Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .hero-4 .hero-4-number-tab .tab-btn.active' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'nmbr_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .hero-4 .hero-4-number-tab .tab-btn',
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>
            <div class="hero-wrapper hero-4" id="hero">
                <div class="hero-slider4">
                    <?php foreach( $slides as $slide  ): ?>
                        <div class="hero-slide" style="background-image: url('<?php echo esc_url($slide['hero_bg_img']['url']); ?>');" data-overlay="title" data-opacity="4">
                            <div class="container">
                                <div class="hero-style4">
                                    <div class="hero-shadow-text">
                                        <?php echo esc_html($slide['shadow_text']); ?>
                                    </div>
                                    <div class="jump-reverse hero-shadow-text-wrap">
                                        <div class="hero-shadow-text2">
                                            <?php echo esc_html($slide['shadow_text02']); ?>
                                            <img src="<?php echo esc_url($slide['shadow_arrow_img']['url']); ?>" alt="img">
                                            <?php echo esc_html($slide['shadow_text03']); ?>
                                        </div>
                                    </div>
                                    <div class="row align-items-center">
                                        <div class="col-xxl-7 col-xl-8">
                                            <div class="hero-subtitle" data-ani="slider-custom-anim-left" data-ani-delay="0.1s">
                                                <?php echo esc_html($slide['hero_subtitle']); ?>
                                                <img src="<?php echo esc_url($slide['subtitle_arrow_img']['url']); ?>" alt="img">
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
                                        </div>
										<?php if( !empty( $slide['circle_img']['url'] ) ): ?>
											<div class="col-xxl-5 col-xl-4 text-xl-center">
												<div class="hero-tag" data-ani="slideinup" data-ani-delay="0.4s">
													<span class="circle">
														<img src="<?php echo esc_url( $slide['circle_img']['url'] ); ?>" alt="">
													</span>
													<a href="contact.html" class="hero-tag_icon">
														<i class="ri-arrow-right-up-line"></i>
													</a>
												</div>                                
											</div>
										<?php endif; ?>
                                    </div>
                                </div>                
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="container">
					<div class="hero-4-number-tab">
						<?php
							$slides = $settings['slides']; 
							if ( ! empty( $slides ) ) {
								foreach ( $slides as $index => $slide ) {
									$active_class = $index === 0 ? 'active' : ''; 
									echo '<button class="tab-btn ' . esc_attr( $active_class ) . '" type="button">' . str_pad($index + 1, 2, '0', STR_PAD_LEFT) . '</button>';
								}
							}
						?>
					</div>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Hero_Slider_Four() );