<?php
function startkit_header_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Header Settings Panel
	=========================================*/
	$wp_customize->add_panel( 
		'header_section', 
		array(
			'priority'      => 12,
			'capability'    => 'edit_theme_options',
			'title'			=> __('Header Section', 'startkit'),
		) 
	);
	

	/*=========================================
	Header Settings Section
	=========================================*/
	// Header Settings Section // 
	$wp_customize->add_section(
        'header_setting',
        array(
        	'priority'      => 1,
            'title' 		=> __('Top Left Header','startkit'),
			'panel'  		=> 'header_section',
		)
    );
	// Social Icons Hide/Show Setting // 
	$wp_customize->add_setting( 
		'hide_show_social_icon' , 
			array(
			'default' => '1',
			'capability' => 'edit_theme_options',
			//'transport'         => $selective_refresh,
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'hide_show_social_icon', 
		array(
			'label'	      => esc_html__( 'Hide / Show Section', 'startkit' ),
			'section'     => 'header_setting',
			'settings'    => 'hide_show_social_icon',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	/**
	 * Customizer Repeater
	 */
		$wp_customize->add_setting( 'social_icons', 
			array(
			 'sanitize_callback' => 'startkit_repeater_sanitize',
			 //'transport'         => $selective_refresh,
			 'default' => json_encode( 
			array(
				array(
					
					'id'              => 'customizer_repeater_56d7ea7f40c56',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'customizer-repeater-social-repeater-57fb908674e06',
								'link' => 'facebook.com',
								'icon' => 'fa-facebook',
							),
							array(
								'id'   => 'customizer-repeater-social-repeater-57fb9148530ft',
								'link' => 'plus.google.com',
								'icon' => 'fa-google-plus',
							),
							array(
								'id'   => 'customizer-repeater-social-repeater-57fb9148530fc',
								'link' => 'twitter.com',
								'icon' => 'fa-twitter',
							),
							array(
								'id'   => 'customizer-repeater-social-repeater-57fb9150e1e89',
								'link' => 'linkedin.com',
								'icon' => 'fa-linkedin',
							),
						)
					),
				),
				
				
		
			)
		)
		)
		);
		
		$wp_customize->add_control( 
			new Startkit_Repeater( $wp_customize, 
				'social_icons', 
					array(
						'label'   => esc_html__('Social Icons','startkit'),
						'section' => 'header_setting',
						'priority' => 2,
						'customizer_repeater_repeater_control' => true
					) 
				) 
			);
	
	
	
	
	
	

	// address info icon startkit // 
	$wp_customize->add_setting(
    	'startkit_address_icon',
    	array(
	        'default'			=> __('icofont icofont-social-google-map','startkit'),
			'sanitize_callback' => 'startkit_repeater_sanitize',
			'capability' => 'edit_theme_options',
			'transport'         => $selective_refresh,
			

		)
	);	

	$wp_customize->add_control( 
		'startkit_address_icon',
		array(
		    'label'   		=> __('Address Icon','startkit'),
		    'section' 		=> 'header_setting',
			'settings' 		 => 'startkit_address_icon',
			'description'   => __( '', 'startkit' ),
			
		)  
	);
	
	// address info startkit // 
	$wp_customize->add_setting(
    	'startkit_address',
    	array(
	        'default'			=> __('South Windsor, CT 06074','startkit'),
			'sanitize_callback' => 'startkit_repeater_sanitize',
			'capability' => 'edit_theme_options',
			'transport'         => $selective_refresh,
			

		)
	);	

	$wp_customize->add_control( 
		'startkit_address',
		array(
		    'label'   		=> __('Address','startkit'),
		    'section' 		=> 'header_setting',
			'settings' 		 => 'startkit_address',
			'description'   => __( '', 'startkit' ),
			'type'		 =>	'textarea'
		)  
	);
	/*=========================================
	Header Contact Settings Section
	=========================================*/
	// Header Contact Setting Section // 
	$wp_customize->add_section(
        'header_contact',
        array(
        	'priority'      => 2,
            'title' 		=> __('Top Right Header','startkit'),
            'description' 	=>'',
			'panel'  		=> 'header_section',
		)
    );
	
	// Header Contact Indo Hide/Show Setting // 
	
	// Social Icons Hide/Show Setting // 
	$wp_customize->add_setting( 
		'hide_show_contact_infot' , 
			array(
			'default' => '1',
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'hide_show_contact_infot', 
		array(
			'label'	      => esc_html__( 'Hide / Show Section', 'startkit' ),
			'section'     => 'header_contact',
			'settings'    => 'hide_show_contact_infot',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	
	// Header Email icon Setting // 
	$wp_customize->add_setting(
    	'header_email_icon',
    	array(
	        'default'			=> __('fa fa-envelope-o','startkit'),
			'sanitize_callback' => 'startkit_sanitize_text',
			'capability' => 'edit_theme_options',
		)
	);	

	$wp_customize->add_control( 
		'header_email_icon',
		array(
		    'label'   => __('Email Icon','startkit'),
		    'section' => 'header_contact',
			'settings'=> 'header_email_icon',
			'type' => 'text',
			'description'    => __( '', 'startkit' ),
		)  
	);
	
	// Header Email Setting // 
	$wp_customize->add_setting(
    	'header_email',
    	array(
	        'default'			=> __('Quick Email','startkit'),
			'sanitize_callback' => 'startkit_sanitize_text',
			'capability' => 'edit_theme_options',
			'transport'         => $selective_refresh,
		)
	);	

	$wp_customize->add_control( 
		'header_email',
		array(
		    'label'   => __('Email','startkit'),
		    'section' => 'header_contact',
			'settings'=> 'header_email',
			'type' => 'text',
			'description'    => __( '', 'startkit' ),
		)  
	);

	// Header Contact Number Setting // 

	$wp_customize->add_setting(
    	'header_phone_icon',
    	array(
	        'default'			=> __('fa fa-phone','startkit'),
			'sanitize_callback' => 'startkit_sanitize_text',
			'capability' => 'edit_theme_options',
		)
	);	

	$wp_customize->add_control( 
		'header_phone_icon',
		array(
		    'label'   => __('Phone Icon','startkit'),
		    'section' => 'header_contact',
			'settings'=> 'header_phone_icon',
			'type' => 'text',
			'description'    => __( '', 'startkit' ),
		)  
	);
	
	$wp_customize->add_setting(
    	'header_phone_number',
    	array(
	        'default'			=> __('+1-900-242-23-23','startkit'),
			'sanitize_callback' => 'startkit_sanitize_text',
			'capability' => 'edit_theme_options',
			'transport'         => $selective_refresh,
		)
	);	

	$wp_customize->add_control( 
		'header_phone_number',
		array(
		    'label'   => __('Phone Number','startkit'),
		    'section' => 'header_contact',
			'settings'=> 'header_phone_number',
			'type' => 'text',
			'description'    => __( '', 'startkit' ),
		)  
	);

	
	
	
	
	/*=========================================
	Header search & cart Settings Section
	=========================================*/
	// Header search & cart Setting Section // 
	$wp_customize->add_section(
        'header_contact_cart',
        array(
        	'priority'      => 3,
            'title' 		=> __('Header Search & Cart','startkit'),
            'description' 	=>'',
			'panel'  		=> 'header_section',
		)
    );
	// hide/show  search & cart settings
	$wp_customize->add_setting( 
		'cart_header_setting' , 
			array(
			'default' => '1',
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'cart_header_setting', 
		array(
			'label'	      => esc_html__( 'Hide / Show Section', 'startkit' ),
			'section'     => 'header_contact_cart',
			'settings'    => 'cart_header_setting',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	
	// Header search Setting // 
	$wp_customize->add_setting(
    	'header_search',
    	array(
	        'default'			=> __('icofont icofont-search','startkit'),
			'sanitize_callback' => 'startkit_sanitize_text',
			'capability' => 'edit_theme_options',
		)
	);	

	$wp_customize->add_control( 
		'header_search',
		array(
		    'label'   => __('Search Icon','startkit'),
		    'section' => 'header_contact_cart',
			'settings'=> 'header_search',
			'type' => 'text',
			'description'    => __( '', 'startkit' ),
		)  
	);
	
	// Header cart Setting // 
	$wp_customize->add_setting(
    	'header_cart',
    	array(
	        'default'			=> __('icofont icofont-shopping-cart','startkit'),
			'sanitize_callback' => 'startkit_sanitize_text',
			'capability' => 'edit_theme_options',
			//'transport'         => $selective_refresh,
		)
	);	

	$wp_customize->add_control( 
		'header_cart',
		array(
		    'label'   => __('Cart Icon','startkit'),
		    'section' => 'header_contact_cart',
			'settings'=> 'header_cart',
			'type' => 'text',
			'description'    => __( '', 'startkit' ),
		)  
	);
	
	
	
	
	/*=========================================
	 Header booknow button Section
	=========================================*/
	$wp_customize->add_section(
        'header_booknow',
        array(
        	'priority'      => 4,
            'title' 		=> __('Button Setting','startkit'),
            'description' 	=>'',
			'panel'  		=> 'header_section',
		)
    );
	
	// hide/show  search & cart settings
	$wp_customize->add_setting( 
		'booknow_setting' , 
			array(
			'default' => '1',
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'booknow_setting', 
		array(
			'label'	      => esc_html__( 'Hide / Show Section', 'startkit' ),
			'section'     => 'header_booknow',
			'settings'    => 'booknow_setting',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	// Header button icon Setting // 
	$wp_customize->add_setting(
    	'header_btn_icon',
    	array(
	        'default'			=> __('fa fa-search','startkit'),
			'sanitize_callback' => 'startkit_sanitize_text',
			'capability' => 'edit_theme_options',
		)
	);	

	$wp_customize->add_control( 
		'header_btn_icon',
		array(
		    'label'   => __('Button Icon','startkit'),
		    'section' => 'header_booknow',
			'settings'=> 'header_btn_icon',
			'type' => 'text',
			'description'    => __( '', 'startkit' ),
		)  
	);
	// Header button label Setting // 
	$wp_customize->add_setting(
    	'header_btn_lbl',
    	array(
	        'default'			=> __('Book Now','startkit'),
			'sanitize_callback' => 'startkit_sanitize_text',
			'capability' => 'edit_theme_options',
		)
	);	

	$wp_customize->add_control( 
		'header_btn_lbl',
		array(
		    'label'   => __('Button label','startkit'),
		    'section' => 'header_booknow',
			'settings'=> 'header_btn_lbl',
			'type' => 'text',
			'description'    => __( '', 'startkit' ),
		)  
	);
	
	// Header button link Setting // 
	$wp_customize->add_setting(
    	'header_btn_link',
    	array(
	        'default'			=> __('#','startkit'),
			'sanitize_callback' => 'startkit_sanitize_text',
			'capability' => 'edit_theme_options',
		)
	);	

	$wp_customize->add_control( 
		'header_btn_link',
		array(
		    'label'   => __('Button link','startkit'),
		    'section' => 'header_booknow',
			'settings'=> 'header_btn_link',
			'type' => 'text',
			'description'    => __( '', 'startkit' ),
		)  
	);
	/*=========================================
	Sticky Header Section
	=========================================*/
	$wp_customize->add_section(
        'sticky_header',
        array(
        	'priority'      => 3,
            'title' 		=> __('Sticky Header','startkit'),
            'description' 	=>'',
			'panel'  		=> 'header_section',
		)
    );
	
	
	$wp_customize->add_setting( 
		'sticky_header_setting' , 
			array(
			'default' => '1',
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'sticky_header_setting', 
		array(
			'label'	      => esc_html__( 'Hide / Show Section', 'startkit' ),
			'section'     => 'sticky_header',
			'settings'    => 'sticky_header_setting',
			'type'        => 'ios', // light, ios, flat
		) 
	));
}

add_action( 'customize_register', 'startkit_header_setting' );
?>

<?php
// Customizer tabs for header social media & address

function startkit_social_customize_register( $wp_customize ) {
	if ( class_exists( 'startkit_Customize_Control_Tabs' ) ) {

		
		$wp_customize->add_setting(
			'startkit_social_tabs', array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new startkit_Customize_Control_Tabs(
				$wp_customize, 'startkit_social_tabs', array(
					'section' => 'header_setting',
					'tabs' => array(
						'general' => array(
							'nicename' => esc_html__( 'Setting', 'startkit' ),
							'icon' => 'cogs',
							'controls' => array(
								'hide_show_social_icon',
								
							),
						),
						'first' => array(
							'nicename' => esc_html__( 'Social Icons', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'social_icons',
								
								
							),
						),
						'second' => array(
							'nicename' => esc_html__( 'Address', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'startkit_address_icon',
								'startkit_address',
								
							),
						),
					),
				)
			)
		);
	}
}

add_action( 'customize_register', 'startkit_social_customize_register' );



// Customizer tabs for header social media & address

function startkit_contact_customize_register( $wp_customize ) {
	if ( class_exists( 'startkit_Customize_Control_Tabs' ) ) {

		
		$wp_customize->add_setting(
			'startkit_contact_tabs', array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new startkit_Customize_Control_Tabs(
				$wp_customize, 'startkit_contact_tabs', array(
					'section' => 'header_contact',
					'tabs' => array(
						'general' => array(
							'nicename' => esc_html__( 'Setting', 'startkit' ),
							'icon' => 'cogs',
							'controls' => array(
								'hide_show_contact_infot',
								
							),
						),
						'first' => array(
							'nicename' => esc_html__( 'Email', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'header_email_icon',
								'header_email',
								
							),
						),
						'second' => array(
							'nicename' => esc_html__( 'Phone', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'header_phone_icon',
								'header_phone_number',
							),
						),
						
					),
				)
			)
		);
	}
}

add_action( 'customize_register', 'startkit_contact_customize_register' );


// Customizer tabs for header Search & cart

function startkit_search_customize_register( $wp_customize ) {
	if ( class_exists( 'startkit_Customize_Control_Tabs' ) ) {

		
		$wp_customize->add_setting(
			'startkit_search_tabs', array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new startkit_Customize_Control_Tabs(
				$wp_customize, 'startkit_search_tabs', array(
					'section' => 'header_contact_cart',
					'tabs' => array(
						'general' => array(
							'nicename' => esc_html__( 'Setting', 'startkit' ),
							'icon' => 'cogs',
							'controls' => array(
								'cart_header_setting',
								
							),
						),
						'first' => array(
							'nicename' => esc_html__( 'Search', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'header_search',
								
								
							),
						),
						'second' => array(
							'nicename' => esc_html__( 'Cart', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'header_cart',
								
							),
						),
						
					),
				)
			)
		);
	}
}

add_action( 'customize_register', 'startkit_search_customize_register' );

// book now button control tabs

function startkit_booknow_customize_register( $wp_customize ) {
	if ( class_exists( 'startkit_Customize_Control_Tabs' ) ) {

		
		$wp_customize->add_setting(
			'startkit_booknow_tabs', array(
				'sanitize_callback' => 'sanitize_text_field',
			)
		);

		$wp_customize->add_control(
			new startkit_Customize_Control_Tabs(
				$wp_customize, 'startkit_booknow_tabs', array(
					'section' => 'header_booknow',
					'tabs' => array(
						'general' => array(
							'nicename' => esc_html__( 'Setting', 'startkit' ),
							'icon' => 'cogs',
							'controls' => array(
								'booknow_setting',
								
							),
						),
						'first' => array(
							'nicename' => esc_html__( 'Book Now', 'startkit' ),
							'icon' => 'table',
							'controls' => array(
								'header_btn_icon',
								'header_btn_lbl',
								'header_btn_link',
								
								
								
							),
						),
						
						
					),
				)
			)
		);
	}
}

add_action( 'customize_register', 'startkit_booknow_customize_register' );


// header selective refresh
function startkit_home_header_section_partials( $wp_customize ){

	
	// social icons
	$wp_customize->selective_refresh->add_partial( 'social_icons', array(
		'selector'            => '#header-top .header-social',
		'settings'            => 'social_icons',
		'render_callback'  => 'header_section_social_render_callback',
	
	) );
	// address 
	$wp_customize->selective_refresh->add_partial( 'startkit_address_icon', array(
		'selector'            => '#header-top .address i',
		'settings'            => 'startkit_address_icon',
		'render_callback'  => 'header_section_add_icon_render_callback',
	
	) );
	
	// email
		
	$wp_customize->selective_refresh->add_partial( 'header_email_icon', array(
		'selector'            => '#header-top .email i',
		'settings'            => 'header_email_icon',
		'render_callback'  => 'header_section_email_render_callback',
	
	) );
	
	// email text
		
	$wp_customize->selective_refresh->add_partial( 'header_email', array(
		'selector'            => '#header-top .email ',
		'settings'            => 'header_email',
		'render_callback'  => 'header_section_header_email_render_callback',
	
	) );
	
	// header_phone_icon
		
	$wp_customize->selective_refresh->add_partial( 'header_phone_icon', array(
		'selector'            => '#header-top .phone i',
		'settings'            => 'header_phone_icon',
		'render_callback'  => 'header_section_phone_render_callback',
	
	) );
	
	// header_phone_number
		
	$wp_customize->selective_refresh->add_partial( 'header_phone_number', array(
		'selector'            => '#header-top .phone ',
		'settings'            => 'header_phone_number',
		'render_callback'  => 'header_section_header_phone_number_render_callback',
	
	) );
	// header_search_icon
		
	$wp_customize->selective_refresh->add_partial( 'header_search', array(
		'selector'            => '#header .header-right-bar .search-button i',
		'settings'            => 'header_search',
		'render_callback'  => 'header_section_search_render_callback',
	
	) );
	
	// header_cart_icon
		
	$wp_customize->selective_refresh->add_partial( 'header_cart', array(
		'selector'            => '#header .header-right-bar .cart-icon i',
		'settings'            => 'header_cart',
		'render_callback'  => 'header_section_cart_render_callback',
	
	) );
	// book now button
		
	$wp_customize->selective_refresh->add_partial( 'header_btn_lbl', array(
		'selector'            => '#header .header-right-bar .book-now-btn',
		'settings'            => 'header_btn_lbl',
		'render_callback'  => 'header_section_booknow_render_callback',
	
	) );
	}

add_action( 'customize_register', 'startkit_home_header_section_partials' );

// social icons
function header_section_social_render_callback() {
	return get_theme_mod( 'social_icons' );
}
// address icon
function header_section_add_icon_render_callback() {
	return get_theme_mod( 'startkit_address_icon' );
}
// email
function header_section_email_render_callback() {
	return get_theme_mod( 'header_email_icon' );
}

// header_email
function header_section_header_email_render_callback() {
	return get_theme_mod( 'header_email' );
}
// phone 
function header_section_phone_render_callback() {
	return get_theme_mod( 'header_phone_icon' );
}
// header_phone_number 
function header_section_header_phone_number_render_callback() {
	return get_theme_mod( 'header_phone_number' );
}
// search 
function header_section_search_render_callback() {
	return get_theme_mod( 'header_search' );
}
// cart 
function header_section_cart_render_callback() {
	return get_theme_mod( 'header_cart' );
}
// book now button 
function header_section_booknow_render_callback() {
	return get_theme_mod( 'header_btn_lbl' );
}
?>