<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_Partners_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_partners';
    }

    public function get_title() {
        return __( 'Home Two Partners', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-logo';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Partner Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Subtitle
        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => 'Work with <span class="fw-medium text-white">60+ brands</span> worldwide',
                'description' => __( 'Supports basic HTML tags like <span>', 'jayden-core' ),
            ]
        );

        // Partner Logos
        $this->add_control(
            'partner_logos',
            [
                'label' => __( 'Partner Logos', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::GALLERY,
                'default' => [
                    [ 'url' => get_template_directory_uri() . '/images/partners/partner-1.png' ],
                    [ 'url' => get_template_directory_uri() . '/images/partners/partner-2.png' ],
                    [ 'url' => get_template_directory_uri() . '/images/partners/partner-3.png' ],
                    [ 'url' => get_template_directory_uri() . '/images/partners/partner-4.png' ],
                    [ 'url' => get_template_directory_uri() . '/images/partners/partner-5.png' ],
                    [ 'url' => get_template_directory_uri() . '/images/partners/partner-6.png' ],
                    [ 'url' => get_template_directory_uri() . '/images/partners/partner-7.png' ],
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="section-has-dot section-partners v2 spaced-widget-section-home2">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="text-body-2 dot-before subtitle fw-medium style-center">
                                <?php echo wp_kses_post( $settings['sub_title'] ); ?>
                            </div>
                            <div class="swiper slider-partners swiper-auto swiper-overplay">
                                <div class="swiper-wrapper">
                                    <?php foreach ( $settings['partner_logos'] as $logo ) : ?>
                                        <div class="swiper-slide">
                                            <img class="lazyload"
                                                 src="<?php echo esc_url( $logo['url'] ); ?>"
                                                 data-src="<?php echo esc_url( $logo['url'] ); ?>"
                                                 alt="">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
