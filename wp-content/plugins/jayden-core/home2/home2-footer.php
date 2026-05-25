<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Home2_Footer_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_footer';
    }

    public function get_title() {
        return __( 'Home Two Footer', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-footer';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        $this->start_controls_section(
            'footer_content_section',
            [
                'label' => __( 'Footer Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'enable_border',
            [
                'label' => __( 'Enable Border Top For Footer', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'jayden-core' ),
                'label_off' => __( 'Hide', 'jayden-core' ),
                'return_value' => 'yes',
                'default' => 'no',
            ]
        );

        $this->add_control(
            'sub_title',
            [
                'label' => __( 'Subtitle', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Get in touch',
            ]
        );

        $this->add_control(
            'avatar_image',
            [
                'label' => __( 'Avatar Image', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/avatar/avatar-1.png',
                ],
            ]
        );

        $this->add_control(
            'avatar_name',
            [
                'label' => __( 'Avatar Name', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Jayden Jones',
            ]
        );

        $this->add_control(
            'avatar_meta',
            [
                'label' => __( 'Avatar Meta', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'CEO of Avade Inc',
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
            'enable_panel',
            [
                'label' => __( 'Enable CTA', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'jayden-core' ),
                'label_off' => __( 'Hide', 'jayden-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'cta_text',
            [
                'label' => __( 'CTA Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Book A Call',
            ]
        );


        $this->add_control(
            'cta_link',
            [
                'label' => __( 'CTA Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#contact',
                ],
            ]
        );
        
        $this->add_control(
            'enable_panel2',
            [
                'label' => __( 'Enable Copyright Section', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'jayden-core' ),
                'label_off' => __( 'Hide', 'jayden-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'copyright_text',
            [
                'label' => __( 'Copyright Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Copyright by',
            ]
        );

        $this->add_control(
            'copyright_name',
            [
                'label' => __( 'Copyright Owner', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'WordpressRiver',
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
            'enable_panel1',
            [
                'label' => __( 'Enable Social Icons', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'jayden-core' ),
                'label_off' => __( 'Hide', 'jayden-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'social_icon_class',
            [
                'label' => __( 'Social Icon Class', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'icon icon-twitter-x',
            ]
        );

        $repeater->add_control(
            'social_link_url',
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
         <?php if ( $s['enable_border'] == 'yes' ): ?>
            <footer style="margin-top:100px; border-top: 1px solid rgba(255, 255, 255, 0.1);" class="tf-footer style-2 section-has-dot">
        <?php else: ?> 
             <footer class="tf-footer style-2 section-has-dot">
        <?php endif; ?>
            
        
        <div class="line-page"></div>
        
            <span></span>
            <div class="tf-container">
                <div class="row">
                    <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                        <div class="wrap-section">
                            <?php if(!empty($s['sub_title'])): ?>
                            <div class="text-body-2 dot-before subtitle style-center"><?php echo esc_html( $s['sub_title'] ); ?></div>
                            <?php endif; ?>
                            <div class="avatar text-center">
                                <?php if(!empty($s['avatar_image']['url'])): ?>
                                <div class="image avatar-wrap">
                                    <img src="<?php echo esc_url( $s['avatar_image']['url'] ); ?>" alt="">
                                </div>
                                <?php endif; ?>
                                <h6 class="name fw-medium"><?php echo esc_html( $s['avatar_name'] ); ?></h6>
                                <div class="meta text-body-2"><?php echo esc_html( $s['avatar_meta'] ); ?></div>
                            </div>
                            <?php if ( $s['enable_panel'] == 'yes' ): ?>
                            <a href="<?php echo esc_url( $s['cta_link']['url'] ); ?>" class="cta">
                                <?php if(!empty($s['cta_link']['url'])): ?>
                                <img class="signature" src="<?php echo esc_url( $s['signature_image']['url'] ); ?>" alt="">
                                <?php endif; ?>
                                <div class="infiniteslide_wrap cta-infiniteslide style-1">
                                    <div class="infiniteslide">
                                        <?php for ( $i = 0; $i < 6; $i++ ) : ?>
                                            <div class="marquee-child-item">
                                                 <div class="text-display-2"><?php echo esc_html( $s['cta_text'] ); ?></div>
                                            </div>
                                            <div class="marquee-child-item">
                                                <div class="dot"></div>
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            </a>
                            <?php endif; ?>
                            <?php if ( $s['enable_panel1'] == 'yes' ): ?>
                            <ul class="social-links justify-content-center">
                                <?php foreach ( $s['social_links'] as $link ) : ?>
                                    <li>
                                        <a href="<?php echo esc_url( $link['social_link_url']['url'] ); ?>">
                                            <i class="<?php echo esc_attr( $link['social_icon_class'] ); ?>"></i>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                            <?php if ( $s['enable_panel2'] == 'yes' ): ?>
                            <div class="coppyright">
                                <i class="icon icon-global"></i>
                                <div class="text-body-3 font-poppins"><?php echo esc_html( $s['copyright_text'] ); ?> <span class="text-white"><?php echo esc_html( $s['copyright_name'] ); ?></span></div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <img src="<?php echo esc_url( get_template_directory_uri() . '/images/section/img-bg-2.png' ); ?>" alt="" class="map">
            <div class="box-gradient2"></div>
        </footer>
        
        <?php
    }
}
