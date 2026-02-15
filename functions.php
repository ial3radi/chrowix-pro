<?php
/**
 * Chromax functions and definitions
 *
 * @link    https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Chromax
 */
 
if ( ! function_exists( 'chromax_theme_setup' ) ) :
function chromax_theme_setup() {
	
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on Chromax, use a find and replace
	 * to change 'Chromax' to the name of your theme in all the template files.
	 */
	load_theme_textdomain( 'chromax-pro' );
	
	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );
	
	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support( 'title-tag' );
	
	add_theme_support( 'custom-header' );
	
	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );
	
	// This theme uses wp_nav_menu() in one location.
	register_nav_menus( array(
		'primary_menu' => esc_html__( 'Primary Menu', 'chromax-pro' ),
		'footer_menu' => esc_html__( 'Footer Menu', 'chromax-pro' ),
	) );
	
	//Add selective refresh for sidebar widget
	add_theme_support( 'customize-selective-refresh-widgets' );
	
	// woocommerce support
	add_theme_support( 'woocommerce' );
	
	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support('custom-logo');
	
	/**
	 * Custom background support.
	 */
	add_theme_support( 'custom-background', apply_filters( 'chromax_custom_background_args', array(
		'default-color' => 'ffffff',
		'default-image' => '',
	) ) );
	
	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	) );
	
	/**
	 * Set default content width.
	 */
	if ( ! isset( $content_width ) ) {
		$content_width = 800;
	}	
}
endif;
add_action( 'after_setup_theme', 'chromax_theme_setup' );


/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */

