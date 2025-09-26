<?php
function axios_blog_page_style_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_blog_page_style_setting' , array(
        'title'      => esc_html__( 'Blog Page', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_blog_setting'
    ) );

	//Start default Page Banner
	$axios_customizer->add_setting(
		'axios_blog_page_bg', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_blog_page_bg',
			array(
			'label'      => esc_html__( 'Blog Page Image', 'axios' ),
			'section'    => 'axios_blog_page_style_setting',
			'settings'   => 'axios_blog_page_bg',
			)
		)   
	);
	//End default Page Banner

	//Start separator
	$axios_customizer->add_setting(
		'blog_page_hr_0', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_page_hr_0', 
			array(
				'settings'		=> 'blog_page_hr_0',
				'section'  		=> 'axios_blog_page_style_setting',
			)
		)
	);
	//End separator
	

	//Start Background Color
	$axios_customizer->add_setting (
        'axios_blog_page_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_blog_page_bg_color',
            array(
                'label'      => esc_html__('Body Backgroud Color','axios'),
                'description'      => esc_html__('Pick body background color','axios'),
                'section'    => 'axios_blog_page_style_setting',
                'settings'   => 'axios_blog_page_bg_color',
            )
        )
    );
	//End Background Color

	//Start separator
	$axios_customizer->add_setting(
		'blog_page_hr_1', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_page_hr_1', 
			array(
				'settings'		=> 'blog_page_hr_1',
				'section'  		=> 'axios_blog_page_style_setting',
			)
		)
	);
	//End separator


	//Start
	$axios_customizer->add_setting( 'axios_blog_page_sidebar_setting', array(
		'default'           => 'blog_no_sidebar',
		'transport'	        => 'postMessage',
	) );
	$axios_customizer->add_control( 'axios_blog_page_sidebar_setting', array(
		'label'   => esc_html__( 'Sidebar Setting', 'axios' ),
		'section' => 'axios_blog_page_style_setting',
		'type'    => 'select',
		'choices' => array(
			'blog_no_sidebar' => esc_html__( 'Full Width', 'axios' ),
			'blog_left_sidebar' => esc_html__( 'Left Sidebar', 'axios' ),
			'blog_right_sidebar'  => esc_html__( 'Right Sidebar', 'axios' ),
		),
	) );
	//End

	//Start separator
	$axios_customizer->add_setting(
		'blog_page_hr_4', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_page_hr_4', 
			array(
				'settings'		=> 'blog_page_hr_4',
				'section'  		=> 'axios_blog_page_style_setting',
			)
		)
	);
	//End separator

	//Start Hide Author
	$axios_customizer->add_setting( 'axios_blog_page_hide_author', 
	array(
		'default'           => 0,
	)
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_blog_page_hide_author',
			array(
				'type' => 'switch',
				'label' => esc_html__('Hide Author','axios'),
				'description' => esc_html__('If you want to hide author click ON button','axios'),
				'section' => 'axios_blog_page_style_setting'
			)
		)
	);
	//End Hide Author

	//Start separator
	$axios_customizer->add_setting(
		'blog_page_hr_5', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_page_hr_5', 
			array(
				'settings'		=> 'blog_page_hr_5',
				'section'  		=> 'axios_blog_page_style_setting',
			)
		)
	);
	//End separator

	//Start Hide Date
	$axios_customizer->add_setting( 'axios_blog_page_hide_date', 
	array(
		'default'    => 0,
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_blog_page_hide_date',
			array(
				'type' => 'switch',
				'label' => esc_html__('Hide Date','axios'),
				'description' => esc_html__('If you want to hide date click ON button','axios'),
				'section' => 'axios_blog_page_style_setting'
			)
		)
	);
	//End Hide Date

	//Start separator
	$axios_customizer->add_setting(
		'blog_page_hr_6', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_page_hr_6', 
			array(
				'settings'		=> 'blog_page_hr_6',
				'section'  		=> 'axios_blog_page_style_setting',
			)
		)
	);
	//End separator

	//Start Hide Date
	$axios_customizer->add_setting( 'axios_blog_page_hide_categiry', 
	array(
		'default'    => 0,
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_blog_page_hide_categiry',
			array(
				'type' => 'switch',
				'label' => esc_html__('Hide Category','axios'),
				'description' => esc_html__('If you want to hide categoy click ON button','axios'),
				'section' => 'axios_blog_page_style_setting'
			)
		)
	);
	//End Hide Date

	//Start separator
	$axios_customizer->add_setting(
		'blog_page_hr_7', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_page_hr_7', 
			array(
				'settings'		=> 'blog_page_hr_7',
				'section'  		=> 'axios_blog_page_style_setting',
			)
		)
	);
	//End separator

	//Start Blog Page Custom Title
	$axios_customizer->add_setting(
		'axios_blog_page_custom_read_more',
		array(
			'transport'		=> 'refresh',
		)
	 );

	 $axios_customizer->add_control('axios_blog_page_custom_read_more', array(
        'section'	=> 'axios_blog_page_style_setting',
        'label'		=> esc_html__( 'Blog Read More Text', 'axios' ),
        'description' => esc_html__( 'Enter Blog Read More Here', 'axios' ),
        'type'		=> 'text',
        'setting'	=> 'axios_blog_page_custom_read_more'
    ));
	//End Blog Page Custom Title

	//Start separator
	$axios_customizer->add_setting(
		'blog_page_hr_8', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'blog_page_hr_8', 
			array(
				'settings'		=> 'blog_page_hr_8',
				'section'  		=> 'axios_blog_page_style_setting',
			)
		)
	);
	//End separator

	//Start
	$axios_customizer->add_setting( 'axios_blog_page_btn_setting', array(
	 	'default'           => 'rs-flat',
	 	'transport'	        => 'postMessage',
	));

	$axios_customizer->add_control( 'axios_blog_page_btn_setting', array(
	 	'label'   => esc_html__( 'Button Setting', 'axios' ),
	 	'section' => 'axios_blog_page_style_setting',
	 	'type'    => 'select',
	 	'choices' => array(
	 		'rs-default' => esc_html__( 'Default Style', 'axios' ),
	 		'rs-border' => esc_html__( 'Border Style', 'axios' ),
	 		'rs-flat' => esc_html__( 'Flat Style', 'axios' )
	 	),
	));
	//End
}