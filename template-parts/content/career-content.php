<?php
/**
 * Template part for displaying page content in page.php.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Chromax
 */
$career_cpt_date= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_date', true ));
$career_cpt_cn 	= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_cn', true ));
$career_cpt_location= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_location', true ));
$career_cpt_time 	= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_time', true ));
$career_cpt_position= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_position', true ));
$career_cpt_type 	= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_type', true ));
$career_cpt_package= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_package', true ));
$career_cpt_btn_lbl= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_btn_lbl', true ));
$career_cpt_btn_link= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_btn_link', true ));
$career_cpt_btn_link_target = sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_btn_link_target', true ));

if($career_cpt_btn_link) { 
	$career_cpt_btn_link; 
}	
else { 
	$career_cpt_btn_link = get_post_permalink(); 
} 
if($career_cpt_btn_link_target) { $target= "target='_blank'"; }else{ $target= "";} 
?>
<div class="job-post">
	<div class="job-content">
		<?php if ( ! empty( $career_cpt_date ) ) : ?>
			<div class="job-post_date"><span class="date"><?php echo esc_html($career_cpt_date); ?></span>
				<div class="icon"><i class="fas fa-heart"></i></div>
			</div>
		<?php endif; ?>
		<div class="job-post_author">
			<?php if ( has_post_thumbnail() ) { ?>
				<div class="job-author"><?php the_post_thumbnail(); ?></div>
			<?php } ?>
			<div class="author-info">
				<?php if ( ! empty( $career_cpt_cn ) ) : ?>
					<span class="company-name"><?php echo esc_html($career_cpt_cn); ?></span> 
				<?php endif; ?>
				
				<span class="job-title"><?php the_title(); ?></span> 
				
				<?php if ( ! empty( $career_cpt_location ) ) : ?>
					<span class="location"><i class="fal fa-location-dot"></i> <?php echo esc_html($career_cpt_location); ?></span>
				<?php endif; ?>
			</div>
		</div>
		<div class="job-category">
			<?php if ( ! empty( $career_cpt_time ) ) : ?>
				<a href="#"><?php echo esc_html($career_cpt_time); ?></a> 
			<?php endif; ?>
			
			<?php if ( ! empty( $career_cpt_position ) ) : ?>
				<a href="#"><?php echo esc_html($career_cpt_position); ?></a>
			<?php endif; ?>

			<?php if ( ! empty( $career_cpt_type ) ) : ?>			
				<a href="#"><?php echo esc_html($career_cpt_type); ?></a> 
			<?php endif; ?>
		</div>
	</div>
	<div class="job-wrapper">
		<?php if ( ! empty( $career_cpt_package ) ) : ?>		
			<span class="price"><i class="far fa-circle-dollar dt-mr-2"></i><?php echo esc_html($career_cpt_package); ?></span>
		<?php endif; ?>
		
		<?php if ( ! empty( $career_cpt_btn_lbl ) ) : ?>
			<a href="<?php echo esc_url($career_cpt_btn_link); ?>" <?php echo esc_attr($target); ?> class="dt-btn dt-btn-primary"><?php echo esc_html($career_cpt_btn_lbl); ?></a>
		<?php endif; ?>
	</div>
</div>