<?php
function axios_social_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_social_setting', 
		array(
			'title'       => esc_html__( 'Social Icons', 'axios' ),
			'panel'		  =>'axios_options_panel',			
			'priority'    => $priority, 
			'capability'  => 'edit_theme_options',
			'description' => esc_html__('Allows you to customize social icons.', 'axios'), 
		) 
	);

    // Facebook
    $axios_customizer->add_setting( 'axios_facebook' , array(
        'transport'   => 'refresh',
    ) );
    $axios_customizer->add_control('axios_facebook', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'Facebook', 'axios' ),
        'setting'		=> 'axios_facebook'
    ));		
    // Twitter
    $axios_customizer->add_setting( 'axios_twitter' , array(
    'transport'   => 'refresh',
    ) );
    $axios_customizer->add_control('axios_twitter', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'Twitter', 'axios' ),
        'setting'		=> 'axios_twitter'
    ));
    // instagram
    $axios_customizer->add_setting('axios_instagram', array(
        'transport'		=> 'refresh'
    ));
    $axios_customizer->add_control('axios_instagram', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'Instagram', 'axios' ),
        'setting'		=> 'axios_instagram'
    ));
    // soundcloud
    $axios_customizer->add_setting('axios_soundcloud', array(
        'transport'		=> 'refresh'
    ));
    $axios_customizer->add_control('axios_soundcloud', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'Soundcloud', 'axios' ),
        'setting'		=> 'axios_soundcloud'
    ));
    //  YouTube
    $axios_customizer->add_setting('axios_youtube', array(
        'transport'		=> 'refresh'
    ));
    $axios_customizer->add_control('axios_youtube', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'YouTube', 'axios' ),
        'setting'		=> 'axios_youtube'
    ));
    // linkedin
    $axios_customizer->add_setting('axios_linkedin', array(
        'transport'		=> 'refresh'
    ));
    $axios_customizer->add_control('axios_linkedin', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'Linkedin', 'axios' ),
        'setting'		=> 'axios_linkedin'
    ));
    // vimeo
    $axios_customizer->add_setting('axios_vimeo', array(
        'transport'		=> 'refresh'
    ));
    $axios_customizer->add_control('axios_vimeo', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'Vimeo', 'axios' ),
        'setting'		=> 'axios_vimeo'
    ));
    //  pinterest-p
    $axios_customizer->add_setting('axios_pinterest', array(
        'transport'		=> 'refresh'
    ));
    $axios_customizer->add_control('axios_pinterest', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'Pinterest', 'axios' ),
        'setting'		=> 'axios_pinterest'
    ));
    // tumblr
    $axios_customizer->add_setting('axios_tumblr', array(
        'transport'		=> 'refresh'
    ));
    $axios_customizer->add_control('axios_tumblr', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'Tumblr', 'axios' ),
        'setting'		=> 'axios_tumblr'
    ));
    // flickr
    $axios_customizer->add_setting('axios_flickr', array(
        'transport'		=> 'refresh'
    ));
    $axios_customizer->add_control('axios_flickr', array(
        'section'		=> 'axios_social_setting',
        'label'			=> esc_html__( 'Flickr', 'axios' ),
        'setting'		=> 'axios_flickr'
    ));
}