<?php  
$chromax_timeline_ttl		  = get_theme_mod('chromax_timeline_ttl','Company History'); 
$chromax_timeline_subttl	  = get_theme_mod('chromax_timeline_subttl','Empowering Your Business with our Solutions.'); 
$chromax_timeline_option      = get_theme_mod('chromax_timeline_option',chromax_timeline_options_default());
$chromax_timeline_img		  = get_theme_mod('chromax_timeline_img',esc_url(get_template_directory_uri() .'/assets/images/company-history-vector.png'));

do_action('chromax_timeline_option_before');
?>
<section id="dt_company_history" class="dt_company_history dt_company_history--one dt-py-default front-companyhistory">
	<div class="bg-shape-anim">
		<div class="rotateAnimator"><div class="bgGradient purple"></div></div>    
		<div class="rotateAnimator-2"><div class="bgGradient green"></div></div>
	</div>
	<div class="bg-shape-vector" data-background="<?php echo esc_url($chromax_timeline_img); ?>"></div>
	<div class="dt-container">
		<?php if ( ! empty( $chromax_timeline_ttl )  || ! empty( $chromax_timeline_subttl )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
					<div class="section-title dt-text-center dt-mb-6">
						<?php if ( ! empty( $chromax_timeline_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_timeline_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_timeline_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_timeline_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<div class="dt-row">
			<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12">
				<div class="company-history">
					<?php
						if ( ! empty( $chromax_timeline_option ) ) {
							$allowed_html = array(
								'br'     => array(),
								'em'     => array(),
								'strong' => array(),
								'span' => array(),
								'b'      => array(),
								'i'      => array(),
								);
						$chromax_timeline_option = json_decode( $chromax_timeline_option );
						foreach ( $chromax_timeline_option as $i=>$item ) {
							$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Timeline section' ) : '';
							$subtitle = ! empty( $item->subtitle ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle, 'Timeline section' ) : '';
							$text = ! empty( $item->text ) ? apply_filters( 'chromax_translate_single_string', $item->text, 'Timeline section' ) : '';
							$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Timeline section' ) : '';
							$image = ! empty( $item->image_url ) ? apply_filters( 'chromax_translate_single_string', $item->image_url, 'Timeline section' ) : '';
					?>
						<div class="company-history-item">
							<?php if ( ! empty( $title ) ) : ?>
								<div class="company-history-date">
									<span><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></span>
								</div>
							<?php endif; ?>	
							
							<div class="company-history-inner wow fadeInUp" data-wow-delay=".4s">
								<?php if ( ! empty( $image ) ) : ?>
									<div class="company-history-image">
										<img src="<?php echo esc_url($image); ?>" alt="image">
									</div>
								<?php endif; ?>	
								
								<div class="company-history-content">
									<?php if ( ! empty( $subtitle ) ) : ?>
										<?php if ( ! empty( $link ) ) : ?>
											<h5><a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $subtitle ), $allowed_html ); ?></a></h5>
										<?php else: ?>	
											<h5><?php echo wp_kses( html_entity_decode( $subtitle ), $allowed_html ); ?></h5>
										<?php endif; ?>
									<?php endif; ?>	
									
									<?php if ( ! empty( $text ) ) : ?>
										<p><?php echo wp_kses( html_entity_decode( $text ), $allowed_html ); ?></p>
									<?php endif; ?>	
								</div>
							</div>
						</div>
					<?php } } ?>
				</div>
			</div>
		</div>
	</div>
	<div id="particles-js-1" class="particles-js-area"></div>
</section>
<?php do_action('chromax_timeline_option_after'); ?>