<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_About_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_about';
    }

    public function get_title() {
        return __( 'Home Two About', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-person';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'About Content', 'jayden-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => 'About Me',
            ]
        );

        $this->add_control(
            'main_title',
            [
                'label' => __( 'Main Title', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => 'Behind every great design is an even greater story',
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => __( 'Description', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXTAREA,
                'default' => "Every design has a starting point, and for truly impactful visuals. It's the narrative that guides the creative process, ensuring the final product resonates with meaning and purpose. We believe that understanding the story is paramount.",
            ]
        );

        $this->add_control(
            'instagram_tag',
            [
                'label' => __( 'Instagram Tag', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => '@Jayden.design',
            ]
        );

        $this->add_control(
            'gallery_images',
            [
                'label' => __( 'Gallery Images', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::GALLERY,
                'default' => [
                    [ 'url' => get_template_directory_uri() . '/images/section/playground-1.jpg' ],
                    [ 'url' => get_template_directory_uri() . '/images/section/playground-2.jpg' ],
                    [ 'url' => get_template_directory_uri() . '/images/section/playground-3.jpg' ],
                    [ 'url' => get_template_directory_uri() . '/images/section/playground-4.jpg' ],
                    [ 'url' => get_template_directory_uri() . '/images/section/playground-1.jpg' ],
                    [ 'url' => get_template_directory_uri() . '/images/section/playground-2.jpg' ],
                    [ 'url' => get_template_directory_uri() . '/images/section/playground-3.jpg' ],
                    [ 'url' => get_template_directory_uri() . '/images/section/playground-4.jpg' ],
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <section class="section-has-dot section-about v2 spaced-widget-section-home2" id="about">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="heading">
                                <div class="text-body-2 dot-before subtitle fw-medium">
                                    <?php echo esc_html( $settings['sub_title'] ); ?>
                                </div>
                                <div>
                                    <h2 class="fw-medium title text-color-change">
                                        <?php echo esc_html( $settings['main_title'] ); ?>
                                    </h2>
                                    <div class="text-body-2 text">
                                        <?php echo esc_html( $settings['description'] ); ?>
                                    </div>
                                </div>
                            </div>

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
                                                    <a href="<?php echo esc_url( $image['url'] ); ?>" data-lightbox="example-2">
                                                        <img class="lazyload" src="<?php echo esc_url( $image['url'] ); ?>" data-src="<?php echo esc_url( $image['url'] ); ?>" alt="">
                                                    </a>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div> <!-- /.wrap-section -->
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
