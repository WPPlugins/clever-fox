<?php
function startkit_service_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';

	/*=========================================
	Service Settings Section
	=========================================*/
	
	if ( class_exists( 'startkit_Hiding_Section' ) ) {
		$wp_customize->add_section(
			new startkit_Hiding_Section(
				$wp_customize, 'service_setting', array(
					'title'          => esc_html__( 'Service Section', 'startkit' ),
					'panel'          => 'startkit_frontpage_sections',
					'priority'       => apply_filters( 'startkit_section_priority', 26, 'startkit_pricing' ),
				)
			)
		);
	} else {
		$wp_customize->add_section(
			'service_setting', array(
				'title' => esc_html__( 'Service Section', 'startkit' ),
				'priority' => apply_filters( 'startkit_section_priority', 26, 'startkit_pricing' ),
				'panel' => 'startkit_frontpage_sections',
			)
		);
	}
	
	
	
	// service Hide/ Show Setting // 
	$wp_customize->add_setting( 
		'hide_show_service' , 
			array(
			'default' => '1',
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'hide_show_service', 
		array(
			'label'	      => esc_html__( 'Hide / Show Section', 'startkit' ),
			'section'     => 'service_setting',
			'settings'    => 'hide_show_service',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	
	// Service Header Section // 
	
	
	// Service Title // 
	$wp_customize->add_setting(
    	'service_title',
    	array(
	        'default'			=> __('Services','startkit'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'startkit_sanitize_html',
			'transport'         => $selective_refresh,
		)
	);	
	
	$wp_customize->add_control( 
		'service_title',
		array(
		    'label'   => __('Title','startkit'),
		    'section' => 'service_setting',
			'settings'   	 => 'service_title',
			'type'           => 'text',
		)  
	);
	
	// Service Description // 
	$wp_customize->add_setting(
    	'service_description',
    	array(
	        'default'			=> __('Publishing packages and web page editors now use Lorem Ipsum as their default model text','startkit'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'startkit_sanitize_text',
			'transport'         => $selective_refresh,
		)
	);	
	
	$wp_customize->add_control( 
		'service_description',
		array(
		    'label'   => __('Description','startkit'),
		    'section' => 'service_setting',
			'settings'   	 => 'service_description',
			'type'           => 'textarea',
		)  
	);

	// Service content Section // 
	
	
	/**
	 * Customizer Repeater for add service
	 */
	
		$wp_customize->add_setting( 'service_contents', 
			array(
			 'sanitize_callback' => 'startkit_repeater_sanitize',
			 'transport'         => $selective_refresh,
			 'default' => json_encode( 
			 array(
				array(
					'title'           => esc_html__( 'Idea Provide', 'startkit' ),
					'text'            => esc_html__( 'Idea is the ipsum consecte tempor incididuntan andolore tumber tur adipisicing elit..', 'startkit' ),
					'icon_value'	  =>  esc_html__( 'fa-lightbulb-o', 'startkit' ),
					'id'              => 'customizer_repeater_service_001',
					
				),
				array(
					'title'           => esc_html__( 'People Research', 'startkit' ),
					'text'            => esc_html__( 'People is the ipsum consecte tempor incididuntan andolore tumber tur adipisicing elit.', 'startkit' ),
					'icon_value'	  =>  esc_html__( 'fa-users', 'startkit' ),
					'id'              => 'customizer_repeater_service_002',
				
				),
				array(
					'title'           => esc_html__( 'Business Develop', 'startkit' ),
					'text'            => esc_html__( 'People is the ipsum consecte tempor incididuntan andolore tumber tur adipisicing elit.', 'startkit' ),
					'icon_value'	  =>  esc_html__( 'fa-briefcase', 'startkit' ),
					'id'              => 'customizer_repeater_service_003',
			
				),
				array(
					'title'           => esc_html__( 'Marketing', 'startkit' ),
					'text'            => esc_html__( 'People is the ipsum consecte tempor incididuntan andolore tumber tur adipisicing elit.', 'startkit' ),
					'icon_value'	  =>  esc_html__( 'fa-user-md', 'startkit' ),
					'id'              => 'customizer_repeater_service_004',
					
				),
			)
			 )
			)
		);
		
		$wp_customize->add_control( 
			new Startkit_Repeater( $wp_customize, 
				'service_contents', 
					array(
						'label'   => esc_html__('Service','startkit'),
						'section' => 'service_setting',
						'add_field_label'                   => esc_html__( 'Add New Service', 'startkit' ),
						'item_name'                         => esc_html__( 'Service', 'startkit' ),
						'priority' => 1,
						//'customizer_repeater_slide_format' => true,
						'customizer_repeater_icon_control' => true,
						'customizer_repeater_title_control' => true,
						'customizer_repeater_text_control' => true,
						'customizer_repeater_checkbox_control' => false,
					) 
				) 
			);
	

	
}

add_action( 'customize_register', 'startkit_service_setting' );
?>


<?php
// Customizer tabs

function startkit_servicess_customize_register( $wp_customize ) {
	if ( class_exists( 'startkit_Customize_Control_Tabs' ) ) {

		// Pricing Tables Tabs
		$wp_customize->add_setting(
			'startkit_servicess_tabs', array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new startkit_Customize_Control_Tabs(
				$wp_customize, 'startkit_servicess_tabs', array(
					'section' => 'service_setting',
					'tabs' => array(
						'general' => array(
							'nicename' => esc_html__( 'Setting', 'startkit' ),
							'icon' => 'cogs',
							'controls' => array(
								'hide_show_service',
								
							),
						),
						'first' => array(
							'nicename' => esc_html__( 'Header', 'startkit' ),
							'icon' => 'header',
							'controls' => array(
								'service_title',
								'service_description',
								
								
							),
						),
						'second' => array(
							'nicename' => esc_html__( 'Content', 'startkit' ),
							'icon' => 'info',
							'controls' => array(
								'service_contents',	
							),
						),
						
					),
				)
			)
		);
	}
}

add_action( 'customize_register', 'startkit_servicess_customize_register' );

// service selective refresh
function startkit_home_service_section_partials( $wp_customize ){

	
	// service title
	$wp_customize->selective_refresh->add_partial( 'service_title', array(
		'selector'            => '#services .section-header h2',
		'settings'            => 'service_title',
		'render_callback'  => 'home_section_service_title_render_callback',
	
	) );
	// service description
	$wp_customize->selective_refresh->add_partial( 'service_description', array(
		'selector'            => '#services .section-header p',
		'settings'            => 'service_description',
		'render_callback'  => 'home_section_service_desc_render_callback',
	
	) );
	// service content
	$wp_customize->selective_refresh->add_partial( 'service_contents', array(
		'selector'            => '#services .servicesss',
		'settings'            => 'service_contents',
		'render_callback'  => 'home_section_service_contents_render_callback',
	
	) );
	
	}

add_action( 'customize_register', 'startkit_home_service_section_partials' );

// service title
function home_section_service_title_render_callback() {
	return get_theme_mod( 'service_title' );
}


// service description
function home_section_service_desc_render_callback() {
	return get_theme_mod( 'service_description' );
}

// service content
function home_section_service_contents_render_callback() {
	$service_contents =  get_theme_mod( 'service_contents' );
	service_contents( $service_contents, true );
}
?>