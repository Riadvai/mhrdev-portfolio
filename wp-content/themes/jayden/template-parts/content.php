<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package jayden
 */
?>
<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<div class="blog-item style-1 wow fadeInUp">
    <div class="image">
        <?php if ( has_post_thumbnail() ) : ?>
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail( 'full', array( 'class' => 'lazyload', 'alt' => get_the_title() ) ); ?>
            </a>
        <?php endif; ?>
    </div>
    <div class="content">
        <div class="sub-heading sub">
            <?php 
            $categories = get_the_category();
            if ( ! empty( $categories ) ) {
                echo esc_html( $categories[0]->name );
            }
            ?>
        </div>
        <h4 class="title">
            <span><?php if ( is_sticky() ) : ?><i class="icon icon-ribbon-solid"></i><?php endif; ?></span>
            <a href="<?php the_permalink(); ?>" class="link">
                <?php the_title(); ?>
            </a>
        </h4>
        <a href="<?php the_permalink(); ?>" class="link btns-links">
            <?php esc_html_e( 'Read more', 'jayden' ); ?>
            <i class="icon icon-arrow-top-right"></i>
        </a>
    </div>
</div>

</div>
