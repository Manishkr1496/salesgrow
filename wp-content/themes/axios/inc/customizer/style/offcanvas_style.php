<?php
function axios_offcanvas_style_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_offcanvas_setting' , array(
        'title'      => esc_html__( 'Offcanvas Settings', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

	//Start enabal
    $axios_customizer->add_setting('axios_enable_offcanvas',
		array(
			'default' => 0
		)
    );
    $axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_enable_offcanvas',
			array(
				'type' => 'switch',
				'label' => esc_html__('Show OFF Canvas', 'axios'),
				'description' => esc_html__('You can show or hide offcanvas', 'axios'),
				'section' => 'axios_offcanvas_setting',
			)
		)
    );
    //End enabal

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_00', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_00', 
			array(
				'settings'		=> 'offcanvas_hr_00',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start default header logo
	$axios_customizer->add_setting(
		'axios_offcanvas_logo', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_offcanvas_logo',
			array(
			'label'      => esc_html__( 'Offcanvas Logo', 'axios' ),
			'section'    => 'axios_offcanvas_setting',
			'settings'   => 'axios_offcanvas_logo',
			)
		)   
	);
	//End default logo

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_0', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_0', 
			array(
				'settings'		=> 'offcanvas_hr_0',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start container size
    $axios_customizer->add_setting(
        'axios_offcanvas_logo_height',
        array(
			'default'   => '50px',
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_offcanvas_logo_height', array(
        'section'     => 'axios_offcanvas_setting',
        'label'       => esc_html__('Logo Height', 'axios'),
        'description' => esc_html__('Logo max height example(50px)', 'axios'),
        'type'        => 'text',
        'setting'     => 'axios_offcanvas_logo_height',
    ));
    //End container size

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_1', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_1', 
			array(
				'settings'		=> 'offcanvas_hr_1',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Email Address
    $axios_customizer->add_setting(
        'axios_offcanvas_email_address',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_offcanvas_email_address', array(
        'section'     => 'axios_offcanvas_setting',
        'label'       => esc_html__('Email Address', 'axios'),
        'description' => esc_html__('Offcanvas email address', 'axios'),
        'type'        => 'text',
        'setting'     => 'axios_offcanvas_email_address',
    ));
    //End Email Address

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_email', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_email', 
			array(
				'settings'		=> 'offcanvas_hr_email',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Phone Number
    $axios_customizer->add_setting(
        'axios_offcanvas_phone_number',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_offcanvas_phone_number', array(
        'section'     => 'axios_offcanvas_setting',
        'label'       => esc_html__('Phone Number', 'axios'),
        'description' => esc_html__('Offcanvas phone number', 'axios'),
        'type'        => 'text',
        'setting'     => 'axios_offcanvas_phone_number',
    ));
    //End Phone Number

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_phone', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_phone', 
			array(
				'settings'		=> 'offcanvas_hr_phone',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Address
	$axios_customizer->add_setting('axios_offcanvas_address', array(
		'transport'		=> 'refresh',
	));
	$axios_customizer->add_control('axios_offcanvas_address', array(
		'section'	    => 'axios_offcanvas_setting',
		'label'			=> esc_html__( 'Address', 'axios' ),
		'description'	=> esc_html__('Offcanvas address', 'axios'),
		'type'		    => 'textarea',
		'setting'	    => 'axios_offcanvas_address'	
	));
	//End Address

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_address', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_address', 
			array(
				'settings'		=> 'offcanvas_hr_address',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_offcanvas_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_offcanvas_bg_color',
            array(
                'label'       => esc_html__('Background Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section'     => 'axios_offcanvas_setting',
                'settings'    => 'axios_offcanvas_bg_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_3', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_3', 
			array(
				'settings'		=> 'offcanvas_hr_3',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_offcanvas_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_offcanvas_text_color',
            array(
                'label'       => esc_html__('Text Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section'     => 'axios_offcanvas_setting',
                'settings'    => 'axios_offcanvas_text_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_2', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_2', 
			array(
				'settings'		=> 'offcanvas_hr_2',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_offcanvas_social_icon_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_offcanvas_social_icon_color',
            array(
                'label'       => esc_html__('Social Icon Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section'     => 'axios_offcanvas_setting',
                'settings'    => 'axios_offcanvas_social_icon_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_4', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_4', 
			array(
				'settings'		=> 'offcanvas_hr_4',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
	$axios_customizer->add_setting(
		'axios_offcanvas_button_color'
	);
	$axios_customizer->add_control(
		new WP_Customize_Color_Control(
			$axios_customizer,
			'axios_offcanvas_button_color',
			array(
				'label'       => esc_html__('Social Button Color', 'axios'),
				'description' => esc_html__('Pick color', 'axios'),
				'section'     => 'axios_offcanvas_setting',
				'settings'    => 'axios_offcanvas_button_color',
			)
		)
	);
	//End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_5', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_5', 
			array(
				'settings'		=> 'offcanvas_hr_5',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_offcanvas_button_hover_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_offcanvas_button_hover_color',
            array(
                'label'       => esc_html__('Button hover Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section'     => 'axios_offcanvas_setting',
                'settings'    => 'axios_offcanvas_button_hover_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_6', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_6', 
			array(
				'settings'		=> 'offcanvas_hr_6',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_offcanvas_hamburger_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_offcanvas_hamburger_bg_color',
            array(
                'label'       => esc_html__('Hamburger Background Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section'     => 'axios_offcanvas_setting',
                'settings'    => 'axios_offcanvas_hamburger_bg_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_7', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_7', 
			array(
				'settings'		=> 'offcanvas_hr_7',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_offcanvas_hamburger_icon_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_offcanvas_hamburger_icon_color',
            array(
                'label'       => esc_html__('Hamburger Icon Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section'     => 'axios_offcanvas_setting',
                'settings'    => 'axios_offcanvas_hamburger_icon_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'offcanvas_hr_8', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'offcanvas_hr_8', 
			array(
				'settings'		=> 'offcanvas_hr_8',
				'section'  		=> 'axios_offcanvas_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_offcanvas_hamburger_clode_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_offcanvas_hamburger_clode_color',
            array(
                'label'       => esc_html__('Hamburger Close Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section'     => 'axios_offcanvas_setting',
                'settings'    => 'axios_offcanvas_hamburger_clode_color',
            )
        )
    );
    //End Body Background Color
}