<?php
function chromax_about2_customize_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	About 2  Section
	=========================================*/
	$wp_customize->add_section(
		'about2_options', array(
			'title' => esc_html__( 'About 2 Section', 'chromax-pro' ),
			'priority' => 19,
			'panel' => 'chromax_frontpage_options',
		)
	);
	
	/*=========================================
	Left  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_about2_left_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 5,
		)
	);

	$wp_customize->add_control(
	'chromax_about2_left_options',
		array(
			'type' => 'hidden',
			'label' => __('Left Content','chromax-pro'),
			'section' => 'about2_options',
		)
	);
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_about2_left_ttl',
    	array(
	        'default'			=> __('Expertise areas','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_about2_left_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'about2_options',
			'type'           => 'text',
		)  
	);
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_about2_left_subttl',
    	array(
	        'default'			=> __('Build Smart, <i>Scalable Portals</i> with Cost-Efficient, <span>Cutting-Edge</span> Tech Solutions that <strong>Deliver.</strong>','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 7,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_about2_left_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'about2_options',
			'type'           => 'textarea',
		)  
	);
	//  Content
	if ( class_exists( 'Chromax_Page_Editor' ) ) {
		$wp_customize->add_setting(
			'chromax_about2_left_content', array(
				'default' => '<a href="https://www.youtube.com/watch?v=kxPCFljwJws" class="video-box dt_lightbox_img"><span><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/play.png" alt="" /><i class="ripple"></i></span></a>
                                <div class="about-video">
                                    <img src="'.esc_url(get_template_directory_uri()) .'/assets/images/about-3.jpg" alt="" />
                                </div>',
				'sanitize_callback' => 'wp_kses_post',
				'priority' => 9,
				
			)
		);

		$wp_customize->add_control(
			new Chromax_Page_Editor(
				$wp_customize, 'chromax_about2_left_content', array(
					'label' => esc_html__( 'Content', 'chromax-pro' ),
					'section' => 'about2_options',
					'needsync' => true,
				)
			)
		);
	}

	/*=========================================
	Right  Section
	=========================================*/
	$wp_customize->add_setting(
		'chromax_about2_right_options'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 10,
		)
	);

	$wp_customize->add_control(
	'chromax_about2_right_options',
		array(
			'type' => 'hidden',
			'label' => __('Right Content','chromax-pro'),
			'section' => 'about2_options',
		)
	);
	
	//  Image // 
    $wp_customize->add_setting( 
    	'chromax_about2_right_img' , 
    	array(
			'default' 			=> esc_url(get_template_directory_uri() .'/assets/images/about-4.jpg'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',	
			'priority' => 17,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'chromax_about2_right_img' ,
		array(
			'label'          => esc_html__( 'Image', 'chromax-pro'),
			'section'        => 'about2_options',
		) 
	));
	
	//  Text // 
	$wp_customize->add_setting(
    	'chromax_about2_right_text',
    	array(
	        'default'			=> __('A passionate team of designers, developers, project managers, and digital marketers committed to turning ideas into impactful digital experiences.','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 17,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_about2_right_text',
		array(
		    'label'   => __('Text','chromax-pro'),
		    'section' => 'about2_options',
			'type'           => 'textarea',
		)  
	);
	
	//  Content
	if ( class_exists( 'Chromax_Page_Editor' ) ) {
		$wp_customize->add_setting(
			'chromax_about2_right_content', array(
				'default' => '<div class="skills">
                                    <div class="skill-item">
                                        <div class="skill-title">Our Capabilities</div>
                                        <div class="skill-bar">
                                            <div class="skill-bar-inner">
                                                <div class="skill-bar-line progress-line" data-width="70">
                                                    <div class="skill-percentage"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="skill-count-box count-box"><span class="count-text" data-speed="2000" data-stop="70">0</span>%</div>
                                    </div>
                                    <div class="skill-item">
                                        <div class="skill-title">Our Responsible</div>
                                        <div class="skill-bar">
                                            <div class="skill-bar-inner">
                                                <div class="skill-bar-line progress-line" data-width="80">
                                                    <div class="skill-percentage"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="skill-count-box count-box"><span class="count-text" data-speed="2000" data-stop="80">0</span>%</div>
                                    </div>
                                </div>
                                <div class="about-buttons dt-mt-6">
                                    <a href="#" class="dt-btn dt-btn-secondary">About More</a>
                                </div>',
				'sanitize_callback' => 'wp_kses_post',
				'priority' => 17,
				
			)
		);

		$wp_customize->add_control(
			new Chromax_Page_Editor(
				$wp_customize, 'chromax_about2_right_content', array(
					'label' => esc_html__( 'Content', 'chromax-pro' ),
					'section' => 'about2_options',
					'needsync' => true,
				)
			)
		);
	}
	
	/*=========================================
	About 2 After Before
	=========================================*/
	$wp_customize->add_setting(
		'about2_option_before_after'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'about2_option_before_after',
		array(
			'type' => 'hidden',
			'label' => __('Before / After Content','chromax-pro'),
			'section' => 'about2_options',
		)
	);
	
	// Before
	$wp_customize->add_setting(
	'chromax_about2_option_before',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 13,
		)
	);
		
	$wp_customize->add_control(
	'chromax_about2_option_before',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For Before Section','chromax-pro'),
			'section'	=> 'about2_options',
		)
	);	
	
	// After
	$wp_customize->add_setting(
	'chromax_about2_option_after',
		array(
			'default' => '0',
			'capability' => 'edit_theme_options',
			'sanitize_callback'	=> 'chromax_sanitize_integer',
			'priority' => 14,
		)
	);
		
	$wp_customize->add_control(
	'chromax_about2_option_after',
		array(
			'type'	=> 'dropdown-pages',
			'allow_addition' => true,
			'label'	=> __('Select Page For After Section','chromax-pro'),
			'section'	=> 'about2_options',
		)
	);
}

add_action( 'customize_register', 'chromax_about2_customize_setting' );