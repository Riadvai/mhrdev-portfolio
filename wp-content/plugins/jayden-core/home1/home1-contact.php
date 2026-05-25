<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home1_Contact_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_contact';
    }

    public function get_title() {
        return __( 'Home One Contact', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-editor-form';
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
            'section_title',
            [
                'label' => __( 'Section Heading', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'Contact For <br> Work', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'form_shortcode',
            [
                'label' => __( 'Contact Form 7 Shortcode', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'placeholder' => __( '[contact-form-7 id="1234"]', 'jayden-core' ),
                'default' => __( '[contact-form-7 id="1234" title="Work Contact Form"]', 'jayden-core' ),
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        ?>
        <section class="section-contact" id="contact">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <div class="section-contact-inner">
                            <h1 class="fw-medium heading">
                                <?php echo wp_kses_post( $settings['section_title'] ); ?>
                            </h1>

                            <div class="form-contact" id="form-contact">
                                <?php
                                if ( ! empty( $settings['form_shortcode'] ) ) {
                                    echo do_shortcode( $settings['form_shortcode'] );
                                } else {
                                    echo '<p>' . esc_html__( 'Please insert a valid Contact Form 7 shortcode.', 'jayden-core' ) . '</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        
        <?php
    }
}
