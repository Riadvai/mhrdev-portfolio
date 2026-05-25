<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home1_Selected_Works_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_selected_works';
    }

    public function get_title() {
        return __( 'Home One Selected Works', 'jayden-core' );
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
                'label' => __( 'Selected Works Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Scrolling Banner Repeater
        $repeater_slider = new \Elementor\Repeater();

        $repeater_slider->add_control(
            'slider_text',
            [
                'label' => __( 'Slider Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Selected Work',
            ]
        );

        $this->add_control(
            'slider_items',
            [
                'label' => __( 'Scrolling Banner Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater_slider->get_controls(),
                'default' => [
                    [ 'slider_text' => 'Selected Work' ],
                    [ 'slider_text' => 'Selected Work' ],
                    [ 'slider_text' => 'Selected Work' ],
                    [ 'slider_text' => 'Selected Work' ],
                    [ 'slider_text' => 'Selected Work' ],
                    [ 'slider_text' => 'Selected Work' ],
                ],
                'title_field' => '{{{ slider_text }}}',
            ]
        );

        // Works Repeater
        $repeater_works = new \Elementor\Repeater();

        $repeater_works->add_control(
            'work_image',
            [
                'label' => __( 'Work Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/section/works-1.jpg',
                ],
            ]
        );

        $repeater_works->add_control(
            'work_category',
            [
                'label' => __( 'Category', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Website Design',
            ]
        );

        $repeater_works->add_control(
            'work_title',
            [
                'label' => __( 'Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Helve Tica Website Redesign',
            ]
        );

        $repeater_works->add_control(
            'work_date',
            [
                'label' => __( 'Date', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'May 2024',
            ]
        );

        $repeater_works->add_control(
            'work_link',
            [
                'label' => __( 'Project Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'works_items',
            [
                'label' => __( 'Works Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater_works->get_controls(),
                'default' => [
                    [
                        'work_image' => [
                            'url' => get_template_directory_uri() . '/images/section/works-1.jpg',
                        ],
                        'work_category' => 'Website Design',
                        'work_title' => 'Helve Tica Website Redesign',
                        'work_date' => 'May 2024',
                        'work_link' => [
                            'url' => '#',
                        ],
                    ],
                    [
                        'work_image' => [
                            'url' => get_template_directory_uri() . '/images/section/works-2.jpg',
                        ],
                        'work_category' => 'Mobile App Design',
                        'work_title' => 'X-direct Mobile',
                        'work_date' => 'May 2024',
                        'work_link' => [
                            'url' => '#',
                        ],
                    ],
                    [
                        'work_image' => [
                            'url' => get_template_directory_uri() . '/images/section/works-3.jpg',
                        ],
                        'work_category' => 'Website Design',
                        'work_title' => 'UI/UX Agency Website',
                        'work_date' => 'May 2024',
                        'work_link' => [
                            'url' => '#',
                        ],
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
        <section class="spaced-widget-section section-selected-works" id="works">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
<?php if ( ! empty( $settings['slider_items'][0]['slider_text'] ) ) : ?>
                        <!-- Scrolling Text Banner -->
                        <div class="banner-slider">
                            <div class="text-container scroll-banners effect-right">
                                
    <?php foreach ( $settings['slider_items'] as $item ) : ?>
        <span class="banner-text text-display-2 fw-medium">
            <?php echo esc_html( $item['slider_text'] ); ?>
        </span>
        <span class="banner-img"><span class="dot-circle"></span></span>
    <?php endforeach; ?>


                            </div>
                        </div>
<?php endif; ?>
                        <!-- Works Grid -->
                        <div class="works-wrap">
                            <?php foreach ( $settings['works_items'] as $work ) : ?>
                                <div class="works-item scrolling-effect effectLeft">
                                    <a class="image" href="<?php echo esc_url( $work['work_image']['url'] ); ?>" data-lightbox="example-1">
                                        <img class="lazyload" src="<?php echo esc_url( $work['work_image']['url'] ); ?>" alt="">
                                    </a>
                                    <div class="content">
                                        <div class="infor">
                                            <div class="sub-heading sub"><?php echo esc_html( $work['work_category'] ); ?></div>
                                            <h3 class="title">
                                                <a href="<?php echo esc_url( $work['work_link']['url'] ); ?>"><?php echo esc_html( $work['work_title'] ); ?></a>
                                            </h3>
                                            <?php if(!empty( $work['work_date'])): ?>
                                            <a href="<?php echo esc_url( $work['work_link']['url'] ); ?>" class="link date text-body-2 type-tags"><?php echo esc_html( $work['work_date'] ); ?></a>
                                            <?php endif; ?>
                                        </div>
                                        <?php if(!empty( $work['work_link']['url'])): ?>
                                        <a href="<?php echo esc_url( $work['work_link']['url'] ); ?>" class="btn-links">
                                            <i class="icon icon-arrow-top-right"></i>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <div class="box-gradient1 img_bg-1"></div>
        <?php
    }
}
