<?php 
/**
Template Name: FAQ Page
*/
get_header();
$chromax_pg_faq_ttl		  = get_theme_mod('chromax_pg_faq_ttl',"Faq's"); 
$chromax_pg_faq_subttl	  	  = get_theme_mod('chromax_pg_faq_subttl','Have Questions? Get Expert Answers');
$chromax_pg_faq_option    	  = get_theme_mod('chromax_pg_faq_option',chromax_faq_options_default());
$chromax_pg_faq_img		  = get_theme_mod('chromax_pg_faq_img',esc_url(get_template_directory_uri() .'/assets/images/faq-1.jpg'));
$chromax_pg_faq_img2		  = get_theme_mod('chromax_pg_faq_img2',esc_url(get_template_directory_uri() .'/assets/images/faq-2.jpg'));
$chromax_pg_faq_bg_img		  = get_theme_mod('chromax_pg_faq_bg_img',esc_url(get_template_directory_uri() .'/assets/images/faq-bg.png'));
do_action('chromax_pg_faq_option_before');
?>
<section id="dt_faq" class="dt_faq dt_faq-one dt-py-default page-faq">
	<div class="bg-shape-image" data-background="<?php echo esc_url($chromax_pg_faq_bg_img); ?>"></div>
	<div class="dt-container">
		<div class="dt-row justify-content-center">
			<?php if ( ! empty( $chromax_pg_faq_img )  || ! empty( $chromax_pg_faq_img2 )) : ?>
				<div class="dt-col-lg-6 dt-col-sm-12 dt-col-12">
					<div class="faq-img-outer">
						<?php if ( ! empty( $chromax_pg_faq_img )) : ?>
							<div class="faq-img">
								<img src="<?php echo esc_url($chromax_pg_faq_img); ?>" alt="" />
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_pg_faq_img2 )) : ?>
							<div class="faq-img-two">
								<img src="<?php echo esc_url($chromax_pg_faq_img2); ?>" alt="" />
							</div>
						<?php endif; ?>	
					</div>
				</div>
			<?php endif; ?>	
			
			<div class="dt-col-lg-<?php if ( ! empty( $chromax_pg_faq_img )  || ! empty( $chromax_pg_faq_img2 )) : esc_attr_e('6','chromax-pro'); else: esc_attr_e('12','chromax-pro'); endif;?> dt-col-sm-12 dt-col-12">
				<?php if ( ! empty( $chromax_pg_faq_ttl )  || ! empty( $chromax_pg_faq_subttl )) : ?>
					<div class="section-title dt-mb-6">
						<?php if ( ! empty( $chromax_pg_faq_ttl ) ) : ?>
							<div class="sub-title">
								<span class="text-animate"><?php echo wp_kses_post($chromax_pg_faq_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_pg_faq_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_pg_faq_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				<?php endif; ?>	
				<div class="accordion-outer">
					<?php
						if ( ! empty( $chromax_pg_faq_option ) ) {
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
						$chromax_pg_faq_option = json_decode( $chromax_pg_faq_option );
						foreach ( $chromax_pg_faq_option as $i=>$item ) {
						$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'FAQ Page' ) : '';
						$text = ! empty( $item->text ) ? apply_filters( 'chromax_translate_single_string', $item->text, 'FAQ Page' ) : '';
					?>	
						<div class="accordion <?php if($i==0): esc_attr_e('accordion--open','chromax-pro'); endif; ?>">
							<h4 class="accordion__title">
								<?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?> <i class="accordion__icon"></i>
							</h4>
							<div class="accordion__content" style="<?php if($i==0): esc_attr_e('display: block','chromax-pro'); endif; ?>">
								<p><?php echo wp_kses( html_entity_decode( $text ), $allowed_html ); ?></p>
							</div>
						</div>
					<?php }} ?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php do_action('chromax_pg_faq_option_after');
get_footer(); ?>