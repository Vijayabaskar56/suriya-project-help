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
class Project_Three extends Widget_Base {

	public function get_name() {
		return 'project_three';
	}

	public function get_title() {
		return __( 'Project Three', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

        $this->start_controls_section(
			'project_section',
			[
				'label' 	=> __( 'Project', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_responsive_control(
			'gap_right_left',
			[
				'label'          => __('Row Gap(Right-Left)', 'construz'),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => ['px', '%'],
				'range'          => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'      => [
					'{{WRAPPER}} .project-grid-item' => 'padding-right: {{SIZE}}{{UNIT}}; padding-left: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'gap_bottom',
			[
				'label'          => __('Gap Bottom', 'construz'),
				'type'           => Controls_Manager::SLIDER,
				'size_units'     => ['px', '%'],
				'range'          => [
					'px' => [
						'min' => 0,
						'max' => 1000,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors'      => [
					'{{WRAPPER}} .project-grid-item' => 'padding-bottom: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();

		// List Item
		$this->start_controls_section(
			'project_list',
			[
				'label' 	=> __( 'List Item', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $repeater = new Repeater();

		$repeater->add_responsive_control(
			'columns',
			[
				'label' => __( 'Columns', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => '4',
				'options' => [
					'4' => __( '4 Columns', 'construz' ),
					'6' => __( '6 Columns', 'construz' ),
					'8' => __( '8 Columns', 'construz' ),
					'12' => __( '12 Columns', 'construz' ),
				],
				'frontend_available' => true,
			]
		);
		$repeater->add_control(
			'project_img',
			[
				'label'    => __( 'Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $repeater->add_control(
			'project_subtitle',
			[
				'label' => __('Author Name', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Residential', 'construz')
			]
		);
		$repeater->add_control(
			'project_title',
			[
				'label' => __('Author Name', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Modern pattern style for house roof', 'construz')
			]
		);
		$repeater->add_control(
			'details_url',
			[
				'label' => __('Details URL', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
		$repeater->add_control(
			'btn_text',
			[
				'label' => __('Author Name', 'construz'),
				'type' => Controls_Manager::TEXT,
				'label_block' => true,
				'default' => __('Explore Project ', 'construz')
			]
		);
		$repeater->add_control(
			'btn_icon',
			[
				'label' => __('Icon', 'construz'),
				'type' => Controls_Manager::ICONS,
				'default' => [
					'value' => 'ri-arrow-right-line',
					'library' => 'solid',
				],
			]
		);
		$this->add_control(
			'lists',
			[
				'label' 		=> __( 'List Item', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'columns' 	=> __( '4', 'construz' ),
						'project_img' 	=> Utils::get_placeholder_image_src(),
						'project_subtitle' 	=> __( 'Residential', 'construz' ),
						'project_title' 	=> __( 'Modern pattern style for house roof', 'construz' ),
						'btn_text' 	=> __( 'Explore Project ', 'construz' ),
						'btn_icon' 	=> __( 'ri-arrow-right-line', 'construz' ),
						'details_url' 	=> __( '#', 'construz' ),
					],
				],
			]
		);
        $this->end_controls_section();

		// Image style
		$this->start_controls_section(
			'img_style',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
		$this->add_responsive_control(
			'img_width',
			[
				'label' 		=> __( 'Image Width', 'construz' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' 	=> [ 'px', '%' ],
				'range' 		=> [
					'px' 			=> [
						'min' 			=> 0,
						'max' 			=> 1000,
						'step'			=> 1,
					],
					'%' 			=> [
						'min' 			=> 0,
						'max' 			=> 100,
						'step'			=> 1,
					],
				],
				'selectors'     => [
					'{{WRAPPER}} .portfolio-card .portfolio-card-thumb img' => 'width: {{SIZE}}{{UNIT}};',
                ],

			]
		);
		$this->add_responsive_control(
			'img_height',
			[
				'label' 		=> __( 'Image Height', 'construz' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' 	=> [ 'px', '%' ],
				'range' 		=> [
					'px' 			=> [
						'min' 			=> 0,
						'max' 			=> 1000,
						'step'			=> 1,
					],
					'%' 			=> [
						'min' 			=> 0,
						'max' 			=> 100,
						'step'			=> 1,
					],
				],
				'selectors'     => [
					'{{WRAPPER}} .portfolio-card .portfolio-card-thumb img' => 'height: {{SIZE}}{{UNIT}};',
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
				'label' 	=> __( 'Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .portfolio-card .portfolio-card-subtitle' => 'color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'subtitle_bg_color',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .portfolio-card .portfolio-card-subtitle' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'subtitle_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card .portfolio-card-subtitle',
			]
		);
		$this->add_responsive_control(
			'subtitle_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .portfolio-card .portfolio-card-subtitle' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'subtitle_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .portfolio-card .portfolio-card-subtitle' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
				'label' 	=> __( 'Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .portfolio-card .portfolio-card-title a' => 'color: {{VALUE}}',
                ],
			]
        );
		$this->add_control(
			'title_hover_color',
			[
				'label' 	=> __( 'Hover Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .portfolio-card .portfolio-card-title a:hover' => 'color: {{VALUE}}',
                ],
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card.style5 .portfolio-card-details .portfolio-card-title',
			]
		);
        $this->end_controls_section();

		//  Button Style
        $this->start_controls_section(
			'btn_style',
			[
				'label' 	=> __( 'Button Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'btn_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .btn' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'btn_hover_color',
			[
				'label' 		=> __( 'Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .btn:hover' => 'color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'btn_bg_color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .portfolio-card .btn' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_control(
			'btn_hover_bg_color',
			[
				'label' 		=> __( 'Hover Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .btn::after' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .btn::before' => 'background-color: {{VALUE}}',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'btn_typography',
				'label' => __('Typography', 'construz'),
				'selector' => '{{WRAPPER}} .portfolio-card .btn',
			]
		);
        $this->add_responsive_control(
			'btn_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .portfolio-card .btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_control(
			'btn_icon_size',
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
					'{{WRAPPER}} .portfolio-card .btn i' => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .portfolio-card .btn svg' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
        $this->end_controls_section();


    }

	protected function render() {
		$settings = $this->get_settings_for_display();
		$lists = $settings['lists'];
	
		?>
			<div class="project-grid-container">
				<?php foreach( $lists as $list ): 
					// Get column settings for different breakpoints
					$columns_desktop = !empty($list['columns']) ? $list['columns'] : '4';
					$columns_tablet = isset($list['columns_tablet']) ? $list['columns_tablet'] : $columns_desktop;
					$columns_mobile = isset($list['columns_mobile']) ? $list['columns_mobile'] : $columns_tablet;
				?>
					<div class="project-grid-item column-<?php echo esc_attr($columns_desktop); ?> tablet-column-<?php echo esc_attr($columns_tablet); ?> mobile-column-<?php echo esc_attr($columns_mobile); ?>">
						<div class="portfolio-card style5">
							<div class="portfolio-card-thumb">
								<img src="<?php echo esc_url($list['project_img']['url']); ?>" alt="img">
							</div>
							<div class="portfolio-card-details">
								<div class="media-left">
									<span class="portfolio-card-subtitle">
										<?php echo esc_html($list['project_subtitle']); ?>
									</span>
									<h4 class="portfolio-card-title">
										<a href="<?php echo esc_url($list['details_url']['url']); ?>">
											<?php echo esc_html($list['project_title']); ?>
										</a>
									</h4>                     
								</div>
								<div class="btn-group">
									<a href="<?php echo esc_url($list['details_url']['url']); ?>" class="btn style2">
										<?php echo esc_html($list['btn_text']); ?>
										<?php \Elementor\Icons_Manager::render_icon($list['btn_icon'], ['aria-hidden' => 'true']); ?>
									</a> 
								</div>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php
	}
	
	
	

}
$widgets_manager->register( new \Project_Three() );