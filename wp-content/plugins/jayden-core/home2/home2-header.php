<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Elementor_Jayden_Home2_Header_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'home2_header_menu';
    }

    public function get_title() {
        return __( 'Home Two Header', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-menu-toggle';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        // === Content Tab: Sidebar Menu ===
        $this->start_controls_section(
            'section_sidebar_menu',
            [
                'label' => __( 'Canvas Sidebar Menu', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        // Menu Button Icon
        $this->add_control(
            'menu_button_icon',
            [
                'label' => __( 'Menu Button Icon (Image)', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/icons/dashboard.svg',
                ],
            ]
        );

        // Sidebar Heading Title
        $this->add_control(
            'menu_heading',
            [
                'label' => __( 'Canvas Sidebar Heading', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Menu', 'jayden-core' ),
            ]
        );

        // Menu Item Repeater
        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'menu_item_label',
            [
                'label' => __( 'Label', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Home', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'menu_item_icon',
            [
                'label' => __( 'Icon Class', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'icon icon-home-solid',
            ]
        );

        $repeater->add_control(
            'menu_item_link',
            [
                'label' => __( 'Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '#home',
            ]
        );

        $this->add_control(
            'menu_items',
            [
                'label' => __( 'Menu Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ menu_item_label }}}',
                'default' => [
                    [ 'menu_item_label' => 'Home', 'menu_item_icon' => 'icon icon-home-solid', 'menu_item_link' => '#home' ],
                    [ 'menu_item_label' => 'Experience', 'menu_item_icon' => 'icon icon-toolbox-solid', 'menu_item_link' => '#experience' ],
                    [ 'menu_item_label' => 'Selected Works', 'menu_item_icon' => 'icon icon-tasks-solid', 'menu_item_link' => '#works' ],
                    [ 'menu_item_label' => 'Services', 'menu_item_icon' => 'icon icon-stream-solid', 'menu_item_link' => '#services' ],
                    [ 'menu_item_label' => 'About', 'menu_item_icon' => 'icon icon-user-solid', 'menu_item_link' => '#about' ],
                    [ 'menu_item_label' => 'Testimonial', 'menu_item_icon' => 'icon icon-poll-h-solid', 'menu_item_link' => '#testimonial' ],
                    [ 'menu_item_label' => 'Partners', 'menu_item_icon' => 'icon icon-user-friends-solid', 'menu_item_link' => '#partners' ],
                    [ 'menu_item_label' => 'Awards', 'menu_item_icon' => 'icon icon-ring-solid', 'menu_item_link' => '#awards' ],
                    [ 'menu_item_label' => 'Pricing', 'menu_item_icon' => 'icon icon-tags-solid', 'menu_item_link' => '#pricing' ],
                    [ 'menu_item_label' => 'FAQs', 'menu_item_icon' => 'icon icon-comment-alt-solid', 'menu_item_link' => '#faqs' ],
                    [ 'menu_item_label' => 'Contact', 'menu_item_icon' => 'icon icon-envelope-solid', 'menu_item_link' => '#contact' ],
                ],
            ]
        );

        $this->end_controls_section();

        // === Content Tab: Social Links ===
        $this->start_controls_section(
            'section_social_links',
            [
                'label' => __( 'Social Links', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'social_heading',
            [
                'label' => __( 'Social Heading', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Social Network', 'jayden-core' ),
            ]
        );

        $social_repeater = new \Elementor\Repeater();

        $social_repeater->add_control(
            'social_icon',
            [
                'label' => __( 'Icon Class', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'icon icon-twitter-x',
            ]
        );

        $social_repeater->add_control(
            'social_url',
            [
                'label' => __( 'URL', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'social_items',
            [
                'label' => __( 'Social Icons', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $social_repeater->get_controls(),
                'title_field' => '{{{ social_icon }}}',
                'default' => [
                    [ 'social_icon' => 'icon icon-twitter-x', 'social_url' => [ 'url' => '#' ] ],
                    [ 'social_icon' => 'icon icon-dribbble', 'social_url' => [ 'url' => '#' ] ],
                    [ 'social_icon' => 'icon icon-instagram', 'social_url' => [ 'url' => '#' ] ],
                    [ 'social_icon' => 'icon icon-facebook-f', 'social_url' => [ 'url' => '#' ] ],
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'section_right_menu',
            [
                'label' => __( 'Right Menu Items', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'nav_icon_class',
            [
                'label' => __( 'Icon Class', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'icon icon-home-solid',
            ]
        );

        $repeater->add_control(
            'nav_label',
            [
                'label' => __( 'Tooltip Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Home', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'menu_item_class',
            [
                'label' => __( 'Menu Class', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
            ]
        );

        $repeater->add_control(
            'nav_link',
            [
                'label' => __( 'Anchor Link', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '#home',
            ]
        );

        $this->add_control(
            'right_menu_items',
            [
                'label' => __( 'Right Menu Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'title_field' => '{{{ nav_label }}}',
                'default' => [
                    [ 'nav_icon_class' => 'icon icon-home-solid', 'nav_label' => 'Home', 'nav_link' => '#home' ],
                    [ 'nav_icon_class' => 'icon icon-tasks-solid', 'nav_label' => 'Works', 'nav_link' => '#works' ],
                    [ 'nav_icon_class' => 'icon icon-stream-solid', 'nav_label' => 'Services', 'nav_link' => '#services' ],
                    [ 'nav_icon_class' => 'icon icon-user-solid', 'nav_label' => 'About', 'nav_link' => '#about' ],
                    [ 'nav_icon_class' => 'icon icon-poll-h-solid', 'nav_label' => 'Testimonial', 'nav_link' => '#testimonial' ],
                    [ 'nav_icon_class' => 'icon icon-tags-solid', 'nav_label' => 'Pricing', 'nav_link' => '#pricing' ],
                    [ 'nav_icon_class' => 'icon icon-comment-alt-solid', 'nav_label' => 'FAQs', 'nav_link' => '#faqs' ],
                    [ 'nav_icon_class' => 'icon icon-envelope-solid', 'nav_label' => 'Contact', 'nav_link' => '#contact' ],
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'config_section',
            [
                'label' => __( 'Configuration Content', 'jayden-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'enable_panel',
            [
                'label' => __( 'Enable Configuration Panel', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'jayden-core' ),
                'label_off' => __( 'Hide', 'jayden-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'heading_title',
            [
                'label' => __( 'Heading Title', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Configuration', 'jayden-core' ),
                'condition' => [ 'enable_panel' => 'yes' ],
            ]
        );

        $this->add_control(
            'color_section_title',
            [
                'label' => __( 'Color Section Title', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'COLORS', 'jayden-core' ),
                'condition' => [ 'enable_panel' => 'yes' ],
            ]
        );

        $this->add_control(
            'colors',
            [
                'label' => __( 'Color Options', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'color_class',
                        'label' => __( 'CSS Class (Optional)', 'jayden-core' ),
                        'type'  => \Elementor\Controls_Manager::TEXT,
                        'default' => '',
                    ],
                ],
                'default' => array_fill(0, 10, [ 'color_class' => '' ]),
                'title_field' => '{{{ color_class || "Color Item" }}}',
                'condition' => [ 'enable_panel' => 'yes' ],
            ]
        );

        $this->add_control(
            'shape_section_title',
            [
                'label' => __( '3D Shapes Section Title', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'THREE DIMENSIONAL SHAPES', 'jayden-core' ),
                'condition' => [ 'enable_panel' => 'yes' ],
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'theme_title',
            [
                'label' => __( 'Theme Name', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => __( 'Liquids Wavy', 'jayden-core' ),
            ]
        );

        $repeater->add_control(
            'theme_link',
            [
                'label' => __( 'Theme URL', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                ],
            ]
        );

        $repeater->add_control(
            'active_url',
            [
                'label' => __( 'Set Active When URL Matches', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'description' => 'Paste the full page URL that should make this theme active (e.g., http://localhost:8888/jayden/home-version-one/)',
            ]
        );

        $this->add_control(
            'shape_themes',
            [
                'label' => __( '3D Shape Themes', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [ 'theme_title' => 'Liquids Wavy', 'theme_link' => [ 'url' => 'index.html' ], 'theme_active' => 'yes' ],
                    [ 'theme_title' => '3D Abstract Ball', 'theme_link' => [ 'url' => 'home2-v2.html' ] ],
                    [ 'theme_title' => 'Water Waves', 'theme_link' => [ 'url' => 'home2-v3.html' ] ],
                    [ 'theme_title' => 'Earth Lines Sphere', 'theme_link' => [ 'url' => 'home2-v4.html' ] ],
                    [ 'theme_title' => 'Solid Color', 'theme_link' => [ 'url' => 'home2-v5.html' ] ],
                    [ 'theme_title' => 'Simple Strings', 'theme_link' => [ 'url' => 'home2-v6.html' ] ],
                ],
                'title_field' => '{{{ theme_title }}}',
                'condition' => [ 'enable_panel' => 'yes' ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'content_section',
            [
                'label' => __( 'Content', 'jayden-core' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'enable_panel1',
            [
                'label' => __( 'Enable Content Header', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::SWITCHER,
                'label_on' => __( 'Show', 'jayden-core' ),
                'label_off' => __( 'Hide', 'jayden-core' ),
                'return_value' => 'yes',
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'logo',
            [
                'label' => __( 'Logo', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/logo/logo.svg',
                ],
            ]
        );

        $this->add_control(
            'status_text',
            [
                'label' => __( 'Status Text', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Available for',
            ]
        );

        $this->add_control(
            'status_number',
            [
                'label' => __( 'Number of Projects', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '3 projects',
            ]
        );

        $this->add_control(
            'location',
            [
                'label' => __( 'Location', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'San Francisco, CA',
            ]
        );

        $this->add_control(
            'time',
            [
                'label' => __( 'Time', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => '10:24 AM',
            ]
        );

        $this->end_controls_section();
        
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>
        <div class="line-page"></div>
        <!-- tf-btn-menu -->
        <div class="tf-btn-menu d-xl-none">
            <img src="<?php echo esc_url( $settings['menu_button_icon']['url'] ); ?>" alt="menu icon">
        </div>
        <!-- /tf-btn-menu -->

        <!-- tf-sidebar-menu -->
        <div class="tf-sidebar-menu tf-canvas">
            <div class="overlay"></div>
            <div class="sidebar-menu-inner">
                <div class="sidebar-wrap">
                    <div class="sidebar-heading">
                        <div class="heading text-body-1 dot-before"><?php echo esc_html( $settings['menu_heading'] ); ?></div>
                        <span class="close-canvas">
                            <i class="icon icon-times-solid"></i>
                        </span>
                    </div>
                    <ul class="sidebar-nav nav-scroll">
                        <?php foreach ( $settings['menu_items'] as $item ) : ?>
                            <li>
                                <a class="scroll-to" href="<?php echo esc_url( $item['menu_item_link'] ); ?>">
                                    <i class="<?php echo esc_attr( $item['menu_item_icon'] ); ?>"></i>
                                    <span class="text-body-2"><?php echo esc_html( $item['menu_item_label'] ); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="sidebar-social">
                    <div class="heading text-body-1 dot-before"><?php echo esc_html( $settings['social_heading'] ); ?></div>
                    <ul class="social-links">
                        <?php foreach ( $settings['social_items'] as $social ) : ?>
                            <li>
                                <a href="<?php echo esc_url( $social['social_url']['url'] ); ?>" target="_blank">
                                    <i class="<?php echo esc_attr( $social['social_icon'] ); ?>"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <!-- /tf-sidebar-menu -->

         <?php if ( $settings['enable_panel'] == 'yes' ): ?>

        <div class="tf-setting-color tf-canvas">
            <div class="btn-setting-color">
                <i class="icon icon-cog-solid"></i>
            </div>
            <div class="inner">
                <div class="overlay"></div>
                <div class="setting-color-option">
                    <span class="close-canvas">
                        <i class="icon icon-times-solid"></i>
                    </span>
                    <h2 class="heading"><?php echo esc_html( $settings['heading_title'] ); ?></h2>
                    <div class="settings-color-option-inner">
                        <h6 class="title"><?php echo esc_html( $settings['color_section_title'] ); ?></h6>
                        <div class="settings-color list-choose">
                            <?php foreach ( $settings['colors'] as $index => $color ) : ?>
                                <a href="javascript:void(0);" class="choose-item <?php echo $index === 0 ? 'active' : ''; ?> <?php echo esc_attr($color['color_class']); ?>"></a>
                            <?php endforeach; ?>
                        </div>

                        <h6 class="title"><?php echo esc_html( $settings['shape_section_title'] ); ?></h6>
                       <ul class="settings-themes">
                        <?php
                        global $wp;
                        $current_url = trailingslashit( home_url( add_query_arg( [], $wp->request ) ) );

                        foreach ( $settings['shape_themes'] as $theme ) :
                            $theme_url   = isset( $theme['theme_link']['url'] ) ? $theme['theme_link']['url'] : '#';
                            $active_url  = isset( $theme['active_url'] ) ? trailingslashit( $theme['active_url'] ) : '';
                            $is_active   = ( $current_url === $active_url ) ? 'active' : '';

                            $target      = !empty( $theme['theme_link']['is_external'] ) ? ' target="_blank"' : '';
                            $nofollow    = !empty( $theme['theme_link']['nofollow'] ) ? ' rel="nofollow"' : '';
                        ?>
                            <li>
                                <a href="<?php echo esc_url( $theme_url ); ?>" class="<?php echo esc_attr( $is_active ); ?>"<?php echo $target . $nofollow; ?>>
                                    <?php echo esc_html( $theme['theme_title'] ); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    </div>
                </div>
            </div>
        </div>

        <?php endif; ?>

         <!-- right-nav -->
        <ul class="right-nav nav-scroll">
            <?php foreach ( $settings['right_menu_items'] as $item ) : ?>
                <li>
                    <a class="scroll-to <?php echo esc_attr( $item['menu_item_class'] ); ?>" href="<?php echo esc_attr( $item['nav_link'] ); ?>">
                        <i class="<?php echo esc_attr( $item['nav_icon_class'] ); ?>"></i>
                        <span class="tooltip text-body-3"><?php echo esc_html( $item['nav_label'] ); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <!-- /right-nav -->
    <?php if ( $settings['enable_panel1'] == 'yes' ): ?>
            <!-- section-header -->
            <div class="section-has-dot section-header">
                <span></span>
                <div class="tf-container">
                    <div class="row">
                        <div class="offset-xl-2 col-xl-8 offset-lg-2 col-lg-8">
                            <div class="header-inner">
                                <div class="logo-wrap">
                                    <img src="<?php echo esc_url( $settings['logo']['url'] ); ?>" alt="Logo">
                                </div>
                                <?php if(!empty($settings['status_text'])): ?>
                                <div class="box-status">
                                    <div class="dot"></div>
                                    <div class="text-body-1">
                                        <?php echo esc_html( $settings['status_text'] ); ?>
                                        <span class="number"><?php echo esc_html( $settings['status_number'] ); ?></span>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="header-right">
                                    <div class="text-body-2 fw-medium place"><?php echo esc_html( $settings['location'] ); ?></div>
                                    <div class="text-body-2 fw-medium time"><?php echo esc_html( $settings['time'] ); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- /section-header -->
             <div class="section-has-dot">
            <span></span>
                 <?php endif; ?>
          
        <?php
    }
}
