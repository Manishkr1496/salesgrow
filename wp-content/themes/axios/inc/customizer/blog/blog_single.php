<?php
function axios_blog_single_style_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_blog_single_style_setting' , array(
        'title'      => esc_html__( 'Blog Single', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_blog_setting'
    ) );


	//Start
	$axios_customizer->add_setting( 'axios_blog_single_sidebar_setting', array(
		'default'           => 'blog_single_no_sidebar',
		'transport'	        => 'postMessage',
	) );
	$axios_customizer->add_control( 'axios_blog_single_sidebar_setting', array(
		'label'   => esc_html__( 'Sidebar Setting', 'axios' ),
		'section' => 'axios_blog_single_style_setting',
		'type'    => 'select',
		'choices' => array(
			'blog_single_no_sidebar' => esc_html__( 'Full Width', 'axios' ),
			'2left' => esc_html__( 'Left Sidebar', 'axios' ),
			'2right'  => esc_html__( 'Right Sidebar', 'axios' ),
		),
	) );
	//End

	//Start separator
	$axios_customizer->add_setting(
		'blog_single_hr_00', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_single_hr_00', 
			array(
				'settings'		=> 'blog_single_hr_00',
				'section'  		=> 'axios_blog_single_style_setting',
			)
		)
	);
	//End separator

	//Start Hide Author
	$axios_customizer->add_setting( 'axios_blog_single_hide_author', 
	array(
		'default'    => 0,
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_blog_single_hide_author',
			array(
				'type' => 'switch',
				'label' => esc_html__('Hide Author','axios'),
				'description' => esc_html__('You can show or hide Author','axios'),
				'section' => 'axios_blog_single_style_setting'
			)
		)
	);
	//End Hide Author

	//Start separator
	$axios_customizer->add_setting(
		'blog_single_hr_1', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_single_hr_1', 
			array(
				'settings'		=> 'blog_single_hr_1',
				'section'  		=> 'axios_blog_single_style_setting',
			)
		)
	);
	//End separator

	//Start Hide Date
	$axios_customizer->add_setting( 'axios_blog_single_hide_comment', 
	array(
		'default'    => 0,
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_blog_single_hide_comment',
			array(
				'type' => 'switch',
				'label' => esc_html__('Hide Comment','axios'),
				'description' => esc_html__('You can show or hide comment','axios'),
				'section' => 'axios_blog_single_style_setting'
			)
		)
	);
	//End Hide Date

	//Start separator
	$axios_customizer->add_setting(
		'blog_single_hr_2', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_single_hr_2', 
			array(
				'settings'		=> 'blog_single_hr_2',
				'section'  		=> 'axios_blog_single_style_setting',
			)
		)
	);
	//End separator

	//Start Hide Published
	$axios_customizer->add_setting( 'axios_blog_single_hide_published', 
	array(
		'default'    => 0,
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_blog_single_hide_published',
			array(
				'type' => 'switch',
				'label' => esc_html__('Hide Published','axios'),
				'description' => esc_html__('You can show or hide published','axios'),
				'section' => 'axios_blog_single_style_setting'
			)
		)
	);
	//End Hide Published

	//Start separator
	$axios_customizer->add_setting(
		'blog_single_hr_3', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_single_hr_3', 
			array(
				'settings'		=> 'blog_single_hr_3',
				'section'  		=> 'axios_blog_single_style_setting',
			)
		)
	);
	//End separator

	//Start Hide Category
	$axios_customizer->add_setting( 'axios_blog_single_hide_categiry', 
	array(
		'default'    => 0,
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_blog_single_hide_categiry',
			array(
				'type' => 'switch',
				'label' => esc_html__('Hide Category','axios'),
				'description' => esc_html__('You can show or hide categiry','axios'),
				'section' => 'axios_blog_single_style_setting'
			)
		)
	);
	//End Hide Category

	//Start separator
	$axios_customizer->add_setting(
		'blog_single_hr_4', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_single_hr_4', 
			array(
				'settings'		=> 'blog_single_hr_4',
				'section'  		=> 'axios_blog_single_style_setting',
			)
		)
	);
	//End separator
}