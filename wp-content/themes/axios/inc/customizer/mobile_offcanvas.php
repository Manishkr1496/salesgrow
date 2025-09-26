<?php
function axios_offcanvas_sidebar_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_offcanvas_sidebar_setting' , array(
        'title'      => esc_html__( 'Offcanvas Sidebar Setting', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

	// Offcanvas Sidebar Logo Control Start
	$axios_customizer->add_setting( 'offcanvas_sidebar_logo_enable_disable', 
	array(
		'default'    => '0',
		) 
	);
	
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'offcanvas_sidebar_logo_enable_disable',
			array(
				'type' => 'switch',
				'label' => esc_html__('Offcanvas Sidebar Logo','axios'),
				'description' => esc_html__('You can enable or disable offcanvas sidebar logo here','axios'),
				'section' => 'axios_offcanvas_sidebar_setting'
			)
		)
	);
	// Offcanvas Sidebar Logo Control End

	//Start separator
	$axios_customizer->add_setting(
		'separator_30', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_30', 
			array(
				'settings'		=> 'separator_30',
				'section'  		=> 'axios_offcanvas_sidebar_setting',
			)
		)
	);
	//End separator

	//Start Offcanvas Sidebar Logo Image
	$axios_customizer->add_setting(
		'axios_offcanvas_sidebar_logo_img', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_offcanvas_sidebar_logo_img',
			array(
			'label'      => esc_html__( 'Logo', 'axios' ),
			'section'    => 'axios_offcanvas_sidebar_setting',
			'settings'   => 'axios_offcanvas_sidebar_logo_img',
			)
		)   
	);
	//End Offcanvas Sidebar Logo Image

	//Start separator
	$axios_customizer->add_setting(
		'separator_31', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_31', 
			array(
				'settings'		=> 'separator_31',
				'section'  		=> 'axios_offcanvas_sidebar_setting',
			)
		)
	);
	//End separator

	//Start Offcanvas Sidebar Logo Height
	$axios_customizer->add_setting(
		'axios_offcanvas_sidebar_logo_image_height',
		array(
			'default' => esc_html__( '30px', 'axios' ),
			'transport'		=> 'refresh',
		)
	);

	$axios_customizer->add_control('axios_offcanvas_sidebar_logo_image_height', array(
        'section'	=> 'axios_offcanvas_sidebar_setting',
        'label'		=> esc_html__( 'Logo Height', 'axios' ),
        'description' => esc_html__( 'Logo height example(30px)', 'axios' ),
        'type'		=> 'text',
        'setting'	=> 'axios_offcanvas_sidebar_logo_image_height'
    ));
	//End Offcanvas Sidebar Logo Height

	//Start separator
	$axios_customizer->add_setting(
		'separator_32', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_32', 
			array(
				'settings'		=> 'separator_32',
				'section'  		=> 'axios_offcanvas_sidebar_setting',
			)
		)
	);
	//End separator

	//Start Offcanvas Sidebar Logo Margin Bottom
	$axios_customizer->add_setting(
		'axios_offcanvas_sidebar_logo_bottom_margin',
		array(
			'default' => esc_html__( '20px', 'axios' ),
			'transport'		=> 'refresh',
		)
	);

	$axios_customizer->add_control('axios_offcanvas_sidebar_logo_bottom_margin', array(
        'section'	=> 'axios_offcanvas_sidebar_setting',
        'label'		=> esc_html__( 'Logo Margin Bottom', 'axios' ),
        'description' => esc_html__( 'Logo Margin Bottom example(20px)', 'axios' ),
        'type'		=> 'text',
        'setting'	=> 'axios_offcanvas_sidebar_logo_bottom_margin'
    ));
	//End Offcanvas Sidebar Logo Margin Bottom

	//Start separator
	$axios_customizer->add_setting(
		'separator_33', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_33', 
			array(
				'settings'		=> 'separator_33',
				'section'  		=> 'axios_offcanvas_sidebar_setting',
			)
		)
	);
	//End separator

	//Start Mobile Sidebar Menu Text Normal Color
	$axios_customizer->add_setting (
        'axios_mobile_sidebar_menu_normal_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_mobile_sidebar_menu_normal_color',
            array(
                'label'       => esc_html__('Mobile Menu Normal Color','axios'),
                'description' => esc_html__('Pic Color','axios'),
                'section'     => 'axios_offcanvas_sidebar_setting',
                'settings'    => 'axios_mobile_sidebar_menu_normal_color',
            )
        )
    );
	//End Mobile Sidebar Menu Text Normal Color

	//Start separator
	$axios_customizer->add_setting(
		'separator_34', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_34', 
			array(
				'settings'		=> 'separator_34',
				'section'  		=> 'axios_offcanvas_sidebar_setting',
			)
		)
	);
	//End separator

	//Start Mobile Sidebar Menu Text Hover Color
	$axios_customizer->add_setting (
        'axios_mobile_sidebar_menu_hover_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_mobile_sidebar_menu_hover_color',
            array(
                'label'       => esc_html__('Mobile Menu Hover Color','axios'),
                'description' => esc_html__('Pic Color','axios'),
                'section'     => 'axios_offcanvas_sidebar_setting',
                'settings'    => 'axios_mobile_sidebar_menu_hover_color',
            )
        )
    );
	//End Mobile Sidebar Menu Text Hover Color

	//Start separator
	$axios_customizer->add_setting(
		'separator_35', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_35', 
			array(
				'settings'		=> 'separator_35',
				'section'  		=> 'axios_offcanvas_sidebar_setting',
			)
		)
	);
	//End separator

	//Start Mobile Sidebar Menu Text Active Color
	$axios_customizer->add_setting (
        'axios_mobile_sidebar_menu_active_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_mobile_sidebar_menu_active_color',
            array(
                'label'       => esc_html__('Mobile Menu Active Color','axios'),
                'description' => esc_html__('Pic Color','axios'),
                'section'     => 'axios_offcanvas_sidebar_setting',
                'settings'    => 'axios_mobile_sidebar_menu_active_color',
            )
        )
    );
	//End Mobile Sidebar Menu Text Active Color
}