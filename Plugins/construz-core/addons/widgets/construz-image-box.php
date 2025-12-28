<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\Repeater;
/**
 *
 * Image Widget .
 *
 */
class Construz_Image_Box extends Widget_Base {

	public function get_name() {
		return 'construz_imagebox';
	}
     
	public function get_title() {
		return __( 'Image Box', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';    
    }

	public function get_categories() {
		return [ 'construz' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'image_section',
			[
				'label' 	=> __( 'Image Box', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
			'imagebox_layout',
			[
				'label' => __( 'Style', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'style-01',
				'options' => [
					'style-01' => __( 'Style 1', 'construz' ),
					'style-02' => __( 'Style 2', 'construz' ),
				],
			]
		);
		$this->add_control(
			'main_image',
			[
				'label' 	=> __( 'Main Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);
		$this->add_control(
			'counter_bg_image',
			[
				'label' 	=> __( 'Counter Bg', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'imagebox_layout' => 'style-01',
				],
			]
		);
		$this->add_control(
			'shape_image',
			[
				'label' 	=> __( 'Shape Image image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'imagebox_layout' => 'style-02',
				],
			]
		);
		$this->add_control(
			'icon_image',
			[
				'label' 	=> __( 'Icon image', 'construz' ),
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
				'default'   => __( '40', 'construz' ),
			]
        );
		$this->add_control(
			'counter_suffix',
			[
				'label' 	=> __( 'Suffix', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
				'default'   => __( '+', 'construz' ),
			]
        );
		$this->add_control(
			'counter_title',
			[
				'label' 	=> __( 'Title', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
				'label_block' => true,
				'default'   => __( 'Business Experience', 'construz' ),
			]
        );
		$this->end_controls_section();

		// Shape image style
        $this->start_controls_section(
			'shape_img_style',
			[
				'label' 	=> __( 'Shape Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
					'imagebox_layout' => 'style-02',
				],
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
					'{{WRAPPER}} .about-counter-shape img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

		// icon image style
        $this->start_controls_section(
			'icon_img_style',
			[
				'label' 	=> __( 'Icon Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'icon_img_width',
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
					'{{WRAPPER}} .about-counter-icon img' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .client-group-thumb img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

		// border style
        $this->start_controls_section(
			'border_style',
			[
				'label' 	=> __( 'Border', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'border_color',
			[
				'label' 	=> __( 'Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .about-thumb2:after' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .about-thumb1 .about-img-1:after' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'border_width',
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
					'{{WRAPPER}} .about-thumb2:after' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .about-thumb1 .about-img-1:after' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'border_height',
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
					'{{WRAPPER}} .about-thumb2:after' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .about-thumb1 .about-img-1:after' => 'width: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .about-counter-wrap .about-counter-number' => 'color: {{VALUE}}',
					'{{WRAPPER}} .about-thumb1 .about-counter-wrap .about-counter-number' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'number_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .about-counter-wrap .about-counter-number',
				'selector' => '{{WRAPPER}} .about-thumb1 .about-counter-wrap .about-counter-number',
			]
		);
        $this->add_responsive_control(
            'number_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .about-counter-wrap .about-counter-number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .about-thumb1 .about-counter-wrap .about-counter-number' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .about-counter-wrap.style2 .about-counter-text' => 'color: {{VALUE}}',
					'{{WRAPPER}} .about-counter-wrap .about-counter-text' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'title_stroke_color',
			[
				'label' 		=> __( 'Stroke Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .about-counter-wrap.style2 .about-counter-text' => '-webkit-text-stroke-color: {{VALUE}}',
					'{{WRAPPER}} .about-counter-wrap .about-counter-text' => '-webkit-text-stroke-color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .about-counter-wrap.style2 .about-counter-text',
				'selector' => '{{WRAPPER}} .about-counter-wrap .about-counter-text',
			]
		);
        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .about-counter-wrap.style2 .about-counter-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                    '{{WRAPPER}} .about-counter-wrap .about-counter-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->end_controls_section();

		// box style
        $this->start_controls_section(
			'box_style',
			[
				'label' 	=> __( 'Box', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'box_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .about-thumb2 .about-counter-wrap' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .about-thumb1 .about-counter-wrap' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_responsive_control(
			'img_box_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .about-thumb2 .about-counter-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}}  .about-thumb1 .about-counter-wrap' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .about-thumb2 .about-counter-wrap',
                'selector' 	=> '{{WRAPPER}} .about-thumb1 .about-counter-wrap',
			]
		);
		$this->end_controls_section();

	}

	protected function render() {
        $settings = $this->get_settings_for_display();
		$imagebox = $settings[ 'imagebox_layout' ];
		
		?>
            <?php
                if ($imagebox) {
                    include('image-box/'.$imagebox.'.php');
                }
            ?>
	    <?php
	}
}
$widgets_manager->register( new \Construz_Image_Box() );