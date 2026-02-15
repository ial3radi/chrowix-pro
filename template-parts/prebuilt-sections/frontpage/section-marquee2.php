<?php  
$chromax_marquee2_option		= get_theme_mod('chromax_marquee2_option',chromax_marquee_options_default());
do_action('chromax_marquee2_option_before');
?>	
<div id="dt_marquee2" class="dt_marquee dt_marquee--three dt-pb-default">
	<div class="marquee_wrap">
		<?php
			if ( ! empty( $chromax_marquee2_option ) ) {
				$allowed_html = array(
					'br'     => array(),
					'em'     => array(),
					'strong' => array(),
					'span' => array(),
					'b'      => array(),
					'i'      => array(),
					);
			$chromax_marquee2_option = json_decode( $chromax_marquee2_option );
		?>
			<div class="marquee_box">
				<?php
				foreach ( $chromax_marquee2_option as $i=>$item ) {
					$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Marquee 2 section' ) : '';
					$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Marquee 2 section' ) : '';
				?>
					<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></a>
				<?php } ?>
			</div>
			<div class="marquee_box">
				<?php
				foreach ( $chromax_marquee2_option as $i=>$item ) {
					$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'Marquee 2 section' ) : '';
					$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'Marquee 2 section' ) : '';
				?>
					<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></a>
				<?php } ?>
			</div>
		<?php } ?>
	</div>
</div>
<?php do_action('chromax_marquee2_option_after'); ?>