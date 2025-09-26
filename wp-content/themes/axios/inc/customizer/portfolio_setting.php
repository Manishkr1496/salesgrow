<?php
function axios_portfolio_panel($axios_customizer, $priority){
    $axios_customizer->add_section('axios_portfolio_setting', array(
        'title'    => esc_html__('Portfolio Settings', 'axios'),
        'priority' => $priority,
        'panel'    => 'axios_options_panel',
    ));

    //Start enabal
    $axios_customizer->add_setting('axios_enable_portfolio_page_banner',
    array(
        'default' => 0
    )
    );
    $axios_customizer->add_control(
    new axios_Customize_Switch_Control(
        $axios_customizer,
        'axios_enable_portfolio_page_banner',
        array(
            'type'        => 'switch',
            'label'       => esc_html__('Show Portfolio Page Banner', 'axios'),
            'description' => esc_html__('You can select banner show or hide', 'axios'),
            'section'     => 'axios_portfolio_setting',
        )
    )
    );
    //End enabal

    //Start separator
    $axios_customizer->add_setting(
    'portfolio_hr_00',
    array(
        'default' => '',
        'sanitize_callback' => 'esc_html',
    )
    );
    $axios_customizer->add_control(
    new axios_Separator_Control(
        $axios_customizer,
        'portfolio_hr_00',
        array(
            'settings' => 'portfolio_hr_00',
            'section' => 'axios_portfolio_setting',
        )
    )
    );
    //End separator

    //Start enabal
    $axios_customizer->add_setting('axios_enable_portfolio_breadcrumb',
    array(
        'default' => 0
    )
    );
    $axios_customizer->add_control(
    new axios_Customize_Switch_Control(
        $axios_customizer,
        'axios_enable_portfolio_breadcrumb',
        array(
            'type'        => 'switch',
            'label'       => esc_html__('Show Breadcrumb', 'axios'),
            'description' => esc_html__('You want to show breadcrumb click ON', 'axios'),
            'section'     => 'axios_portfolio_setting',
        )
    )
    );
    //End enabal

    //Start separator
    $axios_customizer->add_setting(
    'portfolio_hr_0',
    array(
        'default' => '',
        'sanitize_callback' => 'esc_html',
    )
    );
    $axios_customizer->add_control(
    new axios_Separator_Control(
        $axios_customizer,
        'portfolio_hr_0',
        array(
            'settings' => 'portfolio_hr_0',
            'section' => 'axios_portfolio_setting',
        )
    )
    );
    //End separator

    //Start default header logo
    $axios_customizer->add_setting(
    'axios_portfolio_banner_image',
    array(
        'transport' => 'refresh',
    )
    );
    $axios_customizer->add_control(
    new WP_Customize_Image_Control(
        $axios_customizer,
        'axios_portfolio_banner_image',
        array(
            'label'    => esc_html__('Portfolio Single Page Banner Image', 'axios'),
            'section'  => 'axios_portfolio_setting',
            'settings' => 'axios_portfolio_banner_image',
        )
    )
    );
    //End default logo

    //Start separator
    $axios_customizer->add_setting(
    'portfolio_hr_1',
    array(
        'default' => '',
        'sanitize_callback' => 'esc_html',
    )
    );
    $axios_customizer->add_control(
    new axios_Separator_Control(
        $axios_customizer,
        'portfolio_hr_1',
        array(
            'settings' => 'portfolio_hr_1',
            'section' => 'axios_portfolio_setting',
        )
    )
    );
    //End separator

    //Start Body Background Color
    $axios_customizer->add_setting(
    'axios_portfolio_bg_color'
    );
    $axios_customizer->add_control(
    new WP_Customize_Color_Control(
        $axios_customizer,
        'axios_portfolio_bg_color',
        array(
            'label'       => esc_html__('Sinlge Portfolio Body Backgroud Color', 'axios'),
            'description' => esc_html__('Pick body background color', 'axios'),
            'section'     => 'axios_portfolio_setting',
            'settings'    => 'axios_portfolio_bg_color',
        )
    )
    );
    //End Body Background Color

    //Start separator
    $axios_customizer->add_setting(
    'portfolio_hr_2',
    array(
        'default' => '',
        'sanitize_callback' => 'esc_html',
    )
    );
    $axios_customizer->add_control(
    new axios_Separator_Control(
        $axios_customizer,
        'portfolio_hr_2',
        array(
            'settings' => 'portfolio_hr_2',
            'section' => 'axios_portfolio_setting',
        )
    )
    );
    //End separator

    //Start Logo Height
    $axios_customizer->add_setting(
    'axios_portfolio_banner_title',
    array(
        'transport' => 'refresh',
    )
    );
    $axios_customizer->add_control('axios_portfolio_banner_title', array(
    'section' => 'axios_portfolio_setting',
    'label'   => esc_html__('Portfolio Single Banner Title', 'axios'),
    'type'    => 'text',
    'setting' => 'axios_portfolio_banner_title',
    ));
    //End Logo Height

    //Start separator
    $axios_customizer->add_setting(
    'portfolio_hr_04',
    array(
        'default' => '',
        'sanitize_callback' => 'esc_html',
    )
    );
    $axios_customizer->add_control(
    new axios_Separator_Control(
        $axios_customizer,
        'portfolio_hr_04',
        array(
            'settings' => 'portfolio_hr_04',
            'section' => 'axios_portfolio_setting',
        )
    )
    );
    //End separator

    //Start
    $axios_customizer->add_setting(
    'axios_portfolio_banner_text',
    array(
        'transport' => 'refresh',
    )
    );
    $axios_customizer->add_control('axios_portfolio_banner_text', array(
    'section' => 'axios_portfolio_setting',
    'label'   => esc_html__('Portfolio Single Banner Text', 'axios'),
    'type'    => 'textarea',
    'setting' => 'axios_portfolio_banner_text',
    ));
    //End
}
