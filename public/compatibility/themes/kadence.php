<?php
/**
 * The compatibility class for Kadence theme.
 *
 * @since 	   1.0.1
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Lite_Kadence_Compatibility extends WPMOZO_Wishlist_Lite_Compatibility {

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
	 * @return WPMOZO_Wishlist_Lite_Kadence_Compatibility - Main instance.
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
		$wishlist_button_position_loop 	= wpmozo_wishlist_lite()->get_single_option( 'wishlist_button_position_loop', 'after_thumbnail' );
		$wishlist_button_position_loop 	= apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );

		$styles = array();
		switch ( $wishlist_button_position_loop ) {
			case 'before_add_to_cart':
				$styles[] = '.wpmozo_wishlist_enabled.woocommerce ul.products.woo-archive-action-on-hover li.product:focus-within .product-action-wrap, .wpmozo_wishlist_enabled.woocommerce ul.products.woo-archive-action-on-hover li.product:hover .product-action-wrap { bottom: -2.8rem; }';
				$styles[] = '.wpmozo_wishlist_enabled.woocommerce ul.products.woo-archive-action-on-hover li.product:focus-within .entry-content-wrap, .wpmozo_wishlist_enabled.woocommerce ul.products.woo-archive-action-on-hover li.product:hover .entry-content-wrap { transform: translateY(-4em) }';
				break;

			case 'after_add_to_cart':
				$styles[] = '.wpmozo_wishlist_enabled.woocommerce ul.products.woo-archive-action-on-hover li.product:focus-within .product-action-wrap, .wpmozo_wishlist_enabled.woocommerce ul.products.woo-archive-action-on-hover li.product:hover .product-action-wrap { bottom: -2.8rem; }';
				$styles[] = '.wpmozo_wishlist_enabled.woocommerce ul.products.woo-archive-action-on-hover li.product:focus-within .entry-content-wrap, .wpmozo_wishlist_enabled.woocommerce ul.products.woo-archive-action-on-hover li.product:hover .entry-content-wrap { transform: translateY(-3em) }';
				break;

			default:
				break;
		}

		$this->add_compatibility_css( $styles );
	}

	/**
	 * Adds compatibility css
	 *
	 * @since 1.0.1
	 */
	public function add_compatibility_css($styles) {
		if ( ! empty( $styles ) ) {
			$styles = esc_html( implode( '', $styles ) );
			$handle = $this->wishlist_public->plugin_name . '-kadence-inline-styles';
			wp_register_style( $handle, false );
			wp_enqueue_style( $handle );
			wp_add_inline_style( $handle, $styles );
		}
	}
}
