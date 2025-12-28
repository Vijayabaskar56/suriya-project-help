<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
/**
 *
 * Program Widget .
 *
 */
class Program_Program_Slider extends Widget_Base {

	public function get_name() {
		return 'programslider';
	}

	public function get_title() {
		return __( 'Program Slider', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}

	protected function register_controls() {

		$this->start_controls_section(
			'image_slider_section',
			[
				'label' 	=> __( 'Program Slider', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );


        $this->add_control(
			'program_title',
            [
				'label'         => __( 'Title', 'construz' ),
				'type'          => Controls_Manager::TEXT,
				'default'       => __( 'Smarty Programs' , 'construz' ),
				'label_block'   => true,
			]
		);

		$this->add_control(
			'program_sub_title',
            [
				'label'         => __( 'Sub Title', 'construz' ),
				'type'          => Controls_Manager::TEXT,
				'default'       => __( 'CHOOSE YOUR OWN GRADE LEVEL' , 'construz' ),
				'label_block'   => true,
			]
		);

        $repeater = new Repeater();

		$repeater->add_control(
			'grade_label',
            [
				'label'         => __( 'Grade Label', 'construz' ),
				'type'          => Controls_Manager::TEXT,
				'default'       => __( 'Grade' , 'construz' ),
				'label_block'   => true,
			]
		);

		$repeater->add_control(
			'grade_name',
            [
				'label'         => __( 'Grade Name', 'construz' ),
				'type'          => Controls_Manager::TEXT,
				'default'       => __( '1' , 'construz' ),
				'label_block'   => true,
			]
		);
		$repeater->add_control(
			'category_name',
            [
				'label'         => __( 'Category Name', 'construz' ),
				'type'          => Controls_Manager::TEXT,
				'default'       => __( 'Grade 1' , 'construz' ),
				'label_block'   => true,
			]
		);
		$repeater->add_control(
			'category_label',
            [
				'label'         => __( 'Category Label', 'construz' ),
				'type'          => Controls_Manager::TEXT,
				'default'       => __( '( 4 - 5 Years )' , 'construz' ),
				'label_block'   => true,
			]
		);
		$repeater->add_control(
			'links',
            [
				'label'         => __( 'Link', 'construz' ),
				'type'          => Controls_Manager::TEXT,
				'default'       => __( '#' , 'construz' ),
				'label_block'   => true,
			]
		);


		$this->add_control(
			'program_slider',
			[
				'label' 		=> __( 'Program Sliders', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'grade_label'=> __('Grade', 'construz'),
						'grade_name' => __('1', 'construz'),
						'category_name'  => __('Grade 1', 'construz'),
						'category_label' => __('( 4 - 5 Years )', 'construz'),
					],
					'title_field' 	=> '{{{ grade_name }}}',
				]
			]
		);
        $this->end_controls_section();

        $this->start_controls_section(
			'slider_control_section',
			[
				'label' 		=> __( 'Slider Control', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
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
					'size' 		=> 5,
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
			'title_color',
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
				'name'          => 'title_typography',
				'label'         => __( 'Title Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .sec-title',
			]
		);

        $this->add_responsive_control(
			'title_margin',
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

        // Style 
        $this->start_controls_section(
			'program_style',
			[
				'label' 	=> __( 'Program Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'label_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .category-style1 .category-label' => 'color: {{VALUE}}',
                ]
			]
        );
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'          => 'label_typography',
				'label'         => __( 'Typography', 'construz' ),
                'selector'      => '{{WRAPPER}} .category-style1 .category-label',
			]
		);
        $this->end_controls_section();

        // Style
        $this->start_controls_section(
			'program_box_style',
			[
				'label' 	=> __( 'Box Style', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );

        $this->add_control(
			'box_background',
			[
				'label' 		=> __( 'Box Background', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .category-style1 .category-bg1' => 'background-color: {{VALUE}}',
                ]
			]
        );

        $this->add_control(
			'box_background_hover',
			[
				'label' 		=> __( 'Box Background Hover', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .category-style1 .category-bg2' => 'background-color: {{VALUE}}',
                ]
			]
        );

        $this->add_control(
			'custom_box_shadow',
			[
				'label' => esc_html__( 'Box Shadow', 'construz' ),
				'type' => Controls_Manager::BOX_SHADOW,
				'selectors' => [
					'{{SELECTOR}}  .category-style1 .category-bg1' => 'box-shadow: {{HORIZONTAL}}px {{VERTICAL}}px {{BLUR}}px {{SPREAD}}px {{COLOR}};',
				],
			]
		);
      
		$this->add_responsive_control(
			'box_padding',
			[
				'label'         => __( 'Padding', 'construz' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .category-style1' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'box_margin',
			[
				'label'         => __( 'Margin', 'construz' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .category-style1' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'box_border_radius',
			[
				'label'         => __( 'Border Radius', 'construz' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .category-style1' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
		$this->add_render_attribute( 'wrapper', 'class', 'row program-carousel gx-15 catslider1' );

        $this->add_render_attribute( 'wrapper', 'data-slide-to-show', $settings['slide_to_show']['size'] );
		
		if( $settings['slider_autoplay'] == 'yes' ) {
			$this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'true' );
		} else {
			$this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'false' );
		}

		?>

            <div class="row justify-content-between text-center text-md-start">
                <div class="col-md-auto">
                    <div class="title-area">
                        <?php if( !empty( $settings[ 'program_sub_title' ] ) ): ?>
                            <span class="sec-subtitle">
                                <?php echo esc_html( $settings[ 'program_sub_title' ] ); ?>
                            </span>
                        <?php endif; ?>
                        <?php if( !empty( $settings[ 'program_title' ] ) ): ?>
                            <h2 class="sec-title"><?php echo esc_html( $settings[ 'program_title' ] ); ?></h2>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-auto align-self-end">
                    <div class="sec-btns">
                        <button class="icon-btn" data-slick-prev=".catslider1"><i class="far fa-arrow-left"></i></button>
                        <button class="icon-btn" data-slick-next=".catslider1"><i class="far fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>

            <div <?php echo $this->get_render_attribute_string('wrapper'); ?>>
                <?php if( !empty( $settings[ 'program_slider' ] ) ): ?>
                    <?php foreach( $settings[ 'program_slider' ] as $slider ): ?>
                        <div class="col-xl-3">
                            <div class="category-style1">
                                <div class="category-bg1"></div>
                                <div class="category-bg2"></div>
                                <div class="category-bg3"></div>
                                <?php if(!empty( $slider['grade_label'] ) ): ?>
                                    <div class="category-grade">
                                        <span class="grade-label"><?php echo esc_html( $slider[ 'grade_label' ] ); ?></span>
                                        <span class="grade-name"><?php echo esc_html( $slider[ 'grade_name' ] ); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if( !empty( $slider[ 'category_name' ] ) ): ?>
                                    <h3 class="category-name h4">
                                        <a href="<?php echo esc_url( $slider['links'] ); ?>" class="text-inherit">
                                        <?php echo esc_html( $slider[ 'category_name' ] ); ?>
                                    </a>
                                    </h3>
                                <?php endif; ?>

                                <?php if( !empty( $slider['category_label'] ) ): ?>
                                    <p class="category-label"><?php echo esc_html( $slider[ 'category_label' ] ); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
		<?php 

	}
}
$widgets_manager->register_widget_type( new \Program_Program_Slider() );