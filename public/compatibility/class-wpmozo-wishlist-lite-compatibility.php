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

class WPMOZO_Wishlist_Lite_Compatibility {

	/**
	 * The single instance of the class.
	 *
	 * @since 	1.0.1
	 * @access 	private
	 * @var 	object		$_instance		Main instance of the class.
	 */
	private static $_instance = null;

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
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.1
	 */
	public function __construct( $wpmozo_wishlist_public ) {
		$this->wishlist_public = $wpmozo_wishlist_public;
	}

	/**
	 * Compatibility Class Instance.
	 *
	 * Ensures only one instance of Compatibility is loaded or can be loaded.
	 *
	 * @since 1.0.1
	 * @static
	 * @return WPMOZO_Wishlist_Lite_Compatibility - Main instance.
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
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
			$theme_class      = "WPMOZO_Wishlist_Lite_{$theme_class_name}_Compatibility";

			if ( class_exists( $theme_class ) ) {
			    $theme_instance = new $theme_class( $this->wishlist_public );
			    $theme_instance->run_compatibility();
			}
		}
	}
}