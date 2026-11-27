<?php
/**
 * Move to Wishlist on the Cart block.
 *
 * The Cart block draws its rows in the browser from Store API data, so the hooks
 * the classic cart button rides on (woocommerce_cart_item_remove_link,
 * woocommerce_after_cart_item_name) never run for it, and the block has no slot an
 * extension can render into per row. Instead each cart item carries the button's
 * markup in its Store API extension data, and cart-block.js puts it in the row.
 *
 * @since      2.1.0
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Cart_Block {

	/**
	 * Key of our data under each cart item's `extensions` in the Store API.
	 *
	 * @since    2.1.0
	 */
	const STORE_API_NAMESPACE = 'wpmozo-wishlist';

	/**
	 * The public instance (Pro's subclass when Pro is active), whose wishlist_button()
	 * draws the button.
	 *
	 * @since    2.1.0
	 * @access   private
	 * @var      object
	 */
	private $public;

	/**
	 * @since    2.1.0
	 * @param    object    $public_instance    The resolved public instance.
	 */
	public function __construct( $public_instance ) {
		$this->public = $public_instance;
	}

	/**
	 * Add the button to every cart item the Store API returns, and let the Cart
	 * block ask for the cart back once a line has been moved.
	 *
	 * @since    2.1.0
	 * @access   public
	 */
	public function register_store_api() {
		if ( ! function_exists( 'woocommerce_store_api_register_endpoint_data' ) || ! function_exists( 'woocommerce_store_api_register_update_callback' ) ) {
			return;
		}

		woocommerce_store_api_register_endpoint_data(
			array(
				'endpoint'        => \Automattic\WooCommerce\StoreApi\Schemas\V1\CartItemSchema::IDENTIFIER,
				'namespace'       => self::STORE_API_NAMESPACE,
				'data_callback'   => array( $this, 'cart_item_data' ),
				'schema_callback' => array( $this, 'cart_item_schema' ),
				'schema_type'     => ARRAY_A,
			)
		);

		// The wishlist request has already taken the line out of the cart by the
		// time cart-block.js calls extensionCartUpdate(); the call is only for the
		// cart it returns, which the block takes in without redrawing from scratch.
		woocommerce_store_api_register_update_callback(
			array(
				'namespace' => self::STORE_API_NAMESPACE,
				'callback'  => '__return_null',
			)
		);
	}

	/**
	 * The button for one cart item, and where it goes.
	 *
	 * @since    2.1.0
	 * @access   public
	 * @param    array    $cart_item    The cart item.
	 * @return   array
	 */
	public function cart_item_data( $cart_item ) {
		$position = $this->public->cart_button_position();
		$data     = array(
			'position' => $position,
			'button'   => '',
		);

		if ( ! in_array( $position, array( 'after_remove', 'after_name' ), true ) || empty( $cart_item['product_id'] ) ) {
			return $data;
		}

		$variation_id = isset( $cart_item['variation_id'] ) ? absint( $cart_item['variation_id'] ) : 0;

		// A Store API request is not the cart page, but this is the cart page's button:
		// its text, class and type all hang off is_cart(), in the core and in Pro's
		// override alike. Pro's wishlist_button() also takes the variation; the core's
		// has no such parameter and ignores it.
		add_filter( 'woocommerce_is_cart', array( $this, 'in_cart' ) );
		$data['button'] = (string) $this->public->wishlist_button( true, absint( $cart_item['product_id'] ), false, $variation_id );
		remove_filter( 'woocommerce_is_cart', array( $this, 'in_cart' ) );

		return $data;
	}

	/**
	 * Store API schema for cart_item_data().
	 *
	 * @since    2.1.0
	 * @access   public
	 * @return   array
	 */
	public function cart_item_schema() {
		return array(
			'position' => array(
				'description' => __( 'Where the Move to Wishlist button goes in the cart row.', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'type'        => 'string',
				'context'     => array( 'view', 'edit' ),
				'readonly'    => true,
			),
			'button'   => array(
				'description' => __( 'Markup of the Move to Wishlist button, empty when it is not shown.', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'type'        => 'string',
				'context'     => array( 'view', 'edit' ),
				'readonly'    => true,
			),
		);
	}

	/**
	 * woocommerce_is_cart callback while a cart item's button is drawn.
	 *
	 * @since    2.1.0
	 * @access   public
	 * @return   bool
	 */
	public function in_cart() {
		return true;
	}

	/**
	 * Load the script that places the buttons, only on pages showing the Cart block.
	 *
	 * @since    2.1.0
	 * @access   public
	 * @param    string    $block_content    The Cart block's markup, returned untouched.
	 * @return   string
	 */
	public function enqueue_assets( $block_content ) {
		if ( 'none' === $this->public->cart_button_position() ) {
			return $block_content;
		}

		// The dependency below would bring the public script, but not frontend.css,
		// which styles the notice a click shows. Matters for a Cart block placed
		// somewhere other than the cart page.
		$this->public->enqueue_frontend_assets();

		$handle = WPMOZO_WISHLIST_SLUG . '-cart-block';
		$js     = WPMOZO_WISHLIST_PATH . 'public/assets/js/cart-block.min.js';
		$css    = WPMOZO_WISHLIST_PATH . 'public/assets/css/cart-block.min.css';

		// The public script handles the click, for the core and for Pro alike (Pro
		// enqueues its own build under the same handle).
		wp_enqueue_script(
			$handle,
			WPMOZO_WISHLIST_URL . 'public/assets/js/cart-block.min.js',
			array( 'jquery', 'wp-data', 'wp-hooks', 'wc-blocks-data-store', 'wc-blocks-checkout', WPMOZO_WISHLIST_SLUG . '-public' ),
			file_exists( $js ) ? filemtime( $js ) : WPMOZO_WISHLIST_VERSION,
			true
		);

		// Its own stylesheet rather than rules in frontend.css: Pro swaps that file
		// out for its own.
		wp_enqueue_style(
			$handle,
			WPMOZO_WISHLIST_URL . 'public/assets/css/cart-block.min.css',
			array(),
			file_exists( $css ) ? filemtime( $css ) : WPMOZO_WISHLIST_VERSION
		);

		return $block_content;
	}
}
