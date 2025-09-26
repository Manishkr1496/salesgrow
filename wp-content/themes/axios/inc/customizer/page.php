<?php
function axios_page_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_page_setting' , array(
        'title'      => esc_html__( 'Page Setting', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

	//Start
	$axios_customizer->add_setting(
		'axios_page_default_logo', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_page_default_logo',
			array(
			'label'      => esc_html__( 'Upload Page Logo', 'axios' ),
			'section'    => 'axios_page_setting',
			'settings'   => 'axios_page_default_logo',
			)
		)   
	);
	//End

	//Start Sticky Menu
	$axios_customizer->add_setting( 'axios_page_enable_sticky_menu', 
	array(
			'default'    => '0',
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_page_enable_sticky_menu',
			array(
				'type' => 'switch',
				'label' => esc_html__('Sticky Menu','axios'),
				'description' => esc_html__('You can show or hide sticky menu here','axios'),
				'section' => 'axios_page_setting'
			)
		)
	);
	//End Sticky Menu

	//Start
    $axios_customizer->add_setting(
        'axios_page_header_menu_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_header_menu_bg_color',
            array(
                'label' => esc_html__('Header Background Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_page_setting',
                'settings' => 'axios_page_header_menu_bg_color',
            )
        )
    );
    //End

	//Start
    $axios_customizer->add_setting(
        'axios_page_header_menu_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_header_menu_color',
            array(
                'label' => esc_html__('Header Menu Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_page_setting',
                'settings' => 'axios_page_header_menu_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'page_hr_0', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'page_hr_0', 
			array(
				'settings'		=> 'page_hr_0',
				'section'  		=> 'axios_page_setting',
			)
		)
	);
	//End separator

	//Start
    $axios_customizer->add_setting(
        'axios_page_header_menu_hover_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_header_menu_hover_color',
            array(
                'label' => esc_html__('Header Menu Hover Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_page_setting',
                'settings' => 'axios_page_header_menu_hover_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'page_hr_1', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'page_hr_1', 
			array(
				'settings'		=> 'page_hr_1',
				'section'  		=> 'axios_page_setting',
			)
		)
	);
	//End separator

	//Start
    $axios_customizer->add_setting(
        'axios_page_header_menu_active_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_header_menu_active_color',
            array(
                'label' => esc_html__('Header Menu Active Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_page_setting',
                'settings' => 'axios_page_header_menu_active_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'page_hr_2', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'page_hr_2', 
			array(
				'settings'		=> 'page_hr_2',
				'section'  		=> 'axios_page_setting',
			)
		)
	);
	//End separator

	//Start Color
	$axios_customizer->add_setting (
        'axios_page_sign_in_text_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_sign_in_text_color',
            array(
                'label'      => esc_html__('Text Color','axios'),
                'description'      => esc_html__('Select Text Color','axios'),
                'section'    => 'axios_page_setting',
                'settings'   => 'axios_page_sign_in_text_color',
            )
        )
    );
	//End Color

    //Start Color
	$axios_customizer->add_setting (
        'axios_page_sign_in_text_hover_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_sign_in_text_hover_color',
            array(
                'label'      => esc_html__('Hover Color','axios'),
                'description'      => esc_html__('Select Hover Color','axios'),
                'section'    => 'axios_page_setting',
                'settings'   => 'axios_page_sign_in_text_hover_color',
            )
        )
    );
	//End Color

    //Start Color
	$axios_customizer->add_setting (
        'axios_page_download_border_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_download_border_color',
            array(
                'label'      => esc_html__('Button Border Color','axios'),
                'description'      => esc_html__('Select Button Border Color','axios'),
                'section'    => 'axios_page_setting',
                'settings'   => 'axios_page_download_border_color',
            )
        )
    );
	//End Color

    //Start Color
	$axios_customizer->add_setting (
        'axios_page_download_text_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_download_text_color',
            array(
                'label'      => esc_html__('Button Link Color','axios'),
                'description'      => esc_html__('Select text Color','axios'),
                'section'    => 'axios_page_setting',
                'settings'   => 'axios_page_download_text_color',
            )
        )
    );
	//End Color

    //Start Color
    $axios_customizer->add_setting (
        'axios_page_download_text_hover_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_download_text_hover_color',
            array(
                'label'      => esc_html__('Button Link Hover Color','axios'),
                'description'      => esc_html__('Select Text Hover Color','axios'),
                'section'    => 'axios_page_setting',
                'settings'   => 'axios_page_download_text_hover_color',
            )
        )
    );
    //End Color

    //Start Color
	$axios_customizer->add_setting (
        'axios_page_download_btn_hover_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_page_download_btn_hover_color',
            array(
                'label'      => esc_html__('Button Hover Color','axios'),
                'description'      => esc_html__('Select Button Hover Color','axios'),
                'section'    => 'axios_page_setting',
                'settings'   => 'axios_page_download_btn_hover_color',
            )
        )
    );
	//End Color
}