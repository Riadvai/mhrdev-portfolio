<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home1_Tech_Stack_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_tech_stack';
    }

    public function get_title() {
        return __( 'Home One Tech Stack', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-slider-full-screen';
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
            'main_title',
            [
                'label' => __( 'Main Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Tech Stack', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'tech_speed',
            [
                'label' => __( 'Slider Speed (ms)', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1000,
            ]
        );

        $this->add_control(
            'tech_delay',
            [
                'label' => __( 'Autoplay Delay (ms)', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1000,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'tech_title',
            [
                'label' => __( 'Tech Name', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Figma',
            ]
        );

        $repeater->add_control(
            'tech_image',
            [
                'label' => __( 'Tech Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/section/figma.png',
                ],
            ]
        );

        $repeater->add_control(
            'tech_description',
            [
                'label' => __( 'Description', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Leading collaborative design <br> tool',
            ]
        );

        $this->add_control(
            'tech_items',
            [
                'label' => __( 'Tech Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'tech_title' => 'Figma',
                        'tech_image' => [ 'url' => get_template_directory_uri() . '/images/section/figma.png' ],
                        'tech_description' => 'Leading collaborative design <br> tool',
                    ],
                    [
                        'tech_title' => 'Loom',
                        'tech_image' => [ 'url' => get_template_directory_uri() . '/images/section/loom.png' ],
                        'tech_description' => 'Leading collaborative design tool',
                    ],
                    [
                        'tech_title' => 'Framer',
                        'tech_image' => [ 'url' => get_template_directory_uri() . '/images/section/framer.png' ],
                        'tech_description' => 'Leading collaborative design tool',
                    ],
                    [
                        'tech_title' => 'Slack',
                        'tech_image' => [ 'url' => get_template_directory_uri() . '/images/section/slack.png' ],
                        'tech_description' => 'Leading collaborative design tool',
                    ],
                    [
                        'tech_title' => 'Monday',
                        'tech_image' => [ 'url' => get_template_directory_uri() . '/images/section/monday.png' ],
                        'tech_description' => 'Leading collaborative design tool',
                    ],
                ],
                'title_field' => '{{{ tech_title }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="spaced-widget-section section-tech-stack">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <div class="text-display-2 fw-medium heading split-text effect-right">
                            <?php echo esc_html( $settings['main_title'] ); ?>
                        </div>

                        <div class="swiper slider-tech-stack"
                             data-speed="<?php echo esc_attr( $settings['tech_speed'] ); ?>"
                             data-delay="<?php echo esc_attr( $settings['tech_delay'] ); ?>">

                            <div class="swiper-wrapper">
                                <?php foreach ( $settings['tech_items'] as $item ) : ?>
                                    <div class="swiper-slide">
                                        <div class="tech-stack-item">
                                            <h3 class="fw-medium title"><?php echo esc_html( $item['tech_title'] ); ?></h3>
                                            <div class="image">
                                                <img src="<?php echo esc_url( $item['tech_image']['url'] ); ?>" alt="<?php echo esc_attr( $item['tech_title'] ); ?>">
                                            </div>
                                            <div class="text-body-1">
                                                <?php echo wp_kses_post( $item['tech_description'] ); ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="swiper-pagination pagination-tech-stack"></div>
                        </div>

                        <script>
                            document.addEventListener("DOMContentLoaded", function () {
                                const el = document.querySelector(".slider-tech-stack");
                                if (!el || !el.swiper) return;
                                el.swiper.params.speed = parseInt(el.dataset.speed) || 1000;
                                el.swiper.params.autoplay.delay = parseInt(el.dataset.delay) || 1000;
                                el.swiper.autoplay.start();
                            });
                        </script>

                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
