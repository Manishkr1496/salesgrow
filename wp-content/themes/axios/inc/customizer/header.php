<?php
function axios_header_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_header_setting' , array(
        'title'      => esc_html__( 'Header Settings', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

	//Start
    $axios_customizer->add_setting(
        'axios_header_sign_in_text',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_header_sign_in_text', array(
        'section' => 'axios_header_setting',
        'label'   => esc_html__('Sign In', 'axios'),
        'type'    => 'text',
        'setting' => 'axios_header_sign_in_text',
    ));
    //End

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_0', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_0', 
			array(
				'settings'		=> 'header_hr_0',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start Color
	$axios_customizer->add_setting (
        'axios_header_sign_in_text_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_header_sign_in_text_color',
            array(
                'label'       => esc_html__('Text Color','axios'),
                'description' => esc_html__('Select Text Color','axios'),
                'section'     => 'axios_header_setting',
                'settings'    => 'axios_header_sign_in_text_color',
            )
        )
    );
	//End Color

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_1', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_1', 
			array(
				'settings'		=> 'header_hr_1',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start Color
	$axios_customizer->add_setting (
        'axios_header_sign_in_text_hover_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_header_sign_in_text_hover_color',
            array(
                'label'       => esc_html__('Hover Color','axios'),
                'description' => esc_html__('Select Hover Color','axios'),
                'section'     => 'axios_header_setting',
                'settings'    => 'axios_header_sign_in_text_hover_color',
            )
        )
    );
	//End Color

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_2', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_2', 
			array(
				'settings'		=> 'header_hr_2',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start
    $axios_customizer->add_setting(
        'axios_header_sign_in_link',
        array(
			'default' => esc_html__( '#', 'axios' ),
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_header_sign_in_link', array(
        'section' => 'axios_header_setting',
        'label'   => esc_html__('Sign In Link', 'axios'),
        'type'    => 'text',
        'setting' => 'axios_header_sign_in_link',
    ));
    //End

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_3', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_3', 
			array(
				'settings'		=> 'header_hr_3',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start
	$axios_customizer->add_setting( 'axios_header_sign_in_link_new_tab', 
	array(
		'default'    => '1',
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_header_sign_in_link_new_tab',
			array(
				'type'        => 'switch',
				'label'       => esc_html__('Open New Tab','axios'),
				'description' => esc_html__('Open the link document in a new window or tab','axios'),
				'section'     => 'axios_header_setting'
			)
		)
	);
	//End

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_4', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_4', 
			array(
				'settings'		=> 'header_hr_4',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start
    $axios_customizer->add_setting(
        'axios_header_download_text',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_header_download_text', array(
        'section' => 'axios_header_setting',
        'label'   => esc_html__('Download', 'axios'),
        'type'    => 'text',
        'setting' => 'axios_header_download_text',
    ));
    //End

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_5', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_5', 
			array(
				'settings'		=> 'header_hr_5',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start Color
	$axios_customizer->add_setting (
        'axios_header_download_border_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_header_download_border_color',
            array(
                'label'      => esc_html__('Border Color','axios'),
                'description'      => esc_html__('Select Button Border Color','axios'),
                'section'    => 'axios_header_setting',
                'settings'   => 'axios_header_download_border_color',
            )
        )
    );
	//End Color

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_6', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_6', 
			array(
				'settings'		=> 'header_hr_6',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start Color
	$axios_customizer->add_setting (
        'axios_header_download_text_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_header_download_text_color',
            array(
                'label'      => esc_html__('Text Color','axios'),
                'description'      => esc_html__('Select text Color','axios'),
                'section'    => 'axios_header_setting',
                'settings'   => 'axios_header_download_text_color',
            )
        )
    );
	//End Color

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_7', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_7', 
			array(
				'settings'		=> 'header_hr_7',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start Color
	$axios_customizer->add_setting (
        'axios_header_download_text_hover_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_header_download_text_hover_color',
            array(
                'label'      => esc_html__('Text Hover Color','axios'),
                'description'      => esc_html__('Select Text Hover Color','axios'),
                'section'    => 'axios_header_setting',
                'settings'   => 'axios_header_download_text_hover_color',
            )
        )
    );
	//End Color

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_8', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_8', 
			array(
				'settings'		=> 'header_hr_8',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start Color
	$axios_customizer->add_setting (
        'axios_header_download_btn_hover_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_header_download_btn_hover_color',
            array(
                'label'      => esc_html__('Button Hover Color','axios'),
                'description'      => esc_html__('Select Button Hover Color','axios'),
                'section'    => 'axios_header_setting',
                'settings'   => 'axios_header_download_btn_hover_color',
            )
        )
    );
	//End Color

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_9', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_9', 
			array(
				'settings'		=> 'header_hr_9',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start
    $axios_customizer->add_setting(
        'axios_header_download_link',
        array(
            'default' => esc_html__( '#', 'axios' ),
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_header_download_link', array(
        'section' => 'axios_header_setting',
        'label' => esc_html__('Download Link', 'axios'),
        'type' => 'text',
        'setting' => 'axios_header_download_link',
    ));
    //End

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_10', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_10', 
			array(
				'settings'		=> 'header_hr_10',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start Show Top Bar
	$axios_customizer->add_setting( 'axios_header_download_link_new_tab', 
	array(
		'default'    => '1',
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_header_download_link_new_tab',
			array(
				'type' => 'switch',
				'label' => esc_html__('Open New Tab','axios'),
				'description' => esc_html__('Open the link document in a new window or tab','axios'),
				'section' => 'axios_header_setting'
			)
		)
	);
	//End Show Top Bar

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_11', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_11', 
			array(
				'settings'		=> 'header_hr_11',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start Meta Text Alignment
	$axios_customizer->add_setting( 'axios_header_width', array(
		'default'           => 'container',
		'transport'	        => 'postMessage',
	) );
	$axios_customizer->add_control( 'axios_header_width', array(
		'label'   => esc_html__( 'Header Area Width', 'axios' ),
		'section' => 'axios_header_setting',
		'type'    => 'select',
		'choices' => array(
			'container' => esc_html__( 'Container', 'axios' ),
			'container-fluid' => esc_html__( 'Container Fluid', 'axios' ),
			),
	));
	//End

	//Start separator
	$axios_customizer->add_setting(
		'header_hr_12', 
		array(
			'default'           => '',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'header_hr_12', 
			array(
				'settings'		=> 'header_hr_12',
				'section'  		=> 'axios_header_setting',
			)
		)
	);
	//End separator

	//Start Header Bg Color
	$axios_customizer->add_setting (
        'axios_style_header_bg_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_style_header_bg_color',
            array(
                'label'      => esc_html__('Header Bg Color','axios'),
                'description'      => esc_html__('Select Header Bg Color','axios'),
                'section'    => 'axios_header_setting',
                'settings'   => 'axios_style_header_bg_color',
            )
        )
    );
	//End Header Bg Color
}