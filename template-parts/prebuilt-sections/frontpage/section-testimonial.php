<?php  
$chromax_testimonial_ttl		= get_theme_mod('chromax_testimonial_ttl','Client Testimonials'); 
$chromax_testimonial_subttl		= get_theme_mod('chromax_testimonial_subttl','Expert strategies, proven SEO Success'); 
$chromax_testimonial_text		= get_theme_mod('chromax_testimonial_text','Our mission is to empower businesses of all sizes to thrive <br> in a changing marketplace.'); 
$chromax_testimonial_content		= get_theme_mod('chromax_testimonial_content','<div class="arrows" data-background="'.esc_url(get_template_directory_uri()) .'/assets/images/pattern-arrow.svg"></div>
                                <div class="content">
                                    <div class="talk"><span class="bounce-text" data-bounce-color="#000">Lets Talk</span> <img src="'.esc_url(get_template_directory_uri()) .'/assets/images/hand-shake.png" alt="" /></div>
                                    <!-- Button Box -->
                                    <div class="buttons">
                                        <a href="#" class="dt-btn dt-btn-secondary">Contact Us</a>
                                    </div>
                                </div>'); 
$chromax_testimonial_rating_content		= get_theme_mod('chromax_testimonial_rating_content','<div class="testimonial-rating-outer">
                                <div class="testimonial-rating">4.9</div>
                                <div class="testimonial-authors">
                                    <ul>
                                        <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-1.png" alt=""></li>
                                        <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-2.png" alt=""></li>
                                        <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-3.png" alt=""></li>
                                        <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-4.png" alt=""></li>
                                    </ul>
                                    <div class="testimonial-reviews">
                                        Our Client <br> (5k + Reviews)
                                    </div>
                                </div>
                                <h4 class="testimonial-title">Customer experiences that speak for themselves</h4>
                                <!-- Button Box -->
                                <div class="dt-mt-5 dt-text-center">
                                    <a href="#" class="dt-btn dt-btn-secondary">Book Now</a>
                                </div>
                            </div>'); 							
$chromax_testimonial_option    = get_theme_mod('chromax_testimonial_option',chromax_testimonial_options_default());
do_action('chromax_testimonial_option_before');
?>	
<section id="dt_testimonials" class="dt_testimonials dt_testimonials--one dt-py-default front-testimonials">
	<div class="bg-shape-image" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-2.png"></div>
	<div class="dt-container">
		<div class="dt-row dt-g-4 dt-mb-6 align-items-center">
			<div class="dt-col-lg-6 dt-col-sm-12 dt-col-12">
				<?php if ( ! empty( $chromax_testimonial_ttl )  || ! empty( $chromax_testimonial_subttl )) : ?>
					<div class="section-title">
						<?php if ( ! empty( $chromax_testimonial_ttl ) ) : ?>
							<div class="sub-title">
								<span class="text-animate"><?php echo wp_kses_post($chromax_testimonial_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_testimonial_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_testimonial_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				<?php endif; ?>
			</div>
			<div class="dt-col-lg-6 dt-col-sm-12 dt-col-12">
				<div class="section-title-right">
					<?php if ( ! empty( $chromax_testimonial_content ) ) : echo do_shortcode($chromax_testimonial_content); endif; ?>
					<?php if ( ! empty( $chromax_testimonial_text ) ) : ?>
						<div class="desc dt-mt-3"><?php echo wp_kses_post($chromax_testimonial_text); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<div class="dt-row dt-g-4">
			<?php if ( ! empty( $chromax_testimonial_rating_content ) ) : ?>
				<div class="dt-col-lg-4 dt-col-md-12 dt-col-sm-12 dt-col-12">
					<?php echo do_shortcode($chromax_testimonial_rating_content); ?>
				</div>
			<?php endif; ?>
			<div class="dt-col-lg-<?php if ( ! empty( $chromax_testimonial_rating_content ) ) : esc_attr_e('8','chromax-pro');  else: esc_attr_e('12','chromax-pro'); endif; ?> dt-col-md-12 dt-col-sm-12 dt-col-12">
				<div class="dt_owl_carousel owl-theme owl-carousel" data-owl-options='{
						"loop": true,
						"dots": false,
						"autoplay": true,
						"autoplayTimeout": 5000,
						"autoplayHoverPause": true,                                
						"margin": 16,
						"nav": true,
						"navText": ["<i class=\"fal fa-arrow-left\"></i>","<i class=\"fal fa-arrow-right\"></i>"],
						"smartSpeed": 1000,
						"responsive": {
							"0": {
								"items": 1
							},
							"991": {
								"items": 2
							},
							"1199": {
								"items": 2
							}
						}
				}' data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-3.png">
				<?php
					if ( ! empty( $chromax_testimonial_option ) ) {
						$allowed_html = array(
							'br'     => array(),
							'em'     => array(),
							'strong' => array(),
							'span' => array(),
							'b'      => array(),
							'i'      => array(),
							);			
					$chromax_testimonial_option = json_decode( $chromax_testimonial_option );
					foreach ( $chromax_testimonial_option as $i=>$item ) {
						$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Testimonial section' ) : '';
						$text = ! empty( $item->text ) ? apply_filters( 'chromax_translate_single_string', $item->text, 'Testimonial section' ) : '';
						$subtitle = ! empty( $item->subtitle ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle, 'Testimonial section' ) : '';
						$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Testimonial section' ) : '';
						$image = ! empty( $item->image_url ) ? apply_filters( 'chromax_translate_single_string', $item->image_url, 'Testimonial section' ) : '';
				?>
					<div class="testimonial-item">
						<div class="testimonial-content">
							<?php if ( ! empty( $text ) ) : ?>
								<div class="desc"><?php echo wp_kses( html_entity_decode( $text ), $allowed_html ); ?></div>
							<?php endif; ?>
							
							<div class="testimonial-avatar">
								<?php if ( ! empty( $image ) ) : ?>
									<div class="avatar-thumb">
										<img src="<?php echo esc_url( $image ); ?>" alt="">
									</div>
								<?php endif; ?>
								
								<?php if ( ! empty( $title ) ) : ?>
									<?php if ( ! empty( $link ) ) : ?>
										<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></a>
									<?php else: ?>
										<?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?>
									<?php endif; ?>
								<?php endif; ?>
								
								<?php if ( ! empty( $subtitle ) ) : ?>
									<span><?php echo wp_kses( html_entity_decode( $subtitle ), $allowed_html ); ?></span>
								<?php endif; ?>
							</div>
							<div class="avatar-icon">
								<svg xmlns="http://www.w3.org/2000/svg" width="48" height="34" viewBox="0 0 48 34" fill="none">
									<path fill="currentColor" d="M34.247 22.117c-.338-.091-.638-.156-.924-.235-4.805-1.38-8.02-5.898-7.787-10.911.235-5.013 3.907-9.258 8.79-10.208C40.874-.5 46.24 4.057 47.242 9.813c.495 2.786.13 5.546-.547 8.254-1.966 7.956-7.07 12.93-14.791 15.378-1.068.338-2.07-.026-2.657-.912-.585-.885-.52-1.979.222-2.838 1.692-1.953 3.164-4.037 4.27-6.38.17-.39.326-.782.508-1.198Zm-.533 7.265c.182-.052.247-.065.299-.09 2.526-1.199 4.7-2.84 6.406-5.053 2.943-3.828 4.024-8.242 3.841-12.956-.169-4.374-3.828-7.942-8.424-7.617-3.633.26-6.888 3.386-7.162 7.018-.299 4.102 2.11 7.422 6.12 8.438 2.149.534 3.086 2.396 2.24 4.427-.846 2.044-1.953 3.945-3.32 5.834ZM9.286 22.26c-1.171-.495-2.278-.846-3.28-1.406C2.098 18.68-.05 14.161.665 9.799 1.436 5.19 4.899 1.583 9.392.737c6.002-1.133 11.68 2.76 12.838 8.789.43 2.2.222 4.401-.117 6.588-.586 3.829-1.98 7.318-4.466 10.326-2.865 3.49-6.55 5.73-10.847 7.005-1.002.3-1.992-.117-2.552-.963-.56-.86-.468-1.875.17-2.722 1.132-1.523 2.291-3.034 3.346-4.61.625-.91 1.042-1.965 1.523-2.89Zm-.507 7.136c.26-.117.403-.17.547-.235 5.012-2.474 8.125-6.471 9.387-11.875.534-2.278.86-4.609.482-6.953a7.842 7.842 0 0 0-8.073-6.653c-5.273.195-8.867 5.69-6.914 10.585 1.016 2.553 2.904 4.18 5.586 4.844 2.2.547 3.19 2.41 2.266 4.48-.612 1.354-1.354 2.656-2.07 3.958-.326.599-.756 1.159-1.211 1.849Z" />
								</svg>
							</div>
							<div class="rating">							
								<?php 
									if ( ! empty( $item->social_repeater ) ) :
										$icons         = html_entity_decode( $item->social_repeater );
										$icons_decoded = json_decode( $icons, true );
										if ( ! empty( $icons_decoded ) ) :
											// Count valid icons first
											$icon_count = 0;
											foreach ( $icons_decoded as $value ) {
												$social_icon = ! empty( $value['icon'] ) ? apply_filters( 'chromax_translate_single_string', $value['icon'], 'Testimonial section' ) : '';
												if ( ! empty( $social_icon ) ) {
													$icon_count++;
												}
											}

											// Show icon count before rendering icons
											echo esc_html( $icon_count ) . '.0&nbsp;';

											// Output icons
											foreach ( $icons_decoded as $value ) {
												$social_icon = ! empty( $value['icon'] ) ? apply_filters( 'chromax_translate_single_string', $value['icon'], 'Testimonial section' ) : '';
												$social_link = ! empty( $value['link'] ) ? apply_filters( 'chromax_translate_single_string', $value['link'], 'Testimonial section' ) : '';
												if ( ! empty( $social_icon ) ) {
									?>
													<a href="<?php echo esc_url( $social_link ); ?>">
														<i class="<?php echo esc_attr( $social_icon ); ?>"></i>
													</a>
									<?php 
												}
											}
										endif; 
									endif;
									?>
							</div>
						</div>
					</div>
				<?php } } ?>
			</div>
		</div>
	</div>
</section>
<?php do_action('chromax_testimonial_option_after'); ?>