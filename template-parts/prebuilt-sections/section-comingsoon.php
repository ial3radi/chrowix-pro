<?php  
$chromax_pg_comingsoon_bg_img	= get_theme_mod('chromax_pg_comingsoon_bg_img',esc_url(get_template_directory_uri() . '/assets/images/comingsoon_bg.jpg'));
$chromax_pg_comingsoon_ttl		= get_theme_mod('chromax_pg_comingsoon_ttl','Coming soon!');	
$chromax_pg_comingsoon_text	= get_theme_mod('chromax_pg_comingsoon_text','We had a Master class session with Budgeto. From the outset and initial contact with<br>Budgeto we found her to be incredibly responsive and  personable., consectetur adipisicing elit.');	
$chromax_pg_comingsoon_countdown	= get_theme_mod('chromax_pg_comingsoon_countdown','2028/05/05 14:21:37');	
$chromax_pg_comingsoon_shortcode	= get_theme_mod('chromax_pg_comingsoon_shortcode');	
?>
<section id="dt_comingsoon" class="dt_comingsoon" style="background-image: url('<?php echo esc_url($chromax_pg_comingsoon_bg_img); ?>');">
	<div class="dt-container">
		<div class="dt-row dt-g-4">
			<div class="dt-col-lg-9 dt-col-sm-10 dt-col-12 dt-mx-auto">
				<div class="dt-comingsoon-wrap">
					<div class="dt-comingsoon-content">
						<?php if(!empty($chromax_pg_comingsoon_ttl)): ?>
							<h2><?php echo wp_kses_post($chromax_pg_comingsoon_ttl); ?></h2>
						<?php endif; ?>
						
						<?php if(!empty($chromax_pg_comingsoon_text)): ?>
							<p><?php echo wp_kses_post($chromax_pg_comingsoon_text); ?></p>
						<?php endif; ?>
						<div class="dt-comingsoon-countdown">
							<div data-countdown="<?php echo esc_attr($chromax_pg_comingsoon_countdown); ?>" id="countDown" class="dt-timer">
								<div class="dt-timer-box">
									<div class="days">0</div>
									<div class="title">Days</div>
								</div>
								<div class="dt-timer-box">
									<div class="hours">0</div>
									<div class="title">Hours</div>
								</div>
								<div class="dt-timer-box">
									<div class="minutes">0</div>
									<div class="title">Minutes</div>
								</div>
								<div class="dt-timer-box">
									<div class="seconds">0</div>
									<div class="title">Seconds</div>
								</div>
							</div>
						</div>
						<div class="dt-comingsoon-form">
							<?php if(!empty($chromax_pg_comingsoon_shortcode)): echo do_shortcode($chromax_pg_comingsoon_shortcode); else: ?>
								<aside class="widget widget_search">
									<form role="mail" method="get" class="search-form" action="/">
										<label>
											<input type="email" class="search-field" placeholder="Type Your email address" name="mail" id="mail">
										</label>
										<button role="button" type="submit" class="search-btn" aria-label="Email">
											<i class="fa fa-search"></i>
										</button>
									</form>                                
								</aside>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<?php if(!empty($chromax_footer_copyright_text)): 
						$chromax_copyright_allowed_tags = array(
							'[current_year]' => date_i18n('Y'),
							'[site_title]'   => get_bloginfo('name'),
							'[theme_author]' => sprintf(__('<a href="#">Desert Themes</a>', 'chromax-pro')),
						);
					?>
						<div class="dt-coming-soon-copyright">
							<p class="dt-mb-0">
								<?php
									echo apply_filters('chromax_footer_copyright', wp_kses_post(chromax_str_replace_assoc($chromax_copyright_allowed_tags, $chromax_footer_copyright_text)));
								?>
							</p>
						</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>