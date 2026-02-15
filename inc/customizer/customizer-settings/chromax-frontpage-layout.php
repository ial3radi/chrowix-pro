<?php
function chromax_layout_options_customize( $wp_customize ){

	/* layout manager section */
	$wp_customize->add_section( 'frontpage_layout' , array(
		'title'      => __('Frontpage Layout', 'chromax-pro'),
		'priority'       => 39,
   	) );
	
	/*=========================================
	Frontpage
	=========================================*/
	$wp_customize->add_setting(
		'frontpage_layout_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'chromax_sanitize_text',
		)
	);

	$wp_customize->add_control(
	'frontpage_layout_head',
		array(
			'type' => 'hidden',
			'label' => __('Frontpage Layout','chromax-pro'),
			'section' => 'frontpage_layout',
			'priority'  => 1,
		)
	);
	
	 $wp_customize->add_setting( 
		'chromax_frontpage_layout' , 
			array(
			'default'   => array(
							'slider_option',
							'info_option',
							'about_option',
							'service_option',
							'portfolio_option',
							'marquee_option',
							'sponsor_option',
							'why_choose_option',
							'testimonial_option',
							'achivement_option',
							'work_option',
							'offer_option',
							'offer2_option',
							'gallery_option',
							'faq_option',
							'pricing_option',
							'cta_option',
							'product_option',
							'blog_option'
						),
		'sanitize_callback' => 'chromax_sanitize_sortable',
		) 
	);
	
	$wp_customize->add_control( 
	new Chromax_Control_Sortable( $wp_customize, 'chromax_frontpage_layout', 
		array(
			'label'      => __( 'Frontpage Layout', 'chromax-pro' ),
			'section'     => 'frontpage_layout',
			'priority'      => 2,
			'choices'     => array(
				'slider_option'   => __( 'Slider Section', 'chromax-pro' ),
				'info_option'     => __( 'Info Section', 'chromax-pro' ),
				'about_option'     => __( 'About Section', 'chromax-pro' ),
				'service_option'   => __( 'Service Section', 'chromax-pro' ),
				'portfolio_option'     => __( 'Portfolio Section', 'chromax-pro' ),
				'marquee_option'     => __( 'Marquee Section', 'chromax-pro'),
				'sponsor_option'     => __( 'Sponsor Section', 'chromax-pro' ),
				'why_choose_option'     => __( 'Why Choose Section', 'chromax-pro' ),
				'testimonial_option'     => __( 'Testimonial Section', 'chromax-pro' ),
				'achivement_option'     => __( 'Achivement Section', 'chromax-pro' ),
				'work_option'     => __( 'Work Section', 'chromax-pro' ),
				'offer_option'   => __( 'Offer Section', 'chromax-pro' ),
				'offer2_option'   => __( 'Offer 2 Section', 'chromax-pro' ),
				'gallery_option'     => __( 'Gallery Section', 'chromax-pro' ),
				'faq_option'     => __( 'FAQ Section', 'chromax-pro' ),
				'pricing_option'     => __( 'Pricing Section', 'chromax-pro' ),
				'cta_option'     => __( 'CTA Section', 'chromax-pro'),  
				'product_option'     => __( 'Product Section', 'chromax-pro' ),
				'blog_option'     => __( 'Blog Section', 'chromax-pro' ),
				'about2_option'     => __( 'About 2 Section', 'chromax-pro' ),
				'marquee2_option'     => __( 'Marquee 2 Section', 'chromax-pro'),
				'timeline_option'     => __( 'Timeline Section', 'chromax-pro' ),
				'team_option'     => __( 'Team Section', 'chromax-pro' ),
				'contact_form_option'   => __( 'Contact Form Section', 'chromax-pro' ),
				 'map_option'   => __( 'Map Section', 'chromax-pro' ),
				 'location_option'   => __( 'Location Section', 'chromax-pro' )
			),
		) ) 
	);	
	
}
add_action( 'customize_register', 'chromax_layout_options_customize' );