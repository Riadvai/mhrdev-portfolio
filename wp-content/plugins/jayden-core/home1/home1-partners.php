<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home1_Partners_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_partners';
    }

    public function get_title() {
        return __( 'Home One Clients', 'jayden-core' );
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
                'label' => __( 'Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Clients', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => __( 'Main Description', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Haven offers more than just a place to live it’s a space designed to reflect your unique style inspiration', 'jayden-core' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'partner_logo',
            [
                'label' => __( 'Partner Logo', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/partners/logo_zm.svg',
                ],
            ]
        );

        $this->add_control(
            'partner_logos',
            [
                'label' => __( 'Partner Logos', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [ 'partner_logo' => [ 'url' => get_template_directory_uri() . '/images/partners/logo_zm.svg' ] ],
                    [ 'partner_logo' => [ 'url' => get_template_directory_uri() . '/images/partners/Union.svg' ] ],
                    [ 'partner_logo' => [ 'url' => get_template_directory_uri() . '/images/partners/archin.svg' ] ],
                    [ 'partner_logo' => [ 'url' => get_template_directory_uri() . '/images/partners/Symbol.svg' ] ],
                    [ 'partner_logo' => [ 'url' => get_template_directory_uri() . '/images/partners/Github_logo.svg' ] ],
                ],
                'title_field' => '{{{ partner_logo.url }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="spaced-widget-section section-partners" id="partners">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <div class="text-body-2 dot-before subtitle">
                            <?php echo esc_html( $settings['subtitle'] ); ?>
                        </div>
                        <h2 class="desc text-color-change text-tab">
                            <span></span> <?php echo esc_html( $settings['description'] ); ?>
                        </h2>

                        <div class="swiper slider-partners swiper-auto">
                            <div class="swiper-wrapper">
                                <?php foreach ( $settings['partner_logos'] as $logo ) : ?>
                                    <div class="swiper-slide">
                                        <div class="partners-item">
                                            <img src="<?php echo esc_url( $logo['partner_logo']['url'] ); ?>" alt="Partner Logo">
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
