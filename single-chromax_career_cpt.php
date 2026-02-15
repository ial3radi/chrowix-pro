<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Chromax
 */

get_header();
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
<section id="dt_career" class="dt_career dt-py-default">
	<div class="dt-container">
		<div class="dt-row">
			<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12 wow fadeInUp animated" data-wow-delay="0ms" data-wow-duration="1500ms">
				<div class="job-post single-job-post">
					<div class="job-content_wrapper">
						<div class="job-content">
							<div class="job-post_author-content">
								<?php if ( ! empty( $career_cpt_date ) ) : ?>
									<span class="date"><?php echo esc_html($career_cpt_date); ?></span>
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
							</div>
							<?php if ( ! empty( $career_cpt_package ) ) : ?>
								<div class="job-post_date">
									<span class="price"><i class="far fa-circle-dollar dt-mr-2"></i><?php echo esc_html($career_cpt_package); ?></span>
								</div>
							<?php endif; ?>
						</div>
					</div>
					<div class="job-category_wrapper">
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
				</div>
			</div>
			<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12 dt-mt-6 wow fadeInUp animated" data-wow-delay="100ms" data-wow-duration="1500ms">
				<div class="job-single">
					<?php the_content(); ?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>