function chromax_widgets_init() {	
	if ( class_exists( 'WooCommerce' ) ) {
		register_sidebar( array(
			'name' => __( 'WooCommerce Widget Area', 'chromax-pro' ),
			'id' => 'chromax-woocommerce-sidebar',
			'description' => __( 'This Widget area for WooCommerce Widget', 'chromax-pro' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget' => '</aside>',
			'before_title' => '<h5 class="widget-title">',
			'after_title' => '</h5>',
		) );
	}
	
	register_sidebar( array(
		'name' => __( 'Sidebar Widget Area', 'chromax-pro' ),
		'id' => 'chromax-sidebar-primary',
		'description' => __( 'The Primary Widget Area', 'chromax-pro' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h5 class="widget-title">',
		'after_title' => '</h5>',
	) );
	
	
	$chromax_footer_widget_column = get_theme_mod('chromax_footer_widget_column','4');
	for ($i=1; $i<=$chromax_footer_widget_column; $i++) {
		register_sidebar( array(
			'name' => __( 'Footer  ', 'chromax-pro' )  . $i,
			'id' => 'chromax-footer-widget-' . $i,
			'description' => __( 'The Footer Widget Area', 'chromax-pro' )  . $i,
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget' => '</aside>',
			'before_title' => '<h5 class="widget-title">',
			'after_title' => '</h5>',
		) );
	}
	
	register_sidebar( array(
		'name' => __( 'Gallery Widget Area', 'chromax-pro' ),
		'id' => 'chromax-gallery-widget',
		'description' => __( 'The Primary Widget Area', 'chromax-pro' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h5 class="widget-title">',
		'after_title' => '</h5>',
	) );
}
add_action( 'widgets_init', 'chromax_widgets_init' );


/**
 * Enqueue scripts and styles.
 */
function chromax_scripts() {
	
	/**
	 * Styles.
	 */
	// Owl Crousel	
	wp_enqueue_style('owl-carousel-min',get_template_directory_uri().'/assets/vendors/css/owl.carousel.min.css');
	
	// Font Awesome
	wp_enqueue_style('all-css',get_template_directory_uri().'/assets/vendors/css/all.min.css');
	
	// Animate
	wp_enqueue_style('animate',get_template_directory_uri().'/assets/vendors/css/animate.css');

	// Fancybox
	wp_enqueue_style('Fancybox',get_template_directory_uri().'/assets/vendors/css/jquery.fancybox.min.css');
	
	// aos
	wp_enqueue_style('aos',get_template_directory_uri().'/assets/vendors/css/aos.min.css');
	
	// Chromax Core
	wp_enqueue_style('chromax-core',get_template_directory_uri().'/assets/css/core.css');

	// Chromax Theme
	wp_enqueue_style('chromax-theme', get_template_directory_uri() . '/assets/css/themes.css');
	
	// Chromax WooCommerce
	wp_enqueue_style('chromax-woocommerce',get_template_directory_uri().'/assets/css/woo-styles.css');
	
	// Chromax Style
	wp_enqueue_style( 'chromax-style', get_stylesheet_uri() );
	
	// Scripts
	wp_enqueue_script( 'jquery' );
	
	// Masonry
	wp_enqueue_script( 'masonry' );
	
	// Owl Crousel
	wp_enqueue_script('owl-carousel', get_template_directory_uri() . '/assets/vendors/js/owl.carousel.js', array('jquery'), true);
	
	// Wow
	wp_enqueue_script('wow-min', get_template_directory_uri() . '/assets/vendors/js/wow.min.js', array('jquery'), false, true);
	
	// appear
	wp_enqueue_script('jquery-appear', get_template_directory_uri() . '/assets/vendors/js/jquery.appear.js', array('jquery'), false, true);
	
	// imagesloaded
	wp_enqueue_script('jquery-imagesloaded', get_template_directory_uri() . '/assets/vendors/js/imagesloaded.pkgd.min.js', array('jquery'), false, true);
	
	// chroma
	wp_enqueue_script('chroma', get_template_directory_uri() . '/assets/vendors/js/chroma.min.js', array('jquery'), false, true);
	
	// isotope
	wp_enqueue_script('isotope', get_template_directory_uri() . '/assets/vendors/js/isotope.pkgd.min.js', array('jquery'), false, true);
	
	// fancybox
	wp_enqueue_script('fancybox', get_template_directory_uri() . '/assets/vendors/js/jquery.fancybox.js', array('jquery'), false, true);
	
	// odometer
	wp_enqueue_script('odometer', get_template_directory_uri() . '/assets/vendors/js/jquery.odometer.min.js', array('jquery'), false, true);
	
	// GSAP
	wp_enqueue_script('gsap', get_template_directory_uri() . '/assets/vendors/js/gsap.js', array('jquery'), false, true);
	
	// countdown
	wp_enqueue_script('countdown', get_template_directory_uri() . '/assets/vendors/js/jquery.countdown.min.js', array('jquery'), false, true);
	
	// particles
	wp_enqueue_script('particles', get_template_directory_uri() . '/assets/vendors/js/particles.js', array('jquery'), false, true);
	
	// lenis
	wp_enqueue_script('lenis', get_template_directory_uri() . '/assets/vendors/js/lenis.min.js', array('jquery'), false, true);
	
	// scrolltrigger
	wp_enqueue_script('scrolltrigger', get_template_directory_uri() . '/assets/vendors/js/scrolltrigger.js', array('jquery'), false, true);
	
	// splittext
	wp_enqueue_script('splittext', get_template_directory_uri() . '/assets/vendors/js/splittext.js', array('jquery'), false, true);
	
	// Chromax Theme
	wp_enqueue_script('chromax-theme', get_template_directory_uri() . '/assets/js/theme.min.js', array('jquery'), false, true);

	// Chromax custom
	wp_enqueue_script('chromax-custom-js', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), false, true);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'chromax_scripts' );


/**
 * Enqueue User Custom styles.
 */
 if( ! function_exists( 'chromax_user_custom_style' ) ):
    function chromax_user_custom_style() {

		$chromax_print_style = '';
		
			
		 /*=========================================
		 Chromax Page Title
		=========================================*/
		 $chromax_print_style   .=  chromax_customizer_value( 'chromax_breadcrumb_title_size', '.dt_pagetitle .dt_pagetitle_content .title>*, .dt_pagetitle .dt_pagetitle_bigtitle', array( 'font-size' ), array( 8, 8, 8 ), 'rem' );
		  $chromax_print_style   .=  chromax_customizer_value( 'chromax_breadcrumb_content_size', '.dt_pagetitle .dt_pagetitle_content .dt_pagetitle_breadcrumb li', array( 'font-size' ), array( 2, 2, 2 ), 'rem' );
		
		$chromax_breadcrumb_opacity_color 	= get_theme_mod('chromax_breadcrumb_opacity_color','#00022A');
			$chromax_print_style .=".dt_pagetitle .dt_pagetitle_bgimage::before {
						background-color: " .esc_attr($chromax_breadcrumb_opacity_color). ";
				}\n";
		
	
		 /*=========================================
		 Chromax Logo Size
		=========================================*/
		$chromax_print_style   .= chromax_customizer_value( 'hdr_logo_size', '.site--logo img', array( 'max-width' ), array( 150, 150, 150 ), 'px !important' );
		$chromax_print_style   .= chromax_customizer_value( 'hdr_site_title_size', '.site--logo .site-title', array( 'font-size' ), array( 55, 55, 55 ), 'px !important' );
		$chromax_print_style   .= chromax_customizer_value( 'hdr_site_desc_size', '.site--logo .site-description', array( 'font-size' ), array( 16, 16, 16 ), 'px !important' );
		
		/*=========================================
		Slider 
		=========================================*/
		$chromax_slider_overlay 	= get_theme_mod('chromax_slider_overlay','#000000');
		$chromax_slider_opacity	= get_theme_mod('chromax_slider_opacity','0.6');
		list($color1, $color2, $color3) = sscanf($chromax_slider_overlay, "#%02x%02x%02x");
				$chromax_print_style .=".dt_slider .dt_slider-wrapper {
					background-color: rgba($color1, $color2, $color3, $chromax_slider_opacity);
				}\n";	
		
		
		/*=========================================
		Chromax Theme Color
		=========================================*/
		 $chromax_predefine_color 	= get_theme_mod('chromax_predefine_color','#dd111e');
		 $chromax_enable_custom_color= get_theme_mod('chromax_enable_custom_color');
		 $chromax_primary_color 		= get_theme_mod('chromax_primary_color','#dd111e');
		 $chromax_secondary_color 	= get_theme_mod('chromax_secondary_color','#06416f');
		 list($pcolor1, $pcolor2, $pcolor3) = sscanf($chromax_predefine_color, "#%02x%02x%02x");
		 list($ccolor1, $ccolor2, $ccolor3) = sscanf($chromax_primary_color, "#%02x%02x%02x");
			if($chromax_enable_custom_color !== '1') {
				$chromax_print_style .=":root {
						--dt-main-rgb: $pcolor1, $pcolor2, $pcolor3;
					}\n";
			}	
			
			if($chromax_enable_custom_color == '1') {
				$chromax_print_style .=":root {
						--dt-main-rgb: $ccolor1, $ccolor2, $ccolor3;
						--dt-secondary-color: " .esc_attr($chromax_secondary_color). ";
					}\n";	
			}
			
		$chromax_site_container_width 			 = get_theme_mod('chromax_site_container_width','2304');
			if($chromax_site_container_width >=768 && $chromax_site_container_width <=2000){
				$chromax_print_style .=".dt-container,.dt_slider .dt_owl_carousel.owl-carousel .owl-nav,.dt_slider .dt_owl_carousel.owl-carousel .owl-dots {
						max-width: " .esc_attr($chromax_site_container_width). "px;
					}.header--eight .dt-container {
						max-width: calc(" .esc_attr($chromax_site_container_width). "px + 7.15rem);
					}\n";
			}
		
		$chromax_btn_border_radius 			 = get_theme_mod('chromax_btn_border_radius','10');
		$chromax_print_style .="button[type=submit], button, input[type='button'], input[type='reset'], input[type='submit'], .dt-btn, .button:not(.add_to_cart_button) {
						border-radius: " .esc_attr($chromax_btn_border_radius). "px;
					}\n";
					
		/**
		 *  Sidebar Width
		 */
		$chromax_sidebar_width = get_theme_mod('chromax_sidebar_width',33);
		if($chromax_sidebar_width !== '') { 
			$chromax_primary_width   = absint( 100 - $chromax_sidebar_width );
				$chromax_print_style .="	@media (min-width: 992px) {#dt-main {
					max-width:" .esc_attr($chromax_primary_width). "%;
					flex-basis:" .esc_attr($chromax_primary_width). "%;
				}\n";
				$chromax_print_style .="#dt-sidebar {
					max-width:" .esc_attr($chromax_sidebar_width). "%;
					flex-basis:" .esc_attr($chromax_sidebar_width). "%;
				}}\n";
        }
		$chromax_print_style   .= chromax_customizer_value( 'chromax_widget_ttl_size', '.dt_widget-area .widget .widget-title,.dt_widget-area .widget .wp-block-heading', array( 'font-size' ), array( 20, 20, 20 ), 'px' );
		
		/**
		 *  Typography Body
		 */
		 $chromax_body_font_family_option		 = get_theme_mod('chromax_body_font_family_option','');
		 $chromax_body_font_weight_option	 	 = get_theme_mod('chromax_body_font_weight_option','inherit');
		 $chromax_body_text_transform_option	 = get_theme_mod('chromax_body_text_transform_option','inherit');
		 $chromax_body_font_style_option	 	 = get_theme_mod('chromax_body_font_style_option','inherit');
		 $chromax_body_txt_decoration_option	 = get_theme_mod('chromax_body_txt_decoration_option','none');
		
		 $chromax_print_style   .= chromax_customizer_value( 'chromax_body_font_size_option', 'body', array( 'font-size' ), array( 16, 16, 16 ), 'px' );
		 $chromax_print_style   .= chromax_customizer_value( 'chromax_body_line_height_option', 'body', array( 'line-height' ), array( 1.6, 1.6, 1.6 ) );
		 $chromax_print_style   .= chromax_customizer_value( 'chromax_body_ltr_space_option', 'body', array( 'letter-spacing' ), array( 0, 0, 0 ), 'px' );
		 if($chromax_body_font_family_option !== '') { 
			if ( $chromax_body_font_family_option && ( strpos( $chromax_body_font_family_option, ',' ) != true ) ) {
				chromax_enqueue_google_font($chromax_body_font_family_option);
			}	
			 $chromax_print_style .=" body{ font-family: " .esc_attr($chromax_body_font_family_option). ";	}\n";
		 }
		 $chromax_print_style .=" body{ 
			font-weight: " .esc_attr($chromax_body_font_weight_option). ";
			text-transform: " .esc_attr($chromax_body_text_transform_option). ";
			font-style: " .esc_attr($chromax_body_font_style_option). ";
			text-decoration: " .esc_attr($chromax_body_txt_decoration_option). ";
		}\n";		 
		
		/**
		 *  Typography Heading
		 */
		 for ( $i = 1; $i <= 6; $i++ ) {
			 $chromax_heading_font_family_option	    = get_theme_mod('chromax_h' . $i . '_font_family_option','');	
			 $chromax_heading_font_weight_option	 	= get_theme_mod('chromax_h' . $i . '_font_weight_option','700');
			 $chromax_heading_text_transform_option 	= get_theme_mod('chromax_h' . $i . '_text_transform_option','inherit');
			 $chromax_heading_font_style_option	 	= get_theme_mod('chromax_h' . $i . '_font_style_option','inherit');
			 $chromax_heading_txt_decoration_option	= get_theme_mod('chromax_h' . $i . '_txt_decoration_option','inherit');
			 
			 $chromax_print_style   .= chromax_customizer_value( 'chromax_h' . $i . '_font_size_option', 'h' . $i .'', array( 'font-size' ), array( 36, 36, 36 ), 'px' );
			 $chromax_print_style   .= chromax_customizer_value( 'chromax_h' . $i . '_line_height_option', 'h' . $i . '', array( 'line-height' ), array( 1.2, 1.2, 1.2 ) );
			 $chromax_print_style   .= chromax_customizer_value( 'chromax_h' . $i . '_ltr_space_option', 'h' . $i . '', array( 'letter-spacing' ), array( 0, 0, 0 ), 'px' );
			  if($chromax_heading_font_family_option !== '') {
				  if ( $chromax_heading_font_family_option && ( strpos( $chromax_heading_font_family_option, ',' ) != true ) ) {
					chromax_enqueue_google_font($chromax_heading_font_family_option);
				  }
			  }	
			 $chromax_print_style .=" h" . $i . "{ 
				font-family: " .esc_attr($chromax_heading_font_family_option). ";
				font-weight: " .esc_attr($chromax_heading_font_weight_option). ";
				text-transform: " .esc_attr($chromax_heading_text_transform_option). ";
				font-style: " .esc_attr($chromax_heading_font_style_option). ";
				text-decoration: " .esc_attr($chromax_heading_txt_decoration_option). ";
			}\n";
		 }
		
		
		/*=========================================
		Footer 
		=========================================*/
		$chromax_footer_bg_color			= get_theme_mod('chromax_footer_bg_color','#222222');
		if(!empty($chromax_footer_bg_color)):
			 $chromax_print_style .=".dt_footer--one{ 
				    background-color: ".esc_attr($chromax_footer_bg_color).";
			}\n";
		endif;
        wp_add_inline_style( 'chromax-style', $chromax_print_style );
    }
