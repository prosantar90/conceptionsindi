<?php

/* Linking css for admin panel */
include(MEL_DIR . '/includes/admin/enqueue.php');
add_action('admin_head', 'mel_admin_enqueue');

/* Customizing the login screen */
function mel_login_logo() { 
	$logo =  MEL_URI.'/admin/assets/images/meliodus.png';

    echo '<style type="text/css">
        body.login {
            background-color: rgb(26, 26, 26);
        }
        body.login div#login h1 a {
            background-image: url('.esc_url($logo).');
            background-position: bottom center; 
        }
    </style>';
}
add_action( 'login_enqueue_scripts', 'mel_login_logo' );
/* filter theme option header */
function investment_header_version_text($output){
    return 'MELIODUS <small>vs</small> '.MEL_VERSION;
  }
  add_filter('ot_header_version_text', 'investment_header_version_text');

  /* add customizer link in theme option header */
add_action('ot_header_list', 'mel_customizer_link');
function mel_customizer_link(){
  echo '<li style="margin-top:9px"><a class="option-tree-ui-button button button-primary" style="color:#fff" href="'.admin_url().'customize.php">Customizer</a></li>';
}

/* Hide option tree from dashboard */
add_filter('ot_show_pages', '__return_false' );
/* Hide New Layout option from Theme Options */
add_filter('ot_show_new_layout', '__return_false' );

/* Tweak to textarea */
add_filter( 'ot_override_forced_textarea_simple', '__return_true' );
function your_filter_function( $value, $id ) { if ( $id == 'your_custom_id' ) { $value = true; } return $value; } add_filter( 'ot_override_forced_textarea_simple', 'your_filter_function', 10, 2 );

/* Filter to show only title in list-item */
add_filter( 'ot_list_item_settings', 'filter_ot_list_item_settings', 10, 2 );
function filter_ot_list_item_settings( $settings, $id ) {

  // Only remove settings from a specific option
  if ( $id == 'order_list_id' )
    return array();

  return $settings;

}

/**
 * Modify List Item Label to be more user friendly
 */
function change_ot_list_item_label( $list_label, $list_id ) {

    if ( "order_list_id" == $list_id ) {
       $list_label = 'Description';
    }
    if ( "team_id" == $list_id || "testimonial_id" == $list_id) {
        $list_label = 'Name';
     }
     
 
    return $list_label;
 
 }
 add_filter( 'ot_list_item_title_label', 'change_ot_list_item_label', 10, 2 );