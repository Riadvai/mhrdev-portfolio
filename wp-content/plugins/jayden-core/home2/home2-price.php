<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home2_Pricing_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_pricing';
    }

    public function get_title() {
        return __( 'Home Two Pricing', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-price-table';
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
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'section_title',
            [
                'label'   => __( 'Section Title', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'My Pricing', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'tab1_title',
            [
                'label'   => __( 'Tab 1 Title', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Standard', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'tab2_title',
            [
                'label'   => __( 'Tab 2 Title', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Premium', 'jayden-core' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'plan_title',
            [
                'label'   => __( 'Plan Title', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Standard Plan', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'plan_description',
            [
                'label'   => __( 'Short Description', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Have design ready to build? Or small budget?', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'plan_price',
            [
                'label'   => __( 'Price', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '$49',
            ]
        );

        $repeater->add_control(
            'price_unit',
            [
                'label'   => __( 'Price Unit', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => '/ hours',
            ]
        );

        $repeater->add_control(
            'features_list',
            [
                'label'   => __( 'Plan Features (one per line)', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => "Need your wireframe\nDesign with Figma, Framer\nImplement with Webflow, React, WordPress, Laravel/PHP\nRemote/Online\nWork in business days, no weekend.\nSupport 6 months",
            ]
        );

        $repeater->add_control(
            'button_text',
            [
                'label'   => __( 'Button Text', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Get Started', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'button_link',
            [
                'label'   => __( 'Button Link', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#contact',
                ],
            ]
        );

        $this->add_control(
            'pricing_plans',
            [
                'label'   => __( 'Pricing Plans', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'default' => [
                    [
                        'plan_title'       => 'Standard Plan',
                        'plan_price'       => '$49',
                        'price_unit'       => '/ hours',
                        'button_text'      => 'Get Started',
                        'button_link'      => [ 'url' => '#contact' ],
                    ],
                    [
                        'plan_title'       => 'Premium Plan',
                        'plan_price'       => '$99',
                        'price_unit'       => '/ hours',
                        'button_text'      => 'Get Started',
                        'button_link'      => [ 'url' => '#contact' ],
                    ],
                ],
                'title_field' => '{{{ plan_title }}}',
            ]
        );

        $this->add_control(
            'custom_quote_text',
            [
                'label'   => __( 'Custom Quote Text', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Custom Quote', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'custom_quote_link',
            [
                'label'   => __( 'Custom Quote Link', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#contact',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $plans = $settings['pricing_plans'];
        ?>
        <section class="section-has-dot section-pricing v2 spaced-widget-section-home2" id="pricing">
            <span></span>
            <div class="tf-container wg-tabs">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="heading">
                                <div class="text-display-2 fw-medium title split-text effect-right">
                                    <?php echo esc_html( $settings['section_title'] ); ?>
                                </div>
                                <div class="menu-tab style-1">
                                    <div class="item text-body-2 active"><?php echo esc_html( $settings['tab1_title'] ); ?></div>
                                    <div class="item text-body-2"><?php echo esc_html( $settings['tab2_title'] ); ?></div>
                                </div>
                            </div>

                            <div class="widget-content-tab">
                                <?php foreach ( $plans as $index => $plan ) : ?>
                                    <div class="widget-content-inner<?php echo $index === 0 ? ' active' : ''; ?>">
                                        <div class="pricing-item wow fadeInUp">
                                            <div class="top">
                                                <h6 class="dot-before fw-medium title"><?php echo esc_html( $plan['plan_title'] ); ?></h6>
                                                <div class="text-body-1 fw-medium text"><?php echo esc_html( $plan['plan_description'] ); ?></div>
                                                <div class="price">
                                                    <div class="text-display-2 fw-medium number"><?php echo esc_html( $plan['plan_price'] ); ?></div>
                                                    <span><?php echo esc_html( $plan['price_unit'] ); ?></span>
                                                </div>
                                            </div>
                                            <div class="list-desc">
                                                <?php
                                                $features = explode( "\n", $plan['features_list'] );
                                                foreach ( $features as $feature ) :
                                                    if ( ! empty( trim( $feature ) ) ) :
                                                ?>
                                                    <div class="desc text-body-1"><?php echo esc_html( $feature ); ?></div>
                                                <?php
                                                    endif;
                                                endforeach;
                                                ?>
                                            </div>
                                            <div class="bot-btn">
                                                <?php if ( ! empty( $plan['button_text'] ) && ! empty( $plan['button_link']['url'] ) ) : ?>
                                                    <a href="<?php echo esc_url( $plan['button_link']['url'] ); ?>" class="text-body-2 fw-medium">
                                                        <?php echo esc_html( $plan['button_text'] ); ?>
                                                        <i class="icon icon-arrow-top-right"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <?php if ( ! empty( $settings['custom_quote_text'] ) ) : ?>
                                <a href="<?php echo esc_url( $settings['custom_quote_link']['url'] ); ?>" class="custom-quote fw-medium h3 wow fadeInUp" data-wow-delay="0.1s">
                                    <?php echo esc_html( $settings['custom_quote_text'] ); ?>
                                    <i class="icon icon-arrow-top-right"></i>
                                </a>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
