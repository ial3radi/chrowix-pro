<?php
function chromax_slider_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Slider Section Panel
	=========================================*/
	$wp_customize->add_panel(
		'chromax_frontpage_options', array(
			'priority' => 32,
			'title' => esc_html__( 'Theme Frontpage', 'chromax-pro' ),
		)
	);
	
	$wp_customize->add_section(
		'slider_options', array(
			'title' => esc_html__( 'Slider Section', 'chromax-pro' ),
			'panel' => 'chromax_frontpage_options',
			'priority' => 1,
		)
	);
	
	/*=========================================
	Slider Setting
	=========================================*/
	$wp_customize->add_setting(
		'slider_options_setting_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'slider_options_setting_head',
		array(
			'type' => 'hidden',
			'label' => __('Slider Setting','chromax-pro'),
			'section' => 'slider_options',
		)
	);

	// Design
	$wp_customize->add_setting( 
		'chromax_slider_design' , 
			array(
			'default' => 'dt_slider--two dt_slider--three',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 7,
		) 
	);

	$wp_customize->add_control(
	'chromax_slider_design' , 
		array(
			'label'          => __( 'Select Design', 'chromax-pro' ),
			'section'        => 'slider_options',
			'type'           => 'select',
			'choices'        => 
			array(
				'dt_slider--one' 	=> __( 'Slider 1', 'chromax-pro' ),
				'dt_slider--two' 	=> __( 'Slider 2', 'chromax-pro' ),
				'dt_slider--two dt_slider--three' 	=> __( 'Slider 3', 'chromax-pro' )
			)
		) 
	);
	
	/*=========================================
	Slider Content
	=========================================*/
	$wp_customize->add_setting(
		'slider_options_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'slider_options_head',
		array(
			'type' => 'hidden',
			'label' => __('Slider Contents','chromax-pro'),
			'section' => 'slider_options',
		)
	);
	
	// Slider 
		$wp_customize->add_setting( 'chromax_slider_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_slider_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_slider_option', 
					array(
						'label'   => esc_html__('Slide','chromax-pro'),
						'section' => 'slider_options',
						'add_field_label'                   => esc_html__( 'Add New Slider', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Slider', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_subtitle_control' => true,
						'customizer_repeater_text_control' => true,
						'customizer_repeater_text2_control'=> true,
						'customizer_repeater_link_control' => true,
						'customizer_repeater_link2_control' => true,
						'customizer_repeater_button2_control' => true,
						'customizer_repeater_icon_control' => true,
						'customizer_repeater_subtitle3_control' => true,
						'customizer_repeater_link3_control' => true,
						'customizer_repeater_slide_align' => true,
						'customizer_repeater_image_control' => true,
					) 
				) 
			);
	
	// slider opacity
	if ( class_exists( 'Chromax_Customizer_Range_Control' ) ) {
		$wp_customize->add_setting(
			'chromax_slider_opacity',
			array(
				'default'	      => '0.6',
				'capability'     	=> 'edit_theme_options',
				'sanitize_callback' => 'chromax_sanitize_range_value',
				'priority' => 7,
			)
		);
		$wp_customize->add_control( 
		new Chromax_Customizer_Range_Control( $wp_customize, 'chromax_slider_opacity', 
			array(
				'label'      => __( 'opacity', 'chromax-pro' ),
				'section'  => 'slider_options',
				 'media_query'   => false,
					'input_attr'    => array(
						'desktop' => array(
							'min'           => 0,
							'max'           => 1,
							'step'          => 0.1,
							'default_value' => 0.6,
						),
					),
			) ) 
		);
	}
	
	 // Overlay Color
	$wp_customize->add_setting(
	'chromax_slider_overlay', 
	array(
		'default'	      => '#000000',
		'capability' => 'edit_theme_options',
		'sanitize_callback' => 'sanitize_text_field',
		'priority' => 8,
    ));
	
	$wp_customize->add_control( 
		new WP_Customize_Color_Control
		($wp_customize, 
			'chromax_slider_overlay', 
			array(
				'label'      => __( 'Overlay Color', 'chromax-pro' ),
				'section'    => 'slider_options'
			) 
		) 
	);

	// slider opacity
	if ( class_exists( 'Chromax_Customizer_Range_Control' ) ) {
		$wp_customize->add_setting(
			'slider_animation_speed',
			array(
				'default' => '7000',
				'capability'     	=> 'edit_theme_options',
				'sanitize_callback' => 'chromax_sanitize_range_value',
				'priority' => 11,
			)
		);
		$wp_customize->add_control( 
		new Chromax_Customizer_Range_Control( $wp_customize, 'slider_animation_speed', 
			array(
				'label'      => __( 'Slider Speed', 'chromax-pro' ),
				'section'  => 'slider_options',
				 'media_query'   => false,
					'input_attr'    => array(
						'desktop' => array(
							'min'           => 1000,
							'max'           => 30000,
							'step'          => 500,
							'default_value' => 7000,
						),
					),
			) ) 
		);
	}
	
	
	/*=========================================
	Slider After Before
	=========================================*/
	$wp_customize->add_setting(
		'slider_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'slider_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'slider_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_slider_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_slider_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'slider_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_slider_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_slider_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'slider_options',
		)
	);
}
add_action( 'customize_register', 'chromax_slider_customize_setting' );