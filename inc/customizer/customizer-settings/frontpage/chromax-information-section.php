<?php
function chromax_information_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Information Section
	=========================================*/
	$wp_customize->add_section(
		'information_options', array(
			'title' => esc_html__( 'Information Section', 'chromax-pro' ),
			'panel' => 'chromax_frontpage_options',
			'priority' => 2,
		)
	);
	
	/*=========================================
	Information Setting
	=========================================*/
	$wp_customize->add_setting(
		'information_options_setting_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'information_options_setting_head',
		array(
			'type' => 'hidden',
			'label' => __('Information Setting','chromax-pro'),
			'section' => 'information_options',
		)
	);
	
	// Design
	$wp_customize->add_setting( 
		'chromax_information_design' , 
			array(
			'default' => 'dt_information--three',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		) 
	);

	$wp_customize->add_control(
	'chromax_information_design' , 
		array(
			'label'          => __( 'Select Design', 'chromax-pro' ),
			'section'        => 'information_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'dt_information--two'		=> __( 'Information 1', 'chromax-pro' ),
				'dt_information--three' 	=> __( 'Information 2', 'chromax-pro' )
			)
		) 
	);
	
	/*=========================================
	Information Content
	=========================================*/
	$wp_customize->add_setting(
		'information_options_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'information_options_head',
		array(
			'type' => 'hidden',
			'label' => __('Information Contents','chromax-pro'),
			'section' => 'information_options',
		)
	);
	
	// Information 
		$wp_customize->add_setting( 'chromax_information_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			 'default' => chromax_information_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_information_option', 
					array(
						'label'   => esc_html__('Information','chromax-pro'),
						'section' => 'information_options',
						'add_field_label'                   => esc_html__( 'Add New Information', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Information', 'chromax-pro' ),
						
						'customizer_repeater_image_control' => true,
						'customizer_repeater_title_control' => true,
						'customizer_repeater_text_control' => true,
						'customizer_repeater_link_control' => true,
						'customizer_repeater_icon_control' => true
					) 
				) 
			);
		
	// Column
	$wp_customize->add_setting( 
		'chromax_information_column' , 
			array(
			'default' => '3',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 5,
		) 
	);

	$wp_customize->add_control(
	'chromax_information_column' , 
		array(
			'label'          => __( 'Select Column', 'chromax-pro' ),
			'section'        => 'information_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'12'   => __( '1 Column', 'chromax-pro' ),
				'6' 	=> __( '2 Column', 'chromax-pro' ),
				'4' 	=> __( '3 Column', 'chromax-pro' ),
				'3' 	=> __( '4 Column', 'chromax-pro' ),
				'2' 	=> __( '6 Column', 'chromax-pro' ),
			) 
		) 
	);
	
	/*=========================================
	Information After Before
	=========================================*/
	$wp_customize->add_setting(
		'information_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'information_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'information_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_information_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_information_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'information_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_information_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_information_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'information_options',
		)
	);
}
add_action( 'customize_register', 'chromax_information_customize_setting' );