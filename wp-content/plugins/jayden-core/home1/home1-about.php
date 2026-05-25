<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home1_About_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_about';
    }

    public function get_title() {
        return __( 'Home One About', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        // === Content Section ===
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
                'default' => __( 'About Me', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'main_title',
            [
                'label' => __( 'Main Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Behind every great design is an even greater story', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => __( 'Description', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( "Every design has a starting point, and for truly impactful visuals. It's the narrative that guides the creative process, ensuring the final product resonates with meaning and purpose. We believe that understanding the story is paramount.", 'jayden-core' ),
            ]
        );

        $this->add_control(
            'instagram_tag',
            [
                'label' => __( 'Instagram Tag', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '@Jayden.design',
            ]
        );
        
        $this->add_control(
    'indicator_enabled',
    [
        'label'        => __( 'Enable Gallery', 'jayden-core' ),
        'type'         => \Elementor\Controls_Manager::SWITCHER,
        'label_on'     => __( 'Yes', 'jayden-core' ),
        'label_off'    => __( 'No', 'jayden-core' ),
        'return_value' => 'yes',
        'default'      => 'yes',
    ]
);

        // === Repeater for Swiper Gallery ===
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'gallery_image',
            [
                'label' => __( 'Gallery Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/section/playground-1.jpg',
                ],
            ]
        );

        $this->add_control(
            'gallery_images',
            [
                'label' => __( 'Gallery Images', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [ 'gallery_image' => [ 'url' => get_template_directory_uri() . '/images/section/playground-1.jpg' ] ],
                    [ 'gallery_image' => [ 'url' => get_template_directory_uri() . '/images/section/playground-2.jpg' ] ],
                    [ 'gallery_image' => [ 'url' => get_template_directory_uri() . '/images/section/playground-3.jpg' ] ],
                    [ 'gallery_image' => [ 'url' => get_template_directory_uri() . '/images/section/playground-4.jpg' ] ],
                    [ 'gallery_image' => [ 'url' => get_template_directory_uri() . '/images/section/playground-1.jpg' ] ],
                    [ 'gallery_image' => [ 'url' => get_template_directory_uri() . '/images/section/playground-2.jpg' ] ],
                    [ 'gallery_image' => [ 'url' => get_template_directory_uri() . '/images/section/playground-3.jpg' ] ],
                    [ 'gallery_image' => [ 'url' => get_template_directory_uri() . '/images/section/playground-4.jpg' ] ],
                ],
                'title_field' => '{{{ gallery_image.url }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="spaced-widget-section section-about" id="about">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <div class="heading">
                            <div class="text-body-2 dot-before subtitle fw-medium">
                                <?php echo esc_html( $settings['sub_title'] ); ?>
                            </div>
                            <div>
                                <h2 class="fw-medium title text-color-change">
                                    <?php echo esc_html( $settings['main_title'] ); ?>
                                </h2>
                                <div class="text-body-2 text">
                                    <?php echo  $settings['description']; ?>
                                </div>
                            </div>
                        </div>
<?php if ( $settings['indicator_enabled'] == 'yes' ): ?>
                        <div class="box-playground">
                            <div class="top">
                                <div class="text-body-1 fw-medium instagram-tag">
                                    <?php echo esc_html( $settings['instagram_tag'] ); ?>
                                </div>
                                <div class="box-nav style-1">
                                    <div class="nav-sw navigation-prev-playground">
                                        <span class="icon icon-angle-left-solid"></span>
                                    </div>
                                    <div class="nav-sw navigation-next-playground">
                                        <span class="icon icon-angle-right-solid"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="wrap-swiper">
                                <div class="swiper slider-playground swiper-auto">
                                    <div class="swiper-wrapper">
                                        <?php foreach ( $settings['gallery_images'] as $image ) : ?>
                                            <div class="swiper-slide">
                                                <a href="<?php echo esc_url( $image['gallery_image']['url'] ); ?>" data-lightbox="example-2">
                                                    <img class="lazyload" src="<?php echo esc_url( $image['gallery_image']['url'] ); ?>" data-src="<?php echo esc_url( $image['gallery_image']['url'] ); ?>" alt="">
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- .box-playground -->
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
