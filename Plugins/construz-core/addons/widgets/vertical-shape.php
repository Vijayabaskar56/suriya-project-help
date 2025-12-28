<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Group_Control_Border;
use \Elementor\Utils;
use \Elementor\Group_Control_Box_Shadow;
/**
 *
 * Cta Widget .
 *
 */
class Vertical_Shape_Widget extends Widget_Base {

	public function get_name() {
		return 'vertical_shape';
	}

	public function get_title() {
		return __( 'Vertical Shape', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}

    


	protected function register_controls() {

		$this->start_controls_section(
			'vertical_shape_section',
			[
				'label'		 	=> __( 'Vertical Shape', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'shape_style',
			[
				'label' 	=> __( 'Shape Style', 'construz' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> 'one',
				'options' 	=> [
					'one'  		=> __( 'Jump Reverse', 'construz' ),
					'two' 		=> __( 'Jump', 'construz' ),
				],
			]
		);
		$this->add_control(
			'image_one',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'shape_style' => 'one',
				],
			]
		);
        $this->add_control(
			'image_two',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'shape_style' => 'two',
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
					'{{WRAPPER}} .process_shape_1-3 img' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .testimonial_shape_1-1 img' => 'width: {{SIZE}}{{UNIT}};',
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
					'{{WRAPPER}} .process_shape_1-3 img' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .testimonial_shape_1-1 img' => 'height: {{SIZE}}{{UNIT}};',
                ],

			]
		);
        $this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
        
        ?>

			<!-- Image one -->
			<?php if(!empty( $settings['image_one']['url'] )): ?>
                <div class="process_shape_1-3 jump-reverse d-xl-block d-none">
                    <img src="<?php echo esc_url($settings['image_one']['url']) ?>" alt="img">
                </div>
			<?php endif; ?>

            <!-- Image two -->
			<?php if(!empty( $settings['image_two']['url'] )): ?>
                <div class="testimonial_shape_1-1 jump d-xxl-block d-none">
                    <img src="<?php echo esc_url($settings['image_two']['url']) ?>" alt="img">
                </div>
			<?php endif; ?>


        <?php 
	}
}
$widgets_manager->register( new \Vertical_Shape_Widget() );
