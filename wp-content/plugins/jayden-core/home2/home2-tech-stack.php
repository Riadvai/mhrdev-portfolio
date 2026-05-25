<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_Tech_Stack_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_tech_stack';
    }

    public function get_title() {
        return __( 'Home Two Tech Stack', 'jayden-core' );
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
                'label' => __( 'Tech Stack Content', 'jayden-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label' => __( 'Section Title', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => 'Tech Stack',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'stack_title',
            [
                'label' => __( 'Tool Name', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Figma',
            ]
        );

        $repeater->add_control(
            'stack_image',
            [
                'label' => __( 'Tool Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/section/figma.png',
                ],
            ]
        );

        $repeater->add_control(
            'stack_description',
            [
                'label' => __( 'Description', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Leading collaborative design tool',
            ]
        );

        $this->add_control(
            'tech_stack_items',
            [
                'label' => __( 'Tech Stack Items', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::REPEATER,
                'fields'=> $repeater->get_controls(),
                'title_field' => '{{{ stack_title }}}',
                'default' => [
                    [
                        'stack_title' => 'Figma',
                        'stack_image' => [
                            'url' => get_template_directory_uri() . '/images/section/figma.png',
                        ],
                        'stack_description' => 'Leading collaborative design tool',
                    ],
                    [
                        'stack_title' => 'Loom',
                        'stack_image' => [
                            'url' => get_template_directory_uri() . '/images/section/loom.png',
                        ],
                        'stack_description' => 'Leading collaborative design tool',
                    ],
                    [
                        'stack_title' => 'Framer',
                        'stack_image' => [
                            'url' => get_template_directory_uri() . '/images/section/framer.png',
                        ],
                        'stack_description' => 'Leading collaborative design tool',
                    ],
                    [
                        'stack_title' => 'Slack',
                        'stack_image' => [
                            'url' => get_template_directory_uri() . '/images/section/slack.png',
                        ],
                        'stack_description' => 'Leading collaborative design tool',
                    ],
                    [
                        'stack_title' => 'Monday',
                        'stack_image' => [
                            'url' => get_template_directory_uri() . '/images/section/monday.png',
                        ],
                        'stack_description' => 'Leading collaborative design tool',
                    ],
                ]
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="section-has-dot section-tech-stack v2 spaced-widget-section-home2">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="text-display-2 fw-medium heading split-text effect-right text-center">
                                <?php echo esc_html( $settings['section_title'] ); ?>
                            </div>

                            <div class="swiper slider-tech-stack1 style-1">
                                <div class="swiper-wrapper">
                                    <?php foreach ( $settings['tech_stack_items'] as $item ) : ?>
                                        <div class="swiper-slide">
                                            <div class="tech-stack-item">
                                                <h3 class="fw-medium title"><?php echo esc_html( $item['stack_title'] ); ?></h3>
                                                <div class="image">
                                                    <img src="<?php echo esc_url( $item['stack_image']['url'] ); ?>" alt="">
                                                </div>
                                                <div class="text-body-1"><?php echo esc_html( $item['stack_description'] ); ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="swiper-pagination pagination-tech-stack1"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
