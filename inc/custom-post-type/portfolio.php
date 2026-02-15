<?php
	function chromax_portfolio_cpt() {
		register_post_type( 'chromax_port_cpt',
			array(
				'labels' => array(
					'name' => __('Portoflio', 'chromax-pro'),
					'singular_name' => __('Portoflio', 'chromax-pro'),
					'add_new' => __('Add New', 'chromax-pro'),
					'add_new_item' => __('Add New Portoflio','chromax-pro'),
					'edit_item' => __('Edit Portoflio','chromax-pro'),
					'new_item' => __('New Facebook link ','chromax-pro'),
					'all_items' => __('All Portoflio','chromax-pro'),
					'view_item' => __('View Link','chromax-pro'),
					'search_items' => __('Search Links','chromax-pro'),
					'not_found' =>  __('No Links found','chromax-pro'),
					'not_found_in_trash' => __('No Links found in Trash','chromax-pro'), 
					
				),
					'supports' => array('title','thumbnail','comments','editor'),
					'show_in_nav_menus' => false,
					'public' => true,
					'menu_position' => 20,
					'rewrite' => array('slug' => 'portfolio'),
					'menu_icon' => 'dashicons-schedule',
				
			)
		);
	}
	add_action( 'init', 'chromax_portfolio_cpt' );


	// Portoflio Meta Box

	function chromax_portfolio_cpt_init()
	{
						
		add_meta_box('portfolio_all_meta', 'Content', 'chromax_meta_portfolio','chromax_port_cpt', 'normal', 'high');
		
		add_action('save_post','chromax_meta_portfolio_save');
	}


	add_action('admin_init','chromax_portfolio_cpt_init');		
					

					
	function chromax_meta_portfolio()
	{
		global $post;
		
		$portfolio_cpt_subttl				= sanitize_text_field( get_post_meta( get_the_ID(),'portfolio_cpt_subttl', true ));
		$portfolio_cpt_btn_link 			= sanitize_text_field( get_post_meta( get_the_ID(),'portfolio_cpt_btn_link', true ));
		$portfolio_cpt_btn_link_target 	= sanitize_text_field( get_post_meta( get_the_ID(),'portfolio_cpt_btn_link_target', true ));
	?>	
		<h3><i><?php esc_html_e('Portoflio Short Detail','chromax-pro'); ?></i></h3>
		
		<div class="inside">
			<label><?php _e('Subtitle','chromax-pro');?></label>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="portfolio_cpt_subttl" placeholder="<?php _e('Subtitle','chromax-pro');?>" type="text" value="<?php if (!empty($portfolio_cpt_subttl)) echo esc_attr($portfolio_cpt_subttl);?>">&nbsp;</input></p>
		</div>
		
		<div class="inside">				
			<p><label><?php _e('Link','chromax-pro');?></label></p>
			<p><input style="width:100%; height:40px; padding: 10px;"  name="portfolio_cpt_btn_link" placeholder="<?php _e('Link','chromax-pro');?>" type="text" value="<?php if (!empty($portfolio_cpt_btn_link)) echo esc_attr($portfolio_cpt_btn_link);?>">&nbsp;</input></p>
			<p> <input name="portfolio_cpt_btn_link_target" type="checkbox" <?php if(!empty($portfolio_cpt_btn_link_target)) echo "checked"; ?> > </input>
			<label><?php _e('Open link in a new tab','chromax-pro'); ?> </label> </p>
		</div>				
		
	<?php 	
	}


	function chromax_meta_portfolio_save($post_id) 
	{
		if(isset( $_POST['post_ID']))
		{ 	
			$post_ID = $_POST['post_ID'];				
			$post_type=get_post_type($post_ID);
			if($post_type=='chromax_port_cpt')
			{	
				update_post_meta($post_ID, 'portfolio_cpt_subttl', sanitize_text_field($_POST['portfolio_cpt_subttl']));
				update_post_meta($post_ID, 'portfolio_cpt_btn_link', sanitize_text_field($_POST['portfolio_cpt_btn_link']));
				update_post_meta($post_ID, 'portfolio_cpt_btn_link_target', sanitize_text_field($_POST['portfolio_cpt_btn_link_target']));
			}
		}
	}
	
	// Portoflio Category Texonomy
	
	function chromax_portfolio_cpt_taxonomy() {
	
	register_taxonomy('portfolio_categories', 'chromax_port_cpt',
		array(
			'hierarchical' => true,
			'label' => 'Portoflio Categories',
			'show_in_nav_menus' => true,
			'query_var' => true,
			'rewrite' => array('slug' => 'portfolio_category' )
		)
	);


	//Default category id		
	$defualt_tex_id = get_option('custom_texo_portfolio_id');
	//quick update category
	if((isset($_POST['action'])) && (isset($_POST['taxonomy']))){		
		wp_update_term($_POST['tax_ID'], 'portfolio_categories', array(
		  'name' => $_POST['name'],
		  'slug' => $_POST['slug']
		));	
		update_option('custom_texo_portfolio_id', $defualt_tex_id);
	}
	else 
	{ 	//insert default category 
		if(!$defualt_tex_id){
			wp_insert_term('All','portfolio_categories', array('description'=> 'Default Category','slug' => 'All'));
			$Current_text_id = term_exists('All', 'portfolio_categories');
			update_option('custom_texo_portfolio_id', $Current_text_id['term_id']);
		}
	}
	//update category
	if(isset($_POST['submit']) && isset($_POST['action']) )
	{	wp_update_term(isset($_POST['tag_ID']), 'portfolio_categories', array(
		  'name' => isset($_POST['name']),
		  'slug' => isset($_POST['slug']),
		  'description' => isset($_POST['description'])
		));
	}
	// Delete default category
	if(isset($_POST['action']) && isset($_POST['tag_ID']) )
	{	if(($_POST['tag_ID'] == $defualt_tex_id) && $_POST['action']	 =="delete-tag")
		{	
			delete_option('custom_texo_portfolio_id'); 
		} 
	}
}
add_action( 'init', 'chromax_portfolio_cpt_taxonomy' );