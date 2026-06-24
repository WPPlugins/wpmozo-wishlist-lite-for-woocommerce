<?php
/**
 * The compatibility class for Hestia theme.
 *
 * @since 	   1.0.1
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Lite_Hestia_Compatibility extends WPMOZO_Wishlist_Lite_Compatibility {

	/**
	 * The single instance of the class.
	 *
	 * @since 	1.0.1
	 * @access 	protected
	 * @var 	object		$_instance		Main instance of the class.
	 */
	private static $_instance = null;

	/**
	 * Theme Compatibility Class Instance.
	 *
	 * Ensures only one instance of Compatibility is loaded or can be loaded.
	 *
	 * @since 1.0.1
	 * @static
	 * @return WPMOZO_Wishlist_Lite_Hestia_Compatibility - Main instance.
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Runs compatibility code
	 *
	 * @since 1.0.1
	 */
	public function run_compatibility() {
		$wishlist_button_position_loop 			= wpmozo_wishlist_lite()->get_single_option( 'wishlist_button_position_loop', 'after_thumbnail' );
		$wishlist_button_position_loop 			= apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );
		$wishlist_button_image_position_loop 	= wpmozo_wishlist_lite()->get_single_option( 'wishlist_button_position_on_image_loop', 'top_right' );

		$styles = array();
		switch ( $wishlist_button_position_loop ) {
			case 'after_thumbnail':
				if ( 'top_left' === $wishlist_button_image_position_loop ) {
					$styles[] = '.wp-theme-hestia.woocommerce-page .product .wpmozo_wishlist_button_on_image,
							    .wp-theme-hestia.wpmozo_wishlist_enabled .wpmozo_wishlist_button_on_image {
							        top: 25px;
							        left: 30px;
							    }';
				}
				if ( 'top_right' === $wishlist_button_image_position_loop ) {
					$styles[] = '.wp-theme-hestia.woocommerce-page .product .wpmozo_wishlist_button_on_image,
							    .wp-theme-hestia.wpmozo_wishlist_enabled .wpmozo_wishlist_button_on_image {
							        top: 25px;
							        right: 30px;
							    }';
				}
				break;
			default:
				break;
		}

		$this->add_compatibility_css( $styles );
	}

	/**
	 * Prints compatibility css
	 *
	 * @since 1.0.1
	 */
	public function add_compatibility_css($styles) {
		if ( ! empty( $styles ) ) {
			$styles = esc_html( implode( '', $styles ) );
			$handle = $this->wishlist_public->plugin_name . '-woostify-inline-styles';
			wp_register_style( $handle, false );
			wp_enqueue_style( $handle );
			wp_add_inline_style( $handle, $styles );
		}
	}
}
