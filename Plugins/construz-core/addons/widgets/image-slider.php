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
class Construz_Image_Slider extends Widget_Base {

	public function get_name() {
		return 'construz_image_slider';
	}

	public function get_title() {
		return __( 'Construz Image Slider', 'construz' );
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
			'box_layout',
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
		$repeater = new Repeater();

        $repeater->add_control(
			'logo_img',
			[
				'label'    => __( 'Image', 'construz' ),
				'type'     => Controls_Manager::MEDIA,
				'default'  => [
					'url'   => Utils::get_placeholder_image_src(),
				],
			]
		);
        $repeater->add_control(
			'img_url',
			[
				'label' => __('Image Link', 'construz'),
				'type' =>  Controls_Manager::URL,
			]
		);
        $this->add_control(
			'slides',
			[
				'label' 		=> __( 'List Item', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'logo_img' 	=> Utils::get_placeholder_image_src(),
						'img_url' 	=> __( '#', 'construz' ),
					],
				],
			]
		);
        $this->end_controls_section();

        // Image Style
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
					'{{WRAPPER}} .client-logo a img' => 'width: {{SIZE}}{{UNIT}};',
                ],

			]
		);
        $this->add_responsive_control(
			'border_width',
			[
				'label' 		=> __( 'Border Width', 'construz' ),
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
					'{{WRAPPER}} .client-logo:after' => 'width: {{SIZE}}{{UNIT}};',
                ],

			]
		);
        $this->add_control(
			'border_bg',
			[
				'label' 	=> __( 'Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .client-logo:after' => 'background-color: {{VALUE}}',
                ],
			]
        );
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();
        $slides = $settings[ 'slides' ];

		?>

			<?php if( $settings['box_layout'] == 'style-one' ): ?>
				<div class="row client-slider1" data-slide-show="5" data-lg-slide-show="4" data-md-slide-show="3" data-sm-slide-show="2">
					<?php foreach( $slides as $slide  ): ?>
						<div class="col-lg-auto">
							<div class="client-logo">
								<a href="<?php echo esc_url($slide['img_url']['url']) ?>">
									<img src="<?php echo esc_url($slide['logo_img']['url']) ?>" alt="img">
								</a>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<?php if( $settings['box_layout'] == 'style-two' ): ?>
				<div class="row client-slider2" data-slide-show="5" data-lg-slide-show="4" data-md-slide-show="3" data-sm-slide-show="2">
					<?php foreach( $slides as $slide  ): ?>
						<div class="col-lg-auto">
							<div class="client-logo">
								<a href="<?php echo esc_url($slide['img_url']['url']) ?>">
									<img src="<?php echo esc_url($slide['logo_img']['url']) ?>" alt="img">
								</a>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		<?php

	}

}
$widgets_manager->register( new \Construz_Image_Slider() );