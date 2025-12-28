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
class Construz_ScheduleBox extends Widget_Base {

	public function get_name() {
		return 'construzschedule';
	}
 
	public function get_title() {
		return __( 'Schedule', 'construz' );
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
			's_title',
            [
				'label'         => __( 'Title', 'construz' ),
				'type'          => Controls_Manager::TEXT,
				'default'       => __( 'Smarty Programs' , 'construz' ),
				'label_block'   => true,
			]
		);

		$this->add_control(
			's_sub_title',
            [
				'label'         => __( 'Sub Title', 'construz' ),
				'type'          => Controls_Manager::TEXT,
				'default'       => __( 'CHOOSE YOUR OWN GRADE LEVEL' , 'construz' ),
				'label_block'   => true,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'schedule_image',
			[
				'label' 		=> __( 'Image', 'construz' ),
				'type' 			=> Controls_Manager::MEDIA,
				'dynamic' 		=> [
					'active' 		=> true,
				],
				'default' 		=> [
					'url' 			=> Utils::get_placeholder_image_src(),
				],
			]
		);

        $repeater->add_control(
			'schedule_title', [
				'label' 		=> __( 'Title', 'construz' ),
				'type' 			=> Controls_Manager::TEXT,
				'default' 		=> __( 'Opening Hours' , 'construz' ),
				'label_block' 	=> true,
			]
        );

		$repeater->add_control(
			'schedule_link', [
				'label' 		=> __( 'Url', 'construz' ),
				'type' 			=> Controls_Manager::TEXT,
				'default' 		=> __( '#' , 'construz' ),
				'label_block' 	=> true,
			]
        );

		$repeater->add_control(
			'schedule_time', [
				'label' 		=> __( 'Schedule Time', 'construz' ),
				'type' 			=> Controls_Manager::WYSIWYG,
				'default' 		=> __( '#' , 'construz' ),
				'label_block' 	=> true,
			]
		);

		

		$this->add_control(
			'schedule_list',
			[
				'label' 		=> __( 'Schedule List', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'client_image' 		=> Utils::get_placeholder_image_src(),
						'schedule_title' 		=> __( 'Morning', 'construz' ),
					],
					[
						'client_image' 		=> Utils::get_placeholder_image_src(),
						'schedule_title' 		=> __( 'Afternoon', 'construz' ),
					],
					[
						'client_image' 		=> Utils::get_placeholder_image_src(),
						'schedule_title' 		=> __( 'Evening', 'construz' ),
					],
				],
				'title_field' 	=> '{{{ schedule_title }}}',
			]
		);
        $this->end_controls_section();

