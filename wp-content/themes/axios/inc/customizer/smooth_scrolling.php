<?php
function axios_smooth_scrolling_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_smooth_scrolling_setting' , array(
        'title'      => esc_html__( 'Smooth Scroling Setting', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );


	// Smooth Scroll Start
	$axios_customizer->add_setting( 'rs_smooth_scroll_enable_disable', 
	array(
		'default'    => '0',
		) 
	);
	
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'rs_smooth_scroll_enable_disable',
			array(
				'type' => 'switch',
				'label' => esc_html__('Smooth Page Scrooling','axios'),
				'description' => esc_html__('You can enable or disable page scrolling smooth effect by switching this On or Off.','axios'),
				'section' => 'axios_smooth_scrolling_setting'
			)
		)
	);
	// Smooth Scroll End
}