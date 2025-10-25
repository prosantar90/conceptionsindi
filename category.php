<?php get_header(); ?>

<?php 
// Check if there are any posts to display
if ( have_posts() ) : ?>
 
<!-- ========== search starts ========== -->
<div class="container mt-5 px-5 search">
    <div class="row justify-content-center">
        <div class="col-12 col-md-3">
            <?php echo get_search_form(); ?>
        </div>
        <div class="col-12">
            <h1 class="cat-title">
                <?php single_cat_title(); ?>
            </h1>
        </div>
    </div>
    <div class="search-blog-wrapper container mb-5 pb-5">
        <?php /* Start the Loop */ ?>
        <?php while ( have_posts() ) : the_post(); ?>
            <div class="card border-0">
                <img class="card-img" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Bologna">
                <div class="card-body">
                    <div class="date mb-4"><?php  echo get_the_date(); ?></div>
                    <h4 class="card-title"><?php echo get_the_title(); ?></h4>
                    <p class="card-text"><?php echo get_the_excerpt();?></p>
                    <a href="<?php the_permalink(); ?>" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php endif; ?>
<?php get_footer(); ?>