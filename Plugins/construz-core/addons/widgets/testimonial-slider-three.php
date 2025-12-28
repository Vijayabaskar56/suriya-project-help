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
class Testimonial_Slider_Three extends Widget_Base {

	public function get_name() {
		return 'testimonial_slider_three';
	}

	public function get_title() {
		return __( 'Testimonial Slider Three', 'construz' );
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
						'author_img' 	=> Utils::get_placeholder_image_src(),
						'quote_img' 	=> Utils::get_placeholder_image_src(),
						't_title' 		=> __( 'Best Company!', 'construz' ),
						't_text'   	    => __( 'Tortor posuere ac ut consequat. Tellusi elem isis etum sag ittis vitae et leo duis ut diam. Odio ut sem nulla phar. Purus sit ame nus mas do eiusmod.', 'construz' ),
						'author_name' 	=> __( 'Aleesha brown.', 'construz' ),
						'designation' 	=> __( 'CEO at Construz', 'construz' ),
					],
				],
			]
		);
        $this->end_controls_section();

        // Author Image
        $this->start_controls_section(
			'author_img_style',
			[
				'label' 	=> __( 'Author Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_responsive_control(
			'author_img_size',
			[
				'label' => __('Image Size', 'construz'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'devices' => ['desktop', 'tablet', 'mobile'],
				'desktop_default' => [
					'size' => 70,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}}  .testi-card.style2 .testi-card-thumb img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_responsive_control(
			'author_img_radius',
			[
				'label' => __('Border Radius', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .testi-card.style2 .testi-card-thumb img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
        $this->add_control(
            'author_img_gap',
            [
                'label' => __('Gap', 'construz'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 15,
                ],
                'selectors' => [
                    '{{WRAPPER}} .testi-card.style2 .testi-card-thumb' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Quote Image
        $this->start_controls_section(
			'quote_img_style',
			[
				'label' 	=> __( 'Author Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_responsive_control(
			'quote_img_width',
			[
				'label' => __('Image Width', 'construz'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}}  .testi-card.style2 .quote-icon img' => 'width: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_responsive_control(
			'quote_img_height',
			[
				'label' => __('Image Height', 'construz'),
				'type' => Controls_Manager::SLIDER,
				'size_units' => ['px', '%'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 200,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}}  .testi-card.style2 .quote-icon img' => 'height: {{SIZE}}{{UNIT}};',
				]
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
					'{{WRAPPER}} .testi-card.style2 .testi-card_title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card.style2 .testi-card_title',
			]
		);
		$this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .testi-card.style2 .testi-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .testi-card.style2 .testi-card_text' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card.style2 .testi-card_text',
			]
		);
		$this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .testi-card.style2 .testi-card_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .testi-card.style2 .testi-profile-title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'author_name_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card.style2 .testi-profile-title',
			]
		);
        $this->add_control(
            'author_name_gap',
            [
                'label' => __('Gap', 'construz'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', '%'],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                    'em' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 10,
                ],
                'selectors' => [
                    '{{WRAPPER}} .testi-card .testi-card-profile' => 'gap: {{SIZE}}{{UNIT}};',
                ],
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
					'{{WRAPPER}} .testi-card.style2 .testi-profile-desig' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'designation_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card.style2 .testi-profile-desig',
			]
		);
        $this->end_controls_section();

		// Dot Style
        $this->start_controls_section(
			'dot_style',
			[
				'label' 	=> __( 'Dots', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'dots_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .testi-slider2 .slick-dots button' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'dots_active_color',
			[
				'label' 		=> __( 'Active Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .testi-slider2 .slick-dots li.slick-active button' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_responsive_control(
            'dots_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .testi-slider2 .slick-dots' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>
            <div class="row testi-slider2">
				<?php foreach( $slides as $slide  ): ?>
                    <div class="col-12">
                        <div class="testi-card style2">
                            <div class="testi-card-thumb">
                                <img src="<?php echo esc_url($slide['author_img']['url']) ?>" alt="img">
                                <div class="quote-icon">
                                    <img src="<?php echo esc_url($slide['quote_img']['url']) ?>" alt="img">
                                </div>                                          
                            </div>  
                            <div class="testi-card_content">
                                <h4 class="testi-card_title"><?php echo esc_html($slide['t_title']); ?></h4>
                                <p class="testi-card_text"><?php echo esc_html($slide['t_text']); ?></p>
                                <div class="testi-card-profile">
                                    <h4 class="testi-profile-title"><?php echo esc_html($slide['author_name']); ?></h4>
                                    <span class="testi-profile-desig"><?php echo esc_html($slide['designation']); ?></span>                                                                       
                                </div>
                            </div>                        
                        </div>
                    </div>
				<?php endforeach; ?>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Testimonial_Slider_Three() );