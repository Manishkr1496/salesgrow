<?php
function axios_general_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section(
		'axios_general_section',
		array(
			'title'    => esc_html__( 'General Settings', 'axios' ),
			'priority' => $priority,
			'panel'    => 'axios_options_panel'
		)
	);


	//Start separator
	$axios_customizer->add_setting(
		'separator_14', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_14', 
			array(
				'settings'		=> 'separator_14',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start default header logo
	$axios_customizer->add_setting(
		'axios_default_logo', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_default_logo',
			array(
			'label'      => esc_html__( 'Upload Default Logo', 'axios' ),
			'section'    => 'axios_general_section',
			'settings'   => 'axios_default_logo',
			)
		)   
	);
	//End default logo

	//Start separator
	$axios_customizer->add_setting(
		'separator_15', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_15', 
			array(
				'settings'		=> 'separator_15',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start separator
	$axios_customizer->add_setting(
		'separator_3', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_3', 
			array(
				'settings'		=> 'separator_3',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Logo Height
	$axios_customizer->add_setting(
		'axios_logo_height',
		array(
			'default' => esc_html__( '', 'axios' ),
			'transport'		=> 'refresh',
		)
	 );

	 $axios_customizer->add_control('axios_logo_height', array(
        'section'	=> 'axios_general_section',
        'label'		=> esc_html__( 'Logo Height', 'axios' ),
        'description' => esc_html__( 'Logo max height example(50px)', 'axios' ),
        'type'		=> 'text',
        'setting'	=> 'axios_logo_height'
    ));
	//End Logo Height

	//Start separator
	$axios_customizer->add_setting(
		'separator_4', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_4', 
			array(
				'settings'		=> 'separator_4',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Sticky Menu
	$axios_customizer->add_setting( 'axios_enable_sticky_menu', 
	array(
			'default'    => '0',
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_enable_sticky_menu',
			array(
				'type' => 'switch',
				'label' => esc_html__('Sticky Menu','axios'),
				'description' => esc_html__('You can show or hide sticky menu here','axios'),
				'section' => 'axios_general_section'
			)
		)
	);
	//End Sticky Menu

	//Start separator
	$axios_customizer->add_setting(
		'separator_9', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_9', 
			array(
				'settings'		=> 'separator_9',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Sticky logo
	$axios_customizer->add_setting(
		'axios_sticky_logo', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_sticky_logo',
			array(
			'label'      => esc_html__( 'Upload Your Sticky Logo', 'axios' ),
			'section'    => 'axios_general_section',
			'settings'   => 'axios_sticky_logo',
			)
		)   
	);
	//End Sticky logo

	//Start separator
	$axios_customizer->add_setting(
		'separator_7', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_7', 
			array(
				'settings'		=> 'separator_7',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Sticky Logo Height
	$axios_customizer->add_setting(
		'axios_sticky_logo_height',
		array(
			'default' => esc_html__( '25px', 'axios' ),
			'transport'		=> 'refresh',
		)
	 );

	 $axios_customizer->add_control('axios_sticky_logo_height', array(
        'section'	=> 'axios_general_section',
        'label'		=> esc_html__( 'Sticky Logo Height', 'axios' ),
        'description' => esc_html__( 'Sticky Logo max height example(20px)', 'axios' ),
        'type'		=> 'text',
        'setting'	=> 'axios_sticky_logo_height'
    ));
	//End Sticky Logo Height

	//Start separator
	$axios_customizer->add_setting(
		'separator_180', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_180', 
			array(
				'settings'		=> 'separator_180',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Footer logo
	$axios_customizer->add_setting(
		'axios_footer_logo', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_footer_logo',
			array(
			'label'      => esc_html__( 'Upload Your Footer Logo', 'axios' ),
			'section'    => 'axios_general_section',
			'settings'   => 'axios_footer_logo',
			)
		)   
	);
	//End Footer logo

	//Start separator
	$axios_customizer->add_setting(
		'separator_181', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_181', 
			array(
				'settings'		=> 'separator_181',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Footer Logo Height
	$axios_customizer->add_setting(
		'axios_footer_logo_height',
		array(
			'default' => esc_html__( '36px', 'axios' ),
			'transport'		=> 'refresh',
		)
	 );

	 $axios_customizer->add_control('axios_footer_logo_height', array(
        'section'	=> 'axios_general_section',
        'label'		=> esc_html__( 'Footer Logo Height', 'axios' ),
        'description' => esc_html__( 'Footer Logo max height example(36px)', 'axios' ),
        'type'		=> 'text',
        'setting'	=> 'axios_footer_logo_height'
    ));
	//End Footer Logo Height

	//Start separator
	$axios_customizer->add_setting(
		'separator_80', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_80', 
			array(
				'settings'		=> 'separator_80',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start favicon
	$axios_customizer->add_setting(
		'axios_favicon', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_favicon',
			array(
			'label'      => esc_html__( 'Upload Favicon', 'axios' ),
			'section'    => 'axios_general_section',
			'settings'   => 'axios_favicon',
			)
		)   
	);
	//End favicon

	//Start separator
	$axios_customizer->add_setting(
		'separator_10', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_10', 
			array(
				'settings'		=> 'separator_10',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Show off Canvas
	$axios_customizer->add_setting( 'axios_enable_go_to_top', 
	array(
		'default'    => '0',
		) 
	);
	
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_enable_go_to_top',
			array(
				'type' => 'switch',
				'label' => esc_html__('Go to Top','axios'),
				'description' => esc_html__('You can show or hide here','axios'),
				'section' => 'axios_general_section'
			)
		)
	);
	//End Show off Canvas


	//Start Go to Top Background Color
	$axios_customizer->add_setting (
        'axios_scroll_top_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_scroll_top_bg_color',
            array(
                'label'      => esc_html__('Go to Top Background Color','axios'),
                'section'    => 'axios_general_section',
                'settings'   => 'axios_scroll_top_bg_color',
            )
        )
    );
	//End Go to Top Background Color

	//Start separator
	$axios_customizer->add_setting(
		'separator_11', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_11', 
			array(
				'settings'		=> 'separator_11',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Go to Top Background Color
	$axios_customizer->add_setting (
        'axios_scroll_top__color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_scroll_top__color',
            array(
                'label'      => esc_html__('Go to Top Color','axios'),
                'section'    => 'axios_general_section',
                'settings'   => 'axios_scroll_top__color',
            )
        )
    );
	//End Go to Top Background Color


	//Start separator
	$axios_customizer->add_setting(
		'separator_13', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_13', 
			array(
				'settings'		=> 'separator_13',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Go to Top Background Color
	$axios_customizer->add_setting (
        'axios_scroll_top_bg_color_hover'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_scroll_top_bg_color_hover',
            array(
                'label'      => esc_html__('Go to Top Background Color (Hover)','axios'),
                'section'    => 'axios_general_section',
                'settings'   => 'axios_scroll_top_bg_color_hover',
            )
        )
    );
	//End Go to Top Background Color

	//Start separator
	$axios_customizer->add_setting(
		'separator_12', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_12', 
			array(
				'settings'		=> 'separator_12',
				'section'  		=> 'axios_general_section',
			)
		)
	);
	//End separator

	//Start Go to Top Background Color
	$axios_customizer->add_setting (
        'axios_scroll_top__color_hover'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_scroll_top__color_hover',
            array(
                'label'      => esc_html__('Go to Top Color (Hover)','axios'),
                'section'    => 'axios_general_section',
                'settings'   => 'axios_scroll_top__color_hover',
            )
        )
    );
	//End Go to Top Background Color
}