endif;
add_action( 'wp_enqueue_scripts', 'chromax_user_custom_style' );


/**
 * Define Constants
 */
 
$chromax_theme = wp_get_theme();
define( 'CHROMAX_THEME_VERSION', $chromax_theme->get( 'Version' ) );

// Root path/URI.
define( 'CHROMAX_THEME_DIR', get_template_directory() );
define( 'CHROMAX_THEME_URI', get_template_directory_uri() );

// Root path/URI.
define( 'CHROMAX_THEME_INC_DIR', CHROMAX_THEME_DIR . '/inc');
define( 'CHROMAX_THEME_INC_URI', CHROMAX_THEME_URI . '/inc');


/**
 * Implement the Custom Header feature.
 */
require_once get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/hooks.php';

/**
 * Customizer additions.
 */
 require_once get_template_directory() . '/inc/customizer/chromax-customizer.php';
 require get_template_directory() . '/inc/customizer/controls/code/customizer-repeater/inc/customizer.php';
 require get_template_directory() . '/inc/customizer/customizer-repeater-default.php';
 
/**
 * Nav Walker for Bootstrap Dropdown Menu.
 */
require_once get_template_directory() . '/inc/class-wp-bootstrap-navwalker.php';

/**
 * Custom Post Type
 */
require( get_template_directory() . '/inc/custom-post-type/portfolio.php');
require( get_template_directory() . '/inc/custom-post-type/pricing.php');
require( get_template_directory() . '/inc/custom-post-type/career.php');

