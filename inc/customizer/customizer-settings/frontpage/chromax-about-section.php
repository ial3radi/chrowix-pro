<?php
function chromax_about_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	About  Section
	=========================================*/
	$wp_customize->add_section(
		'about_options', array(
			'title' => esc_html__( 'About Section', 'chromax-pro' ),
			'priority' => 3,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Left  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_about_left_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 5,
		)
	);

	$wp_customize->add_control(
	'chromax_about_left_options',
		array(
			'type' => 'hidden',
			'label' => __('Left Content','chromax-pro'),
			'section' => 'about_options',
		)
	);
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_about_left_ttl',
    	array(
	        'default'			=> __('About us our company','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_about_left_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'about_options',
			'type'           => 'text',
		)  
	);
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_about_left_subttl',
    	array(
	        'default'			=> __('You Choose Best Service For our IT Company','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 7,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_about_left_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'about_options',
			'type'           => 'textarea',
		)  
	);
	//  Content
	if ( class_exists( 'Chromax_Page_Editor' ) ) {
		$wp_customize->add_setting(
			'chromax_about_left_content', array(
				'default' => '<div class="about-experiance" data-background="'.esc_url(get_template_directory_uri()) .'/assets/images/about-experiance.jpg">
                                    <strong>30</strong>
                                    <span>Year Of Working <br> Experience</span>
                                </div>
                                <div class="title">Transform your online presence with IT website design.</div>
                                <div class="text">Renowned as the premier IT services company in the city, our organic nation stands out for its unparalleled expertise, commitment to excellence.</div>
                                <div class="about-buttons dt-mt-5">
                                    <a href="#" class="dt-btn dt-btn-primary">Discover More</a>
                                </div>',
				'sanitize_callback' => 'wp_kses_post',
				'priority' => 9,
				
			)
		);

		$wp_customize->add_control(
			new Chromax_Page_Editor(
				$wp_customize, 'chromax_about_left_content', array(
					'label' => esc_html__( 'Content', 'chromax-pro' ),
					'section' => 'about_options',
					'needsync' => true,
				)
			)
		);
	}

	/*=========================================
	Right  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_about_right_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 10,
		)
	);

	$wp_customize->add_control(
	'chromax_about_right_options',
		array(
			'type' => 'hidden',
			'label' => __('Right Content','chromax-pro'),
			'section' => 'about_options',
		)
	);
	
	//  Content
	if ( class_exists( 'Chromax_Page_Editor' ) ) {
		$wp_customize->add_setting(
			'chromax_about_right_content', array(
				'default' => '<div class="about-image">
                                    <img src="'.esc_url(get_template_directory_uri()) .'/assets/images/about-1.jpg" alt="" />
                                </div>
                                <div class="about-image-two">
                                    <img src="'.esc_url(get_template_directory_uri()) .'/assets/images/about-2.jpg" alt="" />
                                </div>
                                <div class="about-options">
                                    <div class="about-authors">
                                        <ul>
                                            <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-1.png" alt="" /></li>
                                            <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-2.png" alt="" /></li>
                                            <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-3.png" alt="" /></li>
                                            <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-4.png" alt="" /></li>
                                        </ul>
                                        <div class="about-reviews">
                                            25k+ <br> <span>Clients Review</span>
                                        </div>
                                    </div>
                                </div>',
				'sanitize_callback' => 'wp_kses_post',
				'priority' => 11,
				
			)
		);

		$wp_customize->add_control(
			new Chromax_Page_Editor(
				$wp_customize, 'chromax_about_right_content', array(
					'label' => esc_html__( 'Content', 'chromax-pro' ),
					'section' => 'about_options',
					'needsync' => true,
				)
			)
		);
	}
	
	/*=========================================
	Marquee Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_about_marquee_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'chromax_about_marquee_options',
		array(
			'type' => 'hidden',
			'label' => __('Marquee','chromax-pro'),
			'section' => 'about_options',
		)
	);
	
	// Hide / Show
	$wp_customize->add_setting( 
		'chromax_hs_about_marquee' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 13,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_hs_about_marquee', 
		array(
			'label'	      => esc_html__( 'Hide/Show ?', 'chromax-pro' ),
			'section'     => 'about_options',
			'type'        => 'checkbox'
		) 
	);		
	
	// Marquee 
	$wp_customize->add_setting( 'chromax_about_marquee_option', 
		array(
		 'sanitize_callback' => 'chromax_repeater_sanitize',
		 'priority' => 14,
		  'default' => chromax_marquee_options_default()
		)
	);
	
	$wp_customize->add_control( 
		new Chromax_Repeater( $wp_customize, 
			'chromax_about_marquee_option', 
				array(
					'label'   => esc_html__('Marquee','chromax-pro'),
					'section' => 'about_options',
					'add_field_label'                   => esc_html__( 'Add New Marquee', 'chromax-pro' ),
					'item_name'                         => esc_html__( 'Marquee', 'chromax-pro' ),
					
					'customizer_repeater_title_control' => true,
					'customizer_repeater_link_control' => true
				) 
			) 
		);
	
	/*=========================================
	About After Before
	=========================================*/
	$wp_customize->add_setting(
		'about_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'about_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'about_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_about_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_about_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'about_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_about_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_about_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'about_options',
		)
	);
}

add_action( 'customize_register', 'chromax_about_customize_setting' );