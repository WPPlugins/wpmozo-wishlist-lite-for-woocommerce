<?php
/**
 * The compatibility class of the plugin.
 *
 * @since 	   1.0.1
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Compatibility {

	/**
	 * Current theme.
	 *
	 * @since 	1.0.1
	 * @access 	public
	 * @var 	string		$theme			Current theme slug
	 */
	public $theme = null;

	/**
	 * Wishlist Public class
	 *
	 * @since 	1.0.1
	 * @access 	public
	 * @var 	Object		$wishlist_public 	Public class object
	 */
	public $wishlist_public;

	/**
	 * Handle suffix for the theme's inline compatibility styles.
	 *
	 * Themes override this to name their own handle; the default is the shared
	 * woostify handle the earliest theme files were copied from.
	 *
	 * @since 	1.3.0
	 * @access 	protected
	 * @var 	string
	 */
	protected $inline_style_suffix = '-woostify-inline-styles';

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.1
	 */
	public function __construct( $wpmozo_wishlist_public ) {
		$this->wishlist_public = $wpmozo_wishlist_public;
	}

	/**
	 * Loads compatibility files
	 *
	 * @since    1.0.1
	 */
	public function load_compatibility_files() {
		$this->load_theme_compatibility_files();
	}

	/**
	 * Loads theme compatibility files
	 *
	 * @since    1.0.1
	 */
	public function load_theme_compatibility_files() {
		$theme_obj 	= wp_get_theme();
		$theme 		= strtolower( $theme_obj->template );
		$file 		= plugin_dir_path( __FILE__ ) . "themes/{$theme}.php";

		if ( file_exists( $file ) ) {
			include_once $file;
			$theme_class_name = ucwords( str_replace( array( ' ', '-' ), '_', $theme ) );
			$theme_class      = "WPMOZO_Wishlist_{$theme_class_name}_Compatibility";

			if ( class_exists( $theme_class ) ) {
			    $theme_instance = new $theme_class( $this->wishlist_public );
			    $theme_instance->run_compatibility();
			}
		}
	}

	/**
	 * Register and print the theme's inline compatibility CSS.
	 *
	 * @since    1.3.0
	 * @param 	 array 	$styles
	 */
	public function add_compatibility_css( $styles ) {
		if ( ! empty( $styles ) ) {
			$styles = esc_html( implode( '', $styles ) );
			$handle = $this->wishlist_public->plugin_name . $this->inline_style_suffix;
			wp_register_style( $handle, false, array(), $this->wishlist_public->plugin_version );
			wp_enqueue_style( $handle );
			wp_add_inline_style( $handle, $styles );
		}
	}
}