/**
 * Control Style
 */

require CHROMAX_THEME_INC_DIR . '/customizer/controls/code/control-function/style-functions.php';

/**
 * Load Theme Updator File.
 */
function chromax_theme_updater() {
	require( get_template_directory() . '/inc/licence-activation/theme-updater.php' );
}
add_action( 'after_setup_theme', 'chromax_theme_updater' );

/**
 * Called Required Plugin Features
 */
require( get_template_directory() . '/inc/required-plugin/index.php');

/**
 * Called Demo Import Features
 */
require( get_template_directory() . '/inc/demo-import/index.php');


/**
 * Translation
 */
require( get_template_directory() . '/inc/pll-functions.php');


/**
 * Import Options From Parent Theme
 *
 */
function chromax_parent_theme_options() {
	$chromax_mods = get_option( 'theme_mods_chromax' );
	if ( ! empty( $chromax_mods ) ) {
		foreach ( $chromax_mods as $chromax_mod_k => $chromax_mod_v ) {
			set_theme_mod( $chromax_mod_k, $chromax_mod_v );
		}
	}
}
add_action( 'after_switch_theme', 'chromax_parent_theme_options' );





/*removing default submit tag*/
remove_action('wpcf7_init', 'wpcf7_add_form_tag_submit');
/*adding action with function which handles our button markup*/
add_action('wpcf7_init', 'chromax_cf7_button');
/*adding out submit button tag*/
if (!function_exists('chromax_cf7_button')) {
	function chromax_cf7_button() {
		wpcf7_add_form_tag('submit', 'chromax_cf7_button_handler');
	}
}
/*out button markup inside handler*/
if (!function_exists('chromax_cf7_button_handler')) {
	function chromax_cf7_button_handler($tag) {
		$tag = new WPCF7_FormTag($tag);
		$class = wpcf7_form_controls_class($tag->type);
		$atts = array();
		//$atts['class'] = $tag->get_class_option($class);
		//$atts['class'] .= ' chromax-custom-btn';
		//$atts['id'] = $tag->get_id_option();
		//$atts['tabindex'] = $tag->get_option('tabindex', 'int', true);
		$value = isset($tag->values[0]) ? $tag->values[0] : '';
		if (empty($value)) {
			$value = esc_html__('Send', 'chromax-pro');
		}
		$atts['type'] = 'submit';
		$atts = wpcf7_format_atts($atts);
		$html = sprintf('<button class="dt-btn dt-btn-primary"><span class="dt-btn-text" data-text="%2$s">%2$s</span></button>', $atts, $value);
		return $html;
	}
}