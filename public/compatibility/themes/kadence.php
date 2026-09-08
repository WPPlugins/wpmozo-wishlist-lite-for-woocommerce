<?php
/**
 * The compatibility class for Kadence theme.
 *
 * @since 	   1.1.1
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Kadence_Compatibility extends WPMOZO_Wishlist_Compatibility {

	protected $inline_style_suffix = '-kadence-inline-styles';


	/**
	 * Runs compatibility code
	 *
	 * @since 1.1.1
	 */
	public function run_compatibility() {
		$wishlist_button_position_loop 	= wpmozo_wishlist()->get_single_option( 'wishlist_button_position_loop', 'after_thumbnail' );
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

}
