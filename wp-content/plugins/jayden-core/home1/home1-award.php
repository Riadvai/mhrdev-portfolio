<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home1_Award_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_awards';
    }

    public function get_title() {
        return __( 'Home One Awards', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-trophy';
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
            'main_title',
            [
                'label' => __( 'Main Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'My Awards', 'jayden-core' ),
            ]
        );

        // Repeater for Award Items
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'award_number',
            [
                'label' => __( 'Award Number', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1,
                'min' => 1,
            ]
        );

        $repeater->add_control(
            'award_title',
            [
                'label' => __( 'Award Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Awards Site of the Day - Hubfolio', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'award_date',
            [
                'label' => __( 'Award Date', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( '3/8/2024', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'awards',
            [
                'label' => __( 'Awards List', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'award_number' => 1,
                        'award_title' => __( 'Awards Site of the Day - Hubfolio', 'jayden-core' ),
                        'award_date' => __( '3/8/2024', 'jayden-core' ),
                    ],
                    [
                        'award_number' => 2,
                        'award_title' => __( 'Dribbble - Top Dependent Designer of the year', 'jayden-core' ),
                        'award_date' => __( '3/8/2024', 'jayden-core' ),
                    ],
                    [
                        'award_number' => 3,
                        'award_title' => __( 'CSS Web Design Awards - Site of the Month', 'jayden-core' ),
                        'award_date' => __( '3/8/2024', 'jayden-core' ),
                    ],
                    [
                        'award_number' => 4,
                        'award_title' => __( 'Top 10 Behance Designer 2024', 'jayden-core' ),
                        'award_date' => __( '3/8/2024', 'jayden-core' ),
                    ],
                ],
                'title_field' => '{{{ award_title }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="spaced-widget-section section-awards" id="awards">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <div class="text-display-2 fw-medium heading split-text effect-right">
                            <?php echo esc_html( $settings['main_title'] ); ?>
                        </div>
                        <div class="list-awards">
                            <?php if ( ! empty( $settings['awards'] ) ) : ?>
                                <?php foreach ( $settings['awards'] as $award ) : ?>
                                    <div class="award-item scrolling-effect effectLeft">
                                        <h6 class="number fw-medium"><?php echo esc_html( $award['award_number'] ); ?></h6>
                                        <h6 class="title fw-medium"><?php echo esc_html( $award['award_title'] ); ?></h6>
                                        <div class="time text-body-1"><?php echo esc_html( $award['award_date'] ); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
