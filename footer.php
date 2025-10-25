<!-- ========== footer sections starts ========== -->
<footer class="container-fluid">
  <hr>
  <div class="container">
    <div class="row" style="font-size: 0.8em;">
      <!-- ========== footer sections copywrite text ========== -->
      <div class="col-lg-4 justify-content-center">
        <span class="footer_copywrite my-5"><?php echo ot_get_option( 'copyrights' ); ?></span>
        <!-- ========== footer sections social links ========== -->
        <div class="footer_social_links">
          <span>
            <a href="<?php echo ot_get_option( 'facebook' ); ?>"  target="_blank" class="m-2">
              <i class="fab fa-facebook-f"></i>
            </a>
          </span>
          <span>
            <a href="<?php echo ot_get_option( 'instagram' ); ?>"  target="_blank" class="m-2">
              <i class="fab fa-instagram"></i>
            </a>
          </span>
          <span>
            <a href="<?php echo ot_get_option( 'twitter' ); ?>"  target="_blank" class="m-2">
              <i class="fab fa-twitter"></i>
            </a>
          </span>
          <span>
            <a href="<?php echo ot_get_option( 'youtube' ); ?>"  target="_blank" class="m-2">
              <i class="fab fa-youtube"></i>
            </a>
          </span>
          <span>
            <a href="<?php echo ot_get_option( 'houzz' ); ?>"  target="_blank" class="m-2">
              <img src="https://conceptionsindia.com/wp-content/uploads/2020/03/favicon4.png" alt="" style="    width: 19px;
              margin-top: -4px;">
            </a>
          </span>
          <!--  <span>
            <a href="<?php echo ot_get_option( 'copyrights' ); ?>" class="m-2">
              <i class="fas fa-phone-square-alt"></i>
            </a>
          </span>
          <span>
            <a href="<?php echo ot_get_option( 'copyrights' ); ?>" class="m-2">
              <i class="fas fa-envelope"></i>
            </a>
          </span> -->
        </div>
      </div>
      <!-- ========== footer sections email ========== -->
      <div class="col-lg-4 justify-content-center">
        <div class="row">
          <div class="col-12 order-sm-first order-last">
            <div class="d-flex justify-content-start align-items-center" style="font-size: 14px;">
              <i class="fas fa-envelope mx-2"></i>
              <span class="footer_email"><?php echo ot_get_option( 'footer_email' ); ?></span>
            </div>
          </div>
          <div class="col-12">
          <?php
            wp_nav_menu(array(
              // "menu" => "secondary",
              "theme_location" => "secondary",
              "items_wrap" => '<ul class="navbar-nav ml-auto footer-menu" data-in="#" data-out="#"> %3$s 
              </ul>',
              'container' => "div",
              "container_id" => "footerMenu",
            ));
          ?>
          </div>
        </div>
        
      </div>
      <!-- ========== footer sections phone ========== -->
      <div class="col-lg-4 justify-content-center" style="font-size: 14px;">
        <i class="fas fa-phone-square-alt mx-2"></i>
        <span class="footer_phone"><?php echo ot_get_option( 'footer_phone' ); ?></span>
      </div>
      
    </div>
  </div>
</footer>
<!-- ========== footer sections ends ========== -->
 <!-- ========== footer sections Starts ========== -->

    <!-- Modal -->
    <?php if(is_page('home')){ ?>
      <!-- <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header p-5">
              <h3 class="modal-title text-center" id="exampleModalCenterTitle" style="flex: 1; font-size: 1.6em">Meet A Designer</h3>
              <button type="button" class="close pt-4 pb-4" style="font-size: 27px;" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body p-5">
              <?php 
              // echo do_shortcode('[contact-form-7 id="73" title="Pop up form"]'); 
              ?>
            </div>
      </div> -->
    <?php } ?>
    <!-- ========== Contact form section ends ========== -->
      </div>
    </div>
      <!-- ========== footer sections ends ========== -->
    </div>
    <!-- ========== whole body wrapper ends ========== -->
     <?php wp_footer(); ?>
     <script>
         "use strict";

