<?php
namespace WPC\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) exit; 

class Trevo_Live_On_Slider_Widget extends Widget_Base {
    public function get_name() {
        return 'trevo_live_on_slider';
    }

    public function get_title() {
        return __( 'Trevo Live On Slider', 'trevofloors' );
    }

    public function get_icon() {
        return 'eicon-slider-album';
    }

    public function get_categories() {
        return [ 'general' ];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Slides', 'trevofloors' ),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'slider_title',
            [
                'label' => __( 'Slider Title', 'trevofloors' ),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $this->add_control(
            'slides',
            [
                'label' => __( 'Slide Items', 'trevofloors' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ slider_title }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if ( empty( $settings['slides'] ) ) {
            return;
        }
        ?>

        <div class="live-on-slider">
            
            <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                <div class="slick-slide">
                    <div class="live-on-title">
                        <h4 class="slider-title"><?php echo esc_html__( $slide['slider_title'], 'trevofloors' ); ?></h4>
                    </div>
                </div>
            <?php endforeach; ?>
              
        </div>
        <div class="progress-bar-section">
            <div class="progress" role="progressbar" aria-valuemin="0" aria-valuemax="100">
                <span class="slider__label sr-only"></span>
            </div>
         </div>
        <?php
    }
}
