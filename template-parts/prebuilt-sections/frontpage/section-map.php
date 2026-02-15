<?php  
$chromax_map_link		= get_theme_mod('chromax_map_link','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d805184.6331292129!2d144.49266890254142!3d-37.97123689954809!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad646b5d2ba4df7%3A0x4045675218ccd90!2sMelbourne%20VIC%2C%20Australia!5e0!3m2!1sen!2s!4v1574408946759!5m2!1sen!2s');
do_action('chromax_map_option_before');
 if(!empty($chromax_map_link)):
?>	
<section id="dt_map" class="dt_map dt-py-default">
	<div class="dt-container">
		<iframe src="<?php echo esc_url($chromax_map_link); ?>" allowfullscreen=""></iframe>
	</div>
</section>
<?php endif; do_action('chromax_map_option_after'); ?>