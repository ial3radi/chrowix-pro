<?php
// code for custom post type  Pricing
		function chromax_pricing() {
	
			$chromax_pricing_slug = get_theme_mod('pricing_slug','pricing'); 
			register_post_type( 'chromax_pricing',
				array(
					'labels' => array(
						'name' => __('Pricing', 'chromax-pro'),
						'singular_name' => __('Pricing', 'chromax-pro'),
						'add_new' => __('Add New', 'chromax-pro'),
						'add_new_item' => __('Add New Price Table','chromax-pro'),
						'edit_item' => __('Add New Pricing','chromax-pro'),
						'new_item' => __('New link ','chromax-pro'),
						'all_items' => __('All Pricing','chromax-pro'),
						'view_item' => __('View Link','chromax-pro'),
						'search_items' => __('Search Links','chromax-pro'),
						'not_found' =>  __('No Links found','chromax-pro'),
						'not_found_in_trash' => __('No Links found in Trash','chromax-pro'), 
						
					),
						'supports' => array('title','thumbnail','comments'),
						'show_in_nav_menus' => false,
						'public' => true,
						'menu_position' => 20,
						'rewrite' => array('slug' => $chromax_pricing_slug),
						'menu_icon' => 'dashicons-list-view',
					
				)
			);
		}
		add_action( 'init', 'chromax_pricing' );


		// Portfolio Meta Box

		function chromax_pricing_init()
		{
							
			add_meta_box('pricing_all_meta', 'Price Table', 'chromax_meta_pricing','chromax_pricing', 'normal', 'high');
			
			add_action('save_post','pricing_meta_save');
			
		}


		add_action('admin_init','chromax_pricing_init');		
						

						
		function chromax_meta_pricing()
		{
			global $post;
			
			$plans_subttl			= sanitize_text_field( get_post_meta( get_the_ID(),'plans_subttl', true ));
			$plans_text			= sanitize_text_field( get_post_meta( get_the_ID(),'plans_text', true ));
			$plans_icon			= sanitize_text_field( get_post_meta( get_the_ID(),'plans_icon', true ));
			$plans_recommend 	= sanitize_text_field( get_post_meta( get_the_ID(),'plans_recommend', true ));
			$plans_currency 		= sanitize_text_field( get_post_meta( get_the_ID(),'plans_currency', true ));
			$plans_price 			= sanitize_text_field( get_post_meta( get_the_ID(),'plans_price', true ));
			$price_content 			=   get_post_meta($post->ID, 'price_content', true);
			$plans_button_label 	= sanitize_text_field( get_post_meta( get_the_ID(),'plans_button_label', true ));
			$plans_button_link 		= sanitize_text_field( get_post_meta( get_the_ID(),'plans_button_link', true ));
			$plans_button_link_target 	= sanitize_text_field( get_post_meta( get_the_ID(),'plans_button_link_target', true ));
			
			
			
			
		?>	
			
			<div class="inside">	
				<p> <input name="plans_recommend" type="checkbox" <?php if(!empty($plans_recommend)) echo "checked"; ?> > </input>
				<label><?php _e('Recommended','chromax-pro'); ?> </label> </p>
				
				<p><label><?php _e('Subtitle','chromax-pro');?></label></p>
				<p><input style="width:40%; height:40px; padding: 10px;" name="plans_subttl" placeholder="<?php _e('Subtitle','chromax-pro');?>" type="text" value="<?php if (!empty($plans_subttl)) echo esc_attr($plans_subttl);?>"> </input></p>
				
				<p><label><?php _e('Text','chromax-pro');?></label></p>
				<p><input style="width:40%; height:40px; padding: 10px;" name="plans_text" placeholder="<?php _e('Text','chromax-pro');?>" type="text" value="<?php if (!empty($plans_text)) echo esc_attr($plans_text);?>"> </input></p>
				
				<p><label><?php _e('Icon','chromax-pro');?></label></p>
				<p><input style="width:40%; height:40px; padding: 10px;" name="plans_icon" placeholder="<?php _e('Icon','chromax-pro');?>" type="text" value="<?php if (!empty($plans_icon)) echo esc_attr($plans_icon);?>"> </input></p>
				
				<p><label><?php _e('Plans Currency','chromax-pro');?></label></p>
				<p><input style="width:40%; height:40px; padding: 10px;" name="plans_currency" placeholder="<?php _e('Plans Currency','chromax-pro');?>" type="text" value="<?php if (!empty($plans_currency)) echo esc_attr($plans_currency);?>"> </input></p>

				<p><label><?php _e('Plans Price','chromax-pro');?></label></p>
				<p><input style="width:40%; height:40px; padding: 10px;" name="plans_price" placeholder="<?php _e('Plans Price','chromax-pro');?>" type="text" value="<?php if (!empty($plans_price)) echo esc_attr($plans_price);?>"> </input></p>
			</div>
			
			<div class="inside">	
				<div class="input_fields_wrap">
				<p><label><?php _e('Pricing Content','chromax-pro');?></label></p>
					<?php
					if(isset($price_content) && is_array($price_content)) {
						$i = 1;
						$output = '';
						
						foreach($price_content as $text){
							//echo $text;
							$output = '<div><input style="width:40%; height:40px; padding: 10px;margin-bottom:20px;" type="text" name="price_content[]" value="' . $text . '">';
							if( $i !== 1 && $i > 1 ) $output .= '<a href="#" class="remove_field">✘</a></div>';
							else $output .= '</div>';
							
							echo $output;
							$i++;
						}
					} else {
						echo '<div><input style="width:40%; height:40px; padding: 10px;margin-bottom:20px;" type="text" name="price_content[]"></div>';
					}
					?>
					<div style="margin: 20px 0;"><a class="add_field_button button button-primary"><?php _e('Add Field','chromax-pro');?></a></div>
			</div>
			
			<div class="inside">
				<p><label><?php _e('Plans Button Label','chromax-pro');?></label></p>
				<p><input style="width:100%; height:40px; padding: 10px;" name="plans_button_label" placeholder="<?php _e('Plans Button Label','chromax-pro');?>" type="text" value="<?php if (!empty($plans_button_label)) echo esc_attr($plans_button_label);?>"> </input></p>
			
				<p><label><?php _e('Plans Custom URL','chromax-pro');?></label></p>
				<p><input style="width:100%; height:40px; padding: 10px;"  name="plans_button_link" placeholder="<?php _e('Plans Custom URL','chromax-pro');?>" type="text" value="<?php if (!empty($plans_button_link)) echo esc_attr($plans_button_link);?>">&nbsp;</input></p>
				<p> <input name="plans_button_link_target" type="checkbox" <?php if(!empty($plans_button_link_target)) echo "checked"; ?> > </input>
				<label><?php _e(' Open link in a new tab','chromax-pro'); ?> </label> </p>
			</div>
			
							
			
		<?php 	
		}


		function pricing_meta_save($post_id) 
		{
			if((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || (defined('DOING_AJAX') && DOING_AJAX) || isset($_REQUEST['bulk_edit']))
				return;
			
			if ( ! current_user_can( 'edit_page', $post_id ) )
			{     return ;	} 

			if(isset( $_POST['post_ID']))
			{ 	
				$post_ID = $_POST['post_ID'];				
				$post_type=get_post_type($post_ID);
				if($post_type=='chromax_pricing')
				{	
					update_post_meta($post_ID, 'plans_recommend', sanitize_text_field($_POST['plans_recommend']));
					update_post_meta($post_ID, 'plans_subttl', sanitize_text_field($_POST['plans_subttl']));
					update_post_meta($post_ID, 'plans_text', sanitize_text_field($_POST['plans_text']));
					update_post_meta($post_ID, 'plans_icon', sanitize_text_field($_POST['plans_icon']));
					update_post_meta($post_ID, 'plans_currency', sanitize_text_field($_POST['plans_currency']));
					update_post_meta($post_ID, 'plans_price', sanitize_text_field($_POST['plans_price']));
					update_post_meta( $post_id, 'price_content', $_POST['price_content'] );
					update_post_meta($post_ID, 'plans_button_label', sanitize_text_field($_POST['plans_button_label']));
					update_post_meta($post_ID, 'plans_button_link', sanitize_text_field($_POST['plans_button_link']));
					update_post_meta($post_ID, 'plans_button_link_target', sanitize_text_field($_POST['plans_button_link_target']));
					
				}
			}
		}

add_action('admin_footer', 'chromax_pricing_script');
 
function chromax_pricing_script() {
    global $post;
	
    $price_content			  =   get_post_meta(get_the_ID(), 'price_content', true);   
    //$price_content =   get_post_meta($post->ID, 'price_content', true);
    $x = 1;
    if(is_array($price_content)) {
        $x = 0;
        foreach($price_content as $text){
            $x++;
        }
    }
    //if(  'chromax_pricing' == $post->post_type ) {
	if(  'chromax_pricing' == get_post_type() ) {	
        echo '<script type="text/javascript">
				jQuery(document).ready(function($) {
					// Dynamic input fields ( Add / Remove input fields )
					var max_fields      = 10; //maximum input boxes allowed
					var wrapper         = $(".input_fields_wrap"); //Fields wrapper
					var add_button      = $(".add_field_button"); //Add button ID
					
					var x = '.$x.'; //initlal text box count
					$(add_button).click(function(e){ //on add input button click
						e.preventDefault();
						if(x < max_fields){ //max input box allowed
							x++; //text box increment
							$(wrapper).append(\'<div><input style="width:40%; height:40px; padding: 10px;margin-bottom:20px;" type="text" name="price_content[]"/><a href="#" class="remove_field">Remove</a></div>\');
						}
					});
					
					$(wrapper).on("click",".remove_field", function(e){ //user click on remove text
						e.preventDefault(); $(this).parent(\'div\').remove(); x--;
					})
				});
				</script>';
		}
	}
	

	// Pricing Category Texonomy

		function chromax_pricing_taxonomy() 
		{	
			$chromax_pricing_category_slug = get_theme_mod('texo_pricing_slug','pricing_category'); 
			register_taxonomy(
				'pricing_categories',
				'chromax_pricing',
				array(
					'hierarchical' => true,
					'label' => 'Pricing Categories',
					'show_in_nav_menus' => true,
					'query_var' => true,
					'rewrite' => array('slug' => $chromax_pricing_category_slug )
					)
			);
			
		}
		add_action( 'init', 'chromax_pricing_taxonomy' );
		

?>