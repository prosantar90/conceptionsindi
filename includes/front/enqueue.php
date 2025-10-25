<?php

function mel_enqueue(){

    /* Registering css files */
    
        /* Bootstrap core CSS */ 
        wp_register_style('mel_bootstrap', MEL_URI . '/assets/bootstrap-4.3.1-dist/css/bootstrap.css');

        /* slick slider css */
        wp_register_style('mel_slick', MEL_URI . '/assets/slick/slick.css');

        /* slick slider theme css */
        wp_register_style('mel_slick_theme', MEL_URI . '/assets/slick/slick-theme.css');
       
        /* Custom style */
				wp_register_style('mel_custom', MEL_URI . '/assets/css/main.css');
				

        /* Portfolio style */
        wp_register_style('mel_portfolio', MEL_URI . '/assets/css/profile.css');

        /* Packages style */
        wp_register_style('mel_packages', MEL_URI . '/assets/css/packages.css');

        /* Webzine */ 
        wp_register_style('mel_webzine', MEL_URI . '/assets/css/webzine.css');

        /* Webzine */ 
        wp_register_style('mel_single', MEL_URI . '/assets/css/single.css');

        /* Responsive css */
        wp_register_style('mel_responsive', MEL_URI . '/assets/css/responsive.css');

        /* Animate min css */
        wp_register_style('mel_animate', 'https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.2.6/animate.min.css');

        /* Lightbox CSS */
        wp_register_style('mel_lightbox_css', MEL_URI . '/assets/lightbox/src/css/lightbox.css');

        /* Admin panel css */
        wp_register_style('mel_admincss', MEL_URI . '/admin/assets/css/style.css');
    
        /* Registering google fonts */

        wp_register_style('mel_montserrat', 'https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Montserrat:400,500,700,800,900&display=swap');

     /* Registering fontawesome */

        wp_register_style('mel_font_awesome', MEL_URI . '/assets/fontawesome-free-5.9.0-web/css/all.css');

    /* Registering js files into bottom of the page */

        /* jQuery.js script  */
        wp_register_script('mel_jquery', MEL_URI . '/assets/js/jquery.min.js', array(), false, true);
      
				/* Popper.js script  */
				wp_register_script('mel_popper', MEL_URI . '/assets/js/popper.min.js', array(), false, true);

				/* Bootstrap.js script  */
				wp_register_script('mel_bootstrap_js', MEL_URI . '/assets/bootstrap-4.3.1-dist/js/bootstrap.min.js', array(), false, true);

				/* slick.js script  */
				wp_register_script('mel_slickjs', MEL_URI . '/assets/slick/slick.js', array(), false, true);

        /* vue.js script  */
				wp_register_script('mel_vuejs', MEL_URI . '/assets/js/vue.js', array(), false, true);

				/* vue-3d-carousal.js script  */
				wp_register_script('mel_vue_3d_carousal', MEL_URI . '/assets/js/vue-3d-carousal.js', array(), false, true);
				
				/* three.js script  */
				wp_register_script('mel_three', MEL_URI . '/assets/js/three.js', array(), false, true);

				/* lightbox.js script  */
				wp_register_script('mel_lightbox', MEL_URI . '/assets/lightbox/src/js/lightbox.js', array(), false, true);
				
				/* custome js script  */
				wp_register_script('mel_customjs', MEL_URI . '/assets/js/main.js', array(), false, true);


    /* load css files */

        wp_enqueue_style('mel_bootstrap');
        wp_enqueue_style('mel_lightbox_css');
        wp_enqueue_style('mel_slick');
        wp_enqueue_style('mel_slick_theme');
        wp_enqueue_style('mel_custom');
        wp_enqueue_style('mel_single');
        if(is_page('portfolio')){wp_enqueue_style('mel_portfolio');}
        if(is_page('packages')){wp_enqueue_style('mel_packages');}
        if(is_page('webzine')){wp_enqueue_style('mel_webzine');}
        wp_enqueue_style('mel_responsive');
        wp_enqueue_style('mel_animate');
        wp_enqueue_style('mel_admincss');

    /* load google fonts */

        wp_enqueue_style('mel_montserrat');

     /* load font awesome */

        wp_enqueue_style('mel_font_awesome');  

    /* load js files */

        wp_enqueue_script('mel_jquery');
        wp_enqueue_script('mel_popper');
        wp_enqueue_script('mel_bootstrap_js');
        wp_enqueue_script('mel_slickjs');
        wp_enqueue_script('mel_customjs');
        wp_enqueue_script('mel_vuejs');
        wp_enqueue_script('mel_vue_3d_carousal');
        wp_enqueue_script('mel_three');
        wp_enqueue_script('mel_lightbox');
}