<?php  
$chromax_marquee_option		= get_theme_mod('chromax_marquee_option',chromax_marquee2_options_default());
do_action('chromax_marquee_option_before');
?>	
<section id="dt_marquee" class="dt_marquee dt_marquee--two dt-pt-default front-marquee">
	<div class="marquee_wrap">
		<?php
			if ( ! empty( $chromax_marquee_option ) ) {
				$allowed_html = array(
					'br'     => array(),
					'em'     => array(),
					'strong' => array(),
					'span' => array(),
					'b'      => array(),
					'i'      => array(),
					);
			$chromax_marquee_option = json_decode( $chromax_marquee_option );
		?>
			<div class="marquee_box">
				<?php
				foreach ( $chromax_marquee_option as $i=>$item ) {
					$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Marquee section' ) : '';
					$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Marquee section' ) : '';
				?>
					<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?> <span classs="asterisk"></span></a>
				<?php } ?>
			</div>
			<div class="marquee_box">
				<?php
				foreach ( $chromax_marquee_option as $i=>$item ) {
					$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Marquee section' ) : '';
					$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Marquee section' ) : '';
				?>
					<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?> <span classs="asterisk"></span></a>
				<?php } ?>
			</div>
		<?php } ?>
	</div>
</section>
<?php do_action('chromax_marquee_option_after'); ?>