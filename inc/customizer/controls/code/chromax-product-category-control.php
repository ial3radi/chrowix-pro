<?php

if ( ! class_exists( 'WP_Customize_Control' ) )
    return NULL;

/**
 * A class to create a dropdown for all categories in your WordPress site
 */
 class Chromax_Product_Category_Control extends WP_Customize_Control
 {
    private $cats = false;

    public function __construct($manager, $id, $args = array(), $options = array())
    {
        $this->cats = get_terms(array(
            'taxonomy' => 'product_cat',
            'hide_empty' => false, // Adjust based on your needs
        ));

        parent::__construct( $manager, $id, $args );
    }

    /**
     * Render the content of the category dropdown
     *
     * @return HTML
     */
    public function render_content()
       {
            if (!empty($this->cats) && !is_wp_error($this->cats)) // Check for WP_Error
            {
                ?>
                    <label>
                      <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
                      <select multiple <?php $this->link(); ?>>
                           <?php
                                foreach ( $this->cats as $cat )
                                {
                                    // Check if $cat is an object and has the property we need
                                    if (is_object($cat) && isset($cat->name)) {
                                        printf('<option value="%s">%s</option>', esc_attr($cat->term_id), esc_html($cat->name));
									}
                                }
                           ?>
                      </select>
                    </label>
                <?php
            }
       }
 }
?>