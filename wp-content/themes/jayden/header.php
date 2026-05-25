<?php
/**
 * Header file for the jayden WordPress default theme.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package jayden
 */

?>
<!DOCTYPE html>
<!--[if IE 8]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!-->
<html <?php language_attributes(); ?>>
<!--<![endif]-->

    <!-- Basic Page Needs -->
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <!--[if IE ]><meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1"><![endif]-->
    <meta name="description" content="Jayden">

    <meta name="keywords" content="">
    <meta name="author" content="wordpressriver.com">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <video class="body-overlay" muted autoplay loop playsinline>
        <source src="<?php echo esc_url( get_template_directory_uri() . '/images/bg-3d/video-6.mp4' ); ?>" type="video/mp4">
    </video>