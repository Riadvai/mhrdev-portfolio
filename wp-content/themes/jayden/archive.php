<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package jayden
 */ 
get_header(); ?>
  

<!-- page-title -->
<div class="page-title">
    <div class="tf-container">
        <div class="text-center">
           <h1 class="page-title-heading"><?php
            if ( is_day() ) :
                esc_html_e( 'Daily Archives: ', 'jayden' );
            
            elseif ( is_month() ) :
                esc_html_e( 'Monthly Archives: ', 'jayden' );
            
            
            elseif ( is_year() ) :
                esc_html_e( 'Yearly Archives: ', 'jayden' );
            
            endif;
            
            if ( is_day() ) :
                echo esc_html( get_the_date('F j, Y') );
            
            elseif ( is_month() ) :
                echo esc_html( get_the_date('F Y') );
            
            elseif ( is_year() ) :
                echo esc_html( get_the_date('Y') );
            
            else :
                esc_html_e( 'Archives', 'jayden' );
            
            endif;
                ?></h1>
            <div class="breadcrumbs">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="link"><?php esc_html_e('Home', 'jayden'); ?></a>
                <div>/</div>
                <div><?php esc_html_e('Archives', 'jayden'); ?></div>
            </div>
        </div>
    </div>
</div>
<!-- /page-title -->
<!-- main-content -->
<div class="main-content">
    <div class="tf-container">
         <?php if ( is_active_sidebar( 'main-sidebar' ) ) : { ?>
            <div class="row justify-content-between">
        <?php } else : ?>
            <div class="row justify-content-center">
        <?php endif; ?>
            <div class="col-lg-7 col-md-8 col-12">
            
                <!-- list-blogs -->
                <div class="list-blogs">
                <?php 
                    if ( have_posts() ) : 
                        while ( have_posts() ) : the_post();

                            get_template_part( 'template-parts/content', 'single' );

                    endwhile; 
                    endif; 
                ?>
                </div>
                <?php jayden_pagination(); ?>
            </div>
           <!-- Start Sidebar -->
            <?php if ( is_active_sidebar( 'main-sidebar' ) ) : ?>
                <?php get_sidebar(); ?>
            <?php endif; ?>
            <!-- End Start Sidebar -->
        </div>
    </div>
</div>
<!-- /main-content -->
<?php get_footer(); ?>