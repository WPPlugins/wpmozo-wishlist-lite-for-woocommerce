<?php
/**
 * The compatibility class for Hestia theme.
 *
 * @since 	   1.1.1
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Hestia_Compatibility extends WPMOZO_Wishlist_Compatibility {


	/**
	 * Runs compatibility code
	 *
	 * @since 1.1.1
	 */
	public function run_compatibility() {
		$wishlist_button_position_loop 			= wpmozo_wishlist()->get_single_option( 'wishlist_button_position_loop', 'after_thumbnail' );
		$wishlist_button_position_loop 			= apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );
		$wishlist_button_image_position_loop 	= wpmozo_wishlist()->get_single_option( 'wishlist_button_position_on_image_loop', 'top_right' );

		$styles = array();
		switch ( $wishlist_button_position_loop ) {
			case 'after_thumbnail':
				if ( 'top_left' === $wishlist_button_image_position_loop ) {
					$styles[] = '.wp-theme-hestia.woocommerce-page .product .wpmozo_wishlist_button_wrapper:has(.wpmozo_wishlist_button_on_image), .wp-theme-hestia.wpmozo_wishlist_enabled .wpmozo_wishlist_button_wrapper:has(.wpmozo_wishlist_button_on_image) {
							        left: 40px;
							    }';
				}
				if ( 'top_right' === $wishlist_button_image_position_loop ) {
					$styles[] = '.wp-theme-hestia.woocommerce-page .product .wpmozo_wishlist_button_wrapper:has(.wpmozo_wishlist_button_on_image), 
							    .wp-theme-hestia.wpmozo_wishlist_enabled .wpmozo_wishlist_button_wrapper:has(.wpmozo_wishlist_button_on_image) {
							        right: 40px;
							    }';
				}
				break;
			default:
				break;
		}

		$this->add_compatibility_css( $styles );
	}

}
