( function( api ) {

	// Extends our custom "example-1" section.
	api.sectionConstructor['plugin-section'] = api.Section.extend( {

		// No events for this type of section.
		attachEvents: function () {},

		// Always make the section active.
		isContextuallyActive: function () {
			return true;
		}
	} );

} )( wp.customize );


function chromaxfrontpagesectionsscroll( chromax_section_id ){
    var navigation_id = "dt_slider";

    var $contents = jQuery('#customize-preview iframe').contents();

    switch ( chromax_section_id ) {
        case 'accordion-section-information_options':
        navigation_id = "dt_information";
        break;

        case 'accordion-section-about_options':
        navigation_id = "dt_about";
        break;
		
		case 'accordion-section-service_options':
        navigation_id = "dt_service";
        break;
		
		case 'accordion-section-portfolio_options':
        navigation_id = "dt_project";
        break;
		
		case 'accordion-section-marquee_options':
        navigation_id = "dt_marquee";
        break;
		
		case 'accordion-section-sponsor_options':
        navigation_id = "dt_clients";
        break;
		
		case 'accordion-section-why_choose_options':
        navigation_id = "dt_why_choose_us";
        break;
		
		case 'accordion-section-testimonial_options':
        navigation_id = "dt_testimonials";
        break;
		
		case 'accordion-section-achivement_options':
        navigation_id = "dt_achieve";
        break;
		
		
		case 'accordion-section-work_options':
        navigation_id = "dt_process";
        break;
		
		case 'accordion-section-offer_options':
        navigation_id = "dt_offer";
        break;
		
		case 'accordion-section-offer2_options':
        navigation_id = "dt_offer2";
        break;
		
		case 'accordion-section-gallery_options':
        navigation_id = "dt_gallery";
        break;
		
		case 'accordion-section-faq_options':
        navigation_id = "dt_faq";
        break;
		
		case 'accordion-section-pricing_options':
        navigation_id = "dt_pricing";
        break;
		
		case 'accordion-section-cta_options':
        navigation_id = "dt_cta";
        break;
		
		case 'accordion-section-blog_options':
        navigation_id = "dt_posts";
        break;
		
		case 'accordion-section-product_options':
        navigation_id = "dt_product";
        break;
		
		case 'accordion-section-about2_options':
        navigation_id = "dt_about2";
        break;
		
		case 'accordion-section-marquee2_options':
        navigation_id = "dt_marquee2";
        break;
		
		case 'accordion-section-timeline_options':
        navigation_id = "dt_company_history";
        break;
		
		case 'accordion-section-team_options':
        navigation_id = "dt_team";
        break;
		
		case 'accordion-section-contact_form_options':
        navigation_id = "dt_contact";
        break;
		
		case 'accordion-section-location_options':
        navigation_id = "dt_contact_location";
        break;
		
		case 'accordion-section-map_options':
        navigation_id = "dt_map";
        break;
		
    }

    if( $contents.find('#'+navigation_id).length > 0 ){
        $contents.find("html, body").animate({
        scrollTop: $contents.find( "#" + navigation_id ).offset().top
        }, 1000);
    }
}



 jQuery('body').on('click', '#sub-accordion-panel-chromax_frontpage_options .control-subsection .accordion-section-title', function(event) {
        var chromax_section_id = jQuery(this).parent('.control-subsection').attr('id');
        chromaxfrontpagesectionsscroll( chromax_section_id );
});