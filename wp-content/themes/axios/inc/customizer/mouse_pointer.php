<?php
function axios_mouse_pointer_panel($axios_customizer, $priority)
{
    $axios_customizer->add_section('axios_mouse_pt_setting', array(
        'title' => esc_html__('Mouse Pointer Setting', 'axios'),
        'priority' => $priority,
        'panel' => 'axios_options_panel',
    ));

    //Start enabal global setting
    $axios_customizer->add_setting('axios_mouse_pt_enabel_pointer',
        array(
            'default' => '1',
            'sanitize_callback' => 'axios_sanitize_integer',
        )
    );
    $axios_customizer->add_control(
        new axios_Customize_Switch_Control(
            $axios_customizer,
            'axios_mouse_pt_enabel_pointer',
            array(
                'type' => 'switch',
                'label' => esc_html__('Show Pointer', 'axios'),
                'description' => esc_html__('You can show or hide Mouse Pointer', 'axios'),
                'section' => 'axios_mouse_pt_setting',
            )
        )
    );
    //End enabal global setting

    //Start separator
    $axios_customizer->add_setting(
        'mouse_pt_hr_0',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'mouse_pt_hr_0',
            array(
                'settings' => 'mouse_pt_hr_0',
                'section' => 'axios_mouse_pt_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_mouse_pt_pointer_border_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_mouse_pt_pointer_border_color',
            array(
                'label' => esc_html__('Pointer Border', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_mouse_pt_setting',
                'settings' => 'axios_mouse_pt_pointer_border_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'mouse_pt_hr_1',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'mouse_pt_hr_1',
            array(
                'settings' => 'mouse_pt_hr_1',
                'section' => 'axios_mouse_pt_setting',
            )
        )
    );
    //End separator

	//Start container size
    $axios_customizer->add_setting(
        'axios_mouse_pt_border_width',
        array(
            'default' => esc_html__('2', 'axios'),
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_mouse_pt_border_width', array(
        'section' => 'axios_mouse_pt_setting',
        'label' => esc_html__('Border Width', 'axios'),
        'description' => esc_html__('Enter Pointer Border Width', 'axios'),
        'type' => 'text',
        'setting' => 'axios_mouse_pt_border_width',
    ));
    //End container size

    //Start separator
    $axios_customizer->add_setting(
        'mouse_pt_hr_2',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'mouse_pt_hr_2',
            array(
                'settings' => 'mouse_pt_hr_2',
                'section' => 'axios_mouse_pt_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_mouse_pt_pointer_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_mouse_pt_pointer_bg_color',
            array(
                'label' => esc_html__('Pointer Background', 'axios'),
                'description' => esc_html__('Enter Pointer Background color', 'axios'),
                'section' => 'axios_mouse_pt_setting',
                'settings' => 'axios_mouse_pt_pointer_bg_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'mouse_pt_hr_4',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'mouse_pt_hr_4',
            array(
                'settings' => 'mouse_pt_hr_4',
                'section' => 'axios_mouse_pt_setting',
            )
        )
    );
    //End separator	

	//Start container size
	$axios_customizer->add_setting(
		'axios_mouse_pt_diameter',
		array(
			'default' => esc_html__('40', 'axios'),
			'transport' => 'refresh',
		)
	);

	$axios_customizer->add_control('axios_mouse_pt_diameter', array(
		'section' => 'axios_mouse_pt_setting',
		'label' => esc_html__('Diameter', 'axios'),
		'description' => esc_html__('Enter Pointer diameter Size', 'axios'),
		'type' => 'text',
		'setting' => 'axios_mouse_pt_diameter',
	));
	//End container size

    //Start separator
    $axios_customizer->add_setting(
        'mouse_pt_hr_5',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'mouse_pt_hr_5',
            array(
                'settings' => 'mouse_pt_hr_5',
                'section' => 'axios_mouse_pt_setting',
            )
        )
    );
    //End separator	

	//Start container size
    $axios_customizer->add_setting(
        'axios_mouse_pt_pointer_speed',
        array(
            'default' => esc_html__('4', 'axios'),
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_mouse_pt_pointer_speed', array(
        'section' => 'axios_mouse_pt_setting',
        'label' => esc_html__('Pointer Speed', 'axios'),
        'description' => esc_html__('Enter Pointer Scale Size', 'axios'),
        'type' => 'text',
        'setting' => 'axios_mouse_pt_pointer_speed',
    ));
    //End container size

    //Start separator
    $axios_customizer->add_setting(
        'mouse_pt_hr_6',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'mouse_pt_hr_6',
            array(
                'settings' => 'mouse_pt_hr_6',
                'section' => 'axios_mouse_pt_setting',
            )
        )
    );
    //End separator

	//Start container size
    $axios_customizer->add_setting(
        'axios_mouse_pt_hover_scale',
        array(
            'default' => esc_html__('1.3', 'axios'),
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_mouse_pt_hover_scale', array(
        'section' => 'axios_mouse_pt_setting',
        'label' => esc_html__('Hover Scale', 'axios'),
        'description' => esc_html__('Enter Pointer Scale Size', 'axios'),
        'type' => 'text',
        'setting' => 'axios_mouse_pt_hover_scale',
    ));
    //End container size

    //Start separator
    $axios_customizer->add_setting(
        'mouse_pt_hr_7',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'mouse_pt_hr_7',
            array(
                'settings' => 'mouse_pt_hr_7',
                'section' => 'axios_mouse_pt_setting',
            )
        )
    );
    //End separator

}
