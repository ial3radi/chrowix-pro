<?php 
/**
Template Name: Portfolio Page
*/
get_header();
$chromax_pg_portfolio_ttl		= get_theme_mod('chromax_pg_portfolio_ttl','Complete Projects'); 
$chromax_pg_portfolio_subttl	= get_theme_mod('chromax_pg_portfolio_subttl','Our recently completed <br> projects list');  
$chromax_pg_portfolio_column	= get_theme_mod('chromax_pg_portfolio_column','4'); 
$chromax_pg_portfolio_cat		= get_theme_mod('chromax_pg_portfolio_cat'); 
$chromax_pg_portfolio_num		= get_theme_mod('chromax_pg_portfolio_num','9'); 
$tax = 'portfolio_categories'; 
$tax_terms = get_terms($tax);
do_action('chromax_pg_portfolio_option_before');
?>	
<section id="dt_project" class="dt_project dt_project--one dt-py-default page-project">
	<div class="dt-container">
		<?php if ( ! empty( $chromax_pg_portfolio_ttl )  || ! empty( $chromax_pg_portfolio_subttl )) : ?>
		<div class="dt-row justify-content-center">
			<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
				<div class="section-title dt-text-center dt-mb-6">
					<?php if ( ! empty( $chromax_pg_portfolio_ttl ) ) : ?>
						<div class="sub-title">
							<div class="anime-dots"><span></span></div>
							<span class="text-animate"><?php echo wp_kses_post($chromax_pg_portfolio_ttl); ?></span>
							<div class="anime-dots"><span></span></div>
						</div>
					<?php endif; ?>	
					
					<?php if ( ! empty( $chromax_pg_portfolio_subttl ) ) : ?>
						<h2 class="title text-animate"><?php echo wp_kses_post($chromax_pg_portfolio_subttl); ?></h2>
					<?php endif; ?>	
				</div>
			</div>
		</div>
	<?php endif; ?>	
	<?php if(!empty($chromax_pg_portfolio_cat)): 
		$count = count($chromax_pg_portfolio_cat);
		if ( $count > 0 ){
	 ?>
		<div class="dt-filter-wrapper-1">
			<div class="dt-row dt-mb-5">
				<div class="dt-col-12 dt-text-center">
					<div class="dt-tab-filter">
						<?php foreach ( $chromax_pg_portfolio_cat as $i=> $category ) { 
							$cat_name = get_term_by( 'slug', $category, 'portfolio_categories' );
						?>
							<?php if($i == 0){ ?>
								<a href="#" data-filter=".<?php  echo esc_attr($cat_name->slug); ?>" class="active"><?php  echo esc_html($cat_name->name); ?></a>
							<?php }else{ ?>
								<a href="#" data-filter=".<?php  echo esc_attr($cat_name->slug); ?>"><?php  echo esc_html($cat_name->name); ?></a>
						<?php } } ?>
					</div>
				</div>
			</div>
			<div id="dt-filter-init-1" class="dt-row dt-g-4 justify-content-center dt_project_row dt-filter-init">
				<?php 
					$args = array( 'post_type' => 'chromax_port_cpt',
					'posts_per_page' => $chromax_pg_portfolio_num,
					'tax_query' => array(
								array(
								  'taxonomy' => 'portfolio_categories',
								  'field' => 'slug',
								  'terms' => $chromax_pg_portfolio_cat
								)
							  ),
							);  	
					$chromax_portoflio = new WP_Query( $args ); 
					if( $chromax_portoflio->have_posts() )
					{
						$i = 0;	
						while ( $chromax_portoflio->have_posts() ) : $chromax_portoflio->the_post();
						$terms = get_the_terms( $post->ID, 'portfolio_categories' );
									
						if ( $terms && ! is_wp_error( $terms ) ) : 
							$links = array();

							foreach ( $terms as $term ) 
							{
								$links[] = $term->slug;
							}
							
							$tax = join( ' ', $links );		
						else :	
							$tax = '';	
						endif;
				?>
					<div class="dt-col-lg-<?php echo esc_attr($chromax_pg_portfolio_column); ?> dt-col-sm-6 dt-col-12 dt-filter-item <?php echo strtolower($tax); ?>">
						<?php get_template_part('template-parts/content/portfolio','content');  ?>
					</div>
				<?php endwhile; } ?>
			</div>
		</div>
		<?php  } endif; ?>
	</div>
</section>
<?php do_action('chromax_pg_portfolio_option_after');
get_footer(); ?>