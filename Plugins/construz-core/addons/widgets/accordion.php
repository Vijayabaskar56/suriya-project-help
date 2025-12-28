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
class Construz_Accordion extends Widget_Base {

	public function get_name() {
		return 'construz_accordion';
	}

	public function get_title() {
		return __( 'Construz Accordion', 'construz' );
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
				'label' 	=> __( 'Accordion', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$faq = new Repeater();

        $faq->add_control(
            'faq_active',
            [
                'label' => __('Active', 'construz'),
                'type' => Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => '',
            ]
        );
        $faq->add_control(
			'faq_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'label_block' => true,
				'default' => __('Prepare a construction project schedule?', 'construz')
			]
		);
        $faq->add_control(
			'faq_text',
			[
				'label' => __('Text', 'construz'),
				'type' => Controls_Manager::TEXTAREA,
				'default' => __('The point of using lorem ipsum is that has more-or-less packages normal commercial management in construction ensures the planning, 
                                execution and coordination of a construction project finish these  specific projects.', 'construz')
			]
		);
        $this->add_control(
			'slides',
			[
				'label' 		=> __( 'List Item', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $faq->get_controls(),
				'default' 		=> [
					[
						'faq_title' 		=> __( 'Prepare a construction project schedule?', 'construz' ),
						'faq_text'   	    => __( 'The point of using lorem ipsum is that has more-or-less packages normal commercial management in construction ensures the planning, 
                                execution and coordination of a construction project finish these  specific projects.', 'construz' ),
						'faq_active' 		=> __( '', 'construz' ),
					],
				],
			]
		);
        $this->end_controls_section();

        // Title Style
        $this->start_controls_section(
            'title_styles',
            [
                'label' => __( 'Title', 'construz' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .accordion-area .accordion-button' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .accordion-area .accordion-button',
			]
		);
        $this->add_responsive_control(
			'title_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .accordion-card .accordion-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

        // Text Style
        $this->start_controls_section(
            'text_styles',
            [
                'label' => __( 'Text', 'construz' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'text_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .accordion-card .accordion-body p' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .accordion-card .accordion-body p',
			]
		);
        $this->add_responsive_control(
			'text_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .accordion-card .accordion-body' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

        // Container Style
        $this->start_controls_section(
            'container_styles',
            [
                'label' => __( 'Container', 'construz' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'box_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .accordion-card' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'box_active_bg_color',
			[
				'label' 		=> __( 'Active Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .accordion-card.active' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .accordion-card',
			]
		);
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_active_border',
				'label' 	=> __( 'Active Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .accordion-card.active',
			]
		);
        $this->add_responsive_control(
			'box_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .accordion-card' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

        // Icon Style
        $this->start_controls_section(
            'icon_styles',
            [
                'label' => __( 'Icon', 'construz' ),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );
        $this->add_control(
			'icon_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .accordion-card .accordion-button:after' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'icon_active_color',
			[
				'label' 		=> __( 'Active Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .accordion-card.active .accordion-button:after' => 'color: {{VALUE}}',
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
					'{{WRAPPER}} .accordion-card .accordion-button:after' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>

            <div class="accordion-area accordion" data-grp-name="accordion1"> 
                <?php foreach( $slides as $slide ) : ?>
                    <div class="accordion-card <?php echo $slide['faq_active'] == 'yes' ? 'active' : ''; ?>">
                        <div class="accordion-header">
                            <button class="accordion-button" type="button">
                                <?php echo esc_html($slide['faq_title']); ?>
                            </button>
                        </div>
                        <div class="accordion-body">
                            <p class="faq-text">
                                <?php echo esc_html($slide['faq_text']); ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            

		<?php

	}

}
$widgets_manager->register( new \Construz_Accordion() );