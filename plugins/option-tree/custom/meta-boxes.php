<?php
/**
 * Initialize the custom Meta Boxes.
 */
add_action( 'admin_init', 'custom_meta_boxes' );

/**
 * Meta Boxes demo code.
 *
 * You can find all the available option types in demo-theme-options.php.
 *
 * @return    void
 * @since     2.0
 */
function custom_meta_boxes() {

  /**
   * Create a custom meta boxes array that we pass to
   * the OptionTree Meta Box API Class.
   */


  //  home metabox



 

  $home_page_meta_box = array(
    'id'          => 'home_meta_box',
    'title'       => __( '<h1>Home Page Layout</h2>', 'theme-text-domain' ),
    'desc'        => '',
    'pages'       => array( 'page' ),
    'context'     => 'normal',
    'priority'    => 'high',
    'fields'      => array(   
      
      /* Info Tab */

 
      array(
        'id'          => 'mobile_image_1',
        'label'       => __( 'Mobile Image 1', 'theme-text-domain' ),
        'type'        => 'upload',
      ),
      array(
        'id'          => 'mobile_image_2',
        'label'       => __( 'Mobile Image 2', 'theme-text-domain' ),
        'type'        => 'upload',
      ),
      array(
        'id'          => 'download_image',
        'label'       => __( 'Download Image', 'theme-text-domain' ),
        'type'        => 'upload',
      )
     
    ),
);

  
  /**
   * Register our meta boxes using the
   * ot_register_meta_box() function.
   */
  if ( function_exists( 'ot_register_meta_box' ) )
    //ot_register_meta_box( $event_metabox );

$post_id = $_GET['post'] ? $_GET['post'] : $_POST['post_ID'];
$template_file = get_post_meta($post_id, '_wp_page_template', TRUE);

/*if ($template_file == 'about-us.php') {
    ot_register_meta_box( $about_page_tagline_meta_box );
    ot_register_meta_box( $about_page_team_meta_box );

}*/

/* if ($template_file == 'contact-us.php') {
    ot_register_meta_box( $contact_page_meta_box );
} */

if ($template_file == 'home_template.php') {
  ot_register_meta_box( $home_page_meta_box );
}

/* if ($template_file == 'custom_page_template.php') {
  ot_register_meta_box( $custom_page_meta_box );
}


    ot_register_meta_box( $testimonials_page_meta_box ); */


}
