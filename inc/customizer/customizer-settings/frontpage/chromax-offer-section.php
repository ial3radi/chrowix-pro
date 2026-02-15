<?php
function chromax_offer_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Offer  Section
	=========================================*/
	$wp_customize->add_section(
		'offer_options', array(
			'title' => esc_html__( 'Offer Section', 'chromax-pro' ),
			'priority' => 12,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_offer_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_offer_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'offer_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_offer_ttl',
    	array(
	        'default'			=> __('What can we offer','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_offer_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'offer_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_offer_subttl',
    	array(
	        'default'			=> __("Services we're offering",'chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_offer_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'offer_options',
			'type'           => 'text',
		)  
	);
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_offer_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_offer_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'offer_options',
		)
	);
	
	// Offer 
		$wp_customize->add_setting( 'chromax_offer_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_offer_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_offer_option', 
					array(
						'label'   => esc_html__('Offer','chromax-pro'),
						'section' => 'offer_options',
						'add_field_label'                   => esc_html__( 'Add New Offer', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Offer', 'chromax-pro' ),
						
						'customizer_repeater_icon_control' => true,
						'customizer_repeater_image_control' => true,
						'customizer_repeater_title_control' => true,
						'customizer_repeater_text_control' => true,
						'customizer_repeater_link_control' => true
					) 
				) 
			);
	
	//  Content
	if ( class_exists( 'Chromax_Page_Editor' ) ) {
		$wp_customize->add_setting(
			'chromax_offer_award_content', array(
				'default' => '<div class="step-award-box">
                                    <div class="step-award-count"><span class="odometer" data-count="100"></span>+</div>
                                    <span class="step-award-subtitle">Award Winning</span>
                                </div>',
				'sanitize_callback' => 'wp_kses_post',
				'priority' => 5,
				
			)
		);

		$wp_customize->add_control(
			new Chromax_Page_Editor(
				$wp_customize, 'chromax_offer_award_content', array(
					'label' => esc_html__( 'Award Content', 'chromax-pro' ),
					'section' => 'offer_options',
					'needsync' => true,
				)
			)
		);
	}

	/*=========================================
	Offer After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_offer_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_offer_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'offer_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_offer_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_offer_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'offer_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_offer_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_offer_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'offer_options',
		)
	);
}
add_action( 'customize_register', 'chromax_offer_customize_setting' );