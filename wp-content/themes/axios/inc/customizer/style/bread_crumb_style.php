<?php
function axios_breadcrumb_style_panel($axios_customizer, $priority)
{
    $axios_customizer->add_section('axios_breadcrumb_style_setting', array(
        'title' => esc_html__('Breadcrumb Settings', 'axios'),
        'priority' => $priority,
        'panel' => 'axios_options_panel',
    ));

    //Start Hide
	$axios_customizer->add_setting( 'axios_page_hide_banner', 
	array(
		'default'    => 0,
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_page_hide_banner',
			array(
				'type' => 'switch',
				'label' => esc_html__('Hide Banner','axios'),
				'description' => esc_html__('You can show or hide ','axios'),
				'section' => 'axios_breadcrumb_style_setting'
			)
		)
	);
	//End Hide

    //Start separator
    $axios_customizer->add_setting(
        'breadcrumb_hr_0',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'breadcrumb_hr_0',
            array(
                'settings' => 'breadcrumb_hr_0',
                'section' => 'axios_breadcrumb_style_setting',
            )
        )
    );
    //End separator

    //Start Hide
	$axios_customizer->add_setting( 'axios_page_hide_breadcrumb', 
	array(
		'default'    => 0,
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_page_hide_breadcrumb',
			array(
				'type' => 'switch',
				'label' => esc_html__('Show Breadcrumb','axios'),
				'description' => esc_html__('You want to show breadcrumb click ON','axios'),
				'section' => 'axios_breadcrumb_style_setting'
			)
		)
	);
	//End Hide

    //Start separator
    $axios_customizer->add_setting(
        'breadcrumb_hr_110',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'breadcrumb_hr_110',
            array(
                'settings' => 'breadcrumb_hr_110',
                'section' => 'axios_breadcrumb_style_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_breadcrumb_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_breadcrumb_bg_color',
            array(
                'label' => esc_html__('Backgroud Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_breadcrumb_style_setting',
                'settings' => 'axios_breadcrumb_bg_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'breadcrumb_hr_1',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'breadcrumb_hr_1',
            array(
                'settings' => 'breadcrumb_hr_1',
                'section' => 'axios_breadcrumb_style_setting',
            )
        )
    );
    //End separator

    //Start default Page Banner
	$axios_customizer->add_setting(
		'axios_page_banner', 
		array(
		'transport'		=> 'refresh'
		)
	);
	$axios_customizer->add_control(
		new WP_Customize_Image_Control(
		$axios_customizer,
		'axios_page_banner',
			array(
			'label'      => esc_html__( 'Page Banner', 'axios' ),
			'section'    => 'axios_breadcrumb_style_setting',
			'settings'   => 'axios_page_banner',
			)
		)   
	);
	//End default Page Banner

    //Start separator
    $axios_customizer->add_setting(
        'breadcrumb_hr_2',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'breadcrumb_hr_2',
            array(
                'settings' => 'breadcrumb_hr_2',
                'section' => 'axios_breadcrumb_style_setting',
            )
        )
    );
    //End separator

    //Start Blog Page Custom Title
	$axios_customizer->add_setting(
		'axios_page_custom_title',
		array(
			'transport'		=> 'refresh',
		)
	 );

	 $axios_customizer->add_control('axios_page_custom_title', array(
        'section'	=> 'axios_breadcrumb_style_setting',
        'label'		=> esc_html__( 'Page Custom Title', 'axios' ),
        'description' => esc_html__( 'Enter Page Title Here', 'axios' ),
        'type'		=> 'text',
        'setting'	=> 'axios_page_custom_title'
    ));
	//End Blog Page Custom Title

    //Start separator
    $axios_customizer->add_setting(
        'breadcrumb_hr_3',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'breadcrumb_hr_3',
            array(
                'settings' => 'breadcrumb_hr_3',
                'section' => 'axios_breadcrumb_style_setting',
            )
        )
    );
    //End separator

    //Start Blog Page Custom Description
	$axios_customizer->add_setting(
		'axios_page_custom_description',
		array(
			'transport'		=> 'refresh',
		)
	 );
	 $axios_customizer->add_control('axios_page_custom_description', array(
        'section'	=> 'axios_breadcrumb_style_setting',
        'label'		=> esc_html__( 'Page Banner Description', 'axios' ),
        'description' => esc_html__( 'Enter Page Description Here', 'axios' ),
        'type'		=> 'textarea',
        'setting'	=> 'axios_page_custom_description'
    ));
	//End Blog Page Custom Description

}
