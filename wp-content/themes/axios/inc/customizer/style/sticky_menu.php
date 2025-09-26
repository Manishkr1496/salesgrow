<?php
function axios_sticky_style_panel($axios_customizer, $priority)
{
    $axios_customizer->add_section('axios_sticky_style_setting', array(
        'title' => esc_html__('Sticky Menu Settings', 'axios'),
        'priority' => $priority,
        'panel' => 'axios_options_panel',
    ));

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sticky_menu_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_menu_bg_color',
            array(
                'label' => esc_html__('Sticky Menu Background Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sticky_style_setting',
                'settings' => 'axios_sticky_menu_bg_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_0',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_0',
            array(
                'label' => esc_html__('Menu', 'axios'),
                'settings' => 'sticky_menu_hr_0',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sticky_menu_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_menu_text_color',
            array(
                'label' => esc_html__('Menu Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sticky_style_setting',
                'settings' => 'axios_sticky_menu_text_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_1',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_1',
            array(
                'settings' => 'sticky_menu_hr_1',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sticky_menu_text_hover_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_menu_text_hover_color',
            array(
                'label' => esc_html__('Menu Hover Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sticky_style_setting',
                'settings' => 'axios_sticky_menu_text_hover_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_2',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_2',
            array(
                'settings' => 'sticky_menu_hr_2',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sticky_menu_text_archive_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_menu_text_archive_color',
            array(
                'label' => esc_html__('Menu Active Color', 'axios'),
                'description' => esc_html__('Pick color', 'axios'),
                'section' => 'axios_sticky_style_setting',
                'settings' => 'axios_sticky_menu_text_archive_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_3',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_3',
            array(
                'settings' => 'sticky_menu_hr_3',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sticky_menu_dropdown_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_menu_dropdown_bg_color',
            array(
                'label' => esc_html__('Dropdown Menu Background Color', 'axios'),
                'description' => esc_html__('Pick bg color', 'axios'),
                'section' => 'axios_sticky_style_setting',
                'settings' => 'axios_sticky_menu_dropdown_bg_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_4',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_4',
            array(
                'settings' => 'sticky_menu_hr_4',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sticky_menu_dropdown_text_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_menu_dropdown_text_color',
            array(
                'label' => esc_html__('Dropdown Menu Color', 'axios'),
                'description' => esc_html__('Pick text color', 'axios'),
                'section' => 'axios_sticky_style_setting',
                'settings' => 'axios_sticky_menu_dropdown_text_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_5',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_5',
            array(
                'settings' => 'sticky_menu_hr_5',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
        'axios_sticky_menu_dropdown_hover_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_menu_dropdown_hover_color',
            array(
                'label' => esc_html__('Dropdown Menu Hover Color', 'axios'),
                'description' => esc_html__('Pick text color', 'axios'),
                'section' => 'axios_sticky_style_setting',
                'settings' => 'axios_sticky_menu_dropdown_hover_color',
            )
        )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_6',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_6',
            array(
                'settings' => 'sticky_menu_hr_6',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start
    $axios_customizer->add_setting(
        'axios_sticky_menu_dropdown_hover_bg_color'
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_menu_dropdown_hover_bg_color',
            array(
                'label' => esc_html__('Dropdown Menu Hover Background Color', 'axios'),
                'description' => esc_html__('Pick text color', 'axios'),
                'section' => 'axios_sticky_style_setting',
                'settings' => 'axios_sticky_menu_dropdown_hover_bg_color',
            )
        )
    );
    //End

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_7',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_7',
            array(
                'settings' => 'sticky_menu_hr_7',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Color
	$axios_customizer->add_setting (
        'axios_sticky_sign_in_text_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_sign_in_text_color',
            array(
                'label'      => esc_html__('Text Color','axios'),
                'description'      => esc_html__('Select Text Color','axios'),
                'section'    => 'axios_sticky_style_setting',
                'settings'   => 'axios_sticky_sign_in_text_color',
            )
        )
    );
	//End Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_8',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_8',
            array(
                'settings' => 'sticky_menu_hr_8',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Color
	$axios_customizer->add_setting (
        'axios_sticky_sign_in_text_hover_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_sign_in_text_hover_color',
            array(
                'label'      => esc_html__('Hover Color','axios'),
                'description'      => esc_html__('Select Hover Color','axios'),
                'section'    => 'axios_sticky_style_setting',
                'settings'   => 'axios_sticky_sign_in_text_hover_color',
            )
        )
    );
	//End Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_9',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_9',
            array(
                'settings' => 'sticky_menu_hr_9',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Color
	$axios_customizer->add_setting (
        'axios_sticky_download_border_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_download_border_color',
            array(
                'label'      => esc_html__('Button Border Color','axios'),
                'description'      => esc_html__('Select Button Border Color','axios'),
                'section'    => 'axios_sticky_style_setting',
                'settings'   => 'axios_sticky_download_border_color',
            )
        )
    );
	//End Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_10',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_10',
            array(
                'settings' => 'sticky_menu_hr_10',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Color
	$axios_customizer->add_setting (
        'axios_sticky_download_text_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_download_text_color',
            array(
                'label'      => esc_html__('Button Link Color','axios'),
                'description'      => esc_html__('Select text Color','axios'),
                'section'    => 'axios_sticky_style_setting',
                'settings'   => 'axios_sticky_download_text_color',
            )
        )
    );
	//End Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_11',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_11',
            array(
                'settings' => 'sticky_menu_hr_11',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Color
    $axios_customizer->add_setting (
        'axios_sticky_download_text_hover_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_download_text_hover_color',
            array(
                'label'      => esc_html__('Button Link Hover Color','axios'),
                'description'      => esc_html__('Select Text Hover Color','axios'),
                'section'    => 'axios_sticky_style_setting',
                'settings'   => 'axios_sticky_download_text_hover_color',
            )
        )
    );
    //End Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_12',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_12',
            array(
                'settings' => 'sticky_menu_hr_12',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator
    
    //Start Color
	$axios_customizer->add_setting (
        'axios_sticky_download_btn_bg_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_download_btn_bg_color',
            array(
                'label'      => esc_html__('Button Background Color','axios'),
                'description'      => esc_html__('Select Button Hover Color','axios'),
                'section'    => 'axios_sticky_style_setting',
                'settings'   => 'axios_sticky_download_btn_bg_color',
            )
        )
    );
	//End Color

    //Start separator
    $axios_customizer->add_setting(
        'sticky_menu_hr_13',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'sticky_menu_hr_13',
            array(
                'settings' => 'sticky_menu_hr_13',
                'section' => 'axios_sticky_style_setting',
            )
        )
    );
    //End separator

    //Start Color
	$axios_customizer->add_setting (
        'axios_sticky_download_btn_hover_color',
        array(
            'default'     => ''
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_sticky_download_btn_hover_color',
            array(
                'label'      => esc_html__('Button Background Hover Color','axios'),
                'description'      => esc_html__('Select Button Hover Color','axios'),
                'section'    => 'axios_sticky_style_setting',
                'settings'   => 'axios_sticky_download_btn_hover_color',
            )
        )
    );
	//End Color
}
