<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Chromax
 */

get_header();
$chromax_pg_404_ttl		= get_theme_mod('chromax_pg_404_ttl','404');
$chromax_pg_404_subttl	= get_theme_mod('chromax_pg_404_subttl','Page not found');
$chromax_pg_404_btn_lbl	= get_theme_mod('chromax_pg_404_btn_lbl','Back To Home');
$chromax_pg_404_btn_link= get_theme_mod('chromax_pg_404_btn_link',esc_url( home_url( '/' ) ));
$chromax_pg_404_img		= get_theme_mod('chromax_pg_404_img',esc_url(get_template_directory_uri() . '/assets/images/error_bg.jpg'));
$chromax_footer_copyright_text = get_theme_mod('chromax_footer_copyright_text','Copyright &copy; [current_year] [site_title] | Powered by [theme_author]');
?>
<section id="dt_not_found" class="dt_not_found" data-background="<?php echo esc_url($chromax_pg_404_img);?>">
	<div class="dt-container">
		<div class="dt-row dt-g-4">
			<div class="dt-col-lg-12 dt-col-sm-12 dt-col-12">
				<div class="dt-not-found-content">
					<?php if ( ! empty($chromax_pg_404_ttl) ) : ?>
						<h2><?php echo wp_kses_post($chromax_pg_404_ttl); ?></h2>
					<?php endif; ?>
					
					<?php if ( ! empty($chromax_pg_404_subttl) ) : ?>
						<h4><?php echo wp_kses_post($chromax_pg_404_subttl); ?></h4>
					<?php endif; ?>
					
					<?php if ( ! empty($chromax_pg_404_btn_lbl) ) : ?>
						<a href="<?php echo esc_url($chromax_pg_404_btn_link); ?>" class="dt-btn dt-btn-primary"><?php echo wp_kses_post($chromax_pg_404_btn_lbl); ?></a>
					<?php endif; ?>
				</div>
				<?php if(!empty($chromax_footer_copyright_text)): 
						$chromax_copyright_allowed_tags = array(
							'[current_year]' => date_i18n('Y'),
							'[site_title]'   => get_bloginfo('name'),
							'[theme_author]' => sprintf(__('<a href="#">Desert Themes</a>', 'chromax-pro')),
						);
					?>
						<div class="dt-not-found-copyright">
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
<?php get_footer(); ?>
