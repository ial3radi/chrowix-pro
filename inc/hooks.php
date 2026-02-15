<?php
if ( ! function_exists( 'chromax_after_before' ) ) { 
	function chromax_after_before($chromax_page) {	
		if( !empty($chromax_page)){
			?>
			<div class="dt-container">
				<?php 
					$chromax_page_query = new wp_query('page_id='.$chromax_page); 
					if($chromax_page_query->have_posts() ){ 
					   while( $chromax_page_query->have_posts() ) { $chromax_page_query->the_post();
							//the_title();
							the_content();
						}
					} wp_reset_postdata(); 
				?>
			</div>
		<?php }
	}
}

if ( ! function_exists( 'chromax_slider_option_before' ) ) { 
	function chromax_slider_option_before() {	
		$chromax_page	= get_theme_mod('chromax_slider_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_slider_option_before','chromax_slider_option_before');
}	


if ( ! function_exists( 'chromax_slider_option_after' ) ) { 
	function chromax_slider_option_after() {	
		$chromax_page	= get_theme_mod('chromax_slider_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_slider_option_after','chromax_slider_option_after');
}	

if ( ! function_exists( 'chromax_information_option_before' ) ) { 
	function chromax_information_option_before() {	
		$chromax_page	= get_theme_mod('chromax_information_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_information_option_before','chromax_information_option_before');
}	


if ( ! function_exists( 'chromax_information_option_after' ) ) { 
	function chromax_information_option_after() {	
		$chromax_page	= get_theme_mod('chromax_information_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_information_option_after','chromax_information_option_after');
}


if ( ! function_exists( 'chromax_about_option_before' ) ) { 
	function chromax_about_option_before() {	
		$chromax_page	= get_theme_mod('chromax_about_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_about_option_before','chromax_about_option_before');
}	


if ( ! function_exists( 'chromax_about_option_after' ) ) { 
	function chromax_about_option_after() {	
		$chromax_page	= get_theme_mod('chromax_about_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_about_option_after','chromax_about_option_after');
}

if ( ! function_exists( 'chromax_service_option_before' ) ) { 
	function chromax_service_option_before() {	
		$chromax_page	= get_theme_mod('chromax_service_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_service_option_before','chromax_service_option_before');
}	


if ( ! function_exists( 'chromax_service_option_after' ) ) { 
	function chromax_service_option_after() {	
		$chromax_page	= get_theme_mod('chromax_service_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_service_option_after','chromax_service_option_after');
}

if ( ! function_exists( 'chromax_portfolio_option_before' ) ) { 
	function chromax_portfolio_option_before() {	
		$chromax_page	= get_theme_mod('chromax_portfolio_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_portfolio_option_before','chromax_portfolio_option_before');
}	


if ( ! function_exists( 'chromax_portfolio_option_after' ) ) { 
	function chromax_portfolio_option_after() {	
		$chromax_page	= get_theme_mod('chromax_portfolio_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_portfolio_option_after','chromax_portfolio_option_after');
}

if ( ! function_exists( 'chromax_marquee_option_before' ) ) { 
	function chromax_marquee_option_before() {	
		$chromax_page	= get_theme_mod('chromax_marquee_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_marquee_option_before','chromax_marquee_option_before');
}	


if ( ! function_exists( 'chromax_marquee_option_after' ) ) { 
	function chromax_marquee_option_after() {	
		$chromax_page	= get_theme_mod('chromax_marquee_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_marquee_option_after','chromax_marquee_option_after');
}

if ( ! function_exists( 'chromax_sponsor_option_before' ) ) { 
	function chromax_sponsor_option_before() {	
		$chromax_page	= get_theme_mod('chromax_sponsor_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_sponsor_option_before','chromax_sponsor_option_before');
}	


if ( ! function_exists( 'chromax_sponsor_option_after' ) ) { 
	function chromax_sponsor_option_after() {	
		$chromax_page	= get_theme_mod('chromax_sponsor_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_sponsor_option_after','chromax_sponsor_option_after');
}

if ( ! function_exists( 'chromax_why_choose_option_before' ) ) { 
	function chromax_why_choose_option_before() {	
		$chromax_page	= get_theme_mod('chromax_why_choose_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_why_choose_option_before','chromax_why_choose_option_before');
}	


if ( ! function_exists( 'chromax_why_choose_option_after' ) ) { 
	function chromax_why_choose_option_after() {	
		$chromax_page	= get_theme_mod('chromax_why_choose_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_why_choose_option_after','chromax_why_choose_option_after');
}

if ( ! function_exists( 'chromax_testimonial_option_before' ) ) { 
	function chromax_testimonial_option_before() {	
		$chromax_page	= get_theme_mod('chromax_testimonial_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_testimonial_option_before','chromax_testimonial_option_before');
}	


if ( ! function_exists( 'chromax_testimonial_option_after' ) ) { 
	function chromax_testimonial_option_after() {	
		$chromax_page	= get_theme_mod('chromax_testimonial_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_testimonial_option_after','chromax_testimonial_option_after');
}

if ( ! function_exists( 'chromax_achivement_option_before' ) ) { 
	function chromax_achivement_option_before() {	
		$chromax_page	= get_theme_mod('chromax_achivement_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_achivement_option_before','chromax_achivement_option_before');
}	


if ( ! function_exists( 'chromax_achivement_option_after' ) ) { 
	function chromax_achivement_option_after() {	
		$chromax_page	= get_theme_mod('chromax_achivement_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_achivement_option_after','chromax_achivement_option_after');
}

if ( ! function_exists( 'chromax_work_option_before' ) ) { 
	function chromax_work_option_before() {	
		$chromax_page	= get_theme_mod('chromax_work_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_work_option_before','chromax_work_option_before');
}	


if ( ! function_exists( 'chromax_work_option_after' ) ) { 
	function chromax_work_option_after() {	
		$chromax_page	= get_theme_mod('chromax_work_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_work_option_after','chromax_work_option_after');
}

if ( ! function_exists( 'chromax_offer_option_before' ) ) { 
	function chromax_offer_option_before() {	
		$chromax_page	= get_theme_mod('chromax_offer_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_offer_option_before','chromax_offer_option_before');
}	


if ( ! function_exists( 'chromax_offer_option_after' ) ) { 
	function chromax_offer_option_after() {	
		$chromax_page	= get_theme_mod('chromax_offer_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_offer_option_after','chromax_offer_option_after');
}

if ( ! function_exists( 'chromax_offer2_option_before' ) ) { 
	function chromax_offer2_option_before() {	
		$chromax_page	= get_theme_mod('chromax_offer2_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_offer2_option_before','chromax_offer2_option_before');
}	


if ( ! function_exists( 'chromax_offer2_option_after' ) ) { 
	function chromax_offer2_option_after() {	
		$chromax_page	= get_theme_mod('chromax_offer2_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_offer2_option_after','chromax_offer2_option_after');
}


if ( ! function_exists( 'chromax_gallery_option_before' ) ) { 
	function chromax_gallery_option_before() {	
		$chromax_page	= get_theme_mod('chromax_gallery_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_gallery_option_before','chromax_gallery_option_before');
}	


if ( ! function_exists( 'chromax_gallery_option_after' ) ) { 
	function chromax_gallery_option_after() {	
		$chromax_page	= get_theme_mod('chromax_gallery_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_gallery_option_after','chromax_gallery_option_after');
}


if ( ! function_exists( 'chromax_faq_option_before' ) ) { 
	function chromax_faq_option_before() {	
		$chromax_page	= get_theme_mod('chromax_faq_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_faq_option_before','chromax_faq_option_before');
}	


if ( ! function_exists( 'chromax_faq_option_after' ) ) { 
	function chromax_faq_option_after() {	
		$chromax_page	= get_theme_mod('chromax_faq_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_faq_option_after','chromax_faq_option_after');
}

if ( ! function_exists( 'chromax_pricing_option_before' ) ) { 
	function chromax_pricing_option_before() {	
		$chromax_page	= get_theme_mod('chromax_pricing_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pricing_option_before','chromax_pricing_option_before');
}	


if ( ! function_exists( 'chromax_pricing_option_after' ) ) { 
	function chromax_pricing_option_after() {	
		$chromax_page	= get_theme_mod('chromax_pricing_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pricing_option_after','chromax_pricing_option_after');
}


if ( ! function_exists( 'chromax_cta_option_before' ) ) { 
	function chromax_cta_option_before() {	
		$chromax_page	= get_theme_mod('chromax_cta_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_cta_option_before','chromax_cta_option_before');
}	


if ( ! function_exists( 'chromax_cta_option_after' ) ) { 
	function chromax_cta_option_after() {	
		$chromax_page	= get_theme_mod('chromax_cta_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_cta_option_after','chromax_cta_option_after');
}

if ( ! function_exists( 'chromax_blog_option_before' ) ) { 
	function chromax_blog_option_before() {	
		$chromax_page	= get_theme_mod('chromax_blog_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_blog_option_before','chromax_blog_option_before');
}	


if ( ! function_exists( 'chromax_blog_option_after' ) ) { 
	function chromax_blog_option_after() {	
		$chromax_page	= get_theme_mod('chromax_blog_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_blog_option_after','chromax_blog_option_after');
}

if ( ! function_exists( 'chromax_product_option_before' ) ) { 
	function chromax_product_option_before() {	
		$chromax_page	= get_theme_mod('chromax_product_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_product_option_before','chromax_product_option_before');
}	


if ( ! function_exists( 'chromax_product_option_after' ) ) { 
	function chromax_product_option_after() {	
		$chromax_page	= get_theme_mod('chromax_product_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_product_option_after','chromax_product_option_after');
}

if ( ! function_exists( 'chromax_about2_option_before' ) ) { 
	function chromax_about2_option_before() {	
		$chromax_page	= get_theme_mod('chromax_about2_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_about2_option_before','chromax_about2_option_before');
}	


if ( ! function_exists( 'chromax_about2_option_after' ) ) { 
	function chromax_about2_option_after() {	
		$chromax_page	= get_theme_mod('chromax_about2_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_about2_option_after','chromax_about2_option_after');
}

if ( ! function_exists( 'chromax_marquee2_option_before' ) ) { 
	function chromax_marquee2_option_before() {	
		$chromax_page	= get_theme_mod('chromax_marquee2_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_marquee2_option_before','chromax_marquee2_option_before');
}	


if ( ! function_exists( 'chromax_marquee2_option_after' ) ) { 
	function chromax_marquee2_option_after() {	
		$chromax_page	= get_theme_mod('chromax_marquee2_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_marquee2_option_after','chromax_marquee2_option_after');
}

if ( ! function_exists( 'chromax_timeline_option_before' ) ) { 
	function chromax_timeline_option_before() {	
		$chromax_page	= get_theme_mod('chromax_timeline_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_timeline_option_before','chromax_timeline_option_before');
}	


if ( ! function_exists( 'chromax_timeline_option_after' ) ) { 
	function chromax_timeline_option_after() {	
		$chromax_page	= get_theme_mod('chromax_timeline_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_timeline_option_after','chromax_timeline_option_after');
}

if ( ! function_exists( 'chromax_team_option_before' ) ) { 
	function chromax_team_option_before() {	
		$chromax_page	= get_theme_mod('chromax_team_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_team_option_before','chromax_team_option_before');
}	


if ( ! function_exists( 'chromax_team_option_after' ) ) { 
	function chromax_team_option_after() {	
		$chromax_page	= get_theme_mod('chromax_team_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_team_option_after','chromax_team_option_after');
}

if ( ! function_exists( 'chromax_pg_portfolio_option_before' ) ) { 
	function chromax_pg_portfolio_option_before() {	
		$chromax_page	= get_theme_mod('chromax_pg_portfolio_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_portfolio_option_before','chromax_pg_portfolio_option_before');
}	


if ( ! function_exists( 'chromax_pg_portfolio_option_after' ) ) { 
	function chromax_pg_portfolio_option_after() {	
		$chromax_page	= get_theme_mod('chromax_pg_portfolio_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_portfolio_option_after','chromax_pg_portfolio_option_after');
}

if ( ! function_exists( 'chromax_pg_career_option_before' ) ) { 
	function chromax_pg_career_option_before() {	
		$chromax_page	= get_theme_mod('chromax_pg_career_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_career_option_before','chromax_pg_career_option_before');
}	


if ( ! function_exists( 'chromax_pg_career_option_after' ) ) { 
	function chromax_pg_career_option_after() {	
		$chromax_page	= get_theme_mod('chromax_pg_career_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_career_option_after','chromax_pg_career_option_after');
}

if ( ! function_exists( 'chromax_pg_faq_option_before' ) ) { 
	function chromax_pg_faq_option_before() {	
		$chromax_page	= get_theme_mod('chromax_pg_faq_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_faq_option_before','chromax_pg_faq_option_before');
}	


if ( ! function_exists( 'chromax_pg_faq_option_after' ) ) { 
	function chromax_pg_faq_option_after() {	
		$chromax_page	= get_theme_mod('chromax_pg_faq_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_faq_option_after','chromax_pg_faq_option_after');
}

if ( ! function_exists( 'chromax_pg_pricing_option_before' ) ) { 
	function chromax_pg_pricing_option_before() {	
		$chromax_page	= get_theme_mod('chromax_pg_pricing_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_pricing_option_before','chromax_pg_pricing_option_before');
}	


if ( ! function_exists( 'chromax_pg_pricing_option_after' ) ) { 
	function chromax_pg_pricing_option_after() {	
		$chromax_page	= get_theme_mod('chromax_pg_pricing_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_pricing_option_after','chromax_pg_pricing_option_after');
}

if ( ! function_exists( 'chromax_pg_service_option_before' ) ) { 
	function chromax_pg_service_option_before() {	
		$chromax_page	= get_theme_mod('chromax_pg_service_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_service_option_before','chromax_pg_service_option_before');
}	


if ( ! function_exists( 'chromax_pg_service_option_after' ) ) { 
	function chromax_pg_service_option_after() {	
		$chromax_page	= get_theme_mod('chromax_pg_service_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_service_option_after','chromax_pg_service_option_after');
}

if ( ! function_exists( 'chromax_pg_gallery_option_before' ) ) { 
	function chromax_pg_gallery_option_before() {	
		$chromax_page	= get_theme_mod('chromax_pg_gallery_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_gallery_option_before','chromax_pg_gallery_option_before');
}	


if ( ! function_exists( 'chromax_pg_gallery_option_after' ) ) { 
	function chromax_pg_gallery_option_after() {	
		$chromax_page	= get_theme_mod('chromax_pg_gallery_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_pg_gallery_option_after','chromax_pg_gallery_option_after');
}

if ( ! function_exists( 'chromax_contact_form_option_before' ) ) { 
	function chromax_contact_form_option_before() {	
		$chromax_page	= get_theme_mod('chromax_contact_form_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_contact_form_option_before','chromax_contact_form_option_before');
}	


if ( ! function_exists( 'chromax_contact_form_option_after' ) ) { 
	function chromax_contact_form_option_after() {	
		$chromax_page	= get_theme_mod('chromax_contact_form_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_contact_form_option_after','chromax_contact_form_option_after');
}

if ( ! function_exists( 'chromax_map_option_before' ) ) { 
	function chromax_map_option_before() {	
		$chromax_page	= get_theme_mod('chromax_map_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_map_option_before','chromax_map_option_before');
}	


if ( ! function_exists( 'chromax_map_option_after' ) ) { 
	function chromax_map_option_after() {	
		$chromax_page	= get_theme_mod('chromax_map_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_map_option_after','chromax_map_option_after');
}

if ( ! function_exists( 'chromax_location_option_before' ) ) { 
	function chromax_location_option_before() {	
		$chromax_page	= get_theme_mod('chromax_location_option_before');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_location_option_before','chromax_location_option_before');
}	


if ( ! function_exists( 'chromax_location_option_after' ) ) { 
	function chromax_location_option_after() {	
		$chromax_page	= get_theme_mod('chromax_location_option_after');
		chromax_after_before($chromax_page);
	}
	add_action('chromax_location_option_after','chromax_location_option_after');
}