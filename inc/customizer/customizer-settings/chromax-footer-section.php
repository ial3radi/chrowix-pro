<?php
function chromax_footer_customize_settings( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	// Footer Section Panel // 
	$wp_customize->add_panel( 
		'footer_options', 
		array(
			'priority'      => 34,
			'capability'    => 'edit_theme_options',
			'title'			=> __('Footer Options', 'chromax-pro'),
		) 
	);
	/*=========================================
	Footer Top
	=========================================*/	
	$wp_customize->add_section(
        'chromax_footer_top_options',
        array(
            'title' 		=> __('Footer Top','chromax-pro'),
			'panel'  		=> 'footer_options',
			'priority'      => 2,
		)
    );
	// Heading
	$wp_customize->add_setting(
		'chromax_footer_top_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
		)
	);

	$wp_customize->add_control(
	'chromax_footer_top_head',
		array(
			'type' => 'hidden',
			'label' => __('Footer Top','chromax-pro'),
			'section' => 'chromax_footer_top_options',
			'priority' => 2,
		)
	);
	
	// hide/show
	$wp_customize->add_setting( 
		'chromax_hs_footer_top' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 1,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_hs_footer_top', 
		array(
			'label'	      => esc_html__( 'Hide/Show ?', 'chromax-pro' ),
			'section'     => 'chromax_footer_top_options',
			'type'        => 'checkbox'
		) 
	);	
	
	
	// Content Head
	$wp_customize->add_setting(
		'chromax_footer_top_content_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
		)
	);

	$wp_customize->add_control(
	'chromax_footer_top_content_head',
		array(
			'type' => 'hidden',
			'label' => __('Content','chromax-pro'),
			'section' => 'chromax_footer_top_options',
		)
	);	
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_footer_top_ttl',
    	array(
	        'default'			=> __('Can You find Now','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_footer_top_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'chromax_footer_top_options',
			'type'           => 'text',
		)  
	);
	
	//  Subtitle // 
	$wp_customize->add_setting(
    	'chromax_footer_top_subttl',
    	array(
	        'default'			=> __("Build Your Ideal World — We're Ready!",'chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_footer_top_subttl',
		array(
		    'label'   => __('Subtitle','chromax-pro'),
		    'section' => 'chromax_footer_top_options',
			'type'           => 'text',
		)  
	);

	//  Button Label // 
	$wp_customize->add_setting(
    	'chromax_footer_top_btn_lbl',
    	array(
	        'default'			=> __('Start Today','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_footer_top_btn_lbl',
		array(
		    'label'   => __('Button Label','chromax-pro'),
		    'section' => 'chromax_footer_top_options',
			'type'           => 'text',
		)  
	);

	//  Button Link // 
	$wp_customize->add_setting(
    	'chromax_footer_top_btn_link',
    	array(
	        'default'			=> '#',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
			'priority' => 3,
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_footer_top_btn_link',
		array(
		    'label'   => __('Button Link','chromax-pro'),
		    'section' => 'chromax_footer_top_options',
			'type'           => 'text',
		)  
	);
	
	// Open New Tab
	$wp_customize->add_setting( 
		'chromax_footer_top_btn_target' , 
			array(
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 3,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_footer_top_btn_target', 
		array(
			'label'	      => esc_html__( 'Open in New Tab ?', 'chromax-pro' ),
			'section'     => 'chromax_footer_top_options',
			'type'        => 'checkbox'
		) 
	);	
	
	$wp_customize->add_setting( 
		'chromax_hs_footer_contact' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
			'priority' => 13,
		) 
	);
	
	$wp_customize->add_control(
	'chromax_hs_footer_contact', 
		array(
			'label'	      => esc_html__( 'Hide/Show Contact ?', 'chromax-pro' ),
			'section'     => 'chromax_footer_top_options',
			'type'        => 'checkbox'
		) 
	);	
	
	// icon // 
	$wp_customize->add_setting(
    	'chromax_footer_contact_icon',
    	array(
	        'default' => 'fal fa-phone-volume',
			'sanitize_callback' => 'sanitize_text_field',
			'capability' => 'edit_theme_options',
		)
	);	

	$wp_customize->add_control(new Chromax_Icon_Picker_Control($wp_customize, 
		'chromax_footer_contact_icon',
		array(
		    'label'   		=> __('Contact Icon','chromax-pro'),
		    'section' 		=> 'chromax_footer_top_options',
			'iconset' => 'fa',
			
		))  
	);
	
	// Title // 
	$wp_customize->add_setting(
    	'chromax_footer_contact_ttl',
    	array(
	        'default'			=> __('Call Us Now','chromax-pro'),
			'sanitize_callback' => 'chromax_sanitize_text',
			'capability' => 'edit_theme_options',
			'transport'         => $selective_refresh,
			'priority' => 9,
		)
	);	

	$wp_customize->add_control( 
		'chromax_footer_contact_ttl',
		array(
		    'label'   		=> __('Contact Title','chromax-pro'),
		    'section' 		=> 'chromax_footer_top_options',
			'type'		 =>	'text'
		)  
	);
	
	// Text // 
	$wp_customize->add_setting(
    	'chromax_footer_contact_txt',
    	array(
			'default'			=> '<a href="tel:(415)755-7890">(415) 755-7890</a>',
			'sanitize_callback' => 'chromax_sanitize_html',
			'capability' => 'edit_theme_options',
			'transport'         => $selective_refresh,
			'priority' => 10,
		)
	);	

	$wp_customize->add_control( 
		'chromax_footer_contact_txt',
		array(
		    'label'   		=> __('Contact Text','chromax-pro'),
		    'section' 		=> 'chromax_footer_top_options',
			'type'		 =>	'text'
		)  
	);

	/*=========================================
	Footer Widget
	=========================================*/
	$wp_customize->add_section(
        'chromax_footer_widget',
        array(
            'title' 		=> __('Footer Widget','chromax-pro'),
			'panel'  		=> 'footer_options',
			'priority'      => 3,
		)
    );
	
	// Heading
	$wp_customize->add_setting(
		'chromax_footer_mid_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
		)
	);

	$wp_customize->add_control(
	'chromax_footer_mid_head',
		array(
			'type' => 'hidden',
			'label' => __('Footer Middle','chromax-pro'),
			'section' => 'chromax_footer_widget',
			'priority'  => 1,
		)
	);
	
	//  Title // 
	$wp_customize->add_setting(
    	'chromax_footer_mid_ttl',
    	array(
	        'default'			=> __('LET’S GET In TOUCH','chromax-pro'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
			'transport'         => $selective_refresh
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_footer_mid_ttl',
		array(
		    'label'   => __('Title','chromax-pro'),
		    'section' => 'chromax_footer_widget',
			'type'           => 'text',
			'priority' => 1,
		)  
	);
	
	//  Button Link // 
	$wp_customize->add_setting(
    	'chromax_footer_mid_link',
    	array(
	        'default'			=> '#',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_url',
		)
	);	
	
	$wp_customize->add_control( 
		'chromax_footer_mid_link',
		array(
		    'label'   => __('Button Link','chromax-pro'),
		    'section' => 'chromax_footer_widget',
			'type'           => 'text',
			'priority' => 1,
		)  
	);
	
	// Open New Tab
	$wp_customize->add_setting( 
		'chromax_footer_mid_target' , 
			array(
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_checkbox',
		) 
	);
	
	$wp_customize->add_control(
	'chromax_footer_mid_target', 
		array(
			'label'	      => esc_html__( 'Open in New Tab ?', 'chromax-pro' ),
			'section'     => 'chromax_footer_widget',
			'type'        => 'checkbox',
			'priority' => 1,
		) 
	);	
	
	// Heading
	$wp_customize->add_setting(
		'chromax_footer_widget_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
		)
	);

	$wp_customize->add_control(
	'chromax_footer_widget_head',
		array(
			'type' => 'hidden',
			'label' => __('Footer Widget','chromax-pro'),
			'section' => 'chromax_footer_widget',
			'priority'  => 1,
		)
	);
	
	
	// column // 
	$wp_customize->add_setting(
    	'chromax_footer_widget_column',
    	array(
	        'default'			=> '4',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_select',
			'priority' => 3,
		)
	);	

	$wp_customize->add_control(
		'chromax_footer_widget_column',
		array(
		    'label'   		=> __('Select Widget Column','chromax-pro'),
		    'section' 		=> 'chromax_footer_widget',
			'type'			=> 'select',
			'choices'        => 
			array(
				'' => __( 'None', 'chromax-pro' ),
				'1' => __( '1 Column', 'chromax-pro' ),
				'2' => __( '2 Column', 'chromax-pro' ),
				'3' => __( '3 Column', 'chromax-pro' ),
				'4' => __( '4 Column', 'chromax-pro' )
			) 
		) 
	);
	
	
	/*=========================================
	Footer Copright
	=========================================*/
	$wp_customize->add_section(
        'chromax_footer_copyright',
        array(
            'title' 		=> __('Footer Copright','chromax-pro'),
			'panel'  		=> 'footer_options',
			'priority'      => 4,
		)
    );
	
	// Heading
	$wp_customize->add_setting(
		'chromax_footer_copyright_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
		)
	);

	$wp_customize->add_control(
	'chromax_footer_copyright_head',
		array(
			'type' => 'hidden',
			'label' => __('Setting','chromax-pro'),
			'section' => 'chromax_footer_copyright',
			'priority'  => 1,
		)
	);
	

	// Style // 
	$wp_customize->add_setting(
    	'chromax_footer_cp_style',
    	array(
	        'default'			=> '1',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_select',
		)
	);	

	$wp_customize->add_control(
		'chromax_footer_cp_style',
		array(
		    'label'   		=> __('Style','chromax-pro'),
		    'section' 		=> 'chromax_footer_copyright',
			'type'			=> 'select',
			'priority'  => 3,
			'choices'        => 
			array(
				'1' => __( 'Style 1', 'chromax-pro' ),
				'2' => __( 'Style 2', 'chromax-pro' )
			) 
		) 
	);
	
	
	// Heading
	$wp_customize->add_setting(
		'chromax_footer_copyright_first_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
		)
	);

	$wp_customize->add_control(
	'chromax_footer_copyright_first_head',
		array(
			'type' => 'hidden',
			'label' => __('Copyright','chromax-pro'),
			'section' => 'chromax_footer_copyright',
			'priority'  => 3,
		)
	);
	
	// footer third text // 
	$chromax_copyright = esc_html__('Copyright &copy; [current_year] [site_title] | Powered by [theme_author]', 'chromax-pro' );
	$wp_customize->add_setting(
    	'chromax_footer_copyright_text',
    	array(
			'default' => $chromax_copyright,
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_html',
		)
	);	

	$wp_customize->add_control( 
		'chromax_footer_copyright_text',
		array(
		    'label'   		=> __('Copyright','chromax-pro'),
		    'section'		=> 'chromax_footer_copyright',
			'type' 			=> 'textarea',
			'priority'      => 4,
		)  
	);	
	
	
	// Heading
	$wp_customize->add_setting(
		'chromax_footer_copyright_menu_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
		)
	);

	$wp_customize->add_control(
	'chromax_footer_copyright_menu_head',
		array(
			'type' => 'hidden',
			'label' => __('Menu (Assign Footer Menu)','chromax-pro'),
			'section' => 'chromax_footer_copyright',
			'priority'  => 5,
		)
	);
	
	/*=========================================
	Footer Background
	=========================================*/
	$wp_customize->add_section(
        'footer_background_options',
        array(
            'title' 		=> __('Footer Background','chromax-pro'),
			'panel'  		=> 'footer_options',
			'priority'      => 4,
		)
    );
	
	
	//  Footer Background Color
	$wp_customize->add_setting(
	'chromax_footer_bg_color', 
	array(
		'capability' => 'edit_theme_options',
		'sanitize_callback' => 'sanitize_text_field',
		'default' => '#222222'
    ));
	
	$wp_customize->add_control( 
		new WP_Customize_Color_Control
		($wp_customize, 
			'chromax_footer_bg_color', 
			array(
				'label'      => __( 'Footer Background Color', 'chromax-pro' ),
				'section'    => 'footer_background_options',
			) 
		) 
	);
}
add_action( 'customize_register', 'chromax_footer_customize_settings' );