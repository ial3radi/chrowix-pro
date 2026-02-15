<?php
/**
 * Template part for displaying page content in page.php.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Chromax
 */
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
<div class="project-item">
	<div class="project-inner">
		<div class="project-image">
			<a class="project-link-arrow" href="<?php echo esc_url($portfolio_cpt_btn_link); ?>" <?php echo esc_attr($target); ?>></a>
			<?php if ( has_post_thumbnail() ) { the_post_thumbnail(); } ?>	
			<div class="project-overlay">
				<div class="designation"><?php the_title(); ?></div>
				<?php if ( ! empty( $portfolio_cpt_subttl ) ) : ?>
					<h4 class="title"><a href="<?php echo esc_url($portfolio_cpt_btn_link); ?>"><?php echo esc_html($portfolio_cpt_subttl); ?></a></h4>
				<?php endif; ?>	
			</div>
		</div>
		<a class="project-link-arrow" href="#">
			<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/gallery-icon.svg" alt="" />
		</a>
	</div>
</div>