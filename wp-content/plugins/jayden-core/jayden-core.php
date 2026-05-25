<?php
/**
 * Plugin Name: Jayden Core
 * Description: Jayden Core Plugin Contains Elementor Widgets Specifically created for jayden WordPress Theme.
 * Version: 1.7
 * Author: WordPressRiver
 * Text Domain: jayden-core
 * Elementor tested up to: 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

final class jayden_Core {
    const VERSION = '1.0';
    const MINIMUM_ELEMENTOR_VERSION = '3.0.0';
    const MINIMUM_PHP_VERSION = '5.6';

    private static $_instance = null;

    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
            self::$_instance->init();
        }
        return self::$_instance;
    }

    private function init() {
        // Load necessary files and hooks
        add_action( 'elementor/widgets/widgets_registered', [ $this, 'register_widgets' ] );
        add_action( 'init', [ $this, 'load_textdomain' ] );
        add_action( 'elementor/init', [ $this, 'add_elementor_category' ] );
    }

    public function load_textdomain() {
        load_plugin_textdomain( 'jayden-core', false, dirname( __FILE__ ) . '/languages' );
    }

    public function add_elementor_category() {
            \Elementor\Plugin::instance()->elements_manager->add_category( 'jayden', [
                'title' => __( 'jayden Elements', 'jayden-core' ),
            ], 1 );
        }


    public function register_widgets() {

        // Home One Widgets

        require_once( __DIR__ . '/home1/home1-header.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Header_Widget() );

        require_once( __DIR__ . '/home1/home1-sidebar.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Header_Sidebar_Menu_Widget() ); 

        require_once( __DIR__ . '/home1/home1-hero.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home_Hero_Section_Widget() ); 

        require_once( __DIR__ . '/home1/home1-experience.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Experience_Widget() ); 

        require_once( __DIR__ . '/home1/home1-selected-works.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Selected_Works_Widget() ); 

        require_once( __DIR__ . '/home1/home1-services.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Services_Accordion_Widget() ); 

        require_once( __DIR__ . '/home1/home1-about.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_About_Widget() ); 

        require_once( __DIR__ . '/home1/home1-techstack.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Tech_Stack_Widget() ); 

        require_once( __DIR__ . '/home1/home1-testimonial.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Testimonial_Widget() ); 

        require_once( __DIR__ . '/home1/home1-partners.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Partners_Widget() ); 

        require_once( __DIR__ . '/home1/home1-work.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Process_Widget() ); 

        require_once( __DIR__ . '/home1/home1-award.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Award_Widget() ); 

        require_once( __DIR__ . '/home1/home1-pricing.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Pricing_Widget() ); 

        require_once( __DIR__ . '/home1/home1-faq.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_FAQ_Widget() ); 

        require_once( __DIR__ . '/home1/home1-contact.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Contact_Widget() ); 

        require_once( __DIR__ . '/home1/home1-footer.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home1_Footer_Widget() ); 

        // Home Two Widgets

        require_once( __DIR__ . '/home2/home2-header.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Header_Widget() );

        require_once( __DIR__ . '/home2/home2-footer.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Footer_Widget() );

        require_once( __DIR__ . '/home2/home2-hero.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Hero_Widget() );

        require_once( __DIR__ . '/home2/home2-counter.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Counter_Widget() );

        require_once( __DIR__ . '/home2/home2-experience.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Experience_Widget() );

        require_once( __DIR__ . '/home2/home2-selected-works.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Selected_Works_Widget() );

        require_once( __DIR__ . '/home2/home2-service.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Services_Widget() );

        require_once( __DIR__ . '/home2/home2-about.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_About_Widget() );

        require_once( __DIR__ . '/home2/home2-tech-stack.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Tech_Stack_Widget() );

        require_once( __DIR__ . '/home2/home2-partners.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Partners_Widget() );

        require_once( __DIR__ . '/home2/home2-testimonial.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Testimonial_Widget() );

        require_once( __DIR__ . '/home2/home2-awards.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Awards_Widget() );

        require_once( __DIR__ . '/home2/home2-work.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Process_Widget() );

        require_once( __DIR__ . '/home2/home2-price.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Pricing_Widget() );

        require_once( __DIR__ . '/home2/home2-faq.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_FAQ_Widget() );

        require_once( __DIR__ . '/home2/home2-contact.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Home2_Contact_Widget() );
        
         require_once( __DIR__ . '/home2/home2-blog-header.php' ); 
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type( new \Elementor_Jayden_Blog_Header_Widget() );



    }
}

// Initialize the plugin
function jayden_core_load() {
    return jayden_Core::instance();
}
jayden_core_load();
