<?php
function axios_main_menu_style_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_main_menu_setting' , array(
        'title'      => esc_html__( 'Main Menu Settings', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

	//Start
    $axios_customizer->add_setting(
        'axios_main_menu_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_main_menu_text_color',
            array(
                'label' => esc_html__('Menu Text Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_main_menu_setting',
                'settings' => 'axios_main_menu_text_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_0', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_0', 
			array(
				'settings'		=> 'main_menu_hr_0',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 

	//Start
    $axios_customizer->add_setting(
        'axios_main_menu_hover_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_main_menu_hover_color',
            array(
                'label' => esc_html__('Menu Hover Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_main_menu_setting',
                'settings' => 'axios_main_menu_hover_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_2', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_2', 
			array(
				'settings'		=> 'main_menu_hr_2',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 

	//Start
    $axios_customizer->add_setting(
        'axios_main_menu_active_color',
        array(
            'default' => '#FFFFFF',
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_main_menu_active_color',
            array(
                'label' => esc_html__('Menu Active Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_main_menu_setting',
                'settings' => 'axios_main_menu_active_color',
            )
        )
    );
    //End


    //Start separator
    $axios_customizer->add_setting(
    	'main_menu_hr_1', 
    	array(
    		'default'           => '',
    		'sanitize_callback' => 'esc_html',
    	)
    );
    $axios_customizer->add_control(
    	new axios_Separator_Control(
    		$axios_customizer, 
    		'main_menu_hr_1', 
    		array(
    			'settings'		=> 'main_menu_hr_1',
    			'section'  		=> 'axios_main_menu_setting',
    		)
    	)
    );
    //End separator 


	//Start
    $axios_customizer->add_setting(
        'axios_main_menu_dropdown_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_main_menu_dropdown_color',
            array(
                'label' => esc_html__('Menu Dropdown Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_main_menu_setting',
                'settings' => 'axios_main_menu_dropdown_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_3', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_3', 
			array(
				'settings'		=> 'main_menu_hr_3',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 

	//Start
    $axios_customizer->add_setting(
        'axios_main_menu_dropdown_active_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_main_menu_dropdown_active_color',
            array(
                'label' => esc_html__('Menu Dropdown Active Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_main_menu_setting',
                'settings' => 'axios_main_menu_dropdown_active_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_4', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_4', 
			array(
				'settings'		=> 'main_menu_hr_4',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 

	//Start
    $axios_customizer->add_setting(
        'axios_main_menu_dropdown_hover_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_main_menu_dropdown_hover_color',
            array(
                'label' => esc_html__('Menu Dropdown Hover Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_main_menu_setting',
                'settings' => 'axios_main_menu_dropdown_hover_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_5', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_5', 
			array(
				'settings'		=> 'main_menu_hr_5',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 

	//Start
    $axios_customizer->add_setting(
        'axios_main_menu_dropdown_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_main_menu_dropdown_bg_color',
            array(
                'label' => esc_html__('Menu Dropdown Background Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_main_menu_setting',
                'settings' => 'axios_main_menu_dropdown_bg_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_6', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_6', 
			array(
				'settings'		=> 'main_menu_hr_6',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 

	//Start
    $axios_customizer->add_setting(
        'axios_main_menu_dropdown_hover_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_main_menu_dropdown_hover_bg_color',
            array(
                'label' => esc_html__('Menu Dropdown Hover Background Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_main_menu_setting',
                'settings' => 'axios_main_menu_dropdown_hover_bg_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_07', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_07', 
			array(
				'settings'		=> 'main_menu_hr_07',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 

	//Start
    $axios_customizer->add_setting(
        'axios_main_menu_dropdown_border_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_main_menu_dropdown_border_color',
            array(
                'label' => esc_html__('Menu Dropdown Border Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_main_menu_setting',
                'settings' => 'axios_main_menu_dropdown_border_color',
            )
        )
    );
    //End

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_7', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_7', 
			array(
				'settings'		=> 'main_menu_hr_7',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 
	
	//Start container size
    $axios_customizer->add_setting(
        'axios_main_menu_lr_gap',
        array(
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_main_menu_lr_gap', array(
        'section' => 'axios_main_menu_setting',
        'label' => esc_html__('Menu Item Left/Right Gap', 'axios'),
		'description' => esc_html__('For example 10px', 'axios'),
        'type' => 'text',
        'setting' => 'axios_main_menu_lr_gap',
    ));
    //End container size

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_8', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_8', 
			array(
				'settings'		=> 'main_menu_hr_8',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 
	
	//Start container size
    $axios_customizer->add_setting(
        'axios_main_menu_top_gap',
        array(
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_main_menu_top_gap', array(
        'section' => 'axios_main_menu_setting',
        'label' => esc_html__('Menu Item Top Gap', 'axios'),
		'description' => esc_html__('For example 10px', 'axios'),
        'type' => 'text',
        'setting' => 'axios_main_menu_top_gap',
    ));
    //End container size

	//Start separator
	$axios_customizer->add_setting(
		'main_menu_hr_9', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'main_menu_hr_9', 
			array(
				'settings'		=> 'main_menu_hr_9',
				'section'  		=> 'axios_main_menu_setting',
			)
		)
	);
	//End separator 

	//Start container size
    $axios_customizer->add_setting(
        'axios_main_menu_bottom_gap',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_main_menu_bottom_gap', array(
        'section' => 'axios_main_menu_setting',
        'label' => esc_html__('Menu Item Bottom Gap', 'axios'),
		'description' => esc_html__('For example 10px', 'axios'),
        'type' => 'text',
        'setting' => 'axios_main_menu_bottom_gap',
    ));
    //End container size

}