<?php
function axios_separator( $axios_customizer, $section_id, $setting_id ){
    $axios_customizer->add_setting(
		$setting_id, 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			$setting_id, 
			array(
				'settings'		=> 'blog_page_hr_3',
				'section'  		=> $section_id,
			)
		)
	);
}