<?php
function mel_header_options( $options = array() ){
	$options = array(
		
      array(
        'id'          => 'header_logo',
        'label'       => __( 'Header Logo', 'meliodus' ),
        'desc'        => '',
        'std'         => MEL_URI.'/admin/assets/images/conceptionsindia.jpg',
        'type'        => 'upload',
        'section'     => 'header_options',
        'condition'   => '',
        'operator'    => 'and'
      ),
      array(
        'id'          => 'facebook_header',
        'label'       => __( 'Facebook', 'meliodus' ),
        'desc'        => __( 'Enter your facebook link' ),
        'type'        => 'text',
        'section'     => 'header_options',
      ),
      array(
        'id'          => 'instagram_header',
        'label'       => __( 'Instagram', 'meliodus' ),
        'desc'        => __( 'Enter your instagram link' ),
        'type'        => 'text',
        'section'     => 'header_options',
      ),
    
      array(
        'id'          => 'twitter_header',
        'label'       => __( 'Twitter', 'meliodus' ),
        'desc'        => __( 'Enter your twitter link' ),
        'type'        => 'text',
        'section'     => 'header_options',
      ),
      array(
        'id'          => 'youtube_header',
        'label'       => __( 'Youtube', 'meliodus' ),
        'desc'        => __( 'Enter your youtube link' ),
        'type'        => 'text',
        'section'     => 'header_options',
      ),   
      array(
        'id'          => 'email_header',
        'label'       => __( 'Email', 'meliodus' ),
        'desc'        => __( 'Enter your email' ),
        'type'        => 'text',
        'section'     => 'header_options',
      ),   
      array(
        'id'          => 'phone_header',
        'label'       => __( 'Phone', 'meliodus' ),
        'desc'        => __( 'Enter your phone' ),
        'type'        => 'text',
        'section'     => 'header_options',
      ),
      array(
        'id'          => 'houzz_header',
        'label'       => __( 'Houzz', 'meliodus' ),
        'desc'        => __( 'Enter your houzz url :' ),
        'type'        => 'text',
        'section'     => 'header_options',
      ),
	);

	return apply_filters( 'mel_header_options', $options );
}
?>