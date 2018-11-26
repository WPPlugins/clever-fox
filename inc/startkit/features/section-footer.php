<?php
function startkit_footer( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	// Footer Panel // 
	$wp_customize->add_panel( 
		'footer_section', 
		array(
			'priority'      => 131,
			'capability'    => 'edit_theme_options',
			'title'			=> __('Footer Section', 'startkit'),
		) 
	);

	// Footer Setting Section // 
	$wp_customize->add_section(
        'footer_copyright',
        array(
            'title' 		=> __('Copyright Content','startkit'),
            'description' 	=>'',
			'panel'  		=> 'footer_section',
		)
    );
	

	// Copyright Content Hide/Show Setting // 
	// Team Hide/ Show Setting // 
	$wp_customize->add_setting( 
		'hide_show_copyright' , 
			array(
			'default' => '1',
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'hide_show_copyright', 
		array(
			'label'	      => esc_html__( 'Hide / Show Section', 'startkit' ),
			'section'     => 'footer_copyright',
			'settings'    => 'hide_show_copyright',
			'type'        => 'ios', // light, ios, flat
		) 
	));

	// Copyright Content Setting // 
	$wp_customize->add_setting(
    	'copyright_content',
    	array(
	        'default'			=> __('©2017 All Rights Reserved - Designed and Developed by Nayra Themes','startkit'),
			'capability'     	=> 'edit_theme_options',
			//'sanitize_callback' => 'startkit_sanitize_html',
			'transport'         => $selective_refresh,
		)
	);	

	$wp_customize->add_control( 
		'copyright_content',
		array(
		    'label'   		=> __('Copyright Content','startkit'),
		    'section'		=> 'footer_copyright',
			'settings'   	 => 'copyright_content',
			'type' 			=> 'textarea',
			'description'   => __( '', 'startkit' ),
		)  
	);	
}

add_action( 'customize_register', 'startkit_footer' );



// Customizer tabs for copyright_content

function startkit_copyright_content_customize_register( $wp_customize ) {
	if ( class_exists( 'startkit_Customize_Control_Tabs' ) ) {

		// Pricing Tables Tabs
		$wp_customize->add_setting(
			'startkit_copyrights_tabs', array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new startkit_Customize_Control_Tabs(
				$wp_customize, 'startkit_copyrights_tabs', array(
					'section' => 'footer_copyright',
					'tabs' => array(
						'general' => array(
							'nicename' => esc_html__( 'Settings', 'startkit' ),
							'icon' => 'cogs',
							'controls' => array(
								'hide_show_copyright',		
								
							),
						),
						'first' => array(
							'nicename' => esc_html__( 'Content', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'copyright_content',
							),
						),
						
						
					),
				)
			)
		);
	}
}

add_action( 'customize_register', 'startkit_copyright_content_customize_register' );


// Customizer tabs for Payment
function startkit_payment_content_customize_register( $wp_customize ) {
	if ( class_exists( 'startkit_Customize_Control_Tabs' ) ) {

		// Pricing Tables Tabs
		$wp_customize->add_setting(
			'startkit_copyright_tabs', array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new startkit_Customize_Control_Tabs(
				$wp_customize, 'startkit_copyright_tabs', array(
					'section' => 'footer_icon',
					'tabs' => array(
						'general' => array(
							'nicename' => esc_html__( 'Settings', 'startkit' ),
							'icon' => 'cogs',
							'controls' => array(
								'hide_show_payment',
								
								
								
								
							),
						),
						'first' => array(
							'nicename' => esc_html__( 'Content', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'footer_Payment_icon',
								
								
							),
						),
						
						
					),
				)
			)
		);
	}
}

add_action( 'customize_register', 'startkit_payment_content_customize_register' );

// footer selective refresh
function startkit_home_footer_section_partials( $wp_customize ){

	
	// copyright_content
	$wp_customize->selective_refresh->add_partial( 'copyright_content', array(
		'selector'            => '#footer-copyright p ',
		'settings'            => 'copyright_content',
		'render_callback'  => 'home_section_copyright_render_callback',
	
	) );
	
	}

add_action( 'customize_register', 'startkit_home_footer_section_partials' );

// social icons
function home_section_copyright_render_callback() {
	return get_theme_mod( 'copyright_content' );
}
?>
