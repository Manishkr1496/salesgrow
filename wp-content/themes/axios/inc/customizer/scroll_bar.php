<?php
function axios_scroll_bar_panel($axios_customizer, $priority)
{
    $axios_customizer->add_section('axios_scroll_bar_setting', array(
        'title'    => esc_html__('Scroll Bar Setting', 'axios'),
        'priority' => $priority,
        'panel'    => 'axios_options_panel',
    ));

    //Start enabal global setting
    $axios_customizer->add_setting('axios_scroll_bar_enabel',
        array(
            'default' => '1',
            'sanitize_callback' => 'axios_sanitize_integer',
        )
    );
    $axios_customizer->add_control(
        new axios_Customize_Switch_Control(
            $axios_customizer,
            'axios_scroll_bar_enabel',
            array(
                'type'        => 'switch',
                'label'       => esc_html__('Show ScrollBar', 'axios'),
                'description' => esc_html__('You can show or hide ScrollBar', 'axios'),
                'section'     => 'axios_scroll_bar_setting',
            )
        )
    );
    //End enabal global setting

    //Start separator
    $axios_customizer->add_setting(
        'scroll_bar_hr_0',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'scroll_bar_hr_0',
            array(
                'settings' => 'scroll_bar_hr_0',
                'section'  => 'axios_scroll_bar_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_scroll_bar_color',
        array(
            'default' => '#6722B5',
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_scroll_bar_color',
            array(
                'label'       => esc_html__('ScrollBar Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section'     => 'axios_scroll_bar_setting',
                'settings'    => 'axios_scroll_bar_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'scroll_bar_hr_1',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'scroll_bar_hr_1',
            array(
                'settings' => 'scroll_bar_hr_1',
                'section'  => 'axios_scroll_bar_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_scroll_bar_rail_bg',
        array(
            'default' => '#000000',
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_scroll_bar_rail_bg',
            array(
                'label'       => esc_html__('Rail Background', 'axios'),
                'description' => esc_html__('Enter Rail Background color', 'axios'),
                'section'     => 'axios_scroll_bar_setting',
                'settings'    => 'axios_scroll_bar_rail_bg',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'scroll_bar_hr_3',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'scroll_bar_hr_3',
            array(
                'settings' => 'scroll_bar_hr_3',
                'section'  => 'axios_scroll_bar_setting',
            )
        )
    );
    //End separator

    //Start container size
    $axios_customizer->add_setting(
        'axios_scroll_bar_cursor_width',
        array(
            'default' => esc_html__('14', 'axios'),
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_scroll_bar_cursor_width', array(
        'section'     => 'axios_scroll_bar_setting',
        'label'       => esc_html__('Cursor Width', 'axios'),
        'description' => esc_html__('Enter Cursor Width', 'axios'),
        'type'        => 'text',
        'setting'     => 'axios_scroll_bar_cursor_width',
    ));
    //End container size

    //Start separator
    $axios_customizer->add_setting(
        'scroll_bar_hr_4',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'scroll_bar_hr_4',
            array(
                'settings' => 'scroll_bar_hr_4',
                'section' => 'axios_scroll_bar_setting',
            )
        )
    );
    //End separator

    //Start container size
    $axios_customizer->add_setting(
        'axios_scroll_bar_cursor_min_width',
        array(
            'default' => esc_html__('120', 'axios'),
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_scroll_bar_cursor_min_width', array(
        'section'     => 'axios_scroll_bar_setting',
        'label'       => esc_html__('Cursor Min Height', 'axios'),
        'description' => esc_html__('Enter Cursor Min Height', 'axios'),
        'type'        => 'text',
        'setting'     => 'axios_scroll_bar_cursor_min_width',
    ));
    //End container size

    //Start separator
    $axios_customizer->add_setting(
        'scroll_bar_hr_5',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'scroll_bar_hr_5',
            array(
                'settings' => 'scroll_bar_hr_5',
                'section' => 'axios_scroll_bar_setting',
            )
        )
    );
    //End separator

    //Start container size
    $axios_customizer->add_setting(
        'axios_scroll_bar_cursor_scroll_speed',
        array(
            'default' => esc_html__('60', 'axios'),
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_scroll_bar_cursor_scroll_speed', array(
        'section'     => 'axios_scroll_bar_setting',
        'label'       => esc_html__('Scroll Speed', 'axios'),
        'description' => esc_html__('Enter Scroll Speed', 'axios'),
        'type'        => 'text',
        'setting'     => 'axios_scroll_bar_cursor_scroll_speed',
    ));
    //End container size

    //Start separator
    $axios_customizer->add_setting(
        'scroll_bar_hr_6',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'scroll_bar_hr_6',
            array(
                'settings' => 'scroll_bar_hr_6',
                'section' => 'axios_scroll_bar_setting',
            )
        )
    );
    //End separator

    //Start container size
    $axios_customizer->add_setting(
        'axios_scroll_bar_cursor_scroll_step',
        array(
            'default' => esc_html__('110', 'axios'),
            'transport' => 'refresh',
        )
    );

    $axios_customizer->add_control('axios_scroll_bar_cursor_scroll_step', array(
        'section'     => 'axios_scroll_bar_setting',
        'label'       => esc_html__('Mouse Scroll Step', 'axios'),
        'description' => esc_html__('Enter Mouse Scroll Step', 'axios'),
        'type'        => 'text',
        'setting'     => 'axios_scroll_bar_cursor_scroll_step',
    ));
    //End container size

    //Start separator
    $axios_customizer->add_setting(
        'scroll_bar_hr_7',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'scroll_bar_hr_7',
            array(
                'settings' => 'scroll_bar_hr_7',
                'section'  => 'axios_scroll_bar_setting',
            )
        )
    );
    //End separator

}
