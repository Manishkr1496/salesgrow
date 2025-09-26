<?php
function axios_preloader_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_preloader_setting' , array(
        'title'      => esc_html__( 'Preloader Setting', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

    //Start Show Top Bar
	$axios_customizer->add_setting( 'axios_enable_preloader', 
	array(
		'default'    		=> '0', 
		) 
	);
	
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_enable_preloader',
			array(
				'type' 			=> 'switch',
				'label' 		=> esc_html__( 'Show Preloader','axios' ),
				'description' 	=> esc_html__( 'You can show or hide preloader','axios' ),
				'section' 		=> 'axios_preloader_setting'
			)
		)
	);
	//End Show Top Bar

	//Start separator
	$axios_customizer->add_setting(
		'separator_0', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_0', 
			array(
				'settings'		=> 'separator_0',
				'section'  		=> 'axios_preloader_setting',
			)
		)
	);
	//End separator

	//Start Preloader Background Color
	$axios_customizer->add_setting (
        'axios_preloader_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_preloader_bg_color',
            array(
                'label'      => esc_html__('Preloader Background Color','axios'),
                'section'    => 'axios_preloader_setting',
                'settings'   => 'axios_preloader_bg_color',
            )
        )
    );
	//End Preloader Background Color

	//Start separator
	$axios_customizer->add_setting(
		'separator_1', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_1', 
			array(
				'settings'		=> 'separator_1',
				'section'  		=> 'axios_preloader_setting',
			)
		)
	);
	//End separator

	//Start Preloader Border Color
	$axios_customizer->add_setting (
        'axios_preloader_border_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_preloader_border_color',
            array(
                'label'      => esc_html__('Preloader Border Color','axios'),
                'section'    => 'axios_preloader_setting',
                'settings'   => 'axios_preloader_border_color',
            )
        )
    );
	//End Preloader Border Color

	//Start separator
	$axios_customizer->add_setting(
		'separator_2', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_2', 
			array(
				'settings'		=> 'separator_2',
				'section'  		=> 'axios_preloader_setting',
			)
		)
	);
	//End separator

	//Start Preloader Animate Circle Color
	$axios_customizer->add_setting (
        'axios_preloader_animate_circle_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_preloader_animate_circle_color',
            array(
                'label'      => esc_html__('Preloader Animate Circle Color','axios'),
                'section'    => 'axios_preloader_setting',
                'settings'   => 'axios_preloader_animate_circle_color',
            )
        )
    );
	//End Preloader Animate Circle Color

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
				'section'  		=> 'axios_preloader_setting',
			)
		)
	);
	//End separator

	//Start Preloader Image
	$axios_customizer->add_setting(
		'axios_preloader_image', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_preloader_image',
			array(
			'label'      => esc_html__( 'Preloader Image', 'axios' ),
			'section'    => 'axios_preloader_setting',
			'settings'   => 'axios_preloader_image',
			)
		)   
	);
	//End Preloader Image
}