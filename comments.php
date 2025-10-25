<?php
/**
 * The template for displaying Comments.
 * The area of the page that contains comments and the comment form.
 */

 /*
 * If the current post is protected by a password and the visitor has not yet
 * entered the password we will return early without loading the comments.
 */
if ( post_password_required() )
return;
?>

<div id="comments" class="comments-area container">

  <?php
    // comment form array argument
    $args = array(
      'fields' => apply_filters(
        'comment_form_default_fields', array(
          // name filed
          'author' => '<div class="row"><div class="col-md-6"><input style="color: #232323;" name="author" class="custom_comment_fields" id="author" placeholder="Name *" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30"' . $aria_req . '/>' .'</div>',
          // email field
          'email' => '<div class="col-md-6"><input style="color: #232323;" id="email" name="email" class="custom_comment_fields" placeholder="Email *"  type="email" value="' . esc_attr($commenter['comment_author_email']) .'" size="30"' . $aria_req . ' />'.'</div>',
        )
      ),
      // comment field
      'comment_field' => '<div class="col-md-12"><textarea class="custom_comment_fields" placeholder="Message *" style= "min-height: 150px; color: #232323;" id ="comment" required="required" maxlength="65525" rows="8" cols="45" name="comment" ></textarea>'.'</div></div>',
      // for comment after
      'comment_notes_after' => '',
      // for comment after
      'comment_notes_before' => '',
      // comment form title
      'title_reply' => '<h2 class="comment_form_header" > <strong> Comments ('.get_comments_number().') </strong> </h2>',
      // comment form submit text
      'label_submit' => 'Post Comment ...'
    );

    //returning the comment form 
    comment_form($args);
  ?>

  <?php
  // You can start editing here -- including this comment!
  if (have_comments()) :
  ?>
    <!-- Comment header starts-->
    <!-- <h2 class="comments-title">
      <?php
        printf( _nx( 'One thought on "%2$s"', '%1$s thoughts on "%2$s"', get_comments_number(), 'comments title', 'twentythirteen' ),
            number_format_i18n( get_comments_number() ), '<span>' . get_the_title() . '</span>' );
      ?>
    </h2> -->
    <!-- Comments header ends -->
    <!-- .comment-list start -->
    <?php the_comments_navigation(); ?>
      <ol class="comment-list">
        <?php
        wp_list_comments(array(
          'style'      => 'ol',
          'short_ping' => true,
          'avatar_size' => 0,
          'callback'=>'format_comment',    
        ));
        ?>
      </ol>
      <!-- .comment-list ends -->

    <?php the_comments_navigation();

    // If comments are closed and there are comments, let's leave a little note, shall we?
    if (!comments_open()) : 
    ?>
      <p class="no-comments"><?php esc_html_e('Comments are closed.', 'test'); ?></p>
    <?php
    endif; 
  endif; // have_comments() close.
  ?>

</div><!-- #comments -->  
