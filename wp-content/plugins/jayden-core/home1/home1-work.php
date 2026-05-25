<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home1_Process_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_process';
    }

    public function get_title() {
        return __( 'Home One Process', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-process';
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
                'default' => __( 'Work Process', 'jayden-core' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'step_number',
            [
                'label' => __( 'Step Number', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Step 1',
            ]
        );

        $repeater->add_control(
            'step_title',
            [
                'label' => __( 'Step Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Review <br> The Brief',
            ]
        );

        $repeater->add_control(
            'step_description',
            [
                'label' => __( 'Step Description', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'I created digital products with ideas use Figma',
            ]
        );

        $repeater->add_control(
            'gradient_icon_class',
            [
                'label' => __( 'Gradient Icon Class', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'gradient-icon gradient-icon-1',
            ]
        );

        $this->add_control(
            'process_steps',
            [
                'label' => __( 'Process Steps', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'step_number' => 'Step 1',
                        'step_title' => 'Review <br> The Brief',
                        'step_description' => 'I created digital products with ideas use Figma',
                        'gradient_icon_class' => 'gradient-icon gradient-icon-1',
                    ],
                    [
                        'step_number' => 'Step 2',
                        'step_title' => 'Sketch the Wireframe',
                        'step_description' => 'I created digital products with ideas use Figma',
                        'gradient_icon_class' => 'gradient-icon gradient-icon-2',
                    ],
                    [
                        'step_number' => 'Step 3',
                        'step_title' => 'Design Progress',
                        'step_description' => 'I created digital products with ideas use Figma',
                        'gradient_icon_class' => 'gradient-icon gradient-icon-3',
                    ],
                    [
                        'step_number' => 'Step 4',
                        'step_title' => 'Product <br> Examination',
                        'step_description' => 'I created digital products with ideas use Figma',
                        'gradient_icon_class' => 'gradient-icon gradient-icon-4',
                    ],
                ],
                'title_field' => '{{{ step_number }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="spaced-widget-section section-process">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <div class="text-display-2 fw-medium heading split-text effect-right">
                            <?php echo esc_html( $settings['main_title'] ); ?>
                        </div>
                        <div class="swiper slider-process swiper-auto">
                            <div class="swiper-wrapper">
                                <?php foreach ( $settings['process_steps'] as $step ) : ?>
                                    <div class="swiper-slide">
                                        <div class="process-item">
                                            <div class="content">
                                                <div class="step text-body-2 fw-medium dot-before type-tags">
                                                    <?php echo esc_html( $step['step_number'] ); ?>
                                                </div>
                                                <div class="wrap">
                                                    <h2 class="fw-medium title">
                                                        <?php echo wp_kses_post( $step['step_title'] ); ?>
                                                    </h2>
                                                    <div class="text-body-2 fw-medium text">
                                                        <?php echo esc_html( $step['step_description'] ); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="image">
                                                <div class="<?php echo esc_attr( $step['gradient_icon_class'] ); ?>"></div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div> <!-- /.swiper -->
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
