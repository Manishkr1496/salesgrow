<?php
function axios_woocommerce_panel($axios_customizer, $priority)
{
    $axios_customizer->add_section('axios_shop_setting', array(
        'title'    => esc_html__('Woocommerce Settings', 'axios'),
        'priority' => $priority,
        'panel'    => 'axios_options_panel',
    ));
    
    //Start
    $axios_customizer->add_setting( 'axios_shop_page_sidebar_setting', array(
        'default'           => 'shop_no_sidebar',
        'transport'         => 'postMessage',
    ) );
    $axios_customizer->add_control( 'axios_shop_page_sidebar_setting', array(
        'label'   => esc_html__( 'Sidebar Setting', 'axios' ),
        'section' => 'axios_shop_setting',
        'type'    => 'select',
        'choices' => array(
            'shop_no_sidebar'    => esc_html__( 'Full Wide', 'axios' ),
            'shop_left_sidebar'  => esc_html__( 'Left Sidebar', 'axios' ),
            'shop_right_sidebar' => esc_html__( 'Right Sidebar', 'axios' ),
        ),
    ) );
    //End

    //Start separator
    $axios_customizer->add_setting(
        'woocommerce_hr_02',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'woocommerce_hr_02',
            array(
                'settings' => 'woocommerce_hr_02',
                'section' => 'axios_shop_setting',
            )
        )
    );
    //End separator

    //Start
	 $axios_customizer->add_setting(
		'wc_num_product',
		array(
			'default' => esc_html__( '9', 'axios' ),
			'transport'		=> 'refresh',
		)
	 );

	 $axios_customizer->add_control('wc_num_product', array(
        'section'	    => 'axios_shop_setting',
        'label'		     => esc_html__( 'Number of Products', 'axios' ),
        'description' => esc_html__( 'Show number of products per page', 'axios' ),
        'type'		      => 'text',
        'setting'	    => 'wc_num_product'
    ));
	//End

    //Start separator
    $axios_customizer->add_setting(
        'woocommerce_hr_03',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'woocommerce_hr_03',
            array(
                'settings' => 'woocommerce_hr_03',
                'section' => 'axios_shop_setting',
            )
        )
    );
    //End separator

    //Start
	 $axios_customizer->add_setting(
		'wc_num_product_per_row',
		array(
			'default' => esc_html__( '3', 'axios' ),
			'transport'		=> 'refresh',
		)
	 );

	 $axios_customizer->add_control('wc_num_product_per_row', array(
        'section'	    => 'axios_shop_setting',
        'label'		     => esc_html__( 'Number of Row', 'axios' ),
        'description' => esc_html__( 'Show number of prodcts per row', 'axios' ),
        'type'		      => 'text',
        'setting'	    => 'wc_num_product_per_row'
    ));
	//End

    //Start separator
    $axios_customizer->add_setting(
        'woocommerce_hr_04',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_html',
        )
    );
    $axios_customizer->add_control(
        new axios_Separator_Control(
            $axios_customizer,
            'woocommerce_hr_04',
            array(
                'settings' => 'woocommerce_hr_04',
                'section' => 'axios_shop_setting',
            )
        )
    );
    //End separator
}