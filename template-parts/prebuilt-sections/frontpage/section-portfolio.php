<?php  
$chromax_portfolio_ttl		= get_theme_mod('chromax_portfolio_ttl','Complete Projects'); 
$chromax_portfolio_subttl	= get_theme_mod('chromax_portfolio_subttl','Our Recently Completed Projects List'); 
$chromax_portfolio_column		= get_theme_mod('chromax_portfolio_column','3'); 
$chromax_portfolio_cat			= get_theme_mod('chromax_portfolio_cat'); 
$chromax_portfolio_num			= get_theme_mod('chromax_portfolio_num','9'); 
$tax = 'portfolio_categories'; 
$tax_terms = get_terms($tax);
do_action('chromax_portfolio_option_before');
?>	
<section id="dt_project" class="dt_project dt_project--one dt-py-default front-project">
	<?php if ( ! empty( $chromax_portfolio_ttl )  || ! empty( $chromax_portfolio_subttl )) : ?>
		<div class="dt-row justify-content-center">
			<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
				<div class="section-title dt-text-center dt-mb-6">
					<?php if ( ! empty( $chromax_portfolio_ttl ) ) : ?>
						<div class="sub-title">
							<div class="anime-dots"><span></span></div>
							<span class="text-animate"><?php echo wp_kses_post($chromax_portfolio_ttl); ?></span>
							<div class="anime-dots"><span></span></div>
						</div>
					<?php endif; ?>	
					
					<?php if ( ! empty( $chromax_portfolio_subttl ) ) : ?>
						<h2 class="title text-animate"><?php echo wp_kses_post($chromax_portfolio_subttl); ?></h2>
					<?php endif; ?>	
				</div>
			</div>
		</div>
	<?php endif; ?>	
	<div class="dt-container-fluid dt-px-0">
		<div class="dt-row">
			<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12">
				<div class="dt_owl_carousel owl-theme owl-carousel" data-owl-options='{
					"loop": true,
					"nav": false,
					"dots": false,
					"autoplay": true,
					"autoplayTimeout": 5000,
					"autoplayHoverPause": true,                                
					"margin": 16,
					"items": 2,
					"smartSpeed": 1000,
					"stagePadding": 180,
					"responsive": {
						"0": {
							"stagePadding": 10,
							"items": 1
						},
						"375": {
							"stagePadding": 25,
							"items": 1
						},
						"575": {
							"stagePadding": 35,
							"items": 1
							
						},
						"991": {
							"stagePadding": 80,
							"items": 2
						},
						"1199": {
							"items": <?php echo esc_attr($chromax_portfolio_column); ?>
						}
					}
				}'>    
					<?php if(!empty($chromax_portfolio_cat)): 
					$count = count($chromax_portfolio_cat);
					if ( $count > 0 ){
				  ?>
					  <?php 
							$args = array( 'post_type' => 'chromax_port_cpt',
							'posts_per_page' => $chromax_portfolio_num,
							'tax_query' => array(
										array(
										  'taxonomy' => 'portfolio_categories',
										  'field' => 'slug',
										  'terms' => $chromax_portfolio_cat
										)
									  ),
									);  	
							$chromax_portoflio = new WP_Query( $args ); 
							if( $chromax_portoflio->have_posts() )
							{
								$i = 0;	
								while ( $chromax_portoflio->have_posts() ) : $chromax_portoflio->the_post();
						 get_template_part('template-parts/content/portfolio','content');  
						 endwhile; } } endif; 
					?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php do_action('chromax_portfolio_option_after'); ?>