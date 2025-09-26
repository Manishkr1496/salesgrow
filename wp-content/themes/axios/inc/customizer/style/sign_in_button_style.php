<?php
function axios_sign_in_button_style_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_sign_in_button_setting' , array(
        'title'      => esc_html__( 'Sign In Button Style', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sign_in_button_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sign_in_button_bg_color',
            array(
                'label' => esc_html__('Background Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sign_in_button_setting',
                'settings' => 'axios_sign_in_button_bg_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_hr_0', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_hr_0', 
			array(
				'settings'		=> 'button_hr_0',
				'section'  		=> 'axios_sign_in_button_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sign_in_button_border_color_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sign_in_button_border_color_color',
            array(
                'label' => esc_html__('Border Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sign_in_button_setting',
                'settings' => 'axios_sign_in_button_border_color_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_hr_1', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_hr_1', 
			array(
				'settings'		=> 'button_hr_1',
				'section'  		=> 'axios_sign_in_button_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sign_in_button_icon_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sign_in_button_icon_bg_color',
            array(
                'label' => esc_html__('Icon Background Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sign_in_button_setting',
                'settings' => 'axios_sign_in_button_icon_bg_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_hr_2', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_hr_2', 
			array(
				'settings'		=> 'button_hr_2',
				'section'  		=> 'axios_sign_in_button_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sign_in_button_hover_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sign_in_button_hover_bg_color',
            array(
                'label' => esc_html__('Hover Background', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sign_in_button_setting',
                'settings' => 'axios_sign_in_button_hover_bg_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_hr_3', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_hr_3', 
			array(
				'settings'		=> 'button_hr_3',
				'section'  		=> 'axios_sign_in_button_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sign_in_button_hover_border_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sign_in_button_hover_border_color',
            array(
                'label' => esc_html__('Hover Border Colo', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sign_in_button_setting',
                'settings' => 'axios_sign_in_button_hover_border_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_hr_4', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_hr_4', 
			array(
				'settings'		=> 'button_hr_4',
				'section'  		=> 'axios_sign_in_button_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sign_in_button_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sign_in_button_text_color',
            array(
                'label' => esc_html__('Text Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sign_in_button_setting',
                'settings' => 'axios_sign_in_button_text_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_hr_5', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_hr_5', 
			array(
				'settings'		=> 'button_hr_5',
				'section'  		=> 'axios_sign_in_button_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sign_in_button_hover_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sign_in_button_hover_text_color',
            array(
                'label' => esc_html__('Hover Text Colo', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sign_in_button_setting',
                'settings' => 'axios_sign_in_button_hover_text_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_hr_6', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_hr_6', 
			array(
				'settings'		=> 'button_hr_6',
				'section'  		=> 'axios_sign_in_button_setting',
			)
		)
	);
	//End separator

	//Start container size
    $axios_customizer->add_setting(
        'axios_sign_in_button_border_radius',
        array(
			'default'           => '62px',
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_sign_in_button_border_radius', array(
        'section' => 'axios_sign_in_button_setting',
        'label' => esc_html__('Button Border Radius', 'axios'),
        'description' => esc_html__('Border Radius example(5px)', 'axios'),
        'type' => 'text',
        'setting' => 'axios_sign_in_button_border_radius',
    ));
    //End container size

	//Start separator
	$axios_customizer->add_setting(
		'button_hr_7', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_hr_7', 
			array(
				'settings'		=> 'button_hr_7',
				'section'  		=> 'axios_sign_in_button_setting',
			)
		)
	);
	//End separator
}