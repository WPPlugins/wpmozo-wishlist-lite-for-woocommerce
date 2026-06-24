<?php
/**
 * The compatibility class for OceanWP theme.
 *
 * @since 	   1.0.1
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Lite_OceanWP_Compatibility extends WPMOZO_Wishlist_Lite_Compatibility {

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
	 * @return WPMOZO_Wishlist_Lite_OceanWP_Compatibility - Main instance.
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

		switch ( $wishlist_button_position_loop ) {
			case 'before_add_to_cart':
				remove_action( 'woocommerce_after_shop_loop_item', array( $this->wishlist_public, 'wishlist_button' ), 9, 3 );
				add_action( 'ocean_before_archive_product_add_to_cart_inner', array( $this->wishlist_public, 'wishlist_button' ), 9, 3 );
				break;

			case 'after_add_to_cart':
				remove_action( 'woocommerce_after_shop_loop_item', array( $this->wishlist_public, 'wishlist_button' ), 11, 3 );
				add_action( 'ocean_after_archive_product_add_to_cart_inner', array( $this->wishlist_public, 'wishlist_button' ), 11, 3 );
				break;

			default:
				break;
		}

		remove_action( 'template_redirect', array( $this->wishlist_public, 'product_wishlist_button_position' ) );
		remove_action( 'wp', array( $this->wishlist_public, 'ajax_product_wishlist_button_position' ) );
		add_action( 'template_redirect', array( $this, 'product_wishlist_button_position' ) );
		$this->ajax_product_wishlist_button_position();
	}

	/**
	 * Displays add to wishlist button on product page loaded via ajax
	 * 
	 * @since    1.0.0
	 */
	public function ajax_product_wishlist_button_position() {
		if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
			$this->product_wishlist_button_position();
		}
	}

	/**
	 * Runs compatibility code for product single page
	 *
	 * @since 1.0.1
	 */
	public function product_wishlist_button_position() {
		if ( ! is_product() ) {
        	return;
    	}

		global $product;

		if ( ! $product instanceof WC_Product ) {
        	$product = wc_get_product( get_the_ID() );
    	}

    	if ( $product ) {
    		$wishlist_button_position_single = wpmozo_wishlist_lite()->get_single_option( 'wishlist_button_position_single', 'after_add_to_cart' );
			$wishlist_button_position_single = apply_filters( 'wpmozo_wishlist_button_position_single', $wishlist_button_position_single );

			switch ( $wishlist_button_position_single ) {
				case 'before_add_to_cart':
					if ( $product->is_in_stock() ) {
						add_action( 'woocommerce_before_add_to_cart_button', array( $this->wishlist_public, 'product_wishlist_button' ), 10 );
					} else {
						if ( wpmozo_wishlist_lite()->is_using_block_template( 'single-product' ) ) {
							add_filter( 'render_block_woocommerce/add-to-cart-form', array( $this->wishlist_public, 'wishlist_before_add_to_cart' ), 10, 3 );
						} else {
							add_action( 'ocean_before_single_product_quantity-button', array( $this->wishlist_public, 'product_wishlist_button' ), 29 );
						}
					}
					break;

				case 'after_add_to_cart':
					if ( $product->is_in_stock() ) {
						add_action( 'woocommerce_after_add_to_cart_button', array( $this->wishlist_public, 'product_wishlist_button' ), 10 );
					} else {
						if ( wpmozo_wishlist_lite()->is_using_block_template( 'single-product' ) ) {
							add_filter( 'render_block_woocommerce/add-to-cart-form', array( $this->wishlist_public, 'wishlist_after_add_to_cart' ), 10, 3 );
						} else {
							add_action( 'ocean_after_single_product_quantity-button', array( $this->wishlist_public, 'product_wishlist_button' ), 30 );
						}
					}
					break;

				default:
					break;
			}
    	}
	}
}
