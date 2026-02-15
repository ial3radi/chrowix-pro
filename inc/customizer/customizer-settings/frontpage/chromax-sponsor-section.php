<?php
function chromax_sponsor_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Sponsor  Section
	=========================================*/
	$wp_customize->add_section(
		'sponsor_options', array(
			'title' => esc_html__( 'Sponsor Section', 'chromax-pro' ),
			'priority' => 7,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_sponsor_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_sponsor_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'sponsor_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_sponsor_ttl',
    	array(
	        'default'			=> __('Used by 20M+ users around the world','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_sponsor_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'sponsor_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_sponsor_subttl',
    	array(
	        'default'			=> __("We're happy to work with <br> largest brands",'chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_sponsor_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'sponsor_options',
			'type'           => 'textarea',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_sponsor_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_sponsor_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'sponsor_options',
		)
	);
	
	// Sponsor 
		$wp_customize->add_setting( 'chromax_sponsor_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_sponsor_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_sponsor_option', 
					array(
						'label'   => esc_html__('Sponsor','chromax-pro'),
						'section' => 'sponsor_options',
						'add_field_label'                   => esc_html__( 'Add New Sponsor', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Sponsor', 'chromax-pro' ),
						
						'customizer_repeater_link_control' => true,
						'customizer_repeater_image_control' => true,
					) 
				) 
			);
			
	// Column
	$wp_customize->add_setting( 
		'chromax_sponsor_column' , 
			array(
			'default' => '3',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_sponsor_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'sponsor_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' )
			) 
		) 
	);
	
	/*=========================================
	Sponsor After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_sponsor_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_sponsor_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'sponsor_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_sponsor_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_sponsor_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'sponsor_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_sponsor_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_sponsor_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'sponsor_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_sponsor_customize_setting' );