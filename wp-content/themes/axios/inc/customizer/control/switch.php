<?php
function switch_control($axios_customizer){
    	//Start enabal global setting
	$axios_customizer->add_setting( 'axios_enable_global', 
	array(
		'default'    => '1', 
		'sanitize_callback' => 'axios_sanitize_integer'
		) 
	);
	$axios_customizer->add_control(
		new axios_Customize_Switch_Control(
			$axios_customizer,
			'axios_enable_global',
			array(
				'type' => 'switch',
				'label' => esc_html__('Enable Global Settings','axios'),
				'description' => esc_html__('If you enable global settings all option will be work only theme option','axios'),
				'section' => 'axios_general_section'
			)
		)
	);
	//End enabal global setting
}