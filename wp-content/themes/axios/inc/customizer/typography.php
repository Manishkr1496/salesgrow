<?php
function axios_typography_panel( $axios_customizer, $priority ){
    $axios_customizer->add_section( 'axios_typography_setting' , array(
        'title'      => esc_html__( 'Typography Settings', 'axios' ),
        'priority'   => $priority,
        'panel'		 => 'axios_options_panel'
    ) );

	$rs_custom_fonts = get_terms([
		'taxonomy'   => 'rs_custom_fonts',
		'hide_empty' => false,
	]);


	$rs_custom_font_key = [];
	$rs_custom_font_val = [];
	if( is_array( $rs_custom_fonts ) ){
		foreach( $rs_custom_fonts as $rs_custom_font ){
			array_push( $rs_custom_font_key, $rs_custom_font->name );
			array_push( $rs_custom_font_val, $rs_custom_font->name );
		}
	}

	
	$font_choices_custom = array_combine( array_map(function($el) use ($rs_custom_font_val) {
		return $rs_custom_font_val[$el];
	}, array_keys($rs_custom_font_key)), array_values($rs_custom_font_key));


	if( is_array( $rs_custom_fonts ) && !empty( $rs_custom_fonts ) ){
		array_unshift( $font_choices_custom, esc_html__( 'Custom Font', 'axios') );
	}
	

	$font_choices_google = [
		'google'              => esc_html__( 'Google Fonts', 'axios'),
		'Space Grotesk'     => esc_html__( 'Space Grotesk', 'axios'),
		'Open Sans'           => esc_html__( 'Open Sans', 'axios'),
		'Oswald'              => esc_html__( 'Oswald', 'axios'),
		'Playfair Display'    => esc_html__( 'Playfair Display', 'axios'),
		'Montserrat'          => esc_html__( 'Montserrat', 'axios'),
		'Nunito Sans'         => esc_html__( 'Nunito Sans', 'axios'),
		'Inter'               => esc_html__( 'Inter', 'axios'),
		'Rajdhani'              => esc_html__( 'Rajdhani', 'axios'),
		'Comfortaa'           => esc_html__( 'Comfortaa', 'axios'),
		'Raleway'             => esc_html__( 'Raleway', 'axios'),
		'Droid Sans'          => esc_html__( 'Droid Sans', 'axios'),
		'Lato'                => esc_html__( 'Lato', 'axios'),
		'Arvo'                => esc_html__( 'Arvo', 'axios'),
		'Lora'                => esc_html__( 'Lora', 'axios'),
		'Poppins'             => esc_html__( 'Poppins', 'axios'),
		'Merriweather'        => esc_html__( 'Merriweather', 'axios'),
		'Oxygen'              => esc_html__( 'Oxygen', 'axios'),
		'PT Serif'            => esc_html__( 'PT Serif', 'axios'),
		'PT Sans'             => esc_html__( 'PT Sans', 'axios'),
		'PT Sans Narrow'      => esc_html__( 'PT Sans Narrow', 'axios'),
		'Public Sans'         => esc_html__( 'Public Sans', 'axios'),
		'Cabin'               => esc_html__( 'Cabin', 'axios'),
		'Fjalla One'          => esc_html__( 'Fjalla One', 'axios'),
		'Francois One'        => esc_html__( 'Francois One', 'axios'),
		'Josefin Sans'        => esc_html__( 'Josefin Sans', 'axios'),
		'Libre Baskerville'   => esc_html__( 'Libre Baskerville', 'axios'),
		'Arimo'               => esc_html__( 'Arimo', 'axios'),
		'Ubuntu'              => esc_html__( 'Ubuntu', 'axios'),
		'Bitter'              => esc_html__( 'Bitter', 'axios'),
		'Droid Serif'         => esc_html__( 'Droid Serif', 'axios'),
		'Roboto'              => esc_html__( 'Roboto', 'axios'),
		'Open Sans Condensed' => esc_html__( 'Open Sans Condensed', 'axios'),
		'Roboto Condensed'    => esc_html__( 'Roboto Condensed', 'axios'),
		'Roboto Slab'         => esc_html__( 'Roboto Slab', 'axios'),
		'Yanone Kaffeesatz'   => esc_html__( 'Yanone Kaffeesatz', 'axios'),
		'Rokkitt'             => esc_html__( 'Rokkitt', 'axios'),
		'Saira Condensed'     => esc_html__( 'Saira Condensed', 'axios'),
		'Oxanium'             => esc_html__( 'Oxanium', 'axios'),
		'Source Code Pro'     => esc_html__( 'Source Code Pro', 'axios'),
		'Rozha One'     => esc_html__( 'Rozha One', 'axios'),
	]; 

	$font_choices = array_merge( $font_choices_custom, $font_choices_google );

	$font_weight = [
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
		'ty_header_0',
	);
	$axios_customizer->add_control(
		new axios_Heading_Control(
			$axios_customizer, 
			'ty_header_0', 
			array(
				'label'			=> esc_html__( 'Header Typography', 'axios' ),
				'settings'		=> 'ty_header_0',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End

	//Start separator
	$axios_customizer->add_setting(
		'separator_header_01', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_header_01', 
			array(
				'settings'		=> 'separator_header_01',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End separator

	//Start
	$axios_customizer->add_setting( 'axios_header_font');
	$axios_customizer->add_control( 'axios_header_font', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Family', 'axios' ),
			'description' => __('Select your desired font for the header.', 'axios'),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_choices
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_header_font_size',
		array(
			'transport'		=> 'refresh',
		)
		);
		$axios_customizer->add_control('axios_header_font_size', array(
		'section'		=> 'axios_typography_setting',
		'label'			=> esc_html__( 'Font Size', 'axios' ),
		'description'	=> esc_html__( 'Header font size (15px)', 'axios' ),
		'type'			=> 'text',
		'setting'	    => 'axios_header_font_size'
	));
	//End

	//Start
	$axios_customizer->add_setting( 'header_axios_fonts_info', array(
			'default' => '400'
		)
	);
	$axios_customizer->add_control( 'header_axios_fonts_info', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Weight', 'axios' ),
			'description' => __( 'Select Header font Weight', 'axios' ),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_weight
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'ty_body_0',
	);
	$axios_customizer->add_control(
		new axios_Heading_Control(
			$axios_customizer, 
			'ty_body_0', 
			array(
				'label'			=> esc_html__( 'Body Typography', 'axios' ),
				'settings'		=> 'ty_body_0',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End

	//Start separator
	$axios_customizer->add_setting(
		'separator_body_01', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_body_01', 
			array(
				'settings'		=> 'separator_body_01',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End separator

	//Start
	$axios_customizer->add_setting( 'axios_body_font', array(
		'axios_body_font',
		array(
			'transport'		=> 'refresh',
		)
	) );
	$axios_customizer->add_control( 'axios_body_font', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Family', 'axios' ),
			'description' => __( 'Select your desired font for the body.', 'axios' ),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_choices
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_body_font_size',
		array(
			'transport'		=> 'refresh',
		)
		);
		$axios_customizer->add_control('axios_body_font_size', array(
		'section'		=> 'axios_typography_setting',
		'label'			=> esc_html__( 'Font Size', 'axios' ),
		'description'	=> esc_html__( 'Body font size (15px)', 'axios' ),
		'type'			=> 'text',
		'setting'	    => 'axios_body_font_size'
	));
	//End

	//Start
	$axios_customizer->add_setting( 'axios_fonts_info', array(
			'default' => '400'
		)
	);
	$axios_customizer->add_control( 'axios_fonts_info', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Weight', 'axios' ),
			'description' => __( 'Select Body font Weight', 'axios' ),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_weight
		)
	);
	//End

	//Start separator
	$axios_customizer->add_setting(
		'separator_ty_1', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_ty_1', 
			array(
				'settings'		=> 'separator_ty_1',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End separator

	//Start
	$axios_customizer->add_setting(
		'ty_heading_0',
	);
	$axios_customizer->add_control(
		new axios_Heading_Control(
			$axios_customizer, 
			'ty_heading_0', 
			array(
				'label'			=> esc_html__( 'Heading Typography', 'axios' ),
				'settings'		=> 'ty_heading_0',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End

	//Start
	$axios_customizer->add_setting( 'axios_heading_font', array(
		'default' => esc_html__( 'Nunito Sans', 'axios' )
	) );
	$axios_customizer->add_control( 'axios_heading_font', array(
			'type'        => 'select',
			'label'       => esc_html__( 'All Heading Font', 'axios' ),
			'description' => __( 'Select your desired font for the heading.', 'axios' ),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_choices
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'ty_heading_1',
	);
	$axios_customizer->add_control(
		new axios_Heading_Control(
			$axios_customizer, 
			'ty_heading_1', 
			array(
				'label'			=> esc_html__( 'H1 Typography', 'axios' ),
				'settings'		=> 'ty_heading_1',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End

	//Start
	$axios_customizer->add_setting( 'axios_h1_font');
	$axios_customizer->add_control( 'axios_h1_font', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Family', 'axios' ),
			'description' => __('Select your heading font family', 'axios'),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_choices
		)
	);
	//End

	 //Start
	 $axios_customizer->add_setting(
		'axios_h1_font_size',
		array(
			'transport'		=> 'refresh',
		)
	 );
	 $axios_customizer->add_control('axios_h1_font_size', array(
        'section'		=> 'axios_typography_setting',
        'label'			=> esc_html__( 'Font Size', 'axios' ),
        'description'	=> esc_html__( 'Global H1 font size (55px)', 'axios' ),
        'type'			=> 'text',
        'setting'	    => 'axios_h1_font_size'
    ));
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h1_font_weight',
	);
	$axios_customizer->add_control( 'axios_h1_font_weight', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Weight', 'axios' ),
			'description' => __( 'Select h1 font weight', 'axios' ),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_weight
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h1_line_height',
		array(
			'transport'		=> 'refresh',
		)
	 );
	 $axios_customizer->add_control('axios_h1_line_height', array(
        'section'		=> 'axios_typography_setting',
        'label'			=> esc_html__( 'Font Line Height', 'axios' ),
        'description'	=> esc_html__( 'Global H1 font line height (30px)', 'axios' ),
        'type'			=> 'text',
        'setting'	    => 'axios_h1_line_height'
    ));

 	$axios_customizer->add_setting (
        'axios_style_h1_color',
    );
    $axios_customizer->add_control(
        new WP_Customize_Color_Control(
            $axios_customizer,
            'axios_style_h1_color',
            array(
                'label'       => esc_html__('H1 Color','axios'),
                'description' => esc_html__('Select Color','axios'),
                'section'     => 'axios_typography_setting',
                'settings'    => 'axios_style_h1_color',
            )
        )
    );
	//End

	//Start separator
	$axios_customizer->add_setting(
		'separator_ty_2', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_ty_2', 
			array(
				'settings'		=> 'separator_ty_2',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End separator

	//Start
	$axios_customizer->add_setting(
		'ty_heading_2',
	);
	$axios_customizer->add_control(
		new axios_Heading_Control(
			$axios_customizer, 
			'ty_heading_2', 
			array(
				'label'			=> esc_html__( 'H2 Typography', 'axios' ),
				'settings'		=> 'ty_heading_2',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End

	//Start
	$axios_customizer->add_setting( 'axios_h2_font');
	$axios_customizer->add_control( 'axios_h2_font', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Family', 'axios' ),
			'description' => __('Select your heading font family', 'axios'),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_choices
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h2_font_size',
		array(
			'transport'		=> 'refresh',
		)
	 );
	 $axios_customizer->add_control('axios_h2_font_size', array(
        'section'		=> 'axios_typography_setting',
        'label'			=> esc_html__( 'Font Size', 'axios' ),
        'description'	=> esc_html__( 'Global H2 font size (55px)', 'axios' ),
        'type'			=> 'text',
        'setting'	    => 'axios_h2_font_size'
    ));
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h2_font_weight',
		array(
			'transport'		=> 'refresh',
		)
	);
	$axios_customizer->add_control( 'axios_h2_font_weight', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Weight', 'axios' ),
			'description' => __( 'Select h2 font weight', 'axios' ),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_weight
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h2_line_height',
		array(
			'transport'		=> 'refresh',
		)
	 );
	 $axios_customizer->add_control('axios_h2_line_height', array(
        'section'		=> 'axios_typography_setting',
        'label'			=> esc_html__( 'Font Line Height', 'axios' ),
        'description'	=> esc_html__( 'Global H2 font line height (30px)', 'axios' ),
        'type'			=> 'text',
        'setting'	    => 'axios_h2_line_height'
    ));

	$axios_customizer->add_setting (
       'axios_style_h2_color',
   	);
   	$axios_customizer->add_control(
       new WP_Customize_Color_Control(
           $axios_customizer,
           'axios_style_h2_color',
           array(
               'label'       => esc_html__('H2 Color','axios'),
               'description' => esc_html__('Select Color','axios'),
               'section'     => 'axios_typography_setting',
               'settings'    => 'axios_style_h2_color',
           )
       )
   	);
	//End

	//Start separator
	$axios_customizer->add_setting(
		'separator_ty_3', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_ty_3', 
			array(
				'settings'		=> 'separator_ty_3',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End separator

	//Start
	$axios_customizer->add_setting(
		'ty_heading_3',
	);
	$axios_customizer->add_control(
		new axios_Heading_Control(
			$axios_customizer, 
			'ty_heading_3', 
			array(
				'label'			=> esc_html__( 'H3 Typography', 'axios' ),
				'settings'		=> 'ty_heading_3',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End

	//Start
	$axios_customizer->add_setting( 'axios_h3_font');
	$axios_customizer->add_control( 'axios_h3_font', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Family', 'axios' ),
			'description' => __('Select your heading font family', 'axios'),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_choices
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h3_font_size',
		array(
			'transport'		=> 'refresh',
		)
	 );
	 $axios_customizer->add_control('axios_h3_font_size', array(
        'section'		=> 'axios_typography_setting',
        'label'			=> esc_html__( 'Font Size', 'axios' ),
        'description'	=> esc_html__( 'Global H3 font size (55px)', 'axios' ),
        'type'			=> 'text',
        'setting'	    => 'axios_h3_font_size'
    ));
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h3_font_weight',
	);
	$axios_customizer->add_control( 'axios_h3_font_weight', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Weight', 'axios' ),
			'description' => __( 'Select h3 font weight', 'axios' ),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_weight
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h3_line_height',
		array(
			'transport'		=> 'refresh',
		)
	 );
	 $axios_customizer->add_control('axios_h3_line_height', array(
        'section'		=> 'axios_typography_setting',
        'label'			=> esc_html__( 'Font Line Height', 'axios' ),
        'description'	=> esc_html__( 'Global H3 font line height (30px)', 'axios' ),
        'type'			=> 'text',
        'setting'	    => 'axios_h3_line_height'
    ));

	$axios_customizer->add_setting (
       'axios_style_h3_color',
   	);
   	$axios_customizer->add_control(
       new WP_Customize_Color_Control(
           $axios_customizer,
           'axios_style_h3_color',
           array(
               'label'       => esc_html__('H3 Color','axios'),
               'description' => esc_html__('Select Color','axios'),
               'section'     => 'axios_typography_setting',
               'settings'    => 'axios_style_h3_color',
           )
       )
   	);
	//End

	//Start separator
	$axios_customizer->add_setting(
		'separator_ty_4', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_ty_4', 
			array(
				'settings'		=> 'separator_ty_4',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End separator

	//Start
	$axios_customizer->add_setting(
		'ty_heading_4',
	);
	$axios_customizer->add_control(
		new axios_Heading_Control(
			$axios_customizer, 
			'ty_heading_4', 
			array(
				'label'			=> esc_html__( 'H4 Typography', 'axios' ),
				'settings'		=> 'ty_heading_4',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End

	//Start
	$axios_customizer->add_setting( 'axios_h4_font');
	$axios_customizer->add_control( 'axios_h4_font', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Family', 'axios' ),
			'description' => __('Select your heading font family', 'axios'),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_choices
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h4_font_size',
		array(
			'transport'		=> 'refresh',
		)
		);
		$axios_customizer->add_control('axios_h4_font_size', array(
		'section'		=> 'axios_typography_setting',
		'label'			=> esc_html__( 'Font Size', 'axios' ),
		'description'	=> esc_html__( 'Global H4 font size (55px)', 'axios' ),
		'type'			=> 'text',
		'setting'	    => 'axios_h4_font_size'
	));
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h4_font_weight',
	);
	$axios_customizer->add_control( 'axios_h4_font_weight', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Font Weight', 'axios' ),
		'description' => __( 'Select h4 font weight', 'axios' ),
		'section'     => 'axios_typography_setting',
		'choices'     => $font_weight
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h4_line_height',
		array(
			'transport'		=> 'refresh',
		)
		);
		$axios_customizer->add_control('axios_h4_line_height', array(
		'section'		=> 'axios_typography_setting',
		'label'			=> esc_html__( 'Font Line Height', 'axios' ),
		'description'	=> esc_html__( 'Global H4 font line height (30px)', 'axios' ),
		'type'			=> 'text',
		'setting'	    => 'axios_h4_line_height'
	));

	$axios_customizer->add_setting (
       'axios_style_h4_color',
   	);
   	$axios_customizer->add_control(
       new WP_Customize_Color_Control(
           $axios_customizer,
           'axios_style_h4_color',
           array(
               'label'       => esc_html__('H4 Color','axios'),
               'description' => esc_html__('Select Color','axios'),
               'section'     => 'axios_typography_setting',
               'settings'    => 'axios_style_h4_color',
           )
       )
   	);
	//End

	//Start separator
	$axios_customizer->add_setting(
		'separator_ty_5', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_ty_5', 
			array(
				'settings'		=> 'separator_ty_5',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End separator	

	//Start
	$axios_customizer->add_setting(
		'ty_heading_5',
	);
	$axios_customizer->add_control(
		new axios_Heading_Control(
			$axios_customizer, 
			'ty_heading_5', 
			array(
				'label'			=> esc_html__( 'H5 Typography', 'axios' ),
				'settings'		=> 'ty_heading_5',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End

	//Start
	$axios_customizer->add_setting( 'axios_h5_font');
	$axios_customizer->add_control( 'axios_h5_font', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Family', 'axios' ),
			'description' => __('Select your heading font family', 'axios'),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_choices
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h5_font_size',
		array(
			'transport'		=> 'refresh',
		)
		);
		$axios_customizer->add_control('axios_h5_font_size', array(
		'section'		=> 'axios_typography_setting',
		'label'			=> esc_html__( 'Font Size', 'axios' ),
		'description'	=> esc_html__( 'Global H5 font size (32px)', 'axios' ),
		'type'			=> 'text',
		'setting'	    => 'axios_h5_font_size'
	));
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h5_font_weight',
	);
	$axios_customizer->add_control( 'axios_h5_font_weight', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Font Weight', 'axios' ),
		'description' => __( 'Select h5 font weight', 'axios' ),
		'section'     => 'axios_typography_setting',
		'choices'     => $font_weight
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h5_line_height',
		array(
			'transport'		=> 'refresh',
		)
		);
		$axios_customizer->add_control('axios_h5_line_height', array(
		'section'		=> 'axios_typography_setting',
		'label'			=> esc_html__( 'Font Line Height', 'axios' ),
		'description'	=> esc_html__( 'Global H5 font line height (30px)', 'axios' ),
		'type'			=> 'text',
		'setting'	    => 'axios_h5_line_height'
	));

	$axios_customizer->add_setting (
       'axios_style_h5_color',
   	);
   	$axios_customizer->add_control(
       new WP_Customize_Color_Control(
           $axios_customizer,
           'axios_style_h5_color',
           array(
               'label'       => esc_html__('H5 Color','axios'),
               'description' => esc_html__('Select Color','axios'),
               'section'     => 'axios_typography_setting',
               'settings'    => 'axios_style_h5_color',
           )
       )
   	);
	//End
	
	//Start separator
	$axios_customizer->add_setting(
		'separator_ty_6', 
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_html',
		)
	);
	$axios_customizer->add_control(
		new axios_Separator_Control(
			$axios_customizer, 
			'separator_ty_6', 
			array(
				'settings'		=> 'separator_ty_6',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End separator

	//Start
	$axios_customizer->add_setting(
		'ty_heading_6',
	);
	$axios_customizer->add_control(
		new axios_Heading_Control(
			$axios_customizer, 
			'ty_heading_6', 
			array(
				'label'			=> esc_html__( 'H6 Typography', 'axios' ),
				'settings'		=> 'ty_heading_6',
				'section'  		=> 'axios_typography_setting',
			)
		)
	);
	//End

	//Start
	$axios_customizer->add_setting( 'axios_h6_font');
	$axios_customizer->add_control( 'axios_h6_font', array(
			'type'        => 'select',
			'label'       => esc_html__( 'Font Family', 'axios' ),
			'description' => __('Select your heading font family', 'axios'),
			'section'     => 'axios_typography_setting',
			'choices'     => $font_choices
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h6_font_size',
		array(
			'transport'		=> 'refresh',
		)
		);
		$axios_customizer->add_control('axios_h6_font_size', array(
		'section'		=> 'axios_typography_setting',
		'label'			=> esc_html__( 'Font Size', 'axios' ),
		'description'	=> esc_html__( 'Global H6 font size (25px)', 'axios' ),
		'type'			=> 'text',
		'setting'	    => 'axios_h6_font_size'
	));
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h6_font_weight',
	);
	$axios_customizer->add_control( 'axios_h6_font_weight', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Font Weight', 'axios' ),
		'description' => __( 'Select h6 font weight', 'axios' ),
		'section'     => 'axios_typography_setting',
		'choices'     => $font_weight
		)
	);
	//End

	//Start
	$axios_customizer->add_setting(
		'axios_h6_line_height',
		array(
			'transport'		=> 'refresh',
		)
	);
	$axios_customizer->add_control('axios_h6_line_height', array(
	'section'		=> 'axios_typography_setting',
	'label'			=> esc_html__( 'Font Line Height', 'axios' ),
	'description'	=> esc_html__( 'Global H6 font line height (30px)', 'axios' ),
	'type'			=> 'text',
	'setting'	    => 'axios_h6_line_height'
	));

	$axios_customizer->add_setting (
       'axios_style_h6_color',
   	);
   	$axios_customizer->add_control(
       	new WP_Customize_Color_Control(
           $axios_customizer,
           'axios_style_h6_color',
           	array(
               'label'       => esc_html__('H6 Color','axios'),
               'description' => esc_html__('Select Color','axios'),
               'section'     => 'axios_typography_setting',
               'settings'    => 'axios_style_h6_color',
           	)
       	)
   	);
	//End
}