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
           <h1 class="page-title-heading"><?php esc_html_e('Search Results For : ' , 'jayden' ); echo get_search_query(); ?></h1>
            <div class="breadcrumbs">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="link"><?php esc_html_e('Home', 'jayden'); ?></a>
                <div>/</div>
                <div><?php esc_html_e( 'Search Results', 'jayden' )?></div>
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
             else : ?>
            <h2><?php esc_html_e( 'Nothing Found', 'jayden' ) ;?></h2>
            <p><?php
                    // If no content, include the "No posts found" template.
                    esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'jayden' ) ;?></p>
            <?php endif; 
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