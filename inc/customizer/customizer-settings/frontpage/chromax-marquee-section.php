<?php
function chromax_marquee_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Marquee  Section
	=========================================*/
	$wp_customize->add_section(
		'marquee_options', array(
			'title' => esc_html__( 'Marquee Section', 'chromax-pro' ),
			'priority' => 6,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_marquee_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_marquee_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Marquee Content','chromax-pro'),
			'section' => 'marquee_options',
		)
	);
	
	// Marquee 
		$wp_customize->add_setting( 'chromax_marquee_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_marquee2_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_marquee_option', 
					array(
						'label'   => esc_html__('Marquee','chromax-pro'),
						'section' => 'marquee_options',
						'add_field_label'                   => esc_html__( 'Add New Marquee', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Marquee', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_link_control' => true
					) 
				) 
			);
			
	
	/*=========================================
	Marquee After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_marquee_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_marquee_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'marquee_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_marquee_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_marquee_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'marquee_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_marquee_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_marquee_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'marquee_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_marquee_customize_setting' );