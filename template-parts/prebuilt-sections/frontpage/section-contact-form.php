<?php  
$chromax_hs_contact_form		= get_theme_mod('chromax_hs_contact_form','1'); 
$chromax_contact_form_ttl		= get_theme_mod('chromax_contact_form_ttl','Keep In Touch');  
$chromax_contact_form_subttl	= get_theme_mod('chromax_contact_form_subttl','Get in touch with our <br>lovely team');
$chromax_contact_form_sc 		= get_theme_mod('chromax_contact_form_sc');
$chromax_hs_contact_info		= get_theme_mod('chromax_hs_contact_info','1');
$chromax_contact_info_ttl		= get_theme_mod('chromax_contact_info_ttl','Contact <br> Information');
$chromax_contact_info_text		= get_theme_mod('chromax_contact_info_text','We’ve grown up with the internet revolution, <br> and we know how to deliver on its');
$chromax_contact_info_option	= get_theme_mod('chromax_contact_info_option',chromax_contact_info_options_default());								
do_action('chromax_contact_form_option_before');						
?>	
<section id="dt_contact" class="dt_contact dt_contact--one dt-py-default front-contact-form">
	<div class="bg-shape-image" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-10.png"></div>
	<div class="dt-container">
		<div class="inner-container">
			<?php if($chromax_hs_contact_form=='1'): ?>
				<?php if ( ! empty( $chromax_contact_form_ttl )  || ! empty( $chromax_contact_form_subttl )) : ?>
					<div class="section-title dt-text-center dt-mb-6 ct-form">
						<?php if ( ! empty( $chromax_contact_form_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_contact_form_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_contact_form_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_contact_form_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				<?php endif; ?>
				<div class="dt_contact_form">
					<?php if(!empty($chromax_contact_form_sc)): echo do_shortcode($chromax_contact_form_sc); else: ?>
						<div class="wpcf7 js" id="wpcf7-f567-o1" lang="en-US" dir="ltr" data-wpcf7-id="567">
							<div class="screen-reader-response">
								<p role="status" aria-live="polite" aria-atomic="true"></p>
								<ul></ul>
							</div>
							<form action="/pro/softme/contact/#wpcf7-f567-o1" method="post" class="wpcf7-form init" aria-label="Contact form" novalidate="novalidate" data-status="init">
								<div style="display: none;">
									<input type="hidden" name="_wpcf7" value="567">
									<input type="hidden" name="_wpcf7_version" value="6.0">
									<input type="hidden" name="_wpcf7_locale" value="en_US">
									<input type="hidden" name="_wpcf7_unit_tag" value="wpcf7-f567-o1">
									<input type="hidden" name="_wpcf7_container_post" value="0">
									<input type="hidden" name="_wpcf7_posted_data_hash" value="">
								</div>
								<p><span class="wpcf7-form-control-wrap" data-name="your-name"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Your name" value="" type="text" name="your-name"></span>
								</p>
								<p><span class="wpcf7-form-control-wrap" data-name="your-email"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-email wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Your Email" value="" type="email" name="your-email"></span>
								</p>
								<p><span class="wpcf7-form-control-wrap" data-name="your-phone"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-tel wpcf7-validates-as-required wpcf7-text wpcf7-validates-as-tel" aria-required="true" aria-invalid="false" placeholder="Your Phone" value="" type="tel" name="your-phone"></span>
								</p>
								<p><span class="wpcf7-form-control-wrap" data-name="your-subject"><input size="40" maxlength="400" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Your Subject" value="" type="text" name="your-subject"></span>
								</p>
								<p><span class="wpcf7-form-control-wrap" data-name="your-message"><textarea cols="40" rows="10" maxlength="2000" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false" placeholder="Your message (optional)" name="your-message"></textarea></span>
								</p>
								<p><button class="dt-btn dt-btn-primary"><span class="dt-btn-text" data-text="Send Now">Send Now</span></button>
								</p>
								<div class="wpcf7-response-output" aria-hidden="true"></div>
							</form>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if($chromax_hs_contact_info=='1'): ?>
				<div class="dt_contact-info_box">
					<div class="dt-row dt-g-4">
						<?php if ( ! empty( $chromax_contact_info_ttl )  || ! empty( $chromax_contact_info_text )) : ?>
							<div class="dt-col-lg-4 dt-col-md-12 dt-col-sm-12">
								<?php if ( ! empty( $chromax_contact_info_ttl )) : ?>
									<h3 class="title"><?php echo wp_kses_post($chromax_contact_info_ttl); ?></h3>
								<?php endif; ?>
								
								<?php if ( ! empty( $chromax_contact_info_text )) : ?>
									<div class="description"><?php echo wp_kses_post($chromax_contact_info_text); ?></div>
								<?php endif; ?>
							</div>
						<?php endif; ?>
						<div class="dt-col-lg-<?php if ( ! empty( $chromax_contact_info_ttl )  || ! empty( $chromax_contact_info_text )) : esc_attr_e('8','chromax-pro'); else: esc_attr_e('12','chromax-pro'); endif; ?> dt-col-md-12 dt-col-sm-12">
							<div class="dt-row dt-g-4">
								<?php
									if ( ! empty( $chromax_contact_info_option ) ) {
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
									$chromax_contact_info_option = json_decode( $chromax_contact_info_option );
									foreach ( $chromax_contact_info_option as $i=>$item ) {
									$icon = ! empty( $item->icon_value ) ? apply_filters( 'chromax_translate_single_string', $item->icon_value, 'Contact Form section' ) : '';
									$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Contact Form section' ) : '';
									$text = ! empty( $item->text ) ? apply_filters( 'chromax_translate_single_string', $item->text, 'Contact Form section' ) : '';
								?>	
									<div class="dt-col-lg-<?php if ( ! empty( $chromax_contact_info_ttl )  || ! empty( $chromax_contact_info_text )) : esc_attr_e('6','chromax-pro'); else: esc_attr_e('4','chromax-pro'); endif; ?> dt-col-md-6 dt-col-sm-12">
										<div class="dt-contact-info_block">
											<?php if ( ! empty( $icon ) ) : ?>
												<div class="dt-contact-info_block-icon">
													<i class="<?php echo esc_attr($icon); ?>"></i>
												</div>
											<?php endif; ?>
											
											<?php if ( ! empty( $title ) ) : ?>
												<h4><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></h4>
											<?php endif; ?>
											
											<?php if ( ! empty( $text ) ) : ?>
												<p><?php echo wp_kses( html_entity_decode( $text ), $allowed_html ); ?></p>
											<?php endif; ?>
										</div>
									</div>
								<?php } } ?>
							</div>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php do_action('chromax_contact_form_option_after'); ?>