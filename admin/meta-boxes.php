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
    'title'       => __( '<h1>Home Page Layout</h2>', 'meliodus' ),
    'desc'        => '',
    'pages'       => array( 'page' ),
    'context'     => 'normal',
    'priority'    => 'high',
    'fields'      => array(   
      
      /* Info Tab */

      array(
        'label'       => __( 'Slider section', 'meliodus' ),
        'id'          => 'top_section',
        'type'        => 'tab'
      ),
      array(
        'id'          => 'top_id',
        'label'       => __( 'Top Slider', 'meliodus' ),
        'desc'        => __( 'Add your slides' ),
        'type'        => 'list-item',
        'operator'    => 'and',
        'settings'    => array(

          array(
            'id'          => 'top_background',
            'label'       => __( 'Background Image', 'meliodus' ),
            'type'        => 'upload',
            
          ),
          array(
            'id'          => 'top_heading',
            'label'       => __( 'Heading', 'meliodus' ),
            'type'        => 'textarea',
            
          ),

          array(
            'id'          => 'top_sub_heading',
            'label'       => __( 'Sub Heading', 'meliodus' ),
            'type'        => 'textarea',
          ),
          array(
            'id'          => 'top_section_buuton_1',
            'label'       => __( 'Button 1 Text :', 'meliodus' ),
            'type'        => 'text'
          ),
          array(
            'id'          => 'top_section_buuton_1_link',
            'label'       => __( 'Button 1 link:', 'meliodus' ),
            'type'        => 'text'
          ),
          array(
            'id'          => 'top_section_buuton_2',
            'label'       => __( 'Button 2 Text :', 'meliodus' ),
            'type'        => 'text'
          ),
          array(
            'id'          => 'top_section_buuton_2_link',
            'label'       => __( 'Button 2 link:', 'meliodus' ),
            'type'        => 'text'
          ),
          array(
            'id'          => 'top_section_buuton_large',
            'label'       => __( 'Button large Text :', 'meliodus' ),
            'type'        => 'text'
          ),
          array(
            'id'          => 'top_section_buuton_large_link',
            'label'       => __( 'Button large link:', 'meliodus' ),
            'type'        => 'text'
          ),
        )
      ),
      array(
        'label'       => __( 'Features section', 'meliodus' ),
        'id'          => 'feature_section',
        'type'        => 'tab'
      ),
      array(
        'id'          => 'feature_id',
        'label'       => __( 'Features', 'meliodus' ),
        'desc'        => __( 'Add your features' ),
        'type'        => 'list-item',
        'operator'    => 'and',
        'settings'    => array(
              array(
                'id'        => 'feature_icon',
                'label'     => 'Feature\'s icon',
                'std'       => '',
                'type'      => 'upload',
              ),
          )
      ),
      array(
        'label'       => __( 'About Section', 'meliodus' ),
        'id'          => 'about_section',
        'type'        => 'tab'
      ),
      array(
        'id'          => 'about_background',
        'label'       => __( 'Background image', 'meliodus' ),
        'type'        => 'upload',
      ),

      array(
        'id'          => 'about_heading',
        'label'       => __( 'Heading', 'meliodus' ),
        'type'        => 'text'
      ),

      array(
        'id'          => 'about_content',
        'label'       => __( 'Content', 'meliodus' ),
        'type'        => 'textarea',
      ),
      array(
        'label'       => __( 'Services section', 'meliodus' ),
        'id'          => 'services_section',
        'type'        => 'tab'
      ),

      array(
        'id'          => 'services_heading',
        'label'       => __( 'Heading', 'meliodus' ),
        'type'        => 'text'
      ),

      array(
        'id'          => 'services_id',
        'label'       => __( 'Services', 'meliodus' ),
        'desc'        => __( 'Add your services' ),
        'type'        => 'list-item',
        'operator'    => 'and',
        'settings'    => array(
          array(
            'id'        => 'service_icon',
            'label'     => 'Service Icon',
            'std'       => '',
            'type'      => 'upload',
          )
        )
      ),
      array(
        'label'       => __( 'Capabilities section', 'meliodus' ),
        'id'          => 'capabilities_section',
        'type'        => 'tab'
      ),
      array(
        'id'          => 'capabilities_heading',
        'label'       => __( 'Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'capabilities_id',
        'label'       => __( 'Capabilities', 'meliodus' ),
        'desc'        => __( 'Add your capabilities' ),
        'type'        => 'list-item',
        'operator'    => 'and',
        'settings'    => array(  
          array(
            'id'        => 'capabilities_description',
            'label'     => 'Description',
            'std'       => '',
            'type'      => 'textarea',
          ),
        )
      ),
      array(
        'label'       => __( 'How we work section', 'meliodus' ),
        'id'          => 'work_section',
        'type'        => 'tab'
      ),
      array(
        'id'          => 'work_heading',
        'label'       => __( 'Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'work_step_1_image',
        'label'       => __( 'Step 1 Image', 'meliodus' ),
        'type'        => 'upload'
      ),
      array(
        'id'          => 'work_step_1_title',
        'label'       => __( 'Step 1 Title', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'work_step_1_content',
        'label'       => __( 'Step 1 Content', 'meliodus' ),
        'type'        => 'textarea'
      ),
      array(
        'id'          => 'work_step_2_image',
        'label'       => __( 'Step 2 Image', 'meliodus' ),
        'type'        => 'upload'
      ),
      array(
        'id'          => 'work_step_2_title',
        'label'       => __( 'Step 2 Title', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'work_step_2_content',
        'label'       => __( 'Step 2 Content', 'meliodus' ),
        'type'        => 'textarea'
      ),
      array(
        'id'          => 'work_step_3_image',
        'label'       => __( 'Step 3 Image', 'meliodus' ),
        'type'        => 'upload'
      ),
      array(
        'id'          => 'work_step_3_title',
        'label'       => __( 'Step 3 Title', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'work_step_3_content',
        'label'       => __( 'Step 3 Content', 'meliodus' ),
        'type'        => 'textarea'
      ),
      array(
        'id'          => 'work_step_4_image',
        'label'       => __( 'Step 4 Image', 'meliodus' ),
        'type'        => 'upload'
      ),
      array(
        'id'          => 'work_step_4_title',
        'label'       => __( 'Step 4 Title', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'work_step_4_content',
        'label'       => __( 'Step 4 Content', 'meliodus' ),
        'type'        => 'textarea'
      ),
      array(
        'id'          => 'work_step_5_image',
        'label'       => __( 'Step 5 Image', 'meliodus' ),
        'type'        => 'upload'
      ),
      array(
        'id'          => 'work_step_5_title',
        'label'       => __( 'Step 5 Title', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'work_step_5_content',
        'label'       => __( 'Step 5 Content', 'meliodus' ),
        'type'        => 'textarea'
      ),
      array(
        'id'          => 'work_step_arrow_image',
        'label'       => __( 'Step Arrow Image', 'meliodus' ),
        'type'        => 'upload'
      ),
      array(
        'label'       => __( 'Projects section', 'meliodus' ),
        'id'          => 'projects_section',
        'type'        => 'tab'
      ),
      array(
        'id'          => 'projects_heading',
        'label'       => __( 'Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'projects_sub_heading',
        'label'       => __( 'Sub Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'projects_button_text',
        'label'       => __( 'Button Text:', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'projects_button_link',
        'label'       => __( 'Button link:', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'projects_id',
        'label'       => __( 'Projects', 'meliodus' ),
        'desc'        => __( 'Add your projects' ),
        'type'        => 'list-item',
        'operator'    => 'and',
        'settings'    => array(
              array(
                'id'        => 'project_img',
                'label'     => 'Project\'s Image',
                'std'       => '',
                'type'      => 'upload',
              ),
              array(
                'id'        => 'project_name',
                'label'     => 'Project\'s Name',
                'std'       => '',
                'type'      => 'text',
              ),
              array(
                'id'        => 'project_owner',
                'label'     => 'Project\'s Owner name',
                'std'       => '',
                'type'      => 'text',
              ),
          )
      ),
      array(
        'label'       => __( 'Testimonial section', 'meliodus' ),
        'id'          => 'testimonial_section',
        'type'        => 'tab'
      ),
      array(
        'id'          => 'testimonial_heading',
        'label'       => __( 'Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'testimonial_id',
        'label'       => __( 'Testimonials', 'meliodus' ),
        'desc'        => __( 'Add your testimonials' ),
        'type'        => 'list-item',
        'operator'    => 'and',
        'settings'    => array(
              array(
                'id'        => 'testimonial_img',
                'label'     => 'Testimonial Image',
                'std'       => '',
                'type'      => 'upload',
              ),
              array(
                'id'        => 'testimonial_content',
                'label'     => 'Content',
                'std'       => '',
                'type'      => 'textarea',
              ),
          )
      ),
      array(
        'label'       => __( 'Partners section', 'meliodus' ),
        'id'          => 'partners_section',
        'type'        => 'tab'
      ),
      array(
        'id'          => 'partners_heading',
        'label'       => __( 'Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'partners_id',
        'label'       => __( 'Partners', 'meliodus' ),
        'desc'        => __( 'Add your partners' ),
        'type'        => 'list-item',
        'operator'    => 'and',
        'settings'    => array(
              array(
                'id'        => 'partner_img',
                'label'     => 'Partner\'s Logo',
                'std'       => '',
                'type'      => 'upload',
              )
          )
      ),
      array(
        'label'       => __( 'Contact section', 'meliodus' ),
        'id'          => 'contact_section',
        'type'        => 'tab'
      ),
      array(
        'id'          => 'contact_heading',
        'label'       => __( 'Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'contact_sub_heading',
        'label'       => __( 'Sub Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'contact_map',
        'label'       => __( 'Map', 'meliodus' ),
        'type'        => 'textarea'
      ),
      array(
        'id'          => 'contact_address_heading',
        'label'       => __( 'Address Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'contact_address',
        'label'       => __( 'Address', 'meliodus' ),
        'type'        => 'textarea'
      ),
      array(
        'id'          => 'contact_operating_hours_heading',
        'label'       => __( 'Operating Hours Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'contact_operating_hours',
        'label'       => __( 'Operating Hours', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'contact_phone_heading',
        'label'       => __( 'Phone Heading', 'meliodus' ),
        'type'        => 'text'
      ),
      array(
        'id'          => 'contact_phone',
        'label'       => __( 'Phone No', 'meliodus' ),
        'type'        => 'text'
      ),
    ),
);

$portfolio_page_meta_box = array(
  'id'          => 'portfolio_meta_box',
  'title'       => __( '<h1>Portfolio Page Layout</h2>', 'meliodus' ),
  'desc'        => '',
  'pages'       => array( 'page' ),
  'context'     => 'normal',
  'priority'    => 'high',
  'fields'      => array(   
    array(
      'label'       => __( 'Slider Section', 'meliodus' ),
      'id'          => 'portfolio_slider_section',
      'type'        => 'tab'
    ),
    array(
      'id'          => 'portfolio_slider_id',
      'label'       => __( 'Top Slider', 'meliodus' ),
      'desc'        => __( 'Add your slides' ),
      'type'        => 'list-item',
      'operator'    => 'and',
      'settings'    => array(

        array(
          'id'          => 'portfolio_top_background',
          'label'       => __( 'Background Image', 'meliodus' ),
          'type'        => 'upload',
          
        ),
        array(
          'id'          => 'portfolio_line1',
          'label'       => __( 'Line 1 Content', 'meliodus' ),
          'type'        => 'text',
          
        ),

        array(
          'id'          => 'portfolio_line2',
          'label'       => __( 'Line 2 Content', 'meliodus' ),
          'type'        => 'text',

        ),
      )
    ),
    array(
      'label'       => __( 'Project Gallery Section', 'meliodus' ),
      'id'          => 'portfolio_gallery_section',
      'type'        => 'tab'
    ),
    array(
      'id'          => 'portfolio_project_id',
      'label'       => __( 'Project Gallery', 'meliodus' ),
      'desc'        => __( 'Add your projects' ),
      'type'        => 'list-item',
      'operator'    => 'and',
      'settings'    => array(
        array(
          'label'     => __( 'Gallery', 'meliodus' ),
          'id'        => 'portfolio_gallery',
          'type'      => 'gallery'
        ),
      )
    ),
    array(
      'label'       => __( 'VR 360 Section', 'meliodus' ),
      'id'          => 'vr_section',
      'type'        => 'tab'
    ),
    array(
      'id'          => 'vr_heading',
      'label'       => __( 'Heading', 'meliodus' ),
      'type'        => 'text',
    ),
    array(
      'id'          => 'vr_id',
      'label'       => __( 'VR 360 Gallery', 'meliodus' ),
      'desc'        => __( 'Add your panaromic images' ),
      'type'        => 'list-item',
      'operator'    => 'and',
      'settings'    => array(
        array(
          'label'     => __( 'Panaromic Image', 'meliodus' ),
          'id'        => 'vr_panaromic_image',
          'type'      => 'upload'
        ),
        array(
          'label'     => __( 'Thumbnail Image', 'meliodus' ),
          'id'        => 'vr_thumbnail_image',
          'type'      => 'upload'
        ),
      )
    ),
  )
);

$packages_page_meta_box = array(
  'id'          => 'packages_meta_box',
  'title'       => __( '<h1>Packages Page Layout</h2>', 'meliodus' ),
  'desc'        => '',
  'pages'       => array( 'page' ),
  'context'     => 'normal',
  'priority'    => 'high',
  'fields'      => array(   
    array(
      'label'       => __( 'Slider Section', 'meliodus' ),
      'id'          => 'packages_slider_section',
      'type'        => 'tab'
    ),
    array(
      'label'     => __( 'Slider', 'meliodus' ),
      'id'        => 'packages_slider',
      'title'     => 'Slider',
      'desc'      => 'Create your slider',
      'type'      => 'gallery'
    ),
    array(
      'label'       => __( 'FAQ Section', 'meliodus' ),
      'id'          => 'packages_faq_section',
      'type'        => 'tab'
    ),
    array(
      'label'     => __( 'Header', 'meliodus' ),
      'id'        => 'packages_faq_header',
      'type'      => 'text'
    ),
    array(
      'id'          => 'packages_faq_id',
      'label'       => __( 'FAQ Section', 'meliodus' ),
      'desc'        => __( 'Add your FAQs' ),
      'type'        => 'list-item',
      'operator'    => 'and',
      'settings'    => array(
        array(
          'label'     => __( 'Description', 'meliodus' ),
          'id'        => 'packages_faq_desc',
          'type'      => 'textarea'
        ),
      )
    ),
  )
);

$webzine_page_meta_box = array(
  'id'          => 'webzine',
  'title'       => __( '<h1>Webzine Page Layout</h2>', 'meliodus' ),
  'desc'        => '',
  'pages'       => array( 'page' ),
  'context'     => 'normal',
  'priority'    => 'high',
  'fields'      => array(   
    
    /* Top Section */

    array(
      'label'       => __( 'Top Section', 'meliodus' ),
      'id'          => 'top_secion',
      'type'        => 'tab'
    ),

    array(
      'id'          => 'top_secion_text',
      'label'       => __( 'Header Text', 'meliodus' ),
      'type'        => 'text'
    ),

    /* Webzine Portfolio */

    array(
      'label'       => __( 'Webzine Portfolio', 'meliodus' ),
      'id'          => 'webzine_portfolio',
      'type'        => 'tab'
    ),
    array(
      'id'          => 'webzine_portfolio_background_image',
      'label'       => __( 'Background Image', 'meliodus' ),
      'type'        => 'upload'
    ),

    array(
      'id'          => 'webzine_portfolio_header_1',
      'label'       => __( 'Header 1', 'meliodus' ),
      'type'        => 'text'
    ),

    array(
      'id'          => 'webzine_portfolio_btn_1_text',
      'label'       => __( 'Button 1 Text', 'meliodus' ),
      'type'        => 'text'
    ),

    array(
      'id'          => 'webzine_portfolio_btn_1_link',
      'label'       => __( 'Button 1 Link', 'meliodus' ),
      'type'        => 'text'
    ),


    array(
      'id'          => 'webzine_portfolio_header_2',
      'label'       => __( 'Header 2', 'meliodus' ),
      'type'        => 'text'
    ),

    array(
      'id'          => 'webzine_portfolio_btn_2_text',
      'label'       => __( 'Button 2 Text', 'meliodus' ),
      'type'        => 'text'
    ),

    array(
      'id'          => 'webzine_portfolio_btn_2_link',
      'label'       => __( 'Button 2 Link', 'meliodus' ),
      'type'        => 'text'
    ),


    /* Page Sections */

    array(
      'label'       => __( 'Page Sections', 'meliodus' ),
      'id'          => 'webzine_sections',
      'type'        => 'tab'
    ),

    array(
      'id'          => 'webzine_section_lists',
      'label'       => __( 'Add Your Sections Here', 'meliodus' ),
      'type'        => 'list-item',
      'operator'    => 'and',
      'settings'    => array(
        array(
          'id'          => 'webzine_section_lists_tag',
          'label'       => __( 'Category Name (Please enter exact category name as in Posts -> Category Section i.e. url -> http://conceptionsindia.com/wp-admin/edit-tags.php?taxonomy=category)', 'meliodus' ),
          'type'        => 'Text',
          
        ))),


  /*  Colaborate Section */

  array(
    'label'       => __( 'Colaborate Section', 'meliodus' ),
    'id'          => 'colaborate_section',
    'type'        => 'tab'
  ),
  array(
    'id'          => 'colaborate_section_background_image',
    'label'       => __( 'Background Image', 'meliodus' ),
    'type'        => 'upload'
  ),

  array(
    'id'          => 'colaborate_section_header',
    'label'       => __( 'Header', 'meliodus' ),
    'type'        => 'text'
  ),

  array(
    'id'          => 'colaborate_section_btn_text',
    'label'       => __( 'Button Text', 'meliodus' ),
    'type'        => 'text'
  ),

  array(
    'id'          => 'colaborate_section_btn_link',
    'label'       => __( 'Button Link', 'meliodus' ),
    'type'        => 'text'
  ),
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

if ($template_file == 'home_template.php') {
  ot_register_meta_box( $home_page_meta_box );
}
if ($template_file == 'home_page.php') {
  ot_register_meta_box( $home_page_meta_box );
}
 if ($template_file == 'portfolio_template.php') {
  ot_register_meta_box( $portfolio_page_meta_box );
}
if ($template_file == 'packages_template.php') {
  ot_register_meta_box( $packages_page_meta_box );
}

if ($template_file == 'webzine.php') {
  ot_register_meta_box( $webzine_page_meta_box );
}

/* ot_register_meta_box( $testimonials_page_meta_box ); */


}
