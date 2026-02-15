<?php
function chromax_location_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Location  Section
	=========================================*/
	$wp_customize->add_section(
		'location_options', array(
			'title' => esc_html__( 'Location Section', 'chromax-pro' ),
			'priority' => 24,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_location_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_location_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'location_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_location_ttl',
    	array(
	        'default'			=> __('Branches','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_location_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'location_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_location_subttl',
    	array(
	        'default'			=> __('Our Locations','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_location_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'location_options',
			'type'           => 'text',
		)  
	);
	
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_location_text',
    	array(
	        'default'			=> __('It is a long established fact that a reader will be distracted the readable content of a page when looking at layout the point.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_location_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'location_options',
			'type'           => 'textarea',
		)  
	);
	
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_location_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_location_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'location_options',
		)
	);
	
	// Location 
	$wp_customize->add_setting( 'chromax_location_option', 
		array(
		 'sanitize_callback' => 'chromax_repeater_sanitize',
		 'priority' => 5,
		  'default' => chromax_location_options_default()
		)
	);
	
	$wp_customize->add_control( 
		new Chromax_Repeater( $wp_customize, 
			'chromax_location_option', 
				array(
					'label'   => esc_html__('Location','chromax-pro'),
					'section' => 'location_options',
					'add_field_label'                   => esc_html__( 'Add New Location', 'chromax-pro' ),
					'item_name'                         => esc_html__( 'Location', 'chromax-pro' ),
					
					'customizer_repeater_icon_control' => true,
					'customizer_repeater_image_control' => true,
					'customizer_repeater_title_control' => true,
					'customizer_repeater_subtitle_control' => true,
					'customizer_repeater_subtitle2_control' => true,
					'customizer_repeater_subtitle3_control' => true,
					'customizer_repeater_subtitle4_control' => true,
					'customizer_repeater_link_control' => true
				) 
			) 
		);
	
	// Column
	$wp_customize->add_setting( 
		'chromax_location_column' , 
			array(
			'default' => '4',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 5,
		) 
	);

	$wp_customize->add_control(
	'chromax_location_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'location_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'12'   => __( '1 Column', 'chromax-pro' ),
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' )
			) 
		) 
	);
	
	/*=========================================
	Location After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_location_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_location_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'location_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_location_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_location_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'location_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_location_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_location_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'location_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_location_customize_setting' );