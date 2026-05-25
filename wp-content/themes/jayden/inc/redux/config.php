<?php

if (!class_exists('Redux'))
    {
    return;
    }
function newIconFont() 
    { 
        wp_enqueue_style( 'font-awesome', get_template_directory_uri() . '/css/fontawesome-all.css' );
    }

add_action( 'redux/page/jayden_options/enqueue', 'newIconFont' );

$opt_name = "jayden_options";
$theme    = wp_get_theme();
$args = array(
    'opt_name' => $opt_name,
    'display_name' => $theme->get('Name') ,
    'display_version' => $theme->get('Version') ,
    'menu_type' => 'menu',
    'allow_sub_menu' => true,
    'menu_title'        => esc_html__( 'Jayden Options', 'jayden' ),
    'google_api_key' => '',
    'google_update_weekly' => false,
    'async_typography' => true,
    'admin_bar' => false,
    'admin_bar_icon' => '',
    'admin_bar_priority' => 50,
    'global_variable' => $opt_name,
    'dev_mode' => false,
    'update_notice' => false,
    'customizer' => false,
    'page_priority' => 3,
    'page_parent' => 'themes.php',
    'page_permissions' => 'manage_options',
    'menu_icon' => '',
    'last_tab' => '',
    'page_icon' => 'icon-themes',
    'page_slug' => 'themeoptions',
    'save_defaults' => true,
    'default_show' => false,
    'default_mark' => '',
    'show_import_export' => true
);
Redux::setArgs( $opt_name, $args );


Redux::setSection($opt_name, array(
    'title' => esc_html__('Styling', 'jayden') ,
    'id' => esc_html__('jayden_color', 'jayden') ,
    'icon' => 'fas fa-edit',
    'fields' => array(
    array(
            'id'        => 'main_color_jayden',
            'title'     => esc_html__( 'Main Theme Color', 'jayden' ),
            'subtitle'  => esc_html__( 'The main color of the site.', 'jayden' ),
            'type'      => 'select',
            'options'   => array(
                '2'     => esc_html__( 'Green', 'jayden' ),
                '1'     => esc_html__( 'Strong Orange', 'jayden' ),
                '3'     => esc_html__( 'Purple', 'jayden' ),
                '4'     => esc_html__( 'Pink', 'jayden' ),
                '5'     => esc_html__( 'Yellow', 'jayden' ),
                '6'     => esc_html__( 'White', 'jayden' ),
                '7'     => esc_html__( 'Black', 'jayden' ),
                '8'     => esc_html__( 'Dark Blue', 'jayden' ),
                '9'     => esc_html__( 'Dark Green', 'jayden' ),
                '10'     => esc_html__( 'Grey', 'jayden' ),
                '11'     => esc_html__( 'Custom Colors', 'jayden' ),
            ),
            'default'   => '1',
            'indent'    => true,
        ),

    array(
            'title'     => esc_html__( 'Custom Color Option', 'jayden' ),
            'id'        => 'customcolors',
            'type'      => 'section',
            'indent'    => true,
            'required'  => array( 'main_color_jayden', 'equals', '11' ),
        ),

    array(
            'title'     => esc_html__( 'Choose Main Theme Color', 'jayden' ),
            'id'        => 'colorcode1',
            'type'      => 'color',
            'default'  => '#F3500F',
            'validate' => 'color',
            'transparent' => false,
            'required'  => array( 'main_color_jayden', 'equals', '11' ),
        ),

    array(
            'title'     => esc_html__( 'Choose Secondary Theme Color', 'jayden' ),
            'id'        => 'colorcode2',
            'type'      => 'color',
            'default'  => '#8C932B',
            'validate' => 'color',
            'transparent' => false,
            'required'  => array( 'main_color_jayden', 'equals', '11' ),
        ),

    array(
        'title'     => esc_html__( 'Choose Theme Gradient Color One', 'jayden' ),
        'id'       => 'color-gra1',
        'type'     => 'color_gradient',
        'default'  => array(
            'from' => '#8C932B',
            'to'   => '#0C652E', 
        ),
    'transparent' => false,
    'required'  => array( 'main_color_jayden', 'equals', '11' ),
    ),

    array(
        'title'     => esc_html__( 'Choose Theme Gradient Color Two', 'jayden' ),
        'id'       => 'color-gra2',
        'type'     => 'color_gradient',
        'default'  => array(
            'from' => '#8C932B',
            'to'   => '#0C652E', 
        ),
    'transparent' => false,
    'required'  => array( 'main_color_jayden', 'equals', '11' ),
    ),

    array(
        'title'     => esc_html__( 'Choose Theme Gradient Color Three', 'jayden' ),
        'id'       => 'color-gra3',
        'type'     => 'color_gradient',
        'default'  => array(
            'from' => '#8C932B',
            'to'   => '#0C652E', 
        ),
    'transparent' => false,
    'required'  => array( 'main_color_jayden', 'equals', '11' ),
    ),

    array(
        'title'     => esc_html__( 'Choose Theme Gradient Color Four', 'jayden' ),
        'id'       => 'color-gra4',
        'type'     => 'color_gradient',
        'default'  => array(
            'from' => '#000000',
            'to'   => '#0C652E', 
        ),
    'transparent' => false,
    'required'  => array( 'main_color_jayden', 'equals', '11' ),
    ),

    array(
        'title'     => esc_html__( 'Choose Theme Gradient Color Five', 'jayden' ),
        'id'       => 'color-gra5',
        'type'     => 'color_gradient',
        'default'  => array(
            'from' => '#8C932B',
            'to'   => '#0C652E', 
        ),
    'transparent' => false,
    'required'  => array( 'main_color_jayden', 'equals', '11' ),
    ),

    array(
        'title'     => esc_html__( 'Choose Theme Gradient Color Six', 'jayden' ),
        'id'       => 'color-gra6',
        'type'     => 'color_gradient',
        'default'  => array(
            'from' => '#232323',
            'to'   => '#0C652E', 
        ),
    'transparent' => false,
    'required'  => array( 'main_color_jayden', 'equals', '11' ),
    ),
)
));

