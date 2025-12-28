<?php
    use \Elementor\Widget_Base;
    use \Elementor\Controls_Manager;
    use \Elementor\Group_Control_Typography;
    use \Elementor\Group_Control_Background;
    use \Elementor\Group_Control_Text_Shadow;
    use \Elementor\Group_Control_Box_Shadow;
    use \Elementor\Group_Control_Border;
    use \Elementor\Utils;
    /**
     *
     * Teachers Widget .
     *
     */
class construz_Teachers extends Widget_Base {

	/**
	* Get widget name.
	*
	* Retrieve Teachers widget name.
	*
	* @since 1.0.0
	* @access public
	*
	* @return string Widget name.
	*/
	public function get_name() {
		return 'construzteachers';
	}

	/**
	* Get widget title.
	*
	* Retrieve Teachers widget title.
	*
	* @since 1.0.0
	* @access public
	*
	* @return string Widget title.
	*/
	public function get_title() {
		return __( 'Teachers', 'construz' );
	}

	/**
	* Get widget icon.
	*
	* Retrieve Teachers widget icon.
	*
	* @since 1.0.0
	* @access public
	*
	* @return string Widget icon.
	*/

	public function get_icon() {
		return 'eicon-code';
    }
	/**
	* Get widget categories.
	*
	* Retrieve the list of categories the Teachers widget belongs to.
	*
	* @since 1.0.0
	* @access public
	*
	* @return array Widget categories.
	*/
	public function get_categories() {
		return [ 'construz' ];
	}


