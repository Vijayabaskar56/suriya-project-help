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
class Testimonial_Slider_Two extends Widget_Base {

	public function get_name() {
		return 'testimonial_slider_two';
	}

	public function get_title() {
		return __( 'Testimonial Slider Two', 'construz' );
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
				'default' => __('We craft unique digital experiences. With more than 7 years of expertise we design and code clean.', 'construz')
			]
		);
        $repeater->add_control(
			'author_name',
			[
				'label' => __('Author Name', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Christopher', 'construz')
			]
		);
        $repeater->add_control(
			'designation',
			[
				'label' => __('Designation', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('/ Engineer', 'construz')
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
        $this->add_control(
			'slides',
			[
				'label' 		=> __( 'List Item', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'author_img' 	=> Utils::get_placeholder_image_src(),
						't_title' 		=> __( 'Best Company!', 'construz' ),
						't_text'   	    => __( 'We craft unique digital experiences. With more than 7 years of expertise we design and code clean.', 'construz' ),
						'author_name' 	=> __( 'Christopher', 'construz' ),
						'designation' 	=> __( '/ Engineer', 'construz' ),
						'quote_img' 	=> Utils::get_placeholder_image_src(),
					],
				],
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
					'{{WRAPPER}} .testi-card.style3 .testi-card_title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card.style3 .testi-card_title',
			]
		);
		$this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .testi-card.style3 .testi-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .testi-card.style3 .testi-card_text' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card.style3 .testi-card_text',
			]
		);
		$this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .testi-card.style3 .testi-card_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .testi-card.style3 .testi-profile-title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'author_name_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card.style3 .testi-profile-title',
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
					'{{WRAPPER}} .testi-card.style3 .testi-profile-desig' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'designation_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .testi-card.style3 .testi-profile-desig',
			]
		);
        $this->end_controls_section();

        // Rating
        $this->start_controls_section(
			'rating_style',
			[
				'label' 	=> __( 'Rating', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'rating_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .testi-card.style3 .testi-card_review i' => 'color: {{VALUE}} !important',
                ]
			]
        ); 
        $this->add_responsive_control(
			'rating_icon_size',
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
					'{{WRAPPER}} .testi-card.style3 .testi-card_review i' => 'font-size: {{SIZE}}{{UNIT}};',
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
			'arrow_icon_bg_color',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .testi-card.style3' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'arrow_icon_hover_bg_color',
			[
				'label' 	=> __( 'Hover Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .testi-slider3 .slick-slide.slick-center .testi-card.style3' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .testi-card.style3:hover' => 'background-color: {{VALUE}}',
                ],
			]
        );
        $this->add_responsive_control(
			'box_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .testi-card.style3' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>

            <div class="row testi-slider3">
				<?php foreach( $slides as $slide  ): ?>
                    <div class="col-lg-4">
                        <div class="testi-card style3">
                            <div class="testi-card-thumb">
                                <img src="<?php echo esc_url($slide['author_img']['url']) ?>" alt="img">
                                <div class="media-body">
                                    <h4 class="testi-card_title">
                                        <?php echo esc_html($slide['t_title']); ?>
                                    </h4>
                                    <div class="testi-card_review">
                                        <i class="ri-star-fill"></i>
                                        <i class="ri-star-fill"></i>
                                        <i class="ri-star-fill"></i>
                                        <i class="ri-star-fill"></i>
                                        <i class="ri-star-fill"></i>
                                    </div>
                                </div>                                       
                            </div>  
                            <div class="testi-card_content">
                                <p class="testi-card_text">
                                    <?php echo esc_html($slide['t_text']); ?>
                                </p>
                                <div class="testi-card-profile">
                                    <h4 class="testi-profile-title">
                                        <?php echo esc_html($slide['author_name']); ?>
                                    </h4>
                                    <span class="testi-profile-desig">
                                        <?php echo esc_html($slide['designation']); ?>
                                    </span>                                                                       
                                </div>
                            </div>                        
                            <div class="quote-icon">
                                <img src="<?php echo esc_url($slide['quote_img']['url']) ?>" alt="img">
                            </div>
                        </div>
                    </div>
				<?php endforeach; ?>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Testimonial_Slider_Two() );