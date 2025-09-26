<?php
function axios_style_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_style_setting' , array(
        'title'      => esc_html__( 'Theme Style Settings', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

    $axios_customizer->add_setting (
        'axios_style_body_text_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_style_body_text_color',
            array(
                'label'       => esc_html__('Body Text Color','axios'),
                'description' => esc_html__('Pic Color','axios'),
                'section'     => 'axios_style_setting',
                'settings'    => 'axios_style_body_text_color',
            )
        )
    );

    //Start separator
    $axios_customizer->add_setting(
        'style_hr_31', 
        array(
            'default'           => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer, 
            'style_hr_31', 
            array(
                'settings'      => 'style_hr_31',
                'section'       => 'axios_style_setting',
            )
        )
    );
    //End separator


	$axios_customizer->add_setting (
        'axios_style_primary_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_style_primary_color',
            array(
                'label'       => esc_html__('Theme Primary Color','axios'),
                'description' => esc_html__('Pic Color','axios'),
                'section'     => 'axios_style_setting',
                'settings'    => 'axios_style_primary_color',
            )
        )
    );

    //Start separator
    $axios_customizer->add_setting(
    	'style_hr_21', 
    	array(
    		'default'           => '',
    		'sanitize_callback' => 'esc_html',
    	)
    );
    $axios_customizer->add_control(
    	new axios_Separator_Control(
    		$axios_customizer, 
    		'style_hr_21', 
    		array(
    			'settings'		=> 'style_hr_21',
    			'section'  		=> 'axios_style_setting',
    		)
    	)
    );
    //End separator

	//Start Secondaer Color
	$axios_customizer->add_setting (
        'axios_theme_style_secondaer_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_theme_style_secondaer_color',
            array(
                'label'       => esc_html__('Theme Secondary Color','axios'),
                'description' => esc_html__('Pic Color','axios'),
                'section'     => 'axios_style_setting',
                'settings'    => 'axios_theme_style_secondaer_color',
            )
        )
    );
	//End Secondaer Color

    //Start separator
    $axios_customizer->add_setting(
    	'style_hr_22', 
    	array(
    		'default'           => '',
    		'sanitize_callback' => 'esc_html',
    	)
    );
    $axios_customizer->add_control(
    	new axios_Separator_Control(
    		$axios_customizer, 
    		'style_hr_22', 
    		array(
    			'settings'		=> 'style_hr_22',
    			'section'  		=> 'axios_style_setting',
    		)
    	)
    );
    //End separator

    //Start Blog Page Title Color
	$axios_customizer->add_setting (
        'axios_blog_and_single_title_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_blog_and_single_title_color',
            array(
                'label'       => esc_html__('Blog/Single Page Title Color','axios'),
                'description' => esc_html__('Pic Color','axios'),
                'section'     => 'axios_style_setting',
                'settings'    => 'axios_blog_and_single_title_color',
            )
        )
    );
	//End  Blog Page Title Color
    
    //Start separator
    $axios_customizer->add_setting(
    	'style_hr_23', 
    	array(
    		'default'           => '',
    		'sanitize_callback' => 'esc_html',
    	)
    );
    $axios_customizer->add_control(
    	new axios_Separator_Control(
    		$axios_customizer, 
    		'style_hr_23', 
    		array(
    			'settings'		=> 'style_hr_23',
    			'section'  		=> 'axios_style_setting',
    		)
    	)
    );
    //End separator

    
    //Start Blog Page Button Color
	$axios_customizer->add_setting (
        'axios_bloge_page_button_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_bloge_page_button_color',
            array(
                'label'       => esc_html__('Blog Page Button Color','axios'),
                'description' => esc_html__('Pic Color','axios'),
                'section'     => 'axios_style_setting',
                'settings'    => 'axios_bloge_page_button_color',
            )
        )
    );
	//End  Blog Page Button Color

    //Start separator
    $axios_customizer->add_setting(
        'style_hr_24', 
        array(
            'default'           => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer, 
            'style_hr_24', 
            array(
                'settings'      => 'style_hr_24',
                'section'       => 'axios_style_setting',
            )
        )
    );
    //End separator

    //Start Blog Page Sidebar Bg Color
    $axios_customizer->add_setting (
        'axios_bloge_page_sidebar_bg_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_bloge_page_sidebar_bg_color',
            array(
                'label'       => esc_html__('Sidebar Bg Color','axios'),
                'description' => esc_html__('Pic Color','axios'),
                'section'     => 'axios_style_setting',
                'settings'    => 'axios_bloge_page_sidebar_bg_color',
            )
        )
    );
    //End  Blog Page Sidebar Bg Color
}