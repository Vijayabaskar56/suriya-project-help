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
class Construz_InfoBox extends Widget_Base {

	public function get_name() {
		return 'construzinfobox';
	}
 
	public function get_title() {
		return __( 'info Box', 'construz' );
	}


	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'image_section',
			[
				'label' 	=> __( 'Content', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		$this->add_control(
			'info_image',
			[
				'label' 		=> __( 'Svg Icon', 'construz' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 			=> Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->add_control(
			'title', [
				'label' 		=> __( 'Title', 'construz' ),
				'type' 			=> Controls_Manager::TEXT,
				'default' 		=> __( 'Phone No' , 'construz' ),
				'label_block' 	=> true,
			]
        );
        $this->add_control(
			'sub_title', [
				'label' 		=> __( 'Sub Title', 'construz' ),
				'type' 			=> Controls_Manager::TEXT,
				'default' 		=> __( '+44 (0) 207 689 7888' , 'construz' ),
				'label_block' 	=> true,
			]
        );
        $this->end_controls_section();

		$this->start_controls_section(
			'mdeia_style_option',
			[
				'label' 	=> __( 'Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'info-align',
			[
				'label' 		=> __( 'Alignment', 'construz' ),
				'type' 			=> Controls_Manager::CHOOSE,
				'options' 		=> [
					'left' 	=> [
						'title' 		=> __( 'Left', 'construz' ),
						'icon' 			=> 'eicon-text-align-left',
					],
					'center' 	=> [
						'title' 		=> __( 'Center', 'construz' ),
						'icon' 			=> 'eicon-text-align-center',
					],
					'right' 	=> [
						'title' 		=> __( 'Right', 'construz' ),
						'icon' 			=> 'eicon-text-align-right',
					],
				],
				'toggle' 	=> true,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-info' => 'text-align: {{VALUE}};',
                ]
			]
		);

		$this->add_control(
			'more_options',
			[
				'label' => esc_html__( 'Title', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		//Title
		$this->add_control(
			'mdeia_color',
			[
				'label' 		=> __( 'Title Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .info-style1 .info-label, {{WRAPPER}} .info-style2 .info-label' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'mdeia_typography',
				'label'         => __( 'Title Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .info-style1 .info-label, {{WRAPPER}} .info-style2 .info-label',
			]
		);
		$this->add_control(
			'subtitles',
			[
				'label' => esc_html__( 'Sub Title', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_control(
			'subtitle_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .info-style1 .info-title, {{WRAPPER}} .info-style2 .info-title a' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_control(
			'subtitle_color_hover',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .info-style2 .info-title a:hover' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'subtitle_typography',
				'label'         => __( 'Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .info-style1 .info-title, {{WRAPPER}} .info-style2 .info-title a',
			]
		);

		$this->add_control(
			'info_headding',
			[
				'label' => esc_html__( 'Icon', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::HEADING,
				'separator' => 'before',
			]
		);
		$this->add_responsive_control(
			'mdeia_margin',
			[
				'label'         => __( 'Margin', 'construz' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .info-style1 .info-icon, {{WRAPPER}} .info-style2 .info-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
		
		?>
		<div class="info-style2">
			<?php if( $settings['info_image']['url'] ): ?>
				<div class="info-icon">
					<?php echo construz_img_tag( array(
						'url'	=> esc_url( $settings['info_image']['url'] ),
						'alt'   => 'icon',
					) );
					?>
				</div>
			<?php endif; ?>

			<?php if( $settings['title'] ): ?>
				<h3 class="info-title">
					<?php echo esc_html( $settings[ 'title' ] );  ?>
				</h3>
			<?php endif; ?>
			
			<?php if( $settings['sub_title']): ?>
					<p class="info-text">
						<?php echo esc_html( $settings[ 'sub_title' ] );  ?>
					</p>
			<?php endif; ?>
		</div>
	<?php
	}
}
$widgets_manager->register( new \Construz_InfoBox() );