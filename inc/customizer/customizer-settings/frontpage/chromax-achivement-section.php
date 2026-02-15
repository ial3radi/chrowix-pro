<?php
function chromax_achivement_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Achivement  Section
	=========================================*/
	$wp_customize->add_section(
		'achivement_options', array(
			'title' => esc_html__( 'Achivement Section', 'chromax-pro' ),
			'priority' => 10,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_achivement_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_achivement_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Achivement','chromax-pro'),
			'section' => 'achivement_options',
		)
	);
	
	
	// Hide / Show
	$wp_customize->add_setting( 
		'chromax_hs_achivement' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 2,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_hs_achivement', 
		array(
			'label'	      => esc_html__( 'Hide/Show ?', 'chromax-pro' ),
			'section'     => 'achivement_options',
			'type'        => 'checkbox'
		) 
	);	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_achivement_ttl',
    	array(
	        'default'			=> __('Achieve','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_achivement_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'achivement_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_achivement_subttl',
    	array(
	        'default'			=> __('We are Happy for Our Achievement','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_achivement_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'achivement_options',
			'type'           => 'text',
		)  
	);
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_achivement_text',
    	array(
	        'default'			=> __('It is a long established fact that a reader will be distracted the readable content of a page when looking at layout the point.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_achivement_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'achivement_options',
			'type'           => 'textarea',
		)  
	);
	
	// Achivement 
		$wp_customize->add_setting( 'chromax_achivement_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_achivement_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_achivement_option', 
					array(
						'label'   => esc_html__('Achivement','chromax-pro'),
						'section' => 'achivement_options',
						'add_field_label'                   => esc_html__( 'Add New Achivement', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Achivement', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_subtitle_control' => true,
						'customizer_repeater_subtitle2_control' => true
					) 
				) 
			);
	
	// Column
	$wp_customize->add_setting( 
		'chromax_achivement_column' , 
			array(
			'default' => '4',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		) 
	);

	$wp_customize->add_control(
	'chromax_achivement_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'achivement_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' )
			) 
		) 
	);
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_achivement_bg_img', 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/background01.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 12
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_achivement_bg_img' ,
		array(
			'label'          => esc_html__( 'Background Image', 'chromax-pro'),
			'section'        => 'achivement_options',
		) 
	));
	
	/*=========================================
	Video
	=========================================*/
	$wp_customize->add_setting(
		'chromax_video_option'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_video_option',
		array(
			'type' => 'hidden',
			'label' => __('Video','chromax-pro'),
			'section' => 'achivement_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting( 
		'chromax_hs_video', 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 12,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_hs_video', 
		array(
			'label'	      => esc_html__( 'Hide/Show ?', 'chromax-pro' ),
			'section'     => 'achivement_options',
			'type'        => 'checkbox'
		) 
	);	
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_video_bg_img', 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/video-img.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 12
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_video_bg_img' ,
		array(
			'label'          => esc_html__( 'Background Image', 'chromax-pro'),
			'section'        => 'achivement_options',
		) 
	));
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_video_img', 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/play.png'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 12
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_video_img' ,
		array(
			'label'          => esc_html__( 'Play Image', 'chromax-pro'),
			'section'        => 'achivement_options',
		) 
	));
	
	//  Link // 
	$wp_customize->add_setting(
    	'chromax_video_link',
    	array(
	        'default'			=> 'https://www.youtube.com/watch?v=JQ1quCAS3dQ',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
			'priority' => 12
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_video_link',
		array(
		    'label'   => __('Link','chromax-pro'),
		    'section' => 'achivement_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Achivement After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_achivement_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_achivement_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'achivement_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_achivement_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_achivement_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'achivement_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_achivement_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_achivement_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'achivement_options',
		)
	);
}
add_action( 'customize_register', 'chromax_achivement_customize_setting' );