Redux::setSection($opt_name, array(
    'title' => esc_html__('Typography', 'jayden') ,
    'id' => esc_html__('typography1', 'jayden') ,
    'desc'    => esc_html__('You can specify your body and heading font here', 'jayden'),
    'icon' => 'el-text-height',
    'subsection' => false,
    'fields' => array(

        array( 
            'id'          => 'body-typography',
            'type'        => 'typography', 
            'title'       => esc_html__('Body Font', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'output'      => array('body'),
            'units'       =>'px',
            'line-height' => false,
            'subtitle'    => esc_html__('specify the body font properties', 'jayden'),
            'default'     => array(
                'font-weight'  => '400', 
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '18px', 
            ),
        ),
        
         array( 
            'id'          => 'p-typography',
            'type'        => 'typography', 
            'title'       => esc_html__('Paragraph Font', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'output'      => array('p'),
            'units'       =>'px',
            'line-height' => false,
            'subtitle'    => esc_html__('specify the body font properties', 'jayden'),
            
        ),

        array( 
            'id'          => 'h1-typography',
            'type'        => 'typography', 
            'title'       => esc_html__('Heading H1', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('h1'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '64px', 
                'font-weight' => 500,
            ),
        ),

        array( 
            'id'          => 'h2-typography',
            'type'        => 'typography', 
            'title'       => esc_html__('Heading H2', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'output'      => array('h2'),
            'line-height' => false,
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '48px', 
                'font-weight' => 500,
            ),
        ),

        array( 
            'id'          => 'h3-typography',
            'type'        => 'typography', 
            'title'       => esc_html__('Heading H3', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('h3'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '40px', 
                'font-weight' => 500,
            ),
        ),

        array( 
            'id'          => 'h4-typography',
            'type'        => 'typography', 
            'title'       => esc_html__('Heading H4', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('h4'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '36px', 
                'font-weight' => 500,
            ),
        ),

        array( 
            'id'          => 'h5-typography',
            'type'        => 'typography', 
            'title'       => esc_html__('Heading H5', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('h5'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '32px', 
                'font-weight' => 500,
            ),
        ),

        array( 
            'id'          => 'h6-typography',
            'type'        => 'typography', 
            'title'       => esc_html__('Heading H6', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('h6'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '24px', 
                'font-weight' => 500,
            ),
        ),

        array( 
            'id'          => 'title-typography',
            'type'        => 'typography', 
            'title'       => esc_html__('Heading', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('.sub-heading'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '20px',
               
            ),
        ),

        array( 
            'id'          => 'subtitle-typography1',
            'type'        => 'typography', 
            'title'       => esc_html__('Text Body One', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('.text-body-1'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '18px',
            ),
        ),

         array( 
            'id'          => 'subtitle-typography2',
            'type'        => 'typography', 
            'title'       => esc_html__('Text Body Two', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('.text-body-2'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '16px',
            ),
        ),

          array( 
            'id'          => 'subtitle-typography3',
            'type'        => 'typography', 
            'title'       => esc_html__('Text Body Three', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('.text-body-3'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '14px',
            ),
        ),

           array( 
            'id'          => 'subtitle-typography3',
            'type'        => 'typography', 
            'title'       => esc_html__('Text Caption', 'jayden'),
            'google'      => true, 
            'font-backup' => true,
            'line-height' => false,
            'output'      => array('.text-caption'),
            'units'       =>'px',
            'subtitle'    => esc_html__('Typography option with each property can be called individually', 'jayden'),
            'default'     => array(
                'font-family' => 'Rajdhani', 
                'google'      => true,
                'font-size'   => '12px',
            ),
        ),

)
));

Redux::setSection( $opt_name, array(
    'title'  => esc_html__( '404 Page', 'jayden' ),
    'id'     => 'jayden_404_settings',
    'icon'   => 'el el-error',
    'fields' => array(

        array(
            'id'      => '404_page_title',
            'type'    => 'text',
            'title'   => esc_html__( 'Page Title', 'jayden' ),
            'default' => esc_html__( '404 Page', 'jayden' ),
        ),

        array(
            'id'      => '404_heading',
            'type'    => 'text',
            'title'   => esc_html__( 'Main Heading', 'jayden' ),
            'default' => esc_html__( 'Oops! Page Not Found', 'jayden' ),
        ),

        array(
            'id'      => '404_description',
            'type'    => 'textarea',
            'title'   => esc_html__( 'Description Text', 'jayden' ),
            'default' => esc_html__( 'The page you are looking for no longer exists. Let us take you back.', 'jayden' ),
        ),

        array(
            'id'      => '404_button_text',
            'type'    => 'text',
            'title'   => esc_html__( 'Button Text', 'jayden' ),
            'default' => esc_html__( 'Back to Home', 'jayden' ),
        ),

        array(
            'id'      => '404_button_url',
            'type'    => 'text',
            'title'   => esc_html__( 'Button URL', 'jayden' ),
            'default' => home_url('/'),
        ),

    )
));
