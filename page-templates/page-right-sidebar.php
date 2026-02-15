<?php
/**
Template Name:  Right Sidebar Page
**/

get_header();
?>
<section class="dt-py-default">
	<div class="dt-container">
		<div class="dt-row dt-g-5">
			<div id="dt-main" class="dt-col-lg-8 dt-col-md-8 dt-col-12 wow fadeInUp">
				<?php 		
					the_post(); the_content(); 
					
					if( $post->comment_status == 'open' ) { 
						 comments_template( '', true ); // show comments 
					}
				?>
			</div>
			<?php get_sidebar(); ?>
		</div>
	</div>
</section> 
<?php get_footer(); ?>

