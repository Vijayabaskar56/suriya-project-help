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
class Testimonial_Slider_One extends Widget_Base {

	public function get_name() {
		return 'testimonial_slider_one';
	}

	public function get_title() {
		return __( 'Testimonial Slider One', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'testimonial_section',
			[
				'label' 	=> __( 'Testimonials', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$repeater = new Repeater();

        $repeater->add_control(
			'quote_img',
			[
				'label'    => __( 'Quote Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $repeater->add_control(
			'author_img',
			[
				'label'    => __( 'Author Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);	
        $repeater->add_control(
			't_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Best Company!', 'construz')
			]
		);
        $repeater->add_control(
			't_text',
			[
				'label' => __('Text', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __('Tortor posuere ac ut consequat. Tellusi elem isis etum sag ittis vitae et leo duis ut diam. Odio ut sem nulla phar. Purus sit ame nus mas do eiusmod.', 'construz')
			]
		);
		$repeater->add_control(
			'author_name',
			[
				'label' => __('Author Name', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Aleesha brown.', 'construz')
			]
		);
        $repeater->add_control(
			'designation',
			[
				'label' => __('Designation', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('CEO at Construz', 'construz')
			]
		);
		$this->add_control(
			'slides',
			[
				'label' 		=> __( 'List Item', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'quote_img' 	=> Utils::get_placeholder_image_src(),
						'author_img' 	=> Utils::get_placeholder_image_src(),
						't_title' 		=> __( 'Best Company!', 'construz' ),
						't_text'   	    => __( 'Tortor posuere ac ut consequat. Tellusi elem isis etum sag ittis vitae et leo duis ut diam. Odio ut sem nulla phar. Purus sit ame nus mas do eiusmod.', 'construz' ),
						'author_name' 	=> __( 'Aleesha brown.', 'construz' ),
						'designation' 	=> __( 'CEO at Construz', 'construz' ),
					],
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
			'arrow_left_icon',
			[
				'label' => __('Left Arrow', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-left-down-line',
					'library' => 'solid',
				],
			]
		);
		$this->add_control(
			'arrow_right_icon',
			[
				'label' => __('Right Arrow', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-right-up-line',
					'library' => 'solid',
				],
			]
		);
		$this->add_control(
			'client_group_thumb',
			[
				'label'    => __( 'Client Group Thumb', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
		$this->add_control(
			'counter_number',
			[
				'label' => __('Number', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('2', 'construz')
			]
		);
		$this->add_control(
			'number_suffix',
			[
				'label' => __('Suffix', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('m+', 'construz')
			]
		);
		$this->add_control(
			'counter_text',
			[
				'label' => __('Counter Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Success Peoples', 'construz')
			]
		);
        $this->end_controls_section();

        // Title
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
					'{{WRAPPER}} .testi-card .testi-card_title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card .testi-card_title',
			]
		);
		$this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .testi-card .testi-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

		// Text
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
					'{{WRAPPER}} .testi-card .testi-card_text' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card .testi-card_text',
			]
		);
		$this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .testi-card .testi-card_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

		// Author Name
        $this->start_controls_section(
			'author_name_style',
			[
				'label' 	=> __( 'Author Name', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'author_name_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .testi-card .testi-profile-title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'author_name_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card .testi-profile-title',
			]
		);
        $this->end_controls_section();

		// Designation
        $this->start_controls_section(
			'designation_style',
			[
				'label' 	=> __( 'Designation', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'designation_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .testi-card .testi-profile-desig' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'designation_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card .testi-profile-desig',
			]
		);
        $this->end_controls_section();

		// Item
        $this->start_controls_section(
			'item_style',
			[
				'label' 	=> __( 'Item', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_responsive_control(
			'item_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .btn-wrap' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
        );
        $this->end_controls_section();

		// Arrow Icon
        $this->start_controls_section(
			'arrow_icon_style',
			[
				'label' 	=> __( 'Arrow Icon', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'arrow_icon_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2 i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .slick-arrow.style2 svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'arrow_icon_hover_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2:hover i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .slick-arrow.style2:hover svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'arrow_icon_bg_color',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .slick-arrow.style2' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'arrow_icon_hover_bg_color',
			[
				'label' 	=> __( 'Hover Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .slick-arrow.style2:hover' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'arrow_icon_size',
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
					'{{WRAPPER}} .slick-arrow.style2 i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .slick-arrow.style2 svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'arrow_icon_width',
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
					'{{WRAPPER}} .slick-arrow.style2' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'arrow_icon_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .slick-arrow.style2',
			]
		);
		$this->add_responsive_control(
			'arrow_icon_border_radius',
			[
				'label' 		=> __( 'Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .slick-arrow.style2' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
        $this->end_controls_section();

		// Counter Style
        $this->start_controls_section(
			'counter_style',
			[
				'label' 	=> __( 'Counter Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'counter_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .testi-counter-wrap .testi-counter-number' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'counter_typography',
				'label' 	=> __( 'Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .testi-counter-wrap .testi-counter-number',
			]
        );
		$this->add_responsive_control(
			'counter_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .testi-counter-wrap .testi-counter-number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
        );
        $this->end_controls_section();

		// Counter Text Style
        $this->start_controls_section(
			'counter_text_style',
			[
				'label' 	=> __( 'Counter Text Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'counter_text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .testi-counter-wrap .testi-counter-text' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'counter_text_typography',
				'label' 	=> __( 'Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .testi-counter-wrap .testi-counter-text',
			]
        );
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>

            <div class="row testi-slider1">
				<?php foreach( $slides as $slide  ): ?>
					<div class="col-lg-6">
						<div class="testi-card">
							<div class="quote-icon">
								<img src="<?php echo esc_url($slide['quote_img']['url']) ?>" alt="img">
							</div>                                          
							<div class="testi-card-thumb">
								<img src="<?php echo esc_url($slide['author_img']['url']) ?>" alt="img">
							</div>  
							<div class="testi-card_content">
								<h4 class="testi-card_title">
									<?php echo esc_html($slide['t_title']); ?>
								</h4>
								<p class="testi-card_text">
									<?php echo esc_html($slide['t_text']); ?>
								</p>
								<div class="testi-card-profile">
									<h4 class="testi-profile-title"><?php echo esc_html($slide['author_name']); ?></h4>
									<span class="testi-profile-desig"><?php echo esc_html($slide['designation']); ?></span>                                                                       
								</div>
							</div>                        
						</div>
					</div>
				<?php endforeach; ?>
            </div> 
            <div class="btn-wrap">
                <div class="icon-box">
                    <button data-slick-prev=".testi-slider1" class="slick-arrow style2 default">
						<?php \Elementor\Icons_Manager::render_icon($settings["arrow_left_icon"], ['aria-hidden' => 'true']); ?>
					</button>
                    <button data-slick-next=".testi-slider1" class="slick-arrow style2 default">
						<?php \Elementor\Icons_Manager::render_icon($settings["arrow_right_icon"], ['aria-hidden' => 'true']); ?>
					</button>
                </div>
                <div class="client-group-thumb">
					<img src="<?php echo esc_url($settings['client_group_thumb']['url']) ?>" alt="img">
                </div>
                <div class="testi-counter-wrap">
                    <h3 class="testi-counter-number">
						<span class="counter-number">
							<?php echo esc_html($settings['counter_number']); ?>
						</span>
						<?php echo esc_html($settings['number_suffix']); ?>
					</h3>
                    <p class="testi-counter-text"><?php echo esc_html($settings['counter_text']); ?></p>                            
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Testimonial_Slider_One() );