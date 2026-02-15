<?php 
/**
Template Name: Blog Right Sidebar
*/
get_header();
?>
<section id="dt_posts" class="dt_posts dt-py-default">
	<div class="bg-shape-image" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-10.png"></div>
	<div class="dt-container">
		<div class="dt-row dt-g-4">                        
			<div id="dt-main" class="dt-col-lg-8 dt-col-md-12 dt-col-12 wow fadeInUp">
				<div class="dt-row dt-g-4">
					<?php 
						$chromax_paged = ( get_query_var('paged') ) ? get_query_var('paged') : 1;
						$args = array( 'post_type' => 'post','paged'=>$chromax_paged );	
						$loop = new WP_Query( $args );
					?>
					<?php if( $loop->have_posts() ): ?>
					<?php  $i = 0; while( $loop->have_posts() ): $loop->the_post(); ?>
						<div class="dt-col-lg-6 dt-col-sm-6 dt-col-12 wow fadeInUp animated" data-wow-delay="<?php echo esc_attr(($i+1)*100); ?>ms" data-wow-duration="1500ms">
							<?php get_template_part('template-parts/content/content','page'); ?>
						</div>
					<?php $i=(int)$i + 1; endwhile; endif; ?>
				</div>
				<div class="dt-row">
					<div class="dt-col-12 dt-text-center">
						<?php			
							$GLOBALS['wp_query']->max_num_pages = $loop->max_num_pages;						
							// Previous/next page navigation.
							the_posts_pagination( array(
							'prev_text'          => '<i class="fa fa-angle-double-left"></i>',
							'next_text'          => '<i class="fa fa-angle-double-right"></i>',
							) ); 
						?>
					</div>
				</div>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>