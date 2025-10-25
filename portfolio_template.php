<?php 
/* Template Name: Portfolio Template */
get_header(); 
?>
        <?php
            $list_item = get_post_meta( $post->ID, 'portfolio_slider_id', true);
            if ( !empty( $list_item ) ) {
            $i=0;
        ?>
        
        <style>
.viewport {
  position: relative;
  display: -webkit-box;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-pack: center;
      -ms-flex-pack: center;
          justify-content: center;
  height: 383px;
  margin: 20px;
}

img#imageCast:first-child {
  opacity: 1;
}

img#imageCast {
  position: absolute;
  width: 100%;
  height: 100%;
  opacity: 0;
  -webkit-transition: all 1s;
  -o-transition: all 1s;
  transition: all 1s;
}

.gallery {
  display: -webkit-box;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-pack: center;
      -ms-flex-pack: center;
          justify-content: center;
}

.item img {
  width: 60px;
  height: 40px;
  padding: 0.5px;
}

.item img:hover {
  width: 70px;
  height: 50px;
}
        </style>
        
        <div class="demo-cont">
          <!-- slider start -->
          <div class="fnc-slider example-slider">
            <div class="fnc-slider__slides">
            <?php foreach( $list_item as $name ) { ?>
              <!-- slide start -->
              <div class="fnc-slide <?php if($i == 0){echo 'm--active-slide'; }?>">
                <div class="fnc-slide__inner" style='background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),url("<?php echo $name['portfolio_top_background'];?>'>
                  <div class="fnc-slide__mask">
                    <div class="fnc-slide__mask-inner"></div>
                  </div>
                  <i class="fas fa-angle-down" style="color: #fff"></i>
                  <!-- <div class="scroll-prompt" scroll-prompt="" ng-show="showPrompt" style="opacity: 1;">
                      <div class="scroll-prompt-arrow-container">
                          <div class="scroll-prompt-arrow"><div></div></div>
                          <div class="scroll-prompt-arrow"><div></div></div>
                      </div>
                  </div> -->

                  <div class="fnc-slide__content">
                    <h2><?php echo $name['portfolio_line1'];?></h2>
                    <h4> <?php echo $name['portfolio_line2'];?></h4>
                    <!-- <h2
                      class="fnc-slide__heading"
                      style="text-shadow: 0px 0px 10px #000;"
                    >
                      <div class="fnc-slide__heading-line">
                        <span><?php echo $name['portfolio_line1'];?></span>
                      </div>
                      <div class="fnc-slide__heading-line">
                        <span><?php echo $name['portfolio_line2'];?></span>
                      </div>
                    </h2> -->
                    <!-- <button type="button" class="fnc-slide__action-btn">
                      Read More
                      <span data-text="Credits">Read More</span>
                    </button> -->
                  </div>                 
                </div>
              </div>
              <!-- slide end -->
            <?php  
                $i++;
            } 
            ?>
            </div>
            <nav class="fnc-nav" style="">
              <div class="fnc-nav__bgs">
                <div class="fnc-nav__bg m--navbg-green m--active-nav-bg"></div>
                <div class="fnc-nav__bg m--navbg-red "></div>
                <div class="fnc-nav__bg m--navbg-blue"></div>
                <div class="fnc-nav__bg m--navbg-dark "></div>
              </div>
              <div class="fnc-nav__controls">
                <button class="fnc-nav__control">
                  The Best
                  <span class="fnc-nav__control-progress"></span>
                </button>
                <button class="fnc-nav__control">
                  Great Quality
                  <span class="fnc-nav__control-progress"></span>
                </button>
                <button class="fnc-nav__control">
                  Varity of Colors
                  <span class="fnc-nav__control-progress"></span>
                </button>
                <button class="fnc-nav__control">
                  Great Resources
                  <span class="fnc-nav__control-progress"></span>
                </button>
              </div>
            </nav>
          </div>
          <!-- slider end -->
          <div class="demo-cont__credits">
            <div class="demo-cont__credits-close text-center">
            </div>
            <h2 class="demo-cont__credits-heading">Made by</h2>
            <h3 class="demo-cont__credits-name">Conceptions India</h3>
            <h3 class="demo-cont__credits-name">Contacts</h3>
            <a href="" target="_blank" class="demo-cont__credits-link"
              >+(000)000 000</a
            >
            <a href="" target="_blank" class="demo-cont__credits-link"
              >example@email.com</a
            >
            <div class="colorful-switch" style="display: none">
              <input
                type="checkbox"
                class="colorful-switch__checkbox js-activate-global-blending"
                id="colorful-switch-cb"
              />
              <label class="colorful-switch__label" for="colorful-switch-cb">
                <span class="colorful-switch__bg"></span>
                <span class="colorful-switch__dot"></span>
                <span class="colorful-switch__on">
                  <span class="colorful-switch__on__inner"></span>
                </span>
                <span class="colorful-switch__off"></span>
              </label>
            </div>
          </div>
        </div>
        <?php
            }
        ?>
        <!-- ========== slider 1 ends ========== -->
      </header>
      <section class="main_body">
			 <!-- test -->
   
   
   <?php
      $list_item = get_post_meta( $post->ID, 'portfolio_project_id', true);
      if (!empty($list_item)) { $j=1;
    ?>
   
    <?php foreach( $list_item as $name ) {  ?>
    <!-- new type of gallery -->
      <div class="new-type-gallery" style="padding: 5%;">
        <div class="headline gallary_header_wrapper">
          <h1 class="gallary_header" 
            style="text-align: center;
              margin-bottom: 50px;
              margin-top: 80px;"
          >
            <?php echo $name['title']; ?>
          </h1>
        </div>
      <?php $images = explode( ',',$name['portfolio_gallery']);
		  if (!empty($images)) {
		  $i=0;
		  ?>
        <div class="viewport">
          <?php  foreach( $images as $id ) { ?>
            <img id="imageCast<?php echo $j; ?>" height="300" width="600" loading="lazy" src="<?php echo wp_get_attachment_image_src( $id, 'custom-thumb' )[0];?>" alt="Image on hover ">
          <?php $i++; }  ?>
        </div>
        
        <div class="gallery">
          <?php foreach( $images as $id ) { ?>
            <div class="item">
              <img id="flash<?php echo $j; ?>" src="<?php echo wp_get_attachment_image_src( $id, 'custom-thumb' )[0];?>" loading="lazy" alt="Conception India">
            </div>
          <?php $i++; } ?>
        </div>
        <?php } ?>
        <script>
        "use strict";
        var item<?php echo $j; ?> = document.querySelectorAll("#flash<?php echo $j; ?>");
        var imageCast<?php echo $j; ?> = document.querySelectorAll("#imageCast<?php echo $j; ?>");
        // console.log(item);
        item<?php echo $j; ?>.forEach(function (ins) {
          ins.addEventListener("mouseenter", function (event) {
            imageCast<?php echo $j; ?>.forEach(function (img) {
              img.setAttribute("style", "opacity:0");
              if (event.target.src+<?php echo $j; ?> === img.src+<?php echo $j; ?>) {
                img.setAttribute("style", "opacity:1");
                // console.log(event.target.src+<?php echo $j; ?>);
                // console.log(event);
                // console.log(img.src<?php echo $j; ?>);
                
              }
            }, false);
          }, false);
        });
        </script>
      </div>
      <?php $j++;  } ?>
      <?php	}	?>

