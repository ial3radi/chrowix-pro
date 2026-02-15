<?php
/**
 * Chromax Customizer Class
 *
 * @package Chromax
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

 if ( ! class_exists( 'Chromax_Customizer' ) ) :

	class Chromax_Customizer {

		// Constructor customizer
		public function __construct() {
			add_action( 'customize_register',array( $this, 'chromax_customizer_register' ) );
			add_action( 'customize_register',array( $this, 'chromax_customizer_sainitization_selective_refresh' ) );
			add_action( 'customize_register',array( $this, 'chromax_customizer_control' ) );
			add_action( 'customize_preview_init',array( $this, 'chromax_customize_preview_js' ) );
			add_action( 'customize_controls_enqueue_scripts',array( $this, 'chromax_controls_scripts' ) );
			add_action( 'customize_controls_enqueue_scripts',array( $this, 'chromax_customizer_navigation_script' ) );
			add_action( 'after_setup_theme',array( $this, 'chromax_customizer_settings' ) );
		}
		
		/**
		 * Add postMessage support for site title and description for the Theme Customizer.
		 *
		 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
		 */
		public function chromax_customizer_register( $wp_customize ) {
			
			$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
			$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
			$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';
			$wp_customize->get_setting( 'background_color' )->transport = 'postMessage';
			$wp_customize->get_setting('custom_logo')->transport = 'refresh';
		}
		
		// Register custom controls
		public function chromax_customizer_control( $wp_customize ) {
			
			$chromax_control_dir =  CHROMAX_THEME_INC_DIR . '/customizer/controls';
			
			// Load custom control classes.
			$wp_customize->register_control_type( 'Chromax_Control_Sortable' );
			$wp_customize->register_control_type( 'Chromax_Customizer_Range_Control' );
			require $chromax_control_dir . '/code/chromax-customize-base-control.php';
			require $chromax_control_dir . '/code/chromax-slider-control.php';
			require $chromax_control_dir . '/code/chromax-control-sortable.php';
			require $chromax_control_dir . '/code/chromax-radio-image.php';
			require $chromax_control_dir . '/code/font-selector/functions.php';
			require $chromax_control_dir . '/code/chromax-icon-picker-control.php';
			require $chromax_control_dir . '/code/chromax-category-dropdown-control.php';
			require $chromax_control_dir . '/code/chromax-pricing-category-control.php';
			require $chromax_control_dir . '/code/chromax-portfolio-category-control.php';
			require $chromax_control_dir . '/code/chromax-product-category-control.php';
			require $chromax_control_dir . '/code/chromax-job-category-control.php';
			require $chromax_control_dir . '/code/editor/class/class-chromax-page-editor.php';
			require $chromax_control_dir . '/code/chromax-predefine-color.php';
			require $chromax_control_dir . '/code/chromax-predefine-pattern.php';

		}
		
		
		// Customizer Controls
		public function chromax_controls_scripts() {
				$js_prefix  = '.js';
				$css_prefix = '.css';
				
			// Customizer Core.
			wp_enqueue_script( 'chromax-customizer-controls-toggle-js', CHROMAX_THEME_INC_URI . '/customizer/controls/js/chromax-toggle-control' . $js_prefix, array(), CHROMAX_THEME_VERSION, true );

			// Customizer Controls.
			wp_enqueue_script( 'chromax-customizer-controls-js', CHROMAX_THEME_INC_URI . '/customizer/controls/js/chromax-customizer-control' . $js_prefix, array( 'chromax-customizer-controls-toggle-js' ), CHROMAX_THEME_VERSION, true );
		}
		
		// selective refresh.
		public function chromax_customizer_sainitization_selective_refresh() {

			require CHROMAX_THEME_INC_DIR . '/customizer/sanitization.php';
			// Selective Refresh
			// require CHROMAX_THEME_INC_DIR . '/customizer/chromax-selective-partial.php';
			// require CHROMAX_THEME_INC_DIR . '/customizer/chromax-selective-refresh.php';

		}

		// Theme Customizer preview reload changes asynchronously.
		public function chromax_customize_preview_js() {
			wp_enqueue_script( 'chromax-customizer', CHROMAX_THEME_INC_URI . '/customizer/assets/js/customizer-preview.js', array( 'customize-preview' ), CHROMAX_THEME_VERSION, true );
		}
		
		public function chromax_customizer_navigation_script() {
			 wp_enqueue_script( 'chromax-customizer-section', CHROMAX_THEME_INC_URI .'/customizer/assets/js/customizer-section.js', array("jquery"),'', true  );	
		}
		

		// Include customizer settings.
			
		public function chromax_customizer_settings() {
			$chromax_customize_dir =  CHROMAX_THEME_INC_DIR . '/customizer/customizer-settings';
			require $chromax_customize_dir . '/chromax-header-section.php';
			require $chromax_customize_dir . '/chromax-footer-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-slider-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-information-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-about-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-service-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-portfolio-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-marquee-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-sponsor-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-why-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-testimonial-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-achivement-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-work-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-offer-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-offer2-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-gallery-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-faq-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-pricing-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-cta-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-product-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-blog-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-about2-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-marquee2-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-timeline-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-team-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-contact-form-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-location-section.php';
			require $chromax_customize_dir . '/frontpage/chromax-map-section.php';
			require $chromax_customize_dir . '/chromax-frontpage-layout.php';
			require $chromax_customize_dir . '/chromax-theme-options.php';
			require $chromax_customize_dir . '/chromax-prebuilt-page.php';
			require $chromax_customize_dir . '/chromax-color-scheme.php';
			require $chromax_customize_dir . '/chromax-typography.php';
			require CHROMAX_THEME_INC_DIR . '/customizer/chromax-selective-partial.php';
			require CHROMAX_THEME_INC_DIR . '/customizer/chromax-selective-refresh.php';
		}

	}
endif;
new Chromax_Customizer();