<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_Counter_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_counter';
    }

    public function get_title() {
        return __( 'Home Two Counter', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-counter';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        // === Content Tab === //
        $this->start_controls_section(
            'section_content',
            [
                'label' => __( 'Counter Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Counter Items Repeater
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'counter_title',
            [
                'label' => __( 'Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Net Worth Gross', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'counter_number',
            [
                'label' => __( 'Number', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 20,
            ]
        );

        $repeater->add_control(
            'counter_suffix',
            [
                'label' => __( 'Suffix', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'M+',
            ]
        );

        $this->add_control(
            'counter_items',
            [
                'label' => __( 'Counter Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'counter_title' => __( 'Net Worth Gross', 'jayden-core' ),
                        'counter_number' => 20,
                        'counter_suffix' => 'M+',
                    ],
                    [
                        'counter_title' => __( 'Success Rate', 'jayden-core' ),
                        'counter_number' => 98,
                        'counter_suffix' => '%',
                    ],
                ],
                'title_field' => '{{{ counter_title }}}',
            ]
        );

        // Customer Box
        $this->add_control(
            'customer_avatars',
            [
                'label' => __( 'Customer Avatars', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::GALLERY,
                'default' => [
                    [ 'url' => get_template_directory_uri() . '/images/avatar/avatar-3.png' ],
                    [ 'url' => get_template_directory_uri() . '/images/avatar/avatar-4.png' ],
                    [ 'url' => get_template_directory_uri() . '/images/avatar/avatar-5.png' ],
                ],
            ]
        );

        $this->add_control(
            'customer_text',
            [
                'label' => __( 'Customer Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '50+ Customer',
            ]
        );

        $this->add_control(
            'customer_rating',
            [
                'label' => __( 'Star Rating Count', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 5,
                'default' => 5,
            ]
        );

        // Worldwide Info
        $this->add_control(
            'worldwide_text',
            [
                'label' => __( 'Worldwide Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Ready for <span>Global Project</span>',
            ]
        );

        $this->add_control(
            'worldwide_icon',
            [
                'label' => __( 'Worldwide Icon', 'gixus-core' ),
                'type' => \Elementor\Controls_Manager::ICONS,
                'default' => [
                    'value' => 'icon icon-global',
                    'library' => 'fa-solid',
                ],
            ]
        );


        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="section-has-dot section-hero spaced-widget-section-home2">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="indicators">
                                <div class="indicators-wrap">
                                    <?php foreach ( $settings['counter_items'] as $index => $item ) : ?>
                                        <div class="indicators-item wow fadeInUp" data-wow-delay="<?php echo esc_attr( $index * 0.1 ); ?>s">
                                            <div class="text-body-1 dot-before indicators-title">
                                                <?php echo esc_html( $item['counter_title'] ); ?>
                                            </div>
                                            <div class="wg-counter style-1">
                                                <div class="flex align-items-center justify-content-end">
                                                    <div class="odometer text-display-2" data-number="<?php echo esc_attr( $item['counter_number'] ); ?>">
                                                       10
                                                    </div>
                                                    <span class="sub-odo text-display-2">
                                                        <?php echo esc_html( $item['counter_suffix'] ); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="more-infor">
                                    <div class="customer-box">
                                        <div class="image">
                                            <?php
                                            if ( ! empty( $settings['customer_avatars'] ) ) :
                                                foreach ( $settings['customer_avatars'] as $avatar ) :
                                                    echo '<img src="' . esc_url( $avatar['url'] ) . '" alt="">';
                                                endforeach;
                                            endif;
                                            ?>
                                        </div>
                                        <div>
                                            <div class="ratings">
                                                <?php
                                                for ( $i = 0; $i < $settings['customer_rating']; $i++ ) {
                                                    echo '<i class="icon icon-star-solid"></i>';
                                                }
                                                ?>
                                            </div>
                                            <div class="text-body-2 fw-medium text">
                                                <?php echo esc_html( $settings['customer_text'] ); ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="worldwide style-1 text-body-1">
                                        <div class="text">
                                            <?php echo wp_kses_post( $settings['worldwide_text'] ); ?>
                                        </div>
                                        <div class="line"></div>
                                        <i class="<?php echo esc_attr( $settings['worldwide_icon']['value'] ); ?>"></i>

                                    </div>
                                </div>
                            </div> <!-- /.indicators -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
