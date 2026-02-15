<?php
function chromax_testimonial_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Testimonial  Section
	=========================================*/
	$wp_customize->add_section(
		'testimonial_options', array(
			'title' => esc_html__( 'Testimonial Section', 'chromax-pro' ),
			'priority' => 9,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Header  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_testimonial_header_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 1,
		)
	);

	$wp_customize->add_control(
	'chromax_testimonial_header_options',
		array(
			'type' => 'hidden',
			'label' => __('Header','chromax-pro'),
			'section' => 'testimonial_options',
		)
	);
	
	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_testimonial_ttl',
    	array(
	        'default'			=> __('Client Testimonials','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 2,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_testimonial_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'testimonial_options',
			'type'           => 'text',
		)  
	);
	
	
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_testimonial_subttl',
    	array(
	        'default'			=> __('Expert strategies, proven SEO Success','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_testimonial_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'testimonial_options',
			'type'           => 'text',
		)  
	);
	
	
	//  Content
	if ( class_exists( 'Chromax_Page_Editor' ) ) {
		$wp_customize->add_setting(
			'chromax_testimonial_content', array(
				'default' => '<div class="arrows" data-background="'.esc_url(get_template_directory_uri()) .'/assets/images/pattern-arrow.svg"></div>
                                <div class="content">
                                    <div class="talk"><span class="bounce-text" data-bounce-color="#000">Lets Talk</span> <img src="'.esc_url(get_template_directory_uri()) .'/assets/images/hand-shake.png" alt="" /></div>
                                    <!-- Button Box -->
                                    <div class="buttons">
                                        <a href="#" class="dt-btn dt-btn-secondary">Contact Us</a>
                                    </div>
                                </div>',
				'sanitize_callback' => 'wp_kses_post',
				'priority' => 3,
				
			)
		);

		$wp_customize->add_control(
			new Chromax_Page_Editor(
				$wp_customize, 'chromax_testimonial_content', array(
					'label' => esc_html__( 'Content', 'chromax-pro' ),
					'section' => 'testimonial_options',
					'needsync' => true,
				)
			)
		);
	}
	
	//  Description // 
	$wp_customize->add_setting(
    	'chromax_testimonial_text',
    	array(
	        'default'			=> __('Our mission is to empower businesses of all sizes to thrive <br> in a changing marketplace.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_testimonial_text',
		array(
		    'label'   => __('Description','chromax-pro'),
		    'section' => 'testimonial_options',
			'type'           => 'textarea',
		)  
	);
	
	
	/*=========================================
	Content  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_testimonial_content_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
	'chromax_testimonial_content_options',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'testimonial_options',
		)
	);
	
	
	//  Content
	if ( class_exists( 'Chromax_Page_Editor' ) ) {
		$wp_customize->add_setting(
			'chromax_testimonial_rating_content', array(
				'default' => '<div class="testimonial-rating-outer">
                                <div class="testimonial-rating">4.9</div>
                                <div class="testimonial-authors">
                                    <ul>
                                        <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-1.png" alt=""></li>
                                        <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-2.png" alt=""></li>
                                        <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-3.png" alt=""></li>
                                        <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-4.png" alt=""></li>
                                    </ul>
                                    <div class="testimonial-reviews">
                                        Our Client <br> (5k + Reviews)
                                    </div>
                                </div>
                                <h4 class="testimonial-title">Customer experiences that speak for themselves</h4>
                                <!-- Button Box -->
                                <div class="dt-mt-5 dt-text-center">
                                    <a href="#" class="dt-btn dt-btn-secondary">Book Now</a>
                                </div>
                            </div>',
				'sanitize_callback' => 'wp_kses_post',
				'priority' => 5,
				
			)
		);

		$wp_customize->add_control(
			new Chromax_Page_Editor(
				$wp_customize, 'chromax_testimonial_rating_content', array(
					'label' => esc_html__( 'Rating Content', 'chromax-pro' ),
					'section' => 'testimonial_options',
					'needsync' => true,
				)
			)
		);
	}
	
	// Testimonial 
		$wp_customize->add_setting( 'chromax_testimonial_option', 
			array(
			 'sanitize_callback' => 'chromax_repeater_sanitize',
			 'priority' => 5,
			  'default' => chromax_testimonial_options_default()
			)
		);
		
		$wp_customize->add_control( 
			new Chromax_Repeater( $wp_customize, 
				'chromax_testimonial_option', 
					array(
						'label'   => esc_html__('Testimonial','chromax-pro'),
						'section' => 'testimonial_options',
						'add_field_label'                   => esc_html__( 'Add New Testimonial', 'chromax-pro' ),
						'item_name'                         => esc_html__( 'Testimonial', 'chromax-pro' ),
						
						'customizer_repeater_title_control' => true,
						'customizer_repeater_subtitle_control' => true,
						'customizer_repeater_text_control' => true,
						'customizer_repeater_link_control' => true,
						'customizer_repeater_image_control' => true,
						'customizer_repeater_repeater_control' => true,
					) 
				) 
			);
	
	/*=========================================
	Testimonial After Before
	=========================================*/
	$wp_customize->add_setting(
		'chromax_testimonial_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_testimonial_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'testimonial_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_testimonial_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_testimonial_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'testimonial_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_testimonial_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_testimonial_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'testimonial_options',
		)
	);
	
}
add_action( 'customize_register', 'chromax_testimonial_customize_setting' );