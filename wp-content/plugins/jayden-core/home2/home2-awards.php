<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home2_Awards_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_awards';
    }

    public function get_title() {
        return __( 'Home Two Awards', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-trophy';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        // Content Section
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Awards', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'main_description',
            [
                'label' => __( 'Main Description', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'My awards represent our ongoing pursuit of quality and innovation. Each accolade reflects our team\'s expertise', 'jayden-core' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'award_image',
            [
                'label' => __( 'Award Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/partners/partner-8.svg',
                ],
            ]
        );

        $repeater->add_control(
            'award_text',
            [
                'label' => __( 'Award Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'SOTD <br> E-commerce', 'jayden-core' ),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'awards_list',
            [
                'label' => __( 'Awards List', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'award_image' => [
                            'url' => get_template_directory_uri() . '/images/partners/partner-8.svg',
                        ],
                        'award_text' => 'SOTD <br> E-commerce',
                    ],
                    [
                        'award_image' => [
                            'url' => get_template_directory_uri() . '/images/partners/partner-9.svg',
                        ],
                        'award_text' => 'Site of the Days',
                    ],
                    [
                        'award_image' => [
                            'url' => get_template_directory_uri() . '/images/partners/partner-10.svg',
                        ],
                        'award_text' => 'Independent of <br> the 2024',
                    ],
                ],
                'title_field' => '{{{ award_text }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="section-has-dot section-partners v3 spaced-widget-section-home2" id="partners">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="text-body-2 dot-before subtitle">
                                <?php echo esc_html( $settings['subtitle'] ); ?>
                            </div>
                            <h4 class="desc text-color-change text-tab">
                                <span></span>
                                <?php echo esc_html( $settings['main_description'] ); ?>
                            </h4>
                            <div class="swiper slider-partners2 swiper-auto">
                                <div class="swiper-wrapper">
                                    <?php foreach ( $settings['awards_list'] as $item ) : ?>
                                        <div class="swiper-slide">
                                            <div class="partners-item type-lg">
                                                <?php if ( ! empty( $item['award_image']['url'] ) ) : ?>
                                                    <img src="<?php echo esc_url( $item['award_image']['url'] ); ?>" alt="">
                                                <?php endif; ?>
                                                <div class="text-body-2 text">
                                                    <?php echo wp_kses_post( $item['award_text'] ); ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
