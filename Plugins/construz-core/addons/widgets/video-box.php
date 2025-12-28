<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Border;
use \Elementor\Group_Control_Box_Shadow;
/**
 *
 * Button Widget .
 *
 */
class Construz_Video_Box extends Widget_Base {

	public function get_name() {
		return 'construz_video_box';
	}

	public function get_title() {
		return __( 'Video Box', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'video_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'video_layout',
			[
				'label' => __( 'Style', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'style-one',
				'options' => [
					'style-one' => __( 'Style 1', 'construz' ),
					'style-two' => __( 'Style 2', 'construz' ),
				],
			]
		);
        $this->add_control(
			'bg_img',
			[
				'label'    => __( 'Background Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'video_layout' => 'style-one',
				],
			]
		);
        $this->add_control(
			'button_text',
			[
				'label' => __('Button Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Play Video', 'construz')
			]
		);
        $this->add_control(
			'icon',
			[
				'label' => __('Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-play-fill',
					'library' => 'solid',
				],
			]
		);
        $this->add_control(
			'video_url',
			[
				'label' => __('Video Url', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
        $this->end_controls_section();

        // Text Style
        $this->start_controls_section(
			'text_style',
			[
				'label' 	=> __( 'Text Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .play-btn-wrap' => 'color: {{VALUE}}',
					'{{WRAPPER}} .video-wrap2 .play-btn-wrap.style2 .video-text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'text_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .play-btn-wrap:hover' => 'color: {{VALUE}}',
                ],
				'condition' => [
					'video_layout' => 'style-two',
				],
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Text Typography', 'construz'),
				'selectors' 	=> [
					'{{WRAPPER}} .play-btn-wrap',
					'{{WRAPPER}} .video-wrap2 .play-btn-wrap.style2 .video-text',
                ]
			]
		);
        $this->add_control(
            'btn_gap',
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
                    'size' => 40,
                ],
                'selectors' => [
                    '{{WRAPPER}} .play-btn-wrap' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Button Style
        $this->start_controls_section(
			'btn_style',
			[
				'label' 	=> __( 'Button Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'icon_color',
			[
				'label' 		=> __( 'Icon Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .play-btn.style2 i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .play-btn.style2 svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_hover_color',
			[
				'label' 		=> __( 'Icon Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .play-btn.style2:hover i' => 'color: {{VALUE}}',
					'{{WRAPPER}} .play-btn.style2:hover svg path' => 'fill: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_bg_color',
			[
				'label' 		=> __( 'Icon bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .play-btn.style2 i' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .play-btn.style2 svg' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_hover_bg_color',
			[
				'label' 		=> __( 'Hover bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .play-btn.style2:hover i' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .play-btn.style2:hover svg' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
			'icon_box_size',
			[
				'label' => __('Button Box Size', 'construz'),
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
					'size' => 30,
					'unit' => 'px',
				],
				'selectors' => [
					'{{WRAPPER}}  .play-btn > i' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}}  .play-btn > svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; line-height: {{SIZE}}{{UNIT}};',
				]
			]
		);
        $this->add_responsive_control(
			'icon_size',
			[
				'label' => esc_html__( 'Size', 'construz' ),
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
					'{{WRAPPER}} .play-btn > i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .play-btn > svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'icon_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .play-btn.style2 i',
                'selector' 	=> '{{WRAPPER}} .play-btn.style2 svg',
			]
		);
        $this->add_responsive_control(
			'icon_border_radius',
			[
				'label' => __('Icon Border Radius', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'default'	=>	[
					'top' => '10',
					'right' => '10',
					'bottom' => '10',
					'left' => '10'
				],
				'selectors' => [
					
					'{{WRAPPER}} .play-btn > i' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .play-btn:after' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .play-btn:before' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .play-btn > svg' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',

				]
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();

		?>

            <!-- style one -->
            <?php if( $settings['video_layout'] == 'style-one' ): ?>
                <div class="video-wrap2" style="background-image: url('<?php echo esc_url($settings['bg_img']['url']) ?>');">
                    <a href="<?php echo esc_url($settings['video_url']['url']) ?>" class="popup-video play-btn-wrap style2 justify-content-end text-end">
                        <div class="video-text">
                            <?php echo esc_html($settings['button_text']); ?>
                        </div>
                        <span class="play-btn style8">
                            <?php \Elementor\Icons_Manager::render_icon($settings["icon"], ['aria-hidden' => 'true']); ?>
                        </span>
                    </a>
                </div>
			<?php endif; ?>

            <!-- style two -->
            <?php if( $settings['video_layout'] == 'style-two' ): ?>
                <div class="sec-btn text-center">
                    <a href="<?php echo esc_url($settings['video_url']['url']) ?>" class="popup-video play-btn-wrap">
                        <?php echo esc_html($settings['button_text']); ?>
                        <span class="play-btn style2">
                            <?php \Elementor\Icons_Manager::render_icon($settings["icon"], ['aria-hidden' => 'true']); ?>
                        </span>
                    </a>
                </div>
			<?php endif; ?>

		<?php

	}

}
$widgets_manager->register( new \Construz_Video_Box() );