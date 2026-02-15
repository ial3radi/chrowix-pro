<?php 
/**
Template Name: Gallery Page
*/
get_header();
$chromax_pg_gallery_ttl		  = get_theme_mod('chromax_pg_gallery_ttl','Our Gallery'); 
$chromax_pg_gallery_subttl	  = get_theme_mod('chromax_pg_gallery_subttl','Our Recent Project Gallery'); 
$chromax_pg_gallery_text	  = get_theme_mod('chromax_pg_gallery_text','It is a long established fact that a reader will be distracted the readable content of a page when looking at layout the point.'); 
do_action('chromax_pg_gallery_option_before');
?>
<section id="dt_gallery" class="dt_gallery dt-py-default page-gallery">
	<div class="dt-container">
		<?php if ( ! empty( $chromax_pg_gallery_ttl )  || ! empty( $chromax_pg_gallery_subttl )  || ! empty( $chromax_pg_gallery_text )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
					<div class="section-title dt-text-center dt-mb-6">
						<?php if ( ! empty( $chromax_pg_gallery_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_pg_gallery_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_pg_gallery_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_pg_gallery_subttl); ?></h2>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_pg_gallery_text ) ) : ?>
							<div class="text"><?php echo wp_kses_post($chromax_pg_gallery_text); ?></div>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<div class="dt-row">
			<div class="dt-col-lg-12">
				<?php dynamic_sidebar('chromax-gallery-widget'); ?>
			</div>
		</div>
	</div>
</section>
<?php do_action('chromax_pg_gallery_option_after');
get_footer(); ?>