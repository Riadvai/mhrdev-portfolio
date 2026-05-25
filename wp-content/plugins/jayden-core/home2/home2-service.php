<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_Services_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_services';
    }

    public function get_title() {
        return __( 'Home Two Services', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-tabs';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Services Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Section Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'My Services',
            ]
        );

        $inner_repeater = new \Elementor\Repeater();

        $inner_repeater->add_control(
            'feature_text',
            [
                'label' => __( 'Feature', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Feature Item',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'service_icon_class',
            [
                'label' => __( 'Icon Class', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'icon-pen-nib-solid',
                'description' => 'Enter icon class (e.g., "icon-pen-nib-solid")',
            ]
        );

        $repeater->add_control(
            'service_title',
            [
                'label' => __( 'Service Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Graphic Design',
            ]
        );

        $repeater->add_control(
            'service_index',
            [
                'label' => __( 'Index Number', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '(01)',
            ]
        );

        $repeater->add_control(
            'service_features',
            [
                'label' => __( 'Service Features', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $inner_repeater->get_controls(),
                'title_field' => '{{{ feature_text }}}',
            ]
        );

        $this->add_control(
            'services_items',
            [
                'label' => __( 'Services List', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'service_icon_class' => 'icon-pen-nib-solid',
                        'service_title' => 'Graphic Design',
                        'service_index' => '(01)',
                        'service_features' => [
                            [ 'feature_text' => 'Typography & Color Systems' ],
                            [ 'feature_text' => 'Logo Design' ],
                            [ 'feature_text' => 'Brand Guidelines' ],
                        ],
                    ],
                    [
                        'service_icon_class' => 'icon-ribbon-solid',
                        'service_title' => 'UI/UX Design',
                        'service_index' => '(02)',
                        'service_features' => [
                            [ 'feature_text' => 'Iconography' ],
                            [ 'feature_text' => 'Imagery & Photography Style' ],
                            [ 'feature_text' => 'Grid & Layout Systems' ],
                        ],
                    ],
                    [
                        'service_icon_class' => 'icon-crop-alt-solid',
                        'service_title' => 'Webflow Dev',
                        'service_index' => '(03)',
                        'service_features' => [
                            [ 'feature_text' => 'UI Components Library' ],
                            [ 'feature_text' => 'Motion & Animation Guidelines' ],
                            [ 'feature_text' => 'Design Tokens' ],
                        ],
                    ],
                    [
                        'service_icon_class' => 'icon-chess-knight-solid',
                        'service_title' => 'Framer Dev',
                        'service_index' => '(04)',
                        'service_features' => [
                            [ 'feature_text' => 'Social Media Guidelines' ],
                            [ 'feature_text' => 'Brand Architecture' ],
                            [ 'feature_text' => 'Print Assets' ],
                        ],
                    ],
                ],
                'title_field' => '{{{ service_title }}}',
            ]
        );

        $this->add_control(
            'worldwide_text',
            [
                'label' => __( 'Worldwide Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Available to <span>Worldwide</span>',
            ]
        );

        $this->add_control(
            'worldwide_icon_class',
            [
                'label' => __( 'Worldwide Icon Class', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'icon icon-global',
            ]
        );

        $this->add_control(
            'contact_text',
            [
                'label' => __( 'Contact Link Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Contact me',
            ]
        );

        $this->add_control(
            'contact_link',
            [
                'label' => __( 'Contact Link URL', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => '#contact' ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="section-has-dot section-services spaced-widget-section-home2" id="services">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="section-services-inner">
                                <div class="text-body-2 dot-before subtitle"><?php echo esc_html( $settings['sub_title'] ); ?></div>
                                <div class="services-wrap accordion-wrap" id="accordion-services">
                                    <?php foreach ( $settings['services_items'] as $index => $item ) :
                                        $collapse_id = 'collapse-services-' . ( $index + 1 );
                                        $is_active = $index === 0 ? 'show' : '';
                                        $collapsed_class = $index === 0 ? 'active' : 'collapsed';
                                        ?>
                                        <div class="item <?php echo esc_attr( $collapsed_class ); ?> accordion-item"
                                             data-bs-toggle="collapse" role="button"
                                             data-bs-target="#<?php echo esc_attr( $collapse_id ); ?>"
                                             aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                                             aria-controls="<?php echo esc_attr( $collapse_id ); ?>">
                                            <div class="heading accordion-head">
                                                <div class="icon">
                                                    <i class="<?php echo esc_attr( $item['service_icon_class'] ); ?>"></i>
                                                </div>
                                                <div class="text-display-2 title fw-medium">
                                                    <div class="split-text effect-right"><?php echo esc_html( $item['service_title'] ); ?></div>
                                                    <span class="text-body-1"><?php echo esc_html( $item['service_index'] ); ?></span>
                                                </div>
                                            </div>
                                            <div id="<?php echo esc_attr( $collapse_id ); ?>" class="accordion-collapse collapse <?php echo esc_attr( $is_active ); ?>" data-bs-parent="#accordion-services">
                                                <div class="list-text">
                                                    <?php foreach ( $item['service_features'] as $feature ) : ?>
                                                        <div class="text sub-heading"><?php echo esc_html( $feature['feature_text'] ); ?></div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="more-infor">
                                    <div class="worldwide text-body-2">
                                        <i class="<?php echo esc_attr( $settings['worldwide_icon_class'] ); ?>"></i>
                                        <?php echo wp_kses_post( $settings['worldwide_text'] ); ?>
                                    </div>
                                    <a class="text-body-1 link" href="<?php echo esc_url( $settings['contact_link']['url'] ); ?>">
                                        <?php echo esc_html( $settings['contact_text'] ); ?>
                                        <i class="icon icon-arrow-top-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-gradient1 img_bg-2"></div>
        <?php
    }
}