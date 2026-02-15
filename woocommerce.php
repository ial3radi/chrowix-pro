<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Chromax Pro
 */

get_header();
$chromax_shop_pg_sidebar_option = get_theme_mod('chromax_shop_pg_sidebar_option', 'right_sidebar'); 
?>
<section class="woo-products dt-py-default">
	<div class="dt-container">
		<div class="dt-row dt-g-5">
			<?php if($chromax_shop_pg_sidebar_option == 'left_sidebar'): get_sidebar('woocommerce'); endif; ?>
			<?php if($chromax_shop_pg_sidebar_option == 'no_sidebar'): ?>
				<div class="dt-col-lg-12 dt-col-md-12 dt-col-12 wow fadeInUp">
			<?php else: ?>	
				<div id="dt-main" class="dt-col-lg-8 dt-col-md-12 dt-col-12 wow fadeInUp">
			<?php endif; ?>	
				<?php woocommerce_content();  // WooCommerce Content ?>
			</div>
			<?php if($chromax_shop_pg_sidebar_option == 'right_sidebar'): get_sidebar('woocommerce'); endif; ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>

