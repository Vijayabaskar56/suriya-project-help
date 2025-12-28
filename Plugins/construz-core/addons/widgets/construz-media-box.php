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
class Construz_MediaBox extends Widget_Base {

	public function get_name() {
		return 'construzmediabox';
	}
 
	public function get_title() {
		return __( 'Media Box', 'construz' );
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
			'media_style',
			[
				'label' => __( 'Style', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => '1',
				'options' => [
					'1' => __( 'Style 1', 'construz' ),
					'2' => __( 'Style 2', 'construz' ),
					'3' => __( 'Style 3', 'construz' ),
					'4' => __( 'Style 4', 'construz' ),
				],
			]
		);

		$this->add_control(
			'media_image',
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
				'default' 		=> __( '75' , 'construz' ),
				'label_block' 	=> true,
			]
        );
        $this->add_control(
			'sub_title', [
				'label' 		=> __( 'Sub Title', 'construz' ),
				'type' 			=> Controls_Manager::TEXT,
				'default' 		=> __( 'Outdoor Activities' , 'construz' ),
				'label_block' 	=> true,
			]
        );


		$this->add_control(
			'link',
			[
				'label' 		=> __( 'Link', 'construz' ),
				'type' 			=> Controls_Manager::TEXT,
				'condition'		=> [ 'media_style' => [ '2' ] ],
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
			'media-align',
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
					'{{WRAPPER}} .vs-media' => 'text-align: {{VALUE}};',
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
					'{{WRAPPER}} .media-style1 .media-label, {{WRAPPER}} .media-style2 .media-label' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'mdeia_typography',
				'label'         => __( 'Title Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .media-style1 .media-label, {{WRAPPER}} .media-style2 .media-label',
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
					'{{WRAPPER}} .media-style1 .media-title, {{WRAPPER}} .media-style2 .media-title a' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_control(
			'subtitle_color_hover',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .media-style2 .media-title a:hover' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'subtitle_typography',
				'label'         => __( 'Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .media-style1 .media-title, {{WRAPPER}} .media-style2 .media-title a',
			]
		);

		$this->add_control(
			'media_headding',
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
					'{{WRAPPER}} .media-style1 .media-icon, {{WRAPPER}} .media-style2 .media-icon' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
		
		?>
	<?php if( '1' == $settings[ 'media_style' ] ): ?>

		<div class="vs-media media-style1">
			<?php if( $settings['media_image']['url'] ): ?>
				<div class="media-icon">
					<?php echo construz_img_tag( array(
						'url'	=> esc_url( $settings['media_image']['url'] ),
						'alt'   => 'icon',
					) );
					?>
				</div>
			<?php endif; ?>
			<div class="media-body">
				<?php if( $settings['title'] ): ?>
					<p class="media-label">
						<?php echo esc_html( $settings[ 'title' ] );  ?>
					</p>
				<?php endif; ?>

				<?php if( $settings['sub_title'] ): ?>
					<p class="media-title">
						<?php echo esc_html( $settings[ 'sub_title' ] );  ?>
					</p>
				<?php endif; ?>
			</div>
		</div>
	<?php elseif(  '2' == $settings[ 'media_style' ] ): ?>
		<div class="media-style2">
			<?php if( $settings['media_image']['url'] ): ?>
				<div class="media-icon"> 
					<?php echo construz_img_tag( array(
						'url'	=> esc_url( $settings['media_image']['url'] ),
						'alt'   => 'icon',
					) );
					?>
				</div>
			<?php endif; ?>
			<div class="media-body">
				<?php if( $settings['sub_title'] ): ?>
					<span class="media-label">
						<?php echo esc_html( $settings[ 'sub_title' ] );  ?>
					</span>
				<?php endif; ?>
 
				<?php if( $settings['title'] ): ?>
					<p class="media-title">
						<a href="<?php echo esc_url( $settings['link'] ); ?>" class="text-inherity" >
							<?php echo esc_html( $settings[ 'title' ] );  ?>
						</a>
					</p>
				<?php endif; ?>
			</div>
		</div>
		<?php elseif(  '3' == $settings[ 'media_style' ] ): ?>
			<div class="vs-media media-style1 layout2">
				<?php if( $settings['media_image']['url'] ): ?>
					<div class="media-icon">
						<?php echo construz_img_tag( array(
							'url'	=> esc_url( $settings['media_image']['url'] ),
							'alt'   => 'icon',
						) );
						?>
					</div>
				<?php endif; ?>
				<div class="media-body">
					<?php if( $settings['title'] ): ?>
						<p class="media-label">
							<?php echo esc_html( $settings[ 'title' ] );  ?>
						</p>
					<?php endif; ?>

					<?php if( $settings['sub_title'] ): ?>
						<p class="media-title">
							<?php echo esc_html( $settings[ 'sub_title' ] );  ?>
						</p>
					<?php endif; ?>
				</div>
			</div>
			<?php elseif(  '4' == $settings[ 'media_style' ] ): ?>
			<div class="media-style3 ">
				<?php if( $settings['media_image']['url'] ): ?>
					<div class="media-icon">
						<?php echo construz_img_tag( array(
							'url'	=> esc_url( $settings['media_image']['url'] ),
							'alt'   => 'icon',
						) );
						?>
					</div>
				<?php endif; ?>
				<div class="media-body">
					<?php if( $settings['sub_title'] ): ?>
						<p class="media-title">
							<?php echo esc_html( $settings[ 'sub_title' ] );  ?>
						</p>
					<?php endif; ?>
					<?php if( $settings['title'] ): ?>
						<p class="media-info">
							<?php echo esc_html( $settings[ 'title' ] );  ?>
						</p>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>
	<?php
	}
}
$widgets_manager->register( new \Construz_MediaBox() );