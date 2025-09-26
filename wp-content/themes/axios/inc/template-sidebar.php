<?php
/**
 * @author  rs-theme
 * @since   1.0
 * @version 1.0 
 */

function axios_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'axios' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'This is sidebar area for blog post and single post.', 'axios' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Offcanvas Sidebar', 'axios' ),
		'id'            => 'rs-offcanvas-sidebar',
		'description'   => esc_html__( 'This is sidebar area for offcanvas.', 'axios' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Services Sidebar', 'axios' ),
		'id'            => 'rs-services-sidebar',
		'description'   => esc_html__( 'This is sidebar area for services.', 'axios' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Projects Sidebar', 'axios' ),
		'id'            => 'rs-projects-sidebars',
		'description'   => esc_html__( 'This is sidebar area for projects.', 'axios' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );

	if ( class_exists( 'WooCommerce' ) ) {
		register_sidebar( array(
			'name'          => esc_html__( 'Sidebar Shop', 'axios' ),
			'id'            => 'sidebar_shop',
			'description'   => esc_html__( 'Sidebar Shop', 'axios' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		) );
	}		
}
add_action( 'widgets_init', 'axios_widgets_init' );