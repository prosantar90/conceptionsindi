<?php
define( 'MEL_VERSION', '1.0.0' );
define( 'MEL_URI', get_template_directory_uri() );
define( 'MEL_DIR', get_template_directory() );
/* Option tree plugin */
/**
 * Activates Theme Mode
 */
add_filter('ot_theme_mode', '__return_true' );
include_once(MEL_DIR . '/plugins/option-tree/ot-loader.php' );
include_once( MEL_DIR . '/admin/theme-options.php' );
require_once( trailingslashit( MEL_DIR ) . 'admin/meta-boxes.php' );


include(MEL_DIR . '/includes/front/enqueue.php');
add_action('wp_enqueue_scripts', 'mel_enqueue');

include(get_template_directory() . '/includes/setup.php');
add_action('after_setup_theme', 'mel_setup_theme');
//add class in menu <a> tag
function add_specific_menu_location_atts( $atts, $item, $args ) {
    // check if the item is in the primary menu
    if( $args->theme_location == 'primary' ) {
      // add the desired attributes:
      $atts['class'] = 'nav-link';
    }
    return $atts;
 }
 add_filter( 'nav_menu_link_attributes', 'add_specific_menu_location_atts', 10, 3 );
 //add active class to active menu
 add_filter('nav_menu_css_class' , 'special_nav_class' , 10 , 2);
 function special_nav_class($classes, $item){
    if( in_array('current-menu-item', $classes) ){
            $classes[] = 'active ';
    }
    return $classes;
 }

 /* Admin functions */
require(MEL_DIR . '/admin/functions.php');

add_theme_support( 'post-thumbnails' );
function custom_excerpt_length( $length ) {
   return 10;
}
add_filter( 'excerpt_length', 'custom_excerpt_length', 999 );

// move the name and other fields above cmomment field 
function wpb_move_comment_field_to_bottom($fields)
{
	$comment_field = $fields['comment'];
	unset($fields['comment']);
	$fields['comment'] = $comment_field;
	return $fields;
}
add_filter('comment_form_fields', 'wpb_move_comment_field_to_bottom');


// disabling the default comment form input boxes
function wpbeginner_remove_comment_url($arg)
{
	$arg['url'] = '';
	$arg['cookies'] = "";
	return $arg;
}
add_filter('comment_form_default_fields', 'wpbeginner_remove_comment_url');


// reply text change
function wpb_comment_reply_text( $link ) {
   $link = str_replace( 'Reply', '<div class="comment_reply"><i class="fas fa-reply"></i></div>', $link );
   return $link;
   }
add_filter( 'comment_reply_link', 'wpb_comment_reply_text' );


// custom comments listing styles
function format_comment($comment, $args, $depth) {
   $GLOBALS['comment'] = $comment; 
   // comment style for only comments with or without replies
   if( '0' == $comment->comment_parent ){
   ?>
   <!-- li for the comments -->
   <li <?php comment_class(); ?> id="li-comment-<?php comment_ID() ?>">
   <!-- normal comment -->
      <div class="comments_inner">
         <!-- <div class="thumb-reviewer"> 
            <img style= "width: 80px; height : 80px;" src="<?php echo esc_url( get_avatar_url( $comment->comment_author_email) ); ?>" />	
         </div> -->
         <div class="thumb-content">
            <div class="comment_author_wrapper">
               <h3  class="comment_author">
                  <?php printf(__('%s'), get_comment_author_link()) ?>
                  <span class="comment-date"><?php printf(__('%1$s'), get_comment_date()) ?></span>
               </h3>
               <div class="reply">
                  <?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?>
               </div>
            </div>

            <?php if ($comment->comment_approved == '0') : ?>
               <span class="comment_authorize_msg"><em><?php _e('Your comment is awaiting moderation.') ?></em></span>
            <?php endif; ?>
            <div class="comment_text">
               <?php comment_text(); ?>
            </div>
            <?php if ($comment->comment_children > '0') : ?>
               <span><em>children</em></span>
            <?php endif; ?>
         </div>
      </div>

<?php } 
// comment style for replies
if( '0' != $comment->comment_parent ){ ?>
   <!-- li for the comments -->
   <li <?php comment_class(); ?> id="li-comment-<?php comment_ID() ?>">
   <!-- normal comment -->
      <div class="comments_inner_reply">
         <!-- <div class="thumb-reviewer"> 
            <img style= "width: 80px; height : 80px;" src="<?php echo esc_url( get_avatar_url( $comment->comment_author_email) ); ?>" />	
         </div> -->
         <div class="thumb-content">
            <div class="comment_author_wrapper">
               <h3  class="comment_author_reply">
                  <?php printf(__('%s'), get_comment_author_link()) ?>
                  <span class="comment-date"><?php printf(__('%1$s'), get_comment_date()) ?></span>
               </h3>
            </div>

            <?php if ($comment->comment_approved == '0') : ?>
               <span class="comment_authorize_msg"><em><?php _e('Your comment is awaiting moderation.') ?></em></span>
            <?php endif; ?>
            <p style="margin-bottom: 20px;">
               <?php comment_text(); ?>
            </p>
         </div>
      </div>
   
<?php  }
}
function create_custom_posts(){
   register_post_type('package', array(
       'labels' =>array(
           'name' => 'Packages',
           'add_new_item'          => 'Add New Package',
           'add_new'               =>'Add Package',
           'featured_image'        => 'Add Package Image',
           'set_featured_image'    => 'Set Package Image',
           'remove_featured_image' => 'Remove Package Image',
           'use_featured_image'    => 'Use as Package Image',
       ),
       'public' =>true,
       'supports'           => array( 'title')
   ));

   register_taxonomy('package-type', 'package', array(

      'labels' =>array(
          'name' => 'Package Type',
      ),
      'hierarchical'      => true,
      'public' =>true,
  ));
   }
   
