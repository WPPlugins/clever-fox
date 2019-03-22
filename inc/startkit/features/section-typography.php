<?php
if ( ! function_exists( 'startkit_typography_customizer' ) ) :
 function startkit_typography_customizer( $wp_customize ) {
	$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
$wp_customize->add_panel( 'startkit_typography_setting', array(
		'priority'       => 134,
		'capability'     => 'edit_theme_options',
		'title'      => __('Typography','startkit'),
	) );
	


// Typography Hide/ Show Setting // 

$wp_customize->add_section(
	'typography_setting' ,
		array(
		'title'      => __('Settings','startkit'),
		'panel' => 'startkit_typography_setting',
		'priority'       => 1,
   	) );
	if ( class_exists( 'Startkit_Customizer_Toggle_Control' ) ) {
	$wp_customize->add_setting( 
		'hide_show_typography' , 
			array(
			'default' => __('off','startkit'),
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Startkit_Customizer_Toggle_Control( $wp_customize, 
	'hide_show_typography', 
		array(
			'label'	      => esc_html__( 'Enable Typography', 'startkit' ),
			'section'     => 'typography_setting',
			'settings'    => 'hide_show_typography',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	}
	
$font_size = array();
for($i=9; $i<=100; $i++)
{			
	$font_size[$i] = $i;
}
$font_transform = array('lowercase'=>'Lowercase','uppercase'=>'Uppercase','capitalize'=>'capitalize');
$font_weight = array('normal'=>'normal', 'italic'=>'Italic','oblique'=>'oblique');	
// General typography section
$wp_customize->add_section(
	'Body_typography' ,
		array(
		'title'      => __('Body','startkit'),
		'panel' => 'startkit_typography_setting',
		'priority'       => 2,
   	) );
		//Secondary font weight
		
		$wp_customize->add_setting(
			'body_typography_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
		'body_typography_font_weight', array(
				'label' => __('Font Style','spicepress'),
				'section' => 'Body_typography',
				'setting' => 'body_typography_font_weight',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			))
		);
		// Body font size// 
		$wp_customize->add_setting( 
			'body_font_size' , 
				array(
				'default' => __( '16','startkit' ),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'body_font_size', 
			array(
				'section'  => 'Body_typography',
				'settings' => 'body_font_size',
				'label'    => __( 'Font Size','startkit' ),
				'input_attrs' => array(
					'min'    => 10,
					'max'    => 40,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);

// paragraph typography

		$wp_customize->add_section(
			'paragraph_typography' ,
				array(
				'title'      => __('Paragraph','startkit'),
				'panel' => 'startkit_typography_setting',
				'priority'       => 2,
			) );
		//paragraph font weight
		
		$wp_customize->add_setting(
			'para_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
		'para_font_weight', array(
				'label' => __('Font Style','startkit'),
				'section' => 'paragraph_typography',
				'setting' => 'para_font_weight',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			))
		);
		
		// paragraph font size// 
		$wp_customize->add_setting( 
			'paragraph_font_size' , 
				array(
				'default' => __( '16','startkit' ),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'paragraph_font_size', 
			array(
				'section'  => 'paragraph_typography',
				'settings' => 'paragraph_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 20,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		// paragraph line height// 
		$wp_customize->add_setting( 
			'paragraph_line_height' , 
				array(
				'default' => __( '16','startkit' ),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'paragraph_line_height', 
			array(
				'section'  => 'paragraph_typography',
				'settings' => 'paragraph_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 60,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);

		
		//H1 typography
		$wp_customize->add_section(
			'H1_typography' ,
				array(
				'title'      => __('H1','startkit'),
				'panel' => 'startkit_typography_setting',
				'priority'       => 3,
			) 
		);
		
		//H1 font weight
		
		$wp_customize->add_setting(
			'h1_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
		'h1_font_weight', array(
				'label' => __('Font Style','startkit'),
				'section' => 'H1_typography',
				'setting' => 'h1_font_weight',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			))
		);
		
		// H1 font size// 
		$wp_customize->add_setting( 
			'h1_font_size' , 
				array(
				'default' => '40',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h1_font_size', 
			array(
				'section'  => 'H1_typography',
				'settings' => 'h1_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 45,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		// paragraph line height// 
		$wp_customize->add_setting( 
			'h1_line_height' , 
				array(
				'default' => __( '50','startkit' ),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h1_line_height', 
			array(
				'section'  => 'H1_typography',
				'settings' => 'h1_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 70,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		//H1 text transform
		
		$wp_customize->add_setting( 
			'h1_text_transform' , 
				array(
				'default' => 'lowercase',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

	$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
	'h1_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H1_typography',
			'settings'   	 => 'h1_text_transform',
			'choices'        => $font_transform,
		)) 
	);
	
	//H2 typography
		$wp_customize->add_section(
			'H2_typography' ,
				array(
				'title'      => __('H2','startkit'),
				'panel' => 'startkit_typography_setting',
				'priority'       => 3,
			) 
		);
		
		//H2 font weight
		
		$wp_customize->add_setting(
			'h2_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
		'h2_font_weight', array(
				'label' => __('Font Style','startkit'),
				'section' => 'H2_typography',
				'setting' => 'h2_font_weight',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			))
		);
		
		// H2 font size// 
		$wp_customize->add_setting( 
			'h2_font_size' , 
				array(
				'default' => __( '36','startkit' ),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h2_font_size', 
			array(
				'section'  => 'H2_typography',
				'settings' => 'h2_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 45,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		// paragraph line height// 
		$wp_customize->add_setting( 
			'h2_line_height' , 
				array(
				'default' => '46',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h2_line_height', 
			array(
				'section'  => 'H2_typography',
				'settings' => 'h2_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 70,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		//H1 text transform
		
		$wp_customize->add_setting( 
			'h2_text_transform' , 
				array(
				'default' => 'lowercase',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

	$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
	'h2_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H2_typography',
			'settings'   	 => 'h2_text_transform',
			'choices'        => $font_transform,
		)) 
	);
	
	
	//H3 typography
		$wp_customize->add_section(
			'H3_typography' ,
				array(
				'title'      => __('H3','startkit'),
				'panel' => 'startkit_typography_setting',
				'priority'       => 3,
				'transport'         => $selective_refresh,
			) 
		);
		
		//H3 font weight
		
		$wp_customize->add_setting(
			'h3_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
		'h3_font_weight', array(
				'label' => __('Font Style','startkit'),
				'section' => 'H3_typography',
				'setting' => 'h3_font_weight',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			))
		);
		
		// H3 font size// 
		$wp_customize->add_setting( 
			'h3_font_size' , 
				array(
				'default' => '24',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h3_font_size', 
			array(
				'section'  => 'H3_typography',
				'settings' => 'h3_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 35,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		//h3 line height// 
		$wp_customize->add_setting( 
			'h3_line_height' , 
				array(
				'default' => '34',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h3_line_height', 
			array(
				'section'  => 'H3_typography',
				'settings' => 'h3_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 50,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		//H3 text transform
		
		$wp_customize->add_setting( 
			'h3_text_transform' , 
				array(
				'default' => 'lowercase',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

	$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
	'h3_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H3_typography',
			'settings'   	 => 'h3_text_transform',
			'choices'        => $font_transform,
		)) 
	);
		
//H4 typography
		$wp_customize->add_section(
			'H4_typography' ,
				array(
				'title'      => __('H4','startkit'),
				'panel' => 'startkit_typography_setting',
				'priority'       => 3,
			) 
		);
		
		//H4 font weight
		
		$wp_customize->add_setting(
			'h4_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
		'h4_font_weight', array(
				'label' => __('Font Style','startkit'),
				'section' => 'H4_typography',
				'setting' => 'h4_font_weight',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			))
		);
		
		// H4 font size// 
		$wp_customize->add_setting( 
			'h4_font_size' , 
				array(
				'default' => __( '18','startkit' ),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h4_font_size', 
			array(
				'section'  => 'H4_typography',
				'settings' => 'h4_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 28,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		//h3 line height// 
		$wp_customize->add_setting( 
			'h4_line_height' , 
				array(
				'default' => '28',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h4_line_height', 
			array(
				'section'  => 'H4_typography',
				'settings' => 'h4_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 70,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		//H4 text transform
		
		$wp_customize->add_setting( 
			'h4_text_transform' , 
				array(
				'default' => 'lowercase',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

	$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
	'h4_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H4_typography',
			'settings'   	 => 'h4_text_transform',
			'choices'        => $font_transform,
		)) 
	);
	
	
	//H5 typography
		$wp_customize->add_section(
			'H5_typography' ,
				array(
				'title'      => __('H5','startkit'),
				'panel' => 'startkit_typography_setting',
				'priority'       => 3,
			) 
		);
		
		//H5 font weight
		
		$wp_customize->add_setting(
			'h5_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
		'h5_font_weight', array(
				'label' => __('Font Style','startkit'),
				'section' => 'H5_typography',
				'setting' => 'h5_font_weight',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			))
		);
		
		// H5 font size// 
		$wp_customize->add_setting( 
			'h5_font_size' , 
				array(
				'default' =>  __( '16','startkit' ),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h5_font_size', 
			array(
				'section'  => 'H5_typography',
				'settings' => 'h5_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 25,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		//h5 line height// 
		$wp_customize->add_setting( 
			'h5_line_height' , 
				array(
				'default' => '15',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h5_line_height', 
			array(
				'section'  => 'H5_typography',
				'settings' => 'h5_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 70,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		//H5 text transform
		
		$wp_customize->add_setting( 
			'h5_text_transform' , 
				array(
				'default' => 'lowercase',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

	$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
	'h5_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H5_typography',
			'settings'   	 => 'h5_text_transform',
			'choices'        => $font_transform,
		)) 
	);
	
	
	//H6 typography
		$wp_customize->add_section(
			'H6_typography' ,
				array(
				'title'      => __('H6','startkit'),
				'panel' => 'startkit_typography_setting',
				'priority'       => 3,
			) 
		);
		
		//H5 font weight
		
		$wp_customize->add_setting(
			'h6_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
		'h6_font_weight', array(
				'label' => __('Font Style','startkit'),
				'section' => 'H6_typography',
				'setting' => 'h6_font_weight',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			))
		);
		
		// H6 font size// 
		$wp_customize->add_setting( 
			'h6_font_size' , 
				array(
				'default' => __( '16','startkit' ),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h6_font_size', 
			array(
				'section'  => 'H6_typography',
				'settings' => 'h6_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 25,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		//h6 line height// 
		$wp_customize->add_setting( 
			'h6_line_height' , 
				array(
				'default' => '26',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'h6_line_height', 
			array(
				'section'  => 'H6_typography',
				'settings' => 'h6_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 70,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		//H5 text transform
		
		$wp_customize->add_setting( 
			'h6_text_transform' , 
				array(
				'default' => 'lowercase',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);

	$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
	'h6_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H6_typography',
			'settings'   	 => 'h6_text_transform',
			'choices'        => $font_transform,
		)) 
	);
	

// menu typography section
$wp_customize->add_section(
	'menu_typography' ,
		array(
		'title'      => __('Menus','startkit'),
		'panel' => 'startkit_typography_setting',
		'priority'       => 2,
   	) );
			//menu font weight
		
		$wp_customize->add_setting(
			'menu_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
				'menu_font_weight',
				array(
					'label' => __('Font Style','startkit'),
					'section' => 'menu_typography',
					'setting' => 'menu_font_weight',
					'choices'=>$font_weight,
					'description'=>__('','startkit'),
				))
			);
		
		// menu font size// 
		$wp_customize->add_setting( 
			'menu_font_size' , 
				array(
				'default' =>  __('15','startkit'),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'menu_font_size', 
			array(
				'section'  => 'menu_typography',
				'settings' => 'menu_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 20,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		//menu text transform
		
		$wp_customize->add_setting( 
			'menu_text_transform' , 
				array(
				'default' => 'normal',
				'capability'     => 'edit_theme_options',
			) 
		);

	$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
	'menu_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'menu_typography',
			'settings'   	 => 'menu_text_transform',
			'choices'        => $font_transform,
		)) 
	);
	
// Sections typography section
$wp_customize->add_section(
	'section_typography' ,
		array(
		'title'      => __('Sections','startkit'),
		'panel' => 'startkit_typography_setting',
		'priority'       => 2,
   	) );
	
			//section font weight
		
		$wp_customize->add_setting(
			'section_tit_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
				'section_tit_font_weight',
				array(
					'label' => __(' Title Font Style','startkit'),
					'section' => 'section_typography',
					'setting' => 'section_tit_font_weight',
					'choices'=>$font_weight,
					'description'=>__('','startkit'),
				))
			);
		
		// section title font size// 
		$wp_customize->add_setting( 
			'section_tit_font_size' , 
				array(
				'default' => '36',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'section_tit_font_size', 
			array(
				'section'  => 'section_typography',
				'settings' => 'section_tit_font_size',
				'label'    => __( 'Title Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 100,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
			//section font weight
		
		$wp_customize->add_setting(
			'section_des_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(new Startkit_Customizer_Select_Control($wp_customize,
				'section_des_font_weight',
				array(
					'label' => __('Description Font Style','startkit'),
					'section' => 'section_typography',
					'setting' => 'section_des_font_weight',
					'choices'=>$font_weight,
					'description'=>__('','startkit'),
				))
			);
		
		// section title font size// 
		$wp_customize->add_setting( 
			'section_desc_font_size' , 
				array(
				'default' => __( '16','startkit' ),
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new startkit_Customizer_Range_Control( $wp_customize, 'section_desc_font_size', 
			array(
				'section'  => 'section_typography',
				'settings' => 'section_desc_font_size',
				'label'    => __( 'Description Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 50,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
}
add_action( 'customize_register', 'startkit_typography_customizer' );


// header selective refresh
function startkit_home_typography_partials( $wp_customize ){
	// h1_font_size
	$wp_customize->selective_refresh->add_partial( 'h1_font_size', array(
		//'selector'            => '#header-top .header-social',
		'settings'            => 'h1_font_size',
		'render_callback'  => 'startkit_home_h1_typography_render_callback',
	
	) );
	
	// h1_font_weight
	$wp_customize->selective_refresh->add_partial( 'h1_font_weight', array(
		'settings'            => 'h1_font_weight',
		'render_callback'  => 'startkit_home_h1_font_weight_render_callback',
	
	) );
	
	// h1_line_height
	$wp_customize->selective_refresh->add_partial( 'h1_line_height', array(
		'settings'            => 'h1_line_height',
		'render_callback'  => 'startkit_home_h1_line_height_render_callback',
	
	) );
	
	// h1_text_transform
	$wp_customize->selective_refresh->add_partial( 'h1_text_transform', array(
		'settings'            => 'h1_text_transform',
		'render_callback'  => 'startkit_home_h1_text_transform_render_callback',
	
	) );
	
	// h2_font_size
	$wp_customize->selective_refresh->add_partial( 'h2_font_size', array(
		//'selector'            => '#header-top .header-social',
		'settings'            => 'h2_font_size',
		'render_callback'  => 'startkit_home_typography_render_callback',
	
	) );
	
	// h2_font_weight
	$wp_customize->selective_refresh->add_partial( 'h2_font_weight', array(
		'settings'            => 'h2_font_weight',
		'render_callback'  => 'startkit_home_h2_font_weight_render_callback',
	
	) );
	
	// h2_line_height
	$wp_customize->selective_refresh->add_partial( 'h2_line_height', array(
		'settings'            => 'h2_line_height',
		'render_callback'  => 'startkit_home_h2_line_height_render_callback',
	
	) );
	
	// h2_text_transform
	$wp_customize->selective_refresh->add_partial( 'h2_text_transform', array(
		'settings'            => 'h2_text_transform',
		'render_callback'  => 'startkit_home_h2_text_transform_render_callback',
	
	) );
	
	// h3_font_size
	$wp_customize->selective_refresh->add_partial( 'h3_font_size', array(
		//'selector'            => '#header-top .header-social',
		'settings'            => 'h3_font_size',
		'render_callback'  => 'startkit_home_h3_typography_render_callback',
	
	) );
	
	// h3_font_weight
	$wp_customize->selective_refresh->add_partial( 'h3_font_weight', array(
		'settings'            => 'h3_font_weight',
		'render_callback'  => 'startkit_home_h3_font_weight_render_callback',
	
	) );
	
	// h3_line_height
	$wp_customize->selective_refresh->add_partial( 'h3_line_height', array(
		'settings'            => 'h3_line_height',
		'render_callback'  => 'startkit_home_h3_line_height_render_callback',
	
	) );
	
	// h3_text_transform
	$wp_customize->selective_refresh->add_partial( 'h3_text_transform', array(
		'settings'            => 'h3_text_transform',
		'render_callback'  => 'startkit_home_h3_text_transform_render_callback',
	
	) );

	// h4_font_size
	$wp_customize->selective_refresh->add_partial( 'h4_font_size', array(
		//'selector'            => '#header-top .header-social',
		'settings'            => 'h4_font_size',
		'render_callback'  => 'startkit_home_h4_typography_render_callback',
	
	) );
	
	// h4_font_weight
	$wp_customize->selective_refresh->add_partial( 'h4_font_weight', array(
		'settings'            => 'h4_font_weight',
		'render_callback'  => 'startkit_home_h4_font_weight_render_callback',
	
	) );
	
	// h4_line_height
	$wp_customize->selective_refresh->add_partial( 'h4_line_height', array(
		'settings'            => 'h4_line_height',
		'render_callback'  => 'startkit_home_h4_line_height_render_callback',
	
	) );
	
	// h4_text_transform
	$wp_customize->selective_refresh->add_partial( 'h4_text_transform', array(
		'settings'            => 'h4_text_transform',
		'render_callback'  => 'startkit_home_h4_text_transform_render_callback',
	
	) );
	
	// h5_font_size
	$wp_customize->selective_refresh->add_partial( 'h5_font_size', array(
		'settings'            => 'h5_font_size',
		'render_callback'  => 'startkit_home_h5_typography_render_callback',
	) );
	
	// h5_font_weight
	$wp_customize->selective_refresh->add_partial( 'h5_font_weight', array(
		'settings'            => 'h5_font_weight',
		'render_callback'  => 'startkit_home_h5_font_weight_render_callback',
	
	) );
	
	// h5_line_height
	$wp_customize->selective_refresh->add_partial( 'h5_line_height', array(
		'settings'            => 'h5_line_height',
		'render_callback'  => 'startkit_home_h5_line_height_render_callback',
	
	) );
	
	// h5_text_transform
	$wp_customize->selective_refresh->add_partial( 'h5_text_transform', array(
		'settings'            => 'h5_text_transform',
		'render_callback'  => 'startkit_home_h5_text_transform_render_callback',
	
	) );
	
	// h6_font_size
	$wp_customize->selective_refresh->add_partial( 'h6_font_size', array(
		//'selector'            => '#header-top .header-social',
		'settings'            => 'h6_font_size',
		'render_callback'  => 'startkit_home_h6_typography_render_callback',
	
	) );
	
	// h6_font_weight
	$wp_customize->selective_refresh->add_partial( 'h6_font_weight', array(
		'settings'            => 'h6_font_weight',
		'render_callback'  => 'startkit_home_h6_font_weight_render_callback',
	
	) );
	
	// h6_line_height
	$wp_customize->selective_refresh->add_partial( 'h6_line_height', array(
		'settings'            => 'h6_line_height',
		'render_callback'  => 'startkit_home_h6_line_height_render_callback',
	
	) );
	
	// h6_text_transform
	$wp_customize->selective_refresh->add_partial( 'h6_text_transform', array(
		'settings'            => 'h6_text_transform',
		'render_callback'  => 'startkit_home_h6_text_transform_render_callback',
	
	) );
	
	// para_font_weight
	$wp_customize->selective_refresh->add_partial( 'para_font_weight', array(
		'settings'            => 'para_font_weight',
		'render_callback'  => 'startkit_home_para_font_weight_render_callback',
	
	) );
	
	// paragraph_font_size
	$wp_customize->selective_refresh->add_partial( 'paragraph_font_size', array(
		'settings'            => 'paragraph_font_size',
		'render_callback'  => 'startkit_home_paragraph_font_size_render_callback',
	
	) );
	
	// paragraph_line_height
	$wp_customize->selective_refresh->add_partial( 'paragraph_line_height', array(
		'settings'            => 'paragraph_line_height',
		'render_callback'  => 'startkit_home_paragraph_line_height_render_callback',
	
	) );
	
	// menu_font_weight
	$wp_customize->selective_refresh->add_partial( 'menu_font_weight', array(
		'settings'            => 'menu_font_weight',
		'render_callback'  => 'startkit_home_menu_font_weight_render_callback',
	
	) );
	
	// menu_font_size
	$wp_customize->selective_refresh->add_partial( 'menu_font_size', array(
		'settings'            => 'menu_font_size',
		//'selector'            => '.main-menu ul',
		'render_callback'  => 'startkit_home_menu_font_size_render_callback',
	
	) );
	
	// section_des_font_weight
	$wp_customize->selective_refresh->add_partial( 'section_des_font_weight', array(
		'settings'            => 'section_des_font_weight',
		'render_callback'  => 'startkit_home_section_des_font_weight_render_callback',
	
	) );
	
	// section_desc_font_size
	$wp_customize->selective_refresh->add_partial( 'section_desc_font_size', array(
		'settings'            => 'section_desc_font_size',
		'render_callback'  => 'startkit_home_section_desc_font_size_render_callback',
	
	) );
	// section_tit_font_weight
	$wp_customize->selective_refresh->add_partial( 'section_tit_font_weight', array(
		'settings'            => 'section_tit_font_weight',
		'render_callback'  => 'startkit_home_section_section_tit_font_weight_render_callback',
	
	) );
	
	// section_tit_font_size
	$wp_customize->selective_refresh->add_partial( 'section_tit_font_size', array(
		'settings'            => 'section_tit_font_size',
		'render_callback'  => 'startkit_home_section_section_tit_font_size_render_callback',
	
	) );
	// body_font_size
	$wp_customize->selective_refresh->add_partial( 'body_font_size', array(
		'settings'            => 'body_font_size',
		'render_callback'  => 'startkit_home_section_body_font_size_render_callback',
	
	) );
	
	// body_typography_font_weight
	$wp_customize->selective_refresh->add_partial( 'body_typography_font_weight', array(
		'settings'            => 'body_typography_font_weight',
		'render_callback'  => 'startkit_home_section_body_typography_font_weight_render_callback',
	
	) );
	// widget_font_weight
	$wp_customize->selective_refresh->add_partial( 'widget_font_weight', array(
		'settings'            => 'widget_font_weight',
		'render_callback'  => 'startkit_home_widget_font_weight_size_render_callback',
	
	) );
	
	// widget_font_size
	$wp_customize->selective_refresh->add_partial( 'widget_font_size', array(
		'settings'            => 'widget_font_size',
		'render_callback'  => 'startkit_home_widget_font_size_render_callback',
	
	) );
	
	
	}

add_action( 'customize_register', 'startkit_home_typography_partials' );
endif;
// h1_font_size
function startkit_home_h1_typography_render_callback() {
	return get_theme_mod( 'h1_font_size' );
}

// h1_font_weight 
function startkit_home_h1_font_weight_render_callback() {
	return get_theme_mod( 'h1_font_weight' );
}
// h1_line_height 
function startkit_home_h1_line_height_render_callback() {
	return get_theme_mod( 'h1_line_height' );
}
// h1_text_transform
function startkit_home_h1_text_transform_render_callback() {
	return get_theme_mod( 'h1_text_transform' );
}

// h2_font_size
function startkit_home_typography_render_callback() {
	return get_theme_mod( 'h2_font_size' );
}

// h2_font_weight 
function startkit_home_h2_font_weight_render_callback() {
	return get_theme_mod( 'h2_font_weight' );
}
// h2_line_height 
function startkit_home_h2_line_height_render_callback() {
	return get_theme_mod( 'h2_line_height' );
}
// h2_text_transform
function startkit_home_h2_text_transform_render_callback() {
	return get_theme_mod( 'h2_text_transform' );
}

// h3_font_size
function startkit_home_h3_typography_render_callback() {
	return get_theme_mod( 'h3_font_size' );
}

// h3_font_weight 
function startkit_home_h3_font_weight_render_callback() {
	return get_theme_mod( 'h3_font_weight' );
}
// h3_line_height 
function startkit_home_h3_line_height_render_callback() {
	return get_theme_mod( 'h3_line_height' );
}
// h3_text_transform
function startkit_home_h3_text_transform_render_callback() {
	return get_theme_mod( 'h3_text_transform' );
}

// h4_font_size
function startkit_home_h4_typography_render_callback() {
	return get_theme_mod( 'h4_font_size' );
}

// h4_font_weight 
function startkit_home_h4_font_weight_render_callback() {
	return get_theme_mod( 'h4_font_weight' );
}
// h3_line_height 
function startkit_home_h4_line_height_render_callback() {
	return get_theme_mod( 'h4_line_height' );
}
// h3_text_transform
function startkit_home_h4_text_transform_render_callback() {
	return get_theme_mod( 'h4_text_transform' );
}

// h5_font_size
function startkit_home_h5_typography_render_callback() {
	return get_theme_mod( 'h5_font_size' );
}

// h5_font_weight 
function startkit_home_h5_font_weight_render_callback() {
	return get_theme_mod( 'h5_font_weight' );
}
// h5_line_height 
function startkit_home_h5_line_height_render_callback() {
	return get_theme_mod( 'h5_line_height' );
}
// h5_text_transform
function startkit_home_h5_text_transform_render_callback() {
	return get_theme_mod( 'h5_text_transform' );
}

// h6_font_size
function startkit_home_h6_typography_render_callback() {
	return get_theme_mod( 'h6_font_size' );
}

// h6_font_weight 
function startkit_home_h6_font_weight_render_callback() {
	return get_theme_mod( 'h6_font_weight' );
}
// h6_line_height 
function startkit_home_h6_line_height_render_callback() {
	return get_theme_mod( 'h6_line_height' );
}
// h6_text_transform
function startkit_home_h6_text_transform_render_callback() {
	return get_theme_mod( 'h6_text_transform' );
}

// para_font_weight 
function startkit_home_para_font_weight_render_callback() {
	return get_theme_mod( 'para_font_weight' );
}
// paragraph_font_size 
function startkit_home_paragraph_font_size_render_callback() {
	return get_theme_mod( 'paragraph_font_size' );
}
// paragraph_line_height
function startkit_home_paragraph_line_height_render_callback() {
	return get_theme_mod( 'paragraph_line_height' );
}
// menu_font_weight 
function startkit_home_menu_font_weight_render_callback() {
	return get_theme_mod( 'menu_font_weight' );
}
// menu_font_size
function startkit_home_menu_font_size_render_callback() {
	return get_theme_mod( 'menu_font_size' );
}
// section_des_font_weight 
function startkit_home_section_des_font_weight_render_callback() {
	return get_theme_mod( 'section_des_font_weight' );
}
// section_desc_font_size
function startkit_home_section_desc_font_size_render_callback() {
	return get_theme_mod( 'section_desc_font_size' );
}
// section_tit_font_weight 
function startkit_home_section_section_tit_font_weight_render_callback() {
	return get_theme_mod( 'section_tit_font_weight' );
}
// section_tit_font_size
function startkit_home_section_section_tit_font_size_render_callback() {
	return get_theme_mod( 'section_tit_font_size' );
}
// body_font_size
function startkit_home_section_body_font_size_render_callback() {
	return get_theme_mod( 'body_font_size' );
}
// body_typography_font_weight
function startkit_home_section_body_typography_font_weight_render_callback() {
	return get_theme_mod( 'body_typography_font_weight' );
}
// widget_font_weight
function startkit_home_widget_font_weight_size_render_callback() {
	return get_theme_mod( 'widget_font_weight' );
}
// widget_font_size
function startkit_home_widget_font_size_render_callback() {
	return get_theme_mod( 'widget_font_size' );
}
?>