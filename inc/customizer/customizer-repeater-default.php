<?php
/*
 *
 * Social Icon
 */
function chromax_get_social_icon_default() {
	return apply_filters(
		'chromax_get_social_icon_default', json_encode(
				 array(
				array(
					'icon_value'	  =>  esc_html__( 'fab fa-facebook-f', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'customizer_repeater_header_social_001',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fab fa-google-plus-g', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'customizer_repeater_header_social_002',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fab fa-x-twitter', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'customizer_repeater_header_social_003',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fab fa-linkedin-in', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'customizer_repeater_header_social_004',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fab fa-tiktok', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'customizer_repeater_header_social_005',
				)
			)
		)
	);
}

/*
 *
 * Slider Default
 */
 function chromax_slider_options_default() {
	return apply_filters(
		'chromax_slider_options_default', json_encode(
				 array(
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/slider01.jpg'),
					'title'           => esc_html__( 'Welcome to IT Solutions !', 'chromax-pro' ),
					'subtitle'         => esc_html__( 'Affordable Big IT & Technology <span class="text-primary">Solutions</span>', 'chromax-pro' ),
					'text'            => esc_html__( 'The goal of IT services is to provide efficient and effective technology solutions that help businesses achieve their objectives.', 'chromax-pro' ),
					'text2'	  =>  esc_html__( 'Get Started', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'button_second'	  =>  esc_html__( 'Learn More', 'chromax-pro' ),
					'link2'	  =>  esc_html__( '#', 'chromax-pro' ),
					'icon_value' => 'fas fa-play',
					'subtitle3'         => esc_html__( 'Watch Video', 'chromax-pro' ),					
					'link3'	  =>  esc_html__( 'https://youtu.be/MLpWrANjFbI', 'chromax-pro' ),
					"slide_align" => "left", 
					'id'              => 'chromax_customizer_repeater_slider_001',
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/slider02.jpg'),
					'title'           => esc_html__( 'We’re 100% Trusted Agency', 'chromax-pro' ),
					'subtitle'         => esc_html__( 'Bridging the Gap in Your IT <span class="text-primary">Solutions</span>', 'chromax-pro' ),
					'text'            => esc_html__( 'The goal of IT services is to provide efficient and effective technology solutions that help businesses achieve their objectives.', 'chromax-pro' ),
					'text2'	  =>  esc_html__( 'Get Started', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'button_second'	  =>  esc_html__( 'Learn More', 'chromax-pro' ),
					'link2'	  =>  esc_html__( '#', 'chromax-pro' ),
					'icon_value' => 'fas fa-play', 
					'subtitle3'         => esc_html__( 'Watch Video', 'chromax-pro' ),
					'link3'	  =>  esc_html__( 'https://youtu.be/MLpWrANjFbI', 'chromax-pro' ),
					"slide_align" => "center", 
					'id'              => 'chromax_customizer_repeater_slider_002',
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/slider03.jpg'),
					'title'           => esc_html__( 'Experience the best IT Solution', 'chromax-pro' ),
					'subtitle'         => esc_html__( 'Affordable Big IT & Technology <span class="text-primary">Solutions</span>', 'chromax-pro' ),
					'text'            => esc_html__( 'The goal of IT services is to provide efficient and effective technology solutions that help businesses achieve their objectives.', 'chromax-pro' ),
					'text2'	  =>  esc_html__( 'Get Started', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'button_second'	  =>  esc_html__( 'Learn More', 'chromax-pro' ),
					'link2'	  =>  esc_html__( '#', 'chromax-pro' ),
					'icon_value' => 'fas fa-play', 
					'subtitle3'         => esc_html__( 'Watch Video', 'chromax-pro' ),
					'link3'	  =>  esc_html__( 'https://youtu.be/MLpWrANjFbI', 'chromax-pro' ),
					"slide_align" => "right", 
					'id'              => 'chromax_customizer_repeater_slider_003',
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/slider04.jpg'),
					'title'           => esc_html__( 'Welcome! Growing Your Business Today', 'chromax-pro' ),
					'subtitle'         => esc_html__( 'Affordable Big IT & Technology <span class="text-primary">Solutions</span>', 'chromax-pro' ),
					'text'            => esc_html__( 'The goal of IT services is to provide efficient and effective technology solutions that help businesses achieve their objectives.', 'chromax-pro' ),
					'text2'	  =>  esc_html__( 'Get Started', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'button_second'	  =>  esc_html__( 'Learn More', 'chromax-pro' ),
					'link2'	  =>  esc_html__( '#', 'chromax-pro' ),
					'icon_value' => 'fas fa-play',
					'subtitle3'         => esc_html__( 'Watch Video', 'chromax-pro' ),					
					'link3'	  =>  esc_html__( 'https://youtu.be/MLpWrANjFbI', 'chromax-pro' ),
					"slide_align" => "left", 
					'id'              => 'chromax_customizer_repeater_slider_004',
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/slider05.jpg'),
					'title'           => esc_html__( 'Best For Your Success', 'chromax-pro' ),
					'subtitle'         => esc_html__( 'Bridging the Gap in Your IT <span class="text-primary">Solutions</span>', 'chromax-pro' ),
					'text'            => esc_html__( 'The goal of IT services is to provide efficient and effective technology solutions that help businesses achieve their objectives.', 'chromax-pro' ),
					'text2'	  =>  esc_html__( 'Get Started', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'button_second'	  =>  esc_html__( 'Learn More', 'chromax-pro' ),
					'link2'	  =>  esc_html__( '#', 'chromax-pro' ),
					'icon_value' => 'fas fa-play', 
					'subtitle3'         => esc_html__( 'Watch Video', 'chromax-pro' ),
					'link3'	  =>  esc_html__( 'https://youtu.be/MLpWrANjFbI', 'chromax-pro' ),
					"slide_align" => "center", 
					'id'              => 'chromax_customizer_repeater_slider_005',
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/slider06.jpg'),
					'title'           => esc_html__( 'Our Vision to Grow Better', 'chromax-pro' ),
					'subtitle'         => esc_html__( 'Affordable Big IT & Technology <span class="text-primary">Solutions</span>', 'chromax-pro' ),
					'text'            => esc_html__( 'The goal of IT services is to provide efficient and effective technology solutions that help businesses achieve their objectives.', 'chromax-pro' ),
					'text2'	  =>  esc_html__( 'Get Started', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'button_second'	  =>  esc_html__( 'Learn More', 'chromax-pro' ),
					'link2'	  =>  esc_html__( '#', 'chromax-pro' ),
					'icon_value' => 'fas fa-play', 
					'subtitle3'         => esc_html__( 'Watch Video', 'chromax-pro' ),
					'link3'	  =>  esc_html__( 'https://youtu.be/MLpWrANjFbI', 'chromax-pro' ),
					"slide_align" => "right", 
					'id'              => 'chromax_customizer_repeater_slider_006',
				)
			)
		)
	);
}

/*
 *
 * Chromax Information Default
 */
 function chromax_information_options_default() {
	return apply_filters(
		'chromax_information_options_default', json_encode(
				 array(
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/services01.jpg'),
					'icon_value'       => 'fas fa-compass',
					'title'           => esc_html__( 'Tech Innovation', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Developing a comprehensive IT strategy that aligns.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_information_001'					
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/services02.jpg'),
					'icon_value'       => 'fas fa-users',
					'title'           => esc_html__( 'Market Analysis', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Developing a comprehensive IT strategy that aligns.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_information_002'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/services03.jpg'),
					'icon_value'       => 'fas fa-life-ring',
					'title'           => esc_html__( 'Web & App Design', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Developing a comprehensive IT strategy that aligns.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_information_003'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/services04.jpg'),
					'icon_value'       => 'fas fa-chart-pie',
					'title'           => esc_html__( 'Data Security', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Developing a comprehensive IT strategy that aligns.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_information_004'	
				)
			)
		)
	);
}


/*
 *
 * Marquee Default
 */
 function chromax_marquee_options_default() {
	return apply_filters(
		'chromax_marquee_options_default', json_encode(
				 array(
				array(
					'title'           => esc_html__( 'Marketing', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_marquee_001',
				),
				array(
					'title'           => esc_html__( 'Finance Advisor', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_marquee_002',
				),
				array(
					'title'           => esc_html__( 'Investment', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_marquee_003',
				),
				array(
					'title'           => esc_html__( 'Target', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_marquee_004',
				)
			)
		)
	);
}

/*
 *
 * Marquee Default
 */
 function chromax_marquee2_options_default() {
	return apply_filters(
		'chromax_marquee2_options_default', json_encode(
				 array(
				array(
					'title'           => esc_html__( 'Transform ideas into reality', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_marquee2_001',
				),
				array(
					'title'           => esc_html__( 'Inspired with creativity', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_marquee2_002',
				),
				array(
					'title'           => esc_html__( 'Unlock the potential', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_marquee2_003',
				),
				array(
					'title'           => esc_html__( 'Design & development craft', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_marquee2_004',
				)
			)
		)
	);
}

/*
 *
 * Chromax Service Default
 */
 function chromax_service_options_default() {
	return apply_filters(
		'chromax_service_options_default', json_encode(
				 array(
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/services01.jpg'),
					'icon_value'       => 'fas fa-compass',
					'title'           => esc_html__( 'Tech Innovation', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'We are web designers, developers, project managers.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_service_001'					
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/services02.jpg'),
					'icon_value'       => 'fas fa-users',
					'title'           => esc_html__( 'Market Analysis', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'We are web designers, developers, project managers.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_service_002'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/services03.jpg'),
					'icon_value'       => 'fas fa-life-ring',
					'title'           => esc_html__( 'Web & App Design', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'We are web designers, developers, project managers.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_service_003'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/services04.jpg'),
					'icon_value'       => 'fas fa-chart-pie',
					'title'           => esc_html__( 'Data Security', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'We are web designers, developers, project managers.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_service_004'	
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/services05.jpg'),
					'icon_value'       => 'fas fa-lightbulb',
					'title'           => esc_html__( 'Business Consulting', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'We are web designers, developers, project managers.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_service_005'	
				)
			)
		)
	);
}

/*
 *
 * Sponsor Default
 */
 function chromax_sponsor_options_default() {
	return apply_filters(
		'chromax_sponsor_options_default', json_encode(
				 array(
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/clients01.png'),
					'id'              => 'chromax_customizer_repeater_sponsor_001'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/clients02.png'),
					'id'              => 'chromax_customizer_repeater_sponsor_002'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/clients03.png'),
					'id'              => 'chromax_customizer_repeater_sponsor_003'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/clients04.png'),
					'id'              => 'chromax_customizer_repeater_sponsor_004'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/clients05.png'),
					'id'              => 'chromax_customizer_repeater_sponsor_005'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/clients06.png'),
					'id'              => 'chromax_customizer_repeater_sponsor_006'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/clients01.png'),
					'id'              => 'chromax_customizer_repeater_sponsor_007'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/clients02.png'),
					'id'              => 'chromax_customizer_repeater_sponsor_008'
				)
			)
		)
	);
}

/*
 *
 * Chromax Why Choose Default
 */
 function chromax_why_choose_options_default() {
	return apply_filters(
		'chromax_why_choose_options_default', json_encode(
				 array(
				array(
					'icon_value'       => 'fas fa-people-arrows',
					'title'           => esc_html__( 'Industry Experience', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'The wise man therefore always doing holding these matters to this business principles sunt offer data.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_why_choose_001'					
				),
				array(
					'icon_value'       => 'fas fa-phone',
					'title'           => esc_html__( '24/7 Customer Support', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'The wise man therefore always doing holding these matters to this business principles sunt offer data.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_why_choose_002'
				),
				array(
					'icon_value'       => 'fas fa-hand-holding-heart',
					'title'           => esc_html__( 'Trust & Reliability', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'The wise man therefore always doing holding these matters to this business principles sunt offer data.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_why_choose_003'
				),
				array(
					'icon_value'       => 'fas fa-laptop-house',
					'title'           => esc_html__( 'Quality Service', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'The wise man therefore always doing holding these matters to this business principles sunt offer data.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_why_choose_004'
				),
				array(
					'icon_value'       => 'fas fa-users',
					'title'           => esc_html__( 'Expert Team', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'The wise man therefore always doing holding these matters to this business principles sunt offer data.', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_why_choose_005'
				)
			)
		)
	);
}

/*
 *
 * Testimonial Default
 */
 function chromax_testimonial_options_default() {
	return apply_filters(
		'chromax_testimonial_options_default', json_encode(
					  array(
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/author-1.png'),
					'title'           => esc_html__( 'Mr.Robey Alexa', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'CEO, PT Agency','chromax-pro' ),
					'text'        => esc_html__( '“ Morem ipsum dolor sit amet, consectetur adipiscing elita florai sum dolor sit amet, borem ipsum dolor sit amet, consectetur.','chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_testimonial_0001',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_001',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_003',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_004',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_005',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00566',
								'link' => '',
								'icon' => 'fas fa-star',
							)
						)
					),
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/author-2.png'),
					'title'           => esc_html__( 'Robert Fox', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'CEO, Gerow Agency','chromax-pro' ),
					'text'        => esc_html__( '“ Morem ipsum dolor sit amet, consectetur adipiscing elita florai sum dolor sit amet, borem ipsum dolor sit amet, consectetur.','chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_testimonial_0002',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00991',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00992',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00993',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00994',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00995',
								'link' => '',
								'icon' => 'fas fa-star',
							)
						)
					),
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/author-3.png'),
					'title'           => esc_html__( 'Kevin Martin', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'CEO, Gerow Agency','chromax-pro' ),
					'text'        => esc_html__( '“ Morem ipsum dolor sit amet, consectetur adipiscing elita florai sum dolor sit amet, borem ipsum dolor sit amet, consectetur.','chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_testimonial_0003',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00996',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00997',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00997',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00998',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00999',
								'link' => '',
								'icon' => 'fas fa-star',
							)
						)
					),
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/author-4.png'),
					'title'           => esc_html__( 'David Smith', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'CEO, Gerow Agency','chromax-pro' ),
					'text'        => esc_html__( '“ Morem ipsum dolor sit amet, consectetur adipiscing elita florai sum dolor sit amet, borem ipsum dolor sit amet, consectetur.','chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_testimonial_0004',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00881',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00882',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00883',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00884',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00885',
								'link' => '',
								'icon' => 'fas fa-star',
							)
						)
					),
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/author-1.png'),
					'title'           => esc_html__( 'Robert Fox', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'CEO, Gerow Agency','chromax-pro' ),
					'text'        => esc_html__( '“ Morem ipsum dolor sit amet, consectetur adipiscing elita florai sum dolor sit amet, borem ipsum dolor sit amet, consectetur.','chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_testimonial_0005',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00991',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00992',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00993',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00994',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00995',
								'link' => '',
								'icon' => 'fas fa-star',
							)
						)
					),
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/author-2.png'),
					'title'           => esc_html__( 'Kevin Martin', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'CEO, Gerow Agency','chromax-pro' ),
					'text'        => esc_html__( '“ Morem ipsum dolor sit amet, consectetur adipiscing elita florai sum dolor sit amet, borem ipsum dolor sit amet, consectetur.','chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_testimonial_0006',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00996',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00997',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00997',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00998',
								'link' => '',
								'icon' => 'fas fa-star',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-testimonial_00999',
								'link' => '',
								'icon' => 'fas fa-star',
							)
						)
					),
				)
			)
		)
	);
}

/*
 *
 * Chromax Achivement Default
 */
 function chromax_achivement_options_default() {
	return apply_filters(
		'chromax_achivement_options_default', json_encode(
				 array(
				array(
					'title'           => esc_html__( 'Satisfied Clients All <br> Over the World', 'chromax-pro' ),
					'subtitle'           => esc_html__( '7', 'chromax-pro' ),
					'subtitle2'	  =>  esc_html__( 'M', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_achivement_001'					
				),
				array(
					'title'           => esc_html__( 'Clients Satisfactory <br> Reviews', 'chromax-pro' ),
					'subtitle'           => esc_html__( '266', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_achivement_002'
				),
				array(
					'title'           => esc_html__( 'Success Rate', 'chromax-pro' ),
					'subtitle'           => esc_html__( '92', 'chromax-pro' ),
					'subtitle2'	  =>  esc_html__( '%', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_achivement_003'
				),
				array(
					'title'           => esc_html__( 'Team Members', 'chromax-pro' ),
					'subtitle'           => esc_html__( '48', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_achivement_004'
				),
				array(
					'title'           => esc_html__( 'Best Award', 'chromax-pro' ),
					'subtitle'           => esc_html__( '235', 'chromax-pro' ),
					'subtitle2'	  =>  esc_html__( '+', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_achivement_005'
				),
				array(
					'title'           => esc_html__( 'Winning Award', 'chromax-pro' ),
					'subtitle'           => esc_html__( '20', 'chromax-pro' ),
					'subtitle2'	  =>  esc_html__( 'K', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_achivement_005'
				)
			)
		)
	);
}

/*
 *
 * Chromax Work Default
 */
 function chromax_work_options_default() {
	return apply_filters(
		'chromax_work_options_default', json_encode(
				 array(
				array(
					'title'           => esc_html__( '01', 'chromax-pro' ),
					'subtitle'           => esc_html__( 'Step', 'chromax-pro' ),
					'subtitle2'	  =>  esc_html__( 'Discover the Project', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Our IT consultants collaborate with your team to fully understand your unique needs.', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_work_001'					
				),
				array(
					'title'           => esc_html__( '02', 'chromax-pro' ),
					'subtitle'           => esc_html__( 'Step', 'chromax-pro' ),
					'subtitle2'	  =>  esc_html__( ' Development', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Our IT consultants collaborate with your team to fully understand your unique needs.', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_work_002'
				),
				array(
					'title'           => esc_html__( '03', 'chromax-pro' ),
					'subtitle'           => esc_html__( 'Step', 'chromax-pro' ),
					'subtitle2'	  =>  esc_html__( 'Implementation the solution', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Our IT consultants collaborate with your team to fully understand your unique needs.', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_work_003'
				),
				array(
					'title'           => esc_html__( '04', 'chromax-pro' ),
					'subtitle'           => esc_html__( 'Step', 'chromax-pro' ),
					'subtitle2'	  =>  esc_html__( 'Monitoring Progress', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Our IT consultants collaborate with your team to fully understand your unique needs.', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_work_004'
				)
			)
		)
	);
}

/*
 *
 * Offer Default
 */
 function chromax_offer_options_default() {
	return apply_filters(
		'chromax_offer_options_default', json_encode(
				 array(
				array(
					'icon_value'       => 'fas fa-play',
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/offer-1.jpg'),
					'title'           => esc_html__( 'Internet Marketing', 'chromax-pro' ),
					'text'            => esc_html__( '<ul class="offer-tags"><li><a href="#">Strategy</a></li><li><a href="#">Marketing</a></li><li><a href="#">Advertisement</a></li><li><a href="#">Planing</a></li></ul>', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_offer_001'
				),
				array(
					'icon_value'       => 'fas fa-square',
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/offer-2.jpg'),
					'title'           => esc_html__( 'Google Ads Advertising', 'chromax-pro' ),
					'text'            => esc_html__( '<ul class="offer-tags"><li><a href="#">Strategy</a></li><li><a href="#">Marketing</a></li><li><a href="#">Advertisement</a></li><li><a href="#">Planing</a></li></ul>', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_offer_002'
				),
				array(
					'icon_value'       => 'fas fa-circle',
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/offer-3.jpg'),
					'title'           => esc_html__( 'Social Media Marketing', 'chromax-pro' ),
					'text'            => esc_html__( '<ul class="offer-tags"><li><a href="#">Strategy</a></li><li><a href="#">Marketing</a></li><li><a href="#">Advertisement</a></li><li><a href="#">Planing</a></li></ul>', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_offer_003'
				),
				array(
					'icon_value'       => 'fas fa-star',
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/offer-4.jpg'),
					'title'           => esc_html__( 'Search Engine Optimization', 'chromax-pro' ),
					'text'            => esc_html__( '<ul class="offer-tags"><li><a href="#">Strategy</a></li><li><a href="#">Marketing</a></li><li><a href="#">Advertisement</a></li><li><a href="#">Planing</a></li></ul>', 'chromax-pro' ),
					'link'	  =>  esc_html__( '#', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_offer_004'
				)
			)
		)
	);
}


/*
 *
 * Offer Default
 */
 function chromax_offer2_options_default() {
	return apply_filters(
		'chromax_offer2_options_default', json_encode(
				 array(
				array(
					'icon_value'       => 'far fa-display',
					'title'           => esc_html__( 'Television', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_offer2_001'
				),
				array(
					'icon_value'       => 'far fa-sensor',
					'title'           => esc_html__( 'IOT', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_offer2_002'
				),
				array(
					'icon_value'       => 'fab fa-android',
					'title'           => esc_html__( 'Android', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_offer2_003'
				),
				array(
					'icon_value'       => 'far fa-globe',
					'title'           => esc_html__( 'Website', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_offer2_004'
				),
				array(
					'icon_value'       => 'fab fa-apple',
					'title'           => esc_html__( 'IOS', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_offer2_005'
				)
			)
		)
	);
}


/*
 *
 * FAQ Default
 */
 function chromax_faq_options_default() {
	return apply_filters(
		'chromax_faq_options_default', json_encode(
				 array(
				array(
					'title'           => esc_html__( 'Can I offer my items for promotional basis?', 'chromax-pro' ),
					'text'           => esc_html__( 'Creating an engaging and user-friendly site has the ability to reduce churn rate and create more conversions consisting of both new and returning users.<br /> This depends on your goals, but there are a few digital marketing tools which are relevant business.', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_faq_001'
				),
				array(
					'title'           => esc_html__( 'How can I safely use My Business?', 'chromax-pro' ),
					'text'           => esc_html__( 'Creating an engaging and user-friendly site has the ability to reduce churn rate and create more conversions consisting of both new and returning users.<br /> This depends on your goals, but there are a few digital marketing tools which are relevant business.', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_faq_002'
				),
				array(
					'title'           => esc_html__( 'What type of company is measured?', 'chromax-pro' ),
					'text'           => esc_html__( 'Creating an engaging and user-friendly site has the ability to reduce churn rate and create more conversions consisting of both new and returning users.<br /> This depends on your goals, but there are a few digital marketing tools which are relevant business.', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_faq_003'
				),
				array(
					'title'           => esc_html__( 'How can I safely use My Business?', 'chromax-pro' ),
					'text'           => esc_html__( 'Creating an engaging and user-friendly site has the ability to reduce churn rate and create more conversions consisting of both new and returning users.<br /> This depends on your goals, but there are a few digital marketing tools which are relevant business.', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_faq_004'
				)
			)
		)
	);
}

/*
 *
 * Chromax Timeline Default
 */
 function chromax_timeline_options_default() {
	return apply_filters(
		'chromax_timeline_options_default', json_encode(
				 array(
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/work01.jpg'),
					'title'           => esc_html__( '2010', 'chromax-pro' ),
					'subtitle'           => esc_html__( 'Start Company', 'chromax-pro' ),
					'text'	  =>  esc_html__( "Launching a new company is an exciting journey that requires careful planning and execution. Let's begin!", 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_timeline_001'					
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/work02.jpg'),
					'title'           => esc_html__( '2014', 'chromax-pro' ),
					'subtitle'           => esc_html__( 'Opening Office', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Opening a new office represents growth and opportunity. Join us as we expand our operations!', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_timeline_002'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/work03.jpg'),
					'title'           => esc_html__( '2018', 'chromax-pro' ),
					'subtitle'           => esc_html__( 'Project Management', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Effective project management ensures timely delivery and quality results. Our expert team is here to help!', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_timeline_003'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/work04.jpg'),
					'title'           => esc_html__( '2021', 'chromax-pro' ),
					'subtitle'           => esc_html__( 'Open Research Team', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Our open research team is dedicated to innovation and collaboration, driving impactful solutions for clients.', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_timeline_004'	
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/work05.jpg'),
					'title'           => esc_html__( '2024', 'chromax-pro' ),
					'subtitle'           => esc_html__( 'Winning Award', 'chromax-pro' ),
					'text'	  =>  esc_html__( 'Winning awards showcases our commitment to excellence and innovation. Thank you for believing', 'chromax-pro' ),
					'id'              => 'chromax_customizer_repeater_timeline_005'	
				)
			)
		)
	);
}

/*
 *
 * Team Default
 */
 function chromax_team_options_default() {
	return apply_filters(
		'chromax_team_options_default', json_encode(
					  array(
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/team01.jpg'),
					'title'           => esc_html__( 'Aleesha Brown', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'CEO & Founder','chromax-pro' ),
					'link'              => '#',
					'id'              => 'chromax_customizer_repeater_team_0001',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_001',
								'link' => 'facebook.com',
								'icon' => 'fab fa-facebook-f',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_003',
								'link' => 'twitter.com',
								'icon' => 'fab fa-x-twitter',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_004',
								'link' => 'instagram.com',
								'icon' => 'fab fa-instagram',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_005',
								'link' => 'linkedin.com',
								'icon' => 'fab fa-linkedin',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_00566',
								'link' => 'behance.com',
								'icon' => 'fab fa-behance',
							)
						)
					),
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/team02.jpg'),
					'title'           => esc_html__( 'Kevin Martin', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'Product Manager','chromax-pro' ),
					'link'              => '#',
					'id'              => 'chromax_customizer_repeater_team_0002',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0011',
								'link' => 'facebook.com',
								'icon' => 'fab fa-facebook-f',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0012',
								'link' => 'twitter.com',
								'icon' => 'fab fa-x-twitter',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0013',
								'link' => 'pinterest.com',
								'icon' => 'fab fa-instagram',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0014',
								'link' => 'linkedin.com',
								'icon' => 'fab fa-linkedin',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_00567',
								'link' => 'behance.com',
								'icon' => 'fab fa-behance',
							)
						)
					),
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/team03.jpg'),
					'title'           => esc_html__( 'Sarah Albert', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'Financial Consultant','chromax-pro' ),
					'link'              => '#',
					'id'              => 'chromax_customizer_repeater_team_0003',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0021',
								'link' => 'facebook.com',
								'icon' => 'fab fa-facebook-f',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0022',
								'link' => 'twitter.com',
								'icon' => 'fab fa-x-twitter',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0023',
								'link' => 'linkedin.com',
								'icon' => 'fab fa-instagram',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0024',
								'link' => 'linkedin.com',
								'icon' => 'fab fa-linkedin',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_00568',
								'link' => 'behance.com',
								'icon' => 'fab fa-behance',
							)
						)
					),
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/team04.jpg'),
					'title'           => esc_html__( 'David Smith', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'Developer','chromax-pro' ),
					'link'              => '#',
					'id'              => 'chromax_customizer_repeater_team_0004',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0031',
								'link' => 'facebook.com',
								'icon' => 'fab fa-facebook-f',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0032',
								'link' => 'twitter.com',
								'icon' => 'fab fa-x-twitter',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0033',
								'link' => 'instagram.com',
								'icon' => 'fab fa-instagram',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0034',
								'link' => 'linkedin.com',
								'icon' => 'fab fa-linkedin',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_00569',
								'link' => 'behance.com',
								'icon' => 'fab fa-behance',
							)
						)
					),
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/team05.jpg'),
					'title'           => esc_html__( 'David Smith', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'Developer','chromax-pro' ),
					'link'              => '#',
					'id'              => 'chromax_customizer_repeater_team_0004',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0031',
								'link' => 'facebook.com',
								'icon' => 'fab fa-facebook-f',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0032',
								'link' => 'twitter.com',
								'icon' => 'fab fa-x-twitter',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0033',
								'link' => 'instagram.com',
								'icon' => 'fab fa-instagram',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_0034',
								'link' => 'linkedin.com',
								'icon' => 'fab fa-linkedin',
							),
							array(
								'id'   => 'chromax-customizer-repeater-social-repeater-team_00569',
								'link' => 'behance.com',
								'icon' => 'fab fa-behance',
							)
						)
					),
				)
			)
		)
	);
}

/*
 *
 * Contact Info Default
 */
 function chromax_contact_info_options_default() {
	return apply_filters(
		'chromax_contact_info_options_default', json_encode(
				 array(
				array(
					'icon_value'       => 'fa fa-location-dot',
					'title'           => esc_html__( 'Location', 'chromax-pro' ),
					'text'	  =>  esc_html__( '1712 Down Street Monmouth Alex <br> Junction, Florida 0852', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_contact_info_001'					
				),
				array(
					'icon_value'       => 'fas fa-phone',
					'title'           => esc_html__( 'Phone', 'chromax-pro' ),
					'text'	  =>  esc_html__( '+12 35 35783, +23 586 2254 <br> info@example.com, example@item.com', 'chromax-pro' ),
					'link'            => '#',
					'id'              => 'chromax_customizer_repeater_contact_info_002'
				)
			)
		)
	);
}

/*
 *
 * Location Default
 */
 function chromax_location_options_default() {
	return apply_filters(
		'chromax_location_options_default', json_encode(
				 array(
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/flag-england.png'),
					'icon_value'           => 'fal fa-location-dot',
					'title'           => esc_html__( 'England', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'Headquarters', 'chromax-pro' ),
					'subtitle2'         	  => esc_html__( '<li><i class="fal fa-server" aria-hidden="true"></i><span>Visit Our Location</span><p class="mb-0">5th Street, 21st Floor, New York, USA</p></li>', 'chromax-pro' ),
					'subtitle3'       => esc_html__( '<li><i class="fal fa-envelope" aria-hidden="true"></i><span>Send Us Email</span><a href="mailto:themeht23@gmail.com">info@example.com</a></li>', 'chromax-pro' ),
					'subtitle4'       => esc_html__( '<li><i class="fal fa-phone-volume" aria-hidden="true"></i><span>Looking For Project</span><a href="tel:+91-234-567-8900">+91-234-567-8900</a></li>', 'chromax-pro' ),	'link'            => '#',				
					'id'              => 'chromax_customizer_repeater_location_001'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/flag-australia.png'),
					'icon_value'           => 'fal fa-location-dot',
					'title'           => esc_html__( 'Australia', 'chromax-pro' ),
					'subtitle'        => esc_html__( 'Branch Office', 'chromax-pro' ),
					'subtitle2'         	  => esc_html__( '<li><i class="fal fa-server" aria-hidden="true"></i><span>Visit Our Location</span><p class="mb-0">5th Street, 21st Floor, New York, USA</p></li>', 'chromax-pro' ),
					'subtitle3'       => esc_html__( '<li><i class="fal fa-envelope" aria-hidden="true"></i><span>Send Us Email</span><a href="mailto:themeht23@gmail.com">info@example.com</a></li>', 'chromax-pro' ),
					'subtitle4'       => esc_html__( '<li><i class="fal fa-phone-volume" aria-hidden="true"></i><span>Looking For Project</span><a href="tel:+91-234-567-8900">+91-234-567-8900</a></li>', 'chromax-pro' ),'link'            => '#',					
					'id'              => 'chromax_customizer_repeater_location_002'
				),
				array(
					'image_url'       => esc_url(CHROMAX_THEME_URI . '/assets/images/flag-germany.png'),
					'icon_value'           => 'fal fa-location-dot',
					'title'           => esc_html__( 'Germany', 'chromax-pro' ),
					'subtitle2'         	  => esc_html__( '<li><i class="fal fa-server" aria-hidden="true"></i><span>Visit Our Location</span><p class="mb-0">5th Street, 21st Floor, New York, USA</p></li>', 'chromax-pro' ),
					'subtitle3'       => esc_html__( '<li><i class="fal fa-envelope" aria-hidden="true"></i><span>Send Us Email</span><a href="mailto:themeht23@gmail.com">info@example.com</a></li>', 'chromax-pro' ),
					'subtitle4'       => esc_html__( '<li><i class="fal fa-phone-volume" aria-hidden="true"></i><span>Looking For Project</span><a href="tel:+91-234-567-8900">+91-234-567-8900</a></li>', 'chromax-pro' ),'link'            => '#',					
					'id'              => 'chromax_customizer_repeater_location_003'
				)
			)
		)
	);
}