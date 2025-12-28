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
     * Events Widget .
     *
     */
class construz_Events extends Widget_Base {

	/**
	* Get widget name.
	*
	* Retrieve Events widget name.
	*
	* @since 1.0.0
	* @access public
	*
	* @return string Widget name.
	*/
	public function get_name() {
		return 'construzevents';
	}

	/**
	* Get widget title.
	*
	* Retrieve Events widget title.
	*
	* @since 1.0.0
	* @access public
	*
	* @return string Widget title.
	*/
	public function get_title() {
		return __( 'Events', 'construz' );
	}

	/**
	* Get widget icon.
	*
	* Retrieve Events widget icon.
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
	* Retrieve the list of categories the Events widget belongs to.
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
            'per_page',
            [
                'label'       => __('Numbar Of Event?', 'masco-hp'),
                'type'        => Controls_Manager::NUMBER,
                'default'     => '',
                'description' => 'user emty value show all posts',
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
                'options' => construz_get_all_posts('construz_event'),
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
			'event_bg_color',
			[
				'label' 		=> __( 'Event Bg Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1' => 'background-color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'event_bg_hover_color',
			[
				'label' 		=> __( 'Event Bg Hover Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1:hover' => 'background-color: {{VALUE}}',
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
					'{{WRAPPER}} .event-style1' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .event-style1' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .event-style1' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        
		$this->end_controls_section();

		$this->start_controls_section(
			'event_design',
			[
				'label'			=> __( 'Date Time','construz' ),
				'tab' 			=> Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->add_control(
			'event_date_color',
			[
				'label' 		=> __( 'Event Date Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-date' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'event_date_bg',
			[
				'label' 		=> __( 'Event Date Background', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-date' => 'background-color: {{VALUE}}',
				],
			]
		);


        $this->add_control(
			'event_time_color',
			[
				'label' 		=> __( 'Event Time Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-date .time' => 'color: {{VALUE}}',
				],
			]
		);

		$this->add_control(
			'event_time_bg',
			[
				'label' 		=> __( 'Event Time Background', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-date .time' => 'background-color: {{VALUE}}',
				],
			]
		);
        $this->add_responsive_control(
			'date_border-radius',
			[
				'label' 		=> __( 'border-radius', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-date' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'date_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-date' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
        $this->add_responsive_control(
			'date_padding',
			[
				'label' 		=> __( 'Padding', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-date' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

       

        $this->start_controls_section(
            'event_design_style',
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
					'{{WRAPPER}} .event-style1 .event-title' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 			=> 'title_typography',
				'label' 		=> __( 'Typography', 'construz' ),
                'selector' 	    => '{{WRAPPER}} .event-style1 .event-title',
			]
		);
		$this->add_responsive_control(
			'title_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
					'{{WRAPPER}} .event-style1 .event-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();

        // discription
        $this->start_controls_section(
            'event_dis_style',
            [
                'label'			=> __( 'Discription','construz' ),
                'tab' 			=> Controls_Manager::TAB_STYLE,
            ]
        );
		$this->add_control(
			'dis_color',
			[
				'label' 		=> __( 'Color', 'construz' ),
				'type' 			=> Controls_Manager::COLOR,
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-text' => 'color: {{VALUE}}',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' 			=> 'dis_typography',
				'label' 		=> __( 'Typography', 'construz' ),
                'selector' 	    => '{{WRAPPER}} .event-style1 .event-text',
			]
		);
		$this->add_responsive_control(
			'dis_margin',
			[
				'label' 		=> __( 'Margin', 'construz' ),
				'type' 			=> Controls_Manager::DIMENSIONS,
				'size_units' 	=> [ 'px', '%', 'em' ],
				'selectors' 	=> [
					'{{WRAPPER}} .event-style1 .event-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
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
		$this->end_controls_section();

	}

	// Output For User
	protected function render(){
		$settings = $this->get_settings_for_display();

		echo '<!-- event style one -->';
		 // Query
		 $numabr_of_item = !empty($settings['per_page']) ? $settings['per_page'] : -1;
		 $query_args = [
			 'post_type'           => 'construz_event',
			 'orderby' => $settings['orderby'],
			 'order'   => $settings['order'],
			 'posts_per_page'      => $numabr_of_item,
			 'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
			 'post_status'         => 'publish',
			 'ignore_sticky_posts' => 1,
		 ];
 
		 // get_type
		 if ( 'selected' === $settings['post_by'] ) {
			 $query_args['post__in'] = (array)$settings['post__in'];
		 }
 
		 $construz_event = new \WP_Query($query_args);


        if( $construz_event->have_posts() ):
            echo '<div class="event-wrapper">';
				echo '<div class="row">';
					while( $construz_event->have_posts() ):
						$construz_event->the_post();
						echo '<div class="col-md-4 col-xl-12">';
							echo '<div class="event-style1">';
								$date = construz_meta( 'event_date' );
								$time = construz_meta( 'event_time' );

								if( ! empty( $date) ){
									echo '<div class="event-date">
										<span class="month">'.esc_html( date('M', $date ) ).'</span>
										<span class="day">' .esc_html( date('d', $date ) ).'</span>
										<span class="time">' .esc_html( $time ).'</span>
									</div>';
								}

								echo '<div class="event-content">';
									echo '<h3 class="event-title h5">
											<a href="'.esc_url( get_permalink() ).'" class="text-inherit">'.esc_html( get_the_title() ).'</a>
										</h3>';

									echo '<p class="event-text">'.esc_html( get_the_excerpt() ).'</p>';
									
								echo '</div>';
							echo '</div>';
						echo '</div>';
					endwhile;
					// Pagination
					if ('yes' == $settings['enable_pagination']) :
						$big = 999999999; // need an unlikely integer
						$current_page = max(1, get_query_var('paged'));
						$total_pages = $construz_event->max_num_pages;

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
					wp_reset_postdata();
				echo '</div>';
            echo '</div>';
        endif;
	}
}
$widgets_manager->register( new \construz_Events() );