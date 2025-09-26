<?php
function axios_button_style_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_button_setting' , array(
        'title'      => esc_html__( 'Button Settings', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

	//Start Background Color
    $axios_customizer->add_setting(
        'axios_button_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_button_bg_color',
            array(
                'label' => esc_html__('Button Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_button_setting',
                'settings' => 'axios_button_bg_color',
            )
        )
    );
    //End Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_style_hr_0', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_style_hr_0', 
			array(
				'settings'		=> 'button_style_hr_0',
				'section'  		=> 'axios_button_setting',
			)
		)
	);
	//End separator

	//Start Background Color
    $axios_customizer->add_setting(
        'axios_button_bg_hover_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_button_bg_hover_color',
            array(
                'label' => esc_html__('Button Hover Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_button_setting',
                'settings' => 'axios_button_bg_hover_color',
            )
        )
    );
    //End Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_style_hr_1', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_style_hr_1', 
			array(
				'settings'		=> 'button_style_hr_1',
				'section'  		=> 'axios_button_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_button_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_button_text_color',
            array(
                'label' => esc_html__('Button Text Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_button_setting',
                'settings' => 'axios_button_text_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_style_hr_2', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_style_hr_2', 
			array(
				'settings'		=> 'button_style_hr_2',
				'section'  		=> 'axios_button_setting',
			)
		)
	);
	//End separator

	//Start Body Background Color
    $axios_customizer->add_setting(
        'axios_button_hover_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_button_hover_text_color',
            array(
                'label' => esc_html__('Button Text Hover Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_button_setting',
                'settings' => 'axios_button_hover_text_color',
            )
        )
    );
    //End Body Background Color

	//Start separator
	$axios_customizer->add_setting(
		'button_style_hr_3', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'button_style_hr_3', 
			array(
				'settings'		=> 'button_style_hr_3',
				'section'  		=> 'axios_button_setting',
			)
		)
	);
	//End separator

	//Start container size
    $axios_customizer->add_setting(
        'axios_button_border_radius',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_button_border_radius', array(
        'section' => 'axios_button_setting',
        'label' => esc_html__('Button Border Radius', 'axios'),
        'description' => esc_html__('Border Radius example(5px)', 'axios'),
        'type' => 'text',
        'setting' => 'axios_button_border_radius',
    ));
    //End container size
}