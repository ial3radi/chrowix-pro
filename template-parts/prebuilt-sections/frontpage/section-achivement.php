<?php  
$chromax_hs_achivement	  = get_theme_mod('chromax_hs_achivement','1');	
$chromax_achivement_ttl	  = get_theme_mod('chromax_achivement_ttl','Achieve'); 
$chromax_achivement_subttl= get_theme_mod('chromax_achivement_subttl','We are Happy for Our Achievement'); 
$chromax_achivement_text  = get_theme_mod('chromax_achivement_text','It is a long established fact that a reader will be distracted the readable content of a page when looking at layout the point.');
$chromax_achivement_option= get_theme_mod('chromax_achivement_option',chromax_achivement_options_default());
$chromax_achivement_column= get_theme_mod('chromax_achivement_column','4');
$chromax_achivement_bg_img= get_theme_mod('chromax_achivement_bg_img',esc_url(get_template_directory_uri() .'/assets/images/background01.jpg'));
$chromax_hs_video	 = get_theme_mod('chromax_hs_video','1');	
$chromax_video_bg_img= get_theme_mod('chromax_video_bg_img',esc_url(get_template_directory_uri() .'/assets/images/video-img.jpg'));
$chromax_video_img	 = get_theme_mod('chromax_video_img',esc_url(get_template_directory_uri() .'/assets/images/play.png'));
$chromax_video_link	 = get_theme_mod('chromax_video_link','https://www.youtube.com/watch?v=JQ1quCAS3dQ');
do_action('chromax_achivement_option_before');
if($chromax_hs_achivement=='1'):
?>
<section id="dt_achieve" class="dt_achieve dt_achieve--one dt-py-default front-achieve">
	<div class="bg-shape-image one" data-background="<?php echo esc_url($chromax_achivement_bg_img); ?>"></div>
	<div class="bg-shape-image two" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-5.png"></div>
	<div class="dt-container">
		<?php if ( ! empty( $chromax_achivement_ttl )  || ! empty( $chromax_achivement_subttl )  || ! empty( $chromax_achivement_text )) : ?>
			<div class="dt-row dt-g-4">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12 dt-ml-lg-auto dt-mr-lg-auto">
					<div class="section-title text-white dt-mb-6">
						<?php if ( ! empty( $chromax_achivement_ttl ) ) : ?>
							<div class="sub-title">
								<span class="text-animate"><?php echo wp_kses_post($chromax_achivement_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_achivement_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_achivement_subttl); ?></h2>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_achivement_text ) ) : ?>
							<div class="desc"><?php echo wp_kses_post($chromax_achivement_text); ?></div>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<div class="dt-row dt-g-0">
			<div class="dt-col-lg-11 dt-col-sm-12 dt-col-12 dt-ml-lg-auto">                        
				<div class="dt-row dt-g-0">
					<?php
						if ( ! empty( $chromax_achivement_option ) ) {
							$allowed_html = array(
								'br'     => array(),
								'em'     => array(),
								'strong' => array(),
								'span' => array(),
								'b'      => array(),
								'i'      => array(),
								);
						$chromax_achivement_option = json_decode( $chromax_achivement_option );
						foreach ( $chromax_achivement_option as $i=>$item ) {
							$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Achivement section' ) : '';
							$subtitle = ! empty( $item->subtitle ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle, 'Achivement section' ) : '';
							$subtitle2 = ! empty( $item->subtitle2 ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle2, 'Achivement section' ) : '';
					?>
						<div class="dt-col-lg-<?php echo esc_attr($chromax_achivement_column); ?> dt-col-sm-6 dt-col-12">
							<div class="counter-item wow fadeInLeft" data-wow-delay="<?php echo esc_attr($i*100); ?>ms" data-wow-duration="1500ms">
								<?php if ( ! empty( $title ) ) : ?>
								<div class="counter-text"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></div>
								<?php endif; ?>	
								
								<div class="counter-count">
								
									<?php if ( ! empty( $subtitle ) ) : ?>
									<span class="odometer" data-count="<?php echo wp_kses( html_entity_decode( $subtitle ), $allowed_html ); ?>"></span>
									<?php endif; ?>	
									<?php if ( ! empty( $subtitle2 ) ) :  echo wp_kses( html_entity_decode( $subtitle2 ), $allowed_html );  endif; ?>
								
								</div>
							</div>
						</div>
					<?php } } ?>
				</div>
			</div>
		</div>
	</div>
	<div class="dt_video-spacing"></div>
</section>
<?php 
endif; 
if($chromax_hs_video=='1'):
?>	
<div class="dt_video--one">
	<div class="bg-shape-image" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-6.png"></div>
	<div class="dt-container">
		<div class="dt-row dt-g-4">
			<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12">
				<div class="video-box">
					<?php if ( ! empty( $chromax_video_bg_img ) ) : ?>
						<figure class="video-image">
							<img src="<?php echo esc_url($chromax_video_bg_img); ?>" alt="">
						</figure>
					<?php endif; ?>	
					
					<?php if ( ! empty( $chromax_video_img ) ||  ! empty( $chromax_video_link )) : ?>
						<a href="<?php echo esc_url($chromax_video_link); ?>" class="dt_lightbox_img overlay-box"><span><img src="<?php echo esc_url($chromax_video_img); ?>" alt="" /><i class="ripple"></i></span></a>
					<?php endif; ?>	
				</div>
			</div>
		</div>
	</div>
</div>
<?php endif; do_action('chromax_achivement_option_after'); ?>