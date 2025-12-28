<?php
use \Elementor\Widget_Base;
use \Elementor\Controls_Manager;
use \Elementor\Group_Control_Typography;
use \Elementor\Utils;
use \Elementor\Repeater;
/**
 *
 * Gallery Image Widget .
 *
 */
class Construz_Masonry_Gallery extends Widget_Base {

	public function get_name() {
		return 'construzmasonrygallery';
	}

	public function get_title() {
		return __( 'Gallerys', 'construz' );
	}


	public function get_icon() {
		return 'eicon-code';
    }


	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'gallery_image_section',
			[
				'label' 	=> __( 'Gallery Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );

		$this->add_control(
			'gallery_layout',
			[
				'label' 	=> __( 'Gallery Style', 'construz' ),
                'type' 		=> Controls_Manager::SELECT,
                'options'   => [
                    'masonry'  => __( 'Gallery', 'construz' ),
                    'slider'   => __( 'Slider Gallery', 'construz' ),
                ],
                'default'  	=> 'masonry'
			]
        );

		$this->add_control(
			'active_masonry',
			[
				'label' 		=> __( 'Masonry?', 'construz' ),
				'type' 			=> Controls_Manager::SWITCHER,
				'label_on' 		=> __( 'Yes', 'construz' ),
				'label_off' 	=> __( 'No', 'construz' ),
				'return_value' 	=> 'yes',
				'default' 		=> 'yes',
				'condition'		=> [ 'gallery_layout' => 'masonry' ],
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

		$this->add_control('gride_gap', [
            'label'              => __('Gride Gap', 'construz'),
            'type'               => Controls_Manager::SELECT,
            'default'            => 'gx-40',
            'options'            => [
                'gx-40' => 'Gap 40',
                'gy-35 gy-gx' => 'Gap 30',
            ],
            'frontend_available' => true,
        ]);
		

        $repeater = new Repeater();

		$repeater->add_control(
			'gallery_image',
			[
				'label' 	=> __( 'Gallery Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);
		$repeater->add_control(
			'custom_class', [
				'label' 		=> __( 'Class Add', 'construz' ),
				'type' 			=> Controls_Manager::TEXTAREA,
				'default' 		=> __( '' , 'construz' ),
				'label_block' 	=> true,
			]
        );


		$this->add_control(
			'gallery',
			[
				'label' 		=> __( 'Gallery Images', 'construz' ),
				'type' 			=> Controls_Manager::REPEATER,
				'fields' 		=> $repeater->get_controls(),
				'default' 		=> [
					[
						'gallery_image' => Utils::get_placeholder_image_src(),
					],
					[
						'gallery_image' => Utils::get_placeholder_image_src(),
					],
					[
						'gallery_image' => Utils::get_placeholder_image_src(),
					],
					[
						'gallery_image' => Utils::get_placeholder_image_src(),
					],
					[
						'gallery_image' => Utils::get_placeholder_image_src(),
					],
				]
			]
		);

        $this->end_controls_section();

		// Slider settings
		$this->start_controls_section(
			'slider_control_section',
			[
				'label' 		=> __( 'Slider Control', 'construz' ),
				'tab' 			=> Controls_Manager::TAB_CONTENT,
				'condition'		=> [ 'gallery_layout' => 'slider' ],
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
					'size' 		=> 6,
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

	}

	protected function render() {

        $settings = $this->get_settings_for_display();
		$gallery_layout = $settings['gallery_layout'];
		$active_masonry = $settings['active_masonry'];
		$gap = $settings[ 'gride_gap' ];
		
		$masonry_class = '';
		if( 'yes' == $active_masonry  ){
			$masonry_class = 'filter-active';
		}else{ 
			$masonry_class = '';
		};

		if( 'masonry' == $gallery_layout ){
			$this->add_render_attribute( 'wrapper', 'class', ['row', $masonry_class, $gap] );
		}elseif ( 'slider' == $gallery_layout ) {
			$this->add_render_attribute( 'wrapper', 'class', ['row gallery-carousel', $gap ] );
			$this->add_render_attribute( 'wrapper', 'data-slide-to-show', $settings['slide_to_show']['size'] );
			$this->add_render_attribute( 'wrapper', 'data-slider-speed', $settings['slider_speed'] );
			if( $settings['slider_autoplay'] == 'yes' ) {
				$this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'true' );
			} else {
				$this->add_render_attribute( 'wrapper', 'data-slick-autoplay', 'false' );
			}
		};
		// Gride Class
		$grid_classes = [];
		$grid_classes[] = 'col-xl-' . $settings['per_line'];
		$grid_classes[] = 'col-md-' . $settings['per_line_tablet'];
		$grid_classes[] = 'col-sm-' . $settings['per_line_mobile'];
		$grid_classes = implode(' ',  $grid_classes);
		$this->add_render_attribute('gallery_gride_classes', 'class', [$grid_classes, 'filter-item']);


		?>
		<div <?php echo $this->get_render_attribute_string('wrapper'); ?>>
			<?php foreach( $settings['gallery'] as $singlelogo ): ?>
				<div  <?php echo $this->get_render_attribute_string('gallery_gride_classes'); ?>>
					<?php if ($gallery_layout):  ?>
						<?php include('gallery/'.$gallery_layout.'.php'); ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php
		
	}
}
$widgets_manager->register( new \Construz_Masonry_Gallery() );

?>
		