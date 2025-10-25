<?php 
/* Template Name: Webzine Template */
get_header(); ?>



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
      <!-- ========== slider starts ========== -->
        <div class="slick-carousel-blog-wrapper container mb-5 pb-5">
          <div class="blog_contols justify-content-between">
            <div class="pl-3">
              <h1 class="rblog-header">
              <?php echo get_post_meta($post->ID, 'top_secion_text', true ) ?>
              </h1>
            </div>
            <div class="d-flex justify-content-center align-items-center">
              <div class="sbprev">
                  <i class="fas fa-chevron-left"></i>
                </div>
                <div class="sbnxt">
                  <i class="fas fa-chevron-right"></i>
              </div>
            </div>
          </div>
          <section id="recent_blogs">
          <?php
            $args = array(
              'post_type' => array('post')
            );
            $the_query = new WP_Query( $args );
            $recent_count = 1;
            if ( $the_query->have_posts() ) {
	            while ( $the_query->have_posts() && $recent_count < 7 ) {
                $the_query->the_post(); ?>
                <div class="card border-0">
                    <img class="card-img" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Bologna">
                  <div class="card-body">
                    <div class="date mb-4"><?php  echo get_the_date(); ?></div>
                    <h4 class="card-title"><?php echo get_the_title(); ?></h4>
                    <p class="card-text"><?php echo get_the_excerpt();?></p>
                    <a href="<?php the_permalink(); ?>" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              <?php
              $recent_count+=1 ;
              } // end while
            } // endif
            // Reset Post Data
            wp_reset_postdata();
          ?>
          </section>
        </div>
      <!-- ========== slider ends ========== -->
      <!-- ========== paralax starts ========== -->
        <div class="paralax_section" style="background-image: linear-gradient(90deg, rgba(0, 0, 0, 0.144), rgba(0, 0, 0, 0.144)), url('<?php echo get_post_meta($post->ID, 'webzine_portfolio_background_image', true ) ?>');">
          <div class="container h-100">
            <div class="row h-100 justify-content-center">
              <div class="col-12 col-md-6">
                <div class="paralax_section_inner d-flex justify-content-md-center justify-content-end align-items-center flex-column h-100">
                  <h3>
                    <em>
                    <?php echo get_post_meta($post->ID, 'webzine_portfolio_header_1', true ) ?>
                    </em>
                  </h3>
                  <a href="<?php echo get_post_meta($post->ID, 'webzine_portfolio_btn_1_link', true ) ?>" type="button" class="btn btn-primary mt-3 py-3 px-5"><?php echo get_post_meta($post->ID, 'webzine_portfolio_btn_1_text', true ) ?></a>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <div class="paralax_section_inner d-flex justify-content-md-center align-items-center flex-column h-100">
                  <h3>
                    <em>
                    <?php echo get_post_meta($post->ID, 'webzine_portfolio_header_2', true ) ?>
                    </em>
                  </h3>
                  <a href="<?php echo get_post_meta($post->ID, 'webzine_portfolio_btn_2_link', true ) ?>" type="button" class="btn btn-primary mt-3 py-3 px-5"><?php echo get_post_meta($post->ID, 'webzine_portfolio_btn_2_text', true ) ?></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <!-- ========== paralax ends ========== -->
      <!-- ========== slider with header starts ========== -->
      <?php 
        $tests = get_post_meta($post->ID, 'webzine_section_lists', true );
        foreach($tests as $test){
        $title = $test['title'];
        $term_name = $test['webzine_section_lists_tag'];
        $args = array(
                  'category_name' => $term_name,
                  'posts_per_page' => 6, 
        );
        $the_query = new WP_Query( $args );
        if ( $the_query->have_posts() ) {
        ?>
        <div class="slider-sections my-5 pt-5 px-5 container">
          <div class="blog-slider-header">
            <div class="blog-slider-header-text">
            <?php echo $title; ?>
            <?php
              $cat_id = get_cat_ID( $term_name );
              $cat_url = get_category_link( $cat_id );
              ?>
            </div>
            <a href="<?php echo $cat_url; ?>" class="blog-slider-header-link">
              See All in <?php echo $term_name; ?>
            </a>
          </div>
        </div>
        <div class="slick-carousel-blog-wrapper container mb-5 pb-5">
          <div class="blog_contols">
            <div class="sbprev-<?php echo $term_name; ?>">
                <i class="fas fa-chevron-left"></i>
              </div>
              <div class="sbnxt-<?php echo $term_name; ?>">
                <i class="fas fa-chevron-right"></i>
            </div>
          </div>
          <section id="<?php echo $term_name; ?>">

          <?php
            while ( $the_query->have_posts() ) {
              $the_query->the_post();
              ?>

              <div class="card border-0">
                  <img class="card-img" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Bologna">
                <div class="card-body">
                  <div class="date mb-4"><?php  echo get_the_date(); ?></div>
                  <h4 class="card-title"><?php echo get_the_title(); ?></h4>
                  <p class="card-text"><?php echo get_the_excerpt();?></p>
                  <a href="<?php the_permalink(); ?>" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                </div>
              </div>

              <?php
            } 
            ?>
              </section>
            </div>
            <?php
          } 
          wp_reset_postdata();
          wp_reset_query();
        }
      ?>
      <!-- ========== slider with header ends ========== -->

      <!-- ========== slider with header starts ========== -->
      <!-- <div class="slider-sections my-5 pt-5 px-5 container">
          <div class="blog-slider-header">
            <div class="blog-slider-header-text">
             Home + Interior
            </div>
            <a href="" class="blog-slider-header-link">
              See All in Iterior
            </a>
          </div>
        </div>
        <div class="slick-carousel-blog-wrapper container mb-5 pb-5">
          <div class="blog_contols">
            <div class="sbprev">
                <i class="fas fa-chevron-left"></i>
              </div>
              <div class="sbnxt">
                <i class="fas fa-chevron-right"></i>
            </div>
          </div>
          <section class="slick-carousel-blog">
              <div class="card border-0">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                  <div class="card-body">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
              </div>
              <div class="card border-0">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                  <div class="card-body">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              <div class="card border-0">
                <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                <div class="card-body">
                  <div class="date mb-4">Oct 20, 2020</div>
                  <h4 class="card-title">Pasta with Prosciutto</h4>
                  <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                  <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                </div>
              </div>
              <div class="card border-0">
                <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                <div class="card-body">
                  <div class="date mb-4">Oct 20, 2020</div>
                  <h4 class="card-title">Pasta with Prosciutto</h4>
                  <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                  <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                </div>
              </div>
              <div class="card border-0">
                <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                <div class="card-body">
                  <div class="date mb-4">Oct 20, 2020</div>
                  <h4 class="card-title">Pasta with Prosciutto</h4>
                  <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                  <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                </div>
              </div>
              <div class="card border-0">
                <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                <div class="card-body">
                  <div class="date mb-4">Oct 20, 2020</div>
                  <h4 class="card-title">Pasta with Prosciutto</h4>
                  <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                  <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                </div>
              </div>
          </section>
        </div> -->
        <!-- ========== slider with header ends ========== -->

        <!-- ========== slider with header starts ========== -->
      <!-- <div class="slider-sections my-5 pt-5 px-5 container">
        <div class="blog-slider-header">
          <div class="blog-slider-header-text">
            Home + Interior
          </div>
          <a href="" class="blog-slider-header-link">
            See All in Iterior
          </a>
        </div>
      </div>
      <div class="slick-carousel-blog-wrapper container mb-5 pb-5">
        <div class="blog_contols">
          <div class="sbprev">
              <i class="fas fa-chevron-left"></i>
            </div>
            <div class="sbnxt">
              <i class="fas fa-chevron-right"></i>
          </div>
        </div>
        <section class="slick-carousel-blog">
            <div class="card border-0">
                <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                <div class="card-body">
                  <div class="date mb-4">Oct 20, 2020</div>
                  <h4 class="card-title">Pasta with Prosciutto</h4>
                  <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                  <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                </div>
            </div>
            <div class="card border-0">
                <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                <div class="card-body">
                  <div class="date mb-4">Oct 20, 2020</div>
                  <h4 class="card-title">Pasta with Prosciutto</h4>
                  <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                  <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                </div>
              </div>
            <div class="card border-0">
              <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
              <div class="card-body">
                <div class="date mb-4">Oct 20, 2020</div>
                <h4 class="card-title">Pasta with Prosciutto</h4>
                <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
              </div>
            </div>
            <div class="card border-0">
              <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
              <div class="card-body">
                <div class="date mb-4">Oct 20, 2020</div>
                <h4 class="card-title">Pasta with Prosciutto</h4>
                <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
              </div>
            </div>
            <div class="card border-0">
              <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
              <div class="card-body">
                <div class="date mb-4">Oct 20, 2020</div>
                <h4 class="card-title">Pasta with Prosciutto</h4>
                <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
              </div>
            </div>
            <div class="card border-0">
              <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
              <div class="card-body">
                <div class="date mb-4">Oct 20, 2020</div>
                <h4 class="card-title">Pasta with Prosciutto</h4>
                <p class="card-text">I love quick, simple pasta dishes, and this is one of my favorite.</p>
                <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
              </div>
            </div>
        </section>
      </div> -->
      <!-- ========== slider with header ends ========== -->
      <!-- ========== Multiple blogs starts ========== -->

      <!-- <div class="Mcard container my-5 p-5">
        <div class="row">
          <div class="col-12 col-md-6">
            <div class="Mblog-header">
              Editor's Choice
            </div>
            
            <div class="card border-0 my-5">
              <div class="row">
                <div class="col-4">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                </div>
                <div class="col-8 p-0">
                  <div class="card-body m-0 pl-0 pt-0">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem voluptates debitis, velit unde voluptatem ab iusto exercitationem soluta dolore consequatur.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="card border-0 my-5">
              <div class="row">
                <div class="col-4">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                </div>
                <div class="col-8 p-0">
                  <div class="card-body m-0 pl-0 pt-0">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem voluptates debitis, velit unde voluptatem ab iusto exercitationem soluta dolore consequatur.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              </div>
            
            <div class="card border-0 my-5">
              <div class="row">
                <div class="col-4">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                </div>
                <div class="col-8 p-0">
                  <div class="card-body m-0 pl-0 pt-0">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem voluptates debitis, velit unde voluptatem ab iusto exercitationem soluta dolore consequatur.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              </div>
            </div>
           
            <div class="card border-0 my-5">
              <div class="row">
                <div class="col-4">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                </div>
                <div class="col-8 p-0">
                  <div class="card-body m-0 pl-0 pt-0">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem voluptates debitis, velit unde voluptatem ab iusto exercitationem soluta dolore consequatur.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              </div>
            </div>
           
          </div>
          <div class="col-12 col-md-6">
            <div class="Mblog-header">
              People Choice
            </div>
            
            <div class="card border-0 my-5">
              <div class="row">
                <div class="col-4">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                </div>
                <div class="col-8 p-0">
                  <div class="card-body m-0 pl-0 pt-0">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem voluptates debitis, velit unde voluptatem ab iusto exercitationem soluta dolore consequatur.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              </div>
            </div>
        
            <div class="card border-0 my-5">
              <div class="row">
                <div class="col-4">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                </div>
                <div class="col-8 p-0">
                  <div class="card-body m-0 pl-0 pt-0">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem voluptates debitis, velit unde voluptatem ab iusto exercitationem soluta dolore consequatur.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="card border-0 my-5">
              <div class="row">
                <div class="col-4">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                </div>
                <div class="col-8 p-0">
                  <div class="card-body m-0 pl-0 pt-0">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem voluptates debitis, velit unde voluptatem ab iusto exercitationem soluta dolore consequatur.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              </div>
            </div>
        
            <div class="card border-0 my-5">
              <div class="row">
                <div class="col-4">
                  <img class="card-img" src="https://s3.eu-central-1.amazonaws.com/bootstrapbaymisc/blog/24_days_bootstrap/pasta.jpg" alt="Bologna">
                </div>
                <div class="col-8 p-0">
                  <div class="card-body m-0 pl-0 pt-0">
                    <div class="date mb-4">Oct 20, 2020</div>
                    <h4 class="card-title">Pasta with Prosciutto</h4>
                    <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Rem voluptates debitis, velit unde voluptatem ab iusto exercitationem soluta dolore consequatur.</p>
                    <a href="#" class="btn p-0">Read More <span style="font-size: 2.5rem">&#8594;</span></a>
                  </div>
                </div>
              </div>
            </div>
    
          </div>  
        </div>
      </div> -->
      <!-- ========== Multiple blogs ends ========== -->
        <!-- ========== paralax starts ========== -->
        <div class="paralax_section" style="background-image: linear-gradient(90deg, rgba(0, 0, 0, 0.144), rgba(0, 0, 0, 0.144)), url('<?php echo get_post_meta($post->ID, 'colaborate_section_background_image', true ) ?>');">
          <div class="container h-100">
            <div class="row h-100 justify-content-center">
              <div class="col-12 h-100">
                <div class="paralax_section_inner2 d-flex justify-content-md-center justify-content-center align-items-center flex-column h-100">
                  <strong>
                    <h3>
                    <?php echo get_post_meta($post->ID, 'colaborate_section_header', true ) ?>
                    </h3>
                  </strong>
                  <a href="<?php echo get_post_meta($post->ID, 'colaborate_section_btn_link', true ) ?>" type="button" class="btn btn-primary mt-3 py-3 px-5"><?php echo get_post_meta($post->ID, 'colaborate_section_btn_text', true ) ?></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      <!-- ========== paralax ends ========== -->

<div class="container">
  <?php if(get_post_meta($post->ID, 'insta_secion_text', true ) ){ ?>
  <div class="container">
    <h2 class="insta__header circle-circle"><?php echo get_post_meta($post->ID, 'insta_secion_text', true ) ?><span>&nbsp;</span> </h3>
  </div>
  <?php } ?>
  <?php 
    echo do_shortcode('[instagram-feed]'); 
    // echo do_shortcode('[jr_instagram id="2"]');
  ?>
</div>


  
<?php get_footer(); ?>