<?php
function chromax_site_selective_partials( $wp_customize ){	
	// chromax_hdr_email_title
	$wp_customize->selective_refresh->add_partial( 'chromax_hdr_email_title', array(
		'selector'            => '.dt_header .dt_header-topbar .widget_contact.email .contact__body .title a',
		'settings'            => 'chromax_hdr_email_title',
		'render_callback'  => 'chromax_hdr_email_title_render_callback',
	) );
	
	// chromax_hdr_top_ads_title
	$wp_customize->selective_refresh->add_partial( 'chromax_hdr_top_ads_title', array(
		'selector'            => '.dt_header .dt_header-topbar .widget_contact.address .contact__body  h6',
		'settings'            => 'chromax_hdr_top_ads_title',
		'render_callback'  => 'chromax_hdr_top_ads_title_render_callback',
	) );
	
	// chromax_hdr_time_title
	$wp_customize->selective_refresh->add_partial( 'chromax_hdr_time_title', array(
		'selector'            => '.dt_header .dt_header-topbar .widget_contact.time .contact__body .title',
		'settings'            => 'chromax_hdr_time_title',
		'render_callback'  => 'chromax_hdr_time_title_render_callback',
	) );
	
	// chromax_hdr_btn_lbl
	$wp_customize->selective_refresh->add_partial( 'chromax_hdr_btn_lbl', array(
		'selector'            => '.dt_header .dt_navbar-button-item .dt-btn',
		'settings'            => 'chromax_hdr_btn_lbl',
		'render_callback'  => 'chromax_hdr_btn_lbl_render_callback',
	) );
	
	// chromax_hdr_contact_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_hdr_contact_ttl', array(
		'selector'            => '.dt_header .dt_navbar-info-contact .contact__body.one .title',
		'settings'            => 'chromax_hdr_contact_ttl',
		'render_callback'  => 'chromax_hdr_contact_ttl_render_callback',
	) );
	
	// chromax_hdr_contact_txt
	$wp_customize->selective_refresh->add_partial( 'chromax_hdr_contact_txt', array(
		'selector'            => '.dt_header .dt_navbar-info-contact .contact__body.one .description',
		'settings'            => 'chromax_hdr_contact_txt',
		'render_callback'  => 'chromax_hdr_contact_txt_render_callback',
	) );
	
	// chromax_footer_top_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_footer_top_ttl', array(
		'selector'            => '.dt_footer_cta .dt_footer_cta-left h5',
		'settings'            => 'chromax_footer_top_ttl',
		'render_callback'  => 'chromax_footer_top_ttl_render_callback',
	) );
	
	// chromax_footer_top_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_footer_top_subttl', array(
		'selector'            => '.dt_footer_cta .dt_footer_cta-left h3',
		'settings'            => 'chromax_footer_top_subttl',
		'render_callback'  => 'chromax_footer_top_subttl_render_callback',
	) );
	
	// chromax_footer_top_btn_lbl
	$wp_customize->selective_refresh->add_partial( 'chromax_footer_top_btn_lbl', array(
		'selector'            => '.dt_footer_cta .dt_footer_cta-right .dt-btn',
		'settings'            => 'chromax_footer_top_btn_lbl',
		'render_callback'  => 'chromax_footer_top_btn_lbl_render_callback',
	) );
	
	// chromax_footer_contact_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_footer_contact_ttl', array(
		'selector'            => '.dt_footer_cta .dt_footer_cta-right .dt_footer_cta-right-tel-info span',
		'settings'            => 'chromax_footer_contact_ttl',
		'render_callback'  => 'chromax_footer_contact_ttl_render_callback',
	) );
	
	// chromax_footer_contact_txt
	$wp_customize->selective_refresh->add_partial( 'chromax_footer_contact_txt', array(
		'selector'            => '.dt_footer_cta .dt_footer_cta-right .dt_footer_cta-right-tel-info h6',
		'settings'            => 'chromax_footer_contact_txt',
		'render_callback'  => 'chromax_footer_contact_txt_render_callback',
	) );
	
	// chromax_footer_mid_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_footer_mid_ttl', array(
		'selector'            => '.dt_footer_middle .bounce-text a',
		'settings'            => 'chromax_footer_mid_ttl',
		'render_callback'  => 'chromax_footer_mid_ttl_render_callback',
	) );
	
	// chromax_footer_copyright_text
	$wp_customize->selective_refresh->add_partial( 'chromax_footer_copyright_text', array(
		'selector'            => '.dt_footer_copyright-text',
		'settings'            => 'chromax_footer_copyright_text',
		'render_callback'  => 'chromax_footer_copyright_text_render_callback',
	) );
	
	// chromax_about_left_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_about_left_ttl', array(
		'selector'            => '.front-about .section-title .sub-title .text-animate',
		'settings'            => 'chromax_about_left_ttl',
		'render_callback'  => 'chromax_about_left_ttl_render_callback',
	) );
	
	// chromax_about_left_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_about_left_subttl', array(
		'selector'            => '.front-about .section-title .title',
		'settings'            => 'chromax_about_left_subttl',
		'render_callback'  => 'chromax_about_left_subttl_render_callback',
	) );
	
	// chromax_service_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_service_ttl', array(
		'selector'            => '.front-service .section-title .sub-title .text-animate',
		'settings'            => 'chromax_service_ttl',
		'render_callback'  => 'chromax_service_ttl_render_callback',
	) );
	
	// chromax_service_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_service_subttl', array(
		'selector'            => '.front-service .section-title .title',
		'settings'            => 'chromax_service_subttl',
		'render_callback'  => 'chromax_service_subttl_render_callback',
	) );
	
	// chromax_service_text
	$wp_customize->selective_refresh->add_partial( 'chromax_service_text', array(
		'selector'            => '.front-service .dt-mt-5.dt-text-center .text',
		'settings'            => 'chromax_service_text',
		'render_callback'  => 'chromax_service_text_render_callback',
	) );
	
	// chromax_service_btn_lbl
	$wp_customize->selective_refresh->add_partial( 'chromax_service_btn_lbl', array(
		'selector'            => '.front-service .dt-mt-5.dt-text-center .dt-btn',
		'settings'            => 'chromax_service_btn_lbl',
		'render_callback'  => 'chromax_service_btn_lbl_render_callback',
	) );
	
	// chromax_service_option
	$wp_customize->selective_refresh->add_partial( 'chromax_service_option', array(
		'selector'            => '.front-service .dt-row.dt-g-4',
	) );
	
	// chromax_portfolio_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_portfolio_ttl', array(
		'selector'            => '.front-project .section-title .sub-title .text-animate',
		'settings'            => 'chromax_portfolio_ttl',
		'render_callback'  => 'chromax_portfolio_ttl_render_callback',
	) );
	
	// chromax_portfolio_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_portfolio_subttl', array(
		'selector'            => '.front-project .section-title .title',
		'settings'            => 'chromax_portfolio_subttl',
		'render_callback'  => 'chromax_portfolio_subttl_render_callback',
	) );
	
	// chromax_sponsor_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_sponsor_ttl', array(
		'selector'            => '.front-clients .section-title .sub-title .text-animate',
		'settings'            => 'chromax_sponsor_ttl',
		'render_callback'  => 'chromax_sponsor_ttl_render_callback',
	) );
	
	// chromax_sponsor_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_sponsor_subttl', array(
		'selector'            => '.front-clients .section-title .title',
		'settings'            => 'chromax_sponsor_subttl',
		'render_callback'  => 'chromax_sponsor_subttl_render_callback',
	) );
	
	// chromax_why_choose_left_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_why_choose_left_ttl', array(
		'selector'            => '.front-whychooseus .section-title .sub-title .text-animate',
		'settings'            => 'chromax_why_choose_left_ttl',
		'render_callback'  => 'chromax_why_choose_left_ttl_render_callback',
	) );
	
	// chromax_why_choose_left_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_why_choose_left_subttl', array(
		'selector'            => '.front-whychooseus .section-title .title',
		'settings'            => 'chromax_why_choose_left_subttl',
		'render_callback'  => 'chromax_why_choose_left_subttl_render_callback',
	) );
	
	// chromax_why_choose_left_text
	$wp_customize->selective_refresh->add_partial( 'chromax_why_choose_left_text', array(
		'selector'            => '.front-whychooseus .section-title .desc',
		'settings'            => 'chromax_why_choose_left_text',
		'render_callback'  => 'chromax_why_choose_left_text_render_callback',
	) );
	
	// chromax_testimonial_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_testimonial_ttl', array(
		'selector'            => '.front-testimonials .section-title .sub-title .text-animate',
		'settings'            => 'chromax_testimonial_ttl',
		'render_callback'  => 'chromax_testimonial_ttl_render_callback',
	) );
	
	// chromax_testimonial_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_testimonial_subttl', array(
		'selector'            => '.front-testimonials .section-title .title',
		'settings'            => 'chromax_testimonial_subttl',
		'render_callback'  => 'chromax_testimonial_subttl_render_callback',
	) );
	
	// chromax_testimonial_text
	$wp_customize->selective_refresh->add_partial( 'chromax_testimonial_text', array(
		'selector'            => '.front-testimonials .section-title-right .desc',
		'settings'            => 'chromax_testimonial_text',
		'render_callback'  => 'chromax_testimonial_text_render_callback',
	) );
	
	// chromax_testimonial_option
	$wp_customize->selective_refresh->add_partial( 'chromax_testimonial_option', array(
		'selector'            => '.front-testimonials .dt_owl_carousel'
	) );
	
	// chromax_achivement_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_achivement_ttl', array(
		'selector'            => '.front-achieve .section-title .sub-title .text-animate',
		'settings'            => 'chromax_achivement_ttl',
		'render_callback'  => 'chromax_achivement_ttl_render_callback',
	) );
	
	// chromax_achivement_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_achivement_subttl', array(
		'selector'            => '.front-achieve .section-title .title',
		'settings'            => 'chromax_achivement_subttl',
		'render_callback'  => 'chromax_achivement_subttl_render_callback',
	) );
	
	// chromax_achivement_text
	$wp_customize->selective_refresh->add_partial( 'chromax_achivement_text', array(
		'selector'            => '.front-achieve .section-title .desc',
		'settings'            => 'chromax_achivement_text',
		'render_callback'  => 'chromax_achivement_text_render_callback',
	) );
	
	// chromax_achivement_option
	$wp_customize->selective_refresh->add_partial( 'chromax_achivement_option', array(
		'selector'            => '.front-achieve .dt-row.dt-g-0'
	) );
	
	// chromax_work_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_work_ttl', array(
		'selector'            => '.front-process .section-title .sub-title .text-animate',
		'settings'            => 'chromax_work_ttl',
		'render_callback'  => 'chromax_work_ttl_render_callback',
	) );
	
	// chromax_work_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_work_subttl', array(
		'selector'            => '.front-process .section-title .title',
		'settings'            => 'chromax_work_subttl',
		'render_callback'  => 'chromax_work_subttl_render_callback',
	) );
	
	// chromax_work_text
	$wp_customize->selective_refresh->add_partial( 'chromax_work_text', array(
		'selector'            => '.front-process .process-content .text',
		'settings'            => 'chromax_work_text',
		'render_callback'  => 'chromax_work_text_render_callback',
	) );
	
	// chromax_work_btn_lbl
	$wp_customize->selective_refresh->add_partial( 'chromax_work_btn_lbl', array(
		'selector'            => '.front-process .process-content .dt-btn',
		'settings'            => 'chromax_work_btn_lbl',
		'render_callback'  => 'chromax_work_btn_lbl_render_callback',
	) );
	
	// chromax_work_option
	$wp_customize->selective_refresh->add_partial( 'chromax_work_option', array(
		'selector'            => '.front-process .dt-row.dt-g-4',
	) );
	
	// chromax_offer_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_offer_ttl', array(
		'selector'            => '.front-offer .section-title .sub-title .text-animate',
		'settings'            => 'chromax_offer_ttl',
		'render_callback'  => 'chromax_offer_ttl_render_callback',
	) );
	
	// chromax_offer_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_offer_subttl', array(
		'selector'            => '.front-offer .section-title .title',
		'settings'            => 'chromax_offer_subttl',
		'render_callback'  => 'chromax_offer_subttl_render_callback',
	) );
	
	// chromax_offer2_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_offer2_ttl', array(
		'selector'            => '.front-offer2 .section-title .sub-title .text-animate',
		'settings'            => 'chromax_offer2_ttl',
		'render_callback'  => 'chromax_offer2_ttl_render_callback',
	) );
	
	// chromax_offer2_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_offer2_subttl', array(
		'selector'            => '.front-offer2 .section-title .title',
		'settings'            => 'chromax_offer2_subttl',
		'render_callback'  => 'chromax_offer2_subttl_render_callback',
	) );
	
	// chromax_offer2_btn_lbl
	$wp_customize->selective_refresh->add_partial( 'chromax_offer2_btn_lbl', array(
		'selector'            => '.front-offer2 .dt-row.dt-mt-6 .dt-btn',
		'settings'            => 'chromax_offer2_btn_lbl',
		'render_callback'  => 'chromax_offer2_btn_lbl_render_callback',
	) );
	
	// chromax_gallery_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_gallery_ttl', array(
		'selector'            => '.front-gallery .section-title .sub-title .text-animate',
		'settings'            => 'chromax_gallery_ttl',
		'render_callback'  => 'chromax_gallery_ttl_render_callback',
	) );
	
	// chromax_gallery_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_gallery_subttl', array(
		'selector'            => '.front-gallery .section-title .title',
		'settings'            => 'chromax_gallery_subttl',
		'render_callback'  => 'chromax_gallery_subttl_render_callback',
	) );
	
	// chromax_gallery_text
	$wp_customize->selective_refresh->add_partial( 'chromax_gallery_text', array(
		'selector'            => '.front-gallery .section-title .text',
		'settings'            => 'chromax_gallery_text',
		'render_callback'  => 'chromax_gallery_text_render_callback',
	) );
	
	// chromax_faq_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_faq_ttl', array(
		'selector'            => '.front-faq .section-title .sub-title .text-animate',
		'settings'            => 'chromax_faq_ttl',
		'render_callback'  => 'chromax_faq_ttl_render_callback',
	) );
	
	// chromax_faq_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_faq_subttl', array(
		'selector'            => '.front-faq .section-title .title',
		'settings'            => 'chromax_faq_subttl',
		'render_callback'  => 'chromax_faq_subttl_render_callback',
	) );
	
	// chromax_faq_option
	$wp_customize->selective_refresh->add_partial( 'chromax_faq_option', array(
		'selector'            => '.front-faq .accordion-outer'
	) );
	
	// chromax_pricing_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pricing_ttl', array(
		'selector'            => '.front-pricing .section-title .sub-title .text-animate',
		'settings'            => 'chromax_pricing_ttl',
		'render_callback'  => 'chromax_pricing_ttl_render_callback',
	) );
	
	// chromax_pricing_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pricing_subttl', array(
		'selector'            => '.front-pricing .section-title .title',
		'settings'            => 'chromax_pricing_subttl',
		'render_callback'  => 'chromax_pricing_subttl_render_callback',
	) );
	
	// chromax_cta_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_cta_ttl', array(
		'selector'            => '.front-cta .section-title .sub-title .text-animate',
		'settings'            => 'chromax_cta_ttl',
		'render_callback'  => 'chromax_cta_ttl_render_callback',
	) );
	
	// chromax_cta_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_cta_subttl', array(
		'selector'            => '.front-cta .section-title .title',
		'settings'            => 'chromax_cta_subttl',
		'render_callback'  => 'chromax_cta_subttl_render_callback',
	) );
	
	// chromax_cta_text
	$wp_customize->selective_refresh->add_partial( 'chromax_cta_text', array(
		'selector'            => '.front-cta .section-title .desc',
		'settings'            => 'chromax_cta_text',
		'render_callback'  => 'chromax_cta_text_render_callback',
	) );
	
	// chromax_cta_btn_lbl
	$wp_customize->selective_refresh->add_partial( 'chromax_cta_btn_lbl', array(
		'selector'            => '.front-cta .dt-btn',
		'settings'            => 'chromax_cta_btn_lbl',
		'render_callback'  => 'chromax_cta_btn_lbl_render_callback',
	) );
	
	// chromax_blog_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_blog_ttl', array(
		'selector'            => '.front-posts .section-title .sub-title .text-animate',
		'settings'            => 'chromax_blog_ttl',
		'render_callback'  => 'chromax_blog_ttl_render_callback',
	) );
	
	// chromax_blog_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_blog_subttl', array(
		'selector'            => '.front-posts .section-title .title',
		'settings'            => 'chromax_blog_subttl',
		'render_callback'  => 'chromax_blog_subttl_render_callback',
	) );
	
	// chromax_product_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_product_ttl', array(
		'selector'            => '.front-product .section-title .sub-title .text-animate',
		'settings'            => 'chromax_product_ttl',
		'render_callback'  => 'chromax_product_ttl_render_callback',
	) );
	
	// chromax_product_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_product_subttl', array(
		'selector'            => '.front-product .section-title .title',
		'settings'            => 'chromax_product_subttl',
		'render_callback'  => 'chromax_product_subttl_render_callback',
	) );
	
	// chromax_about2_left_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_about2_left_ttl', array(
		'selector'            => '.front-about2 .section-title .sub-title .text-animate',
		'settings'            => 'chromax_about2_left_ttl',
		'render_callback'  => 'chromax_about2_left_ttl_render_callback',
	) );
	
	// chromax_about2_left_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_about2_left_subttl', array(
		'selector'            => '.front-about2 .section-title .title',
		'settings'            => 'chromax_about2_left_subttl',
		'render_callback'  => 'chromax_about2_left_subttl_render_callback',
	) );
	
	// chromax_about2_right_text
	$wp_customize->selective_refresh->add_partial( 'chromax_about2_right_text', array(
		'selector'            => '.front-about2 .about-image-outer .about-text',
		'settings'            => 'chromax_about2_right_text',
		'render_callback'  => 'chromax_about2_right_text_render_callback',
	) );
	
	// chromax_timeline_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_timeline_ttl', array(
		'selector'            => '.front-companyhistory .section-title .sub-title .text-animate',
		'settings'            => 'chromax_timeline_ttl',
		'render_callback'  => 'chromax_timeline_ttl_render_callback',
	) );
	
	// chromax_timeline_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_timeline_subttl', array(
		'selector'            => '.front-companyhistory .section-title .title',
		'settings'            => 'chromax_timeline_subttl',
		'render_callback'  => 'chromax_timeline_subttl_render_callback',
	) );
	
	// chromax_timeline_option
	$wp_customize->selective_refresh->add_partial( 'chromax_timeline_option', array(
		'selector'            => '.front-companyhistory .company-history'
	) );
	
	// chromax_team_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_team_ttl', array(
		'selector'            => '.front-team .section-title .sub-title .text-animate',
		'settings'            => 'chromax_team_ttl',
		'render_callback'  => 'chromax_team_ttl_render_callback',
	) );
	
	// chromax_team_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_team_subttl', array(
		'selector'            => '.front-team .section-title .title',
		'settings'            => 'chromax_team_subttl',
		'render_callback'  => 'chromax_team_subttl_render_callback',
	) );
	
	// chromax_team_text
	$wp_customize->selective_refresh->add_partial( 'chromax_team_text', array(
		'selector'            => '.front-team .team-info .text',
		'settings'            => 'chromax_team_text',
		'render_callback'  => 'chromax_team_text_render_callback',
	) );
	
	// chromax_team_btn_lbl
	$wp_customize->selective_refresh->add_partial( 'chromax_team_btn_lbl', array(
		'selector'            => '.front-team .team-info .dt-btn',
		'settings'            => 'chromax_team_btn_lbl',
		'render_callback'  => 'chromax_team_btn_lbl_render_callback',
	) );
	
	// chromax_team_option
	$wp_customize->selective_refresh->add_partial( 'chromax_team_option', array(
		'selector'            => '.front-team .team-flex'
	) );
	
	// chromax_pg_portfolio_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_portfolio_ttl', array(
		'selector'            => '.page-project .section-title .sub-title .text-animate',
		'settings'            => 'chromax_pg_portfolio_ttl',
		'render_callback'  => 'chromax_pg_portfolio_ttl_render_callback',
	) );
	
	// chromax_pg_portfolio_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_portfolio_subttl', array(
		'selector'            => '.page-project .section-title .title',
		'settings'            => 'chromax_pg_portfolio_subttl',
		'render_callback'  => 'chromax_pg_portfolio_subttl_render_callback',
	) );
	
	// chromax_pg_career_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_career_ttl', array(
		'selector'            => '.page-career .section-title .sub-title .text-animate',
		'settings'            => 'chromax_pg_career_ttl',
		'render_callback'  => 'chromax_pg_career_ttl_render_callback',
	) );
	
	// chromax_pg_career_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_career_subttl', array(
		'selector'            => '.page-career .section-title .title',
		'settings'            => 'chromax_pg_career_subttl',
		'render_callback'  => 'chromax_pg_career_subttl_render_callback',
	) );
	
	// chromax_pg_faq_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_faq_ttl', array(
		'selector'            => '.page-faq .section-title .sub-title .text-animate',
		'settings'            => 'chromax_pg_faq_ttl',
		'render_callback'  => 'chromax_pg_faq_ttl_render_callback',
	) );
	
	// chromax_pg_faq_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_faq_subttl', array(
		'selector'            => '.page-faq .section-title .title',
		'settings'            => 'chromax_pg_faq_subttl',
		'render_callback'  => 'chromax_pg_faq_subttl_render_callback',
	) );
	
	// chromax_pg_faq_option
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_faq_option', array(
		'selector'            => '.page-faq .accordion-outer'
	) );
	
	// chromax_pg_pricing_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_pricing_ttl', array(
		'selector'            => '.page-pricing .section-title .sub-title .text-animate',
		'settings'            => 'chromax_pg_pricing_ttl',
		'render_callback'  => 'chromax_pg_pricing_ttl_render_callback',
	) );
	
	// chromax_pg_pricing_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_pricing_subttl', array(
		'selector'            => '.page-pricing .section-title .title',
		'settings'            => 'chromax_pg_pricing_subttl',
		'render_callback'  => 'chromax_pg_pricing_subttl_render_callback',
	) );
	
	// chromax_pg_service_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_service_ttl', array(
		'selector'            => '.page-service .section-title .sub-title .text-animate',
		'settings'            => 'chromax_pg_service_ttl',
		'render_callback'  => 'chromax_pg_service_ttl_render_callback',
	) );
	
	// chromax_pg_service_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_service_subttl', array(
		'selector'            => '.page-service .section-title .title',
		'settings'            => 'chromax_pg_service_subttl',
		'render_callback'  => 'chromax_pg_service_subttl_render_callback',
	) );
	
	// chromax_pg_service_text
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_service_text', array(
		'selector'            => '.page-service .dt-mt-5.dt-text-center .text',
		'settings'            => 'chromax_pg_service_text',
		'render_callback'  => 'chromax_pg_service_text_render_callback',
	) );
	
	// chromax_pg_service_btn_lbl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_service_btn_lbl', array(
		'selector'            => '.page-service .dt-mt-5.dt-text-center .dt-btn',
		'settings'            => 'chromax_pg_service_btn_lbl',
		'render_callback'  => 'chromax_pg_service_btn_lbl_render_callback',
	) );
	
	// chromax_pg_service_option
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_service_option', array(
		'selector'            => '.page-service .dt-row.dt-g-4',
	) );
	
	// chromax_pg_gallery_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_gallery_ttl', array(
		'selector'            => '.page-gallery .section-title .sub-title .text-animate',
		'settings'            => 'chromax_pg_gallery_ttl',
		'render_callback'  => 'chromax_pg_gallery_ttl_render_callback',
	) );
	
	// chromax_pg_gallery_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_gallery_subttl', array(
		'selector'            => '.page-gallery .section-title .title',
		'settings'            => 'chromax_pg_gallery_subttl',
		'render_callback'  => 'chromax_pg_gallery_subttl_render_callback',
	) );
	
	// chromax_pg_gallery_text
	$wp_customize->selective_refresh->add_partial( 'chromax_pg_gallery_text', array(
		'selector'            => '.page-gallery .section-title .text',
		'settings'            => 'chromax_pg_gallery_text',
		'render_callback'  => 'chromax_pg_gallery_text_render_callback',
	) );
	
	// chromax_contact_form_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_contact_form_ttl', array(
		'selector'            => '.front-contact-form .ct-form.section-title .sub-title .text-animate',
		'settings'            => 'chromax_contact_form_ttl',
		'render_callback'  => 'chromax_contact_form_ttl_render_callback',
	) );
	
	// chromax_contact_form_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_contact_form_subttl', array(
		'selector'            => '.front-contact-form .ct-form.section-title .title',
		'settings'            => 'chromax_contact_form_subttl',
		'render_callback'  => 'chromax_contact_form_subttl_render_callback',
	) );
	
	// chromax_contact_info_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_contact_info_ttl', array(
		'selector'            => '.front-contact-form .dt_contact-info_box .title',
		'settings'            => 'chromax_contact_info_ttl',
		'render_callback'  => 'chromax_contact_info_ttl_render_callback',
	) );
	
	// chromax_contact_info_text
	$wp_customize->selective_refresh->add_partial( 'chromax_contact_info_text', array(
		'selector'            => '.front-contact-form .dt_contact-info_box .description',
		'settings'            => 'chromax_contact_info_text',
		'render_callback'  => 'chromax_contact_info_text_render_callback',
	) );
	
	// chromax_location_ttl
	$wp_customize->selective_refresh->add_partial( 'chromax_location_ttl', array(
		'selector'            => '.front-location .section-title .sub-title .text-animate',
		'settings'            => 'chromax_location_ttl',
		'render_callback'  => 'chromax_location_ttl_render_callback',
	) );
	
	// chromax_location_subttl
	$wp_customize->selective_refresh->add_partial( 'chromax_location_subttl', array(
		'selector'            => '.front-location .section-title .title',
		'settings'            => 'chromax_location_subttl',
		'render_callback'  => 'chromax_location_subttl_render_callback',
	) );
	
	// chromax_location_text
	$wp_customize->selective_refresh->add_partial( 'chromax_location_text', array(
		'selector'            => '.front-location .section-title .text',
		'settings'            => 'chromax_location_text',
		'render_callback'  => 'chromax_location_text_render_callback',
	) );
	
	// chromax_location_option
	$wp_customize->selective_refresh->add_partial( 'chromax_location_option', array(
		'selector'            => '.front-location .dt-row.dt-g-4'
	) );
	}
add_action( 'customize_register', 'chromax_site_selective_partials' );