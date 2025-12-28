<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Border;
/**
 *
 * Gallery Image Widget .
 *
 */
class Construz_Brand_Logo extends Widget_Base {

	public function get_name() {
		return 'construzbrandlogo';
	}

	public function get_title() {
		return __( 'Brand Images', 'construz' );
	}


	public function get_icon() {
		return 'eicon-code';
    }


	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'brand_image_section',
			[
				'label' 	=> __( 'Brand Logo', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

        $repeater = new Repeater();

		$repeater->add_control(
			'brand_image',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);


		$this->add_control(
			'brand',
			[
				'label' 		=> __( 'Brand Images', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'brand_image' => Utils::get_placeholder_image_src(),
					],
					[
						'brand_image' => Utils::get_placeholder_image_src(),
					],
					[
						'brand_image' => Utils::get_placeholder_image_src(),
					],
					[
						'brand_image' => Utils::get_placeholder_image_src(),
					],
					[
						'brand_image' => Utils::get_placeholder_image_src(),
					],
				]
			]
		);

        $this->end_controls_section();

        $this->start_controls_section(
			'slider_control_section',
			[
				'label' 		=> __( 'Slider Two Control', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
			]
        );
		$this->add_control(
			'active_arrow',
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
					'size' 		=> 4,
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
				'default' 		=> 'no',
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

        $this->start_controls_section(
			'brand_box',
			[
				'label' 		=> __( 'Box', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_control(
			'color',
			[
				'label' 		=> __( 'Background Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .brand-style1' => 'background-color: {{VALUE}} !important',
                ]
			]
        );
        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'border',
				'label'     => __( 'Border', 'construz' ),
				'selector'  => '{{WRAPPER}} .brand-style1',
			]
		);

        $this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'border_hover',
				'label'     => __( 'Border Hover', 'construz' ),
				'selector'  => '{{WRAPPER}} .brand-style1',
			]
		);

        $this->add_control(
			'border_radius',
			[
				'label' 		=> __( 'Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .brand-style1' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}}!important;',
				],
			]
		);
        $this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();


        $this->add_render_attribute( 'wrapper', 'class', 'row brand-carousel gx-10' );
        $this->add_render_attribute( 'wrapper', 'data-slide-to-show', $settings['slide_to_show']['size'] );
        $this->add_render_attribute( 'wrapper', 'data-slider-speed', $settings['slider_speed']);

        if('yes' == $settings[ 'slider_autoplay' ]){
            $this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'true' );
        }else{
            $this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'false' );
        }
        

        ?>
        <div <?php echo $this->get_render_attribute_string('wrapper'); ?>>
            <?php foreach( $settings['brand'] as $singlelogo ): ?>
                <div class="col-auto" >
                    <div class="brand-style1">
                        <?php if( $singlelogo['brand_image']['url'] ): ?>
                            <div class="brand-img">
                                <?php echo construz_img_tag( array(
                                    'url'	=> esc_url( $singlelogo['brand_image']['url'] ),
                                    'alt'   => 'brand',
                                ) );
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php 
		
	}
}
$widgets_manager->register( new \Construz_Brand_Logo() );

?>
		