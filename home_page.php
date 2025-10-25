<?php 
/* Template Name: Home Template 2 */
get_header(); ?>

        <!-- ========== Slider starts ========== -->
        <div class="slider_head">
          <div
            id="carouselheader"
            class="carousel slide"
            data-ride="carousel"
          >
            <ol class="carousel-indicators">
              <li
                data-target="#carouselheader"
                data-slide-to="0"
                class="active"
              ></li>
              <li data-target="#carouselheader" data-slide-to="1"></li>
              <li data-target="#carouselheader" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner fullheight">
            <?php
              $list_item = get_post_meta( $post->ID, 'top_id', true);
              if ( !empty( $list_item ) ) {
                $i=0;
                foreach( $list_item as $name ) {
                  
            ?>
              <div class="carousel-item <?php if($i==0) {echo "active";}?>">
                <img src="<?php echo $name['top_background'];?>" class="d-block w-100 h-80vh h-50vh" alt="..." />
                <div class="carousel-caption text-left">
                  <!-- <div class="row"> -->
                    <!-- <div class="col-lg-6 pt-3 d-flex justify-content-center flex-column"> -->
                      <h1 class=" display-1 "><?php echo $name['top_heading'];?>
                      </h1>
                      <h4><?php echo html_entity_decode($name['top_sub_heading']);?></h4>
                      <div class="button">
                        <?php if ($name['top_section_buuton_1']) { ?>
                          <a href="<?php echo $name['top_section_buuton_1_link'];?>" type="button" class="btn btn-primary mr-2 "><?php echo $name['top_section_buuton_1'];?></a>
                        <?php } ?>
                        <?php if ($name['top_section_buuton_2']) { ?>
                          <a href="<?php echo $name['top_section_buuton_2_link'];?>" type="button" class="btn btn-primary mr-2 "><?php echo $name['top_section_buuton_2'];?></a>
                        <?php } ?>
                        <?php if ($name['top_section_buuton_large']) { ?>
                          <a href="<?php echo $name['top_section_buuton_large_link'];?>" type="button" class="btn btn-light"><?php echo $name['top_section_buuton_large'];?></a>
                        <?php } ?>
                      </div>
                    <!-- </div> -->
                    <!-- <div class="col-lg-6 d-flex justify-content-center align-items-center">
                      <div class="header_slider_form" style="">
                        <h4 style="">MEET A DESIGNER</h4>
                        <?php 
                        // echo do_shortcode('[contact-form-7 id="73" title="Pop up form"]');
                         ?>
                      </div>
                    </div> -->
                  <!-- </div> -->
                  
                </div>
              </div>
            <?php
                $i++;
                }
              }
            ?>
            </div>
            <a class="carousel-control-prev" href="#carouselheader" role="button" data-slide="prev">
                      <i class="fas fa-chevron-left"></i>
              
              <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#carouselheader" role="button" data-slide="next">
                      <i class="fas fa-chevron-right"></i>
              <span class="sr-only">Next</span>
            </a>
          </div>
        </div>
        <!-- ========== slider ends ========== -->
      </header>
      <!-- ========== Header ends ========== -->
      <!-- ========== Main body sections starts ========== -->
      <section class="main_body">
       <!-- ========== Features sections starts ========== -->
       <div class="features">
        <div class="container">
          <div class="row">
          <?php
              $list_item = get_post_meta( $post->ID, 'feature_id', true);
              if ( !empty( $list_item ) ) {
                $i=0;
                foreach( $list_item as $name ) {
                  
          ?>
            <div class=" col-md-2 col-6 mobile-padd-30">
              <div class="features_block">
                <img
                  src="<?php echo $name['feature_icon'];?>"
                  alt="guarantee png"
                  class="features_img"
                />
                <p class="features_desc text-center mt-4"><?php echo $name['title']; ?></p>
              </div>
            </div>

          <?php 
                }
              }
          ?>
          </div>
        </div>
      </div>
        <!-- ========== Features sections ends ========== -->
        <!-- ========== About section strats ========== -->
        <div class="about" id="about" style=" background: linear-gradient(
      0deg,
      rgba(255, 255, 255, 0.5),
      rgba(255, 255, 255, 0.5)
    ),
    linear-gradient(
      360deg,
      rgba(255, 255, 255, 0.98) 10.38%,
      rgba(255, 255, 255, 0) 100%
    ),
    url('<?php echo get_post_meta( $post->ID, 'about_background', true); ?>')">
          <div class="container text-center">
            <!-- ========== About section Header ========== -->
            <h3 class="about_header circle-circle"><?php echo get_post_meta( $post->ID, 'about_heading', true); ?><span>&nbsp;</span></h3>
            <!-- ========== About section Describtion ========== -->
            <span class="about_desc">
              <?php echo get_post_meta( $post->ID, 'about_content', true); ?>
            </span>
          </div>
        </div>
        <!-- ========== About section ends ========== -->
        <!-- ========== Services section starts ========== -->
        <div class="services">
          <div class="container text-center">
            <!-- ========== Services section header ========== -->
            <h3 class="services_header circle-circle"><?php echo get_post_meta( $post->ID, 'services_heading', true); ?><span>&nbsp;</span></h3>
            <!-- ========== Services section wrapper ========== -->
            <?php
              $list_item = get_post_meta( $post->ID, 'services_id', true);
              if ( !empty( $list_item ) ) {
            ?>
            <div class="services_wrapper">
              <!-- ========== Services section first row ========== -->
              <!-- <div class="row first justify-content-center"> -->
              <div class="row first">
                <!-- ========== Services section Single block ========== -->
                <?php
                  $i = 0;
                  foreach( $list_item as $name ) {
                ?>
                <div class="col-md-4 col-lg-2 col-6 p-4 column <?php if($i % 5 == 0){ echo 'offset-lg-1';}?>">
                  <div class="services_block">
                    <img
                      src="<?php echo $name['service_icon'];?>"
                      alt="<?php echo $name['title'];?>"
                      class="services_img"
                    />
                    <p class="services_desc"><?php echo $name['title'];?></p>
                  </div>
                </div>   
                <?php
                $i++;
                  }
                ?>             
              </div>
            </div>
            <?php 
              }
            ?>
        </div>
    </div>
        <!-- ========== Services section ends ========== -->
        <!-- ========== Why we section starts ========== -->
        <div class="whyWe text-center">
          <div class="container-fluid ">
            <!-- ========== Why we section Header ========== -->
            <div class="whyWe_header_wrapper">
              <h3 class="whyWe_header"><?php echo  get_post_meta( $post->ID, 'capabilities_heading', true); ?><span>&nbsp;</span></h3>
            </div>
              <!-- ========== Why we section wrapper ========== -->
            <?php
              $list_item = get_post_meta( $post->ID, 'capabilities_id', true);
              if ( !empty( $list_item ) ) {
            ?>
            <div class="whyWe_wrapper text-left">
              <!-- ========== Why we section row first ========== --> 
              <div class="row justify-content-left">
                <!-- ========== Why we section single block ========== -->
                <?php
                  $i=1;
                  foreach( $list_item as $name ) {
                ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                  <div class="whyWe_block">
                    <div class="row">
                      <div class="col-3 p-0">
                        <div class="whyWe_circle">
                          <span><?php echo $i;?></span>
                        </div>
                      </div>
                      <div class="col-9">
                        <div class="whyWe_desc">
                          <h5 class="whyWe_desc_header"><?php echo $name['title'];?></h5>
                          <p class="whyWe_desc_para"><?php echo $name['capabilities_description'];?></p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <?php
                  $i++;
                  }
                ?>
              </div>
            </div>
            <?php 
              }
            ?>
          </div>
        </div>
        <!-- ========== Why we section ends ========== -->
        <!-- ========== How we work section starts ========== -->
        <div class="howWeWork">
          <div class="container ">
            <!-- ========== How we work section Header ========== -->
            <h3 class="howWeWork_header circle-circle"><?php echo  get_post_meta( $post->ID, 'work_heading', true); ?> <span>&nbsp;</span></h3>
             <!-- ========== How we work section Wrapper ========== -->
            <div class="howWeWork_wrapper">
              <!-- ========== How we work section Image 1 steps ========== -->
              <!-- <img src="assets/images/Group 64.svg" alt="" class="HowWeWork_img"> -->
              <div class="steps">
                <img src="<?php echo  get_post_meta( $post->ID, 'work_step_1_image', true); ?>" alt="" id="knowTheClient">
                <img src="<?php echo  get_post_meta( $post->ID, 'work_step_arrow_image', true); ?>" alt="" class="arrow">
                <img src="<?php echo  get_post_meta( $post->ID, 'work_step_2_image', true); ?>" alt="" id="DoTheDesign">
                <img src="<?php echo  get_post_meta( $post->ID, 'work_step_arrow_image', true); ?>" alt="" class="arrow">
                <img src="<?php echo  get_post_meta( $post->ID, 'work_step_3_image', true); ?>" alt="" id="executation">
                <img src="<?php echo  get_post_meta( $post->ID, 'work_step_arrow_image', true); ?>" alt="" class="arrow">
                <img src="<?php echo  get_post_meta( $post->ID, 'work_step_4_image', true); ?>" alt="" id="qualityCheck">
              </div>

              <!-- ========== How we work section image 2 handover ========== -->
              <img src="<?php echo  get_post_meta( $post->ID, 'work_step_5_image', true); ?>" alt="" class="HowWeWork_img_handover" id="handover">
            </div>
           <!-- ========== How we work section dsecription ========== -->
            <div class="howWeWork_desc">
              <!-- <h2 class="circle-circle"><span>&nbsp;</span></h2> -->
              <!-- ========== How we work section Description header ========== -->
              <div id="knowTheClient-decs" class="fadeInUp">
                <h5 class="howWeWork_desc_header"><?php echo  get_post_meta( $post->ID, 'work_step_1_title', true); ?></h5>
                <!-- ========== How we work section description paragraph ========== -->
                <span class="howWeWork_desc_para"><?php echo  get_post_meta( $post->ID, 'work_step_1_content', true); ?></span>
              </div>
              <div id="DoTheDesign-desc" class="fadeInUp">
                <h5 class="howWeWork_desc_header"><?php echo  get_post_meta( $post->ID, 'work_step_2_title', true); ?></h5>
                <!-- ========== How we work section description paragraph ========== -->
                <span class="howWeWork_desc_para"><?php echo  get_post_meta( $post->ID, 'work_step_2_content', true); ?></span>
              </div>
              <div id="executation-desc" class="fadeInUp">
                <h5 class="howWeWork_desc_header"><?php echo  get_post_meta( $post->ID, 'work_step_3_title', true); ?></h5>
                <!-- ========== How we work section description paragraph ========== -->
                <span class="howWeWork_desc_para"><?php echo  get_post_meta( $post->ID, 'work_step_3_content', true); ?></span>
              </div>
              <div id="qualityCheck-desc" class="fadeInUp">
                <h5 class="howWeWork_desc_header"><?php echo  get_post_meta( $post->ID, 'work_step_4_title', true); ?></h5>
                <!-- ========== How we work section description paragraph ========== -->
                <span class="howWeWork_desc_para"><?php echo  get_post_meta( $post->ID, 'work_step_4_content', true); ?></span>
              </div>
              <div id="handover-desc" class="fadeInUp">
                <h5 class="howWeWork_desc_header"><?php echo  get_post_meta( $post->ID, 'work_step_5_title', true); ?></h5>
                <!-- ========== How we work section description paragraph ========== -->
                <span class="howWeWork_desc_para"><?php echo  get_post_meta( $post->ID, 'work_step_5_content', true); ?></span>
              </div>
            </div>
          </div>
        </div>
        <!-- ========== How we work section ends ========== -->
        <!-- ========== Projects section starts ========== -->
        <div class="projects">
          <div class="container">
            <!-- ========== Projects section header ========== -->
            <h3 class="projects_header circle-circle"><?php echo  get_post_meta( $post->ID, 'projects_heading', true); ?><span>&nbsp;</span></h3>
            <!-- ========== Projects section Subheader ========== -->
            <h5 class="projects_subheader"><?php echo  get_post_meta( $post->ID, 'projects_sub_heading', true); ?></h5>
            <!-- ========== Projects section wrapper ========== -->
            <?php
              $list_item = get_post_meta( $post->ID, 'projects_id', true);
              if ( !empty( $list_item ) ) {
            ?>
            <div class="projects_wrapper text-center">
              <div class="row">
            <?php
             foreach( $list_item as $name ) {
            ?>
                <!-- ========== Projects section single block ========== -->
                <div class="col-md-12 col-lg-6 mb-5">
                  <div class="projects_block">
                    <img src="<?php echo $name['project_img'] ?>" alt="">
                    <div class="cover">
                      <div class="line1">&nbsp;</div>
                      <div class="line2">&nbsp;</div>
                      <div class="line3">&nbsp;</div>
                      <div class="line4">&nbsp;</div>
                      <div class="para"><h2><?php echo $name['project_name'] ?></h2> <h4><?php echo $name['project_owner'] ?></h4> </div>
                    </div>
                  </div>
                </div>
                
            <?php
             }
            ?>
              </div>
              <a href="<?php echo  get_post_meta( $post->ID, 'projects_button_link', true); ?>" class="btn btn-primary btn-lg "><?php echo  get_post_meta( $post->ID, 'projects_button_text', true); ?></a>
            </div>
            <?php
              }
            ?>
          </div>
        </div>
        <!-- ========== Projects section ends ========== -->
        <!-- ========== Testimonials section starts ========== -->
        <div class="testimonials">
          <div class="container">
          <!-- ========== Testimonials section Header ========== -->
            <h3 class="testimonials_header circle-circle"><?php echo  get_post_meta( $post->ID, 'testimonial_heading', true); ?><span>&nbsp;</span></h3>
          <!-- ========== Testimonials section Wrapper ========== -->
            <div class="testimonials_wrapper">
          <!-- ========== Testimonials section slider ========== -->
          <?php
              $list_item = get_post_meta( $post->ID, 'testimonial_id', true);
              if ( !empty( $list_item ) ) {
            ?>
                <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                  <div class="carousel-inner">
                  <?php
                    $i=0;
                    foreach( $list_item as $name ) {
                  ?>
                    <div class="carousel-item <?php if($i==0){echo "active";}?>">
                      <img src="<?php echo $name['testimonial_img']?>" class="d-block w-100 h-445" alt="...">
                      <div class="carousel-caption">
                          <h1 class=" display-1"><i class="fas fa-quote-left"></i>
                          </h1>
                          <h4><?php echo $name['testimonial_content']?> </h4>
                        <h4 class="author"><?php echo $name['title']?></h4>
                      </div>
                    </div>
                  <?php
                  $i++;
                    }
                  ?>
                  </div>
                  <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                      <i class="fas fa-chevron-left"></i>
                    <span class="sr-only">Previous</span>
                  </a>
                  <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                      <i class="fas fa-chevron-right"></i>
                    <span class="sr-only">Next</span>
                  </a>
                </div>
              <?php
                }
              ?>
            </div>
          </div>
        </div>
        <!-- ========== Testimonials section ends ========== -->
        <!-- ========== Partners section strats ========== -->
        <div class="partners">
          <div class=" container">
            <!-- ========== Partners section header ========== -->
            <h3 class="partners_header circle-circle"><?php echo  get_post_meta( $post->ID, 'partners_heading', true); ?><span>&nbsp;</span></h3>
            <!-- ========== Partners section slider wrpper ========== -->
            <?php
              $list_item = get_post_meta( $post->ID, 'partners_id', true);
              if ( !empty( $list_item ) ) {
            ?>
            <div class="slick-wrapper">
              <section class="regular slider shadow">
                <?php
                  foreach( $list_item as $name ) {
                ?>
                  <div>
                    <img src="<?php echo $name['partner_img']?>" />
                  </div>
                <?php
                  }
                ?>
              </section>
              <div class="sprev">
                <i class="fas fa-chevron-left"></i>
              </div>
              <div class="snxt">
                <i class="fas fa-chevron-right"></i>
              </div>
            </div>
            <?php
              }
            ?>
          </div>
        </div>
        <!-- ========== Partners section ends ========== -->
        <!-- ========== Contact form section starts ========== -->
        <div class="conatct" id="contact">
          <div class="container text-center">
            <!-- ========== Contact form section Header ========== -->
            <h3 class="contact_header circle-circle"><?php echo  get_post_meta( $post->ID, 'contact_heading', true); ?><span>&nbsp;</span></h3>
            <!-- ========== Contact form section sub header ========== -->
            <h5 class="contact_subheader"><?php echo  get_post_meta( $post->ID, 'contact_sub_heading', true); ?></h5>
            <!-- ========== Contact form section form ========== -->
            <!-- <form action="" method="POST" class="text-left">
              <div class="form-row">
                <div class="form-group col-md-4">
                  <label for="inputEmail4">Name</label>
                  <input type="text" class="form-control" id="inputname" placeholder="Name">
                </div>
                <div class="form-group col-md-4">
                  <label for="inputEmail4">Email</label>
                  <input type="email" class="form-control" id="inputemail" placeholder="Email">
                </div>
                <div class="form-group col-md-4">
                  <label for="inputPassword4">Phone</label>
                  <input type="number" class="form-control" id="inputphone" placeholder="Phone">
                </div>
                <div class="form-group col-md-4">
                  <label for="inputchoice">Apartment</label>
                  <select id="inputchoice" class="form-control">
                    <option selected>Apartment</option>
                    <option>...</option>
                  </select>
                </div>
                <div class="form-group col-md-4">
                  <label for="inputbhk">3BHK</label>
                  <select id="inputbhk" class="form-control">
                    <option selected>3BHK</option>
                    <option>...</option>
                  </select>
                </div>
                <div class="form-group col-md-4">
                  <label for="inputarea">Floor Area (Sq. ft)</label>
                  <select id="inputarea" class="form-control">
                    <option selected>Floor Area (Sq. ft)</option>
                    <option>...</option>
                  </select>
                </div>
                <div class="form-group col-md-4">
                  <label for="inputEmail4">Have a budget in your mind</label>
                  <input type="text" class="form-control" id="inputbudgetrange" placeholder="Have a budget in your mind">
                </div>
                <div class="form-group col-md-4">
                  <label for="inputEmail4">Locality</label>
                  <input type="text" class="form-control" id="inputlocality" placeholder="Locality">
                </div>
                <div class="form-group col-md-4">
                  <label for="inputcity">City</label>
                  <select id="inputcity" class="form-control">
                    <option selected>City</option>
                    <option>...</option>
                  </select>
                </div>
                <div class="form-group col-md-12">
                  <label for="inputmessage">Leave your message here</label>
                  <textarea class="form-control" id="inputmessage" rows="3" placeholder="Leave your message here"></textarea>
                </div>
              </div>
              <div class="text-right">
                <button type="submit" class="btn btn-primary">Go</button>
              </div>
            </form> -->
            <?php echo do_shortcode('[contact-form-7 id="78" title="Home Contact Form"]'); ?>
          </div>
        </div>
        <!-- ========== Contact form section ends ========== -->
        <!-- ========== Contact map section starts ========== -->
        <div class="container map d-flex">
        <!-- ========== Contact map section show ========== -->
          <div class="map_show">
            <iframe
              src="<?php echo  get_post_meta( $post->ID, 'contact_map', true); ?>"
             frameborder="0" style="border:0" allowfullscreen></iframe>
          </div>
        <!-- ========== Contact map section info ========== -->
          <div class="map_info shadow">
            <div class="d-inline-block">
              <div class="map_info_header_wrapper">
                <h4 class="map_info_header"><?php echo  get_post_meta( $post->ID, 'contact_address_heading', true); ?></h4>
                <p><?php echo  get_post_meta( $post->ID, 'contact_address', true); ?></p>
              </div>
              <div class="d-flex">
                <div class="opening_hours">
                  <h4><?php echo  get_post_meta( $post->ID, 'contact_operating_hours_heading', true); ?></h4>
                  <p><?php echo  get_post_meta( $post->ID, 'contact_operating_hours', true); ?></p>
                </div>
                <div class="map_info_phone">
                  <h4><?php echo  get_post_meta( $post->ID, 'contact_phone_heading', true); ?></h4>
                  <p><?php echo  get_post_meta( $post->ID, 'contact_phone', true); ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- ========== Contact map section ends ========== -->
      </section>
      <!-- ========== Main body sections ends ========== -->
<?php get_footer(); ?>

