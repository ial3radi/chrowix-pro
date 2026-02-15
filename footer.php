</div></div>
<?php 
if(!is_404()):
	// Footer Top
	do_action('chromax_footer_top');
?>	
<footer id="dt_footer" class="dt_footer dt_footer--one clearfix">
	<?php 	
		// Footer Widget
		do_action('chromax_footer_widget');

		// Footer Copyright
		do_action('chromax_footer_bottom'); 	
	?>
</footer>
<?php 
	// Top Scroller
	do_action('chromax_top_scroller'); 
	endif;
?>
<?php 
do_action('chromax_style_switcher');
wp_footer(); ?>
</body>
</html>
