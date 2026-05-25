<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Header_Sidebar_Menu_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'header_sidebar_menu';
    }

    public function get_title() {
        return __( 'Home One Sidebar', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-menu-toggle';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {


         $this->start_controls_section(
            'section_sidebar_content',
            [
                'label' => __( 'Sidebar Content', 'jayden-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Logo
        $this->add_control(
            'logo_image',
            [
                'label'   => __( 'Logo Image', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/logo/logo-1.svg',
                ],
            ]
        );

        // Availability text
        $this->add_control(
            'availability_text',
            [
                'label'   => __( 'Availability Text', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Available for', 'jayden-core' ),
            ]
        );

        // Availability number
        $this->add_control(
            'availability_number',
            [
                'label'   => __( 'Project Count', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( '3 projects', 'jayden-core' ),
            ]
        );
        
        $this->add_control(
            'a_link',
            [
                'label'   => __( 'Link', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '',
                ],
            ]
        );

        // Avatar with BG
        $this->add_control(
            'avatar_bg_image',
            [
                'label'   => __( 'Avatar Image (with BG)', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/avatar/avatar-full.png',
                ],
            ]
        );

        // Avatar without BG
        $this->add_control(
            'avatar_no_bg_image',
            [
                'label'   => __( 'Avatar Image (no BG)', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/avatar/avatar-1.png',
                ],
            ]
        );

        // Signature image
        $this->add_control(
            'signature_image',
            [
                'label'   => __( 'Signature Image', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/section/signature-1.png',
                ],
            ]
        );

        // Email
        $this->add_control(
            'email_address',
            [
                'label'   => __( 'Email Address', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Jayden.design@gmail.com',
            ]
        );

        // Address
        $this->add_control(
            'address_text',
            [
                'label'   => __( 'Address', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'Based in San Fransisco, CA',
            ]
        );

        // Social Icons Repeater
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'social_icon_class',
            [
                'label'   => __( 'Icon Class', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => 'icon icon-twitter-x',
            ]
        );

        $repeater->add_control(
            'social_url',
            [
                'label'   => __( 'Social Link', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => '#' ],
            ]
        );

        $this->add_control(
            'social_links',
            [
                'label'   => __( 'Social Icons', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::REPEATER,
                'fields'  => $repeater->get_controls(),
                'title_field' => '{{{ social_icon_class }}}',
                'default' => [
                    [ 'social_icon_class' => 'icon icon-twitter-x' ],
                    [ 'social_icon_class' => 'icon icon-dribbble' ],
                    [ 'social_icon_class' => 'icon icon-instagram' ],
                    [ 'social_icon_class' => 'icon icon-facebook-f' ],
                ],
            ]
        );

        // Button Text
        $this->add_control(
            'button_text',
            [
                'label'   => __( 'Button Text', 'jayden-core' ),
                'type'    => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Get Started', 'jayden-core' ),
            ]
        );

        // Button Link
        $this->add_control(
            'button_link',
            [
                'label'   => __( 'Button Link', 'jayden-core' ),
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
        ?>
       
        <!-- left-sidebar -->
        <div class="left-sidebar">                
            <div class="heading">
                <?php if ( ! empty( $settings['logo_image']['url'] ) ) : ?>
                <img src="<?php echo esc_url( $settings['logo_image']['url'] ); ?>" alt="Logo">
                <?php endif; ?>
                <?php if(!empty( $settings['availability_text'])): ?>
                <div class="box-status">
                    <div class="dot"></div>
                    
                    <div class="text-body-1">
                        <?php echo esc_html( $settings['availability_text'] ); ?> 
                        <?php if(!empty($settings['a_link']['url'])): ?>
                        <a href="<?php echo esc_url( $settings['a_link']['url'] ); ?>"><span class="number"><?php echo esc_html( $settings['availability_number'] ); ?></span></a>
                <?php else: ?>
                <span class="number"><?php echo esc_html( $settings['availability_number'] ); ?></span>
                        <?php endif; ?>
                    </div>
                    
                </div>
                <?php endif; ?>
            </div>
            <div class="image">
                <div class="avatar avatar-wrap">
                    <?php if ( ! empty( $settings['avatar_bg_image']['url'] ) ) : ?>
                    <img class="avatar-bg" src="<?php echo esc_url( $settings['avatar_bg_image']['url'] ); ?>" alt="Avatar BG">
                    <?php endif; ?>
                    <?php if ( ! empty( $settings['avatar_no_bg_image']['url'] ) ) : ?>
                    <img class="avatar-no-bg" style="display: none;" src="<?php echo esc_url( $settings['avatar_no_bg_image']['url'] ); ?>" alt="Avatar No BG">
                    <?php endif; ?>
                </div>
                <?php if ( ! empty( $settings['signature_image']['url'] ) ) : ?>
                <img class="signature" src="<?php echo esc_url( $settings['signature_image']['url'] ); ?>" alt="Signature">
                
                <?php else: ?>
                <span style="margin-top: 25px;"></span>
                <?php endif; ?>
            </div>
            <div class="infor">
                <h6 class="mail letter-spacing-0"><?php echo esc_html( $settings['email_address'] ); ?></h6>
                <div class="text-body-2 address"><?php echo esc_html( $settings['address_text'] ); ?></div>
            </div>
            <ul class="social-links justify-content-center">
                <?php foreach ( $settings['social_links'] as $social ) : ?>
                    <li>
                        <a href="<?php echo esc_url( $social['social_url']['url'] ); ?>" target="_blank">
                            <i class="<?php echo esc_attr( $social['social_icon_class'] ); ?>"></i>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <a href="<?php echo esc_url( $settings['button_link']['url'] ); ?>" class="bot-button">
                <div class="text-body-1 text"><?php echo esc_html( $settings['button_text'] ); ?></div>
                <i class="icon icon-arrow-top-right"></i>
            </a>
        </div>
        <!-- /left-sidebar -->
         
        <?php
    }
}
