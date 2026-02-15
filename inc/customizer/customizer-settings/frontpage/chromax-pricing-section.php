<?php
function chromax_pricing_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Pricing  Section
	=========================================*/
	$wp_customize->add_section(
		'pricing_options', array(
			'title' => esc_html__( 'Pricing Section', 'chromax-pro' ),
			'priority' => 16,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pricing_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pricing_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'pricing_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_pricing_ttl',
    	array(
	        'default'			=> __('Our Price plans','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pricing_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'pricing_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_pricing_subttl',
    	array(
	        'default'			=> __('Empowering Your Business with our Solutions.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pricing_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'pricing_options',
			'type'           => 'text',
		)  
	);
			
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pricing_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pricing_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'pricing_options',
		)
	);
	// Select Pricing Category
	$wp_customize->add_setting(
    'chromax_pricing_cat',
		array(
		'capability' => 'edit_theme_options',
		'priority' => 4,
		)
	);	
	$wp_customize->add_control( new Chromax_Pricing_Category_Control( $wp_customize, 
	'chromax_pricing_cat', 
		array(
		'label'   => __('Select category for Pricing','chromax-pro'),
		'section' => 'pricing_options',
		) 
	) );
	
	// Column
	$wp_customize->add_setting( 
		'chromax_pricing_column' , 
			array(
			'default' => '4',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_pricing_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'pricing_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' ),
			) 
		) 
	);
	
	
	// No. of Pricing Display
	if ( class_exists( 'Chromax_Customizer_Range_Control' ) ) {
		$wp_customize->add_setting(
			'chromax_pricing_num',
			array(
				'default' => '3',
				'capability'     	=> 'edit_theme_options',
				'sanitize_callback' => 'chromax_sanitize_range_value',
				'priority' => 8,
			)
		);
		$wp_customize->add_control( 
		new Chromax_Customizer_Range_Control( $wp_customize, 'chromax_pricing_num', 
			array(
				'label'      => __( 'Number of Pricing Display', 'chromax-pro' ),
				'section'  => 'pricing_options',
				 'media_query'   => false,
					'input_attr'    => array(
						'desktop' => array(
							'min'    => 1,
							'max'    => 100,
							'step'   => 1,
							'default_value' => 3,
						),
					),
			) ) 
		);
	}
	
	/*=========================================
	Pricing After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pricing_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pricing_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'pricing_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_pricing_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pricing_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'pricing_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_pricing_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pricing_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'pricing_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_pricing_customize_setting' );