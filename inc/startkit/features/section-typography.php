<?php function startkit_typography_customizer( $wp_customize ) {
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
	$wp_customize->add_setting( 
		'hide_show_typography' , 
			array(
			'default' => __('0','startkit'),
			'capability' => 'edit_theme_options',
		) 
	);
	
	$wp_customize->add_control( new Customizer_Toggle_Control( $wp_customize, 
	'hide_show_typography', 
		array(
			'label'	      => esc_html__( 'Enable Typography', 'startkit' ),
			'section'     => 'typography_setting',
			'settings'    => 'hide_show_typography',
			'type'        => 'ios', // light, ios, flat
		) 
	));
	
$font_size = array();
for($i=9; $i<=100; $i++)
{			
	$font_size[$i] = $i;
}

$font_family = array('Dosis'=>'Dosis','Raleway'=>'Raleway','Arial, sans-serif'=>'Arial','Georgia, serif'=>'Georgia','Times New Roman, serif'=>'Times New Roman','Tahoma, Geneva, Verdana, sans-serif'=>'Tahoma','Palatino, Palatino Linotype, serif'=>'Palatino','Helvetica Neue, Helvetica, sans-serif'=>'Helvetica*','Calibri, Candara, Segoe, Optima, sans-serif'=>'Calibri*','Myriad Pro, Myriad, sans-serif'=>'Myriad Pro*','Lucida Grande, Lucida Sans Unicode, Lucida Sans, sans-serif'=>'Lucida','Arial Black, sans-serif'=>'Arial Black','Gill Sans, Gill Sans MT, Calibri, sans-serif'=>'Gill Sans*','Geneva, Tahoma, Verdana, sans-serif'=>'Geneva*','Impact, Charcoal, sans-serif'=>'Impact','Courier, Courier New, monospace'=>'Courier','Abel'=>'Abel','Abril Fatface'=>'Abril Fatface','Aclonica'=>'Aclonica','Actor'=>'Actor','Adamina'=>'Adamina','Aldrich'=>'Aldrich','Alice'=>'Alice','Alike'=>'Alike','Alike Angular'=>'Alike Angular','Allan'=>'Allan','Allerta'=>'Allerta','Allerta Stencil'=>'Allerta Stencil','Amaranth'=>'Amaranth','Amatic SC'=>'Amatic SC','Andada'=>'Andada','Andika'=>'Andika','Annie Use Your Telescope'=>'Annie Use Your Telescope','Anonymous Pro'=>'Anonymous Pro','Antic'=>'Antic','Anton'=>'Anton','Architects Daughter'=>'Architects Daughter','Arimo'=>'Arimo','Artifika'=>'Artifika','Arvo'=>'Arvo','Asset'=>'Asset','Astloch'=>'Astloch','Atomic Age'=>'Atomic Age','Aubrey'=>'Aubrey','Bangers'=>'Bangers','Bentham'=>'Bentham','Bevan'=>'Bevan','Bigshot One'=>'Bigshot One','Black Ops One'=>'Black Ops One','Bowlby One'=>'Bowlby One','Bowlby One SC'=>'Bowlby One SC','Brawler'=>'Brawler','Butcherman Caps'=>'Butcherman Caps','Cabin'=>'Cabin','Cabin Sketch'=>'Cabin Sketch','Cabin Sketch'=>'Cabin Sketch','Calligraffitti'=>'Calligraffitti','Candal'=>'Candal','Cantarell'=>'Cantarell','Cardo'=>'Cardo','Carme'=>'Carme','Carter One'=>'Carter One','Caudex'=>'Caudex','Cedarville Cursive'=>'Cedarville Cursive','Changa One'=>'Changa One','Cherry Cream Soda'=>'Cherry Cream Soda','Chewy'=>'Chewy','Chivo'=>'Chivo','Coda'=>'Coda','Comfortaa'=>'Comfortaa','Coming Soon'=>'Coming Soon','Contrail One'=>'Contrail One','Copse'=>'Copse','Corben'=>'Corben','Corben'=>'Corben','Cousine'=>'Cousine','Coustard'=>'Coustard','Covered By Your Grace'=>'Covered By Your Grace','Crafty Girls'=>'Crafty Girls','Creepster Caps'=>'Creepster Caps','Crimson Text'=>'Crimson Text','Crushed'=>'Crushed','Cuprum'=>'Cuprum','Damion'=>'Damion','Dancing Script'=>'Dancing Script','Dawning of a New Day'=>'Dawning of a New Day','Days One'=>'Days One','Delius'=>'Delius','Delius Swash Caps'=>'Delius Swash Caps','Delius Unicase'=>'Delius Unicase','Didact Gothic'=>'Didact Gothic','Dorsa'=>'Dorsa','Droid Sans'=>'Droid Sans','Droid Sans Mono'=>'Droid Sans Mono','Droid Serif'=>'Droid Serif','EB Garamond'=>'EB Garamond','Eater Caps'=>'Eater Caps','Expletus Sans'=>'Expletus Sans','Fanwood Text'=>'Fanwood Text','Federant'=>'Federant','Federo'=>'Federo','Roboto' => 'Roboto','Fontdiner Swanky'=>'Fontdiner Swanky','Forum'=>'Forum','Francois One'=>'Francois One','Gentium Book Basic'=>'Gentium Book Basic','Geo'=>'Geo','Geostar'=>'Geostar','Geostar Fill'=>'Geostar Fill','Give You Glory'=>'Give You Glory','Gloria Hallelujah'=>'Gloria Hallelujah','Goblin One'=>'Goblin One','Gochi Hand'=>'Gochi Hand','Goudy Bookletter 1911'=>'Goudy Bookletter 1911','Gravitas One'=>'Gravitas One','Gruppo'=>'Gruppo','Hammersmith One'=>'Hammersmith One','Holtwood One SC'=>'Holtwood One SC','Homemade Apple'=>'Homemade Apple','IM Fell DW Pica'=>'IM Fell DW Pica','IM Fell English'=>'IM Fell English','IM Fell English SC'=>'IM Fell English SC','Inconsolata'=>'Inconsolata','Indie Flower'=>'Indie Flower','Irish Grover'=>'Irish Grover','Irish Growler'=>'Irish Growler','Istok Web'=>'Istok Web','Jockey One'=>'Jockey One','Josefin Sans'=>'Josefin Sans','Josefin Slab'=>'Josefin Slab','Judson'=>'Judson','Julee'=>'Julee','Jura'=>'Jura','Just Another Hand'=>'Just Another Hand','Just Me Again Down Here'=>'Just Me Again Down Here','Kameron'=>'Kameron','Kelly Slab'=>'Kelly Slab','Kenia'=>'Kenia','Kranky'=>'Kranky','Kreon'=>'Kreon','Kristi'=>'Kristi','La Belle Aurore'=>'La Belle Aurore','Lato'=>'Lato','League Script'=>'League Script','Leckerli One'=>'Leckerli One','Lekton'=>'Lekton','Limelight'=>'Limelight','Linden Hill'=>'Linden Hill','Lobster'=>'Lobster','Lobster Two'=>'Lobster Two','Lora'=>'Lora','Love Ya Like A Sister'=>'Love Ya Like A Sister','Loved by the King'=>'Loved by the King','Luckiest Guy'=>'LuckiestGuy','Maiden Orange'=>'Maiden Orange');


$font_transform = array('lowercase'=>'Lowercase','uppercase'=>'Uppercase','normal'=>'Normal');
//$font_style = array('normal'=>'Normal','italic'=>'Italic');
$font_weight = array('normal'=>'normal', 'italic'=>'Italic','oblique'=>'oblique');	
// General typography section
$wp_customize->add_section(
	'Body_typography' ,
		array(
		'title'      => __('Body','startkit'),
		'panel' => 'startkit_typography_setting',
		'priority'       => 2,
   	) );


		//base font family
		
		$wp_customize->add_setting( 
			'base_font_family' , 
				array(
				'default' => 'Dosis',
				'capability'     => 'edit_theme_options',
			) 
		);

	$wp_customize->add_control(
	'base_font_family' , 
		array(
			'label'          => __( 'Base Font Family', 'startkit' ),
			'section'        => 'Body_typography',
			'settings'   	 => 'base_font_family',
			'type'           => 'select',
			'choices'        => $font_family,
		) 
	);
		
		//Secondary font family
		
		$wp_customize->add_setting(
			'secondary_typography_fontfamily',
			array(
				'default'           =>  'Dosis',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control('secondary_typography_fontfamily', array(
				'label' => __('Secondary Font Family','spicepress'),
				'section' => 'Body_typography',
				'setting' => 'secondary_typography_fontfamily',
				'type'    =>  'select',
				'choices'=>$font_family,
				'description'=>__('','startkit'),
			)
		);
		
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
		$wp_customize->add_control('body_typography_font_weight', array(
				'label' => __('Secondary Font Family','spicepress'),
				'section' => 'Body_typography',
				'setting' => 'body_typography_font_weight',
				'type'    =>  'select',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			)
		);
		// Body font size// 
		$wp_customize->add_setting( 
			'body_font_size' , 
				array(
				'default' => '15',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'body_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'Body_typography',
				'settings' => 'body_font_size',
				'label'    => __( 'Font Size','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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
		$wp_customize->add_control('para_font_weight', array(
				'label' => __('Font Weight','startkit'),
				'section' => 'paragraph_typography',
				'setting' => 'para_font_weight',
				'type'    =>  'select',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			)
		);
		
		// paragraph font size// 
		$wp_customize->add_setting( 
			'paragraph_font_size' , 
				array(
				'default' => '15',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'paragraph_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'paragraph_typography',
				'settings' => 'paragraph_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		// paragraph line height// 
		$wp_customize->add_setting( 
			'paragraph_line_height' , 
				array(
				'default' => '26',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'paragraph_line_height', 
			array(
				'type'     => 'range-value',
				'section'  => 'paragraph_typography',
				'settings' => 'paragraph_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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
		$wp_customize->add_control('h1_font_weight', array(
				'label' => __('Font Weight','startkit'),
				'section' => 'H1_typography',
				'setting' => 'h1_font_weight',
				'type'    =>  'select',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			)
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
		new Customizer_Range_Value_Control( $wp_customize, 'h1_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'H1_typography',
				'settings' => 'h1_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		// paragraph line height// 
		$wp_customize->add_setting( 
			'h1_line_height' , 
				array(
				'default' => '50',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'h1_line_height', 
			array(
				'type'     => 'range-value',
				'section'  => 'H1_typography',
				'settings' => 'h1_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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

	$wp_customize->add_control(
	'h1_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H1_typography',
			'settings'   	 => 'h1_text_transform',
			'type'           => 'select',
			'choices'        => $font_transform,
		) 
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
		$wp_customize->add_control('h2_font_weight', array(
				'label' => __('Font Weight','startkit'),
				'section' => 'H2_typography',
				'setting' => 'h2_font_weight',
				'type'    =>  'select',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			)
		);
		
		// H2 font size// 
		$wp_customize->add_setting( 
			'h2_font_size' , 
				array(
				'default' => '36',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'h2_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'H2_typography',
				'settings' => 'h2_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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
		new Customizer_Range_Value_Control( $wp_customize, 'h2_line_height', 
			array(
				'type'     => 'range-value',
				'section'  => 'H2_typography',
				'settings' => 'h2_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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

	$wp_customize->add_control(
	'h2_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H2_typography',
			'settings'   	 => 'h2_text_transform',
			'type'           => 'select',
			'choices'        => $font_transform,
		) 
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
		$wp_customize->add_control('h3_font_weight', array(
				'label' => __('Font Weight','startkit'),
				'section' => 'H3_typography',
				'setting' => 'h3_font_weight',
				'type'    =>  'select',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			)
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
		new Customizer_Range_Value_Control( $wp_customize, 'h3_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'H3_typography',
				'settings' => 'h3_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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
		new Customizer_Range_Value_Control( $wp_customize, 'h3_line_height', 
			array(
				'type'     => 'range-value',
				'section'  => 'H3_typography',
				'settings' => 'h3_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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

	$wp_customize->add_control(
	'h3_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H3_typography',
			'settings'   	 => 'h3_text_transform',
			'type'           => 'select',
			'choices'        => $font_transform,
		) 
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
		$wp_customize->add_control('h4_font_weight', array(
				'label' => __('Font Weight','startkit'),
				'section' => 'H4_typography',
				'setting' => 'h4_font_weight',
				'type'    =>  'select',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			)
		);
		
		// H4 font size// 
		$wp_customize->add_setting( 
			'h4_font_size' , 
				array(
				'default' => '18',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'h4_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'H4_typography',
				'settings' => 'h4_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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
		new Customizer_Range_Value_Control( $wp_customize, 'h4_line_height', 
			array(
				'type'     => 'range-value',
				'section'  => 'H4_typography',
				'settings' => 'h4_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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

	$wp_customize->add_control(
	'h4_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H4_typography',
			'settings'   	 => 'h4_text_transform',
			'type'           => 'select',
			'choices'        => $font_transform,
		) 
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
		$wp_customize->add_control('h5_font_weight', array(
				'label' => __('Font Weight','startkit'),
				'section' => 'H5_typography',
				'setting' => 'h5_font_weight',
				'type'    =>  'select',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			)
		);
		
		// H5 font size// 
		$wp_customize->add_setting( 
			'h5_font_size' , 
				array(
				'default' => '16',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'h5_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'H5_typography',
				'settings' => 'h5_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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
		new Customizer_Range_Value_Control( $wp_customize, 'h5_line_height', 
			array(
				'type'     => 'range-value',
				'section'  => 'H5_typography',
				'settings' => 'h5_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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

	$wp_customize->add_control(
	'h5_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H5_typography',
			'settings'   	 => 'h5_text_transform',
			'type'           => 'select',
			'choices'        => $font_transform,
		) 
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
		$wp_customize->add_control('h6_font_weight', array(
				'label' => __('Font Weight','startkit'),
				'section' => 'H6_typography',
				'setting' => 'h6_font_weight',
				'type'    =>  'select',
				'choices'=>$font_weight,
				'description'=>__('','startkit'),
			)
		);
		
		// H6 font size// 
		$wp_customize->add_setting( 
			'h6_font_size' , 
				array(
				'default' => '16',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'h6_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'H6_typography',
				'settings' => 'h6_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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
		new Customizer_Range_Value_Control( $wp_customize, 'h6_line_height', 
			array(
				'type'     => 'range-value',
				'section'  => 'H6_typography',
				'settings' => 'h6_line_height',
				'label'    => __( 'Line Height(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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

	$wp_customize->add_control(
	'h6_text_transform' , 
		array(
			'label'          => __( 'Text Transform', 'startkit' ),
			'section'        => 'H6_typography',
			'settings'   	 => 'h6_text_transform',
			'type'           => 'select',
			'choices'        => $font_transform,
		) 
	);
	

// menu typography section
$wp_customize->add_section(
	'menu_typography' ,
		array(
		'title'      => __('Menus','startkit'),
		'panel' => 'startkit_typography_setting',
		'priority'       => 2,
   	) );


		//menu font family
		
		$wp_customize->add_setting( 
			'menu_font_family' , 
				array(
				'default' => 'Dosis',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);	
		
		$wp_customize->add_control(
			'menu_font_family' , 
				array(
					'label'          => __( 'Font Family', 'startkit' ),
					'section'        => 'menu_typography',
					'settings'   	 => 'menu_font_family',
					'type'           => 'select',
					'choices'        => $font_family,
				) 
			);
			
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
		$wp_customize->add_control(
				'menu_font_weight',
				array(
					'label' => __('Font Weight','startkit'),
					'section' => 'menu_typography',
					'setting' => 'menu_font_weight',
					'type'    =>  'select',
					'choices'=>$font_weight,
					'description'=>__('','startkit'),
				)
			);
		
		// menu font size// 
		$wp_customize->add_setting( 
			'menu_font_size' , 
				array(
				'default' => '15',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'menu_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'menu_typography',
				'settings' => 'menu_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
// Sections typography section
$wp_customize->add_section(
	'section_typography' ,
		array(
		'title'      => __('Sections','startkit'),
		'panel' => 'startkit_typography_setting',
		'priority'       => 2,
   	) );
	
	
	//section title label
		
	$wp_customize->add_setting( 
		'sample_simple_notice',
				array(
					'default' => '',
					'transport' => 'postMessage',
					'sanitize_callback' => 'skyrocket_text_sanitization'
					
			)
		);
		// $wp_customize->add_control( 
				// new startkit_Simple_Notice_Custom_control( $wp_customize,
				// 'sample_simple_notice',
				// array(
					// 'label' => __( 'Section Titles Typography' ),
					// 'description' => __('' ),
					// 'section' => 'section_typography'
				// )
			// ) );


		//section font family
		
		$wp_customize->add_setting( 
			'section_tit_font_family' , 
				array(
				'default' => 'Dosis',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);	
		
		$wp_customize->add_control(
			'section_tit_font_family' , 
				array(
					'label'          => __( 'Title Font Family', 'startkit' ),
					'section'        => 'section_typography',
					'settings'   	 => 'section_tit_font_family',
					'type'           => 'select',
					'choices'        => $font_family,
				) 
			);
			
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
		$wp_customize->add_control(
				'section_tit_font_weight',
				array(
					'label' => __(' Title Font Weight','startkit'),
					'section' => 'section_typography',
					'setting' => 'section_tit_font_weight',
					'type'    =>  'select',
					'choices'=>$font_weight,
					'description'=>__('','startkit'),
				)
			);
		
		// section title font size// 
		$wp_customize->add_setting( 
			'section_tit_font_size' , 
				array(
				'default' => '15',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'section_tit_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'section_typography',
				'settings' => 'section_tit_font_size',
				'label'    => __( 'Title Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);

		// section description label
		
		//section title label
		
	// $wp_customize->add_setting( 
		// 'section_desc_notice',
				// array(
					// 'default' => '',
					// 'transport' => 'postMessage',
					// 'sanitize_callback' => 'startkit_text_sanitization'
			// )
		// );
		// $wp_customize->add_control( 
				// new startkit_Simple_Notice_Custom_control( $wp_customize,
				// 'section_desc_notice',
				// array(
					// 'label' => __( 'Section Description Typography' ),
					// 'description' => __('' ),
					// 'section' => 'section_typography'
				// )
			// ) );
			
			


		//section font family
		
		$wp_customize->add_setting( 
			'section_des_font_family' , 
				array(
				'default' => 'Roboto',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);	
		
		$wp_customize->add_control(
			'section_des_font_family' , 
				array(
					'label'          => __( 'Description Font Family', 'startkit' ),
					'section'        => 'section_typography',
					'settings'   	 => 'section_des_font_family',
					'type'           => 'select',
					'choices'        => $font_family,
				) 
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
		$wp_customize->add_control(
				'section_des_font_weight',
				array(
					'label' => __('Description Font Weight','startkit'),
					'section' => 'section_typography',
					'setting' => 'section_des_font_weight',
					'type'    =>  'select',
					'choices'=>$font_weight,
					'description'=>__('','startkit'),
				)
			);
		
		// section title font size// 
		$wp_customize->add_setting( 
			'section_desc_font_size' , 
				array(
				'default' => '15',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'section_desc_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'section_typography',
				'settings' => 'section_desc_font_size',
				'label'    => __( 'Description Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
					'step'   => 1,
					//'suffix' => 'px', //optional suffix
				),
			) ) 
		);
		
		// widget typography section
$wp_customize->add_section(
	'widget_typography' ,
		array(
		'title'      => __('widget','startkit'),
		'panel' => 'startkit_typography_setting',
		'priority'       => 2,
   	) );

	
	//widget font family
		
		$wp_customize->add_setting( 
			'widget_font_family' , 
				array(
				'default' => 'Dosis',
				'capability'     => 'edit_theme_options',
				'transport'         => $selective_refresh,
			) 
		);	
		
		$wp_customize->add_control(
			'widget_font_family' , 
				array(
					'label'          => __( 'Font Family', 'startkit' ),
					'section'        => 'widget_typography',
					'settings'   	 => 'widget_font_family',
					'type'           => 'select',
					'choices'        => $font_family,
				) 
			);
			
			//section font weight
		
		$wp_customize->add_setting(
			'widget_font_weight',
			array(
				'default'           =>  'normal',
				'capability'        =>  'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
			)	
		);
		$wp_customize->add_control(
				'widget_font_weight',
				array(
					'label' => __('Font Weight','startkit'),
					'section' => 'widget_typography',
					'setting' => 'widget_font_weight',
					'type'    =>  'select',
					'choices'=>$font_weight,
					'description'=>__('','startkit'),
				)
			);
		
		$wp_customize->add_setting( 
		// widget font size// 
			'widget_font_size' , 
				array(
				'default' => __('16','startkit'),
				'capability'     => 'edit_theme_options',
				'sanitize_callback' =>  'sanitize_text_field',
				'transport'         => $selective_refresh,
				
			) 
		);

		$wp_customize->add_control( 
		new Customizer_Range_Value_Control( $wp_customize, 'widget_font_size', 
			array(
				'type'     => 'range-value',
				'section'  => 'widget_typography',
				'settings' => 'widget_font_size',
				'label'    => __( 'Font Size(px)','startkit' ),
				'input_attrs' => array(
					'min'    => 1,
					'max'    => 500,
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
	
	// menu_font_family
	$wp_customize->selective_refresh->add_partial( 'menu_font_family', array(
		'settings'            => 'menu_font_family',
		'render_callback'  => 'startkit_home_menu_font_family_render_callback',
	
	) );
	
	// menu_font_weight
	$wp_customize->selective_refresh->add_partial( 'menu_font_weight', array(
		'settings'            => 'menu_font_weight',
		'render_callback'  => 'startkit_home_menu_font_weight_render_callback',
	
	) );
	
	// menu_font_size
	$wp_customize->selective_refresh->add_partial( 'menu_font_size', array(
		'settings'            => 'menu_font_size',
		'render_callback'  => 'startkit_home_menu_font_size_render_callback',
	
	) );
	
	// section_des_font_family
	$wp_customize->selective_refresh->add_partial( 'section_des_font_family', array(
		'settings'            => 'section_des_font_family',
		'render_callback'  => 'startkit_home_section_des_font_family_render_callback',
	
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
	
	// section_tit_font_family
	$wp_customize->selective_refresh->add_partial( 'section_tit_font_family', array(
		'settings'            => 'section_tit_font_family',
		'render_callback'  => 'startkit_home_section_section_tit_font_family_render_callback',
	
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
	
	// base_font_family
	$wp_customize->selective_refresh->add_partial( 'base_font_family', array(
		'settings'            => 'base_font_family',
		'render_callback'  => 'startkit_home_section_base_font_family_render_callback',
	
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
	
	// widget_font_family
	$wp_customize->selective_refresh->add_partial( 'widget_font_family', array(
		'settings'            => 'widget_font_family',
		'render_callback'  => 'startkit_home_widget_font_family_render_callback',
	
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

// menu_font_family 
function startkit_home_menu_font_family_render_callback() {
	return get_theme_mod( 'menu_font_family' );
}
// menu_font_weight 
function startkit_home_menu_font_weight_render_callback() {
	return get_theme_mod( 'menu_font_weight' );
}
// menu_font_size
function startkit_home_menu_font_size_render_callback() {
	return get_theme_mod( 'menu_font_size' );
}

// section_des_font_family 
function startkit_home_section_des_font_family_render_callback() {
	return get_theme_mod( 'section_des_font_family' );
}
// section_des_font_weight 
function startkit_home_section_des_font_weight_render_callback() {
	return get_theme_mod( 'section_des_font_weight' );
}
// section_desc_font_size
function startkit_home_section_desc_font_size_render_callback() {
	return get_theme_mod( 'section_desc_font_size' );
}

// section_tit_font_family 
function startkit_home_section_section_tit_font_family_render_callback() {
	return get_theme_mod( 'section_tit_font_family' );
}
// section_tit_font_weight 
function startkit_home_section_section_tit_font_weight_render_callback() {
	return get_theme_mod( 'section_tit_font_weight' );
}
// section_tit_font_size
function startkit_home_section_section_tit_font_size_render_callback() {
	return get_theme_mod( 'section_tit_font_size' );
}

// base_font_family 
function startkit_home_section_base_font_family_render_callback() {
	return get_theme_mod( 'base_font_family' );
}
// body_font_size
function startkit_home_section_body_font_size_render_callback() {
	return get_theme_mod( 'body_font_size' );
}
// body_typography_font_weight
function startkit_home_section_body_typography_font_weight_render_callback() {
	return get_theme_mod( 'body_typography_font_weight' );
}

// widget_font_family 
function startkit_home_widget_font_family_render_callback() {
	return get_theme_mod( 'widget_font_family' );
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