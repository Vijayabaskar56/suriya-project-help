<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Utils;
/**
 *
 * Button Widget .
 *
 */
class Construz_Service_Two extends Widget_Base {

	public function get_name() {
		return 'construz_service_two';
	}

	public function get_title() {
		return __( 'Construz Service Two', 'construz' );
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
			'shadow_text',
			[
				'label' => __('Shadow Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('SERVICES - 01', 'construz')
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
				'default' => __('General construction', 'construz')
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
				'default' => __('Explore Service', 'construz')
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
					'{{WRAPPER}} .service-card.style3' => 'background-color: {{VALUE}}',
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
					'{{WRAPPER}}  .service-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .service-card',
			]
		);
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_hover_border',
				'label' 	=> __( 'Hover Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .service-card:hover',
			]
		);
		$this->add_responsive_control(
			'box_border_radius',
			[
				'label' 		=> __( 'Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .service-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

        // Shadow Text
        $this->start_controls_section(
			'shadow_style',
			[
				'label' 	=> __( 'Shadow Text', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'shadow_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card-shadow-text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'shadow_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card-shadow-text',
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
				'selector' => '{{WRAPPER}} .service-card_title',
			]
		);
        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .service-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .service-card_text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .service-card_text',
			]
		);
        $this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .service-card_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Icon Style
        $this->start_controls_section(
			'icon_style',
			[
				'label' 	=> __( 'Icon', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'extra_icon_size',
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
					'{{WRAPPER}} .service-card .btn-wrap .icon-btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .service-card .btn-wrap .icon-btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_control(
			'extra_icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card .btn-wrap .icon-btn' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'extra_icon_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card .btn-wrap .icon-btn' => 'background-color: {{VALUE}}',
                ]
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
					'{{WRAPPER}} .service-card .btn-wrap .btn' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_color_hover',
			[
				'label' 		=> __( 'Button Color Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card .btn-wrap .btn:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_bg_color',
			[
				'label' 		=> __( 'Button Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card .btn-wrap .btn' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'button_bg_color_hover',
			[
				'label' 		=> __( 'Button Background Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card .btn-wrap .btn::after' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .service-card .btn-wrap .btn::before' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 		=> 'button_typography',
				'label' 	=> __( 'Typography', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .service-card .btn-wrap .btn',
			]
        );
		$this->add_responsive_control(
			'button_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .service-card .btn-wrap .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ]
			]
		);
		$this->add_control(
			'icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .service-card .btn-wrap .btn i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .service-card .btn-wrap .btn svg path' => 'path: {{VALUE}}',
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
					'{{WRAPPER}} .service-card .btn-wrap .btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .service-card .btn-wrap .btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();

		?>
            <div class="service-card style3">
                <div class="service-card-shadow-text">
                    <?php echo esc_html($settings['shadow_text']); ?>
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
                        <div class="icon-btn">
                            <?php \Elementor\Icons_Manager::render_icon($settings["btn_icon"], ['aria-hidden' => 'true']); ?>
                        </div>
                        <a href="<?php echo esc_url($settings['details_url']['url']) ?>" class="btn">
                            <?php echo esc_html($settings['btn_text']); ?>
                            <?php \Elementor\Icons_Manager::render_icon($settings["btn_icon"], ['aria-hidden' => 'true']); ?>
                        </a>
                    </div>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Construz_Service_Two() );