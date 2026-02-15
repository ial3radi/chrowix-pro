<?php  
$chromax_work_ttl		  = get_theme_mod('chromax_work_ttl','Work Process'); 
$chromax_work_subttl	  = get_theme_mod('chromax_work_subttl','See the value in <br> our It consulting <br> solutions'); 
$chromax_work_text	  	  = get_theme_mod('chromax_work_text','There are many variations of passages of lorem free market to <br> available, but the majority have alteration in some form, by injected <br> humour, or randomised words.'); 
$chromax_work_btn_lbl	  = get_theme_mod('chromax_work_btn_lbl','Get Started');	
$chromax_work_btn_url	  = get_theme_mod('chromax_work_btn_url','#');
$chromax_work_option      = get_theme_mod('chromax_work_option',chromax_work_options_default());
$chromax_work_column	  = get_theme_mod('chromax_work_column','3');
do_action('chromax_work_option_before');
?>
<section id="dt_process" class="dt_process dt_process--one dt-py-default front-process">
	<div class="dt-container">
		<?php if ( ! empty( $chromax_work_ttl )  || ! empty( $chromax_work_subttl )) : ?>
			<div class="dt-row">
				<div class="dt-col-xl-12 dt-col-md-12 dt-col-12">
					<div class="section-title dt-mb-6">
						<?php if ( ! empty( $chromax_work_ttl ) ) : ?>
							<div class="sec-title">
								<div class="sub-title">
									<span class="text-animate"><?php echo wp_kses_post($chromax_work_ttl); ?></span>
									<div class="anime-dots"><span></span></div>
								</div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_work_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_work_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<div class="dt-row dt-g-4">
			<?php
				if ( ! empty( $chromax_work_option ) ) {
					$allowed_html = array(
						'br'     => array(),
						'em'     => array(),
						'strong' => array(),
						'span' => array(),
						'b'      => array(),
						'i'      => array(),
						);
				$chromax_work_option = json_decode( $chromax_work_option );
				foreach ( $chromax_work_option as $i=>$item ) {
					$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Work section' ) : '';
					$subtitle = ! empty( $item->subtitle ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle, 'Work section' ) : '';
					$subtitle2 = ! empty( $item->subtitle2 ) ? apply_filters( 'chromax_translate_single_string', $item->subtitle2, 'Work section' ) : '';
					$text = ! empty( $item->text ) ? apply_filters( 'chromax_translate_single_string', $item->text, 'Work section' ) : '';
					$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Work section' ) : '';
			?>
				<div class="dt-col-xl-<?php echo esc_attr($chromax_work_column); ?> dt-col-md-6 dt-col-12">
					<div class="step-item">
						<div class="step-bg" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-7.png"></div>
						
						<div class="step-number">
							<?php if ( ! empty( $title ) ) : ?>
								<span><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></span>
							<?php endif; ?>	
							<?php if ( ! empty( $subtitle ) ) :  echo wp_kses( html_entity_decode( $subtitle ), $allowed_html ); endif; ?>	
						</div>
						
						<?php if ( ! empty( $subtitle2 ) ) : ?>
							<?php if ( ! empty( $link ) ) : ?>
									<h4 class="step-heading"><a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $subtitle2 ), $allowed_html ); ?></a></h4>
								<?php else: ?>	
									<h4 class="step-heading"><?php echo wp_kses( html_entity_decode( $subtitle2 ), $allowed_html ); ?></h4>
								<?php endif; ?>
						<?php endif; ?>	
						
						<?php if ( ! empty( $text ) ) : ?>
							<div class="step-text"><?php echo wp_kses( html_entity_decode( $text ), $allowed_html ); ?></div>
						<?php endif; ?>	
					</div>
				</div>
			<?php } } ?>
		</div>
		
		<?php if ( ! empty( $chromax_work_btn_lbl )  || ! empty( $chromax_work_text )) : ?>
			<div class="dt-row">
				<div class="dt-col-xl-12 dt-col-md-12 dt-col-12">
					<div class="process-content">
					
						<?php if ( ! empty( $chromax_work_btn_lbl ) ) : ?>
							<a href="<?php echo esc_url($chromax_work_btn_url); ?>" class="dt-btn dt-btn-primary"><?php echo wp_kses( html_entity_decode( $chromax_work_btn_lbl ), $allowed_html ); ?></a>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_work_text ) ) : ?>
							<div class="text"><?php echo wp_kses( html_entity_decode( $chromax_work_text ), $allowed_html ); ?></div>
						<?php endif; ?>	
						
					</div>
				</div>
			</div>
		<?php endif; ?>	
	</div>
</section>
<?php do_action('chromax_work_option_after'); ?>