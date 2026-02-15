<?php
/*=========================================
 WPML and Polylang compatibility functions
=========================================*/
/**
 * Filter to translate strings
 */
function chromax_translate_single_string( $original_value, $domain ) {
	if ( is_customize_preview() ) {
		$wpml_translation = $original_value;
	} else {
		$wpml_translation = apply_filters( 'wpml_translate_single_string', $original_value, $domain, $original_value );
		if ( $wpml_translation === $original_value && function_exists( 'pll__' ) ) {
			return pll__( $original_value );
		}
	}
	return $wpml_translation;
}
add_filter( 'chromax_translate_single_string', 'chromax_translate_single_string', 10, 2 );

/**
 * Helper to register pll string.
 */
function chromax_pll_string_register_helper( $theme_mod ) {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}
	
	$repeater_content = get_theme_mod( $theme_mod );
	$repeater_content = json_decode( $repeater_content );
	if ( ! empty( $repeater_content ) ) {
		foreach ( $repeater_content as $repeater_item ) {
			foreach ( $repeater_item as $field_name => $field_value ) {
				if ( $field_value !== 'undefined' ) {
					if ( $field_name !== 'id' ) {
						$f_n = ucfirst( $field_name );
						pll_register_string( $f_n, $field_value);
					}
				}
			}
		}
	}
}


/*==================================================================================
Social Icon
==================================================================================*/
function chromax_header_social_strings() {
	$default = chromax_get_social_icon_default();
	chromax_pll_string_register_helper( 'chromax_hdr_social', $default, 'Header Section Social' );
}


/*==================================================================================
 Slider Section
==================================================================================*/
function chromax_slider_strings() {
	$default = chromax_slider_options_default();
	chromax_pll_string_register_helper( 'chromax_slider_option', $default, 'Slider section' );
}

/*==================================================================================
 Information Section
==================================================================================*/
function chromax_information_strings() {
	$default = chromax_information_options_default();
	chromax_pll_string_register_helper( 'chromax_information_option', $default, 'Information section' );
}

/*==================================================================================
 Marquee Section
==================================================================================*/
function chromax_about_marquee_strings() {
	$default = chromax_marquee_options_default();
	chromax_pll_string_register_helper( 'chromax_about_marquee_option', $default, 'About Marquee section' );
}

/*==================================================================================
 Service Section
==================================================================================*/
function chromax_service_strings() {
	$default = chromax_service_options_default();
	chromax_pll_string_register_helper( 'chromax_service_option', $default, 'Service section' );
}

/*==================================================================================
 Marquee Section
==================================================================================*/
function chromax_marquee_strings() {
	$default = chromax_marquee2_options_default();
	chromax_pll_string_register_helper( 'chromax_marquee_option', $default, 'Marquee section' );
}

/*==================================================================================
 Sponsor Section
==================================================================================*/
function chromax_sponsor_strings() {
	$default = chromax_sponsor_options_default();
	chromax_pll_string_register_helper( 'chromax_sponsor_option', $default, 'Sponsor section' );
}

/*==================================================================================
 Why Choose Section
==================================================================================*/
function chromax_why_choose_strings() {
	$default = chromax_why_choose_options_default();
	chromax_pll_string_register_helper( 'chromax_why_choose_right_option', $default, 'Why Choose section' );
}

/*==================================================================================
 Testimonial Section
==================================================================================*/
function chromax_testimonial_strings() {
	$default = chromax_testimonial_options_default();
	chromax_pll_string_register_helper( 'chromax_testimonial_option', $default, 'Testimonial section' );
}

/*==================================================================================
 Achivement Section
==================================================================================*/
function chromax_achivement_strings() {
	$default = chromax_achivement_options_default();
	chromax_pll_string_register_helper( 'chromax_achivement_option', $default, 'Achivement section' );
}

/*==================================================================================
 Work Section
==================================================================================*/
function chromax_work_strings() {
	$default = chromax_work_options_default();
	chromax_pll_string_register_helper( 'chromax_work_option', $default, 'Work section' );
}

/*==================================================================================
 Offer Section
==================================================================================*/
function chromax_offer_strings() {
	$default = chromax_offer_options_default();
	chromax_pll_string_register_helper( 'chromax_offer_option', $default, 'Offer section' );
}

/*==================================================================================
 Offer 2 Section
==================================================================================*/
function chromax_offer2_strings() {
	$default = chromax_offer2_options_default();
	chromax_pll_string_register_helper( 'chromax_offer2_option', $default, 'Offer 2 section' );
}

/*==================================================================================
 FAQ Section
==================================================================================*/
function chromax_faq_strings() {
	$default = chromax_faq_options_default();
	chromax_pll_string_register_helper( 'chromax_faq_option', $default, 'FAQ section' );
}

/*==================================================================================
 Marquee 2 Section
==================================================================================*/
function chromax_marquee2_strings() {
	$default = chromax_marquee_options_default();
	chromax_pll_string_register_helper( 'chromax_marquee2_option', $default, 'Marquee 2 section' );
}

/*==================================================================================
 Timeline Section
==================================================================================*/
function chromax_timeline_strings() {
	$default = chromax_timeline_options_default();
	chromax_pll_string_register_helper( 'chromax_timeline_option', $default, 'Timeline section' );
}

/*==================================================================================
 Team Section
==================================================================================*/
function chromax_team_strings() {
	$default = chromax_team_options_default();
	chromax_pll_string_register_helper( 'chromax_team_option', $default, 'Team section' );
}

/*==================================================================================
 Contact Form Section
==================================================================================*/
function chromax_contact_info_strings() {
	$default = chromax_contact_info_options_default();
	chromax_pll_string_register_helper( 'chromax_contact_info_option', $default, 'Contact Form section' );
}

/*==================================================================================
 Location Section
==================================================================================*/
function chromax_location_strings() {
	$default = chromax_location_options_default();
	chromax_pll_string_register_helper( 'chromax_location_option', $default, 'Location Form section' );
}

/*==================================================================================
 FAQ Page
==================================================================================*/
function chromax_pg_faq_strings() {
	$default = chromax_faq_options_default();
	chromax_pll_string_register_helper( 'chromax_pg_faq_option', $default, 'FAQ Page' );
}

/*==================================================================================
 Service Page
==================================================================================*/
function chromax_pg_service_strings() {
	$default = chromax_service_options_default();
	chromax_pll_string_register_helper( 'chromax_pg_service_option', $default, 'Service Page' );
}

if ( function_exists( 'pll_register_string' ) ) {
	add_action( 'after_setup_theme', 'chromax_header_social_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_slider_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_information_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_about_marquee_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_service_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_marquee_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_sponsor_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_why_choose_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_testimonial_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_achivement_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_work_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_offer_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_offer2_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_faq_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_marquee2_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_timeline_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_team_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_contact_info_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_location_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_pg_faq_strings', 11 );
	add_action( 'after_setup_theme', 'chromax_pg_service_strings', 11 );
}