<?php
function chromax_work_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Work  Section
	=========================================*/
	$wp_customize->add_section(
		'work_options', array(
			'title' => esc_html__( 'Work Section', 'chromax-pro' ),
			'priority' => 11,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_work_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_work_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'work_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_work_ttl',
    	array(
	        'default'			=> __('Work Process','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_work_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'work_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_work_subttl',
    	array(
	        'default'			=> __('See the value in <br> our It consulting <br> solutions','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_work_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'work_options',
			'type'           => 'textarea',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_work_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_work_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'work_options',
		)
	);
	
	// Work 
		$wp_customize->add_setting( 'chromax_work_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_work_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_work_option', 
					array(
						'label'   => esc_html__('Work','chromax-pro'),
						'section' => 'work_options',
						'add_field_label'                   => esc_html__( 'Add New Work', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Work', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_subtitle_control' => true,
						'customizer_repeater_subtitle2_control' => true,
						'customizer_repeater_text_control' => true,
						'customizer_repeater_link_control' => true
					) 
				) 
			);
	
	// Column
	$wp_customize->add_setting( 
		'chromax_work_column' , 
			array(
			'default' => '3',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_work_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'work_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' )
			) 
		) 
	);
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_work_text',
    	array(
	        'default'			=> __('There are many variations of passages of lorem free market to <br> available, but the majority have alteration in some form, by injected <br> humour, or randomised words.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_work_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'work_options',
			'type'           => 'textarea',
		)  
	);
	
	//  Button Label // 
	$wp_customize->add_setting(
    	'chromax_work_btn_lbl',
    	array(
	        'default'			=> __('Get Started','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_work_btn_lbl',
		array(
		    'label'   => __('Button Label','chromax-pro'),
		    'section' => 'work_options',
			'type'           => 'text',
		)  
	);
	
	//  Button Link // 
	$wp_customize->add_setting(
    	'chromax_work_btn_url',
    	array(
	        'default'			=> '#',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_work_btn_url',
		array(
		    'label'   => __('Button Link','chromax-pro'),
		    'section' => 'work_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Work After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_work_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_work_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'work_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_work_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_work_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'work_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_work_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_work_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'work_options',
		)
	);
}
add_action( 'customize_register', 'chromax_work_customize_setting' );