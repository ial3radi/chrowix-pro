<?php 
/**
Template Name: About Page
*/

get_header();

// About Section
$chromax_pg_about_hs_options		= get_theme_mod('chromax_pg_about_hs_options','1');  
if($chromax_pg_about_hs_options=='1'): 
get_template_part('template-parts/prebuilt-sections/frontpage/section','about2');
endif;

// Marquee Section
$chromax_pg_about_marquee_hs_options		= get_theme_mod('chromax_pg_about_marquee_hs_options','1'); 
if($chromax_pg_about_marquee_hs_options=='1'): 
get_template_part('template-parts/prebuilt-sections/frontpage/section','marquee2');
endif;

// Timeline Section
$chromax_pg_about_timeline_hs_options		= get_theme_mod('chromax_pg_about_timeline_hs_options','1'); 
if($chromax_pg_about_timeline_hs_options=='1'): 
get_template_part('template-parts/prebuilt-sections/frontpage/section','timeline');
endif;

// Team Section
$chromax_pg_about_team_hs_options		= get_theme_mod('chromax_pg_about_team_hs_options','1'); 
if($chromax_pg_about_team_hs_options=='1'): 
get_template_part('template-parts/prebuilt-sections/frontpage/section','team');
endif;

// CTA Section
$chromax_pg_about_cta_hs_options		= get_theme_mod('chromax_pg_about_cta_hs_options','1'); 
if($chromax_pg_about_cta_hs_options=='1'): 
get_template_part('template-parts/prebuilt-sections/frontpage/section','cta');
endif;

// Sponsor Section
$chromax_pg_about_sponsor_hs_options		= get_theme_mod('chromax_pg_about_sponsor_hs_options','1'); 
if($chromax_pg_about_sponsor_hs_options=='1'): 
get_template_part('template-parts/prebuilt-sections/frontpage/section','sponsor');
endif;

get_footer(); ?>