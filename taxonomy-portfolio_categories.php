<?php
/**
Taxonomy Portfolio Category
**/
get_header();
$chromax_pg_portfolio_column		= get_theme_mod('chromax_pg_portfolio_column','4');
?>
<section id="dt_project" class="dt_project dt_project--one dt-py-default page-portfolio">
	<div class="dt-container">
		<div id="dt-filter-init-1" class="dt-row dt-g-4 justify-content-center dt_project_row">
			 <?php	if( have_posts() ){	while ( have_posts() ) : the_post(); ?>
				<div class="dt-col-lg-<?php echo esc_attr($chromax_pg_portfolio_column); ?> dt-col-sm-6 dt-col-12">
					<?php get_template_part('template-parts/content/portfolio','content');  ?>
				</div>
			<?php endwhile; } ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>