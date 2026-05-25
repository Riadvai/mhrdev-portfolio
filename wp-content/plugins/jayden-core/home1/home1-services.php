<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home1_Services_Accordion_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_services_accordion';
    }

    public function get_title() {
        return __( 'Home One Services (Accordion)', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-accordion';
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
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'My Services',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'service_icon',
            [
                'label' => __( 'Service Icon (class)', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'icon-pen-nib-solid',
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
            'service_items',
            [
                'label' => __( 'Service Details', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => "Typography & Color Systems\nLogo Design\nBrand Guidelines",
            ]
        );

        $this->add_control(
            'services',
            [
                'label' => __( 'Services Accordion', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'service_icon' => 'icon-pen-nib-solid',
                        'service_title' => 'Graphic Design',
                        'service_items' => "Typography & Color Systems\nLogo Design\nBrand Guidelines"
                    ],
                    [
                        'service_icon' => 'icon-ribbon-solid',
                        'service_title' => 'UI/UX Design',
                        'service_items' => "Iconography\nImagery & Photography Style\nGrid & Layout Systems"
                    ],
                    [
                        'service_icon' => 'icon-crop-alt-solid',
                        'service_title' => 'Webflow Dev',
                        'service_items' => "UI Components Library\nMotion & Animation Guidelines\nDesign Tokens"
                    ],
                    [
                        'service_icon' => 'icon-chess-knight-solid',
                        'service_title' => 'Framer Dev',
                        'service_items' => "Social Media Guidelines\nBrand Architecture\nPrint Assets"
                    ]
                ],
                'title_field' => '{{{ service_title }}}',
            ]
        );

        $this->add_control(
            'availability_text',
            [
                'label' => __( 'Availability Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Available to',
            ]
        );

        $this->add_control(
            'availability_location',
            [
                'label' => __( 'Availability Location', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Worldwide',
            ]
        );

        $this->add_control(
            'contact_text',
            [
                'label' => __( 'Contact Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Contact me',
            ]
        );

        $this->add_control(
            'contact_link',
            [
                'label' => __( 'Contact Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => '#contact' ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="spaced-widget-section section-services" id="services">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <div class="section-services-inner">
                            <div class="text-body-2 dot-before subtitle"><?php echo esc_html( $settings['sub_title'] ); ?></div>
                            <div class="services-wrap accordion-wrap" id="accordion-services">
                                <?php foreach ( $settings['services'] as $index => $service ) :
                                    $collapsed = $index === 0 ? '' : 'collapsed';
                                    $show = $index === 0 ? 'show' : '';
                                    $item_id = 'collapse-services-' . ($index + 1);
                                    ?>
                                    <div class="item <?php echo $collapsed ? 'collapsed' : 'active'; ?> accordion-item" data-bs-toggle="collapse" role="button"
                                        data-bs-target="#<?php echo esc_attr( $item_id ); ?>" aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $item_id ); ?>">
                                        <div class="heading accordion-head">
                                            <div class="icon">
                                                <i class="<?php echo esc_attr( $service['service_icon'] ); ?>"></i>
                                            </div>
                                            <div class="text-display-2 title fw-medium">
                                                <div class="split-text effect-right"><?php echo esc_html( $service['service_title'] ); ?></div>
                                                <span class="text-body-1">(<?php echo sprintf('%02d', $index + 1); ?>)</span>
                                            </div>
                                        </div>
                                        <div id="<?php echo esc_attr( $item_id ); ?>" class="accordion-collapse collapse <?php echo esc_attr( $show ); ?>" data-bs-parent="#accordion-services">
                                            <div class="list-text">
                                                <?php foreach ( explode("\n", $service['service_items']) as $line ) : ?>
                                                    <div class="text sub-heading"><?php echo esc_html( trim($line) ); ?></div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="more-infor">
                                <div class="worldwide text-body-2">
                                    <i class="icon icon-global"></i>
                                    <?php echo esc_html( $settings['availability_text'] ); ?> <span><?php echo esc_html( $settings['availability_location'] ); ?></span>
                                </div>
                                <a class="text-body-1 link" href="<?php echo esc_url( $settings['contact_link']['url'] ); ?>">
                                    <?php echo esc_html( $settings['contact_text'] ); ?> <i class="icon icon-arrow-top-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="box-gradient1 img_bg-2 img_bg-3"></div>
        <?php
    }
}
