<?php
function axios_custom_fonts_panel($axios_customizer, $priority)
{
    $axios_customizer->add_section('axios_custom_fonts_panel', array(
        'title'    => esc_html__('Custom Fonts Settings', 'axios'),
        'priority' => $priority,
        'panel'    => 'axios_options_panel',
    ));

    $font_weight = [
        'normal' => esc_html__('Normal', 'axios' ),
        '300' => esc_html__('300', 'axios' ),
        '400' => esc_html__('400', 'axios' ),
        '500' => esc_html__('500', 'axios' ),
        '600' => esc_html__('600', 'axios' ),
        '700' => esc_html__('700', 'axios' ),
        '800' => esc_html__('800', 'axios' ),
        '900' => esc_html__('900', 'axios' ),
    ];

    //Start
    $axios_customizer->add_setting(
        'axios_custom_font_file', 
        array(
        'transport'     => 'refresh'
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Upload_Control(
        $axios_customizer,
        'axios_custom_font_file',
            array(
            'label'      => esc_html__( 'Upload Body Font Here', 'axios' ),
            'section'    => 'axios_custom_fonts_panel',
            'settings'   => 'axios_custom_font_file',
            )
        )   
    );
    //End

    //Start
    $axios_customizer->add_setting( 'axios_custom_body_font_weight', array(
        'default' => 'normal'
    ));

    $axios_customizer->add_control( 'axios_custom_body_font_weight', array(
        'type'        => 'select',
        'label'       => esc_html__( 'Font Weight', 'axios' ),
        'description' => __( 'Select font Weight', 'axios' ),
        'section'     => 'axios_custom_fonts_panel',
        'choices'     => $font_weight
    ));
    //End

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
            'separator_15', 
            array(
                'settings'      => 'separator_1',
                'section'       => 'axios_custom_fonts_panel',
            )
        )
    );
    //End separator

    //Start
    $axios_customizer->add_setting(
        'axios_title_custom_font_file', 
        array(
        'transport'     => 'refresh'
        )
    );
    $axios_customizer->add_control(
        new WP_Customize_Upload_Control(
        $axios_customizer,
        'axios_title_custom_font_file',
            array(
            'label'      => esc_html__( 'Upload Heading Font Here', 'axios' ),
            'section'    => 'axios_custom_fonts_panel',
            'settings'   => 'axios_title_custom_font_file',
            )
        )   
    );
    //End

    //Start
    $axios_customizer->add_setting( 'axios_custom_title_font_weight', array(
        'default' => 'normal'
    ));
    
    $axios_customizer->add_control( 'axios_custom_title_font_weight', array(
        'type'        => 'select',
        'label'       => esc_html__( 'Font Weight', 'axios' ),
        'description' => __( 'Select font Weight', 'axios' ),
        'section'     => 'axios_custom_fonts_panel',
        'choices'     => $font_weight
    ));
    //End
}
