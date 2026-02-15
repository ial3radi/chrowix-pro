<?php 
/**
Template Name: Career Page
*/

get_header();
$chromax_pg_career_ttl		= get_theme_mod('chromax_pg_career_ttl','Career'); 
$chromax_pg_career_subttl	= get_theme_mod('chromax_pg_career_subttl','Your Career Growth Through IT Solutions.'); 
$chromax_pg_career_column	= get_theme_mod('chromax_pg_career_column','4');  
$chromax_pg_career_num		= get_theme_mod('chromax_pg_career_num','9');
do_action('chromax_pg_career_option_before');
?>	
<section id="dt_career" class="dt_career dt-py-default page-career">
	<div class="dt-container">
		<?php if ( ! empty( $chromax_pg_career_ttl )  || ! empty( $chromax_pg_career_subttl )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
					<div class="section-title dt-text-center dt-mb-6">
						<?php if ( ! empty( $chromax_pg_career_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_pg_career_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_pg_career_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_pg_career_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<div class="dt-row dt-g-4">
			<?php 
				$args = array( 'post_type' => 'chromax_career_cpt','posts_per_page' => $chromax_pg_career_num);  	
				$chromax_career = new WP_Query( $args ); 
				if( $chromax_career->have_posts() )
				{
					while ( $chromax_career->have_posts() ) : $chromax_career->the_post();
			?>
				<div class="dt-col-lg-<?php echo esc_attr($chromax_pg_career_column); ?> dt-col-sm-6 dt-col-12 wow fadeInUp animated" data-wow-delay="0ms" data-wow-duration="1500ms">
					<?php get_template_part('template-parts/content/career','content');  ?>
				</div>
			<?php endwhile; } ?>
		</div>
	</div>
</section>
<?php do_action('chromax_pg_career_option_after');
get_footer(); ?>