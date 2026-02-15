<?php 
/**
Template Name: Contact Page
*/

get_header();

// Contact Form Section
$chromax_pg_contact_form_hs_options		= get_theme_mod('chromax_pg_contact_form_hs_options','1'); 
if($chromax_pg_contact_form_hs_options=='1'): 
get_template_part('template-parts/prebuilt-sections/frontpage/section','contact-form');
endif;

// Location Section
$chromax_pg_contact_location_hs_options		= get_theme_mod('chromax_pg_contact_location_hs_options','1'); 
if($chromax_pg_contact_location_hs_options=='1'): 
get_template_part('template-parts/prebuilt-sections/frontpage/section','location');
endif;

// Map Section
$chromax_pg_contact_map_hs_options		= get_theme_mod('chromax_pg_contact_map_hs_options','1'); 
if($chromax_pg_contact_map_hs_options=='1'): 
get_template_part('template-parts/prebuilt-sections/frontpage/section','map');	
endif;

get_footer(); ?>