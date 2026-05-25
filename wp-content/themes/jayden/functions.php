<?php

/**
 * jayden functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package jayden
 */

/**
 * Required Files
 */

/*TGM PLUGIN*/

require_once get_template_directory() . '/tgm-plugin/recommend_plugins.php';

require_once get_template_directory() . '/inc/redux/config.php';

require_once get_template_directory() . '/inc/redux/color.php';

/**
 * Register and Enqueue Styles.
 */

function jayden_enqueue_styles() {

    // Bootstrap
    wp_enqueue_style('bootstrap-css', get_template_directory_uri() . '/css/bootstrap.css', array(), null);
    wp_enqueue_style('bootstrap-select-css', get_template_directory_uri() . '/css/bootstrap-select.min.css', array(), null);

    // Theme Styles

    wp_enqueue_style('jayden-unittest', get_template_directory_uri() . '/css/wordpress-unit-test.css', array(), null);

    wp_enqueue_style('jayden-theme-style', get_template_directory_uri() . '/css/styles.css', array(), null);
   
    wp_enqueue_style('swiper', get_template_directory_uri() . '/css/swiper-bundle.min.css', array(), null);

    wp_enqueue_style('odometer', get_template_directory_uri() . '/css/odometer.min.css', array(), null);
    
    wp_enqueue_style('lightbox', get_template_directory_uri() . '/css/lightbox.min.css', array(), null);

    // Animation
    wp_enqueue_style('animate', get_template_directory_uri() . '/css/animate.min.css', array(), null);

    // Fonts
    wp_enqueue_style('jayden-fonts', get_template_directory_uri() . '/font/fonts.css', array(), null);

    // Icons
    wp_enqueue_style('jayden-icons', get_template_directory_uri() . '/icons/icomoon/style.css', array(), null);
}
add_action('wp_enqueue_scripts', 'jayden_enqueue_styles');

/**
 * Register and Enqueue Scripts.
 */

function jayden_enqueue_scripts() {

    // Bootstrap
    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/js/bootstrap.min.js', array('jquery'), null, true);

    // jQuery Validate
    wp_enqueue_script('jquery-validate', get_template_directory_uri() . '/js/jquery.validate.min.js', array('jquery'), null, true);

    // Lazysize
    wp_enqueue_script('lazysize', get_template_directory_uri() . '/js/lazysize.min.js', array(), null, true);

    // WOW.js
    wp_enqueue_script('wow', get_template_directory_uri() . '/js/wow.min.js', array(), null, true);

    // Swiper Bundle + Swiper Custom
    wp_enqueue_script('swiper-bundle', get_template_directory_uri() . '/js/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('swiper-custom', get_template_directory_uri() . '/js/swiper.js', array('swiper-bundle'), null, true);

    // GSAP + Scroll Animations
    wp_enqueue_script('gsap', get_template_directory_uri() . '/js/gsap.min.js', array(), null, true);
    wp_enqueue_script('splittext', get_template_directory_uri() . '/js/Splitetext.js', array('gsap'), null, true);
    wp_enqueue_script('scrolltrigger', get_template_directory_uri() . '/js/ScrollTrigger.min.js', array('gsap'), null, true);
    wp_enqueue_script('scrollsmooth', get_template_directory_uri() . '/js/ScrollSmooth.js', array(), null, true);
    wp_enqueue_script('gsap-handle', get_template_directory_uri() . '/js/handleeffectgsap.js', array('gsap'), null, true);

    // Odometer + Counter
    wp_enqueue_script('odometer', get_template_directory_uri() . '/js/odometer.min.js', array(), null, true);
    wp_enqueue_script('counter', get_template_directory_uri() . '/js/counter.js', array(), null, true);

    // Infinity Slide + Plugin Bundle
    wp_enqueue_script('infinity-slide', get_template_directory_uri() . '/js/infinityslide.js', array(), null, true);
    wp_enqueue_script('plugin-bundle', get_template_directory_uri() . '/js/plugin.js', array(), null, true);

    // Lightbox
    wp_enqueue_script('lightbox', get_template_directory_uri() . '/js/lightbox.min.js', array(), null, true);

    // Main Script
    wp_enqueue_script('jayden-main', get_template_directory_uri() . '/js/main.js', array('jquery'), null, true);
}

add_action('wp_enqueue_scripts', 'jayden_enqueue_scripts');

/**
 * jayden Theme Configuration
 */

function jayden_theme_config() {
    // Add theme support
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('wp-block-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_editor_style('assets/css/editor-style.css');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style',
    ));

    if (function_exists('register_block_style')) {
        // Register a new style for the paragraph block
        register_block_style('core/paragraph', [
            'name'  => 'custom-style',
            'label' => __('Custom Style', 'jayden'),
        ]);
    }

    if (function_exists('register_block_pattern')) {
        register_block_pattern(
        'jayden/hero-section',
        array(
            'title'       => __('Hero Section', 'jayden'),
            'description' => _x('A custom hero section pattern', 'Block pattern description', 'jayden'),
            'content'     => '<!-- wp:heading --><h2>' . __('Welcome to jayden', 'jayden') . '</h2><!-- /wp:heading -->',
            )
        );
    }

    // Set content width
    if (!isset($content_width)) $content_width = 900;

    // Load theme textdomain
    $jayden_lang = get_template_directory_uri() . '/languages';
    load_theme_textdomain('jayden', $jayden_lang);

            register_nav_menus(
                array(
                'main-menu' => esc_html__( 'Main Menu', 'jayden' ),
                )
            ); 

}
add_action('after_setup_theme', 'jayden_theme_config', 0);