		// Slider settings
		$this->start_controls_section(
			'slider_control_section',
			[
				'label' 		=> __( 'Slider Control', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );

		$this->add_control(
			'slider_arrow',
			[
				'label' 		=> __( 'Arrow?', 'construz' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Yes', 'construz' ),
				'label_off' 	=> __( 'No', 'construz' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);

        $this->add_control(
			'slide_to_show',
			[
				'label' 		=> __( 'Slide To Show', 'construz' ),
				'type' 			=> Controls_Manager::SLIDER,
				'size_units' 	=> [ 'px' ],
				'range' 		=> [
					'px' 			=> [
						'min' 			=> 0,
						'max' 			=> 10,
						'step'			=> 1,
					],
				],
				'default' 	=> [
					'unit' 		=> 'px',
					'size' 		=> 2,
				],
			]
		);

		$this->add_control(
			'slider_autoplay',
			[
				'label' 		=> __( 'Autoplay', 'construz' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Yes', 'construz' ),
				'label_off' 	=> __( 'No', 'construz' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
			]
		);
		$this->add_control(
			'slider_speed',
			[
				'label' => __('Autoplay Timeout', 'construz'),
				'type' => Controls_Manager::SELECT,
				'label_block' => true,
				'default' => '10000',
				'options' => [
					'1000'  => __('1 Second', 'construz'),
					'2000'  => __('2 Second', 'construz'),
					'3000'  => __('3 Second', 'construz'),
					'4000'  => __('4 Second', 'construz'),
					'5000'  => __('5 Second', 'construz'),
					'6000'  => __('6 Second', 'construz'),
					'7000'  => __('7 Second', 'construz'),
					'8000'  => __('8 Second', 'construz'),
					'9000'  => __('9 Second', 'construz'),
					'10000' => __('10 Second', 'construz'),
					'11000' => __('11 Second', 'construz'),
					'12000' => __('12 Second', 'construz'),
					'13000' => __('13 Second', 'construz'),
					'14000' => __('14 Second', 'construz'),
					'15000' => __('15 Second', 'construz'),
				],
				'condition' => [
					'slider_autoplay' => 'yes',
				],
			]
		);

        $this->end_controls_section();


		 // Section Title
		 $this->start_controls_section(
			'section_title',
			[
				'label' 	=> __( 'Tilte / Sub Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'_title_color',
			[
				'label' 		=> __( 'Title Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .sec-title' => 'color: {{VALUE}}',
                ]
			]
        );


		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 's_title_typography',
				'label'         => __( 'Title Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .sec-title',
			]
		);

        $this->add_responsive_control(
			'_title_margin',
			[
				'label'         => __( 'Margin', 'construz' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .category-style1' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );


        $this->add_control(
			'subtitle_color',
			[
				'label' 		=> __( 'Sub Title Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .sec-subtitle' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'subtitle_typography',
				'label'         => __( 'Sub Title Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .sec-subtitle',
			]
		);

        $this->end_controls_section();
		
		// Title
		$this->start_controls_section(
			'title_style_option',
			[
				'label' 	=> __( 'Schedule Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .schedule-style1 .schedule-title' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'title_typography',
				'label'         => __( 'Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .schedule-style1 .schedule-title',
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label'         => __( 'Margin', 'construz' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .schedule-style1 .schedule-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->end_controls_section();

		

        
		$this->start_controls_section(
			'list_sub_title_option',
			[
				'label' 	=> __( 'Schedule Time', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'list_sub_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .schedule-style1 .schedule-table .th' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'list_sub_typography',
				'label'         => __( 'Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .schedule-style1 .schedule-table .th',
			]
		);
		$this->end_controls_section();
	}

	protected function render() {
        $settings = $this->get_settings_for_display();

		$this->add_render_attribute( 'wrapper', 'class', 'row schedule-carousel schedule-slider1' );

        $this->add_render_attribute( 'wrapper', 'data-slide-to-show', $settings['slide_to_show']['size'] );
        $this->add_render_attribute( 'wrapper', 'data-slider-speed', $settings['slider_speed'] );
		
		

		if( $settings['slider_autoplay'] == 'yes' ) {
			$this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'true' );
		} else {
			$this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'false' );
		}

		?>


		<div class="row justify-content-between text-center text-md-start">
			<div class="col-md-auto">
				<div class="title-area">
					<?php if( !empty( $settings[ 's_sub_title' ] ) ): ?>
						<span class="sec-subtitle">
							<?php echo esc_html( $settings[ 's_sub_title' ] ); ?>
						</span>
					<?php endif; ?>
					<?php if( !empty( $settings[ 's_title' ] ) ): ?>
						<h2 class="sec-title"><?php echo esc_html( $settings[ 's_title' ] ); ?></h2>
					<?php endif; ?>
				</div>
			</div>

			<?php if( 'yes' == $settings[ 'slider_arrow' ]  ): ?>
				<div class="col-md-auto align-self-end">
					<div class="sec-btns">
						<button class="icon-btn" data-slick-prev=".schedule-slider1"><i class="far fa-arrow-left"></i></button>
						<button class="icon-btn" data-slick-next=".schedule-slider1"><i class="far fa-arrow-right"></i></button>
					</div>
				</div>
			<?php endif; ?>
		</div>

		<div <?php echo $this->get_render_attribute_string('wrapper'); ?>>
			<?php foreach( $settings[ 'schedule_list' ] as $schedule ): ?>
				<div class="col-lg-6">
					<div class="schedule-style1">
						<?php if( $schedule['schedule_image']['url'] ): ?>
							<div class="schedule-img">
								<a href="<?php echo esc_url( $schedule[ 'schedule_link' ] ); ?>" >
									<?php echo construz_img_tag( array(
										'url'	=> esc_url( $schedule['schedule_image']['url'] ),
										'alt'   => 'schedule',
									) );
									?>
								</a>
							</div>
						<?php endif; ?>


						<div class="schedule-content">

							<?php if( !empty( $schedule[ 'schedule_title' ] ) ): ?>
								<h3 class="schedule-title h4">
									<?php echo esc_html( $schedule[ 'schedule_title' ] ); ?>
								</h3>
							<?php endif; ?>
							<?php if( !empty( $schedule[ 'schedule_time' ]   ) ): ?>
								<div class="schedule-table">
									<?php echo construz_get_meta( $schedule[ 'schedule_time' ] ); ?>
								</div>
							<?php endif; ?>
						</div>

					</div>
				</div>
			<?php endforeach; ?>
        </div>
	<?php
	}

}
$widgets_manager->register( new \Construz_ScheduleBox() );