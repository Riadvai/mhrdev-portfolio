<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home1_FAQ_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home1_faqs';
    }

    public function get_title() {
        return __( 'Home One FAQs', 'jayden-core' );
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
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'main_title',
            [
                'label' => __( 'Section Title', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'FAQs', 'jayden-core' ),
            ]
        );

        // Repeater for FAQs
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'faq_question',
            [
                'label' => __( 'Question', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'What’s the Jayden progress like?', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'faq_answer2',
            [
                'label' => __( 'Answer', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => __( 'I specialize in UX/UI design, web development, and branding for individuals<br> and businesses.', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'faq_items',
            [
                'label' => __( 'FAQ Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'faq_question' => 'What’s the Jayden progress like?',
                    ],
                    [
                        'faq_question' => 'Design delivery time estimate?',
                    ],
                    [
                        'faq_question' => 'What services do you offer?',
                    ],
                    [
                        'faq_question' => 'What if I don’t like design?',
                    ],
                    [
                        'faq_question' => 'Are there any refund?',
                    ],
                ],
                'title_field' => '{{{ faq_question }}}',
            ]
        );

        // Ask Me Block
        $this->add_control(
            'ask_me_text',
            [
                'label' => __( '"Ask Me" Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Do you have any other questions?', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'ask_me_link_text',
            [
                'label' => __( '"Ask Me" Link Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Ask me directly', 'jayden-core' ),
            ]
        );

        $this->add_control(
            'ask_me_link',
            [
                'label' => __( '"Ask Me" Link URL', 'jayden-core' ),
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
        <section class="spaced-widget-section section-faqs" id="faqs">
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xxl-5 col-xxl-7 offset-xl-4 col-xl-7 offset-lg-2 col-lg-8">
                        <div class="text-display-2 fw-medium heading split-text effect-right">
                            <?php echo esc_html( $settings['main_title'] ); ?>
                        </div>
                        <div class="accordion-wrap" id="accordion-1">
                            <?php foreach ( $settings['faq_items'] as $index => $item ) : 
                                $collapse_id = 'collapse' . ( $index + 1 );
                                $is_first = $index === 0;
                            ?>
                                <div class="item accordion-item scrolling-effect effectLeft <?php echo $is_first ? 'active' : 'collapsed'; ?>" data-bs-toggle="collapse" role="button" data-bs-target="#<?php echo esc_attr( $collapse_id ); ?>" aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $collapse_id ); ?>">
                                    <h6 class="accordion-head fw-medium">
                                        <?php echo esc_html( $item['faq_question'] ); ?>
                                        <span class="icon"></span>
                                    </h6>
                                    <div id="<?php echo esc_attr( $collapse_id ); ?>" class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>" data-bs-parent="#accordion-1">
                                        <p class="text-body-2 fw-medium">
                                            <?php echo wp_kses_post( $item['faq_answer2'] ); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if ( $settings['ask_me_text'] && $settings['ask_me_link_text'] && ! empty( $settings['ask_me_link']['url'] ) ) : ?>
                            <div class="ask-me">
                                <div class="text-body-2 fw-medium text"><?php echo esc_html( $settings['ask_me_text'] ); ?></div>
                                <a href="<?php echo esc_url( $settings['ask_me_link']['url'] ); ?>" class="text-body-2 fw-medium link">
                                    <?php echo esc_html( $settings['ask_me_link_text'] ); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
}
