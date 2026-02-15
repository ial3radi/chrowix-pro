<?php
function chromax_gallery_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Gallery  Section
	=========================================*/
	$wp_customize->add_section(
		'gallery_options', array(
			'title' => esc_html__( 'Gallery Section', 'chromax-pro' ),
			'priority' => 14,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_gallery_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_gallery_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'gallery_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_gallery_ttl',
    	array(
	        'default'			=> __('Our Gallery','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_gallery_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'gallery_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_gallery_subttl',
    	array(
	        'default'			=> __('Our Recent Project Gallery','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_gallery_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'gallery_options',
			'type'           => 'text',
		)  
	);
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_gallery_text',
    	array(
	        'default'			=> __('It is a long established fact that a reader will be distracted the readable content of a page when looking at layout the point.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_gallery_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'gallery_options',
			'type'           => 'textarea',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_gallery_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_gallery_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'gallery_options',
		)
	);
	
	$wp_customize->add_setting(
		'chromax_gallery_content_option'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_gallery_content_option',
		array(
			'type' => 'hidden',
			'label' => __('Add Gallery in Gallery Widget Area','chromax-pro'),
			'section' => 'gallery_options',
		)
	);	
	
	/*=========================================
	Gallery After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_gallery_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_gallery_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'gallery_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_gallery_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_gallery_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'gallery_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_gallery_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_gallery_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'gallery_options',
		)
	);
}
add_action( 'customize_register', 'chromax_gallery_customize_setting' );