<?php  
$chromax_about_left_ttl		= get_theme_mod('chromax_about_left_ttl','About us our company'); 
$chromax_about_left_subttl		= get_theme_mod('chromax_about_left_subttl','You Choose Best Service For our IT Company');  
$chromax_about_left_content	= get_theme_mod('chromax_about_left_content','<div class="about-experiance" data-background="'.esc_url(get_template_directory_uri()) .'/assets/images/about-experiance.jpg">
                                    <strong>30</strong>
                                    <span>Year Of Working <br> Experience</span>
                                </div>
                                <div class="title">Transform your online presence with IT website design.</div>
                                <div class="text">Renowned as the premier IT services company in the city, our organic nation stands out for its unparalleled expertise, commitment to excellence.</div>
                                <div class="about-buttons dt-mt-5">
                                    <a href="#" class="dt-btn dt-btn-primary">Discover More</a>
                                </div>');
$chromax_about_right_content = get_theme_mod('chromax_about_right_content','<div class="about-image">
                                    <img src="'.esc_url(get_template_directory_uri()) .'/assets/images/about-1.jpg" alt="" />
                                </div>
                                <div class="about-image-two">
                                    <img src="'.esc_url(get_template_directory_uri()) .'/assets/images/about-2.jpg" alt="" />
                                </div>
                                <div class="about-options">
                                    <div class="about-authors">
                                        <ul>
                                            <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-1.png" alt="" /></li>
                                            <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-2.png" alt="" /></li>
                                            <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-3.png" alt="" /></li>
                                            <li><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/author-4.png" alt="" /></li>
                                        </ul>
                                        <div class="about-reviews">
                                            25k+ <br> <span>Clients Review</span>
                                        </div>
                                    </div>
                                </div>');
$chromax_hs_about_marquee		= get_theme_mod('chromax_hs_about_marquee','1');
$chromax_about_marquee_option	= get_theme_mod('chromax_about_marquee_option',chromax_marquee_options_default());								
do_action('chromax_about_option_before');						
?>	
<section id="dt_about" class="dt_about dt_about--one dt-py-default front-about">
	<div class="bg-shape-image" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-1.png"></div>
	<div class="dt-container">
		<div class="dt-row justify-content-center">
			<div class="dt-col-lg-<?php if(!empty($chromax_about_right_content)):  esc_attr_e('6','chromax-pro'); else: esc_attr_e('12','chromax-pro'); endif; ?> dt-col-sm-12 dt-col-12">
				<div class="section-title dt-mb-6">
					<?php if(!empty($chromax_about_left_ttl)): ?>
						<div class="sub-title">
							<span class="text-animate"><?php echo wp_kses_post($chromax_about_left_ttl); ?></span>
							<div class="anime-dots"><span></span></div>
						</div>
					<?php endif; ?>
					
					<?php if(!empty($chromax_about_left_subttl)): ?>
						<h2 class="title text-animate"><?php echo wp_kses_post($chromax_about_left_subttl); ?></h2>
					<?php endif; ?>
				</div>
				
				<?php if(!empty($chromax_about_left_content)): ?>
					<div class="about-content">
						<?php echo do_shortcode($chromax_about_left_content); ?>
					</div>
				<?php endif; ?>
			</div>
			
			<?php if(!empty($chromax_about_right_content)): ?>
				<div class="dt-col-lg-6 dt-col-sm-12 dt-col-12">
					<div class="about-image-outer">
						<?php echo do_shortcode($chromax_about_right_content); ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php if($chromax_hs_about_marquee=='1'): ?>
		<div class="dt_marquee dt_marquee--one">
			<div class="marquee_wrap">
				<?php
					if ( ! empty( $chromax_about_marquee_option ) ) {
						$allowed_html = array(
							'br'     => array(),
							'em'     => array(),
							'strong' => array(),
							'span' => array(),
							'b'      => array(),
							'i'      => array(),
							);
					$chromax_about_marquee_option = json_decode( $chromax_about_marquee_option );
				?>
					<div class="marquee_box">
						<?php
							foreach ( $chromax_about_marquee_option as $i=>$item ) {
							$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'About Marquee section' ) : '';
							$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'About Marquee section' ) : '';
						?>
						<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></a>
						<?php } ?>
					</div>
					<div class="marquee_box">
						<?php
							foreach ( $chromax_about_marquee_option as $i=>$item ) {
							$title = ! empty( $item->title ) ? apply_filters( 'chromax_translate_single_string', $item->title, 'About Marquee section' ) : '';
							$link = ! empty( $item->link ) ? apply_filters( 'chromax_translate_single_string', $item->link, 'About Marquee section' ) : '';
						?>
						<a href="<?php echo esc_url($link); ?>"><?php echo wp_kses( html_entity_decode( $title ), $allowed_html ); ?></a>
						<?php } ?>
					</div>
				<?php } ?>
			</div>
		</div>
	<?php endif; ?>
</section>
<?php do_action('chromax_about_option_after'); ?>