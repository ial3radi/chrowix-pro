<?php
function chromax_prebuilt_pg_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Chromax Page Templates
	=========================================*/
	$wp_customize->add_panel(
		'chromax_pages_options', array(
			'priority' => 33,
			'title' => esc_html__( 'Theme Prebuilt Pages', 'chromax-pro' ),
		)
	);
	
	
	/*=========================================
	About Page
	=========================================*/
	$wp_customize->add_section(
		'about_pg_options', array(
			'title' => esc_html__( 'About Page', 'chromax-pro' ),
			'priority' => 1,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	About Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_about_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_head_options',
		array(
			'type' => 'hidden',
			'label' => __('About 2 Section','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_about_hs_options'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	/*=========================================
	Marquee Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_about_marquee_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 3,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_marquee_head_options',
		array(
			'type' => 'hidden',
			'label' => __('Marquee 2 Section','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_about_marquee_hs_options'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_marquee_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	/*=========================================
	Timeline Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_about_timeline_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 11,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_timeline_head_options',
		array(
			'type' => 'hidden',
			'label' => __('Timeline Section','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_about_timeline_hs_options'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_timeline_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	/*=========================================
	Team Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_about_team_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 9,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_team_head_options',
		array(
			'type' => 'hidden',
			'label' => __('Team Section','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_about_team_hs_options'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 10,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_team_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	/*=========================================
	CTA Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_about_cta_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 11,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_cta_head_options',
		array(
			'type' => 'hidden',
			'label' => __('CTA Section','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_about_cta_hs_options'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_cta_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	/*=========================================
	Sponsor Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_about_sponsor_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 13,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_sponsor_head_options',
		array(
			'type' => 'hidden',
			'label' => __('Sponsor Section','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_about_sponsor_hs_options'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 14,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_about_sponsor_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show','chromax-pro'),
			'section' => 'about_pg_options',
		)
	);
	
	/*=========================================
	Portfolio  Page
	=========================================*/
	$wp_customize->add_section(
		'pg_portfolio_options', array(
			'title' => esc_html__( 'Portfolio Page', 'chromax-pro' ),
			'priority' => 2,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_portfolio_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_portfolio_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'pg_portfolio_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_pg_portfolio_ttl',
    	array(
	        'default'			=> __('Complete Projects','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_portfolio_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'pg_portfolio_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_pg_portfolio_subttl',
    	array(
	        'default'			=> __('We Believe in the Power of Individual Contribution','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_portfolio_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'pg_portfolio_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_portfolio_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_portfolio_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'pg_portfolio_options',
		)
	);
	// Select Portfolio Category
	$wp_customize->add_setting(
    'chromax_pg_portfolio_cat',
		array(
		'capability' => 'edit_theme_options',
		'priority' => 4,
		)
	);	
	$wp_customize->add_control( new Chromax_portfolio_Category_Control( $wp_customize, 
	'chromax_pg_portfolio_cat', 
		array(
		'label'   => __('Select category for Portfolio','chromax-pro'),
		'section' => 'pg_portfolio_options',
		) 
	) );
	
	// Column
	$wp_customize->add_setting( 
		'chromax_pg_portfolio_column' , 
			array(
			'default' => '4',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_pg_portfolio_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'pg_portfolio_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' ),
			) 
		) 
	);
	
	
	// No. of Portfolio Display
	if ( class_exists( 'Chromax_Customizer_Range_Control' ) ) {
		$wp_customize->add_setting(
			'chromax_pg_portfolio_num',
			array(
				'default' => '9',
				'capability'     	=> 'edit_theme_options',
				'sanitize_callback' => 'chromax_sanitize_range_value',
				'priority' => 8,
			)
		);
		$wp_customize->add_control( 
		new Chromax_Customizer_Range_Control( $wp_customize, 'chromax_pg_portfolio_num', 
			array(
				'label'      => __( 'Number of Portfolio Display', 'chromax-pro' ),
				'section'  => 'pg_portfolio_options',
				 'media_query'   => false,
					'input_attr'    => array(
						'desktop' => array(
							'min'    => 1,
							'max'    => 100,
							'step'   => 1,
							'default_value' => 9,
						),
					),
			) ) 
		);
	}
	/*=========================================
	Portfolio After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_portfolio_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_portfolio_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'pg_portfolio_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_pg_portfolio_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_portfolio_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'pg_portfolio_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_pg_portfolio_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_portfolio_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'pg_portfolio_options',
		)
	);
	
	/*=========================================
	Career  Page
	=========================================*/
	$wp_customize->add_section(
		'pg_career_options', array(
			'title' => esc_html__( 'Career Page', 'chromax-pro' ),
			'priority' => 3,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_career_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_career_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'pg_career_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_pg_career_ttl',
    	array(
	        'default'			=> __('Career','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_career_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'pg_career_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_pg_career_subttl',
    	array(
	        'default'			=> __('Your Career Growth Through IT Solutions.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_career_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'pg_career_options',
			'type'           => 'text',
		)  
	);
			
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_career_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_career_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'pg_career_options',
		)
	);
	
	// Column
	$wp_customize->add_setting( 
		'chromax_pg_career_column' , 
			array(
			'default' => '4',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_pg_career_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'pg_career_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' ),
			) 
		) 
	);
	
	// No. of Career Display
	if ( class_exists( 'Chromax_Customizer_Range_Control' ) ) {
		$wp_customize->add_setting(
			'chromax_pg_career_num',
			array(
				'default' => '9',
				'capability'     	=> 'edit_theme_options',
				'sanitize_callback' => 'chromax_sanitize_range_value',
				'priority' => 8,
			)
		);
		$wp_customize->add_control( 
		new Chromax_Customizer_Range_Control( $wp_customize, 'chromax_pg_career_num', 
			array(
				'label'      => __( 'Number of Career Display', 'chromax-pro' ),
				'section'  => 'pg_career_options',
				 'media_query'   => false,
					'input_attr'    => array(
						'desktop' => array(
							'min'    => 1,
							'max'    => 100,
							'step'   => 1,
							'default_value' => 9,
						),
					),
			) ) 
		);
	}
	
	/*=========================================
	Career After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_career_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_career_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'pg_career_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_pg_career_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_career_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'pg_career_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_pg_career_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_career_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'pg_career_options',
		)
	);
	
	/*=========================================
	FAQ  Page
	=========================================*/
	$wp_customize->add_section(
		'pg_faq_options', array(
			'title' => esc_html__( 'FAQ Page', 'chromax-pro' ),
			'priority' => 4,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_faq_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_faq_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'pg_faq_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_pg_faq_ttl',
    	array(
	        'default'			=> __("Faq's",'chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_faq_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'pg_faq_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_pg_faq_subttl',
    	array(
	        'default'			=> __('Have Questions? Get Expert Answers','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_faq_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'pg_faq_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_faq_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_faq_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'pg_faq_options',
		)
	);
	
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_pg_faq_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/faq-1.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 4,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_pg_faq_img' ,
		array(
			'label'          => esc_html__( 'Image 1', 'chromax-pro'),
			'section'        => 'pg_faq_options',
		) 
	));
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_pg_faq_img2' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/faq-2.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 4,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_pg_faq_img2' ,
		array(
			'label'          => esc_html__( 'Image 2', 'chromax-pro'),
			'section'        => 'pg_faq_options',
		) 
	));
	
	// FAQ 
		$wp_customize->add_setting( 'chromax_pg_faq_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_faq_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_pg_faq_option', 
					array(
						'label'   => esc_html__('FAQ','chromax-pro'),
						'section' => 'pg_faq_options',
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
		'chromax_pg_faq_bg'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_faq_bg',
		array(
			'type' => 'hidden',
			'label' => __('Background','chromax-pro'),
			'section' => 'pg_faq_options',
		)
	);
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_pg_faq_bg_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/faq-bg.png'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 12,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_pg_faq_bg_img' ,
		array(
			'label'          => esc_html__( 'Background Image', 'chromax-pro'),
			'section'        => 'pg_faq_options',
		) 
	));
	

	/*=========================================
	FAQ After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_faq_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_faq_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'pg_faq_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_pg_faq_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_faq_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'pg_faq_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_pg_faq_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_faq_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'pg_faq_options',
		)
	);
	
	/*=========================================
	Pricing  Page
	=========================================*/
	$wp_customize->add_section(
		'pg_pricing_options', array(
			'title' => esc_html__( 'Pricing Page', 'chromax-pro' ),
			'priority' => 5,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_pricing_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_pricing_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'pg_pricing_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_pg_pricing_ttl',
    	array(
	        'default'			=> __('Our Price plans','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_pricing_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'pg_pricing_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_pg_pricing_subttl',
    	array(
	        'default'			=> __('Empowering Your Business with our Solutions.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_pricing_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'pg_pricing_options',
			'type'           => 'text',
		)  
	);
			
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_pricing_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_pricing_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'pg_pricing_options',
		)
	);
	// Select Pricing Category
	$wp_customize->add_setting(
    'chromax_pg_pricing_cat',
		array(
		'capability' => 'edit_theme_options',
		'priority' => 4,
		)
	);	
	$wp_customize->add_control( new Chromax_Pricing_Category_Control( $wp_customize, 
	'chromax_pg_pricing_cat', 
		array(
		'label'   => __('Select category for Pricing','chromax-pro'),
		'section' => 'pg_pricing_options',
		) 
	) );
	
	// Column
	$wp_customize->add_setting( 
		'chromax_pg_pricing_column' , 
			array(
			'default' => '4',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_pg_pricing_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'pg_pricing_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' ),
			) 
		) 
	);
	
	
	// No. of Pricing Display
	if ( class_exists( 'Chromax_Customizer_Range_Control' ) ) {
		$wp_customize->add_setting(
			'chromax_pg_pricing_num',
			array(
				'default' => '3',
				'capability'     	=> 'edit_theme_options',
				'sanitize_callback' => 'chromax_sanitize_range_value',
				'priority' => 8,
			)
		);
		$wp_customize->add_control( 
		new Chromax_Customizer_Range_Control( $wp_customize, 'chromax_pg_pricing_num', 
			array(
				'label'      => __( 'Number of Pricing Display', 'chromax-pro' ),
				'section'  => 'pg_pricing_options',
				 'media_query'   => false,
					'input_attr'    => array(
						'desktop' => array(
							'min'    => 1,
							'max'    => 100,
							'step'   => 1,
							'default_value' => 3,
						),
					),
			) ) 
		);
	}
	
	/*=========================================
	Pricing After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_pricing_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_pricing_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'pg_pricing_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_pg_pricing_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_pricing_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'pg_pricing_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_pg_pricing_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_pricing_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'pg_pricing_options',
		)
	);
	
	/*=========================================
	Service  Page
	=========================================*/
	$wp_customize->add_section(
		'pg_service_options', array(
			'title' => esc_html__( 'Service Page', 'chromax-pro' ),
			'priority' => 6,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_service_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_service_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'pg_service_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_pg_service_ttl',
    	array(
	        'default'			=> __('Empowering','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_service_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'pg_service_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_pg_service_subttl',
    	array(
	        'default'			=> __('Your Business Growth Through IT Solutions.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_service_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'pg_service_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_service_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_service_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'pg_service_options',
		)
	);
	
	// Service 
		$wp_customize->add_setting( 'chromax_pg_service_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_service_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_pg_service_option', 
					array(
						'label'   => esc_html__('Service','chromax-pro'),
						'section' => 'pg_service_options',
						'add_field_label'                   => esc_html__( 'Add New Service', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Service', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_text_control' => true,
						'customizer_repeater_link_control' => true,
						'customizer_repeater_icon_control' => true,
						'customizer_repeater_image_control' => true
					) 
				) 
			);
	
	// Column
	$wp_customize->add_setting( 
		'chromax_pg_service_column' , 
			array(
			'default' => '5',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_pg_service_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'pg_service_options',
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
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_pg_service_text',
    	array(
	        'default'			=> __('Ever find yourself staring at your computer screen a good consulting slogan to come to mind? Oftentimes.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_service_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'pg_service_options',
			'type'           => 'textarea',
		)  
	);
	
	//  Button Label // 
	$wp_customize->add_setting(
    	'chromax_pg_service_btn_lbl',
    	array(
	        'default'			=> __('See All Service','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_service_btn_lbl',
		array(
		    'label'   => __('Button Label','chromax-pro'),
		    'section' => 'pg_service_options',
			'type'           => 'text',
		)  
	);
	
	//  Button Link // 
	$wp_customize->add_setting(
    	'chromax_pg_service_btn_url',
    	array(
	        'default'			=> '#',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_service_btn_url',
		array(
		    'label'   => __('Button Link','chromax-pro'),
		    'section' => 'pg_service_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Service After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_service_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_service_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'pg_service_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_pg_service_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_service_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'pg_service_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_pg_service_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_service_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'pg_service_options',
		)
	);
	
	/*=========================================
	Gallery  Page
	=========================================*/
	$wp_customize->add_section(
		'pg_gallery_options', array(
			'title' => esc_html__( 'Gallery Page', 'chromax-pro' ),
			'priority' => 7,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_gallery_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_gallery_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'pg_gallery_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_pg_gallery_ttl',
    	array(
	        'default'			=> __('Our Gallery','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_gallery_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'pg_gallery_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_pg_gallery_subttl',
    	array(
	        'default'			=> __('Our Recent Project Gallery','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_gallery_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'pg_gallery_options',
			'type'           => 'text',
		)  
	);
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_pg_gallery_text',
    	array(
	        'default'			=> __('It is a long established fact that a reader will be distracted the readable content of a page when looking at layout the point.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_gallery_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'pg_gallery_options',
			'type'           => 'textarea',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_gallery_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_gallery_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'pg_gallery_options',
		)
	);
	
	$wp_customize->add_setting(
		'chromax_pg_gallery_content_option'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_gallery_content_option',
		array(
			'type' => 'hidden',
			'label' => __('Add Gallery in Gallery Widget Area','chromax-pro'),
			'section' => 'pg_gallery_options',
		)
	);	
	
	/*=========================================
	Gallery After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_gallery_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_gallery_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'pg_gallery_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_pg_gallery_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_gallery_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'pg_gallery_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_pg_gallery_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_pg_gallery_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'pg_gallery_options',
		)
	);
	
	/*=========================================
	Blog Page
	=========================================*/
	$wp_customize->add_section(
		'blog_pg_options', array(
			'title' => esc_html__( 'Blog Page', 'chromax-pro' ),
			'priority' => 7,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	Blog Single
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_blog_single_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_blog_single_options',
		array(
			'type' => 'hidden',
			'label' => __('Blog Single','chromax-pro'),
			'section' => 'blog_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_hs_author_option'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 5,
		)
	);

	$wp_customize->add_control(
	'chromax_hs_author_option',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show Author Details ?','chromax-pro'),
			'section' => 'blog_pg_options',
		)
	);	
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_hs_single_post_nav'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 5,
		)
	);

	$wp_customize->add_control(
	'chromax_hs_single_post_nav',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show Post Navigation ?','chromax-pro'),
			'section' => 'blog_pg_options',
		)
	);	
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_hs_single_post_tag'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 5,
		)
	);

	$wp_customize->add_control(
	'chromax_hs_single_post_tag',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show Tag ?','chromax-pro'),
			'section' => 'blog_pg_options',
		)
	);	
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_hs_single_post_social'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 5,
		)
	);

	$wp_customize->add_control(
	'chromax_hs_single_post_social',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show Social ?','chromax-pro'),
			'section' => 'blog_pg_options',
		)
	);	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_single_post_tag_ttl',
    	array(
	        'default'			=> __('Post Tags :','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 5,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_single_post_tag_ttl',
		array(
		    'label'   => __('Tag Title','chromax-pro'),
		    'section' => 'blog_pg_options',
			'type'           => 'text',
		)  
	);
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_single_post_social_ttl',
    	array(
	        'default'			=> __('Social Share :','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 5,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_single_post_social_ttl',
		array(
		    'label'   => __('Social Title :','chromax-pro'),
		    'section' => 'blog_pg_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	404 Page
	=========================================*/
	$wp_customize->add_section(
		'404_pg_options', array(
			'title' => esc_html__( '404 Page', 'chromax-pro' ),
			'priority' => 9,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	Head
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_404_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_404_header_options',
		array(
			'type' => 'hidden',
			'label' => __('404 Page','chromax-pro'),
			'section' => '404_pg_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_pg_404_ttl',
    	array(
	        'default'			=> __('404','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_404_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => '404_pg_options',
			'type'           => 'text',
		)  
	);	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_pg_404_subttl',
    	array(
	        'default'			=> __('Page not found','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_404_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => '404_pg_options',
			'type'           => 'text',
		)  
	);		
	
	//  Button Label // 
	$wp_customize->add_setting(
    	'chromax_pg_404_btn_lbl',
    	array(
	        'default'			=> __('Back To Home','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_404_btn_lbl',
		array(
		    'label'   => __('Button Label','chromax-pro'),
		    'section' => '404_pg_options',
			'type'           => 'text',
		)  
	);
	
	//  Button Link // 
	$wp_customize->add_setting(
    	'chromax_pg_404_btn_link',
    	array(
	        'default'			=> esc_url( home_url( '/' ) ),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_404_btn_link',
		array(
		    'label'   => __('Button Link','chromax-pro'),
		    'section' => '404_pg_options',
			'type'           => 'text',
		)  
	);
	
	$wp_customize->add_setting( 
    	'chromax_pg_404_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() . '/assets/images/error_bg.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 2,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_pg_404_img' ,
		array(
			'label'          => __( 'Background Image', 'chromax-pro' ),
			'section'        => '404_pg_options',
		) 
	));
	
	/*=========================================
	Coming Soon Page
	=========================================*/
	$wp_customize->add_section(
		'comingsoon_pg_options', array(
			'title' => esc_html__( 'Coming Soon Page', 'chromax-pro' ),
			'priority' => 8,
			'panel' => 'chromax_pages_options',
		)
	);
	// Setting 
	$wp_customize->add_setting(
		'chromax_pg_comingsoon_setting_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_comingsoon_setting_options',
		array(
			'type' => 'hidden',
			'label' => __('Setting','chromax-pro'),
			'section' => 'comingsoon_pg_options',
		)
	);
	
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_comingsoon_hs_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_comingsoon_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Enable/Disable Coming Soon ?','chromax-pro'),
			'section' => 'comingsoon_pg_options',
		)
	);
	
	// Head
	$wp_customize->add_setting(
		'chromax_pg_comingsoon_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_comingsoon_head_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'comingsoon_pg_options',
		)
	);
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_pg_comingsoon_ttl',
    	array(
	        'default'			=> __('Coming soon!','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_comingsoon_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'comingsoon_pg_options',
			'type'           => 'text',
		)  
	);
	
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_pg_comingsoon_text',
    	array(
	        'default'			=> __('We had a Master class session with Budgeto. From the outset and initial contact with<br>Budgeto we found her to be incredibly responsive and  personable., consectetur adipisicing elit.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_comingsoon_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'comingsoon_pg_options',
			'type'           => 'textarea',
		)  
	);
	
	// Content
	$wp_customize->add_setting(
		'chromax_pg_comingsoon_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_comingsoon_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'comingsoon_pg_options',
		)
	);
	
	//  Countdown // 
	$wp_customize->add_setting(
    	'chromax_pg_comingsoon_countdown',
    	array(
	        'default'			=> __('2028/05/05 14:21:37','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 5,
		)
	);	
	$wp_customize->add_control( 
		'chromax_pg_comingsoon_countdown',
		array(
		    'section' => 'comingsoon_pg_options',
			'type'     => 'date_time',
		)  
	);
	
	//  Shortcode // 
	$wp_customize->add_setting(
    	'chromax_pg_comingsoon_shortcode',
    	array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'priority' => 5,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_pg_comingsoon_shortcode',
		array(
		    'label'   => __('Form Shortcode','chromax-pro'),
		    'section' => 'comingsoon_pg_options',
			'type'           => 'text',
		)  
	);
	
	// Background
	$wp_customize->add_setting(
		'chromax_pg_comingsoon_bg_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 8,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_comingsoon_bg_options',
		array(
			'type' => 'hidden',
			'label' => __('Background','chromax-pro'),
			'section' => 'comingsoon_pg_options',
		)
	);
	
	// Background Image
	$wp_customize->add_setting( 
    	'chromax_pg_comingsoon_bg_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() . '/assets/images/comingsoon_bg.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 8,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_pg_comingsoon_bg_img' ,
		array(
			'label'          => __( 'Background Image', 'chromax-pro' ),
			'section'        => 'comingsoon_pg_options',
		) 
	));
	
	/*=========================================
	Contact Page
	=========================================*/
	$wp_customize->add_section(
		'contact_pg_options', array(
			'title' => esc_html__( 'Contact Page', 'chromax-pro' ),
			'priority' => 8,
			'panel' => 'chromax_pages_options',
		)
	);
	
	/*=========================================
	Contact Form Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_contact_form_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 3,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_contact_form_head_options',
		array(
			'type' => 'hidden',
			'label' => __('Contact Form Section','chromax-pro'),
			'section' => 'contact_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_contact_form_hs_options'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_contact_form_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show','chromax-pro'),
			'section' => 'contact_pg_options',
		)
	);
	
	/*=========================================
	Location Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_contact_location_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_contact_location_head_options',
		array(
			'type' => 'hidden',
			'label' => __('Location Section','chromax-pro'),
			'section' => 'contact_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_contact_location_hs_options'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_contact_location_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show','chromax-pro'),
			'section' => 'contact_pg_options',
		)
	);
	
	/*=========================================
	Map Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_pg_contact_map_head_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 5,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_contact_map_head_options',
		array(
			'type' => 'hidden',
			'label' => __('Map Section','chromax-pro'),
			'section' => 'contact_pg_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting(
		'chromax_pg_contact_map_hs_options'
			,array(
			'default' => 1,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 6,
		)
	);

	$wp_customize->add_control(
	'chromax_pg_contact_map_hs_options',
		array(
			'type' => 'checkbox',
			'label' => __('Hide / Show','chromax-pro'),
			'section' => 'contact_pg_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_prebuilt_pg_customize_setting' );