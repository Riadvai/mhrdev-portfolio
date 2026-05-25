<?php
/*
 * Template Name: Blog Standard With Sidebar
 */

get_header(); ?>

<!-- page-title -->
<div class="page-title">
    <div class="tf-container">
        <div class="text-center">
           <h1 class="page-title-heading"><?php esc_html_e('Blog Standard', 'jayden'); ?></h1>
            <div class="breadcrumbs">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="link"><?php esc_html_e('Home', 'jayden'); ?></a>
                <div>/</div>
                <div><?php esc_html_e('Blog', 'jayden'); ?></div>
            </div>
        </div>
    </div>
</div>
<!-- /page-title -->

 <!-- main-content -->
        <div class="main-content">
            <div class="tf-container">
                <div class="row justify-content-between">
                    <div class="col-lg-7 col-md-8 col-12">
                        <!-- list-blogs -->
                        <div class="list-blogs">
                            <?php
                            $wp_query = new WP_Query($args);
                            while ($wp_query->have_posts()) : $wp_query->the_post(); ?>
                            <div class="blog-item style-1 wow fadeInUp">
    <div class="image">
        <a href="<?php the_permalink(); ?>">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large', array(
                    'class' => 'lazyload',
                    'alt'   => get_the_title()
                ) ); ?>
            <?php endif; ?>
        </a>
    </div>
    <div class="content">
        <?php
        $cat = get_the_category();
        if ( ! empty( $cat ) ) {
            echo '<div class="sub-heading sub">' . esc_html( $cat[0]->name ) . '</div>';
        }
        ?>
        <h4 class="title">
            <a href="<?php the_permalink(); ?>" class="link"><?php the_title(); ?></a>
        </h4>
        <a href="<?php the_permalink(); ?>" class="link btns-links">
            <?php esc_html_e('Read more', 'jayden'); ?>
            <i class="icon icon-arrow-top-right"></i>
        </a>
    </div>
</div>

                            <?php endwhile;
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