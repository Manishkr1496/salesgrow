<?php
function axios_footer_panel( $axios_customizer, $prioriity ){
    $axios_customizer->add_section( 'axios_footer_options', 
    array(
        'title'       => esc_html__( 'Footer Settings', 'axios' ),
        'panel'		  =>'axios_options_panel',			
        'priority'    => $prioriity,
        'capability'  => 'edit_theme_options', 
    ) 
    );

    //Start default footer BG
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
			'label'      => esc_html__( 'Upload Default Logo', 'axios' ),
			'section'    => 'axios_footer_options',
			'settings'   => 'axios_footer_logo',
			)
		)   
	);
	//End default footer BG

	//Start separator
	$axios_customizer->add_setting(
		'footer_hr_0', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_0', 
			array(
				'settings'		=> 'footer_hr_0',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

    //Start Footer Background Color
	$axios_customizer->add_setting (
        'axios_footer_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_footer_bg_color',
            array(
                'label'      => esc_html__('Footer Background Color','axios'),
                'section'    => 'axios_footer_options',
                'settings'   => 'axios_footer_bg_color',
            )
        )
    );
	//End Footer Background Color

	//Start separator
	$axios_customizer->add_setting(
		'footer_hr_1', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_1', 
			array(
				'settings'		=> 'footer_hr_1',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

	//Start Footer Text Color
	$axios_customizer->add_setting (
        'axios_footer_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_footer_text_color',
            array(
                'label'      => esc_html__('Footer Text Color','axios'),
                'section'    => 'axios_footer_options',
                'settings'   => 'axios_footer_text_color',
            )
        )
    );
	//End Footer Text Color

	//Start separator
	$axios_customizer->add_setting(
		'footer_hr_2', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_2', 
			array(
				'settings'		=> 'footer_hr_2',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

	//Start Footer Title Color
	$axios_customizer->add_setting (
        'axios_footer_title_color',
		array(
			'transport'		=> 'refresh'
			)
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_footer_title_color',
            array(
                'label'      => esc_html__('Footer Title Color','axios'),
                'section'    => 'axios_footer_options',
                'settings'   => 'axios_footer_title_color',
            )
        )
    );
	//End Footer Title Color

	//Start separator
	$axios_customizer->add_setting(
		'footer_hr_3', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_3', 
			array(
				'settings'		=> 'footer_hr_3',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

	//Start Footer Link Color
	$axios_customizer->add_setting (
        'axios_footer_link_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_footer_link_color',
            array(
                'label'      => esc_html__('Footer Link Color','axios'),
                'section'    => 'axios_footer_options',
                'settings'   => 'axios_footer_link_color',
            )
        )
    );
	//End Footer Link Color

	//Start separator
	$axios_customizer->add_setting(
		'footer_hr_4', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_4', 
			array(
				'settings'		=> 'footer_hr_4',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

	//Start Footer Link Hover Color
	$axios_customizer->add_setting (
        'axios_footer_link_hover_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_footer_link_hover_color',
            array(
                'label'      => esc_html__('Footer Link Hover Color','axios'),
                'section'    => 'axios_footer_options',
                'settings'   => 'axios_footer_link_hover_color',
            )
        )
    );
	//End Footer Link Hover Color

	//Start separator
	$axios_customizer->add_setting(
		'footer_hr_5', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_5', 
			array(
				'settings'		=> 'footer_hr_5',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

	//Start Footer Button BG Color
	$axios_customizer->add_setting (
        'axios_footer_button_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_footer_button_text_color',
            array(
                'label'      => esc_html__('Footer Button Text Color','axios'),
                'section'    => 'axios_footer_options',
                'settings'   => 'axios_footer_button_text_color',
            )
        )
    );
	//End Footer Button BG Color

	//Start separator
	$axios_customizer->add_setting(
		'footer_hr_6', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_6', 
			array(
				'settings'		=> 'footer_hr_6',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

	//Start Footer Button BG Color
	$axios_customizer->add_setting (
        'axios_footer_button_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_footer_button_bg_color',
            array(
                'label'      => esc_html__('Footer Button Background Color','axios'),
                'section'    => 'axios_footer_options',
                'settings'   => 'axios_footer_button_bg_color',
            )
        )
    );
	//End Footer Button BG Color

	//Start separator
	$axios_customizer->add_setting(
		'footer_hr_7', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_7', 
			array(
				'settings'		=> 'footer_hr_7',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

	//Start Footer Button Hover Color
	$axios_customizer->add_setting (
        'axios_footer_button_hover_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_footer_button_hover_color',
            array(
                'label'      => esc_html__('Footer Button Hover Color','axios'),
                'section'    => 'axios_footer_options',
                'settings'   => 'axios_footer_button_hover_color',
            )
        )
    );
	//End Footer Button Hover Color

	//Start separator
	$axios_customizer->add_setting(
		'footer_hr_8', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_8', 
			array(
				'settings'		=> 'footer_hr_8',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

    //Start footer logo size
	 $axios_customizer->add_setting(
		'axios_footer_logo_size',
		array(
			'transport'		=> 'refresh',
		)
	 );

	 $axios_customizer->add_control('axios_footer_logo_size', array(
        'section'	=> 'axios_footer_options',
        'label'		=> esc_html__( 'Logo Size', 'axios' ),
        'description'=> esc_html__( 'Logo max height example(50px)', 'axios' ),
        'type'		=> 'text',
        'setting'	=> 'axios_footer_logo_size'
    ));
	//End footer logo size

    //Start separator
	$axios_customizer->add_setting(
		'footer_hr_10', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_10', 
			array(
				'settings' => 'footer_hr_10',
				'section'  => 'axios_footer_options',
			)
		)
	);
	//End separator

    //footer Link
    $axios_customizer->add_setting('footer_link', array(
        'default'		=> '#',
        'transport'		=> 'refresh',
    ));
    $axios_customizer->add_control('footer_link', array(
        'section' 		=> 'axios_footer_options',
        'label'		 	=> esc_html__( 'Custom Link', 'axios' ),
        'type'		  	=> 'text',
        'setting' 		=> 'footer_link'
    ));

    //Start separator
	$axios_customizer->add_setting(
		'footer_hr_11', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'footer_hr_11', 
			array(
				'settings'		=> 'footer_hr_11',
				'section'  		=> 'axios_footer_options',
			)
		)
	);
	//End separator

	//footer copyright
	$axios_customizer->add_setting('axios_footer_copyright', array(
		'transport'		=> 'refresh',
	));
	$axios_customizer->add_control('axios_footer_copyright', array(
		'section'	=> 'axios_footer_options',
		'label'		=> esc_html__( 'Copyright', 'axios' ),
		'type'		=> 'textarea',
		'setting'	=> 'axios_footer_copyright'	
	));

}
