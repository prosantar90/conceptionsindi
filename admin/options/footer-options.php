<?php
function mel_footer_options( $options = array() ){
	$options = array(

    array(
      'id'          => 'copyrights',
      'label'       => __( 'Copyright Text', 'meliodus' ),
      'type'        => 'text',
      'section'     => 'footer_options',
      'operator'    => 'and'
    ),
    array(
      'id'          => 'footer_email',
      'label'       => __( 'Email', 'meliodus' ),
      'type'        => 'text',
      'section'     => 'footer_options',
      'operator'    => 'and'
    ),		
		array(
      'id'          => 'footer_phone',
      'label'       => __( 'Phone Number', 'meliodus' ),
      'type'        => 'text',
      'section'     => 'footer_options',
      'operator'    => 'and'
    ),
		array(
      'id'          => 'facebook',
      'label'       => __( 'Facebook', 'meliodus' ),
      'desc'        => __( 'Enter your facebook link' ),
      'type'        => 'text',
      'section'     => 'footer_options',
    ),
    
    array(
      'id'          => 'instagram',
      'label'       => __( 'Instagram', 'meliodus' ),
      'desc'        => __( 'Enter your instagram link' ),
      'type'        => 'text',
      'section'     => 'footer_options',
    ),
  
    array(
      'id'          => 'twitter',
      'label'       => __( 'Twitter', 'meliodus' ),
      'desc'        => __( 'Enter your twitter link' ),
      'type'        => 'text',
      'section'     => 'footer_options',
    ),
    array(
      'id'          => 'youtube',
      'label'       => __( 'Youtube', 'meliodus' ),
      'desc'        => __( 'Enter your youtube link' ),
      'type'        => 'text',
      'section'     => 'footer_options',
    ),    
    array(
      'id'          => 'houzz',
      'label'       => __( 'Houzz', 'meliodus' ),
      'desc'        => __( 'Enter your houzz link' ),
      'type'        => 'text',
      'section'     => 'footer_options',
    ),      
	);

	return apply_filters( 'mel_footer_options', $options );
}
?>