/**
 * Jayden Classes
 */

function jayden_custom_body_classes($classes) {

    $classes[] = 'counter-scroll';

    return $classes;
}

add_filter('body_class', 'jayden_custom_body_classes');

function jayden_open_wrapper() {
    echo '<div id="wrapper">';
}

add_action('wp_body_open', 'jayden_open_wrapper');

function jayden_close_wrapper() {
    echo '</div>';
}
add_action('wp_footer', 'jayden_close_wrapper', 5); 

/**
 * Jayden Contact Form Filter 
 */

add_filter('wpcf7_autop_or_not', '__return_false'); 

/**
 * Jayden Theme Pagination
 */

function jayden_pagination() {
    global $wp_query;

    if ( $wp_query->max_num_pages <= 1 ) return;

    $big = 999999999; // an unlikely integer
    $current_page = max( 1, get_query_var( 'paged' ) );
    $total_pages  = $wp_query->max_num_pages;

    echo '<ul class="pagination justify-content-center">';

    // Previous Page
    if ( $current_page > 1 ) {
        echo '<li><a href="' . esc_url( get_pagenum_link( $current_page - 1 ) ) . '"><i class="icon icon-angle-left-solid"></i></a></li>';
    }

    // Page Numbers
    for ( $i = 1; $i <= $total_pages; $i++ ) {
        if ( $i == $current_page ) {
            echo '<li><a href="#" class="active">' . $i . '</a></li>';
        } elseif ( $i == 1 || $i == $total_pages || abs( $i - $current_page ) <= 1 ) {
            echo '<li><a href="' . esc_url( get_pagenum_link( $i ) ) . '">' . $i . '</a></li>';
        } elseif ( $i == $current_page - 2 || $i == $current_page + 2 ) {
            echo '<li><a href="#">...</a></li>';
        }
    }

    // Next Page
    if ( $current_page < $total_pages ) {
        echo '<li><a href="' . esc_url( get_pagenum_link( $current_page + 1 ) ) . '"><i class="icon icon-angle-right-solid"></i></a></li>';
    }

    echo '</ul>';
}

/**
 * Jayden Register Widgets
 */

add_action( 'widgets_init', 'jayden_widgets_init' );
function jayden_widgets_init() {

        register_sidebar( array(
        'name' => esc_html__( 'Main Sidebar', 'jayden' ),
        'id' => 'main-sidebar',
        'description' => esc_html__( 'Widgets in this area will be shown on all posts and pages.', 'jayden' ),
        'before_widget' => '<div id="%1$s" class="sidebar-item blog-widget %2$s">',
    'after_widget'  => '</div>',
        'before_title'  => '<h4 class="sidebar-title">',
        'after_title'   => '</h4>',
    ) );
}

/**
 * Jayden Tags Widget
 */

add_filter( 'widget_tag_cloud_args', 'jayden_change_tag_cloud_font_sizes');
function jayden_change_tag_cloud_font_sizes( array $args ) {
    $args['default'] = '13';
    $args['smallest'] = '13';
    $args['largest'] = '13';
    $args['unit'] = 'px';

    return $args;
}

/**
 * Jayden Comments 
 */


