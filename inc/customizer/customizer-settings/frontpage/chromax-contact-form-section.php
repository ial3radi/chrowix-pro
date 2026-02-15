<?php
function chromax_contact_form_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Contact  From Section
	=========================================*/
	$wp_customize->add_section(
		'contact_form_options', array(
			'title' => esc_html__( 'Contact Form Section', 'chromax-pro' ),
			'priority' => 23,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Contact Form 
	=========================================*/
	$wp_customize->add_setting(
		'chromax_contact_form_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_contact_form_options',
		array(
			'type' => 'hidden',
			'label' => __('Contact Form','chromax-pro'),
			'section' => 'contact_form_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting( 
		'chromax_hs_contact_form' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 4,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_hs_contact_form', 
		array(
			'label'	      => esc_html__( 'Hide/Show ?', 'chromax-pro' ),
			'section'     => 'contact_form_options',
			'type'        => 'checkbox'
		) 
	);	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_contact_form_ttl',
    	array(
	        'default'			=> __('Keep In Touch','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_contact_form_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'contact_form_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_contact_form_subttl',
    	array(
	        'default'			=> __('Get in touch with our <br>lovely team','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_contact_form_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'contact_form_options',
			'type'           => 'text',
		)  
	);
	
	//  shortcode // 
	$wp_customize->add_setting(
    	'chromax_contact_form_sc',
    	array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_contact_form_sc',
		array(
		    'label'   => __('shortcode','chromax-pro'),
		    'section' => 'contact_form_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Contact Info 
	=========================================*/
	$wp_customize->add_setting(
		'chromax_contact_info_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 3,
		)
	);

	$wp_customize->add_control(
	'chromax_contact_info_options',
		array(
			'type' => 'hidden',
			'label' => __('Contact Info','chromax-pro'),
			'section' => 'contact_form_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting( 
		'chromax_hs_contact_info' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 4,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_hs_contact_info', 
		array(
			'label'	      => esc_html__( 'Hide/Show ?', 'chromax-pro' ),
			'section'     => 'contact_form_options',
			'type'        => 'checkbox'
		) 
	);	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_contact_info_ttl',
    	array(
	        'default'			=> __('Contact <br> Information','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 4,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_contact_info_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'contact_form_options',
			'type'           => 'text',
		)  
	);
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_contact_info_text',
    	array(
	        'default'			=> __('We’ve grown up with the internet revolution, <br> and we know how to deliver on its','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 4,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_contact_info_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'contact_form_options',
			'type'           => 'textarea',
		)  
	);
	
	// Contact Info 
		$wp_customize->add_setting( 'chromax_contact_info_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			 'default' => chromax_contact_info_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_contact_info_option', 
					array(
						'label'   => esc_html__('Contact Info','chromax-pro'),
						'section' => 'contact_form_options',
						'add_field_label'                   => esc_html__( 'Add New Contact Info', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Contact Info', 'chromax-pro' ),
						
						'customizer_repeater_icon_control' => true,
						'customizer_repeater_title_control' => true,
						'customizer_repeater_text_control' => true
					) 
				) 
			);
	
	/*=========================================
	Contact After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_contact_form_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_contact_form_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'contact_form_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_contact_form_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_contact_form_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'contact_form_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_contact_form_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_contact_form_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'contact_form_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_contact_form_customize_setting' );