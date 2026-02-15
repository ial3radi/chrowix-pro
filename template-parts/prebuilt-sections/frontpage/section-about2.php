<?php  
$chromax_about2_left_ttl		= get_theme_mod('chromax_about2_left_ttl','Expertise areas'); 
$chromax_about2_left_subttl		= get_theme_mod('chromax_about2_left_subttl','Build Smart, <i>Scalable Portals</i> with Cost-Efficient, <span>Cutting-Edge</span> Tech Solutions that <strong>Deliver.</strong>');  
$chromax_about2_left_content	= get_theme_mod('chromax_about2_left_content','<a href="https://www.youtube.com/watch?v=kxPCFljwJws" class="video-box dt_lightbox_img"><span><img src="'.esc_url(get_template_directory_uri()) .'/assets/images/play.png" alt="" /><i class="ripple"></i></span></a>
                                <div class="about-video">
                                    <img src="'.esc_url(get_template_directory_uri()) .'/assets/images/about-3.jpg" alt="" />
                                </div>');
$chromax_about2_right_img		= get_theme_mod('chromax_about2_right_img',esc_url(get_template_directory_uri() .'/assets/images/about-4.jpg')); 
$chromax_about2_right_text		= get_theme_mod('chromax_about2_right_text','A passionate team of designers, developers, project managers, and digital marketers committed to turning ideas into impactful digital experiences.'); 
$chromax_about2_right_content = get_theme_mod('chromax_about2_right_content','<div class="skills">
                                    <div class="skill-item">
                                        <div class="skill-title">Our Capabilities</div>
                                        <div class="skill-bar">
                                            <div class="skill-bar-inner">
                                                <div class="skill-bar-line progress-line" data-width="70">
                                                    <div class="skill-percentage"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="skill-count-box count-box"><span class="count-text" data-speed="2000" data-stop="70">0</span>%</div>
                                    </div>
                                    <div class="skill-item">
                                        <div class="skill-title">Our Responsible</div>
                                        <div class="skill-bar">
                                            <div class="skill-bar-inner">
                                                <div class="skill-bar-line progress-line" data-width="80">
                                                    <div class="skill-percentage"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="skill-count-box count-box"><span class="count-text" data-speed="2000" data-stop="80">0</span>%</div>
                                    </div>
                                </div>
                                <div class="about-buttons dt-mt-6">
                                    <a href="#" class="dt-btn dt-btn-secondary">About More</a>
                                </div>');						
do_action('chromax_about2_option_before');						
?>	
<section id="dt_about2" class="dt_about dt_about--two dt-py-default front-about2">
	<div class="bg-shape-image" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-8.png"></div>
	<div class="dt-container">
		<div class="dt-row dt-g-4 justify-content-center">
			<div class="dt-col-lg-6 dt-col-sm-12 dt-col-12 dt-pr-lg-5 dt-pr-0">
				<div class="section-title">
					<?php if(!empty($chromax_about2_left_ttl)): ?>
						<div class="sub-title">
							<span class="text-animate"><?php echo wp_kses_post($chromax_about2_left_ttl); ?></span>
							<div class="anime-dots"><span></span></div>
						</div>
					<?php endif; ?>
					
					<?php if(!empty($chromax_about2_left_subttl)): ?>
						<h2 class="title text-animate"><?php echo wp_kses_post($chromax_about2_left_subttl); ?></h2>
					<?php endif; ?>
				</div>
				<?php if(!empty($chromax_about2_left_content)): ?>
					<div class="about-video-outer">
						<?php echo do_shortcode($chromax_about2_left_content); ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="dt-col-lg-6 dt-col-sm-12 dt-col-12 dt-pl-lg-5 dt-pl-0 dt-mt-lg-0 dt-mt-5">
				<div class="about-image-outer">
					<?php if(!empty($chromax_about2_right_img)): ?>
						<div class="about-image-two">
							<img src="<?php echo esc_url($chromax_about2_right_img); ?>" />
						</div>
					<?php endif; ?>
					
					<?php if(!empty($chromax_about2_right_text)): ?>
						<div class="about-text"><?php echo wp_kses_post($chromax_about2_right_text); ?></div>
					<?php endif; ?>
					
					<?php if(!empty($chromax_about2_right_content)): echo do_shortcode($chromax_about2_right_content); endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php do_action('chromax_about2_option_after'); ?>