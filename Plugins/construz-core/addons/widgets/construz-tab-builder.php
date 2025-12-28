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
 * Tab Widget .
 *
 */
class Construz_Tab_Builder extends Widget_Base {

	public function get_name() {
		return 'construz_tab_builder';
	}

	public function get_title() {
		return __( 'Construz Tab Builder', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
            'section_tabs',
            [
                'label' => __( 'Tabs', 'construz' ),
            ]
        );
        $repeater = new Repeater();
    
        $repeater->add_control(
            'tab_title',
            [
                'label' => __( 'Tab Title', 'construz' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Tab Title' , 'construz' ),
                'label_block' => true,
            ]
        );
        $repeater->add_control(
            'tab_content',
            [
                'label' => __( 'Tab Content', 'construz' ),
                'type' => Controls_Manager::WYSIWYG,
                'default' => __( 'Tab Content' , 'construz' ),
                'show_label' => false,
            ]
        );
        $this->add_control(
            'tabs',
            [
                'label' => __( 'Tabs Items', 'construz' ),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tab_title' => __( 'Our History', 'construz' ),
                        'tab_content' => __( 'These cases are perfectly simple and easy to distinguish. In a free hour, when our power of choice is untrammelled and when nothing prevents our being able to do what we like best, every pleasure is to be welcomed', 'construz' ),
                    ],
                    [
                        'tab_title' => __( 'Our Mission', 'construz' ),
                        'tab_content' => __( 'These cases are perfectly simple and easy to distinguish. In a free hour, when our power of choice is untrammelled and when nothing prevents our being able to do what we like best, every pleasure is to be welcomed', 'construz' ),
                    ],
                    [
                        'tab_title' => __( 'Our Vision', 'construz' ),
                        'tab_content' => __( 'These cases are perfectly simple and easy to distinguish. In a free hour, when our power of choice is untrammelled and when nothing prevents our being able to do what we like best, every pleasure is to be welcomed', 'construz' ),
                    ],
                ],
                'title_field' => '{{{ tab_title }}}',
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
			'box_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .about-tab-4 .filter-menu-active' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'title_color',
			[
				'label' 	=> __( 'Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .about-tab-4 button' => 'color: {{VALUE}}',
                ],
			]
        );
        $this->add_control(
			'title_active_color',
			[
				'label' 	=> __( 'Active Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .about-tab-4 button.active' => 'color: {{VALUE}}',
                ],
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .about-tab-4 button',
			]
		);
        $this->add_control(
			'border_color',
			[
				'label' 	=> __( 'Border Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .about-tab-4 button:before' => 'background-color: {{VALUE}}',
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
				'label' 	=> __( 'Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .about-tab-4 .about-tab-text' => 'color: {{VALUE}}',
                ],
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .about-tab-4 .about-tab-text',
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();

		?>
            <div class="about-tab-4">
                <div class="filter-menu-active">
                    <?php foreach ( $settings['tabs'] as $index => $tab ): ?>
                        <button data-filter=".cat<?php echo $index + 1; ?>" class="<?php echo $index === 0 ? 'active' : ''; ?>" type="button">
                            <?php echo esc_html( $tab['tab_title'] ); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <div class="filter-active-cat1">
                    <?php foreach ( $settings['tabs'] as $index => $tab ): ?>
                        <div class="filter-item cat<?php echo $index + 1; ?>" style="<?php echo $index !== 0 ? 'display:none;' : ''; ?>">
                            <p class="about-tab-text">
                                <?php echo esc_html( $tab['tab_content'] ); ?>
                            </p>                                
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

		<?php

	}

}
$widgets_manager->register( new \Construz_Tab_Builder() );