<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_Experience_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_experience';
    }

    public function get_title() {
        return __( 'Home Two Experience', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-posts-group';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        // === Content Tab === //
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Experiences',
            ]
        );

        $this->add_control(
            'main_description',
            [
                'label' => __( 'Main Description', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Dylan offers more than just a place to live it’s a space designed to reflect your unique style inspiration',
            ]
        );

        // Experience Items Repeater
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'company_name',
            [
                'label' => __( 'Company Name', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Drake',
            ]
        );

        $repeater->add_control(
            'job_title',
            [
                'label' => __( 'Job Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Product Designer',
            ]
        );

        $repeater->add_control(
            'timeline',
            [
                'label' => __( 'Timeline', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '2023 - Present',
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
                        'timeline' => '2023 - Present',
                    ],
                    [
                        'company_name' => 'Minus',
                        'job_title' => 'Product Designer',
                        'timeline' => '2022 - 2023',
                    ],
                    [
                        'company_name' => 'Avox Studio',
                        'job_title' => 'Product Designer',
                        'timeline' => '2022 - 2023',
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
        <section class="section-has-dot section-experiences v2 spaced-widget-section-home2" id="experience">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="text-body-2 dot-before subtitle">
                                <?php echo esc_html( $settings['sub_title'] ); ?>
                            </div>
                            <h4 class="desc text-color-change text-tab">
                                <span></span> <?php echo esc_html( $settings['main_description'] ); ?>
                            </h4>

                            <?php if ( ! empty( $settings['experience_items'] ) ) : ?>
                                <div class="experiences-wrap">
                                    <?php foreach ( $settings['experience_items'] as $item ) : ?>
                                        <div class="item scrolling-effect effectLeft">
                                            <div class="sub-heading text"><?php echo esc_html( $item['company_name'] ); ?></div>
                                            <div class="job-title">
                                                <h6 class="title"><?php echo esc_html( $item['job_title'] ); ?></h6>
                                                <div class="text-body-2 time-line type-tags"><?php echo esc_html( $item['timeline'] ); ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