<!-- test -->
      </section>
      
      
  
			<section class="virtual">
        <div class="info text-light">
          <div class="gallary_header_wrapper">
            <h2 class="gallary_header-3d text-center">
              <?php echo get_post_meta( $post->ID, 'vr_heading', true);?>
            </h2>
          </div>
				</div>
				<?php
					$list_item = get_post_meta( $post->ID, 'vr_id', true);
					if ( !empty( $list_item ) ) {
            $j=0;
      	?>
        <div class="container">
          <div class="row justify-content-center">
					<?php foreach( $list_item as $name ) { ?>
            <div class="col-md-6 col-lg-3 d-flex justify-content-center align-items-center">
              <div class="box my-5 d-flex flex-column justify-content-center align-items-center  bg-light" style="background-image:linear-gradient(to right, rgba(0,0,0,.3), rgba(0,0,0,.3)), url('<?php echo $name['vr_thumbnail_image']; ?>');"
              data-toggle="modal" data-target="#vrModal"  onclick="show360('<?php echo $name['vr_panaromic_image']?>','<?php echo $name['title']?>')">
                <i class="fas fa-globe mb-4"></i>
                <h2>360 View</h2>
              </div>
						</div>
					<?php } ?>
          </div>
        </div>
				<?php } ?>
      </section>

      <div class="modal fade" id="vrModal" tabindex="-1" role="dialog" aria-labelledby="vrModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="vrModalTitle">Image 1</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true" class="font-20">&times;</span>
              </button>
            </div>
            <div class="modal-body p-1">
              <div
                class="dd-wrapper d-flex " >
                <div
                  id="dd-container"
                  class="vr"
                  style="
                    overflow: hidden;
                    width: 90vw;
                  "
                >
                  <i id="close" class="fas fa-times-circle d-none"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

<?php get_footer(); ?>