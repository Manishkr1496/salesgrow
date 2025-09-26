<?php
function axios_gsap_animation_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_gsap_animation_setting' , array(
        'title'      => esc_html__( 'GSAP Animation Setting', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

	// GSAP Control Start
	$axios_customizer->add_setting( 'gsap_animation_enable_disable', 
	array(
		'default'    => '0',
		) 
	);
	
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'gsap_animation_enable_disable',
			array(
				'type' => 'switch',
				'label' => esc_html__('GSAP Animation','axios'),
				'description' => esc_html__('You can enable or disable GSAP Animation here','axios'),
				'section' => 'axios_gsap_animation_setting'
			)
		)
	);
	// GSAP Control End

	//Start separator
	$axios_customizer->add_setting(
		'separator_0', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_0', 
			array(
				'settings'		=> 'separator_0',
				'section'  		=> 'axios_gsap_animation_setting',
			)
		)
	);
	//End separator

	// GSAP Custom Cursor Control Start
	$axios_customizer->add_setting( 'gsap_custom_cursor_enable_disable', 
	array(
		'default'    => '0',
		) 
	);
	
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'gsap_custom_cursor_enable_disable',
			array(
				'type' => 'switch',
				'label' => esc_html__('Custom Cursor','axios'),
				'description' => esc_html__('You can enable or disable custom cursor. If GSAP Animation is on then it will work.','axios'),
				'section' => 'axios_gsap_animation_setting'
			)
		)
	);
	// GSAP Custom Cursor Control End
}