<?php
/**
 * The compatibility class for Blocksy theme.
 *
 * @since 	   1.1.1
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Blocksy_Compatibility extends WPMOZO_Wishlist_Compatibility {


	/**
	 * Runs compatibility code
	 *
	 * @since 1.1.1
	 */
	public function run_compatibility() {
		$wishlist_button_position_loop = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_loop', 'after_thumbnail' );
		$wishlist_button_position_loop = apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );

		switch ( $wishlist_button_position_loop ) {
			case 'before_add_to_cart':
				remove_action( 'woocommerce_after_shop_loop_item', array( $this->wishlist_public, 'wishlist_button' ), 9, 3 );
				add_action( 'blocksy:woocommerce:product-card:actions:before', array( $this->wishlist_public, 'wishlist_button' ), 9, 3 );
				break;

			case 'after_add_to_cart':
				remove_action( 'woocommerce_after_shop_loop_item', array( $this->wishlist_public, 'wishlist_button' ), 11, 3 );
				add_action( 'blocksy:woocommerce:product-card:actions:after', array( $this->wishlist_public, 'wishlist_button' ), 11, 3 );
				break;

			default:
				break;
		}

		remove_action( 'template_redirect', array( $this->wishlist_public, 'product_wishlist_button_position' ) );
		add_action( 'template_redirect', array( $this, 'product_wishlist_button_position' ) );

		$styles = array();
		$styles[] = '.wp-theme-blocksy.woocommerce-page ul.products .wpmozo_wishlist_button_wrapper:not(:has(.wpmozo_wishlist_button_on_image)) {
			text-align: left;
	    }';
		$this->add_compatibility_css( $styles );
	}

	/**
	 * Runs compatibility code for product single page
	 *
	 * @since 1.1.1
	 */
	public function product_wishlist_button_position() {
		if ( ! is_product() ) {
        	return;
    	}

		global $product;

		if ( ! $product instanceof WC_Product ) {
        	$product = wc_get_product( get_the_ID() );  // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- WooCommerce's global, populated not defined.
    	}

    	if ( $product ) {
    		$wishlist_button_position_single = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_single', 'after_add_to_cart' );
			$wishlist_button_position_single = apply_filters( 'wpmozo_wishlist_button_position_single', $wishlist_button_position_single );

			switch ( $wishlist_button_position_single ) {
				case 'before_add_to_cart':
					if ( wpmozo_wishlist()->is_using_block_template( 'single-product' ) ) {
						add_filter( 'render_block_woocommerce/add-to-cart-form', array( $this->wishlist_public, 'wishlist_before_add_to_cart' ), 10, 3 );
					} else {
						add_action( 'blocksy:woocommerce:product-single:add_to_cart:before', array( $this->wishlist_public, 'product_wishlist_button' ), 10 );
					}
					break;

				case 'after_add_to_cart':
					if ( wpmozo_wishlist()->is_using_block_template( 'single-product' ) ) {
						add_filter( 'render_block_woocommerce/add-to-cart-form', array( $this->wishlist_public, 'wishlist_after_add_to_cart' ), 10, 3 );
					} else {
						add_action( 'blocksy:woocommerce:product-single:add_to_cart:after', array( $this->wishlist_public, 'product_wishlist_button' ), 10 );
					}
					break;

				default:
					break;
			}
    	}
	}

}
