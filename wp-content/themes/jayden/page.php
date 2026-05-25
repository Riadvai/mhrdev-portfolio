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
             <h1 class="page-title-heading"><?php the_title(); ?></h1>
            <div class="breadcrumbs">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="link"><?php esc_html_e('Home', 'jayden'); ?></a>
                <div>/</div>
                <div><?php the_title(); ?></div>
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
                <div class="blog-single-wrap">
                    <?php
                    while ( have_posts() ) :
                    the_post();

                    get_template_part( 'template-parts/content', 'page' );

                    endwhile; // End of the loop. ?>
                    
                     <?php
                        $post_tags = get_the_tags(); 
                        if ( $post_tags ) : ?>
                            <div class="entry-footer">
                                <div class="tags-links">
                                    <h6><?php esc_html_e( 'Tags:', 'jayden' ); ?></h6>
                                    <ul class="list-tags flex-wrap">
                                        <?php foreach( $post_tags as $tag ) : ?>
                                            <li>
                                                <a class="text-body-2" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">
                                                    <?php echo esc_html( $tag->name ); ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php
                        if ( comments_open() || get_comments_number() ) :
                            comments_template();
                        endif;
                    ?>

                    
                </div>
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