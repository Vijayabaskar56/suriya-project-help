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
class Team_Member_One extends Widget_Base {

	public function get_name() {
		return 'team-member-one';
	}

	public function get_title() {
		return __( 'Team Member One', 'construz' );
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
			'team_bg',
			[
				'label'    => __( 'Background Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'member_name',
			[
				'label' => __('Member Name', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Penelopa Miller', 'construz')
			]
		);
        $this->add_control(
			'team_details_url',
			[
				'label' => __('Team Details URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
        $this->add_control(
			'designation',
			[
				'label' => __('Designation', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Head of Production', 'construz')
			]
		);

		$this->start_controls_tabs(
            'social_icons_tabs',
        );
		// Social Icons
		$this->start_controls_tab(
            'social_icons_tab',
            [
                'label' => esc_html__( 'Social Icons', 'construz' ),
            ]
        );
		$this->add_control(
			'icon_one',
			[
				'label' => __('Icon 01', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-facebook-fill',
					'library' => 'solid',
				],
			]
		);
		$this->add_control(
			'icon_two',
			[
				'label' => __('Icon 02', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-twitter-x-line',
					'library' => 'solid',
				],
			]
		);
		$this->add_control(
			'icon_three',
			[
				'label' => __('Icon 03', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-instagram-line',
					'library' => 'solid',
				],
			]
		);
        $this->end_controls_tab();

		// Icons Url
		$this->start_controls_tab(
            'social_icons_url_tab',
            [
                'label' => esc_html__( 'Url', 'construz' ),
            ]
        );
		$this->add_control(
			'icon_url_one',
			[
				'label' => __('URL 01', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
		$this->add_control(
			'icon_url_two',
			[
				'label' => __('URL 02', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
		$this->add_control(
			'icon_url_three',
			[
				'label' => __('URL 03', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->add_control(
			'team_img',
			[
				'label'    => __( 'Member Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'number_text',
			[
				'label' => __('Number', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('(+00) 347 456 1379', 'construz')
			]
		);
        $this->add_control(
			'contact_icon',
			[
				'label' => __('Contact Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-phone-fill',
					'library' => 'solid',
				],
			]
		);
        $this->add_control(
			'contact_url',
			[
				'label' => __('Contact URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
        $this->end_controls_section();

        // Name Style
        $this->start_controls_section(
			'name_style',
			[
				'label' 	=> __( 'Member Name', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'name_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-card_title a' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'name_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-card_title a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'name_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .team-card_title',
			]
		);
		$this->add_responsive_control(
			'name_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .team-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

		// Designation Style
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
					'{{WRAPPER}} .team-card_desig' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'designation_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .team-card_desig',
			]
		);
		$this->add_responsive_control(
			'designation_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .team-card_desig' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

		// Social Icon Style
        $this->start_controls_section(
			'social_icon_style',
			[
				'label' 	=> __( 'Social Icon', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'social_icon_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .social-btn a' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'social_icon_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .social-btn a:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'social_icon_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .social-btn a' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'social_icon_hover_bg_color',
			[
				'label' 		=> __( 'Hover Bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .social-btn a:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'social_icon_width',
			[
				'label' => esc_html__( 'Size', 'construz' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 50,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .social-btn a' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'social_icon_size',
			[
				'label' => esc_html__( 'Font Size', 'construz' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 50,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .social-btn a i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .social-btn a svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// Contact Icon Style
        $this->start_controls_section(
			'contact_icon_style',
			[
				'label' 	=> __( 'Contact Icon', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_control(
			'contact_icon_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-card .contact-btn-wrap .icon-btn' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'contact_icon_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-card .contact-btn-wrap .icon-btn:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'contact_icon_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-card .contact-btn-wrap .icon-btn' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'contact_icon_hover_bg_color',
			[
				'label' 		=> __( 'Hover Bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-card .contact-btn-wrap .icon-btn:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'contact_icon_width',
			[
				'label' => esc_html__( 'Size', 'construz' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 50,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .team-card .contact-btn-wrap .icon-btn' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_control(
			'contact_icon_size',
			[
				'label' => esc_html__( 'Font Size', 'construz' ),
				'type' => \Elementor\Controls_Manager::SLIDER,
				'size_units' => [ 'px'],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 50,
						'step' => 1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .team-card .contact-btn-wrap .icon-btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .team-card .contact-btn-wrap .icon-btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// Number Style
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
					'{{WRAPPER}} .team-card .contact-btn-wrap .number' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'number_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-card .contact-btn-wrap .number:hover' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'number_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-card .contact-btn-wrap .number' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_control(
			'number_hover_bg_color',
			[
				'label' 		=> __( 'Hover Bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-card .contact-btn-wrap .number:hover' => 'background-color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'number_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .team-card .contact-btn-wrap .number',
			]
		);
        $this->end_controls_section();

		// Box Style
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
					'{{WRAPPER}} .team-card' => 'background-color: {{VALUE}}',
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
					'{{WRAPPER}}  .team-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .team-card',
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_hover_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .team-card:hover',
			]
		);
		$this->add_responsive_control(
			'box_border_radius',
			[
				'label' => __('Border Radius', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'selectors' => [
					'{{WRAPPER}} .team-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();

		?>
            <div class="team-card" style="background-image: url('<?php echo esc_url($settings['team_bg']['url']); ?>');">
                <div class="team-card_content">
                    <h4 class="team-card_title">
						<a href="<?php echo esc_url($settings['team_details_url']['url']); ?>">
							<?php echo esc_html($settings['member_name']); ?>
						</a>
                    </h4>
                    <span class="team-card_desig">
						<?php echo esc_html($settings['designation']); ?>
					</span>
                    <div class="team-social_wrap">
                        <div class="social-btn">
                            <a href="<?php echo esc_url($settings['icon_url_one']['url']); ?>">
								<?php \Elementor\Icons_Manager::render_icon($settings["icon_one"], ['aria-hidden' => 'true']); ?>
							</a>
                            <a href="<?php echo esc_url($settings['icon_url_two']['url']); ?>">
								<?php \Elementor\Icons_Manager::render_icon($settings["icon_two"], ['aria-hidden' => 'true']); ?>
							</a>
                            <a href="<?php echo esc_url($settings['icon_url_three']['url']); ?>">
								<?php \Elementor\Icons_Manager::render_icon($settings["icon_three"], ['aria-hidden' => 'true']); ?>	
							</a>                           
                        </div>
                    </div>
                </div>
                <div class="team-card_img">
					<img src="<?php echo esc_url($settings['team_img']['url']); ?>" alt="img">
                </div>
                <a href="<?php echo esc_url($settings['contact_url']['url']); ?>" class="contact-btn-wrap">
                    <span class="number"><?php echo esc_html($settings['number_text']); ?></span>
                    <div class="icon-btn">
						<?php \Elementor\Icons_Manager::render_icon($settings["contact_icon"], ['aria-hidden' => 'true']); ?>
					</div>
                </a>                        
            </div>

		<?php

	}

}
$widgets_manager->register( new \Team_Member_One() );