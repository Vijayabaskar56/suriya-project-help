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
class Construz_Progress_Bar extends Widget_Base {

	public function get_name() {
		return 'construz_progress_bar';
	}

	public function get_title() {
		return __( 'Progress Bar', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'progress_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'progress_title',
			[
				'label' 	=> __( 'Title', 'construz' ),
                'type' 		=> Controls_Manager::TEXTAREA,
                'default'  	=> __( 'Construction Works', 'construz' )
			]
        );
        $this->add_control(
            'enable_percentage',
            [
                'label' => __( 'Display Percentage', 'construz' ),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __( 'Yes', 'construz' ),
                'label_off' => __( 'No', 'construz' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );
        $this->add_control(
            'progress_number',
            [
                'label' => __('Percentage', 'construz'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [''],
                'label_block' => true,
                'range' => [
                    '' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default' => [
                    'unit' => '',
                    'size' => 50,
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
					'{{WRAPPER}} .skill-feature .skill-feature_title' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .skill-feature .skill-feature_title',
			]
		);
        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .skill-feature .skill-feature_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->end_controls_section();

        // Bar style
		$this->start_controls_section(
			'bar_style',
			[
				'label' 	=> __( 'Progress Bar', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'bar_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .skill-feature .progress .progress-bar' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'bar_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .skill-feature .progress' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
			'bar_height',
			[
				'label' => esc_html__( 'Height', 'construz' ),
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
					'{{WRAPPER}} .skill-feature .progress' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'bar_border_radius',
			[
				'label' => __('Border Radius', 'construz'),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => ['px', 'em', '%'],
				'default'	=>	[
					'top' => '0',
					'right' => '0',
					'bottom' => '0',
					'left' => '0'
				],
				'selectors' => [
					'{{WRAPPER}} .skill-feature .progress .progress-bar' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				]
			]
		);
        $this->end_controls_section();

        // Percentage style
		$this->start_controls_section(
			'percentage_style',
			[
				'label' 	=> __( 'Percentage', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'percentage_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .skill-feature .progress .progress-value' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'percentage_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .skill-feature .progress .progress-value',
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $progress_number = intval($settings['progress_number']['size']);

		?>
            <div class="skill-feature style3">
                <h3 class="skill-feature_title">
                    <?php echo esc_html($settings['progress_title']); ?>
                </h3>
                <div class="progress">
                    <div class="progress-bar" style="width: <?php echo esc_attr($progress_number); ?>%;">
                    </div>

                    <?php if( $settings['enable_percentage'] == 'yes' ): ?>
                        <div class="progress-value">
                            <span class="counter-number">
                                <?php echo esc_html($progress_number); ?>
                            </span>
                            
                            <?php echo esc_html__('%', 'construz'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Construz_Progress_Bar() );