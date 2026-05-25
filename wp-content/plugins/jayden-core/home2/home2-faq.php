<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home2_FAQ_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_faq';
    }

    public function get_title() {
        return __( 'Home Two FAQs', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-question';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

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
                'default' => __( 'FAQs', 'jayden-core' ),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'question',
            [
                'label'   => __( 'Question', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'What’s the Jayden progress like?', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'answer',
            [
                'label'   => __( 'Answer', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'I specialize in UX/UI design, web development, and branding for individuals <br> and businesses.', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'faqs',
            [
                'label'       => __( 'FAQ Items', 'jayden-core' ),
                'type'        => \Elementor\Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'question' => 'What’s the Jayden progress like?',
                        'answer'   => 'I specialize in UX/UI design, web development, and branding for individuals <br> and businesses.',
                    ],
                    [
                        'question' => 'Design delivery time estimate?',
                        'answer'   => 'I specialize in UX/UI design, web development, and branding for individuals <br> and businesses.',
                    ],
                    [
                        'question' => 'What services do you offer?',
                        'answer'   => 'I specialize in UX/UI design, web development, and branding for individuals <br> and businesses.',
                    ],
                    [
                        'question' => 'What if I don’t like design?',
                        'answer'   => 'I specialize in UX/UI design, web development, and branding for individuals <br> and businesses.',
                    ],
                    [
                        'question' => 'Are there any refund?',
                        'answer'   => 'I specialize in UX/UI design, web development, and branding for individuals <br> and businesses.',
                    ],
                ],
                'title_field' => '{{{ question }}}',
            ]
        );

        $this->add_control(
            'ask_text',
            [
                'label'   => __( 'Ask Me Text', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Do you have any other questions?', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'ask_link_text',
            [
                'label'   => __( 'Ask Me Link Text', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Ask me directly', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'ask_link_url',
            [
                'label'   => __( 'Ask Me Link URL', 'jayden-core' ),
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
        $accordion_id = 'accordion-' . $this->get_id(); // Unique ID for Bootstrap accordion
        ?>
        <section class="section-has-dot section-faqs spaced-widget-section-home2" id="faqs">
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="text-display-2 fw-medium heading split-text effect-right text-center">
                                <?php echo esc_html( $settings['section_title'] ); ?>
                            </div>
                            <div class="accordion-wrap" id="<?php echo esc_attr( $accordion_id ); ?>">
                                <?php foreach ( $settings['faqs'] as $index => $item ) :
                                    $collapse_id = 'collapse' . $index . '-' . $this->get_id();
                                    $is_active = $index === 0 ? 'show' : '';
                                    $is_expanded = $index === 0 ? 'true' : 'false';
                                    $item_active = $index === 0 ? 'active' : 'collapsed';
                                    ?>
                                    <div class="item accordion-item <?php echo esc_attr( $item_active ); ?> scrolling-effect effectLeft"
                                         data-bs-toggle="collapse" role="button"
                                         data-bs-target="#<?php echo esc_attr( $collapse_id ); ?>"
                                         aria-expanded="<?php echo esc_attr( $is_expanded ); ?>"
                                         aria-controls="<?php echo esc_attr( $collapse_id ); ?>">
                                        <h6 class="accordion-head fw-medium">
                                            <?php echo esc_html( $item['question'] ); ?>
                                            <span class="icon"></span>
                                        </h6>
                                        <div id="<?php echo esc_attr( $collapse_id ); ?>"
                                             class="accordion-collapse collapse <?php echo esc_attr( $is_active ); ?>"
                                             data-bs-parent="#<?php echo esc_attr( $accordion_id ); ?>">
                                            <p class="text-body-2 fw-medium">
                                                <?php echo wp_kses_post( $item['answer'] ); ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="ask-me text-center">
                                <div class="text-body-2 fw-medium text">
                                    <?php echo esc_html( $settings['ask_text'] ); ?>
                                </div>
                                <a href="<?php echo esc_url( $settings['ask_link_url']['url'] ); ?>"
                                   class="text-body-2 fw-medium link">
                                    <?php echo esc_html( $settings['ask_link_text'] ); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
