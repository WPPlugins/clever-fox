<?php 

function startkit_info_setting( $wp_customize ) {

$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Slider Section Panel
	=========================================*/
	if ( class_exists( 'startkit_Hiding_Section' ) ) {
		$wp_customize->add_section(
			new startkit_Hiding_Section(
				$wp_customize, 'info_setting', array(
					'title'          => esc_html__( 'Info Section', 'startkit' ),
					'panel'          => 'startkit_frontpage_sections',
					'priority'       => apply_filters( 'startkit_section_priority', 10, 'startkit_info' ),
					'hiding_control' => 'startkit_pricing_hide',
				)
			)
		);
	} else {
		$wp_customize->add_section(
			'info_setting', array(
				'title' => esc_html__( 'Info Section', 'startkit' ),
				'panel' => 'startkit_frontpage_sections',
				'priority' => apply_filters( 'startkit_section_priority', 10, 'startkit_info' ),
			)
		);
	}
	

	
	// info Hide/ Show Setting // 
	$wp_customize->add_setting( 
		'hide_show_info' , 
			array(
			'default' => '1',
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'hide_show_info', 
		array(
			'label'	      => esc_html__( 'Hide / Show Section', 'startkit' ),
			'section'     => 'info_setting',
			'settings'    => 'hide_show_info',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	/*=========================================
	Info contents Section first
	=========================================*/

	
	// info icon //
	$wp_customize->add_setting(
    	'info_icons',
    	array(
	        'default'			=> __('icofont icofont-triangle','startkit'),
			'capability'     	=> 'edit_theme_options',
			//'transport'         => $selective_refresh,
		)
	);
	
	$wp_customize->add_control( 
		'info_icons',
		array(
		    'label'   => __('Icon','startkit'),
		    'section' => 'info_setting',
			'settings'=> 'info_icons',
			'type' => 'text',
			'description'    => __('', 'startkit' ),
		)  
	);
	
	// info title //
	$wp_customize->add_setting(
    	'info_title',
    	array(
	        'default'			=> __('Design For Business','startkit'),
			'capability'     	=> 'edit_theme_options',
			'transport'         => $selective_refresh,
		)
	);
	
	$wp_customize->add_control( 
		'info_title',
		array(
		    'label'   => __('Title','startkit'),
		    'section' => 'info_setting',
			'settings'=> 'info_title',
			'type' => 'text',
			'description'    => __('', 'startkit' ),
		)  
	);
	
	// info Description //
	$wp_customize->add_setting(
    	'info_description',
    	array(
	        'default'			=> __('The chunk standard of Lorem Ipsum used since the 900s is reproduced below','startkit'),
			'capability'     	=> 'edit_theme_options',
			'transport'         => $selective_refresh,
		)
	);
	
	$wp_customize->add_control( 
		'info_description',
		array(
		    'label'   => __('Description','startkit'),
		    'section' => 'info_setting',
			'settings'=> 'info_description',
			'type' => 'text',
			'description'    => __('', 'startkit' ),
		)  
	);
	
	
	/*=========================================
	Info contents Section second
	=========================================*/

	
	// info icon //
	$wp_customize->add_setting(
    	'info_icons2',
    	array(
	        'default'			=> __('icofont icofont-brand-airtel','startkit'),
			'capability'     	=> 'edit_theme_options',
			//'transport'         => $selective_refresh,
		)
	);
	
	$wp_customize->add_control( 
		'info_icons2',
		array(
		    'label'   => __('Icon','startkit'),
		    'section' => 'info_setting',
			'settings'=> 'info_icons2',
			'type' => 'text',
			'description'    => __('', 'startkit' ),
		)  
	);
	
	// info title //
	$wp_customize->add_setting(
    	'info_title2',
    	array(
	        'default'			=> __('Develop For Work','startkit'),
			'capability'     	=> 'edit_theme_options',
			'transport'         => $selective_refresh,
		)
	);
	
	$wp_customize->add_control( 
		'info_title2',
		array(
		    'label'   => __('Title','startkit'),
		    'section' => 'info_setting',
			'settings'=> 'info_title2',
			'type' => 'text',
			'description'    => __('', 'startkit' ),
		)  
	);
	
	// info Description //
	$wp_customize->add_setting(
    	'info_description2',
    	array(
	        'default'			=> __('The chunk standard of Lorem Ipsum used since the 900s is reproduced below','startkit'),
			'capability'     	=> 'edit_theme_options',
			'transport'         => $selective_refresh,
		)
	);
	
	$wp_customize->add_control( 
		'info_description2',
		array(
		    'label'   => __('Description','startkit'),
		    'section' => 'info_setting',
			'settings'=> 'info_description2',
			'type' => 'text',
			'description'    => __('', 'startkit' ),
		)  
	);
	
	
	
	/*=========================================
	Info contents Section third
	=========================================*/

	// info icon //
	$wp_customize->add_setting(
    	'info_icons3',
    	array(
	        'default'			=> __('icofont icofont-brand-teliasonera','startkit'),
			'capability'     	=> 'edit_theme_options',
			//'transport'         => $selective_refresh,
		)
	);
	
	$wp_customize->add_control( 
		'info_icons3',
		array(
		    'label'   => __('Icon','startkit'),
		    'section' => 'info_setting',
			'settings'=> 'info_icons3',
			'type' => 'text',
			'description'    => __('', 'startkit' ),
		)  
	);
	
	// info title //
	$wp_customize->add_setting(
    	'info_title3',
    	array(
	        'default'			=> __('Maketing For Blast','startkit'),
			'capability'     	=> 'edit_theme_options',
			'transport'         => $selective_refresh,
		)
	);
	
	$wp_customize->add_control( 
		'info_title3',
		array(
		    'label'   => __('Title','startkit'),
		    'section' => 'info_setting',
			'settings'=> 'info_title3',
			'type' => 'text',
			'description'    => __('', 'startkit' ),
		)  
	);
	
	// info Description //
	$wp_customize->add_setting(
    	'info_description3',
    	array(
	        'default'			=> __('The chunk standard of Lorem Ipsum used since the 900s is reproduced below','startkit'),
			'capability'     	=> 'edit_theme_options',
			'transport'         => $selective_refresh,
		)
	);
	
	$wp_customize->add_control( 
		'info_description3',
		array(
		    'label'   => __('Description','startkit'),
		    'section' => 'info_setting',
			'settings'=> 'info_description3',
			'type' => 'text',
			'description'    => __('', 'startkit' ),
		)  
	);
	
	
}
add_action( 'customize_register', 'startkit_info_setting' );
?>


<?php
// Customizer tabs

function startkit_info_customize_register( $wp_customize ) {
	if ( class_exists( 'startkit_Customize_Control_Tabs' ) ) {

		// Pricing Tables Tabs
		$wp_customize->add_setting(
			'startkit_info_tabs', array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new startkit_Customize_Control_Tabs(
				$wp_customize, 'startkit_info_tabs', array(
					'section' => 'info_setting',
					'tabs' => array(
						'general' => array(
							'nicename' => esc_html__( 'Setting', 'startkit' ),
							'icon' => 'cogs',
							'controls' => array(
								'hide_show_info',
								
							),
						),
						'first' => array(
							'nicename' => esc_html__( 'First', 'startkit' ),
							'icon' => 'info',
							'controls' => array(
								'info_icons',
								'info_title',
								'info_description',
							),
						),
						'second' => array(
							'nicename' => esc_html__( 'Second', 'startkit' ),
							'icon' => 'info',
							'controls' => array(
								'info_icons2',
								'info_title2',
								'info_description2',
							),
						),
						'third' => array(
							'nicename' => esc_html__( 'Third', 'startkit' ),
							'icon' => 'info',
							'controls' => array(
								'info_icons3',
								'info_title3',
								'info_description3',	
							),
						),
					),
				)
			)
		);
	}
}

add_action( 'customize_register', 'startkit_info_customize_register' );



/**
 * Add selective refresh for Front page section section controls.
 */
function startkit_home_info_section_partials( $wp_customize ){

	
	//info  section first
	$wp_customize->selective_refresh->add_partial( 'info_title', array(
		'selector'            => '#features-list .first h4',
		'settings'            => 'info_title',
		'render_callback'  => 'info_section_title_render_callback',
	
	) );
	
	$wp_customize->selective_refresh->add_partial( 'info_icons', array(
		'selector'            => '#features-list .first .icon',
		'settings'            => 'info_icons',
		'render_callback'  => 'home_service_section_icon_render_callback',
	
	) );
	
	$wp_customize->selective_refresh->add_partial( 'info_description', array(
		'selector'            => '#features-list .first p',
		'settings'            => 'info_description',
		'render_callback'  => 'home_service_section_description_render_callback',
	
	) );
	
	$wp_customize->selective_refresh->add_partial( 'info_btn_lbl', array(
		'selector'            => '#features-list .first a',
		'settings'            => 'info_btn_lbl',
		'render_callback'  => 'home_service_section_label_render_callback',
	
	) );
// info second	
	$wp_customize->selective_refresh->add_partial( 'info_title2', array(
		'selector'            => '#features-list .second h4',
		'settings'            => 'info_title2',
		'render_callback'  => 'info_second_title_render_callback',
	
	) );
	
	$wp_customize->selective_refresh->add_partial( 'info_icons2', array(
		'selector'            => '#features-list .second .icon',
		'settings'            => 'info_icons2',
		'render_callback'  => 'info_second_icon_render_callback',
	
	) );
	
	$wp_customize->selective_refresh->add_partial( 'info_description2', array(
		'selector'            => '#features-list .second p',
		'settings'            => 'info_description2',
		'render_callback'  => 'info_second_description_render_callback',
	
	) );
	
	$wp_customize->selective_refresh->add_partial( 'info_btn_lbl2', array(
		'selector'            => '#features-list .second a',
		'settings'            => 'info_btn_lbl2',
		'render_callback'  => 'info_second_label_render_callback',
	
	) );
	// info third	
	$wp_customize->selective_refresh->add_partial( 'info_title3', array(
		'selector'            => '#features-list .third h4',
		'settings'            => 'info_title3',
		'render_callback'  => 'info_third_title_render_callback',
	
	) );
	
	$wp_customize->selective_refresh->add_partial( 'info_icons3', array(
		'selector'            => '#features-list .third .icon',
		'settings'            => 'info_icons3',
		'render_callback'  => 'info_third_icon_render_callback',
	
	) );
	
	$wp_customize->selective_refresh->add_partial( 'info_description3', array(
		'selector'            => '#features-list .third p',
		'settings'            => 'info_description',
		'render_callback'  => 'info_third_description_render_callback',
	
	) );
	
	$wp_customize->selective_refresh->add_partial( 'info_btn_lbl3', array(
		'selector'            => '#features-list .third a',
		'settings'            => 'info_btn_lbl3',
		'render_callback'  => 'info_third_label_render_callback',
	
	) );
	
}

add_action( 'customize_register', 'startkit_home_info_section_partials' );
// info first
function info_section_title_render_callback() {
	return get_theme_mod( 'info_title' );
}
function home_service_section_icon_render_callback() {
	return get_theme_mod( 'info_icons' );
}

function home_service_section_description_render_callback() {
	return get_theme_mod( 'info_description' );
}

function home_service_section_label_render_callback() {
	return get_theme_mod( 'info_btn_lbl' );
}

// info second
function info_second_title_render_callback() {
	return get_theme_mod( 'info_title2' );
}
function info_second_icon_render_callback() {
	return get_theme_mod( 'info_icons2' );
}

function info_second_description_render_callback() {
	return get_theme_mod( 'info_description2' );
}

function info_second_label_render_callback() {
	return get_theme_mod( 'info_btn_lbl2' );
}	
// info third
function info_third_title_render_callback() {
	return get_theme_mod( 'info_title3' );
}
function info_third_icon_render_callback() {
	return get_theme_mod( 'info_icons3' );
}

function info_third_description_render_callback() {
	return get_theme_mod( 'info_description3' );
}

function info_third_label_render_callback() {
	return get_theme_mod( 'info_btn_lbl3' );	
}

?>