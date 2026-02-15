<?php  
$chromax_product_ttl		= get_theme_mod('chromax_product_ttl','Our Products'); 
$chromax_product_subttl		= get_theme_mod('chromax_product_subttl','Latest Products from the Shop');  
$chromax_product_cat		= get_theme_mod('chromax_product_cat'); 
$chromax_product_num		= get_theme_mod('chromax_product_num','8'); 
$chromax_product_column		= get_theme_mod('chromax_product_column','4'); 
do_action('chromax_product_option_before');
if ( class_exists( 'woocommerce' ) ) {
$args                   = array(
	'post_type' => 'product',
	'posts_per_page' => $chromax_product_num,
);
$args['tax_query'] = array(
	array(
		'taxonomy' => 'product_cat',
		'field' => 'slug',
		'terms' => $chromax_product_cat,
	),
);
do_action('chromax_product_option_before');
?>
<section id="dt_product" class="dt_product dt-py-default front-product">
	<div class="dt-container">
		<?php if ( ! empty( $chromax_product_ttl )  || ! empty( $chromax_product_subttl )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
					<div class="section-title dt-text-center dt-mb-6">
						<?php if ( ! empty( $chromax_product_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_product_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_product_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_product_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<?php if(!empty($chromax_product_cat)): ?>
			<div class="dt-row dt-g-4">
				<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12 wow fadeInUp animated">
					<?php 
					echo do_shortcode('[products limit="'.$chromax_product_num.'" columns="'.$chromax_product_column.'" category="'.implode(',',$chromax_product_cat).'" ]'); ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php } do_action('chromax_product_option_after'); ?>