add_action( 'init', 'create_custom_posts' );

add_filter('wp_mail_from', function($original_email_address) {
    return 'no-reply@conceptionsindia.com'; // your desired sender email
});

add_filter('wp_mail_from_name', function($original_email_from) {
    return 'Conceptions India'; // display name for sender
});

// Test WordPress mail function
// ✅ Handle OTP Generation (AJAX)
add_action('wp_ajax_nopriv_send_otp_email', 'send_otp_email');
add_action('wp_ajax_send_otp_email', 'send_otp_email');
function send_otp_email() {
    session_start();
    $email = sanitize_email($_POST['email']);
    $otp = rand(100000, 999999);
    $_SESSION['email_otp'] = $otp;
    $_SESSION['email_to_verify'] = $email;

    $subject = "Your Complaint Form OTP";
    $message = "Your OTP is: <strong>$otp</strong><br>Use this code to verify your email.";
    $headers = ['Content-Type: text/html; charset=UTF-8'];

    if (wp_mail($email, $subject, $message, $headers)) {
        wp_send_json_success(['message' => 'OTP sent to your email.']);
    } else {
        wp_send_json_error(['message' => 'Failed to send OTP. Please try again later.']);
    }
}



// ✅ Handle OTP Verification (AJAX)
add_action('wp_ajax_nopriv_verify_otp_email', 'verify_otp_email');
add_action('wp_ajax_verify_otp_email', 'verify_otp_email');
function verify_otp_email() {
    session_start();
    $entered_otp = sanitize_text_field($_POST['otp']);
    if (isset($_SESSION['email_otp']) && $_SESSION['email_otp'] == $entered_otp) {
        $_SESSION['email_verified'] = true;
        wp_send_json_success(['message' => '✅ Email verified successfully!']);
    } else {
        wp_send_json_error(['message' => '❌ Invalid OTP. Please try again.']);
    }
}

