<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Chromax
 */

get_header();
$portfolio_cpt_subttl = sanitize_text_field( get_post_meta( get_the_ID(),'portfolio_cpt_subttl', true ));
$portfolio_cpt_btn_link = sanitize_text_field( get_post_meta( get_the_ID(),'portfolio_cpt_btn_link', true ));
$portfolio_cpt_btn_link_target 	= sanitize_text_field( get_post_meta( get_the_ID(),'portfolio_cpt_btn_link_target', true ));

if($portfolio_cpt_btn_link) { 
	$portfolio_cpt_btn_link; 
}	
else { 
	$portfolio_cpt_btn_link = get_post_permalink(); 
} 
if($portfolio_cpt_btn_link_target) { $target= "target='_blank'"; }else{ $target= "";} 
?>
<section id="dt_project" class="dt_project dt-py-default">
	<div class="dt-container">
		<div class="dt-row">
			<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12 wow fadeInUp animated" data-wow-delay="0ms" data-wow-duration="1500ms">
				<div class="single-project-item">
					<div class="single-project-thumb">
						<?php if ( has_post_thumbnail() ) { the_post_thumbnail(); } ?>
					</div>
					<div class="single-project-wrap">
						<h2 class="title"><?php echo esc_html(the_title()); ?></h2>
						<div class="single-project-content">
							<?php if ( ! empty( $portfolio_cpt_subttl ) ) : ?>
								<h4 class="title"><?php echo esc_html($portfolio_cpt_subttl); ?></h4>
							<?php endif; ?>	
						</div>
					</div>
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>

