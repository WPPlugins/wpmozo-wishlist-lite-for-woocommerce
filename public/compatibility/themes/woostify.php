<?php
/**
 * The compatibility class for Woostify theme.
 *
 * @since 	   1.1.1
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Woostify_Compatibility extends WPMOZO_Wishlist_Compatibility {


	/**
	 * Runs compatibility code
	 *
	 * @since 1.1.1
	 */
	public function run_compatibility() {
		$wishlist_button_position_loop 	= wpmozo_wishlist()->get_single_option( 'wishlist_button_position_loop', 'after_thumbnail' );
		$wishlist_button_position_loop 	= apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );

		$styles = array();
		$styles[] = '.wpmozo_wishlist_enabled .wpmozo_wishlisted_product a.add_to_cart_button .woostify-svg-icon,.wpmozo_wishlist_enabled .wpmozo_wishlisted_product a.product_type_grouped .woostify-svg-icon { display: none; }';
		switch ( $wishlist_button_position_loop ) {
			case 'before_add_to_cart':
				$styles[] = '@media screen and (min-width: 992px) {
							    .wpmozo_wishlist_enabled .product-loop-meta:not(.no-transform) {
							        height: 65px;
							    }
							    .wpmozo_wishlist_enabled .products .product:hover .product-loop-meta:not(.no-transform) .animated-meta {
							    	transform: translateY(-30px);
							    }
							}';
				break;

			case 'after_add_to_cart':
				$styles[] = '@media screen and (min-width: 992px) {
							    .wpmozo_wishlist_enabled .product-loop-meta:not(.no-transform) {
							        height: 65px;
							    }
							    .wpmozo_wishlist_enabled .products .product .product-loop-meta:not(.no-transform) .animated-meta {
							    	display: flex;
    								flex-direction: column;
							    }
							    .wpmozo_wishlist_enabled .products .product:hover .product-loop-meta:not(.no-transform) .animated-meta {
							    	transform: translateY(-30px);
							    }
							    .wpmozo_wishlist_enabled .products .product .product-loop-meta:not(.no-transform) .price {
							    	order: -2;
							    }
							    .wpmozo_wishlist_enabled .products .product .product-loop-meta:not(.no-transform) .wpmozo_wishlist_button_wrapper {
							    	order: -1;
							    }
							    .wpmozo_wishlist_enabled .products .product:hover .product-loop-meta:not(.no-transform) .wpmozo_wishlist_button_wrapper {
							    	order: 0;
							    }
							}';
				break;

			default:
				break;
		}

		$this->add_compatibility_css( $styles );
	}

}
