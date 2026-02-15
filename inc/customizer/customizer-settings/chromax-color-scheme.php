<?php
function chromax_color_scheme_customize_setting( $wp_customize ) {
	/*=========================================
	Color Scheme
	=========================================*/
	$wp_customize->add_section(
        'color_scheme',
        array(
            'title' 		=> __('Theme Color Scheme','chromax-pro'),
			'priority'      => 37,
		)
    );
	
	/*=========================================
	Predefine Color
	=========================================*/
	$wp_customize->add_setting(
		'chromax_predefine_color_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_predefine_color_options',
		array(
			'type' => 'hidden',
			'label' => __('Predefine Color','chromax-pro'),
			'section' => 'color_scheme',
		)
	);

	//Predefine Color
	$wp_customize->add_setting(
	'chromax_predefine_color', array(
		'default' => '#dd111e',  
		'capability'     => 'edit_theme_options',
		'sanitize_callback' => 'sanitize_text_field',
		'priority' => 2,
    ));
	$wp_customize->add_control(new Chromax_Predefine_Color_Control($wp_customize,'chromax_predefine_color',
	array(
        'section' => 'color_scheme',
		'label' => __('Color','chromax-pro'),
			'type' => 'radio',	
			'choices' => array(
				'#dd111e' => '#dd111e',
				'#0476D0' => '#0476D0',
				'#6a2dec' => '#6a2dec',
				'#F79489' => '#F79489',
				'#3D5B59' => '#3D5B59',
				'#041F60' => '#041F60',
				'#167D7F' => '#167D7F',
				'#E1C340' => '#E1C340',
			)
		)
	));
	
	/*=========================================
	Custom Color
	=========================================*/
	$wp_customize->add_setting(
		'chromax_custom_color_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 3,
		)
	);

	$wp_customize->add_control(
	'chromax_custom_color_options',
		array(
			'type' => 'hidden',
			'label' => __('Custom Color','chromax-pro'),
			'section' => 'color_scheme',
		)
	);
	
	// Enable Custom Color
	$wp_customize->add_setting( 
		'chromax_enable_custom_color' , 
			array(
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'capability' => 'edit_theme_options',
			'priority' => 4,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_enable_custom_color', 
		array(
			'label'	      => esc_html__( 'Enable/Disable Custom Color ?', 'chromax-pro' ),
			'section'     => 'color_scheme',
			'type'        => 'checkbox'
		) 
	);	
	
	// Primary Color
	$wp_customize->add_setting(
	'chromax_primary_color', 
	array(
		'default' => '#dd111e',
		'capability' => 'edit_theme_options',
		'sanitize_callback' => 'sanitize_hex_color',
		'priority'  => 5,
    ));
	
	$wp_customize->add_control( 
		new WP_Customize_Color_Control
		($wp_customize, 
			'chromax_primary_color', 
			array(
				'label'      => __( 'Primary Color', 'chromax-pro'),
				'section'    => 'color_scheme',
			) 
		) 
	);
	
	// Secondary Color
	$wp_customize->add_setting(
	'chromax_secondary_color', 
	array(
		'default' => '#06416f',
		'capability' => 'edit_theme_options',
		'sanitize_callback' => 'sanitize_hex_color',
		'priority'  => 5,
    ));
	
	$wp_customize->add_control( 
		new WP_Customize_Color_Control
		($wp_customize, 
			'chromax_secondary_color', 
			array(
				'label'      => __( 'Secondary Color', 'chromax-pro'),
				'section'    => 'color_scheme',
			) 
		) 
	);
	
	
	/*=========================================
	Layout
	=========================================*/
	$wp_customize->add_setting(
		'chromax_theme_layout_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 6,
		)
	);

	$wp_customize->add_control(
	'chromax_theme_layout_options',
		array(
			'type' => 'hidden',
			'label' => __('Layout','chromax-pro'),
			'section' => 'color_scheme',
		)
	);
	
	// Layout
	$wp_customize->add_setting( 
		'chromax_theme_layout_option' , 
			array(
			'default' => 'wide-layout',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
		) 
	);

	$wp_customize->add_control(
	'chromax_theme_layout_option' , 
		array(
			'label'          => __( 'Select Page Layout', 'chromax-pro' ),
			'section'        => 'color_scheme',
			'type'           => 'select',
			'choices'        => 
			array(
				'wide-layout' 	=> __( 'Wide', 'chromax-pro' ),
				'boxed-layout' 	=> __( 'Boxed', 'chromax-pro' )
			) 
		) 
	);
	
	// Background Pattern // 
	$wp_customize->add_setting( 
		'chromax_theme_layout_style' , 
			array(
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'sanitize_text_field',
		) 
	);

	$wp_customize->add_control(new Chromax_Predefine_Pattern_Control($wp_customize,
	'chromax_theme_layout_style' , 
		array(
			'label'          => __( 'Background Pattern', 'chromax-pro' ),
			'section'        => 'color_scheme',
			'type'           => 'radio',
			'description'    => __( 'Pattern Only Work with Boxed', 'chromax-pro' ),
			'choices'        => 
			array(
				'1.png' => '1.png',
				'2.png' => '2.png',
				'3.png' => '3.png',
				'4.png' => '4.png',
				'5.png' => '5.png',
				'6.png' => '6.png',
				'7.png' => '7.png',
				'8.png' => '8.png',
			) 
		) 
	) );
	
	/*=========================================
	Front Color Switcher
	=========================================*/
	$wp_customize->add_setting(
		'chromax_front_color_switcher_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_front_color_switcher_options',
		array(
			'type' => 'hidden',
			'label' => __('Front Color Switcher','chromax-pro'),
			'section' => 'color_scheme',
		)
	);
	
	// Enable Front Color Switcher
	$wp_customize->add_setting( 
		'chromax_enable_front_color_switcher' , 
			array(
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'capability' => 'edit_theme_options',
			'priority' => 13,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_enable_front_color_switcher', 
		array(
			'label'	      => esc_html__( 'Enable/Disable Front Color Switcher ?', 'chromax-pro' ),
			'section'     => 'color_scheme',
			'type'        => 'checkbox'
		) 
	);
	
}

add_action( 'customize_register', 'chromax_color_scheme_customize_setting' );