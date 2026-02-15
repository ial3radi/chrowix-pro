<?php  
$chromax_team_ttl		  = get_theme_mod('chromax_team_ttl','Expert People'); 
$chromax_team_subttl	  = get_theme_mod('chromax_team_subttl','Our Dedicated Team Members'); 
$chromax_team_text	  	  = get_theme_mod('chromax_team_text','Get Noticed Online with Stunning, High-Performance WordPress Themes'); 
$chromax_team_btn_lbl	  = get_theme_mod('chromax_team_btn_lbl','Contact Now');	
$chromax_team_btn_url	  = get_theme_mod('chromax_team_btn_url','#');
$chromax_team_option      = get_theme_mod('chromax_team_option',chromax_team_options_default());
do_action('chromax_team_option_before');
?>
<section id="dt_team" class="dt_team dt_team--one dt-py-default front-team">
	<div class="bg-shape-image" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-4.png"></div>
	<div class="dt-container">
		<?php if ( ! empty( $chromax_team_ttl )  || ! empty( $chromax_team_subttl )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
					<div class="section-title dt-text-center dt-mb-6">
						<?php if ( ! empty( $chromax_team_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_team_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_team_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_team_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>
		<div class="dt-row dt-g-4">
			<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12">
				<div class="team-flex">  
					<?php
					if ( ! empty( $chromax_team_option ) ) {
						$allowed_html = array(
							'br'     => array(),
							'em'     => array(),
							'strong' => array(),
							'span' => array(),
							'b'      => array(),
							'i'      => array(),
							);	
					$chromax_team_option = json_decode( $chromax_team_option );
					foreach ( $chromax_team_option as $i=>$item ) {
						$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Team section' ) : '';
						$subtitle = ! empty( $item->subtitle ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle, 'Team section' ) : '';
						$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Team section' ) : '';
						$image = ! empty( $item->image_url ) ? apply_filters( 'chromax_translate_single_string', $item->image_url, 'Team section' ) : '';
				?>
					<div class="team-item wow fadeInUp animated" data-wow-delay="<?php echo esc_attr($i*100); ?>ms" data-wow-duration="1500ms">
						<div class="team-box">
							<?php if ( ! empty( $image ) ) : ?>
								<div class="team-image"><a href="<?php echo esc_url($link); ?>"><img src="<?php echo esc_url($image); ?>" alt=""></a></div>
							<?php endif; ?>
							<div class="team-content">
								<div class="info">
									<?php if ( ! empty( $title ) ) : ?>
										<span class="designation"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></span>
									<?php endif; ?>
									
									<?php if ( ! empty( $subtitle ) ) : ?>
										<?php if ( ! empty( $link ) ) : ?>
											<h5 class="title"><a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $subtitle ), $allowed_html ); ?></a></h5>
										<?php else: ?>
											<h5 class="title"><?php echo wp_kses( html_entity_decode( $subtitle ), $allowed_html ); ?></h5>
										<?php endif; ?>
									<?php endif; ?>
								</div>
								<aside class="widget widget_social">
									<ul>
										<?php if ( ! empty( $item->social_repeater ) ) :
										$icons         = html_entity_decode( $item->social_repeater );
										$icons_decoded = json_decode( $icons, true );
										if ( ! empty( $icons_decoded ) ) : ?>
										<?php
											foreach ( $icons_decoded as $value ) {
												$social_icon = ! empty( $value['icon'] ) ? apply_filters( 'chromax_translate_single_string', $value['icon'], 'Team section' ) : '';
												$social_link = ! empty( $value['link'] ) ? apply_filters( 'chromax_translate_single_string', $value['link'], 'Team section' ) : '';
												if ( ! empty( $social_icon ) ) {
										?>
											<li><a href="<?php echo esc_url( $social_link ); ?>"><i class="<?php echo esc_attr( $social_icon ); ?>"></i></a></li>
									<?php	} } endif; endif; ?>
									</ul>
								</aside>
							</div>
						</div>
					</div>
					<?php } } ?>
				</div>
			</div>
		</div>
		<?php if ( ! empty( $chromax_team_btn_lbl )  || ! empty( $chromax_team_text )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-xl-9 dt-col-lg-11 dt-col-md-12 dt-col-12">
					<div class="team-info d-flex justify-content-center align-items-center dt-mt-5">
						<?php if ( ! empty( $chromax_team_text ) ) : ?>
							<div class="text"><?php echo wp_kses_post($chromax_team_text); ?></div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_team_btn_lbl ) ) : ?>
							<a href="<?php echo esc_url($chromax_team_btn_url); ?>" class="dt-btn dt-btn-primary"><?php echo wp_kses_post($chromax_team_btn_lbl); ?></a>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
	</div>
</section>
<?php do_action('chromax_team_option_after'); ?>