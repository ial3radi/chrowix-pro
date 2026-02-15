<?php
function chromax_map_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Map Section
	=========================================*/
	$wp_customize->add_section(
		'map_options', array(
			'title' => esc_html__( 'Map Section', 'chromax-pro' ),
			'priority' => 24,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	$wp_customize->add_setting(
		'chromax_map_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_map_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'map_options',
		)
	);
	
	$wp_customize->add_setting(
    	'chromax_map_link',
    	array(
	        'default'			=> 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d805184.6331292129!2d144.49266890254142!3d-37.97123689954809!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad646b5d2ba4df7%3A0x4045675218ccd90!2sMelbourne%20VIC%2C%20Australia!5e0!3m2!1sen!2s!4v1574408946759!5m2!1sen!2s',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_map_link',
		array(
		    'label'   => __('Map Link','chromax-pro'),
		    'section' => 'map_options',
			'type'           => 'textarea',
		)  
	);
	
	
	/*=========================================
	Map After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_map_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_map_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'map_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_map_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_map_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'map_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_map_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_map_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'map_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_map_customize_setting' );