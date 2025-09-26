<?php
function axios_404_panel($axios_customizer, $priority)
{
    $axios_customizer->add_section('axios_404_setting',
        array(
            'title'       => esc_html__('404 Page Settings', 'axios'),
            'panel'       => 'axios_options_panel',
            'priority'    => $priority,
            'capability'  => 'edit_theme_options',
            'description' => esc_html__('Allows you to customize 404 page.', 'axios'),
        )
    );

    //404
    $axios_customizer->add_setting('axios_404_title', array(
        'default'   => esc_html__('404', 'axios'),
        'transport' => 'refresh',
    ));
    $axios_customizer->add_control('axios_404_title', array(
        'label'       => esc_html__('Title', 'axios'),
        'description' => esc_html__('Enter title for 404 page', 'axios'),
        'section'     => 'axios_404_setting',
        'type'        => 'text',
        'setting'     => 'axios_404_title',
    ));

    //Start separator
    $axios_customizer->add_setting(
        '404_hr_0',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            '404_hr_0',
            array(
                'settings' => '404_hr_0',
                'section'  => 'axios_404_setting',
            )
        )
    );
    //End separator

    //404
    $axios_customizer->add_setting('axios_404_text', array(
        'default'   => esc_html__('Page Not Found', 'axios'),
        'transport' => 'refresh',
    ));
    $axios_customizer->add_control('axios_404_text', array(
        'label'       => esc_html__('Text', 'axios'),
        'description' => esc_html__('Enter text for 404 page', 'axios'),
        'section'     => 'axios_404_setting',
        'type'        => 'text',
        'setting'     => 'axios_404_text',
    ));
    //End

    //Start separator
    $axios_customizer->add_setting(
        '404_hr_1',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            '404_hr_1',
            array(
                'settings' => '404_hr_1',
                'section'  => 'axios_404_setting',
            )
        )
    );
    //End separator

    //404
    $axios_customizer->add_setting('axios_404_home_button_label', array(
        'default'   => esc_html__('Back to Homepage', 'axios'),
        'transport' => 'refresh',
    ));
    $axios_customizer->add_control('axios_404_home_button_label', array(
        'label'       => esc_html__('Back to Home Button Label', 'axios'),
        'description' => esc_html__('Enter label for "Back to Home" button', 'axios'),
        'section'     => 'axios_404_setting',
        'type'        => 'text',
        'setting'     => 'axios_404_home_button_label',
    ));
    //End

    //Start separator
    $axios_customizer->add_setting(
        '404_hr_2',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            '404_hr_2',
            array(
                'settings' => '404_hr_2',
                'section'  => 'axios_404_setting',
            )
        )
    );
    //End separator

    //Start default header logo
    $axios_customizer->add_setting(
        'axios_404_page_bg',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Image_Control(
            $axios_customizer,
            'axios_404_page_bg',
            array(
                'label'    => esc_html__('Upload 404 Page Bg', 'axios'),
                'section'  => 'axios_404_setting',
                'settings' => 'axios_404_page_bg',
            )
        )
    );
    //End default logo

    //Start separator
    $axios_customizer->add_setting(
        'team_hr_3',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'team_hr_3',
            array(
                'settings' => 'team_hr_3',
                'section'  => 'axios_404_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_404_text_color',
        array(
            'default' => '#FFFFFF',
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_404_text_color',
            array(
                'label'       => esc_html__('Text Color', 'axios'),
                'description' => esc_html__('Text Color', 'axios'),
                'section'     => 'axios_404_setting',
                'settings'    => 'axios_404_text_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'team_hr_4',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'team_hr_4',
            array(
                'settings' => 'team_hr_4',
                'section'  => 'axios_404_setting',
            )
        )
    );
    //End separator

    //Start Color
    $axios_customizer->add_setting(
        'axios_404_btn_bg_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_404_btn_bg_color',
            array(
                'label'       => esc_html__('Button Background Color', 'axios'),
                'description' => esc_html__('choose button background color', 'axios'),
                'section'     => 'axios_404_setting',
                'settings'    => 'axios_404_btn_bg_color',
            )
        )
    );
    //End Color

    //Start separator
    $axios_customizer->add_setting(
        'team_hr_5',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'team_hr_5',
            array(
                'settings' => 'team_hr_5',
                'section'  => 'axios_404_setting',
            )
        )
    );
    //End separator

    //Start Color
    $axios_customizer->add_setting(
        'axios_404_btn_text_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_404_btn_text_color',
            array(
                'label'       => esc_html__('Button Text Color', 'axios'),
                'description' => esc_html__('Choose button text color', 'axios'),
                'section'     => 'axios_404_setting',
                'settings'    => 'axios_404_btn_text_color',
            )
        )
    );
    //End Color

    //Start separator
    $axios_customizer->add_setting(
        'team_hr_6',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'team_hr_6',
            array(
                'settings' => 'team_hr_6',
                'section'  => 'axios_404_setting',
            )
        )
    );
    //End separator

}
