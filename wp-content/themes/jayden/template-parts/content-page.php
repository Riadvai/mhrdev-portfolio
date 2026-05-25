<div id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
<div class="blog-single-wrap post-wrap">
<?php if ( has_post_thumbnail() ) : ?>
    <div class="image">
        <img class="lazyload" src="<?php echo esc_url( get_the_post_thumbnail_url( get_the_ID(), 'full' ) ); ?>" alt="<?php the_title_attribute(); ?>">
    </div>
<?php endif; ?>
<div class="meta-list">
<div class="meta-item">
    <i class="icon icon-user-solid"></i>
    <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" class="link">
        <?php the_author(); ?>
    </a>
</div>
<div class="meta-item">
    <i class="icon icon-clock-solid"></i>
    <a href="<?php echo esc_url( get_permalink() ); ?>" class="link">
        <?php echo get_the_date( 'F j, Y' ); ?>
    </a>
</div>
<div class="meta-item">
    <i class="icon icon-comment-alt-solid"></i>
    <?php
    $comments_number = get_comments_number();
    if ( $comments_number === 0 ) {
        echo esc_html__( 'No Comments', 'jayden' );
    } elseif ( $comments_number === 1 ) {
        echo esc_html__( '1 Comment', 'jayden' );
    } else {
        echo esc_html( $comments_number ) . esc_html__( ' Comments', 'jayden' );
    }
    ?>
</div>
</div>
<?php the_content(); ?>
<?php wp_link_pages(); ?>
</div>
</div>