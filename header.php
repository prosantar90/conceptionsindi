<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <!-- <title><?php
    // echo get_bloginfo( 'name' ) . ' : '. get_bloginfo( 'description' );
    ?></title> -->
    <title><?php wp_title('|',true,'right'); echo get_bloginfo( 'name' ) . ' | '. get_bloginfo( 'description' ); ?></title>
    <meta name="Description" content="Get unique designs and enhance the way you live by making most out of your space. Let’s Conceptualize your dream home.">
<meta name="Keywords" content="bangalore best interior designers bangalore home interiors bangalore interior bangalore interior design best home interior">
<meta name="Keywords" content="interior designers home interior living room interior modular kitchen wardrobes ">
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-158772727-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-158772727-1');
    </script>
        <style>
          @media only screen and (max-width: 500px) {
            footer {
              padding-bottom: 10rem !important;
            }
          }
        </style>

    <?php wp_head(); ?>
  </head>
  <body>
  <!-- ========== whole body wrapper starts ========== -->
  <div class="wrapper">
      <!-- ========== header section starts ========== -->
      <header>
        <!-- ========== navbar starts ========== -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light <?php if(is_page('home')){echo 'mynav';}?>">
          <a class="navbar-brand" href="<?php echo get_home_url(); ?>">
            <img src="<?php echo ot_get_option( 'header_logo' ); ?>" alt="logo" />
          </a>
          <button
            class="navbar-toggler"
            type="button"
            data-toggle="collapse"
            data-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <?php
            wp_nav_menu(array(
              "menu" => "primary",
              "items_wrap" => '<ul class="navbar-nav ml-auto" data-in="#" data-out="#"> %3$s
              </ul>',
              "theme_location" => "primary",
              'container' => "div",
              'container_class' => "collapse navbar-collapse",
              "container_id" => "navbarSupportedContent",
            ));

          //   <li class="nav-item mx-4">
          //   <button type="button" class="btn btn-primary">Book Us</button>
          // </li>
          ?>
          <?php if(is_page('home')){ ?>
            <div class="nav_social_links d-flex">
            <span>
              <a href="<?php echo ot_get_option( 'facebook_header' ); ?>" class="m-2">
                <h4 class="nav_social_links_wrapper HLfacebook">
                  <i class="fab fa-facebook-square nav_social_links_icon"></i>
                  <div class="nav_social_links_text">Facebook</div>
                </h4>
              </a>
            </span>
            <span>
              <a href="<?php echo ot_get_option( 'instagram_header' ); ?>" class="m-2">
                <h4 class=" nav_social_links_wrapper HLinstagram">
                    <i class="fab fa-instagram nav_social_links_icon"></i>
                    <div class=" nav_social_links_text">Instagram</div>
                </h4>
              </a>
            </span>
            <span>
              <a href="<?php echo ot_get_option( 'twitter_header' ); ?>" class="m-2">
                  <h4 class=" nav_social_links_wrapper HLtwitter">
                      <i class="fab fa-twitter nav_social_links_icon"></i>
                      <div class=" nav_social_links_text">Twitter</div>
                  </h4>
                </a>
            </span>
            <span>
                <a href="<?php echo ot_get_option( 'houzz_header' ); ?>" class="m-2">
                  <h4 class=" nav_social_links_wrapper HLhouzz">
                      <img src="https://conceptionsindia.com/wp-content/uploads/2020/03/favicon1.png" alt="" style="width: 15px ; height: 15px">
                      <div class=" nav_social_links_text">Houzz</div>
                  </h4>
                </a>
              </span>
            <span>
              <a href="<?php echo ot_get_option( 'youtube_header' ); ?>" class="m-2">
                  <h4 class=" nav_social_links_wrapper HLyoutube">
                      <i class="fab fa-youtube nav_social_links_icon"></i>
                      <div class=" nav_social_links_text">Youtube</div>
                  </h4>
              </a>
            </span>
            <span>
              <a href="tel:<?php echo ot_get_option( 'phone_header' ); ?>" class="m-2">
                  <h4 class=" nav_social_links_wrapper HLphone">
                      <i class="fas fa-phone-square-alt nav_social_links_icon"></i>
                      <div class=" nav_social_links_text">Call:<?php echo ot_get_option( 'phone_header' ); ?></div>
                  </h4>
              </a>
            </span>
            <span>
              <a href="mailto:<?php echo ot_get_option( 'email_header' ); ?>" class="m-2">
                  <h4 class=" nav_social_links_wrapper HLemail">
                      <i class="fas fa-envelope nav_social_links_icon"></i>
                      <div class=" nav_social_links_text"><?php echo ot_get_option( 'email_header' ); ?></div>
                  </h4>
                </a>
              </span>

          </div>
          <?php } ?>
       </nav>
<a href="javascript:" id="return-to-top"><i class="fas fa-chevron-up"></i></a>

<div id="contactform">
  <div id="contact-button">
    <div class="rotated-text">MEET A DESIGNER</div>
  </div>
  <div class="header_slider_form" style="">
    <h4 style="">MEET A DESIGNER</h4>
    <?php echo do_shortcode('[contact-form-7 id="73" title="Pop up form"]'); ?>
  </div>
</div>

<div id="contactform-sm">
  <div id="contact-button-sm">
    <div class="rotated-text">MEET A DESIGNER</div>
  </div>
  <div class="header_slider_form" style="">
    <h4 style="">MEET A DESIGNER</h4>
    <?php
    echo do_shortcode('[contact-form-7 id="73" title="Pop up form"]');
    ?>
  </div>
</div>

        <!-- ========== navbar ends ========== -->