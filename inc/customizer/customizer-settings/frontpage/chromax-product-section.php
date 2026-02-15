<?php
function chromax_product_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Product  Section
	=========================================*/
	$wp_customize->add_section(
		'product_options', array(
			'title' => esc_html__( 'Product Section', 'chromax-pro' ),
			'priority' => 18,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_product_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_product_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'product_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_product_ttl',
    	array(
	        'default'			=> __('Our Products','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_product_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'product_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_product_subttl',
    	array(
	        'default'			=> __('Latest Products from the Shop','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_product_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'product_options',
			'type'           => 'text',
		)  
	);
	
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_product_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_product_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'product_options',
		)
	);
	// Select Product Category
	$wp_customize->add_setting(
    'chromax_product_cat',
		array(
		'capability' => 'edit_theme_options',
		'priority' => 4,
		)
	);	
	$wp_customize->add_control( new Chromax_Product_Category_Control( $wp_customize, 
	'chromax_product_cat', 
		array(
		'label'   => __('Select category for Product','chromax-pro'),
		'section' => 'product_options',
		) 
	) );
	
	// Column
	$wp_customize->add_setting( 
		'chromax_product_column' , 
			array(
			'default' => '4',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_product_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'product_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'2' 	=> __( '2 Column', 'chromax-pro' ),
				'3' 	=> __( '3 Column', 'chromax-pro' ),
				'4' 	=> __( '4 Column', 'chromax-pro' ),
			) 
		) 
	);
	
	// No. of Product Display
	if ( class_exists( 'Chromax_Customizer_Range_Control' ) ) {
		$wp_customize->add_setting(
			'chromax_product_num',
			array(
				'default' => '8',
				'capability'     	=> 'edit_theme_options',
				'sanitize_callback' => 'chromax_sanitize_range_value',
				'priority' => 8,
			)
		);
		$wp_customize->add_control( 
		new Chromax_Customizer_Range_Control( $wp_customize, 'chromax_product_num', 
			array(
				'label'      => __( 'Number of Product Display', 'chromax-pro' ),
				'section'  => 'product_options',
				 'media_query'   => false,
					'input_attr'    => array(
						'desktop' => array(
							'min'    => 1,
							'max'    => 100,
							'step'   => 1,
							'default_value' => 8,
						),
					),
			) ) 
		);
	}
	/*=========================================
	Product After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_product_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_product_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'product_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_product_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_product_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'product_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_product_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_product_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'product_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_product_customize_setting' );