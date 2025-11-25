<?php
namespace WPC\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) exit; 

class Trevo_Slider_Widget extends Widget_Base {
    public function get_name() {
        return 'trevo_slider';
    }

    public function get_title() {
        return __( 'Trevo Slider', 'trevofloors' );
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
            'slider_image',
            [
                'label' => __( 'Slider Image', '' ),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'slider_title',
            [
                'label' => __( 'Slider Title', 'trevofloors' ),
                'type' => Controls_Manager::TEXT,
            ]
        );

        $repeater->add_control(
            'sub_title',
            [
                'label' => __( 'Description', 'trevofloors' ),
                'type' => Controls_Manager::TEXTAREA,
                'default' => __( 'Short Description', 'trevofloors' ),
            ]
        );

        $repeater->add_control(
            'button_text',
            [
                'label' => __( 'Button Text', 'trevofloors' ),
                'type' => Controls_Manager::TEXT,
                'default' => __( 'Find out more', 'trevofloors' ),
            ]
        );

        $repeater->add_control(
            'button_link',
            [
                'label' => __( 'Button Link', 'trevofloors' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => __( 'https://your-link.com', 'trevofloors' ),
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
        <div class="trevofloors-slider-section">
            <div class="trevo-slick-slider-wrapper">
                <div class="trevo-slick-slider">
                    <?php foreach ( $settings['slides'] as $index => $slide ) : ?>
                        <div class="slide-item">
                            <div class="slider-content-section">
                                <h2 class="slider-title"><?php echo esc_html__( $slide['slider_title'], 'trevofloors' ); ?></h2>
                                <p><?php echo esc_html__( $slide['sub_title'], 'trevofloors' ); ?></p>
                                <div class="slider-button">
                                    <?php if ( ! empty( $slide['button_link']['url'] ) ) : ?>
                                        <a href="<?php echo esc_url( $slide['button_link']['url'] ); ?>" class="btn elementor-button">
                                            <?php echo esc_html__( $slide['button_text'] ); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                
                            </div>
                            <div class="slider-image-section">
                                <img src="<?php echo esc_url( $slide['slider_image']['url'] ); ?>">
                            </div>
                        </div>
                        
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="trevo-slider-controls">
                <div class="strevo-control-wrapper">
                    <div class="custom-prev trevo-prev">
                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="8" viewBox="0 0 6 8" fill="none">
                            <path d="M4.96484 7.53564L1.42931 4.00011L4.96484 0.464577" stroke="#183254" stroke-width="1.3" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="custom-next trevo-next">
                        <svg xmlns="http://www.w3.org/2000/svg" width="6" height="8" viewBox="0 0 6 8" fill="none">
                            <path d="M1.03516 7.53564L4.57069 4.00011L1.03516 0.464577" stroke="#183254" stroke-width="1.3" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <?php
    }
}
