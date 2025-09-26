<?php
if( !function_exists( 'axios_customizer_register' ) ){
	function axios_customizer_register( $axios_customizer ){
	/*-----------------------------
	Theme Options
	-----------------------------*/
	$axios_customizer->add_panel( 
		'axios_options_panel',
		array(
			'title'      => esc_html__( 'Axios Options', 'axios' ),
			'description'=> esc_html__( 'General options of Axios', 'axios'),
			'priority'=> 20,
		)
	);

	/**
	 * General setting panel
	 * 
	 * @since 1.0.0
	 */
	
	axios_general_panel( $axios_customizer, 0 );
	//End General Setting


	 /**
	 * Start Mobile Menu Logo Style setting
	 * @since 1.0.0
	 */
	axios_offcanvas_sidebar_panel( $axios_customizer, 81 );
	//End Mobile Menu Logo Style setting

	 /**
	 * Start Preloader Style setting
	 * @since 1.0.0
	 */
	axios_preloader_panel( $axios_customizer, 82 );
	//End Preloader Style setting

	/**
	 * Start GSAP Animation setting
	 * @since 1.0.0
	 */
	axios_gsap_animation_panel( $axios_customizer, 83 );
	//End GSAP Animation setting
	
	/**
	 * Smooth Scrolling setting
	 * @since 1.0.0
	 */
	axios_smooth_scrolling_panel( $axios_customizer, 84 );
	//End Smooth Scrolling setting

	 /**
	 * Start Style setting
	 * @since 1.0.0
	 */
	axios_style_panel( $axios_customizer, 61 );
	

	/**
	 * Start Typography setting
	 * @since 1.0.0
	 */
	axios_typography_panel( $axios_customizer, 81 );
	//End Typography setting

	 /**
	 * Start Blog setting
	 * @since 1.0.0
	 */

	$axios_blog_panel = new PE_WP_Customize_Panel( $axios_customizer, 'axios_blog_setting', array(
		'title' => esc_html__( 'Blog Settings', 'axios' ),
		'panel' => 'axios_options_panel',
		'priority' => 100,
		)
	);
	$axios_customizer->add_panel( $axios_blog_panel );

	axios_blog_page_style_panel( $axios_customizer, 101 );
	axios_blog_single_style_panel( $axios_customizer, 102 );
	
	//End Blog setting
	 
	/**
	 * Start Team setting
	 * @since 1.0.0
	 */
	axios_team_panel( $axios_customizer, 121 );
	//End Team setting
 
	/**
	 * Start woocommerce settings
	 * @since 1.0.0
	 */
	axios_woocommerce_panel( $axios_customizer, 210 );
	//End woocommerce settings

	axios_custom_fonts_panel( $axios_customizer, 200 );
	

	/**
	 * Start 404 Page Setting
	 * @since 1.0.0
	 */
	axios_404_panel( $axios_customizer, 241 );
	//End 404 Page Setting
		
 	}
}
add_action( 'customize_register', 'axios_customizer_register' );