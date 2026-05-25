<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_Hero_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_hero';
    }

    public function get_title() {
        return __( 'Home Two Hero', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-user-circle-o';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'hero_content_section',
            [
                'label' => __( 'Hero Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'avatar_image',
            [
                'label' => __( 'Avatar Image with Background', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/avatar/avatar-full.png',
                ],
            ]
        );

        $this->add_control(
            'avatar_image_no_bg',
            [
                'label' => __( 'Avatar Image without Background', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/avatar/avatar-1.png',
                ],
            ]
        );

        $this->add_control(
            'signature_image',
            [
                'label' => __( 'Signature Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/section/signature-1.png',
                ],
            ]
        );

        $this->add_control(
            'greeting_text',
            [
                'label' => __( 'Greeting Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::WYSIWYG,
                'default' => 'Hi, I\'m <span class="fw-medium">Jayden Jones</span>. <br> Working as <span class="fw-medium">Web-designer</span> and <span class="fw-medium">Developer</span>',
            ]
        );

        $this->add_control(
            'btn1_text',
            [
                'label' => __( 'Button 1 Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Start a Project',
            ]
        );

        $this->add_control(
            'btn1_link',
            [
                'label' => __( 'Button 1 Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#contact',
                ],
            ]
        );

        $this->add_control(
            'btn2_text',
            [
                'label' => __( 'Button 2 Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'View my Works',
            ]
        );

        $this->add_control(
            'btn2_link',
            [
                'label' => __( 'Button 2 Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#works',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'social_links_section',
            [
                'label' => __( 'Social Links', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'social_enabled',
            [
                'label'        => __( 'Enable Social Links', 'jayden-core' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => __( 'Yes', 'jayden-core' ),
                'label_off'    => __( 'No', 'jayden-core' ),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'social_icon_class',
            [
                'label' => __( 'Icon Class', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'icon icon-twitter-x',
            ]
        );

        $repeater->add_control(
            'social_url',
            [
                'label' => __( 'Social URL', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'social_links',
            [
                'label' => __( 'Social Links', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [ 'social_icon_class' => 'icon icon-twitter-x' ],
                    [ 'social_icon_class' => 'icon icon-dribbble' ],
                    [ 'social_icon_class' => 'icon icon-instagram' ],
                    [ 'social_icon_class' => 'icon icon-facebook-f' ],
                ],
                'title_field' => '{{{ social_icon_class }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        ?>

        <!-- section-banner -->
        <div class="section-banner style-lg spaced-widget-section-home2" id="home">
          
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <div class="image">
                                <div class="avatar avatar-wrap">
                                    <?php if(!empty($s['avatar_image']['url'])): ?>
                                    <img class="avatar-bg" src="<?php echo esc_url( $s['avatar_image']['url'] ); ?>" alt="">
                                    <?php endif; ?>
            <?php if(!empty($s['avatar_image_no_bg']['url'])): ?>
                                    <img class="avatar-no-bg" style="display: none;" src="<?php echo esc_url( $s['avatar_image_no_bg']['url'] ); ?>" alt="">
                                    <?php endif; ?>
                                </div>
                                <?php if(!empty($s['signature_image']['url'])): ?>
                                <img class="signature wow fadeInLeft" src="<?php echo esc_url( $s['signature_image']['url'] ); ?>" alt="">
                                <?php endif; ?>
                            </div>
                            <div class="infor">
                                <div class="text sub-heading split-text effect-right">
                                    <?php echo wp_kses_post( $s['greeting_text'] ); ?>
                                </div>
                            </div>
                            <?php if ( $s['social_enabled'] == 'yes' ): ?>
                            <ul class="social-links style-1 justify-content-center wow fadeInUp">
                                <?php foreach ( $s['social_links'] as $link ) : ?>
                                    <li>
                                        <a href="<?php echo esc_url( $link['social_url']['url'] ); ?>">
                                            <i class="<?php echo esc_attr( $link['social_icon_class'] ); ?>"></i>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                            <div class="bottom">
                                <?php if(!empty($s['btn1_link']['url'])): ?>
                                <a href="<?php echo esc_url( $s['btn1_link']['url'] ); ?>" class="btns-link wow fadeInUp">
                                    <div class="text-body-1 text"><?php echo esc_html( $s['btn1_text'] ); ?></div>
                                    <i class="icon icon-arrow-top-right"></i>
                                </a>
                                <?php endif; ?>
                                <?php if(!empty($s['btn2_link']['url'])): ?>
                                <a href="<?php echo esc_url( $s['btn2_link']['url'] ); ?>" class="btns-link1 wow fadeInUp">
                                    <div class="text-body-1 text"><?php echo esc_html( $s['btn2_text'] ); ?></div>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /section-banner -->

        <?php
    }
}
