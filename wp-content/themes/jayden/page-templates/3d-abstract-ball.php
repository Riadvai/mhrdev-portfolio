<?php
/*
 * Template Name: 3D Abstract Ball Background
 */
get_header(); ?>

<video class="body-overlay" muted autoplay loop playsinline >
    <source src="<?php echo esc_url( get_template_directory_uri() . '/images/bg-3d/video2.mp4' ); ?>" type="video/mp4">
</video>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post();       
  the_content(); // displays whatever you wrote in the wordpress editor
  endwhile; endif; //ends the loop
 ?>

<?php get_footer(); ?>
