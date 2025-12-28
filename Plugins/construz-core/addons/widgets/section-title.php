<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Utils;
/**
 *
 * Section Title Widget .
 *
 */
class Construz_Section_Title_Widget extends Widget_Base {

	public function get_name() {
		return 'construzsectiontitle';
	}

	public function get_title() {
		return __( 'Section Title', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'section_title_section',
			[
				'label'		 	=> __( 'Section Title', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
			'heading_style',
			[
				'label' 	=> __( 'Heading Style', 'construz' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> 'style-one',
				'options' 	=> [
					'style-one'   => __( 'Style One', 'construz' ),
					'style-two'   => __( 'Style Two', 'construz' ),
				],
			]
		);
		$this->add_control(
			'image',
			[
				'label'    => __( 'Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'heading_style' => ['style-one'],
				],
			]
		);
		$this->add_control(
			'icon',
			[
				'label' => __('Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-right-down-line',
					'library' => 'solid',
				],
				'condition' => [
					'heading_style' => 'style-two',
				],
			]
		);
		$this->add_control(
			'subtitle',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('ABOUT US', 'construz')
			]
		);
		$this->add_control(
			'title',
			[
				'label' => __('Subtitle', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __('We building everything that you needed', 'construz')
			]
		);
		$this->add_control(
			'description',
			[
				'label' => __('Description', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __('We craft unique digital experiences. With more than 7 years of expertise we design and code clean websites.', 'construz')
			]
		);
        $this->add_responsive_control(
			'section_title_align',
			[
				'label' 		=> __( 'Alignment', 'construz' ),
				'type' 			=> Controls_Manager::CHOOSE,
				'options' 		=> [
					'left' 	=> [
						'title' 		=> __( 'Left', 'construz' ),
						'icon' 			=> 'eicon-text-align-left',
					],
					'center' 	=> [
						'title' 		=> __( 'Center', 'construz' ),
						'icon' 			=> 'eicon-text-align-center',
					],
					'right' 	=> [
						'title' 		=> __( 'Right', 'construz' ),
						'icon' 			=> 'eicon-text-align-right',
					],
				],
				'default' 	=> 'left',
				'toggle' 	=> true,
				'selectors' 	=> [
					'{{WRAPPER}} .title-area' => 'text-align: {{VALUE}};',
                ]
			]
		);
        $this->end_controls_section();

		// Image style
        $this->start_controls_section(
			'img_style',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
					'heading_style' => 'style-one',
				],
			]
        );
		$this->add_responsive_control(
			'img_size',
			[
				'label' => __('Img Size', 'construz'),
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
					'size' => 25,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}}  .title-area .sub-title img' => 'width: {{SIZE}}{{UNIT}};',
				]
			]
		);
		$this->add_responsive_control(
			'img_gap',
			[
				'label' => __('Gap', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'default'	=>	[
					'top' => '0',
					'right' => '15',
					'bottom' => '0',
					'left' => '0'
				],
				'selectors' => [
					'{{WRAPPER}} .title-area .sub-title img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// Icon style
        $this->start_controls_section(
			'icon_style',
			[
				'label' 	=> __( 'Icon', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
					'heading_style' => 'style-two',
				],
			]
        );
		$this->add_control(
			'icon_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .title-area .sub-title i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .title-area .sub-title svg path' => 'fill: {{VALUE}}',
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
					'{{WRAPPER}} .title-area .sub-title i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .title-area .sub-title svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_gap',
			[
				'label' => __('Gap', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'default'	=>	[
					'top' => '0',
					'right' => '15',
					'bottom' => '0',
					'left' => '0'
				],
				'selectors' => [
					'{{WRAPPER}} .title-area .sub-title i, .title-area .sub-title svg' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// Subtitle style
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
					'{{WRAPPER}} .title-area .sub-title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'subtitle_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .title-area .sub-title',
			]
		);
        $this->add_responsive_control(
            'subtitle_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .title-area .sub-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .title-area .sec-title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .title-area .sec-title',
			]
		);
        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .title-area .sec-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

		// Text style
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
					'{{WRAPPER}} .title-area .sec-text' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .title-area .sec-text',
			]
		);
        $this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .title-area .sec-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

	}

	protected function render() {
        $settings = $this->get_settings_for_display();
		$heading_style = $settings['heading_style'];

		?>
			<?php
                if ($heading_style) {
                    include('title/'.$heading_style.'.php');
                }
            ?>
		<?php

	}
}
$widgets_manager->register( new \Construz_Section_Title_Widget() );