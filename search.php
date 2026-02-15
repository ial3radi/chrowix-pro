<?php
/**
 * The template for displaying search results pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Chromax
 */

get_header();
$chromax_search_pg_sidebar_option= get_theme_mod('chromax_search_pg_sidebar_option', 'right_sidebar');
?>
<section class="dt_posts dt-py-default">
	<div class="dt-container">
		<div class="dt-row dt-g-5">
			<?php if($chromax_search_pg_sidebar_option == 'left_sidebar'): get_sidebar(); endif; ?>
			<?php if($chromax_search_pg_sidebar_option == 'no_sidebar'): ?>
				<div class="dt-col-lg-12 dt-col-md-12 dt-col-12 wow fadeInUp">
			<?php else: ?>	
				<div id="dt-main" class="dt-col-lg-8 dt-col-md-12 dt-col-12 wow fadeInUp">
			<?php endif;
				if( have_posts() ):
					/* Start the Loop */
					 while( have_posts() ) : the_post();?>
						<div class="dt-col-lg-12 dt-mb-4 wow fadeInUp animated" data-wow-delay="100ms" data-wow-duration="1500ms">
							<?php get_template_part('template-parts/content/content','page'); ?>
						</div>
					<?php endwhile; 
					/* End the Loop */
					
					/* Post Navigation */
					the_posts_navigation();
					 else: get_template_part('template-parts/content/content','none'); 
			    endif; 
				?>
			</div>
			<?php if($chromax_search_pg_sidebar_option == 'right_sidebar'): get_sidebar(); endif; ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>
