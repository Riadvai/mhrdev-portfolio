<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_Selected_Works_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_selected_works';
    }

    public function get_title() {
        return __( 'Home Two Selected Works', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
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
            'banner_text',
            [
                'label' => __( 'Scrolling Banner Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Selected Work',
            ]
        );

        $this->add_control(
            'banner_text_repeat',
            [
                'label' => __( 'Number of Repeats', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 6,
                'min' => 1,
                'max' => 20,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'work_image',
            [
                'label' => __( 'Work Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/section/works-4.jpg',
                ],
            ]
        );

        $repeater->add_control(
            'work_category',
            [
                'label' => __( 'Category', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Website Design',
            ]
        );

        $repeater->add_control(
            'work_title',
            [
                'label' => __( 'Work Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Helve Tica Website Redesign',
            ]
        );

        $repeater->add_control(
            'work_link',
            [
                'label' => __( 'Work Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => '#' ],
            ]
        );

        $repeater->add_control(
            'work_date',
            [
                'label' => __( 'Work Date', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'May 2024',
            ]
        );

        $this->add_control(
            'work_items',
            [
                'label' => __( 'Work Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'work_image' => [
                            'url' => get_template_directory_uri() . '/images/section/works-4.jpg',
                        ],
                        'work_category' => 'Website Design',
                        'work_title'    => 'Helve Tica Website Redesign',
                        'work_link'     => [ 'url' => '#' ],
                        'work_date'     => 'May 2024',
                    ],
                    [
                        'work_image' => [
                            'url' => get_template_directory_uri() . '/images/section/works-5.jpg',
                        ],
                        'work_category' => 'Mobile App Design',
                        'work_title'    => 'X-direct Mobile',
                        'work_link'     => [ 'url' => '#' ],
                        'work_date'     => 'May 2024',
                    ],
                    [
                        'work_image' => [
                            'url' => get_template_directory_uri() . '/images/section/works-6.jpg',
                        ],
                        'work_category' => 'Website Design',
                        'work_title'    => 'UIXDR Agency Website',
                        'work_link'     => [ 'url' => '#' ],
                        'work_date'     => 'May 2024',
                    ],
                ],
                'title_field' => '{{{ work_title }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="section-has-dot section-selected-works spaced-widget-section-home2" id="works">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <?php if(!empty($settings['banner_text_repeat'])): ?>

                            <div class="banner-slider">
                                <div class="text-container scroll-banners effect-right">
                                    <?php for ( $i = 0; $i < intval( $settings['banner_text_repeat'] ); $i++ ) : ?>
                                        <span class="banner-text text-display-2 fw-medium">
                                            <?php echo esc_html( $settings['banner_text'] ); ?>
                                        </span>
                                        <span class="banner-img"><span class="dot-circle"></span></span>
                                    <?php endfor; ?>
                                </div>
                            </div>
    <?php endif; ?>
                            <div class="works-wrap style-1">
                                <?php foreach ( $settings['work_items'] as $item ) : ?>
                                    <div class="works-item scrolling-effect effectLeft">
                                        <a class="image" href="<?php echo esc_url( $item['work_image']['url'] ); ?>" data-lightbox="example-1">
                                            <img class="lazyload" src="<?php echo esc_url( $item['work_image']['url'] ); ?>" data-src="<?php echo esc_url( $item['work_image']['url'] ); ?>" alt="">
                                        </a>
                                        <div class="content">
                                            <div class="infor">
                                                <div class="sub-heading sub"><?php echo esc_html( $item['work_category'] ); ?></div>
                                                <h3 class="title">
                                                    <a href="<?php echo esc_url( $item['work_link']['url'] ); ?>">
                                                        <?php echo esc_html( $item['work_title'] ); ?>
                                                    </a>
                                                </h3>
                                                <?php if(!empty($item['work_date'])): ?>
                                                <a href="<?php echo esc_url( $item['work_link']['url'] ); ?>" class="link date text-body-2 type-tags">
                                                    <?php echo esc_html( $item['work_date'] ); ?>
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                            <a href="<?php echo esc_url( $item['work_link']['url'] ); ?>" class="btn-links">
                                                <i class="icon icon-arrow-top-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <div class="box-gradient1 img_bg-1"></div>
        <?php
    }
}
