<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Elementor_Jayden_Blog_Header_Widget extends \Elementor\Widget_Base {

    public function get_name() {
        return 'blog_header';
    }

    public function get_title() {
        return __( 'Blog Header', 'jayden-core' );
    }

    public function get_icon() {
        return 'eicon-header';
    }

    public function get_categories() {
        return [ 'jayden' ];
    }

    protected function _register_controls() {

        // === Section: Logo ===
        $this->start_controls_section(
            'section_logo',
            [
                'label' => __( 'Logo', 'jayden-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'main_logo',
            [
                'label' => __( 'Main Logo', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/logo/logo.svg',
                ],
            ]
        );

        $this->add_control(
            'mobile_logo',
            [
                'label' => __( 'Mobile Logo', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => get_template_directory_uri() . '/images/logo/logo.svg',
                ],
            ]
        );

        $this->end_controls_section();

        // === Section: Header Info ===
        $this->start_controls_section(
            'section_header_info',
            [
                'label' => __( 'Header Info', 'jayden-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'location_time',
            [
                'label' => __( 'Location & Time', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => 'San Francisco, CA 10:24 AM',
            ]
        );

        $this->end_controls_section();

        // === Section: Main Navigation Menu ===
        $this->start_controls_section(
            'section_main_menu',
            [
                'label' => __( 'Main Navigation Menu', 'jayden-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $submenu_repeater = new \Elementor\Repeater();

        $submenu_repeater->add_control(
            'submenu_label',
            [
                'label' => __( 'Submenu Label', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => 'Sub Item',
            ]
        );

        $submenu_repeater->add_control(
            'submenu_url',
            [
                'label' => __( 'Submenu URL', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => '#' ],
            ]
        );

        $menu_repeater = new \Elementor\Repeater();

        $menu_repeater->add_control(
            'menu_label',
            [
                'label' => __( 'Menu Label', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::TEXT,
                'default' => 'Home 1',
            ]
        );

        $menu_repeater->add_control(
            'menu_url',
            [
                'label' => __( 'Menu URL', 'jayden-core' ),
                'type'  => \Elementor\Controls_Manager::URL,
                'default' => [ 'url' => 'index.html' ],
            ]
        );

        $menu_repeater->add_control(
            'submenu_items',
            [
                'label' => __( 'Submenu Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $submenu_repeater->get_controls(),
                'default' => [
                    [ 'submenu_label' => 'Home 1', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one/' ] ],
                    [ 'submenu_label' => 'Home 1 V2', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v2/' ] ],
                    [ 'submenu_label' => 'Home 1 V3', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v3/' ] ],
                    [ 'submenu_label' => 'Home 1 V4', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v4/' ] ],
                    [ 'submenu_label' => 'Home 1 V5', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v5/' ] ],
                    [ 'submenu_label' => 'Home 1 V6', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v6/' ] ],
                ],
                'title_field' => '{{{ submenu_label }}}',
            ]
        );

        $this->add_control(
            'main_menu_items',
            [
                'label' => __( 'Main Menu Items', 'jayden-core' ),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => $menu_repeater->get_controls(),
                'default' => [
                    [
                        'menu_label' => 'Home 1',
                        'menu_url' => [ 'url' => 'index.html' ],
                        'submenu_items' => [
                             [ 'submenu_label' => 'Home 1', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one/' ] ],
                    [ 'submenu_label' => 'Home 1 V2', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v2/' ] ],
                    [ 'submenu_label' => 'Home 1 V3', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v3/' ] ],
                    [ 'submenu_label' => 'Home 1 V4', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v4/' ] ],
                    [ 'submenu_label' => 'Home 1 V5', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v5/' ] ],
                    [ 'submenu_label' => 'Home 1 V6', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-one-v6/' ] ],
                        ],
                    ],
                    [
                        'menu_label' => 'Home 2',
                        'menu_url' => [ 'url' => 'home2.html' ],
                        'submenu_items' => [
                            [ 'submenu_label' => 'Home 2', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-two/' ] ],
                            [ 'submenu_label' => 'Home 2 V2', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-two-v2/' ] ],
                            [ 'submenu_label' => 'Home 2 V3', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-two-v3/' ] ],
                            [ 'submenu_label' => 'Home 2 V4', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-two-v4/' ] ],
                            [ 'submenu_label' => 'Home 2 V5', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-two-v5/' ] ],
                            [ 'submenu_label' => 'Home 2 V6', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/home-version-two-v6/' ] ],
                        ],
                    ],
                    [
                        'menu_label' => 'Blog',
                        'menu_url' => [ 'url' => 'javascript:void(0);' ],
                        'submenu_items' => [
                            [ 'submenu_label' => 'Blog Standard', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/jayden/blog-standard/' ] ],
                            [ 'submenu_label' => 'Blog Grid 1', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/jayden/blog-two-column/' ] ],
                            [ 'submenu_label' => 'Blog Grid 2', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/jayden/blog-three-column/' ] ],
                            [ 'submenu_label' => 'Blog Single', 'submenu_url' => [ 'url' => 'https://wpriverthemes.com/jayden/jayden/top-portfolio-items/' ] ],
                        ],
                    ],
                ],
                'title_field' => '{{{ menu_label }}}',
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        ?>
        <!-- Blog Header -->
        <header id="header" class="header header-fixed">
            <div class="header-wrap">
                <div class="tf-container">
                    <div class="inner-container">
                        <div class="logo">
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <img src="<?php echo esc_url($settings['main_logo']['url']); ?>" alt="logo">
                            </a>
                        </div>
                        <nav class="main-menu">
                            <ul class="navigation">
                                <?php foreach ( $settings['main_menu_items'] as $menu ): ?>
                                    <li class="has-child position-relative">
                                        <a href="<?php echo esc_url( $menu['menu_url']['url'] ); ?>"><?php echo esc_html( $menu['menu_label'] ); ?></a>
                                        <?php if ( !empty($menu['submenu_items']) ) : ?>
                                            <ul class="submenu">
                                                <?php foreach ( $menu['submenu_items'] as $submenu ) : ?>
                                                    <li class="menu-item">
                                                        <a href="<?php echo esc_url( $submenu['submenu_url']['url'] ); ?>"><?php echo esc_html( $submenu['submenu_label'] ); ?></a>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </nav>
                        <div class="header-right">
                            <div class="text-body-2 fw-medium place"><?php echo esc_html( $settings['location_time'] ); ?></div>
                        </div>
                        <div class="mobile-menu" data-bs-toggle="offcanvas" data-bs-target="#menu-mobile" aria-controls="menu-mobile">
                            <i class="icon icon-grip-lines-solid"></i>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Mobile Menu -->
        <div class="offcanvas offcanvas-start canvas-mb" id="menu-mobile">
            <div class="offcanvas-header top-nav-mobile justify-content-between">
                <a href="#" class="logo">
                    <img src="<?php echo esc_url($settings['mobile_logo']['url']); ?>" alt="logo">
                </a>
                <div class="close-menu" data-bs-dismiss="offcanvas">
                    <i class="icon icon-times-solid"></i>
                </div>
            </div>
            <div class="mb-canvas-content">
                <div class="mb-body">
                    <div class="mb-content-top">
                        <ul class="nav-ul-mb" id="wrapper-menu-navigation">
                            <?php foreach ( $settings['main_menu_items'] as $index => $menu ) : ?>
                                <li class="nav-mb-item">
                                    <a href="#dropdown-menu-<?php echo $index; ?>" class="collapsed mb-menu-link" data-bs-toggle="collapse" aria-expanded="false" aria-controls="dropdown-menu-<?php echo $index; ?>">
                                        <span><?php echo esc_html( $menu['menu_label'] ); ?></span>
                                    </a>
                                    <?php if ( !empty($menu['submenu_items']) ) : ?>
                                        <div id="dropdown-menu-<?php echo $index; ?>" class="collapse" data-bs-parent="#menu-mobile">
                                            <ul class="sub-nav-menu">
                                                <?php foreach ( $menu['submenu_items'] as $submenu ) : ?>
                                                    <li><a class="sub-nav-link" href="<?php echo esc_url($submenu['submenu_url']['url']); ?>"><?php echo esc_html($submenu['submenu_label']); ?></a></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="mb-other-content">
                        <div class="text-body-3 fw-medium text-white"><?php echo esc_html( $settings['location_time'] ); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
