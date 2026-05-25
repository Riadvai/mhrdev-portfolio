<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_Testimonial_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_testimonial';
    }

    public function get_title() {
        return __( 'Home Two Testimonial', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-testimonial-carousel';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Testimonial Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Testimonial',
            ]
        );

        // Testimonial Texts
        $repeater_text = new \Elementor\Repeater();

        $repeater_text->add_control(
            'testimonial_text',
            [
                'label' => __( 'Testimonial Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products & affordable. ”',
            ]
        );

        $this->add_control(
            'testimonials',
            [
                'label' => __( 'Testimonials', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater_text->get_controls(),
                'title_field' => '{{{ testimonial_text }}}',
                'default' => [
                    [
                        'testimonial_text' => '“ A studio with passionate, professional and full creativity. Much more than i’m expect. Great services, high quality products & affordable. ”',
                    ],
                    [
                        'testimonial_text' => '“ A little universe of inspiration — where passion meets professionalism and creativity knows no bounds. Exceptional service, stunning products that made me go \'wow\' at first glance, and prices that make you smile! ”',
                    ],
                    [
                        'testimonial_text' => '“ This studio is on another level! Super creative, totally pro, and packed with good vibes. Loved the service, obsessed with the quality — and the prices? Totally worth it! ”',
                    ],
                ],
            ]
        );

        // Customer Info
        $repeater_customer = new \Elementor\Repeater();

        $repeater_customer->add_control(
            'customer_image',
            [
                'label' => __( 'Customer Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/avatar/avatar-2.jpg',
                ],
            ]
        );

        $repeater_customer->add_control(
            'customer_name',
            [
                'label' => __( 'Customer Name', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Lewis Jones',
            ]
        );

        $repeater_customer->add_control(
            'customer_title',
            [
                'label' => __( 'Customer Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Ceo of Avade Inc',
            ]
        );

        $repeater_customer->add_control(
            'customer_link',
            [
                'label' => __( 'Customer Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'customers',
            [
                'label' => __( 'Customers', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater_customer->get_controls(),
                'title_field' => '{{{ customer_name }}}',
                'default' => [
                    [
                        'customer_image' => [
                            'url' => get_template_directory_uri() . '/images/avatar/avatar-2.jpg',
                        ],
                        'customer_name' => 'Lewis Jones',
                        'customer_title' => 'Ceo of Avade Inc',
                        'customer_link' => [ 'url' => '#' ],
                    ],
                    [
                        'customer_image' => [
                            'url' => get_template_directory_uri() . '/images/avatar/avatar-3.jpg',
                        ],
                        'customer_name' => 'jayden',
                        'customer_title' => 'Ceo of Avade Inc',
                        'customer_link' => [ 'url' => '#' ],
                    ],
                    [
                        'customer_image' => [
                            'url' => get_template_directory_uri() . '/images/avatar/avatar-4.jpg',
                        ],
                        'customer_name' => 'Musk',
                        'customer_title' => 'Ceo of Avade Inc',
                        'customer_link' => [ 'url' => '#' ],
                    ],
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="section-has-dot section-testimonial v2 spaced-widget-section-home2" id="testimonial">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="section-testimonial-inner">
                                <div class="text-body-2 dot-before subtitle fw-medium">
                                    <?php echo esc_html( $settings['sub_title'] ); ?>
                                </div>

                                <div class="testimonial-wrap">
                                    <div class="swiper slider-testimonial">
                                        <div class="swiper-wrapper">
                                            <?php foreach ( $settings['testimonials'] as $testimonial ) : ?>
                                                <div class="swiper-slide">
                                                    <h3 class="fw-medium text"><?php echo esc_html( $testimonial['testimonial_text'] ); ?></h3>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <div class="box-nav style-2">
                                            <div class="nav-sw navigation-prev-testimonial">
                                                <span class="icon icon-angle-left-solid"></span>
                                            </div>
                                            <div class="swiper-pagination pagination-testimonial"></div>
                                            <div class="nav-sw navigation-next-testimonial">
                                                <span class="icon icon-angle-right-solid"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="customer-wrap">
                                    <div class="swiper slider-customer">
                                        <div class="swiper-wrapper">
                                            <?php foreach ( $settings['customers'] as $customer ) : ?>
                                                <div class="swiper-slide">
                                                    <div class="customer-info">
                                                        <div class="image">
                                                            <img class="lazyload"
                                                                 src="<?php echo esc_url( $customer['customer_image']['url'] ); ?>"
                                                                 data-src="<?php echo esc_url( $customer['customer_image']['url'] ); ?>"
                                                                 alt="">
                                                        </div>
                                                        <div class="content">
                                                            <h6 class="name fw-medium">
                                                                <a class="link" href="<?php echo esc_url( $customer['customer_link']['url'] ); ?>">
                                                                    <?php echo esc_html( $customer['customer_name'] ); ?>
                                                                </a>
                                                            </h6>
                                                            <div class="text-body-2 info"><?php echo esc_html( $customer['customer_title'] ); ?></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>

                            </div> <!-- /.section-testimonial-inner -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
