<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Utils;
use \Elementor\Group_Control_Typography;
/**
 *
 * Counter Box Widget .
 *
 */

class Construz_Counter_Box extends Widget_Base {

	public function get_name() {
		return 'construzcounterbox';
	}

	public function get_title() {
		return __( 'Counter Box', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code construz';
    }

	public function get_categories() {
		return [ 'construz' ];
	}

    public function get_keywords() {
		return [ 'counter'];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'construz_counter',
			[
				'label' 	=> __( 'Counter Box', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		
        $this->add_control(
			'counter_image',
			[
				'label' 	=> __( 'Counter Image', 'construz' ),
                'type' 		=> Controls_Manager::MEDIA,
                'default' 		=> [
					'url' => Utils::get_placeholder_image_src(),
				],
			]
        );
        
        $this->add_control(
			'countdown_title',
			[
				'label' 	=> __( 'Countdown Title', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
				'default'   => __( 'Seminar Staring Soon', 'construz' ),
			]
        );

        $this->add_control(
			'countdown_date',
			[
				'label' 	=> __( 'Countdown Date ( Format Like 01/12/2024 )', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
				'default'   => __( '01/12/2024', 'construz' ),
			]
        );

        $this->end_controls_section();

        $this->start_controls_section(
			'section_style',
			[
				'label'		 	=> __( 'General Style', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
            'box_bg_color',
            [
                'label'     => __( 'Box Bg Color', 'construz' ),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .countdown-style1' => 'background-color: {{VALUE}}',
                ],
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => __(' Title Color', 'construz'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .countdown-style1 .countdown-title' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 			=> 'title_typography',
				'label' 		=> __( 'Typography', 'construz' ),
				'selector' 		=> '{{WRAPPER}} .countdown-style1 .countdown-title',
			]
		);

        $this->add_control(
            'countdown_color',
            [
                'label'     => __( 'Countdown Color', 'construz'),
                'type'      => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .countdown-style1 li' => 'color: {{VALUE}}',
                ],
            ]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 			=> 'countdown_typography',
				'label' 		=> __( 'Countdown Typography', 'construz' ),
				'selector' 		=> '{{WRAPPER}} .countdown-style1 li',
			]
		);
        $this->end_controls_section();
    }

	protected function render() {

        $settings = $this->get_settings_for_display();

        echo '<div class="countdown-style1">';
            if( ! empty( $settings['countdown_date'] ) ){
                echo '<ul class="countdown-active" data-end-date="'.esc_attr( $settings['countdown_date'] ).'">';
                    echo '<li><span class="day"></span>d</li>';
                    echo '<li><span class="hour"></span>h</li>';
                    echo '<li><span class="minute"></span>m</li>';
                    echo '<li><span class="seconds"></span>S</li>';
                echo '</ul>';
            }
        echo '</div>';
	}
}
$widgets_manager->register_widget_type( new \Construz_Counter_Box() );