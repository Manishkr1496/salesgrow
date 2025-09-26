<?php
function axios_team_panel($axios_customizer, $priority){
    $axios_customizer->add_section('axios_slug_setting', array(
        'title'    => esc_html__('Post Type URL Change Settings', 'axios'),
        'priority' => $priority,
        'panel'    => 'axios_options_panel',
    ));

    //Start Portfolio Slug
    $axios_customizer->add_setting(
        'axios_portfolio_slug',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_portfolio_slug', array(
        'section' => 'axios_slug_setting',
        'label'   => esc_html__('Portfolio Slug Change', 'axios'),
        'type'    => 'text',
        'setting' => 'axios_portfolio_slug',
    ));
    //End Portfolio Slug


    //Start Team Slug
    $axios_customizer->add_setting(
        'axios_team_slug',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_team_slug', array(
        'section' => 'axios_slug_setting',
        'label'   => esc_html__('Team Slug Change', 'axios'),
        'type'    => 'text',
        'setting' => 'axios_team_slug',
    ));
    //End Team Slug

    //Start Testimonial Slug
    $axios_customizer->add_setting(
        'axios_service_slug',
        array(
            'transport' => 'refresh',
        )
    );
    $axios_customizer->add_control('axios_service_slug', array(
        'section' => 'axios_slug_setting',
        'label'   => esc_html__('Service Slug Change', 'axios'),
        'type'    => 'text',
        'setting' => 'axios_service_slug',
    ));
    //End Testimonial Slug

}
