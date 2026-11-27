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
	 * The theme's compatibility CSS, waiting for the stylesheet to be registered.
	 *
	 * @since 	2.1.0
	 * @access 	protected
	 * @var 	array
	 */
	protected $styles = array();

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
	 * Queue the theme's inline compatibility CSS.
	 *
	 * The theme files run on `wp`, before the frontend stylesheet is registered, so the
	 * CSS waits for wp_enqueue_scripts and is then attached to that stylesheet. It
	 * prints wherever the stylesheet does, and only there.
	 *
	 * @since    1.3.0
	 * @param 	 array 	$styles
	 */
	public function add_compatibility_css( $styles ) {
		if ( empty( $styles ) ) {
			return;
		}

		$this->styles = array_merge( $this->styles, $styles );
		add_action( 'wp_enqueue_scripts', array( $this, 'attach_compatibility_css' ), 20 );
	}

	/**
	 * Attach the queued compatibility CSS to the frontend stylesheet.
	 *
	 * @since    2.1.0
	 */
	public function attach_compatibility_css() {
		wp_add_inline_style( $this->wishlist_public->plugin_name . '-public', esc_html( implode( '', $this->styles ) ) );
	}
}
