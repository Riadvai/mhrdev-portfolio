<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home1_Testimonial_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_testimonial';
    }

    public function get_title() {
        return __( 'Home One Testimonial', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-testimonial';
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
            'section_subtitle',
            [
                'label' => __( 'Section Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Testimonial',
            ]
        );

        // ⭐ Testimonial Speed
        $this->add_control(
            'testimonial_speed',
            [
                'label' => __( 'Slide Speed (ms)', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1500,
            ]
        );

        // ⭐ Autoplay delay
        $this->add_control(
            'testimonial_delay',
            [
                'label' => __( 'Autoplay Delay (ms)', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 3000,
            ]
        );

        $testimonial_repeater = new \Elementor\Repeater();

        $testimonial_repeater->add_control(
            'testimonial_text',
            [
                'label' => __( 'Testimonial Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => '“ A studio with passionate, professional and full creativity. ”',
            ]
        );

        $this->add_control(
            'testimonials',
            [
                'label' => __( 'Testimonials', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $testimonial_repeater->get_controls(),
                'default' => [
                    [ 'testimonial_text' => '“ A studio with passionate, professional and full creativity. ”' ],
                    [ 'testimonial_text' => '“ Amazing service and great price! ”' ],
                ],
                'title_field' => '{{{ testimonial_text }}}',
            ]
        );

        $customer_repeater = new \Elementor\Repeater();

        $customer_repeater->add_control(
            'customer_image',
            [
                'label' => __( 'Customer Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
            ]
        );

        $customer_repeater->add_control(
            'customer_name',
            [
                'label' => __( 'Customer Name', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'John Doe',
            ]
        );

        $customer_repeater->add_control(
            'customer_info',
            [
                'label' => __( 'Customer Info', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'CEO of Company',
            ]
        );

        $this->add_control(
            'customers',
            [
                'label' => __( 'Customer Info', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $customer_repeater->get_controls(),
                'default' => [],
                'title_field' => '{{{ customer_name }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>

<section class="spaced-widget-section section-testimonial" id="testimonial">
    <div class="tf-container">
        <div class="row">
            <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                <div class="section-testimonial-inner">
                    <div class="text-body-2 dot-before subtitle fw-medium">
                        <?php echo esc_html( $settings['section_subtitle'] ); ?>
                    </div>

                    <div class="testimonial-wrap">
                        <div class="swiper slider-testimonial"
                             data-speed="<?php echo esc_attr( $settings['testimonial_speed'] ); ?>"
                             data-delay="<?php echo esc_attr( $settings['testimonial_delay'] ); ?>">

                            <div class="swiper-wrapper">
                                <?php foreach ( $settings['testimonials'] as $testimonial ) : ?>
                                    <div class="swiper-slide">
                                        <h3 class="fw-medium text">
                                            <?php echo esc_html( $testimonial['testimonial_text'] ); ?>
                                        </h3>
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
                                            <?php if(!empty($customer['customer_image']['url'])): ?>
                                            <div class="image">
                                                <img src="<?php echo esc_url( $customer['customer_image']['url'] ); ?>">
                                            </div>
                                            <?php endif; ?>
                                            <div class="content">
                                                <h6 class="name fw-medium"><?php echo esc_html( $customer['customer_name'] ); ?></h6>
                                                <div class="text-body-2 info"><?php echo esc_html( $customer['customer_info'] ); ?></div>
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
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const el = document.querySelector(".slider-testimonial");
    if (!el || !el.swiper) return;

    let speed = parseInt(el.getAttribute("data-speed")) || 1500;
    let delay = parseInt(el.getAttribute("data-delay")) || 3000;

    el.swiper.params.speed = speed;
    el.swiper.params.autoplay.delay = delay;

    el.swiper.autoplay.start();
});
</script>

<?php
    }
}
