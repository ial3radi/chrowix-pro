<?php  
$chromax_offer2_ttl		  = get_theme_mod('chromax_offer2_ttl','Empowering'); 
$chromax_offer2_subttl	  	  = get_theme_mod('chromax_offer2_subttl','Your Business Growth Through IT Solutions.');  
$chromax_offer2_btn_lbl	  = get_theme_mod('chromax_offer2_btn_lbl','See All Service');	
$chromax_offer2_btn_url	  = get_theme_mod('chromax_offer2_btn_url','#');
$chromax_offer2_option    	  = get_theme_mod('chromax_offer2_option',chromax_offer2_options_default());
$chromax_offer2_column		  = get_theme_mod('chromax_offer2_column','5');
$chromax_offer2_bg_img		  = get_theme_mod('chromax_offer2_bg_img',esc_url(get_template_directory_uri() .'/assets/images/bg_two.png'));
$column_class='';
if ($chromax_offer2_column=='5') {
    $column_class .= 'dt-col-xl dt-col-lg-4';
} else {
    $column_class = 'dt-col-lg-' . $chromax_offer2_column;
}
do_action('chromax_offer2_option_before');
?>
<section id="dt_offer2" class="dt_offer dt_offer-two dt-py-default front-offer2">
	<div class="bg-shape-image" data-background="<?php echo esc_url($chromax_offer2_bg_img); ?>"></div>
	<div class="dt-container">
		<?php if ( ! empty( $chromax_offer2_ttl )  || ! empty( $chromax_offer2_subttl )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
					<div class="section-title text-white dt-text-center dt-mb-6">
						<?php if ( ! empty( $chromax_offer2_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_offer2_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_offer2_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_offer2_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<div class="dt-row dt-g-4">
			<?php
				if ( ! empty( $chromax_offer2_option ) ) {
					$allowed_html = array(
						'br'     => array(),
						'em'     => array(),
						'strong' => array(),
						'span' => array(),
						'b'      => array(),
						'i'      => array(),
						);
				$chromax_offer2_option = json_decode( $chromax_offer2_option );
				foreach ( $chromax_offer2_option as $i=>$item ) {
					$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Offer section' ) : '';
					$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Offer section' ) : '';
					$icon = ! empty( $item->icon_value ) ? apply_filters( 'chromax_translate_single_string', $item->icon_value, 'Offer section' ) : '';
			?>
				<div class="<?php echo esc_attr($column_class); ?> dt-col-sm-6 dt-col-12 wow fadeInUp animated" data-wow-delay="<?php echo esc_attr($i*100); ?>ms" data-wow-duration="1500ms">
					<div class="offer-inner">
					
						<?php if ( ! empty( $link ) ) : ?>
							<a class="offer-link" href="<?php echo esc_url($link); ?>"></a>
						<?php endif; ?>	
						
						<?php if ( ! empty( $icon ) ) : ?>
							<div class="offer-icon">
								<i class="<?php echo esc_attr($icon); ?>"></i>
							</div>
						<?php endif; ?>	
						
						<div class="offer-arrow">
							<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/offer-icon-arrow-2.svg" alt="">
						</div>
						
						<?php if ( ! empty( $title ) ) : ?>
							<?php if ( ! empty( $link ) ) : ?>
									<h4 class="offer-title"><a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></a></h4>
								<?php else: ?>	
									<h4 class="offer-title"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></h4>
								<?php endif; ?>
						<?php endif; ?>	
					</div>
				</div>
			<?php } } ?>
		</div>
		<?php if ( ! empty( $chromax_offer2_btn_lbl ) ) : ?>
			<div class="dt-row dt-mt-6">
				<div class="dt-col-12 dt-text-center">
					<a href="<?php echo esc_url($chromax_offer2_btn_url); ?>" class="dt-btn dt-btn-white"><?php echo wp_kses_post($chromax_offer2_btn_lbl); ?></a>
				</div>
			</div>
		<?php endif; ?>	
	</div>
</section>
<?php do_action('chromax_offer2_option_after'); ?>