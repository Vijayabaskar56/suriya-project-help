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
class Horizontal_Shape_Widget extends Widget_Base {

	public function get_name() {
		return 'horizontal_shape';
	}

	public function get_title() {
		return __( 'Horizontal Shape', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}

    


	protected function register_controls() {

		$this->start_controls_section(
			'Horizontal_shape_section',
			[
				'label'		 	=> __( 'Horizontal Shape', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
			'shape_category',
			[
				'label' 	=> __( 'Shape Category', 'construz' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> 'img',
				'options' 	=> [
					'img'  	   => __( 'Image', 'construz' ),
					'color'    => __( 'Color', 'construz' ),
				],
			]
		);
        $this->add_control(
			'shape_style',
			[
				'label' 	=> __( 'Shape Style', 'construz' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> 'one',
				'options' 	=> [
					'one'  		=> __( 'Style One', 'construz' ),
					'two' 		=> __( 'Style Two', 'construz' ),
					'three' 	=> __( 'Style Three', 'construz' ),
				],
				'condition' => [
					'shape_category' => 'color',
				],
			]
		);
		$this->add_control(
			'img_layout',
			[
				'label' 	=> __( 'Image Style', 'construz' ),
				'type' 		=> Controls_Manager::SELECT,
				'default' 	=> 'one',
				'options' 	=> [
					'one'  		=> __( 'Style One', 'construz' ),
					'two' 		=> __( 'Style Two', 'construz' ),
				],
				'condition' => [
					'shape_category' => 'img',
				],
			]
		);
		$this->add_control(
			'normal_image',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'shape_category' => 'img',
					'img_layout' => 'one',
				],
			]
		);
		$this->add_control(
			'full_image',
			[
				'label' 	=> __( 'Full Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
				'condition' => [
					'shape_category' => 'img',
					'img_layout' => 'two',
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
				'condition' => [
					'shape_category' => 'img',
				],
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
					'{{WRAPPER}} .testimonial_shape_2-3 img' => 'width: {{SIZE}}{{UNIT}};',
                ],
				'condition' => [
					'img_layout' => 'one',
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
					'{{WRAPPER}} .testimonial_shape_2-3 img' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .animation-infinite' => 'height: {{SIZE}}{{UNIT}};',
                ],

			]
		);
        $this->end_controls_section();

		// color style
        $this->start_controls_section(
			'color_style',
			[
				'label' 	=> __( 'Shape Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition' => [
					'shape_category' => 'color',
				],
			]
        );
		$this->add_responsive_control(
			'shape_width',
			[
				'label' 		=> __( 'Shape Width', 'construz' ),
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
					'{{WRAPPER}} .process_shape_1-1' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .process_shape_1-2' => 'width: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .testimonial_shape_2-4' => 'width: {{SIZE}}{{UNIT}};',
                ],

			]
		);
		$this->add_responsive_control(
			'shape_height',
			[
				'label' 		=> __( 'Shape Height', 'construz' ),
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
					'{{WRAPPER}} .process_shape_1-1' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .process_shape_1-2' => 'height: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .testimonial_shape_2-4' => 'height: {{SIZE}}{{UNIT}};',
                ],

			]
		);
		$this->add_control(
			'shape_bg',
			[
				'label' 	=> __( 'Background Color', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .process_shape_1-1' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .process_shape_1-2' => 'background-color: {{VALUE}}',
					'{{WRAPPER}} .testimonial_shape_2-4' => 'background-color: {{VALUE}}',
                ],
			]
        );
        $this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
        
        ?>

			<!-- Image One -->
			<?php if(!empty( $settings['normal_image']['url'] )): ?>
				<div class="testimonial_shape_2-3 movingX">
					<img src="<?php echo esc_url($settings['normal_image']['url']) ?>" alt="img">
				</div>
			<?php endif; ?>

			<!-- Image Two -->
			<?php if(!empty( $settings['full_image']['url'] )): ?>
				<div class="section-animation-shape1-1 animation-infinite" 
					style="background-image: url('<?php echo esc_url($settings['full_image']['url']); ?>');">
				</div>
			<?php endif; ?>

			<!-- style one -->
            <?php if( $settings['shape_style'] == 'one' ): ?>
				<div class="process_shape_1-1 movingX d-lg-block d-none"></div>
			<?php endif; ?>

			<!-- style two -->
            <?php if( $settings['shape_style'] == 'two' ): ?>
				<div class="process_shape_1-2 moving d-lg-block d-none"></div>
			<?php endif; ?>

			<!-- style three -->
            <?php if( $settings['shape_style'] == 'three' ): ?>
				<div class="testimonial_shape_2-4 movingX"></div>
			<?php endif; ?>

        <?php 
	}
}
$widgets_manager->register( new \Horizontal_Shape_Widget() );
