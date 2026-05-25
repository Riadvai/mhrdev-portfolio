<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home1_Experience_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_experience';
    }

    public function get_title() {
        return __( 'Home One Experience', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-posts-group';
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

        // Subtitle
        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Experiences', 'jayden-core' ),
            ]
        );

        // Main Title
        $this->add_control(
            'main_title',
            [
                'label' => __( 'Main Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'I will offers more than just a place to live it’s a space designed to reflect your unique style inspiration', 'jayden-core' ),
            ]
        );

        // Repeater for Experience Items
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'company_name',
            [
                'label' => __( 'Company Name', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Drake', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'job_title',
            [
                'label' => __( 'Job Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Product Designer', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'time_period',
            [
                'label' => __( 'Time Period', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( '2022 - 2023', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'experience_items',
            [
                'label' => __( 'Experience Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'company_name' => 'Drake',
                        'job_title' => 'Product Designer',
                        'time_period' => '2022 - 2023',
                    ],
                    [
                        'company_name' => 'Minus',
                        'job_title' => 'Product Designer',
                        'time_period' => '2022 - 2023',
                    ],
                    [
                        'company_name' => 'Avox Studio',
                        'job_title' => 'Product Designer',
                        'time_period' => '2022 - 2023',
                    ],
                ],
                'title_field' => '{{{ company_name }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
            <section class="spaced-widget-section section-experiences" id="experience">
                <div class="tf-container">
                    <div class="row">
                        <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                            <div class="text-body-2 dot-before subtitle"><?php echo esc_html( $settings['sub_title'] ); ?></div>
                            <h2 class="desc text-color-change text-tab">
                                <span></span> <?php echo esc_html( $settings['main_title'] ); ?>
                            </h2>
                            <div class="experiences-wrap">
                                <?php foreach ( $settings['experience_items'] as $item ) : ?>
                                    <div class="item scrolling-effect effectLeft">
                                        <div class="sub-heading text"><?php echo esc_html( $item['company_name'] ); ?></div>
                                        <div class="job-title">
                                            <h6 class="title"><?php echo esc_html( $item['job_title'] ); ?></h6>
                                            <div class="text-body-2 time-line type-tags"><?php echo esc_html( $item['time_period'] ); ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
      
        <?php
    }
}
