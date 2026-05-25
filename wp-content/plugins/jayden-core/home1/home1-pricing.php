<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home1_Pricing_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_pricing';
    }

    public function get_title() {
        return __( 'Home One Pricing', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-price-table';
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
                'default' => __( 'My Pricing', 'jayden-core' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'plan_title',
            [
                'label' => __( 'Plan Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Standard Plan', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'plan_subtext',
            [
                'label' => __( 'Plan Subtext', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Have design ready to build? Or small budget?', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'plan_price',
            [
                'label' => __( 'Plan Price', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '$49',
            ]
        );

        $repeater->add_control(
            'plan_price_unit',
            [
                'label' => __( 'Price Unit', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( '/ hours', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'plan_features',
            [
                'label' => __( 'Features', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => implode( "\n", [
                    'Need your wireframe',
                    'Design with Figma, Framer',
                    'Implement with Webflow, React, WordPress, Laravel/PHP',
                    'Remote/Online',
                    'Work in business days, no weekend.',
                    'Support 6 months'
                ]),
                'description' => __( 'Add one feature per line.', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'plan_button_text',
            [
                'label' => __( 'Button Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Get Started', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'plan_button_url',
            [
                'label' => __( 'Button URL', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#contact',
                ],
            ]
        );

        $this->add_control(
            'pricing_tabs',
            [
                'label' => __( 'Pricing Plans', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'plan_title' => 'Standard Plan',
                        'plan_price' => '$49',
                        'plan_price_unit' => '/ hours',
                    ],
                    [
                        'plan_title' => 'Premium Plan',
                        'plan_price' => '$99',
                        'plan_price_unit' => '/ hours',
                        'plan_features' => implode( "\n", [
                            'Need your wireframe',
                            'Design with Figma, Framer',
                            'Implement with Webflow, React, WordPress, Laravel/PHP',
                            'Remote/Online',
                            'Work in business days, no weekend.',
                            'Support 12 months'
                        ]),
                    ]
                ],
                'title_field' => '{{{ plan_title }}}',
            ]
        );

        $this->add_control(
            'custom_quote_text',
            [
                'label' => __( 'Custom Quote Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Custom Quote', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'custom_quote_link',
            [
                'label' => __( 'Custom Quote Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#contact',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>

        <section class="spaced-widget-section section-pricing" id="pricing">
            <div class="tf-container wg-tabs">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <div class="heading">
                            <div class="text-display-2 fw-medium title split-text effect-right">
                                <?php echo esc_html( $settings['main_title'] ); ?>
                            </div>
                            <div class="menu-tab style-1">
                                <?php foreach ( $settings['pricing_tabs'] as $index => $tab ) : ?>
                                    <div class="item sub-heading<?php echo $index === 0 ? ' active' : ''; ?>">
                                        <?php echo esc_html( $tab['plan_title'] ); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="widget-content-tab">
                            <?php foreach ( $settings['pricing_tabs'] as $index => $tab ) : ?>
                                <div class="widget-content-inner<?php echo $index === 0 ? ' active' : ''; ?>">
                                    <div class="pricing-item wow fadeInUp">
                                        <div class="top">
                                            <h6 class="dot-before fw-medium title"><?php echo esc_html( $tab['plan_title'] ); ?></h6>
                                            <div class="text-body-1 fw-medium text"><?php echo esc_html( $tab['plan_subtext'] ); ?></div>
                                            <div class="price">
                                                <div class="text-display-2 fw-medium number"><?php echo esc_html( $tab['plan_price'] ); ?></div>
                                                <span><?php echo esc_html( $tab['plan_price_unit'] ); ?></span>
                                            </div>
                                        </div>
                                        <div class="list-desc">
                                            <?php
                                            $features = explode( "\n", $tab['plan_features'] );
                                            foreach ( $features as $feature ) :
                                                if ( ! empty( trim( $feature ) ) ) :
                                            ?>
                                                <div class="desc text-body-1"><?php echo esc_html( $feature ); ?></div>
                                            <?php
                                                endif;
                                            endforeach;
                                            ?>
                                        </div>
                                        <?php if ( ! empty( $tab['plan_button_text'] ) && ! empty( $tab['plan_button_url']['url'] ) ) : ?>
                                            <div class="bot-btn">
                                                <a href="<?php echo esc_url( $tab['plan_button_url']['url'] ); ?>" class="text-body-2 fw-medium">
                                                    <?php echo esc_html( $tab['plan_button_text'] ); ?>
                                                    <i class="icon icon-arrow-top-right"></i>
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if ( ! empty( $settings['custom_quote_text'] ) && ! empty( $settings['custom_quote_link']['url'] ) ) : ?>
                            <a href="<?php echo esc_url( $settings['custom_quote_link']['url'] ); ?>" class="custom-quote fw-medium h3 wow fadeInUp" data-wow-delay="0.1s">
                                <?php echo esc_html( $settings['custom_quote_text'] ); ?>
                                <i class="icon icon-arrow-top-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <?php
    }
}
