<?php
if ( ! function_exists( 'starkit_style_configurator' ) ) :
function starkit_style_configurator( $wp_customize ) {

	/*=========================================
	Style Configurator Settings Section
	=========================================*/
	$wp_customize->add_panel( 
		'style_configurator', 
		array(
			'priority'      => 131,
			'capability'    => 'edit_theme_options',
			'title'			=> __('Style Configurator', 'starkit'),
		) 
	);

	/*=========================================
	Page Layout Settings Section
	=========================================*/
	$wp_customize->add_section(
        'page_layout',
        array(
            'title' 		=> __('Page Layout','starkit'),
            'description' 	=>'',
			'panel'  		=> 'style_configurator',
		)
    );


	/*=========================================
	Make Your Own Theme Color
	=========================================*/
	$wp_customize->add_section(
        'make_theme',
        array(
            'title' 		=> __('Make Own Theme Color','starkit'),
			'panel'  		=> 'style_configurator',
		)
    );
	
	// Enable / Disable Color
	if ( class_exists( 'Startkit_Customizer_Toggle_Control' ) ) {
	$wp_customize->add_setting( 
		'theme_color_enable' , 
			array(
			'default' => 'off',
			'capability'     => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Startkit_Customizer_Toggle_Control( $wp_customize, 
	'theme_color_enable', 
		array(
			'label'	      => esc_html__( 'Enable Custom Color', 'starkit' ),
			'section'     => 'make_theme',
			'settings'    => 'theme_color_enable',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	}
	// Primary Theme Color
	$wp_customize->add_setting(
	'primary_color', 
	array(
		'capability' => 'edit_theme_options',
		'default' => '#f24259'
    ));
	
	$wp_customize->add_control( 
		new WP_Customize_Color_Control
		($wp_customize, 
			'primary_color', 
			array(
				'label'      => __( 'Primary Theme Color', 'starkit' ),
				'section'    => 'make_theme',
				'settings'   => 'primary_color',
			) 
		) 
	);
	
	// Secondary Theme Color
	$wp_customize->add_setting(
	'secondary_color', 
	array(
		'capability'     => 'edit_theme_options',
		'default' => '#233049'
    ));
	
	$wp_customize->add_control( 
		new WP_Customize_Color_Control
		($wp_customize, 
			'secondary_color', 
			array(
				'label'      => __( 'Secondary Theme Color', 'starkit' ),
				'section'    => 'make_theme',
				'settings'   => 'secondary_color',
			) 
		) 
	);	
	
}

add_action( 'customize_register', 'starkit_style_configurator' );
endif;
?>