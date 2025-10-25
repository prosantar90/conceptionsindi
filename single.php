<?php get_header(); 

if (have_posts()) {
  while (have_posts()) {
      the_post();
?>




      <!-- ========== search starts ========== -->
      <div class="container mt-5 px-5 search">
        <div class="row justify-content-between">
          <div class="col-12 col-md-3">
            
          </div>
          <div class="col-12 col-md-3">
            <?php echo get_search_form(); ?>
          </div>
        </div>
      </div>
      <!-- ========== search ends ========== -->
      <div class="container">
        <!-- ========== header starts ========== -->
        <div class="webzine_header_wrapper text-center py-5">
          <h1 class="display-3 webzine_header">
            <?php the_title();?>
          </h1>
          <div class="Webzine_date_comment">
            <div class="date mr-3">
            <?php echo get_the_date(); ?> 
            </div>
            <a href="#comments" class="comments ml-3">
            <?php echo get_comments_number();?> Comments
            </a>
          </div>
        </div>
        <!-- ========== header ends ========== -->
      </div>
        <!-- ========== body section starts ========== -->
        <div class="webzine_body container">
          <?php the_content();?>
        </div>
        <!-- ========== body section ends ========== -->
        <!-- ========== body section ends ========== -->
        <!-- <div class="webzine_share container my-5 text-center">
          <a class="webxine_share_single_item">
            <i class="fab fa-facebook-f"></i>
            <span>facebook</span>
            <span>10</span>
          </a>
          <a class="webxine_share_single_item">
            <i class="fab fa-facebook-f"></i>
            <span>facebook</span>
            <span>10</span>
          </a>
          <a class="webxine_share_single_item">
            <i class="fab fa-facebook-f"></i>
            <span>facebook</span>
            <span>10</span>
          </a>
        </div> -->
        <!-- ========== body section ends ========== -->

        <?php
          if (comments_open() || get_comments_number()) :
            comments_template();
          endif;
        ?>


<?php 
 } // end while
} // end if


get_footer(); ?>