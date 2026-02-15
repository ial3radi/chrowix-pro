<?php
function chromax_timeline_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Timeline  Section
	=========================================*/
	$wp_customize->add_section(
		'timeline_options', array(
			'title' => esc_html__( 'Timeline Section', 'chromax-pro' ),
			'priority' => 21,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_timeline_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_timeline_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'timeline_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_timeline_ttl',
    	array(
	        'default'			=> __('Company History','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_timeline_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'timeline_options',
			'type'           => 'text',
		)  
	);
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_timeline_subttl',
    	array(
	        'default'			=> __('Empowering Your Business with our Solutions.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_timeline_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'timeline_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_timeline_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_timeline_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'timeline_options',
		)
	);
	
	// Timeline 
		$wp_customize->add_setting( 'chromax_timeline_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_timeline_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_timeline_option', 
					array(
						'label'   => esc_html__('Timeline','chromax-pro'),
						'section' => 'timeline_options',
						'add_field_label'                   => esc_html__( 'Add New Timeline', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Timeline', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_subtitle_control' => true,
						'customizer_repeater_text_control' => true,
						'customizer_repeater_link_control' => true,
						'customizer_repeater_image_control' => true
					) 
				) 
			);
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_timeline_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/company-history-vector.png'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 5,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_timeline_img' ,
		array(
			'label'          => esc_html__( 'Image', 'chromax-pro'),
			'section'        => 'timeline_options',
		) 
	));
	
	/*=========================================
	Timeline After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_timeline_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_timeline_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'timeline_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_timeline_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_timeline_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'timeline_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_timeline_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_timeline_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'timeline_options',
		)
	);
}
add_action( 'customize_register', 'chromax_timeline_customize_setting' );