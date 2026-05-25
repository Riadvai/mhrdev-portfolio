<?php
/**
 * The template for displaying Comments.
 *
 * The area of the page that contains comments and the comment form.
 */
if ( post_password_required() )
    return;
?>
<div class="comment-wrap">
    <?php if ( have_comments() ) : ?>
    <h4 class="heading"><?php comments_number( esc_html__('0 Comment', 'jayden'), esc_html__('1 Comment', 'jayden'), esc_html__('% Comments', 'jayden') ); ?></h4>
    <?php
            // Are there comments to navigate through?
            if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
        ?>
        <div class="text-center">
          <ul class="pagination">
            <li>
              <?php 
              paginate_comments_links( 
              array(
              'prev_text' => wp_specialchars_decode('<i class="fa fa-angle-left"></i>',ENT_QUOTES),
              'next_text' => wp_specialchars_decode('<i class="fa fa-angle-right"></i>',ENT_QUOTES),
              ));  
              ?>
            </li> 
          </ul>
        </div>
        <?php endif; ?>
        
        <?php endif; ?>
    <?php
        wp_list_comments( array(
            'callback' => 'jayden_comment_callback',
            
        ) );
        ?>

        <?php if ( ! comments_open() && get_comments_number() ) : ?>
        <p class="no-comments"><?php echo esc_html__( 'Comments are closed.' , 'jayden' ); ?></p>
        <?php endif; ?> 

</div>
<div class="post-comment" id="post-comment">
 <?php
if ( is_singular() ) wp_enqueue_script( 'comment-reply' );

$commenter = wp_get_current_commenter();

comment_form( array(
    'class_form' => 'form-comment',
    'title_reply_before'=> '<h4 class="heading">',                
    'title_reply'=> esc_html__( 'Post a Comment', 'jayden' ),
    'title_reply_after'=> '</h4>',
    'comment_notes_before' => '',
    'comment_notes_after' => '',
    'submit_button' => '<button name="%1$s" type="submit" id="%2$s" class="text-body-2 fw-medium">%4$s <i class="icon icon-arrow-top-right"></i></button>',
    'fields' => array(
        'author' =>
            '<fieldset class="fiel-name">' .
                '<label class="text-xs-2">Your name</label>' .
                '<input type="text" name="author" placeholder="Enter the Name" value="' . esc_attr( $commenter['comment_author'] ) . '" aria-required="true" required>' .
            '</fieldset>',
        'email' =>
            '<fieldset class="fiel-mail">' .
                '<label class="text-xs-2">Your Email</label>' .
                '<input type="email" name="email" placeholder="Enter the Email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" aria-required="true" required>' .
            '</fieldset>',
    ),
    'comment_field' =>
        '<fieldset class="fiel-text">' .
            '<label class="text-xs-2">Comment</label>' .
            '<textarea name="comment" placeholder="Enter your commments" aria-required="true" required></textarea>' .
        '</fieldset>',
    'label_submit' => esc_html__( 'Post Comment', 'jayden' ),
) );
?>

</div>