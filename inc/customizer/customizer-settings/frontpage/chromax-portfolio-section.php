<?php
function chromax_portfolio_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Portfolio  Section
	=========================================*/
	$wp_customize->add_section(
		'portfolio_options', array(
			'title' => esc_html__( 'Portfolio Section', 'chromax-pro' ),
			'priority' => 5,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_portfolio_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_portfolio_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'portfolio_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_portfolio_ttl',
    	array(
	        'default'			=> __('Complete Projects','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_portfolio_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'portfolio_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_portfolio_subttl',
    	array(
	        'default'			=> __('Our Recently Completed Projects List','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_portfolio_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'portfolio_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_portfolio_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_portfolio_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'portfolio_options',
		)
	);
	// Select Portfolio Category
	$wp_customize->add_setting(
    'chromax_portfolio_cat',
		array(
		'capability' => 'edit_theme_options',
		'priority' => 4,
		)
	);	
	$wp_customize->add_control( new Chromax_Portfolio_Category_Control( $wp_customize, 
	'chromax_portfolio_cat', 
		array(
		'label'   => __('Select category for Portfolio','chromax-pro'),
		'section' => 'portfolio_options',
		) 
	) );
	
	// Column
	$wp_customize->add_setting( 
		'chromax_portfolio_column' , 
			array(
			'default' => '3',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_portfolio_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'portfolio_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'2' 	=> __( '2 Column', 'chromax-pro' ),
				'3' 	=> __( '3 Column', 'chromax-pro' ),
				'4' 	=> __( '4 Column', 'chromax-pro' ),
			) 
		) 
	);
	
	
	// No. of Portfolio Display
	if ( class_exists( 'Chromax_Customizer_Range_Control' ) ) {
		$wp_customize->add_setting(
			'chromax_portfolio_num',
			array(
				'default' => '9',
				'capability'     	=> 'edit_theme_options',
				'sanitize_callback' => 'chromax_sanitize_range_value',
				'priority' => 8,
			)
		);
		$wp_customize->add_control( 
		new Chromax_Customizer_Range_Control( $wp_customize, 'chromax_portfolio_num', 
			array(
				'label'      => __( 'Number of Portfolio Display', 'chromax-pro' ),
				'section'  => 'portfolio_options',
				 'media_query'   => false,
					'input_attr'    => array(
						'desktop' => array(
							'min'    => 1,
							'max'    => 100,
							'step'   => 1,
							'default_value' => 9,
						),
					),
			) ) 
		);
	}
	/*=========================================
	Portfolio After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_portfolio_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_portfolio_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'portfolio_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_portfolio_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_portfolio_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'portfolio_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_portfolio_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_portfolio_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'portfolio_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_portfolio_customize_setting' );