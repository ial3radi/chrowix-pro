<?php
function chromax_cta_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	CTA  Section
	=========================================*/
	$wp_customize->add_section(
		'cta_options', array(
			'title' => esc_html__( 'CTA Section', 'chromax-pro' ),
			'priority' => 17,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_cta_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_cta_content_options',
		array(
			'type' => 'hidden',
			'label' => __('CTA Content','chromax-pro'),
			'section' => 'cta_options',
		)
	);
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_cta_ttl',
    	array(
	        'default'			=> __('Grab up to 35% off','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_cta_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'cta_options',
			'type'           => 'text',
		)  
	);
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_cta_subttl',
    	array(
	        'default'			=> __('Have any project to work with us','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_cta_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'cta_options',
			'type'           => 'text',
		)  
	);
	

	//  Text // 
	$wp_customize->add_setting(
    	'chromax_cta_text',
    	array(
	        'default'			=> __("Limited time offer, don't miss the opportunity",'chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_cta_text',
		array(
		    'label'   => __('Text','chromax-pro'),
		    'section' => 'cta_options',
			'type'           => 'text',
		)  
	);
	
	// Button Label // 
	$wp_customize->add_setting(
    	'chromax_cta_btn_lbl',
    	array(
			'default'			=> __('Contact With Us','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_cta_btn_lbl',
		array(
		    'label'   => __('Button Label','chromax-pro'),
		    'section' => 'cta_options',
			'type'           => 'text',
		)  
	);
	
	// Button Link // 
	$wp_customize->add_setting(
    	'chromax_cta_btn_link',
    	array(
	        'default'			=> '#',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_cta_btn_link',
		array(
		    'label'   => __('Button Link','chromax-pro'),
		    'section' => 'cta_options',
			'type'           => 'text',
		)  
	);
	
	
	// Image
	$wp_customize->add_setting( 
    	'chromax_cta_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() . '/assets/images/cta-img.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 2,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_cta_img' ,
		array(
			'label'          => __( 'Image', 'chromax-pro' ),
			'section'        => 'cta_options',
		) 
	));
	
	/*=========================================
	CTA After Before
	=========================================*/
	$wp_customize->add_setting(
		'cta_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'cta_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'cta_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_cta_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_cta_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'cta_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_cta_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_cta_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'cta_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_cta_customize_setting' );