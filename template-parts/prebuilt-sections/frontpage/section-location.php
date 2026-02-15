<?php  
$chromax_location_ttl		  = get_theme_mod('chromax_location_ttl','Branches'); 
$chromax_location_subttl	  = get_theme_mod('chromax_location_subttl','Our Locations'); 
$chromax_location_text	  	  = get_theme_mod('chromax_location_text','It is a long established fact that a reader will be distracted the readable content of a page when looking at layout the point.'); 
$chromax_location_option      = get_theme_mod('chromax_location_option',chromax_location_options_default());
$chromax_location_column	  = get_theme_mod('chromax_location_column','4');
do_action('chromax_location_option_before');
?>
<section id="dt_contact_location" class="dt_contact_location dt-py-default front-location">
	<div class="dt-container">
		<?php if ( ! empty( $chromax_location_ttl )  || ! empty( $chromax_location_subttl )  || ! empty( $chromax_location_text )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
					<div class="section-title dt-text-center dt-mb-6">
						<?php if ( ! empty( $chromax_location_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_location_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_location_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_location_subttl); ?></h2>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_location_text ) ) : ?>
							<div class="text"><?php echo wp_kses_post($chromax_location_text); ?></div>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<div class="dt-row dt-g-4">
			<?php
				if ( ! empty( $chromax_location_option ) ) {
					$allowed_html = array(
						'br'     => array(),
						'em'     => array(),
						'strong' => array(),
						'span'   => array(),
						'b'      => array(),
						'i'      => array(
									'class' => array()
									),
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
				$chromax_location_option = json_decode( $chromax_location_option );
				foreach ( $chromax_location_option as $i=>$item ) {
				$image = ! empty( $item->image_url ) ? apply_filters( 'chromax_translate_single_string', $item->image_url, 'Location section' ) : '';
				$icon = ! empty( $item->icon_value ) ? apply_filters( 'chromax_translate_single_string', $item->icon_value, 'Location section' ) : '';
				$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Location section' ) : '';
				$subtitle = ! empty( $item->subtitle ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle, 'Location section' ) : '';
				$subtitle2 = ! empty( $item->subtitle2 ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle2, 'Location section' ) : '';
				$subtitle3 = ! empty( $item->subtitle3 ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle3, 'Location section' ) : '';
				$subtitle4 = ! empty( $item->subtitle4 ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle4, 'Location section' ) : '';
				$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Location section' ) : '';
			?>
				<div class="dt-col-lg-<?php echo esc_attr($chromax_location_column); ?> dt-col-sm-6 dt-col-12 wow fadeInUp animated" data-wow-delay="<?php echo esc_attr($i*100); ?>ms" data-wow-duration="1500ms">
					<div class="dt_contact_location_block">
						<div class="upper">
							<?php if ( ! empty( $image )) : ?>
								<div class="flag"><img src="<?php echo esc_url($image); ?>"/></div>
							<?php endif; ?>
							<div class="info">
								<?php if ( ! empty( $title )) : ?>
									<h4 class="title"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></h4>
								<?php endif; ?>
								
								<?php if ( ! empty( $subtitle )) : ?>
									<div class="subtitle"><?php echo wp_kses( html_entity_decode( $subtitle ), $allowed_html ); ?></div>
								<?php endif; ?>
							</div>
							
							<?php if ( ! empty( $icon )) : ?>
								<a href="<?php echo esc_url($link); ?>"><i class="<?php echo esc_attr($icon); ?>" aria-hidden="true"></i></a>
							<?php endif; ?>
						</div>
						<div class="contact-media">
							<ul class="contact-info">
								<?php if ( ! empty( $subtitle2 )) : echo wp_kses( html_entity_decode( $subtitle2 ), $allowed_html ); endif; ?>
								<?php if ( ! empty( $subtitle3 )) : echo wp_kses( html_entity_decode( $subtitle3 ), $allowed_html ); endif; ?>
								<?php if ( ! empty( $subtitle4 )) : echo wp_kses( html_entity_decode( $subtitle4 ), $allowed_html ); endif; ?>
							</ul>
						</div>
					</div>
				</div>
			<?php } } ?>
		</div>
	</div>
</section>
<?php do_action('chromax_location_option_after'); ?>