var item = document.querySelectorAll("#flash");
var imageCast = document.querySelectorAll("#imageCast");
item.forEach(function (ins) {
  ins.addEventListener("mouseenter", function (event) {
    imageCast.forEach(function (img) {
      img.setAttribute("style", "opacity:0");

      if (event.target.src === img.src) {
        img.setAttribute("style", "opacity:1");
      }
    }, false);
  }, false);
});
     </script>
     <?php if(is_page('portfolio')){ ?>
        <script>
          (function() {
            var $$ = function(selector, context) {
              var context = context || document;
              var elements = context.querySelectorAll(selector);
              return [].slice.call(elements);
            };

            function _fncSliderInit($slider, options) {
              var prefix = ".fnc-";

              var $slider = $slider;
              var $slidesCont = $slider.querySelector(prefix + "slider__slides");
              var $slides = $$(prefix + "slide", $slider);
              var $controls = $$(prefix + "nav__control", $slider);
              var $controlsBgs = $$(prefix + "nav__bg", $slider);
              var $progressAS = $$(prefix + "nav__control-progress", $slider);

              var numOfSlides = $slides.length;
              var curSlide = 1;
              var sliding = false;
              var slidingAT =
                +parseFloat(getComputedStyle($slidesCont)["transition-duration"]) *
                1000;
              var slidingDelay =
                +parseFloat(getComputedStyle($slidesCont)["transition-delay"]) *
                1000;

              var autoSlidingActive = false;
              var autoSlidingTO;
              var autoSlidingDelay = 5000; // default autosliding delay value
              var autoSlidingBlocked = false;

              var $activeSlide;
              var $activeControlsBg;
              var $prevControl;

              function setIDs() {
                $slides.forEach(function($slide, index) {
                  $slide.classList.add("fnc-slide-" + (index + 1));
                });

                $controls.forEach(function($control, index) {
                  $control.setAttribute("data-slide", index + 1);
                  $control.classList.add("fnc-nav__control-" + (index + 1));
                });

                $controlsBgs.forEach(function($bg, index) {
                  $bg.classList.add("fnc-nav__bg-" + (index + 1));
                });
              }

              setIDs();

              function afterSlidingHandler() {
                $slider
                  .querySelector(".m--previous-slide")
                  .classList.remove("m--active-slide", "m--previous-slide");
                $slider
                  .querySelector(".m--previous-nav-bg")
                  .classList.remove("m--active-nav-bg", "m--previous-nav-bg");

                $activeSlide.classList.remove("m--before-sliding");
                $activeControlsBg.classList.remove("m--nav-bg-before");
                $prevControl.classList.remove("m--prev-control");
                $prevControl.classList.add("m--reset-progress");
                var triggerLayout = $prevControl.offsetTop;
                $prevControl.classList.remove("m--reset-progress");

                sliding = false;
                var layoutTrigger = $slider.offsetTop;

                if (autoSlidingActive && !autoSlidingBlocked) {
                  setAutoslidingTO();
                }
              }

              function performSliding(slideID) {
                if (sliding) return;
                sliding = true;
                window.clearTimeout(autoSlidingTO);
                curSlide = slideID;

                $prevControl = $slider.querySelector(".m--active-control");
                $prevControl.classList.remove("m--active-control");
                $prevControl.classList.add("m--prev-control");
                $slider
                  .querySelector(prefix + "nav__control-" + slideID)
                  .classList.add("m--active-control");

                $activeSlide = $slider.querySelector(prefix + "slide-" + slideID);
                $activeControlsBg = $slider.querySelector(
                  prefix + "nav__bg-" + slideID
                );

                $slider
                  .querySelector(".m--active-slide")
                  .classList.add("m--previous-slide");
                $slider
                  .querySelector(".m--active-nav-bg")
                  .classList.add("m--previous-nav-bg");

                $activeSlide.classList.add("m--before-sliding");
                $activeControlsBg.classList.add("m--nav-bg-before");

                var layoutTrigger = $activeSlide.offsetTop;

                $activeSlide.classList.add("m--active-slide");
                $activeControlsBg.classList.add("m--active-nav-bg");

                setTimeout(afterSlidingHandler, slidingAT + slidingDelay);
              }

              function controlClickHandler() {
                if (sliding) return;
                if (this.classList.contains("m--active-control")) return;
                if (options.blockASafterClick) {
                  autoSlidingBlocked = true;
                  $slider.classList.add("m--autosliding-blocked");
                }

                var slideID = +this.getAttribute("data-slide");

                performSliding(slideID);
              }

              $controls.forEach(function($control) {
                $control.addEventListener("click", controlClickHandler);
              });

              function setAutoslidingTO() {
                window.clearTimeout(autoSlidingTO);
                var delay = +options.autoSlidingDelay || autoSlidingDelay;
                curSlide++;
                if (curSlide > numOfSlides) curSlide = 1;

                autoSlidingTO = setTimeout(function() {
                  performSliding(curSlide);
                }, delay);
              }

              if (options.autoSliding || +options.autoSlidingDelay > 0) {
                if (options.autoSliding === false) return;

                autoSlidingActive = true;
                setAutoslidingTO();

                $slider.classList.add("m--with-autosliding");
                var triggerLayout = $slider.offsetTop;

                var delay = +options.autoSlidingDelay || autoSlidingDelay;
                delay += slidingDelay + slidingAT;

                $progressAS.forEach(function($progress) {
                  $progress.style.transition = "transform " + delay / 1000 + "s";
                });
              }

              $slider
                .querySelector(".fnc-nav__control:first-child")
                .classList.add("m--active-control");
            }

            var fncSlider = function(sliderSelector, options) {
              var $sliders = $$(sliderSelector);

              $sliders.forEach(function($slider) {
                _fncSliderInit($slider, options);
              });
            };

            window.fncSlider = fncSlider;
          })();

          /* not part of the slider scripts */

          /* Slider initialization
          options:
          autoSliding - boolean
          autoSlidingDelay - delay in ms. If audoSliding is on and no value provided, default value is 5000
          blockASafterClick - boolean. If user clicked any sliding control, autosliding won't start again
          */
          fncSlider(".example-slider", { autoSlidingDelay: 4000 });

          var $demoCont = document.querySelector(".demo-cont");

          [].slice
            .call(document.querySelectorAll(".fnc-slide__action-btn"))
            .forEach(function($btn) {
              $btn.addEventListener("click", function() {
                $demoCont.classList.toggle("credits-active");
              });
            });

          document
            .querySelector(".demo-cont__credits-close")
            .addEventListener("click", function() {
              $demoCont.classList.remove("credits-active");
            });

          document
            .querySelector(".js-activate-global-blending")
            .addEventListener("click", function() {
              document
                .querySelector(".example-slider")
                .classList.toggle("m--global-blending-active");
            });

            $('.example').each(function () {
              var $el = $(this)
              new Vue({
                el: this,
                data: {
                    slides: 7
                },
                components: {
                  "carousel-3d": Carousel3d.Carousel3d,
                  slide: Carousel3d.Slide
                }
              })
            })
        </script>
        <script>
          var camera, scene, renderer,texture,mesh;
          var isUserInteracting = false,
            onMouseDownMouseX = 0,
            onMouseDownMouseY = 0,
            lon = 0,
            onMouseDownLon = 0,
            lat = 0,
            onMouseDownLat = 0,
            phi = 0,
            theta = 0;

          init();
          animate();

          function init() {
            var container;

            container = document.getElementById("dd-container");

            camera = new THREE.PerspectiveCamera(
              75,
              window.innerWidth / window.innerHeight,
              1,
              1100
            );
            camera.target = new THREE.Vector3(0, 0, 0);

            scene = new THREE.Scene();

            var geometry = new THREE.SphereBufferGeometry(500, 60, 40);
            // invert the geometry on the x-axis so that all of the faces point inward
            geometry.scale(-1, 1, 1);

            texture = new THREE.TextureLoader().load('https://conceptionsindia.com/wp-content/uploads/2019/08/panaromic-room.jpg');
            var material = new THREE.MeshBasicMaterial({ map: texture });

            mesh = new THREE.Mesh(geometry, material);

            scene.add(mesh);

            renderer = new THREE.WebGLRenderer();
            renderer.setPixelRatio(window.devicePixelRatio);
            renderer.setSize(window.innerWidth, window.innerHeight);
            container.appendChild(renderer.domElement);


            document.addEventListener("mousedown", onPointerStart, false);
            document.addEventListener("mousemove", onPointerMove, false);
            document.addEventListener("mouseup", onPointerUp, false);

            document.addEventListener("wheel", onDocumentMouseWheel, false);

            document.addEventListener("touchstart", onPointerStart, false);
            document.addEventListener("touchmove", onPointerMove, false);
            document.addEventListener("touchend", onPointerUp, false);

            //

            document.addEventListener(
              "dragover",
              function(event) {
                event.preventDefault();
                event.dataTransfer.dropEffect = "copy";
              },
              false
            );

            document.addEventListener(
              "dragenter",
              function() {
                document.body.style.opacity = 0.5;
              },
              false
            );

            document.addEventListener(
              "dragleave",
              function() {
                document.body.style.opacity = 1;
              },
              false
            );

            document.addEventListener(
              "drop",
              function(event) {
                event.preventDefault();

                var reader = new FileReader();
                reader.addEventListener(
                  "load",
                  function(event) {
                    material.map.image.src = event.target.result;
                    material.map.needsUpdate = true;
                  },
                  false
                );
                reader.readAsDataURL(event.dataTransfer.files[0]);

                document.body.style.opacity = 1;
              },
              false
            );

            //

            window.addEventListener("resize", onWindowResize, false);
            
          }

          function onWindowResize() {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();

            renderer.setSize(window.innerWidth, window.innerHeight);
          }

          function onPointerStart(event) {
            isUserInteracting = true;

            var clientX = event.clientX || event.touches[0].clientX;
            var clientY = event.clientY || event.touches[0].clientY;

            onMouseDownMouseX = clientX;
            onMouseDownMouseY = clientY;

            onMouseDownLon = lon;
            onMouseDownLat = lat;
          }

          function onPointerMove(event) {
            if (isUserInteracting === true) {
              var clientX = event.clientX || event.touches[0].clientX;
              var clientY = event.clientY || event.touches[0].clientY;

              lon = (onMouseDownMouseX - clientX) * 0.1 + onMouseDownLon;
              lat = (clientY - onMouseDownMouseY) * 0.1 + onMouseDownLat;
            }
          }

          function onPointerUp() {
            isUserInteracting = false;
          }

          function onDocumentMouseWheel(event) {
            var fov = camera.fov + event.deltaY * 0.05;

            camera.fov = THREE.Math.clamp(fov, 10, 75);

            camera.updateProjectionMatrix();
          }

          function animate() {
            requestAnimationFrame(animate);
            update();
          }

          function update() {
            if (isUserInteracting === false) {
              lon += 0.1;
            }

            lat = Math.max(-85, Math.min(85, lat));
            phi = THREE.Math.degToRad(90 - lat);
            theta = THREE.Math.degToRad(lon);

            camera.target.x = 500 * Math.sin(phi) * Math.cos(theta);
            camera.target.y = 500 * Math.cos(phi);
            camera.target.z = 500 * Math.sin(phi) * Math.sin(theta);

            camera.lookAt(camera.target);

            /*
          // distortion
          camera.position.copy( camera.target ).negate();
          */

            renderer.render(scene, camera);
          }

          $(document).ready(function() {
            $("#click").click(function() {
              $(".front-view").toggleClass("d-none");
              $("#close").toggleClass("d-none");
            });
            $("#close").click(function() {
              $("#close").toggleClass("d-none");
              $(".front-view").toggleClass("d-none");
            });
          });
        
        function show360(image, name){
          //change texture dynamically
          mesh.material.map = THREE.ImageUtils.loadTexture( image );
          mesh.material.needsUpdate = true;
        }
        
        </script>
     <?php } ?>

     <?php if(is_page('webzine')) {?>

     <script>
      $("#recent_blogs").slick({
        dots: false,
        infinite: true,
        slidesToShow: 3,
        slidesToScroll: 3,
        prevArrow: $(".sbprev"),
        nextArrow: $(".sbnxt"),
        responsive: [
          {
            breakpoint: 1200,
            settings: {
              slidesToShow: 3,
              slidesToScroll: 3
            }
          },
          {
            breakpoint: 1008,
            settings: {
              slidesToShow: 3,
              slidesToScroll: 3
            }
          },
          {
            breakpoint: 800,
            settings: {
              slidesToShow: 2,
              slidesToScroll: 2
            }
          }
        ]
      });

<?php 
$tests = get_post_meta($post->ID, 'webzine_section_lists', true );
foreach($tests as $test){
$term_name = $test['webzine_section_lists_tag'];
  ?>
    $("#<?php echo $term_name; ?>").slick({
        dots: false,
        infinite: true,
        slidesToShow: 3,
        slidesToScroll: 3,
        prevArrow: $(".sbprev-<?php echo $term_name; ?>"),
        nextArrow: $(".sbnxt-<?php echo $term_name; ?>"),
        responsive: [
          {
            breakpoint: 1200,
            settings: {
              slidesToShow: 3,
              slidesToScroll: 3
            }
          },
          {
            breakpoint: 1008,
            settings: {
              slidesToShow: 3,
              slidesToScroll: 3
            }
          },
          {
            breakpoint: 800,
            settings: {
              slidesToShow: 2,
              slidesToScroll: 2
            }
          }
        ]
      });

  <?php
  }
?>
      
     </script>

     <?php }?>
  </body>
</html>