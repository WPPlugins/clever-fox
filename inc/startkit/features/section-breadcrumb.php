<?php
if ( ! function_exists( 'startkit_breadcrumb_setting' ) ) :
function startkit_breadcrumb_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Breadcrumb Settings Panel
	=========================================*/
	$wp_customize->add_panel( 
		'breadcrumb_setting', 
		array(
			'priority'      => 129,
			'capability'    => 'edit_theme_options',
			'title'			=> __('Page Breadcrumb', 'startkit'),
			'description' 	=> __('This is the Home Page Sectons. Here You can Manage Content of Home Page Sections.','startkit'),
		) 
	);

	/*=========================================
	Background Section
	=========================================*/ 
	$wp_customize->add_section(
        'breadcrumb_design',
        array(
        	'priority'      => 1,
            'title' 		=> __('Settings','startkit'),
            'description' 	=>'',
			'panel'  		=> 'breadcrumb_setting',
		)
    );
	
	$wp_customize->add_setting( 
		'hide_show_breadcrumb' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'hide_show_breadcrumb', 
		array(
			'label'	      => esc_html__( 'Breadcrumb Hide/Show', 'startkit' ),
			'section'     => 'breadcrumb_design',
			'settings'    => 'hide_show_breadcrumb',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	
	$wp_customize->add_section(
        'breadcrumb_background',
        array(
        	'priority'      => 2,
            'title' 		=> __('Background','startkit'),
            'description' 	=>'',
			'panel'  		=> 'breadcrumb_setting',
		)
    );
	
	// Background Image // 
    $wp_customize->add_setting( 
    	'breadcrumb_background_setting' , 
    	array(
			'default' 			=> get_template_directory_uri() .'/images/breadcumb-bg.jpg',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'startkit_sanitize_url',	
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'breadcrumb_background_setting' ,
		array(
			'label'          => __( 'Background Image', 'startkit' ),
			'section'        => 'breadcrumb_background',
			'settings'   	 => 'breadcrumb_background_setting',
		) 
	));
	// background opacity// 
	$wp_customize->add_setting( 
		'breadcrumb_opacity' , 
			array(
			'default' => '0.3',
			'capability'     => 'edit_theme_options',
			
		) 
	);

	$wp_customize->add_control( 
	new startkit_Customizer_Range_Control( $wp_customize, 'breadcrumb_opacity', 
		array(
			'type'     => 'range-value',
			'section'  => 'breadcrumb_background',
			'settings' => 'breadcrumb_opacity',
			'label'    => __( 'Background Opacity','startkit' ),
			'input_attrs' => array(
				'min'    => 0,
				'max'    => 0.9,
				'step'   => 0.1,
				//'suffix' => 'px', //optional suffix
			),
		) ) 
	);
}

add_action( 'customize_register', 'startkit_breadcrumb_setting' );
endif;
// breadcrumb selective refresh
function startkit_home_breadcrumb_section_partials( $wp_customize ){

	
	// breadcrumb
	$wp_customize->selective_refresh->add_partial( 'breadcrumb_background_setting', array(
		'selector'            => '#breadcrumb-area .breadcrumb-nav',
		'settings'            => 'breadcrumb_background_setting',
		'render_callback'  => 'home_section_breadcrumb_render_callback',
	
	) );
	
	}

add_action( 'customize_register', 'startkit_home_breadcrumb_section_partials' );

// social icons
function home_section_breadcrumb_render_callback() {
	return get_theme_mod( 'breadcrumb_background_setting' );
}
?>