	// Add The Input For User
	protected function init_controls(){
		$this->start_controls_section('guery_section',
            [
                'label' => __('Query ', 'construz'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ] 
        );
		
		$this->add_control(
			'teacher_style',
			[
				'label' => __( 'Style', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => '1',
				'options' => [
					'1' => __( 'Style 1', 'construz' ),
					'2' => __( 'Style 2', 'construz' ),
				],
			]
		);
		
		$this->add_control(
			't_layout',
			[
				'label' => __( 'Layout', 'construz' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'layout1',
				'options' => [
					'layout1' => __( 'Layout 1', 'construz' ),
					'layout2' => __( 'Layout 2', 'construz' ),
				],
				'condition'   => [
					'teacher_style' => '1',
				]
			]
		);

		$this->add_control(
            'per_page',
            [
                'label'       => __('Numbar Of ?', 'construz'),
                'type'        => Controls_Manager::NUMBER,
                'default'     => '',
                'description' => 'user emty value show all posts',
            ]
        );

		$this->add_responsive_control('per_line', [
            'label'              => __('Columns per row', 'construz'),
            'type'               => Controls_Manager::SELECT,
            'default'            => '6',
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
                'options' => construz_get_all_posts('construz_teacher'),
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
        $this->end_controls_section();
         // BOX
		$this->start_controls_section(
			'box_design',
			[
				'label'			=> __( 'Box','construz' ),
				'tab' 			=> Controls_Manager::TAB_STYLE,
			]
		);
         $this->add_control(
			'teacher_bg_color',
			[
				'label' 		=> __( ' Bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-style1' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'teacher_bg_hover_color',
			[
				'label' 		=> __( ' Bg Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-style1:hover' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name'      => 'box_border',
				'selector'  => '{{WRAPPER}} .team-style1'
			]
		);
        $this->add_responsive_control(
			'box_border_radius',
			[
				'label' 		=> __( 'Border Radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .team-style1' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .team-style1' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .team-style1' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        
		$this->end_controls_section();

       

        $this->start_controls_section(
            'teacher_design_style',
            [
                'label'			=> __( 'Title','construz' ),
                'tab' 			=> Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_control(
			'title_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-style1 .team-name' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 			=> 'title_typography',
				'label' 		=> __( 'Typography', 'construz' ),
                'selector' 	    => '{{WRAPPER}} .team-style1 .team-name',
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .team-style1 .team-name' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'title_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .team-style1 .team-name' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

        // discription
        $this->start_controls_section(
            'teacher_dis_style',
            [
                'label'			=> __( 'Designation','construz' ),
                'tab' 			=> Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_control(
			'dis_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .team-style1 .team-degi' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 			=> 'dis_typography',
				'label' 		=> __( 'Typography', 'construz' ),
                'selector' 	    => '{{WRAPPER}} .team-style1 .team-degi',
			]
		);
		$this->add_responsive_control(
			'dis_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .team-style1 .team-degi' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();


		$this->start_controls_section(
			'paginaion',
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
		$this->add_responsive_control(
			'pagination_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vs-pagination' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'pagination_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .vs-pagination' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			] 
		);
		$this->end_controls_section();

	}

	// Output For User
	protected function render(){
		$settings = $this->get_settings_for_display();

		echo '<!-- teacher style one -->';
		 // Query
		 $numabr_of_item = !empty($settings['per_page']) ? $settings['per_page'] : -1;
		 $query_args = [
			 'post_type'           => 'construz_teacher',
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
 
		 $construz_teacher = new \WP_Query($query_args);


		 // Gride Class
		$grid_classes = [];
		$grid_classes[] = 'col-xl-' . $settings['per_line'];
		$grid_classes[] = 'col-md-' . $settings['per_line_tablet'];
		$grid_classes[] = 'col-sm-' . $settings['per_line_mobile'];
		$grid_classes = implode(' ',  $grid_classes);
		$this->add_render_attribute('teacher_gride_classes', 'class', [$grid_classes]);

         ?>
          <?php if( $construz_teacher->have_posts() ): ?>
                <div class="teacher-wrapper">
                    <div class="row">
                        <?php while( $construz_teacher->have_posts() ):
                            $construz_teacher->the_post(); ?>
								<div <?php echo $this->get_render_attribute_string('teacher_gride_classes'); ?>>
									<?php 
										$designation = construz_meta( 'teachers_designation' );
										$number =      construz_meta( 'teachers_number' );
										$profiles =    construz_meta( 'profiles' );
										$teacher_style = $settings[ 'teacher_style' ];
										$t_layout = $settings[ 't_layout' ];
									?>
									<div class="team-style<?php echo esc_attr( $teacher_style ); ?> <?php echo esc_attr( $t_layout ); ?> ">
										<?php if( has_post_thumbnail() ): ?>
											<div class="team-img">
												<a href="<?php the_permalink(); ?>">
													<?php the_post_thumbnail('medium'); ?>
												</a>
											</div>
										<?php endif; ?>
										<?php if( $teacher_style == '1' ): ?>
											<div class="team-content">
												<h3 class="team-name h2">
													<a href="<?php the_permalink(); ?>" class="text-inherit">
													<?php the_title(); ?>
													</a>
												</h3>
												<?php if( !empty( $designation ) ): ?>
													<p class="team-degi">
														<?php echo esc_html( $designation  ); ?>
													</p>
												<?php endif; ?>
												<?php if( !empty( $number ) ): ?>
													<a href="tel:<?php echo esc_url($number);  ?>" class="team-number">
														<?php echo esc_html( $number ); ?>
													</a>
												<?php endif; ?>
												<?php if( !empty( $profiles ) ): ?>
													<div class="vs-social">
														<?php foreach( $profiles as $profile ): ?>
															<a href="<?php echo esc_attr( $profile[ 'url' ] ); ?>">
																<i class="<?php echo esc_attr( $profile[ 'network' ] ); ?>"></i>
															</a>
														<?php endforeach; ?>
													</div>
												<?php endif; ?>
											</div>
										<?php elseif(  $teacher_style == '2'  ): ?>
											<h3 class="team-name">
												<a href="<?php the_permalink(); ?>" class="text-inherit">
												<?php the_title(); ?>
												</a>
											</h3>
										<?php endif; ?>
									</div>
								</div>
                        	<?php endwhile;
							// Pagination
							if ('yes' == $settings['enable_pagination']) :
								$big = 999999999; // need an unlikely integer
								$current_page = max(1, get_query_var('paged'));
								$total_pages = $construz_teacher->max_num_pages;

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
                        wp_reset_postdata();  ?>
                    </div>
                </div>
            <?php endif; ?>
       <?php
	}
}
$widgets_manager->register( new \construz_Teachers() );