<?php 
/**
Template Name: Blog Masonry
*/
get_header();
?>
<section id="dt_posts" class="dt_posts dt-py-default">
	<div class="bg-shape-image" data-background="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/pattern-10.png"></div>
	<div class="dt-container"> 
		<div class="dt-row dt-g-4" data-masonry='{"percentPosition": true }'>
			<?php 
				$chromax_blog_args = array( 'post_type' => 'post', 'posts_per_page' => 100,'post__not_in'=>get_option("sticky_posts")) ; 	
				$chromax_wp_query = new WP_Query($chromax_blog_args);
				if($chromax_wp_query)
				{	
				$i = 0; while($chromax_wp_query->have_posts()):$chromax_wp_query->the_post();
			?>
			<div class="dt-col-lg-4 dt-col-md-6 dt-col-12 wow fadeInUp">
				<div class="dt_post_block wow fadeInUp animated" data-wow-delay="<?php echo esc_attr(($i+1)*100); ?>ms" data-wow-duration="1500ms">
					<?php get_template_part('template-parts/content/content','page');  ?>
				</div>
			</div>
			<?php $i=(int)$i + 1; endwhile; } wp_reset_postdata(); ?>
		</div>
	</div>
</section>
<?php get_footer(); ?>