<?php  
$chromax_sponsor_ttl		  = get_theme_mod('chromax_sponsor_ttl','Used by 20M+ users around the world'); 
$chromax_sponsor_subttl	  	  = get_theme_mod('chromax_sponsor_subttl',"We're happy to work with <br> largest brands"); 
$chromax_sponsor_option    	= get_theme_mod('chromax_sponsor_option',chromax_sponsor_options_default());
$chromax_sponsor_column		= get_theme_mod('chromax_sponsor_column','3'); 
do_action('chromax_sponsor_option_before');
?>	
<section id="dt_clients" class="dt_clients dt_clients--one dt-py-default front-clients">
	<div class="dt-container">
		<?php if ( ! empty( $chromax_sponsor_ttl )  || ! empty( $chromax_sponsor_subttl )) : ?>
			<div class="dt-row justify-content-center">
				<div class="dt-col-lg-8 dt-col-sm-12 dt-col-12">
					<div class="section-title dt-text-center dt-mb-6">
						<?php if ( ! empty( $chromax_sponsor_ttl ) ) : ?>
							<div class="sub-title">
								<div class="anime-dots"><span></span></div>
								<span class="text-animate"><?php echo wp_kses_post($chromax_sponsor_ttl); ?></span>
								<div class="anime-dots"><span></span></div>
							</div>
						<?php endif; ?>	
						
						<?php if ( ! empty( $chromax_sponsor_subttl ) ) : ?>
							<h2 class="title text-animate"><?php echo wp_kses_post($chromax_sponsor_subttl); ?></h2>
						<?php endif; ?>	
					</div>
				</div>
			</div>
		<?php endif; ?>	
		<div class="dt-row dt-g-0">
			<?php
				if ( ! empty( $chromax_sponsor_option ) ) {
				$chromax_sponsor_option = json_decode( $chromax_sponsor_option );
				foreach ( $chromax_sponsor_option as $i=>$item ) {
					$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Sponsor section' ) : '';
					$image = ! empty( $item->image_url ) ? apply_filters( 'chromax_translate_single_string', $item->image_url, 'Sponsor section' ) : '';
			?>
				<div class="dt-col-lg-<?php echo esc_attr($chromax_sponsor_column); ?> dt-col-sm-6 dt-col-12">
					<div class="client-image">
						<a href="<?php echo esc_url($link); ?>">
							<img src="<?php echo esc_url($image); ?>" alt="" />
							<img src="<?php echo esc_url($image); ?>" alt="" />
						</a>
					</div>
				</div>
			<?php } } ?>
		</div>
	</div>
</section>
<?php do_action('chromax_sponsor_option_after'); ?>