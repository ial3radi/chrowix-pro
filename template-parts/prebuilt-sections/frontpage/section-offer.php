<?php  
$chromax_offer_ttl		  = get_theme_mod('chromax_offer_ttl','What can we offer'); 
$chromax_offer_subttl	  = get_theme_mod('chromax_offer_subttl',"Services we're offering"); 
$chromax_offer_option     = get_theme_mod('chromax_offer_option',chromax_offer_options_default());
$chromax_offer_award_content= get_theme_mod('chromax_offer_award_content','<div class="step-award-box">
                                    <div class="step-award-count"><span class="odometer" data-count="100"></span>+</div>
                                    <span class="step-award-subtitle">Award Winning</span>
                                </div>');
do_action('chromax_offer_option_before');
?>
<section id="dt_offer" class="dt_offer dt_offer-one front-offer">
	<div class="offer-color"></div>
	<div class="offer-bg-color" data-parallax='{"y" : 120}'></div>
	<div class="dt-container">
		<div class="dt-row">
			<?php
				if ( ! empty( $chromax_offer_option ) ) {
					$allowed_html = array(
						'br'     => array(),
						'em'     => array(),
						'strong' => array(),
						'span'   => array(),
						'b'      => array(),
						'i'      => array(),
						'ul'     => array(
								'class' => array()
									),
						'li'     => array(),
						'a'      => array(
							'href'  => array(),
							'title' => array(),
							'target' => array(),
							'rel'   => array(),
							'class' => array(),
						),
					);
				$chromax_offer_option = json_decode( $chromax_offer_option );
			?>	
				<div class="dt-col-lg-6 dt-col-md-12 dt-col-12">
					<div class="offer-img-content">
						<div class="offer-img-inner">
							<?php
							foreach ( $chromax_offer_option as $i=>$item ) {
									$image = ! empty( $item->image_url ) ? apply_filters( 'chromax_translate_single_string', $item->image_url, 'Offer section' ) : '';
							?>
								<?php if ( ! empty( $image ) ) : ?>
									<div class="offer-img <?php if($i==0): esc_attr_e('active','chromax-pro'); else: echo esc_attr($i+1); endif; ?>">
										<img src="<?php echo esc_url($image); ?>" alt="" />
									</div>
								<?php endif; ?>	
							<?php } ?>
						</div>
						<?php if ( ! empty( $chromax_offer_award_content ) ) : echo do_shortcode($chromax_offer_award_content); endif; ?>
					</div>
				</div>
				<div class="dt-col-lg-6 dt-col-md-12 dt-col-12">
					<div class="offer-content">
						<?php if ( ! empty( $chromax_offer_ttl )  || ! empty( $chromax_offer_subttl )) : ?>
							<div class="section-title dt-mb-6">
								<?php if ( ! empty( $chromax_offer_ttl ) ) : ?>
									<div class="sec-title">
										<div class="sub-title">
											<span class="text-animate"><?php echo wp_kses_post($chromax_offer_ttl); ?></span>
											<div class="anime-dots"><span></span></div>
										</div>
									</div>
								<?php endif; ?>	
								
								<?php if ( ! empty( $chromax_offer_subttl ) ) : ?>
									<h2 class="title text-animate"><?php echo wp_kses_post($chromax_offer_subttl); ?></h2>
								<?php endif; ?>	
							</div>
						<?php endif; ?>	
						<div class="offer-titles">
							<?php
							foreach ( $chromax_offer_option as $i=>$item ) {
									$icon = ! empty( $item->icon_value ) ? apply_filters( 'chromax_translate_single_string', $item->icon_value, 'Offer section' ) : '';
									$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Offer section' ) : '';
									$text = ! empty( $item->text ) ? apply_filters( 'chromax_translate_single_string', $item->text, 'Offer section' ) : '';
									$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Offer section' ) : '';
							?>
							<div class="offer-title <?php if($i==0): esc_attr_e('active','chromax-pro'); else: echo esc_attr($i+1); endif; ?>">
								<?php if ( ! empty( $icon ) ) : ?>
									<div class="offer-icon-outer">
										<span class="offer-number"><?php echo esc_html($i+1); ?></span>
										<div class="offer-icon">
											<i class="<?php echo esc_attr($icon); ?>"></i>
										</div>
									</div>
								<?php endif; ?>	
								
								<?php if ( ! empty( $title ) ) : ?>
									<h3 class="offer-heading"><a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></a></h3>
								<?php endif; ?>	
								
								<?php if ( ! empty( $text ) ) :  echo wp_kses( html_entity_decode( $text ), $allowed_html ); ?>
								<?php endif; ?>	
								
								<?php if ( ! empty( $link ) ) : ?>
									<a class="offer-arrow" href="<?php echo esc_url($link); ?>">
										<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/offer-icon-arrow.svg" alt="" />
									</a>
								<?php endif; ?>	
							</div>
							<?php } ?>
						</div>
					</div>
				</div>
			<?php } ?>
		</div>
	</div>
</section>
<?php do_action('chromax_offer_option_after'); ?>