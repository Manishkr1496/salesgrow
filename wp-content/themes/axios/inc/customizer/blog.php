<?php
function axios_blog_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_blog_setting' , array(
        'title'      => esc_html__( 'Blog Setting', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

	//Start separator
	$axios_customizer->add_setting(
		'blog_hr_1', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_hr_1', 
			array(
				'settings'		=> 'blog_hr_1',
				'section'  		=> 'axios_blog_setting',
			)
		)
	);
	//End separator
}