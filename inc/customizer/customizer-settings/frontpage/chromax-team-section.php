<?php
function chromax_team_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Team  Section
	=========================================*/
	$wp_customize->add_section(
		'team_options', array(
			'title' => esc_html__( 'Team Section', 'chromax-pro' ),
			'priority' => 22,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_team_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_team_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'team_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_team_ttl',
    	array(
	        'default'			=> __('Expert People','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_team_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'team_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_team_subttl',
    	array(
	        'default'			=> __('Our Dedicated Team Members','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_team_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'team_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_team_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_team_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'team_options',
		)
	);
	
	// Team 
		$wp_customize->add_setting( 'chromax_team_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_team_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_team_option', 
					array(
						'label'   => esc_html__('Team','chromax-pro'),
						'section' => 'team_options',
						'add_field_label'                   => esc_html__( 'Add New Team', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Team', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_subtitle_control' => true,
						'customizer_repeater_link_control' => true,
						'customizer_repeater_image_control' => true,
						'customizer_repeater_repeater_control' => true,
					) 
				) 
			);
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_team_text',
    	array(
	        'default'			=> __('Get Noticed Online with Stunning, High-Performance WordPress Themes','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_team_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'team_options',
			'type'           => 'textarea',
		)  
	);
	
	//  Button Label // 
	$wp_customize->add_setting(
    	'chromax_team_btn_lbl',
    	array(
	        'default'			=> __('Contact Now','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_team_btn_lbl',
		array(
		    'label'   => __('Button Label','chromax-pro'),
		    'section' => 'team_options',
			'type'           => 'text',
		)  
	);
	
	//  Button Link // 
	$wp_customize->add_setting(
    	'chromax_team_btn_url',
    	array(
	        'default'			=> '#',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_team_btn_url',
		array(
		    'label'   => __('Button Link','chromax-pro'),
		    'section' => 'team_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Team After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_team_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_team_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'team_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_team_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_team_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'team_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_team_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_team_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'team_options',
		)
	);
}
add_action( 'customize_register', 'chromax_team_customize_setting' );