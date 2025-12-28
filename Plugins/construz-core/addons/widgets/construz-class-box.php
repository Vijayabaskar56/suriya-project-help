<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
use \Elementor\Group_Control_Border;
/**
 *
 * Class Box Widget .
 *
 */
class Construz_Class_Box extends Widget_Base {

	public function get_name() {
		return 'construzclassbox';
	}

	public function get_title() {
		return __( 'Class Box', 'construz' );
	}


	public function get_icon() {
		return 'eicon-code';
    }


	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'classbox_section',
			[
				'label' 	=> __( 'Class Box', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		$this->add_control(
			'class_layout',
			[
				'label' => __( 'Style', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'vsersion-one',
				'options' => [
					'vsersion-one' => __( 'Style 1', 'construz' ),
					'vsersion-two' => __( 'Style 2', 'construz' ),
				],
			]
		);

		$this->add_control(
			'active_slider',
			[
				'label'     => esc_html__( 'Slider?', 'construz' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'  => esc_html__( 'Show', 'construz' ),
				'label_off' => esc_html__( 'Hide', 'construz' ),
				'return_value' => 'yes',
				'default'   => 'yes',
				'condition'		=> [ 'class_layout' => 'vsersion-two' ],
			]
		);
        $this->end_controls_section();

		// Query
		$this->start_controls_section('guery_section',
            [
                'label' => __('Query ', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_responsive_control('per_line', [
            'label'              => __('Columns per row', 'construz'),
            'type'               => Controls_Manager::SELECT,
            'default'            => '3',
            'tablet_default'     => '6',
            'mobile_default'     => '12',
            'options'            => [
                '12' => '1',
                '6'  => '2',
                '4'  => '3',
                '3'  => '4',
            ],
            'frontend_available' => true,
        ]);

		$this->add_control(
			'per_page',
			[
				'label' => esc_html__( 'Per Page', 'textdomain' ),
				'type' => \Elementor\Controls_Manager::NUMBER,
				'min' => 1,
				'max' => 50,
				'step' => 1,
				'default' => 3,
			]
		);

        $this->add_control(
            'post_by',
            [
                'label' => __('Post By:', 'construz'),
                'type' => Controls_Manager::SELECT,
                'default' => 'latest',
                'label_block' => true,
                'options' => array(
                    'latest'   =>   __('Latest Post', 'construz'),
                    'selected' =>   __('Selected posts', 'construz'),
                ),
            ]
        );
        $this->add_control(
            'post__in',
            [
                'label' => __('Post In', 'construz'),
                'type' => Controls_Manager::SELECT2,
                'options' => construz_get_all_posts('construz_class'),
                'multiple' => true,
                'label_block' => true,
                'condition'   => [
					'post_by' => 'selected',
				]
            ]
        );
       
        $this->add_control(
            'orderby',
            [
                'label' => __('Order By', 'construz'),
                'type' => Controls_Manager::SELECT,
                'options' => construz_get_post_orderby_options(),
                'default' => 'date',
                'label_block' => true,

            ]
        );
        $this->add_control(
            'order',
            [
                'label' => __('Order', 'construz'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'asc' => 'Ascending',
                    'desc' => 'Descending',
                ],
                'default' => 'desc',
                'label_block' => true,

            ]
        );

		$this->add_control(
            'enable_pagination',
            [
                'label' => __('Show Pagination?', 'construz'),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __('Yes', 'construz'),
                'label_off' => __('No', 'construz'),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

		$this->add_control(
			'show_read_more',
			[
				'label'     => esc_html__( 'Show Read More?', 'construz' ),
				'type'      => Controls_Manager::SWITCHER,
				'label_on'  => esc_html__( 'Show', 'construz' ),
				'label_off' => esc_html__( 'Hide', 'construz' ),
				'return_value' => 'yes',
				'default'   => 'yes',
			]
		);

        $this->add_control(
			'readmore_btn',
			[
				'label' 	=> __( 'Read More Text', 'construz' ),
                'type' 		=> Controls_Manager::TEXT,
                'label_block' 	=> true,
				'condition'		=> [ 'class_layout' => 'vsersion-two' ],
			]
        );

        $this->end_controls_section();

		// Slider Settings
		$this->start_controls_section(
			'slider_control_section',
			[
				'label' 		=> __( 'Slider Control', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				'condition'		=> [ 'class_layout' => 'vsersion-two' ],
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
        $this->end_controls_section();

        // Style
        $this->start_controls_section(
			'classboxs_style',
			[
				'label' 	=> __( 'Title', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 			=> 'text_typography',
				'label' 		=> __( 'Typography', 'construz' ),
                'selector' 		=> '{{WRAPPER}} .class-style2 .class-title',
			]
		);

		$this->add_control(
			'class_title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .class-style2 .class-title' => 'color: {{VALUE}}',
                ]
			]
        );

		$this->add_responsive_control(
			'class_margin',
			[
				'label'         => __( 'Title Margin', 'construz' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .class-style2 .class-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

		 // Style
		 $this->start_controls_section(
			'classboxs_price_style',
			[
				'label' 	=> __( 'Price', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
			]
        );
        $this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 			=> 'price_typography',
				'label' 		=> __( 'Typography', 'construz' ),
                'selector' 		=> '{{WRAPPER}}  .class-style1 .class-price, {{WRAPPER}} .class-style2 .class-price',
			]
		);

		$this->add_control(
			'class_price_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .class-price' => 'color: {{VALUE}} !important',
                ]
			]
        );

		$this->add_responsive_control(
			'price_margin',
			[
				'label'         => __( 'Margin', 'construz' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .class-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
        $this->end_controls_section();

		// Image Style
		$this->start_controls_section(
			'image_box_style',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_STYLE,
				'condition'		=> [ 'class_layout' => 'vsersion-two' ],
			]
        );

		$this->add_responsive_control(
			'height',
			[
				'label' 		=> __( 'Height', 'construz' ),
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
					'{{WRAPPER}} .class-style2 .class-img .img img' => 'height: {{SIZE}}{{UNIT}};',
                ],

			]
		);

		$this->add_responsive_control(
			'width',
			[
				'label' 		=> __( 'Width', 'construz' ),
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
					'{{WRAPPER}} .class-style2 .class-img .img img' => 'width: {{SIZE}}{{UNIT}};',
                ],

			]
		);

		$this->add_responsive_control(
            'object-fit',
            [
                'label'     => __('Object Fit', 'construz'),
                'type'      => Controls_Manager::SELECT,
                'condition' => [
                    'height[size]!' => '',
                ],
                'options'     => [
                    ''        => __('Default', 'construz'),
                    'fill'    => __('Fill', 'construz'),
                    'cover'   => __('Cover', 'construz'),
                    'contain' => __('Contain', 'construz'),
                ],
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .class-style2 .class-img .img img' => 'object-fit: {{VALUE}};',
                ],
            ]
        );

		$this->add_responsive_control(
            'object-position',
            [
                'label'     => __('Object Position', 'construz'),
                'type'      => Controls_Manager::SELECT,
                'condition' => [
                    'height[size]!' => '',
                ],
                'options'   => [
                    ''        => __('Default', 'construz'),
                    'center center'    => __('Center', 'construz'),
                    'center top'   => __('Center Top', 'construz'),
                    'center bottom'   => __('Center Bottom', 'construz'),
                ],
                'default'   => '',
                'selectors' => [
                    '{{WRAPPER}} .class-style2 .class-img .img img' => 'object-position: {{VALUE}};',
                ],
            ]
        );
		
		$this->add_responsive_control(
			'image_margin',
			[
				'label'         => __( 'Margin', 'construz' ),
				'type'          => Controls_Manager::DIMENSIONS,
				'size_units'    => [ 'px', '%', 'em' ],
				'selectors'     => [
					'{{WRAPPER}} .class-style2 .class-img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->end_controls_section();


		// box style
        $this->start_controls_section(
			'box_section',
			[
				'label' => __( 'Box', 'construz' ),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'box_bg',
			[
				'label' 	=> __( 'Background Color d', 'construz' ),
				'type' 		=> Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .class-style2' => 'background-color: {{VALUE}}',
                ],
			]
        );
		$this->add_responsive_control(
			'box_border_radius',
			[
				'label' 		=> __( 'Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .class-style2' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'box_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .class-style2' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->add_responsive_control(
			'box_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}}  .class-style2' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
			]
        );
		$this->end_controls_section();
		$this->start_controls_section(
			'class_paginaion',
			[
				'label' => __( 'Pagination', 'construz' ),
				'tab' 	=> Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'alignment',
			[
				'label' 		=> __( 'Alignment', 'construz' ),
				'type' 			=> Controls_Manager::CHOOSE,
				'options' 		=> [
					'start' 	=> [
						'title' 		=> __( 'Left', 'construz' ),
						'icon' 			=> 'eicon-text-align-left',
					],
					'center' 	=> [
						'title' 		=> __( 'Center', 'construz' ),
						'icon' 			=> 'eicon-text-align-center',
					],
					'end' 	=> [
						'title' 		=> __( 'Right', 'construz' ),
						'icon' 			=> 'eicon-text-align-right',
					],
				],
				'default' 	=> 'center',
				'toggle' 	=> true,
				'selectors' 	=> [
					'{{WRAPPER}} .vs-pagination' => 'justify-content: {{VALUE}};',
                ]
			]
		);
		$this->end_controls_section();


	}

	protected function render() {

        $settings = $this->get_settings_for_display(); 
		$class_layout = $settings[ 'class_layout' ];

		if('yes'  == $settings['active_slider'] ){
			$this->add_render_attribute( 'wrapper', 'class', 'row classbox-carousel' );
			$this->add_render_attribute( 'wrapper', 'data-slide-to-show', $settings['slide_to_show']['size'] );
		}else{
			if( 'vsersion-one'  == $class_layout ){
				$this->add_render_attribute( 'wrapper', 'class', 'row gx-50 gy-gx' );
			}else{
				$this->add_render_attribute( 'wrapper', 'class', 'row' );
			}
			
		}
		
		$numabr_of_item = !empty($settings['per_page']) ? $settings['per_page'] : -1;
		$query_args = [
			'post_type'           => 'construz_class',
			'orderby' => $settings['orderby'],
			'order'   => $settings['order'],
			'posts_per_page'      => $numabr_of_item,
			'post_status'         => 'publish',
			'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
			'ignore_sticky_posts' => 1,
		];

		// get_type
		if ( 'selected' === $settings['post_by'] ) {
			$query_args['post__in'] = (array)$settings['post__in'];
		}

		$construz_class = new \WP_Query($query_args);
		

        ?>
		<?php if( $construz_class->have_posts() ): 
				$number = 1;
			?>
			<div <?php echo $this->get_render_attribute_string('wrapper'); ?> >
			<?php while ($construz_class->have_posts()) : $construz_class->the_post(); ?>
				<?php 
					$list     = construz_meta( 'class_list' );
					$price    = construz_meta( 'class_price' );
					$duration = construz_meta( 'class_duration' );
				?>
				<?php if( 'vsersion-one'  == $class_layout ): ?>
				<div class="col-md-6">	
					<div class="class-style1">
						<?php if( has_post_thumbnail() ): ?>
							<div class="class-img">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail('construz-class-post'); ?>
								</a>
							</div>
						<?php endif; ?>

						<div class="class-content">
							<h3 class="class-title">
								<a class="text-inherit" href="<?php the_permalink(); ?>">
									<?php the_title(); ?>
								</a>
							</h3>

							<!-- meta info -->
							<?php if( !empty( $list  ) ):  ?>
								<?php echo construz_get_meta( $list ) ?>
							<?php endif; ?>

							<?php if( !empty( $price ) ): ?>
								<p class="class-price">
									<?php echo esc_html( $price ); ?>
									<span class="duration">
										<?php echo esc_html( $duration );?>
									</span>
								</p>
							<?php endif; ?>
							<?php if( 'yes' == $settings['show_read_more'] ): ?> 
								<a href="<?php the_permalink(); ?>" class="class-btn">
									<i class="far fa-plus"></i>
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>  
				<?php elseif( 'vsersion-two'  == $class_layout ): ?>
					<div class="col-xl-3 col-md-6">
						<div class="class-style2">

							<h3 class="class-title h5">
								<a class="text-inherit" href="<?php the_permalink(); ?>">
									<?php the_title(); ?>
								</a>
							</h3>

							<?php if( has_post_thumbnail() ): ?>
								<div class="class-img">
									<div class="img"  >
										<a href="<?php the_permalink(); ?>">
											<?php the_post_thumbnail('construz-class-post-two'); ?>
										</a>
									</div>
									<span class="class-number">
										<?php echo"0"?><?php echo esc_html($number); ?>
									</span>
								</div>
							<?php endif; ?>

							<!-- meta info -->
							<?php if( !empty( $list  ) ):  ?>
								<?php echo construz_get_meta( $list ) ?>
							<?php endif; ?>

							<?php if( !empty( $price ) ): ?>
								<p class="class-price">
									<?php echo esc_html( $price ); ?>
									<span class="duration">
										<?php echo esc_html( $duration );?>
									</span>
								</p>
							<?php endif; ?>
						</div>
					</div> 		
				<?php endif; ?>
			<?php $number++; endwhile;?>
				<?php 
				if ('yes' == $settings['enable_pagination']) :
					$big = 999999999; // need an unlikely integer
					$current_page = max(1, get_query_var('paged'));
					$total_pages = $construz_class->max_num_pages;

					echo '<div class="vs-pagination">';
					// Previous page link
					if ($current_page > 1) {
						echo '<a href="' . esc_url(get_pagenum_link($current_page - 1)) . '" class="pagi-btn">Prev</a>';
					}
					echo '<ul>';
					// Page numbers
					for ($i = 1; $i <= $total_pages; $i++) {
						echo '<li><a href="' . esc_url(get_pagenum_link($i)) . '">' . $i . '</a></li>';
					}
					echo '</ul>';
					// Next page link
					if ($current_page < $total_pages) {
						echo '<a href="' . esc_url(get_pagenum_link($current_page + 1)) . '" class="pagi-btn">Next</a>';
					}
					echo '</div>';
				endif;
				?>
			<?php wp_reset_postdata();?>
		</div>
	<?php endif; ?>
<?php
	}
}
$widgets_manager->register( new \Construz_Class_Box() );