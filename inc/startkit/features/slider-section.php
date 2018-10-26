
<?php
function startkit_slider_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Slider Section Panel
	=========================================*/
	if ( class_exists( 'startkit_Hiding_Section' ) ) {
		$wp_customize->add_section(
			new startkit_Hiding_Section(
				$wp_customize, 'slider_setting', array(
					'title'          => esc_html__( 'Slider Section', 'startkit' ),
					'panel'          => 'startkit_frontpage_sections',
					'priority'       => apply_filters( 'startkit_section_priority', 1, 'slider_setting' ),
				)
			)
		);
	} else {
		$wp_customize->add_section(
			'slider_setting', array(
				'title' => esc_html__( 'Slider Section', 'startkit' ),
				'panel' => 'startkit_frontpage_sections',
				'priority' => apply_filters( 'startkit_section_priority', 1, 'slider_setting' ),
			)
		);
	}
	
	

	// Slider Hide/ Show Setting // 
	$wp_customize->add_setting( 
		'hide_show_slider' , 
			array(
			'default' => '1',
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'hide_show_slider', 
		array(
			'label'	      => esc_html__( 'Hide / Show Section', 'startkit' ),
			'section'     => 'slider_setting',
			'settings'    => 'hide_show_slider',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	
	// Background Image // 
    $wp_customize->add_setting( 
    	'slide_image' , 
    	array(
			'default' 			=>  CLEVERFOX_PLUGIN_URL .'inc/startkit/images/slider/slider.jpg',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'startkit_sanitize_url',
			'transport'         => $selective_refresh,
			
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'slide_image' ,
		array(
			'label'          => __( 'Background Image', 'startkit' ),
			'section'        => 'slider_setting',
			'settings'   	 => 'slide_image',
		) 
	));
	//slide title//
	
	$wp_customize->add_setting(
    	'slide_title',
    	array(
	        'default'			=> __('Strengths of Successful Businesses','startkit'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'startkit_sanitize_html',
			'transport'         => $selective_refresh,
		)
	);	
	
	$wp_customize->add_control( 
		'slide_title',
		array(
		    'label'   => __('Title','startkit'),
		    'section' => 'slider_setting',
			'settings'   	 => 'slide_title',
			'type'           => 'text',
		)  
	);
	//slide description//
	
	$wp_customize->add_setting(
    	'slide_description',
    	array(
	        'default'			=> __('Randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anembarrassing hidden in the middle of text.'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'startkit_sanitize_html',
			'transport'         => $selective_refresh,
		)
	);	
	
	$wp_customize->add_control( 
		'slide_description',
		array(
		    'label'   => __('Description','startkit'),
		    'section' => 'slider_setting',
			'settings'   	 => 'slide_description',
			'type'           => 'textarea',
		)  
	);
	
	// button text
	$wp_customize->add_setting(
    	'slide_btn_text',
    	array(
	        'default'			=> __('Explore More','startkit'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'startkit_sanitize_html',
			'transport'         => $selective_refresh,
		)
	);	
	
	$wp_customize->add_control( 
		'slide_btn_text',
		array(
		    'label'   => __('button text','startkit'),
		    'section' => 'slider_setting',
			'settings'   	 => 'slide_btn_text',
			'type'           => 'text',
		)  
	);
	
	// Slider button link
		$wp_customize->add_setting(
    	'slide_btn_link',
    	array(
	        'default'			=> __('#','startkit'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'startkit_sanitize_html',
			'transport'         => $selective_refresh,
		)
	);	
	
	$wp_customize->add_control( 
		'slide_btn_link',
		array(
		    'label'   => __('Link','startkit'),
		    'section' => 'slider_setting',
			'settings'   	 => 'slide_btn_link',
			'type'           => 'text',
		)  
	);
	//slider opacity
	
	// Slider Text Caption // 
	$wp_customize->add_setting( 
		'slider_opacity' , 
			array(
			'default' => '0.3',
			'capability'     => 'edit_theme_options',
			'transport'         => $selective_refresh,
			
		) 
	);

	$wp_customize->add_control( 
	new Customizer_Range_Value_Control( $wp_customize, 'slider_opacity', 
		array(
			'type'     => 'range-value',
			'section'  => 'slider_setting',
			'settings' => 'slider_opacity',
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

add_action( 'customize_register', 'startkit_slider_setting' );




// Customizer tabs

function slider_manager_customize_register( $wp_customize ) {
	if ( class_exists( 'startkit_Customize_Control_Tabs' ) ) {

		// Pricing Tables Tabs
		$wp_customize->add_setting(
			'startkit_slider_tabs', array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new startkit_Customize_Control_Tabs(
				$wp_customize, 'startkit_slider_tabs', array(
					'section' => 'slider_setting',
					'tabs' => array(
						'general' => array(
							'nicename' => esc_html__( 'setting', 'startkit' ),
							'icon' => 'cogs',
							'controls' => array(
								'hide_show_slider',
								
							),
						),
						'Content' => array(
							'nicename' => esc_html__( 'Default', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'slide_image',
								'slide_title',
								'slide_description',
								'slide_btn_text',
								'slide_btn_link',
								'slider_opacity',
							),
						),
					),
					
				)
			)
		);
	}
}

add_action( 'customize_register', 'slider_manager_customize_register' );


// slider selective refresh
function startkit_home_slider_section_partials( $wp_customize ){

	
	// slider title
	$wp_customize->selective_refresh->add_partial( 'slide_title', array(
		'selector'            => '#header .header-slider h1 ',
		'settings'            => 'slide_title',
		'render_callback'  => 'home_section_slider_tit_render_callback',
	
	) );
	
	// slider title
	$wp_customize->selective_refresh->add_partial( 'slide_description', array(
		'selector'            => '#header .header-slider p',
		'settings'            => 'slide_description',
		'render_callback'  => 'home_section_slider_desc_render_callback',
	
	) );
	// slider button
	$wp_customize->selective_refresh->add_partial( 'slide_btn_text', array(
		'selector'            => '#header .header-slider a',
		'settings'            => 'slide_btn_text',
		'render_callback'  => 'home_section_slider_button_render_callback',
	
	) );
	
	}

add_action( 'customize_register', 'startkit_home_slider_section_partials' );

// social icons
function home_section_slider_tit_render_callback() {
	return get_theme_mod( 'slide_title' );
}
//slide desc
function home_section_slider_desc_render_callback() {
	return get_theme_mod( 'slide_description' );
}

//slide desc
function home_section_slider_button_render_callback() {
	return get_theme_mod( 'slide_btn_text' );
}

?>
