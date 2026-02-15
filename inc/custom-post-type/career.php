<?php
	function chromax_career_cpt() {
		register_post_type( 'chromax_career_cpt',
			array(
				'labels' => array(
					'name' => __('Career', 'chromax-pro'),
					'singular_name' => __('Career', 'chromax-pro'),
					'add_new' => __('Add New', 'chromax-pro'),
					'add_new_item' => __('Add New Career','chromax-pro'),
					'edit_item' => __('Edit Career','chromax-pro'),
					'new_item' => __('New Facebook link ','chromax-pro'),
					'all_items' => __('All Career','chromax-pro'),
					'view_item' => __('View Link','chromax-pro'),
					'search_items' => __('Search Links','chromax-pro'),
					'not_found' =>  __('No Links found','chromax-pro'),
					'not_found_in_trash' => __('No Links found in Trash','chromax-pro'), 
					
				),
					'supports' => array('title','thumbnail','comments','editor'),
					'show_in_nav_menus' => false,
					'public' => true,
					'menu_position' => 20,
					'rewrite' => array('slug' => 'career'),
					'menu_icon' => 'dashicons-schedule',
				
			)
		);
	}
	add_action( 'init', 'chromax_career_cpt' );


	// Career Meta Box

	function chromax_career_cpt_init()
	{
						
		add_meta_box('career_all_meta', 'Content', 'chromax_meta_career','chromax_career_cpt', 'normal', 'high');
		
		add_action('save_post','chromax_meta_career_save');
	}


	add_action('admin_init','chromax_career_cpt_init');		
					

					
	function chromax_meta_career()
	{
		global $post;
		
		$career_cpt_cn			= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_cn', true ));
		$career_cpt_location			= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_location', true ));
		$career_cpt_time				= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_time', true ));
		$career_cpt_position			= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_position', true ));
		$career_cpt_type			= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_type', true ));
		$career_cpt_date				= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_date', true ));
		$career_cpt_package				= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_package', true ));
		$career_cpt_btn_lbl				= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_btn_lbl', true ));
		$career_cpt_btn_link 			= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_btn_link', true ));
		$career_cpt_btn_link_target 	= sanitize_text_field( get_post_meta( get_the_ID(),'career_cpt_btn_link_target', true ));
	?>	
		<h3><i><?php esc_html_e('Career Short Detail','chromax-pro'); ?></i></h3>
		
		
		<div class="inside">
			<label><?php _e('Date','chromax-pro');?></label>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="career_cpt_date" placeholder="<?php _e('Date','chromax-pro');?>" type="text" value="<?php if (!empty($career_cpt_date)) echo esc_attr($career_cpt_date);?>">&nbsp;</input></p>
		</div>
		
		<div class="inside">
			<label><?php _e('Company Name','chromax-pro');?></label>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="career_cpt_cn" placeholder="<?php _e('Company Name','chromax-pro');?>" type="text" value="<?php if (!empty($career_cpt_cn)) echo esc_attr($career_cpt_cn);?>">&nbsp;</input></p>
		</div>
		
		<div class="inside">
			<label><?php _e('Location','chromax-pro');?></label>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="career_cpt_location" placeholder="<?php _e('Location','chromax-pro');?>" type="text" value="<?php if (!empty($career_cpt_location)) echo esc_attr($career_cpt_location);?>">&nbsp;</input></p>
		</div>
		
		<div class="inside">
			<label><?php _e('Time','chromax-pro');?></label>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="career_cpt_time" placeholder="<?php _e('Time','chromax-pro');?>" type="text" value="<?php if (!empty($career_cpt_time)) echo esc_attr($career_cpt_time);?>">&nbsp;</input></p>
		</div>
		
		<div class="inside">
			<label><?php _e('Number of Positions','chromax-pro');?></label>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="career_cpt_position" placeholder="<?php _e('Number of Positions','chromax-pro');?>" type="text" value="<?php if (!empty($career_cpt_position)) echo esc_attr($career_cpt_position);?>">&nbsp;</input></p>
		</div>
		
		<div class="inside">
			<label><?php _e('Job Type','chromax-pro');?></label>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="career_cpt_type" placeholder="<?php _e('Job Type','chromax-pro');?>" type="text" value="<?php if (!empty($career_cpt_type)) echo esc_attr($career_cpt_type);?>">&nbsp;</input></p>
		</div>
		
		<div class="inside">
			<label><?php _e('Package','chromax-pro');?></label>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="career_cpt_package" placeholder="<?php _e('Package','chromax-pro');?>" type="text" value="<?php if (!empty($career_cpt_package)) echo esc_attr($career_cpt_package);?>">&nbsp;</input></p>
		</div>
		
		<div class="inside">
			<label><?php _e('Button Label','chromax-pro');?></label>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="career_cpt_btn_lbl" placeholder="<?php _e('Button Label','chromax-pro');?>" type="text" value="<?php if (!empty($career_cpt_btn_lbl)) echo esc_attr($career_cpt_btn_lbl);?>">&nbsp;</input></p>
		</div>
		
		<div class="inside">			
			<p><label><?php _e('Link','chromax-pro');?></label></p>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="career_cpt_btn_link" placeholder="<?php _e('Link','chromax-pro');?>" type="text" value="<?php if (!empty($career_cpt_btn_link)) echo esc_attr($career_cpt_btn_link);?>">&nbsp;</input></p>
			<p> <input name="career_cpt_btn_link_target" type="checkbox" <?php if(!empty($career_cpt_btn_link_target)) echo "checked"; ?> > </input>
			<label><?php _e('Open link in a new tab','chromax-pro'); ?> </label> </p>
		</div>				
		
	<?php 	
	}


	function chromax_meta_career_save($post_id) 
	{
		if(isset( $_POST['post_ID']))
		{ 	
			$post_ID = $_POST['post_ID'];				
			$post_type=get_post_type($post_ID);
			if($post_type=='chromax_career_cpt')
			{	
				update_post_meta($post_ID, 'career_cpt_cn', sanitize_text_field($_POST['career_cpt_cn']));
				update_post_meta($post_ID, 'career_cpt_location', sanitize_text_field($_POST['career_cpt_location']));
				update_post_meta($post_ID, 'career_cpt_time', sanitize_text_field($_POST['career_cpt_time']));
				update_post_meta($post_ID, 'career_cpt_position', sanitize_text_field($_POST['career_cpt_position']));
				update_post_meta($post_ID, 'career_cpt_type', sanitize_text_field($_POST['career_cpt_type']));
				update_post_meta($post_ID, 'career_cpt_date', sanitize_text_field($_POST['career_cpt_date']));
				update_post_meta($post_ID, 'career_cpt_package', sanitize_text_field($_POST['career_cpt_package']));
				update_post_meta($post_ID, 'career_cpt_btn_lbl', sanitize_text_field($_POST['career_cpt_btn_lbl']));
				update_post_meta($post_ID, 'career_cpt_btn_link', sanitize_text_field($_POST['career_cpt_btn_link']));
				update_post_meta($post_ID, 'career_cpt_btn_link_target', sanitize_text_field($_POST['career_cpt_btn_link_target']));
			}
		}
	}
	
	// Career Category Texonomy
	
	function chromax_career_cpt_taxonomy() {
	
	register_taxonomy('career_categories', 'chromax_career_cpt',
		array(
			'hierarchical' => true,
			'label' => 'Career Categories',
			'show_in_nav_menus' => true,
			'query_var' => true,
			'rewrite' => array('slug' => 'career_category' )
		)
	);


	//Default category id		
	$defualt_tex_id = get_option('custom_texo_career_id');
	//quick update category
	if((isset($_POST['action'])) && (isset($_POST['taxonomy']))){		
		wp_update_term($_POST['tax_ID'], 'career_categories', array(
		  'name' => $_POST['name'],
		  'slug' => $_POST['slug']
		));	
		update_option('custom_texo_career_id', $defualt_tex_id);
	}
	else 
	{ 	//insert default category 
		if(!$defualt_tex_id){
			wp_insert_term('All','career_categories', array('description'=> 'Default Category','slug' => 'All'));
			$Current_text_id = term_exists('All', 'career_categories');
			update_option('custom_texo_career_id', $Current_text_id['term_id']);
		}
	}
	//update category
	if(isset($_POST['submit']) && isset($_POST['action']) )
	{	wp_update_term(isset($_POST['tag_ID']), 'career_categories', array(
		  'name' => isset($_POST['name']),
		  'slug' => isset($_POST['slug']),
		  'description' => isset($_POST['description'])
		));
	}
	// Delete default category
	if(isset($_POST['action']) && isset($_POST['tag_ID']) )
	{	if(($_POST['tag_ID'] == $defualt_tex_id) && $_POST['action']	 =="delete-tag")
		{	
			delete_option('custom_texo_career_id'); 
		} 
	}
}
add_action( 'init', 'chromax_career_cpt_taxonomy' );