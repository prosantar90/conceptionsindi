<?php 
get_header(); ?>

<!-- ========== search starts ========== -->
<div class="container mt-5 px-5 search">
    <div class="row justify-content-center">
        <div class="col-12 col-md-3">
            <?php echo get_search_form(); ?>
        </div>
        <div class="col-12">
            <h1 class="search-title">
                <?php echo $wp_query->found_posts; ?> <?php _e( 'Search Results Found For', 'locale' ); ?>: "<?php the_search_query(); ?>"
            </h1>
        </div>
    </div>
    <div class="search-blog-wrapper container mb-5 pb-5">
        <?php 
        $args = array(
            'post_type' => array('post')
        );
        $the_query = new WP_Query( $args );
        if ( $the_query->have_posts() ) {
        ?>
        <?php /* Start the Loop */ ?>
        <?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
            <div class="card border-0">
                <img class="card-img" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Bologna">
                <div class="card-body">
                    <div class="date mb-4"><?php  echo get_the_date(); ?></div>
                    <h4 class="card-title"><?php echo get_the_title(); ?></h4>
                    <p class="card-text"><?php echo get_the_excerpt();?></p>
                    <a href="<?php the_permalink(); ?>" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                </div>
            </div>
        <?php endwhile; } wp_reset_postdata(); ?>
    </div>
</div>



<?php get_footer(); ?>