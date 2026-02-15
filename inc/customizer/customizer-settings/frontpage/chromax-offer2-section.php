<?php
function chromax_offer2_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Offer 2  Section
	=========================================*/
	$wp_customize->add_section(
		'offer2_options', array(
			'title' => esc_html__( 'Offer 2 Section', 'chromax-pro' ),
			'priority' => 13,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_offer2_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_offer2_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'offer2_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_offer2_ttl',
    	array(
	        'default'			=> __('What We Offer','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_offer2_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'offer2_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_offer2_subttl',
    	array(
	        'default'			=> __('Help For You Overcome Your Technology Challenges','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_offer2_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'offer2_options',
			'type'           => 'textarea',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_offer2_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_offer2_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'offer2_options',
		)
	);
	
	// Offer 2 
		$wp_customize->add_setting( 'chromax_offer2_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_offer2_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_offer2_option', 
					array(
						'label'   => esc_html__('Offer 2','chromax-pro'),
						'section' => 'offer2_options',
						'add_field_label'                   => esc_html__( 'Add New Offer 2', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Offer 2', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_link_control' => true,
						'customizer_repeater_icon_control' => true
					) 
				) 
			);
	
	// Column
	$wp_customize->add_setting( 
		'chromax_offer2_column' , 
			array(
			'default' => '5',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_offer2_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'offer2_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' ),
				'5' 		=> __( '5 Column', 'chromax-pro' ),
			) 
		) 
	);

	//  Button Label // 
	$wp_customize->add_setting(
    	'chromax_offer2_btn_lbl',
    	array(
	        'default'			=> __('Discover More','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_offer2_btn_lbl',
		array(
		    'label'   => __('Button Label','chromax-pro'),
		    'section' => 'offer2_options',
			'type'           => 'text',
		)  
	);
	
	//  Button Link // 
	$wp_customize->add_setting(
    	'chromax_offer2_btn_url',
    	array(
	        'default'			=> '#',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_offer2_btn_url',
		array(
		    'label'   => __('Button Link','chromax-pro'),
		    'section' => 'offer2_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Offer 2 Background
	=========================================*/
	$wp_customize->add_setting(
		'chromax_offer2_bg'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_offer2_bg',
		array(
			'type' => 'hidden',
			'label' => __('Background','chromax-pro'),
			'section' => 'offer2_options',
		)
	);
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_offer2_bg_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/bg_two.png'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 12,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_offer2_bg_img' ,
		array(
			'label'          => esc_html__( 'Background Image', 'chromax-pro'),
			'section'        => 'offer2_options',
		) 
	));
	
	/*=========================================
	Offer 2 After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_offer2_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_offer2_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'offer2_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_offer2_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_offer2_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'offer2_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_offer2_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_offer2_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'offer2_options',
		)
	);
}
add_action( 'customize_register', 'chromax_offer2_customize_setting' );