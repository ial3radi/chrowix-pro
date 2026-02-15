<?php
function chromax_faq_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	FAQ  Section
	=========================================*/
	$wp_customize->add_section(
		'faq_options', array(
			'title' => esc_html__( 'FAQ Section', 'chromax-pro' ),
			'priority' => 15,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_faq_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_faq_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'faq_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_faq_ttl',
    	array(
	        'default'			=> __("Faq's",'chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_faq_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'faq_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_faq_subttl',
    	array(
	        'default'			=> __('Have Questions? Get Expert Answers','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_faq_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'faq_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_faq_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_faq_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'faq_options',
		)
	);
	
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_faq_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/faq-1.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 4,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_faq_img' ,
		array(
			'label'          => esc_html__( 'Image 1', 'chromax-pro'),
			'section'        => 'faq_options',
		) 
	));
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_faq_img2' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/faq-2.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 4,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_faq_img2' ,
		array(
			'label'          => esc_html__( 'Image 2', 'chromax-pro'),
			'section'        => 'faq_options',
		) 
	));
	
	// FAQ 
		$wp_customize->add_setting( 'chromax_faq_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_faq_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_faq_option', 
					array(
						'label'   => esc_html__('FAQ','chromax-pro'),
						'section' => 'faq_options',
						'add_field_label'                   => esc_html__( 'Add New FAQ', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'FAQ', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_text_control' => true
					) 
				) 
			);
	
	/*=========================================
	FAQ Background
	=========================================*/
	$wp_customize->add_setting(
		'chromax_faq_bg'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_faq_bg',
		array(
			'type' => 'hidden',
			'label' => __('Background','chromax-pro'),
			'section' => 'faq_options',
		)
	);
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_faq_bg_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/faq-bg.png'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 12,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_faq_bg_img' ,
		array(
			'label'          => esc_html__( 'Background Image', 'chromax-pro'),
			'section'        => 'faq_options',
		) 
	));
	

	/*=========================================
	FAQ After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_faq_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_faq_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'faq_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_faq_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_faq_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'faq_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_faq_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_faq_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'faq_options',
		)
	);
}
add_action( 'customize_register', 'chromax_faq_customize_setting' );