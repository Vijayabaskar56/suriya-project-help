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
class Construz_Blur_Image extends Widget_Base {

	public function get_name() {
		return 'construz_blur_image';
	}

	public function get_title() {
		return __( 'Construz Blur Image', 'construz' );
	}

	public function get_icon() {
		return 'eicon-code';
    }

	public function get_categories() {
		return [ 'construz' ];
	}


	protected function register_controls() {

		$this->start_controls_section(
			'img_section',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'tab' 		=> Controls_Manager::TAB_CONTENT,
			]
        );
        $this->add_control(
			'main_image',
			[
				'label' 	=> __( 'Image', 'construz' ),
				'type' 		=> Controls_Manager::MEDIA,
				'default' => [
					'url' 	=> Utils::get_placeholder_image_src(),
				],
			]
		);
        $this->end_controls_section();


    }

	protected function render() {

        $settings = $this->get_settings_for_display();

		?>
            <div class="contact-thumb1-1">
                <img src="<?php echo esc_url($settings['main_image']['url']); ?>" alt="imh">
            </div>

		<?php

	}

}
$widgets_manager->register( new \Construz_Blur_Image() );