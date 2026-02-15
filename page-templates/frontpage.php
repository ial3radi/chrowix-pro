<?php 
/**
Template Name: Frontpage
*/

get_header();

$chromax_frontpage_layout 		= get_theme_mod( 'chromax_frontpage_layout', array( 'slider_option', 'info_option', 'about_option','service_option','portfolio_option','marquee_option','sponsor_option','why_choose_option','testimonial_option','achivement_option','work_option','offer_option','offer2_option','gallery_option','faq_option','pricing_option','cta_option','product_option','blog_option' )); 
?>

<?php
foreach ( $chromax_frontpage_layout as $data_order ) : 

	if ( 'slider_option' === $data_order ) :
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','slider');
		
	 elseif ( 'info_option' === $data_order ) : 
		
		get_template_part('template-parts/prebuilt-sections/frontpage/section','information'); 
		
	elseif ( 'about_option' === $data_order ) : 	
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','about'); 
	
	elseif ( 'service_option' === $data_order ) : 			
		
		get_template_part('template-parts/prebuilt-sections/frontpage/section','service');
		
	elseif ( 'portfolio_option' === $data_order ) :	
			
			get_template_part('template-parts/prebuilt-sections/frontpage/section','portfolio');
	
	elseif ( 'marquee_option' === $data_order ) : 	
		
		get_template_part('template-parts/prebuilt-sections/frontpage/section','marquee');	
		
	elseif ( 'sponsor_option' === $data_order ) :		
		
			get_template_part('template-parts/prebuilt-sections/frontpage/section','sponsor');

	elseif ( 'why_choose_option' === $data_order ) :		
		
			get_template_part('template-parts/prebuilt-sections/frontpage/section','why-choose');		
			
	elseif ( 'testimonial_option' === $data_order ) :		
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','testimonial');
		
	elseif ( 'achivement_option' === $data_order ) :		
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','achivement');
	
	elseif ( 'work_option' === $data_order ) :		
		
			get_template_part('template-parts/prebuilt-sections/frontpage/section','work');	

	elseif ( 'offer_option' === $data_order ) :		
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','offer');	
	
	elseif ( 'offer2_option' === $data_order ) : 	
		
		get_template_part('template-parts/prebuilt-sections/frontpage/section','offer2');
		
	elseif ( 'gallery_option' === $data_order ) :		
		
			get_template_part('template-parts/prebuilt-sections/frontpage/section','gallery');
			
	elseif ( 'faq_option' === $data_order ) :		
		
			get_template_part('template-parts/prebuilt-sections/frontpage/section','faq');
		
	elseif ( 'pricing_option' === $data_order ) :		
			
		get_template_part('template-parts/prebuilt-sections/frontpage/section','pricing');
	
	elseif ( 'cta_option' === $data_order ) :	
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','cta');
	
	elseif ( 'product_option' === $data_order ) :		

		get_template_part('template-parts/prebuilt-sections/frontpage/section','product');
	
	elseif ( 'blog_option' === $data_order ) :		
		
			get_template_part('template-parts/prebuilt-sections/frontpage/section','blog');
	
	elseif ( 'about2_option' === $data_order ) : 	
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','about2');
	
	elseif ( 'marquee2_option' === $data_order ) : 	
		
		get_template_part('template-parts/prebuilt-sections/frontpage/section','marquee2');	
	
	elseif ( 'timeline_option' === $data_order ) :		
		
		get_template_part('template-parts/prebuilt-sections/frontpage/section','timeline');
		
	elseif ( 'team_option' === $data_order ) : 	
		
		get_template_part('template-parts/prebuilt-sections/frontpage/section','team');
		
	elseif ( 'contact_form_option' === $data_order ) :		
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','contact-form');
		
	elseif ( 'location_option' === $data_order ) :		
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','location');	
	
	elseif ( 'map_option' === $data_order ) :		
	
		get_template_part('template-parts/prebuilt-sections/frontpage/section','map');	
		
   endif; endforeach;	
	
 get_footer(); ?>