function jayden_comment_callback( $comment, $args, $depth ) {
    $GLOBALS['comment'] = $comment;

    // Is it a reply?
    $reply_class = ( $comment->comment_parent ) ? 'author type-reply' : 'author';
    ?>
    <div class="<?php echo esc_attr( $reply_class ); ?>">
        <div class="image">
            <?php echo get_avatar( $comment, 64 ); ?>
        </div>
        <div class="content">
            <div class="info">
                <h6 class="name">
                    <a class="link" href="<?php echo esc_url( get_comment_author_url( $comment ) ); ?>">
                        <?php comment_author(); ?>
                    </a>
                </h6>
                <p class="time"><?php echo get_comment_date(); ?> at <?php echo get_comment_time(); ?></p>
            </div>

            <?php
            // Build reply link manually
            $reply_link = get_comment_reply_link( array_merge( $args, array(
                'depth'      => $depth,
                'max_depth'  => $args['max_depth'],
                'reply_text' => 'Reply<i class="icon icon-arrow-top-right"></i>',
            ) ), $comment );

            if ( $reply_link ) {
                // Strip default class and add your custom classes
                $reply_link = str_replace( 'class=\'comment-reply-link\'', 'class="reply link"', $reply_link );
                $reply_link = str_replace( 'class="comment-reply-link"', 'class="reply link"', $reply_link );
                echo wp_kses_post( $reply_link );
            }
            ?>

            <p class="desc"><?php comment_text(); ?></p>
        </div>
    </div>
    <?php
}

// Jayden Demo-Import

function jayden_import_files() {
    return array(


        array(
            'import_file_name'           => 'Main Demo',
            'categories'                 => array( 'Default' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo1.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-one/',
        ),

         array(
            'import_file_name'           => 'Grid Layout',
            'categories'                 => array( 'Default' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo7.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/',
        ),

         array(
            'import_file_name'           => 'WaterWaves Sidebar Layout',
            'categories'                 => array( 'WaterWaves' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo1.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-one-v3/',
        ),

         array(
            'import_file_name'           => 'WaterWaves Grid Layout',
            'categories'                 => array( 'WaterWaves' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo7.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-two-v3/',
        ),

         array(
            'import_file_name'           => '3D Abstract Ball Sidebar Layout',
            'categories'                 => array( '3D Abstract Ball' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo1.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-one-v2/',
        ),

         array(
            'import_file_name'           => '3D Abstract Ball Grid Layout',
            'categories'                 => array( '3D Abstract Ball' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo7.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-two-v2/',
        ),

         array(
            'import_file_name'           => 'Simple Strings Sidebar Layout',
            'categories'                 => array( 'Simple Strings' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo1.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-one-v6/',
        ),

         array(
            'import_file_name'           => 'Simple Strings Grid Layout',
            'categories'                 => array( 'Simple Strings' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo7.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-two-v6/',
        ),

         array(
            'import_file_name'           => 'Earth Lines Sphere Sidebar Layout',
            'categories'                 => array( 'Earth Lines Sphere' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo1.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-one-v4/',
        ),

         array(
            'import_file_name'           => 'Earth Lines Sphere Grid Layout',
            'categories'                 => array( 'Earth Lines Sphere' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo7.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-two-v4/',
        ),

          array(
            'import_file_name'           => 'Solid Sidebar Layout',
            'categories'                 => array( 'Solid' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo1.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-one-v5/',
        ),

         array(
            'import_file_name'           => 'Solid Grid Layout',
            'categories'                 => array( 'Solid' ),
            'import_file_url'            => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/data.xml',
            'import_widget_file_url'     => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/widget.wie',
            'import_customizer_file_url' => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/inc/demo-import/custom.dat',
            'import_preview_image_url'   => trailingslashit(home_url('/')) . 'wp-content/themes/jayden/images/demo/demo7.jpg',
            'import_notice'              => esc_html__( 'Import process may take 2-5 minutes. If you are facing any issues, please contact our support.', 'jayden' ),
            'preview_url'                => 'https://wpriverthemes.com/jayden/home-version-two-v5/',
        ),

    );
}
add_filter( 'pt-ocdi/import_files', 'jayden_import_files' );

function jayden_ocdi_after_import( $selected_import ) {

    if ( 'Main Demo' === $selected_import['import_file_name'] ) {
        
        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version One' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( 'Grid Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version Two' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( 'WaterWaves Sidebar Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version One V3' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( 'WaterWaves Grid Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version Two V3' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( '3D Abstract Ball Sidebar Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version One V2' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( '3D Abstract Ball Grid Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version Two V2' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( 'Simple Strings Sidebar Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version One V6' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( 'Simple Strings Grid Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version Two V6' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( 'Earth Lines Sphere Sidebar Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version One V4' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( 'Earth Lines Sphere Grid Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version Two V4' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( 'Solid Sidebar Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version One V5' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }

    elseif ( 'Solid Grid Layout' === $selected_import['import_file_name'] ) {

        // Assign front page and posts page (blog page).
        $front_page_id = get_page_by_title( 'Home Version Two V5' );

        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $front_page_id->ID );

    }


}
add_action( 'pt-ocdi/after_import', 'jayden_ocdi_after_import' );
