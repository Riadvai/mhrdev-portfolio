<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home1_Footer_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_footer';
    }

    public function get_title() {
        return __( 'Home One Footer', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-footer';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {
        // Content Tab
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'signature_image',
            [
                'label' => __( 'Signature Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/section/signature-1.png',
                ],
            ]
        );

        $this->add_control(
            'cta_link',
            [
                'label' => __( 'CTA Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#contact',
                ],
            ]
        );

        $this->add_control(
            'marquee_text',
            [
                'label' => __( 'Marquee Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Book A Call', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'marquee_repeat_count',
            [
                'label' => __( 'Number of Repeats', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 20,
                'default' => 6,
            ]
        );

        $this->add_control(
            'background_map_image',
            [
                'label' => __( 'Background Map Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/section/img-bg-2.png',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $marquee_text = esc_html( $settings['marquee_text'] );
        $repeat_count = intval( $settings['marquee_repeat_count'] );

        ?>
       
        <div class="tf-footer style-1">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <a href="<?php echo esc_url( $settings['cta_link']['url'] ); ?>" class="cta">
                            <?php if ( ! empty( $settings['signature_image']['url'] ) ) : ?>
                                <img class="lazyload signature" src="<?php echo esc_url( $settings['signature_image']['url'] ); ?>" alt="">
                            <?php endif; ?>
                            <div class="infiniteslide_wrap cta-infiniteslide style-1">
                                <div class="infiniteslide">
                                    <?php for ( $i = 0; $i < $repeat_count; $i++ ) : ?>
                                        <div class="marquee-child-item">
                                            <div class="text-display-2"><?php echo $marquee_text; ?></div>
                                        </div>
                                        <div class="marquee-child-item">
                                            <div class="dot"></div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <?php if ( ! empty( $settings['background_map_image']['url'] ) ) : ?>
                <img src="<?php echo esc_url( $settings['background_map_image']['url'] ); ?>" alt="" class="map">
            <?php endif; ?>
            <div class="box-gradient2"></div>
        </div>
        <?php
    }
}