$_SESSION['complaint_success'] = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_complaint'])) {
    session_start();

    if (empty($_SESSION['email_verified'])) {
        echo '<div class="container"><div class="alert alert-danger mt-3">❌ Please verify your email before submitting the complaint.</div></div>';
    } else {
        $admin_email = 'ceo@conceptionsinda.com, info@conceptionsinda.com, businesshead.conceptionsindia@gmail.com';
        // $admin_email ="prosantar90@gmail.com";
        $subject = "New Complaint from " . sanitize_text_field($_POST['name']);
        $message = "
            <strong>Problem:</strong> " . esc_html($_POST['problem']) . "<br>
            <strong>Area/Furniture:</strong> " . esc_html($_POST['area_furniture']) . "<br>
            <strong>Project Name:</strong> " . esc_html($_POST['project_name']) . "<br>
            <strong>Flat/House No:</strong> " . esc_html($_POST['flat_no']) . "<br>
            <strong>Phone:</strong> " . esc_html($_POST['phone_number']) . "<br>
            <strong>Email:</strong> " . esc_html($_POST['email']) . "<br>
        ";
        $attachments = [];
        if (isset($_FILES['upload-file']) && $_FILES['upload-file']['error'] === UPLOAD_ERR_OK) {
        
            // Check size (2 MB max)
            if ($_FILES['upload-file']['size'] > 2 * 1024 * 1024) {
                echo '<div class="alert alert-danger mt-3">❌ File size exceeds 2 MB limit.</div>';
            } else {
                // Use the temp file path directly
                $attachments[] = $_FILES['upload-file']['tmp_name'];
            }
        }
        $headers = ['Content-Type: text/html; charset=UTF-8'];
        wp_mail($admin_email, $subject, $message, $headers,$attachments );

        echo '<div class="container"><div class="alert alert-success mt-3">✅ Complaint sent successfully!</div></div>';

        $_SESSION['complaint_success'] = true;

      // Clear session data but keep success flag
      $success = $_SESSION['complaint_success'];
      session_start();
      $_SESSION['complaint_success'] = $success;

      // Redirect to same page (no 404)
      wp_safe_redirect(esc_url($_SERVER['REQUEST_URI']));
      exit;
    }
}




// === Popup Contact Form ===
function custom_popup_contact_form() {
    ?>
    <style>
		.wpcf7-form-control.wpcf7-textarea.wpcf7-validates-as-required.form-control.mt-1.mb-1 {
	height: 150px;
}
        /* Overlay background */
        .popup-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        /* Popup container */
        .popup-container {
            background: #fff;
            width: 80%;
            max-width: 800px;
            display: flex;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            animation: popupFade 0.3s ease;
			max-height: 57vh;
			position:relative;
        }

        /* Image side */
        .popup-image {
            width: 50%;
            background-size: cover;
            background-position: center;
			background-size: contain;
			background-repeat: no-repeat;
			background-position: center;
			height: 56vh;
			position:relative;
        }

        /* Form side */
    .popup-form {
	width: 50%;
	padding: 30px;
/* 	overflow: scroll; */
}

        /* Close button */
    	.popup-close {
			position: absolute;
			top: 0;
			right: 15px;
			font-size: 40px;
			color: #151515;
			cursor: pointer;
		}
		

        @keyframes popupFade {
            from {opacity: 0; transform: scale(0.9);}
            to {opacity: 1; transform: scale(1);}
        }

        /* Responsive */
        @media (max-width: 768px) {
            .popup-container {flex-direction: column;}
            .popup-image, .popup-form {width: 100%;}
            .popup-image {height: 200px;}
        }
    </style>

    <div class="popup-overlay" id="popupOverlay">
        
        <div class="popup-container">
			<div class="popup-close" id="popupClose">&times;</div>
            <div class="popup-image" style="background-image:url('https://conceptionsindia.com/wp-content/uploads/2025/09/diwali-offer.webp); "></div>
            <div class="popup-form">
                <h2>Contact Us</h2>
                <?php echo do_shortcode('[contact-form-7 id="68521c4" title="Pop up form"]'); ?>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const overlay = document.getElementById('popupOverlay');
            const closeBtn = document.getElementById('popupClose');

            // Example trigger after 5 seconds
            setTimeout(() => {
                overlay.style.display = 'flex';
            }, 3000);

            closeBtn.addEventListener('click', () => {
                overlay.style.display = 'none';
            });

            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    overlay.style.display = 'none';
                }
            });
        });
    </script>
    <?php
}
add_action('wp_footer', 'custom_popup_contact_form');

function my_inline_css() {
    if ( is_page(1090) ) { // page ID
        echo '<style>

.slider_head #carouselheader .carousel-item:last-child{
	background-position: center;
	background-repeat: no-repeat;
	background-size: contain;
	object-fit: cover;
}
           .slider_head #carouselheader .carousel-item .carousel-caption.text-left {
	background-color: transparent;
}

.slider_head #carouselheader {
	position: relative;
	background: #c49e5f;
}
.custom-animation {
	font-size: 18px !important;
}
@media(max-width:876px){
.slider_head #carouselheader .carousel-item {
	background-position: center;
	background-size: contain;
	height: 31vh !important;
}
.wpcf7-form-control.wpcf7-textarea.wpcf7-validates-as-required.form-control.mt-1.mb-1 {
	height: 100px !important;
}
}
        </style>';
    }
}
add_action('wp_head', 'my_inline_css');

