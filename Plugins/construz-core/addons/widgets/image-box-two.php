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
class Image_Box_Two extends Widget_Base {

	public function get_name() {
		return 'image_box_two';
	}

	public function get_title() {
		return __( 'Image Box Two', 'construz' );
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
			'main_image01',
			[
				'label' 	=> __( 'Image 01', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'main_image02',
			[
				'label' 	=> __( 'Image 02', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);
		$this->add_control(
			'counter_number',
			[
				'label' 	=> __( 'Number', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
				'default'   => __( '2.6', 'construz' ),
			]
        );
		$this->add_control(
			'counter_suffix',
			[
				'label' 	=> __( 'Number', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
				'default'   => __( 'k+', 'construz' ),
			]
        );
		$this->add_control(
			'counter_title',
			[
				'label' 	=> __( 'Title', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
				'label_block' => true,
				'default'   => __( 'Client satisfaction our services', 'construz' ),
			]
        );
        $this->add_control(
			'group_image',
			[
				'label' 	=> __( 'Clients Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->end_controls_section();

        // Image one Style
        $this->start_controls_section(
			'img01_style',
			[
				'label' 	=> __( 'Image one', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'img01_width',
			[
				'label' => esc_html__( 'Width', 'construz' ),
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
					'{{WRAPPER}} .about-thumb4 .about-img-1 img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'img01_height',
			[
				'label' => esc_html__( 'Height', 'construz' ),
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
					'{{WRAPPER}} .about-thumb4 .about-img-1 img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// Image two Style
        $this->start_controls_section(
			'img02_style',
			[
				'label' 	=> __( 'Image Two', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'img02_width',
			[
				'label' => esc_html__( 'Width', 'construz' ),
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
					'{{WRAPPER}} .about-thumb4 .about-img-2 img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'img02_height',
			[
				'label' => esc_html__( 'Height', 'construz' ),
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
					'{{WRAPPER}} .about-thumb4 .about-img-2 img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'img02_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .about-thumb4 .about-img-2',
			]
		);
        $this->end_controls_section();

		// Shape Image Style
        $this->start_controls_section(
			'shape_img_style',
			[
				'label' 	=> __( 'Image Two', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'shape_img_width',
			[
				'label' => esc_html__( 'Width', 'construz' ),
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
					'{{WRAPPER}} .about-thumb4 .client-group-4-1 img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// number style
        $this->start_controls_section(
			'number_style',
			[
				'label' 	=> __( 'Number', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'number_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .about-thumb4 .about-counter-wrap .about-counter-number' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'number_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .about-thumb4 .about-counter-wrap .about-counter-number',
			]
		);
        $this->add_responsive_control(
            'number_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .about-thumb4 .about-counter-wrap .about-counter-number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->end_controls_section();

		// Title style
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
					'{{WRAPPER}} .about-thumb4 .about-counter-wrap .about-counter-text' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .about-thumb4 .about-counter-wrap .about-counter-text',
			]
		);
        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .about-thumb4 .about-counter-wrap .about-counter-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();

		?>
            <div class="about-thumb4"> 
                <div class="about-img-1">
                    <img src="<?php echo esc_url($settings['main_image01']['url']) ?>" alt="img">
                </div>
                <div class="about-img-2">
                    <img src="<?php echo esc_url($settings['main_image02']['url']) ?>" alt="img">
                </div>
                <div class="client-group-4-1 jump">
                    <img src="<?php echo esc_url($settings['group_image']['url']) ?>" alt="img">
                </div>
                <div class="about-counter-wrap">
                    <h3 class="about-counter-number">
						<span class="counter-number">
							<?php echo esc_html($settings['counter_number']); ?>
						</span>
						<?php echo esc_html($settings['counter_suffix']); ?>
					</h3>
                    <p class="about-counter-text">
						<?php echo esc_html($settings['counter_title']); ?>
					</p>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Image_Box_Two() );