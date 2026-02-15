<?php 
/**
Template Name: Pricing Page
*/
get_header();
$chromax_pg_pricing_ttl		= get_theme_mod('chromax_pg_pricing_ttl','Our Price plans'); 
$chromax_pg_pricing_subttl		= get_theme_mod('chromax_pg_pricing_subttl','Empowering Your Business with our Solutions.'); 
$chromax_pg_pricing_column		= get_theme_mod('chromax_pg_pricing_column','4'); 
$chromax_pg_pricing_cat		= get_theme_mod('chromax_pg_pricing_cat'); 
$chromax_pg_pricing_num		= get_theme_mod('chromax_pg_pricing_num','3');
$post_type = 'chromax_pricing';
$tax = 'pricing_categories'; 
$tax_terms = get_terms($tax);
do_action('chromax_pg_pricing_option_before');
?>	
<section id="dt_pricing" class="dt_pricing dt_pricing--one dt-py-default page-pricing">
	<div class="bg-shape-image" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/bg_one.png"></div>
	<div class="dt-container">
		<?php if ( ! empty( $chromax_pg_pricing_ttl )  || ! empty( $chromax_pg_pricing_subttl )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
					<div class="section-title dt-text-center dt-mb-6">
						<?php if ( ! empty( $chromax_pg_pricing_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_pg_pricing_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_pg_pricing_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_pg_pricing_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<div class="dt-row">
			<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12">
				<?php  
					if(!empty($chromax_pg_pricing_cat)){
					$count = count($chromax_pg_pricing_cat);
					if ( $count > 0 ){
				?>
				<div class="pricing-item-wrap dt_tabs tab_style1">
					<div class="dt-mb-6">
						<ul class="tabs">
							<?php foreach ( $chromax_pg_pricing_cat as $i=> $category ) { 
							$cat_name = get_term_by( 'slug', $category, 'pricing_categories' );
								?>
								<?php if($i == 0){ ?>
									<li><a href="javascript:void(0);" data-tab="<?php  echo esc_attr($cat_name->slug); ?>" class="dt-btn-tab active"><?php  echo esc_html($cat_name->name); ?></a></li>
								<?php }else{ ?>
									<li><a href="javascript:void(0);" data-tab="<?php  echo esc_attr($cat_name->slug); ?>" class="dt-btn-tab"><?php  echo esc_html($cat_name->name); ?></a></li>
							<?php } } ?>
						</ul>
					</div>
					<div class="tab-content">
						<?php	
							$j = 0;
							foreach ( $chromax_pg_pricing_cat as $i=> $category ) { 
							$cat_name = get_term_by( 'slug', $category, 'pricing_categories' );
							$j = $j + 1;
						?>
							<div id="<?php  echo esc_attr($cat_name->slug); ?>" class="tab-pane fade <?php if($i == 0){ echo 'active show'; } ?>">
								<div class="dt-row dt-g-4 justify-content-center">
									<?php 
										$args = array( 'post_type' => 'chromax_pricing',
										'posts_per_page' => $chromax_pg_pricing_num,
										'tax_query' => array(
															array(
															  'taxonomy' => 'pricing_categories',
															  'field' => 'slug',
															  'terms' => $category
															)
														  ),
												);  	
										$pricing = new WP_Query( $args ); 
										if( $pricing->have_posts() )
										{
											$i = 0;
											while ( $pricing->have_posts() ) : $pricing->the_post();
											$plans_subttl 				= sanitize_text_field( get_post_meta( get_the_ID(),'plans_subttl', true ));
											$plans_text 				= sanitize_text_field( get_post_meta( get_the_ID(),'plans_text', true ));
											$plans_icon 				= sanitize_text_field( get_post_meta( get_the_ID(),'plans_icon', true ));
											$plans_currency 		= sanitize_text_field( get_post_meta( get_the_ID(),'plans_currency', true ));
											$plans_price 			= sanitize_text_field( get_post_meta( get_the_ID(),'plans_price', true ));
											$price_content 	= get_post_meta(get_the_ID(), 'price_content', true);
											$plans_button_label 	= sanitize_text_field( get_post_meta( get_the_ID(),'plans_button_label', true ));
											$plans_button_link 		= sanitize_text_field( get_post_meta( get_the_ID(),'plans_button_link', true ));
											$plans_button_link_target 	= sanitize_text_field( get_post_meta( get_the_ID(),'plans_button_link_target', true ));
											$plans_recommend 	= sanitize_text_field( get_post_meta( get_the_ID(),'plans_recommend', true ));
									?>
										<div class="dt-col-lg-<?php echo esc_attr($chromax_pg_pricing_column); ?> dt-col-md-6 dt-col-sm-12">
											<div class="pricing-inner <?php  if($plans_recommend) { echo "active"; } ?>">
												<div class="pricing-bg" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pricing-bg.png"></div>
												
												<?php if(!empty($plans_icon)): ?>
													<div class="pricing-icon">
														<i class="<?php echo esc_attr($plans_icon); ?>"></i>
													</div>
												<?php endif; ?>	
												
												<div class="pricing-subtitle"><?php the_title(); ?></div>
												
												<?php if(!empty($plans_subttl)): ?>
												<div class="pricing-title"><?php echo esc_html($plans_subttl); ?></div>
												<?php endif; ?>	
												
												<?php if(!empty($plans_text)): ?>
													<div class="pricing-text"><?php echo esc_html($plans_text); ?></div>
												<?php endif; ?>	
												
												<?php if(!empty($plans_currency) || !empty($plans_price)): ?>
													<div class="pricing-price"><?php echo esc_html($plans_currency);echo esc_html($plans_price); ?></div>
												<?php endif; ?>	
												<ul class="pricing-list">
													<?php  
														 if(isset($price_content) && is_array($price_content)) {
															foreach($price_content as $price_content){
																echo '<li><i class="fas fa-check"></i>'.wp_kses_post($price_content).'</li>';
															}
														}
													?>
												</ul>
												
												<?php if(!empty($plans_button_label)): ?>
													<a href="<?php echo esc_url($plans_button_link); ?>" <?php  if($plans_button_link_target) { echo "target='_blank'"; } ?> class="dt-btn dt-btn-primary dt-mt-5"><?php echo esc_html($plans_button_label); ?></a>
												<?php endif; ?>	
											</div>
										</div>
									<?php endwhile; } ?>
								</div>
							</div>
						<?php } ?>
					</div>
				</div>
				<?php } }?>
			</div>
		</div>
	</div>
</section>
<?php do_action('chromax_pg_pricing_option_after');
get_footer(); ?>