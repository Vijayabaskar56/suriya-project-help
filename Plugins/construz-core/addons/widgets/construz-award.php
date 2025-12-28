<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Group_Control_Image_Size;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Border;
use \Elementor\HEADING;
use \Elementor\Repeater;
/**
 *
 * Image Widget .
 *
 */
class Construz_Award extends Widget_Base {

	public function get_name() {
		return 'construz_award';
	}
 
	public function get_title() {
		return __( 'Construz Award', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'award_section',
			[
				'label' 	=> __( 'Award', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'award_bg_img',
			[
				'label'    => __( 'Background Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'award_img',
			[
				'label'    => __( 'Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'shadow_text',
			[
				'label' => __('Shadow Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('IN', 'construz')
			]
		);
        $this->add_control(
			'award_year',
			[
				'label' => __('Year', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('2024', 'construz')
			]
		);
        $this->add_control(
			'award_title',
			[
				'label' => __('Title', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Site of the day', 'construz')
			]
		);
        $this->add_control(
			'award_text',
			[
				'label' => __('Text', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Winner', 'construz')
			]
		);
        $this->add_control(
			'award_tag',
			[
				'label' => __('Tag', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Design Award', 'construz')
			]
		);
		$this->end_controls_section();

        // Year style
        $this->start_controls_section(
			'year_style',
			[
				'label' 	=> __( 'Year', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'year_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .award-card .award-card-year' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'year_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .award-card .award-card-year',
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
					'{{WRAPPER}} .award-card .award-card_title' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .award-card .award-card_title',
			]
		);
        $this->add_responsive_control(
            'title_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .award-card .award-card_title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .award-card .award-card_text' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .award-card .award-card_text',
			]
		);
        $this->add_responsive_control(
            'text_margin',
            [
                'label'      => __( 'Margin', 'construz' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .award-card .award-card_text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->end_controls_section();

        // Tag style
        $this->start_controls_section(
			'tag_style',
			[
				'label' 	=> __( 'Tag', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'tag_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .award-card .award-card-tag' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'tag_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .award-card .award-card-tag' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'tag_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .award-card .award-card-tag',
			]
		);
        $this->add_responsive_control(
            'tag_padding',
            [
                'label'      => __( 'Padding', 'construz' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .award-card .award-card-tag' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
		$this->end_controls_section();

        // Box style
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
					'{{WRAPPER}} .award-card' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_responsive_control(
            'box_padding',
            [
                'label'      => __( 'Padding', 'construz' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'selectors'  => [
                    '{{WRAPPER}} .award-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_border',
				'label' 	=> __( 'Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .award-card',
			]
		);
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' 		=> 'box_hover_border',
				'label' 	=> __( 'Hover Border', 'construz' ),
                'selector' 	=> '{{WRAPPER}} .award-card:hover',
			]
		);
		$this->end_controls_section();

	}

	protected function render() {
        $settings = $this->get_settings_for_display();

		?>
            <div class="award-card">
                <div class="award-card-bg-shape">
                    <img src="<?php echo esc_url($settings['award_bg_img']['url']) ?>" alt="img">
                </div>
                <div class="award-card-thumb">
                    <img src="<?php echo esc_url($settings['award_img']['url']) ?>" alt="img">
                </div>
                <div class="award-card-year">
                    <span><?php echo esc_html($settings['shadow_text']); ?></span>
                    <?php echo esc_html($settings['award_year']); ?>
                </div>
                <div class="award-card_content">
                    <h4 class="award-card_title"><?php echo esc_html($settings['award_title']); ?></h4>
                    <p class="award-card_text"><?php echo esc_html($settings['award_text']); ?></p>
                    <div class="award-card-tag">
                        <?php echo esc_html($settings['award_tag']); ?>
                    </div>
                </div>
            </div>

	    <?php
	}
}
$widgets_manager->register( new \Construz_Award() );