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
class Construz_Service_Three extends Widget_Base {

	public function get_name() {
		return 'construz_service_three';
	}

	public function get_title() {
		return __( 'Construz Service Three', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'service_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'service_number',
			[
				'label' => __('Number', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('01', 'construz')
			]
		);
        $this->add_control(
			'service_icon',
			[
				'label'    => __( 'Service Icon', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'service_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('GENERAL CONSTRUCTION', 'construz')
			]
		);
        $this->add_control(
			'description',
			[
				'label' => __('Description', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __('There are many passages of lorem ipsum available', 'construz')
			]
		);
        $this->add_control(
			'btn_text',
			[
				'label' => __('Button Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('READ MORE', 'construz')
			]
		);
        $this->add_control(
			'btn_icon',
			[
				'label' => __('Button Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-right-up-line',
					'library' => 'solid',
				],
			]
		);
        $this->add_control(
			'details_url',
			[
				'label' => __('Details URL', 'construz'),
				'type' =>  Controls_Manager::URL,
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
					'{{WRAPPER}} .service-card.style2 .service-card-number' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'nmbr_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card.style2 .service-card-number',
			]
		);
        $this->end_controls_section();

        // Tilte Style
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
					'{{WRAPPER}} .service-card_title a' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'title_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card_title a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card.style2 .service-card_title',
			]
		);
		$this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Title margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .service-card.style2 .service-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .service-card.style2 .service-card_text' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card.style2 .service-card_text',
			]
		);
		$this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'Title margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .service-card.style2 .service-card_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Button Style
        $this->start_controls_section(
			'btn_style',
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
					'{{WRAPPER}} .btn-with-icon' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_color_hover',
			[
				'label' 		=> __( 'Button Color Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn-with-icon:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'button_typography',
				'label' 	=> __( 'Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .btn-with-icon',
			]
        );
		$this->add_control(
			'icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn-with-icon .btn-icon i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .btn-with-icon .btn-icon svg path' => 'path: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_hover_color',
			[
				'label' 		=> __( 'Icon Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card.style2:hover .btn-with-icon .btn-icon i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .service-card.style2:hover .btn-with-icon .btn-icon svg path' => 'path: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_bg_color',
			[
				'label' 		=> __( 'Icon Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn-with-icon .btn-icon' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_hover_bg_color',
			[
				'label' 		=> __( 'Icon Hover Bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card.style2:hover .btn-with-icon .btn-icon' => 'background-color: {{VALUE}}',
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
					'{{WRAPPER}} .btn-with-icon .btn-icon i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .btn-with-icon .btn-icon svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'icon_box_size',
			[
				'label' => esc_html__( 'Width', 'construz' ),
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
					'{{WRAPPER}} .btn-with-icon .btn-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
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
			'box_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card.style2' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'box_hover_bg_color',
			[
				'label' 		=> __( 'Hover Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card.style2:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'box_hover_color',
			[
				'label' 		=> __( 'Hover All Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card.style2:hover .service-card_title a' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .service-card.style2:hover .service-card_text' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .service-card.style2:hover .btn-with-icon' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
			'box_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .service-card.style2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .service-card.style2',
			]
		);
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_hover_border',
				'label' 	=> __( 'Hover Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .service-card.style2:hover',
			]
		);
		$this->add_responsive_control(
			'box_border_radius',
			[
				'label' 		=> __( 'Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .service-card.style2' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();

		?>
            <div class="service-card style2">
                <div class="service-card-number">
                    <?php echo esc_html($settings['service_number']); ?>
                </div>
                <div class="service-card_content">
                    <div class="service-card_icon">
                        <img src="<?php echo esc_url($settings['service_icon']['url']) ?>" alt="img">
                    </div>
                    <h4 class="service-card_title">
                        <a href="<?php echo esc_url($settings['details_url']['url']) ?>">
                            <?php echo esc_html($settings['service_title']); ?>
                        </a>
                    </h4>
                    <p class="service-card_text">
                        <?php echo esc_html($settings['description']); ?>
                    </p>
                    <div class="btn-wrap">
                        <a href="<?php echo esc_url($settings['details_url']['url']) ?>" class="btn-with-icon">
                            <?php echo esc_html($settings['btn_text']); ?>
                            <span class="btn-icon">
                                <?php \Elementor\Icons_Manager::render_icon($settings["btn_icon"], ['aria-hidden' => 'true']); ?>
                            </span>                                        
                        </a>
                    </div>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Construz_Service_Three() );