<?php
/**
 * The public-facing functionality of the plugin.
 *
 * @since 	   1.0.0
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Lite_Public {

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @var      string    $plugin_name    		The string used to uniquely identify this plugin.
	 */
	public $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_version    	The current version of the plugin.
	 */
	private $plugin_version;

	/**
	 * Plugin option name.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_option    	The plugin option name where all the settings are stored.
	 */
	private $plugin_option;

	/**
	 * The cookie name of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    	$cookie_name		The cookie name for storing used id.
	 */
	private $cookie_name;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string    $plugin_name       	The name of the plugin.
	 * @param    string    $version    			The version of this plugin.
	 */
	public function __construct( $wpmozo_wishlist ) {
		$this->plugin_name 			= $wpmozo_wishlist->get_plugin_name();
		$this->plugin_version 		= $wpmozo_wishlist->get_plugin_version();
		$this->plugin_option 		= $wpmozo_wishlist->get_plugin_option();
		$this->cookie_name 			= $wpmozo_wishlist->get_cookie_name();
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		wp_enqueue_style( $this->plugin_name . '-public', plugin_dir_url( __FILE__ ) . 'assets/css/frontend.min.css', array(), $this->plugin_version, 'all' );
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		$nonce 			= wp_create_nonce( $this->plugin_name . '-frontend-nonce' );
		$wishlist_id 	= wpmozo_wishlist_lite()->get( 'default_wishlist' );

		wp_register_script( 'twbsPagination', plugin_dir_url( __FILE__ ) . 'assets/js/twbsPagination.min.js', array(), '1.4.2', true );
		wp_enqueue_script( $this->plugin_name . '-public', plugin_dir_url( __FILE__ ) . 'assets/js/frontend.min.js', array( 'jquery', 'twbsPagination' ), $this->plugin_version, false );
		$current_url = get_permalink();
		wp_localize_script( $this->plugin_name . '-public', 'wpmozo_wishlist_lite_frontend', array( 'default_wishlist' => absint( $wishlist_id ), 'ajaxurl' => admin_url( 'admin-ajax.php' ), 'ajax_nonce' => $nonce, 'current_url' => $current_url ) );
	}

	/**
	 * Add inline styles for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function add_inline_styles() {
		$styles 		= array();
		$plugin_option 	= get_option( sanitize_text_field( $this->plugin_option ) );
		if ( is_array( $plugin_option ) && ! empty( $plugin_option ) && ! is_admin() ) {
			$normal_options = array(
				'add_to_wishlist_background_color',
				'add_to_wishlist_border_color',
				'add_to_wishlist_text_color',
				'added_to_wishlist_background_color',
				'added_to_wishlist_border_color',
				'added_to_wishlist_text_color',
				'wishlist_notification_background_color',
				'wishlist_notification_text_color',
			);
			$hover_options = array(
				'add_to_wishlist_background_color_hover',
				'add_to_wishlist_border_color_hover',
				'add_to_wishlist_text_color_hover',
				'added_to_wishlist_background_color_hover',
				'added_to_wishlist_border_color_hover',
				'added_to_wishlist_text_color_hover',
			);
			
			foreach ( $normal_options as $normal_option ) {
				if ( isset( $plugin_option[ $normal_option ] ) && '' !== $plugin_option[ $normal_option ] ) {
					${$normal_option} = esc_attr( $plugin_option[ $normal_option ] );	
				}
			}

			foreach ( $hover_options as $hover_option ) {
				if ( isset( $plugin_option[ $hover_option ] ) && '' !== $plugin_option[ $hover_option ] ) {
					${$hover_option} = esc_attr( $plugin_option[ $hover_option ] );	
				}
			}

			if ( isset( $add_to_wishlist_background_color ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button {
					background-color: ' . $add_to_wishlist_background_color . ' !important;
					padding: 5px !important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $add_to_wishlist_background_color_hover ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button:hover,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button:hover,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button:hover,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button:hover,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button:hover,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button:hover {
					background-color: ' . $add_to_wishlist_background_color_hover . ' !important;
					padding: 5px !important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $add_to_wishlist_border_color ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button {
					border: 1px solid ' . $add_to_wishlist_border_color . ' !important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $add_to_wishlist_border_color_hover ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button:hover,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button:hover,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button:hover,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button:hover,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button:hover,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button:hover {
					border: 1px solid ' . $add_to_wishlist_border_color_hover . ' !important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $add_to_wishlist_text_color ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button {
					color: ' . $add_to_wishlist_text_color . '!important;
				}';
				array_push( $styles, $style );

				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button svg,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button svg,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button svg,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button svg,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button svg,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button svg {
					fill: ' . $add_to_wishlist_text_color . '!important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $add_to_wishlist_text_color_hover ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button:hover,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button:hover,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button:hover,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button:hover,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button:hover,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button:hover {
					color: ' . $add_to_wishlist_text_color_hover . '!important;
				}';
				array_push( $styles, $style );

				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button:hover svg,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button:hover svg,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button:hover svg,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button:hover svg,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button:hover svg,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button:hover svg {
					fill: ' . $add_to_wishlist_text_color_hover . '!important;
				}';
				array_push( $styles, $style );
			}


			if ( isset( $added_to_wishlist_background_color ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button.wpmozo_wishlisted,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button.wpmozo_wishlisted,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted {
					background-color: ' . $added_to_wishlist_background_color . '!important;
					padding: 5px !important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $added_to_wishlist_background_color_hover ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted:hover,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted:hover {
					background-color: ' . $added_to_wishlist_background_color_hover . '!important;
					padding: 5px !important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $added_to_wishlist_border_color ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button.wpmozo_wishlisted,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button.wpmozo_wishlisted,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted {
					border: 1px solid ' . $added_to_wishlist_border_color . ' !important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $added_to_wishlist_border_color_hover ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted:hover,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted:hover {
					border: 1px solid ' . $added_to_wishlist_border_color_hover . ' !important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $added_to_wishlist_text_color ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button.wpmozo_wishlisted,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button.wpmozo_wishlisted,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted {
					color: ' . $added_to_wishlist_text_color . '!important;
				}';
				array_push( $styles, $style );

				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button.wpmozo_wishlisted svg,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button.wpmozo_wishlisted svg,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted svg,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button.wpmozo_wishlisted svg,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button.wpmozo_wishlisted svg,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted svg {
					fill: ' . $added_to_wishlist_text_color . '!important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $added_to_wishlist_text_color_hover ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted:hover,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted:hover {
					color: ' . $added_to_wishlist_text_color_hover . '!important;
				}';
				array_push( $styles, $style );

				$style = '.wpmozo_wishlist_enabled .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover svg,
				.wpmozo_wishlist_enabled #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover svg,
				.wpmozo_wishlist_enabled .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted:hover svg,
				.woocommerce-page .product .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover svg,
				.woocommerce-page #wpmozo_multiple_wishlist_modal .wpmozo_add_to_wishlist_button.wpmozo_wishlisted:hover svg,
				.woocommerce-page .product .wpmozo_add_to_multiple_wishlist_button.wpmozo_wishlisted:hover svg {
					fill: ' . $added_to_wishlist_text_color_hover . '!important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $wishlist_notification_background_color ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_wishlist_notification,
				.woocommerce-page .wpmozo_wishlist_notification {
					background-color: ' . $wishlist_notification_background_color . ' !important;
				}';
				array_push( $styles, $style );
			}

			if ( isset( $wishlist_notification_text_color ) ) {
				$style = '.wpmozo_wishlist_enabled .wpmozo_wishlist_notification span,
				.woocommerce-page .wpmozo_wishlist_notification span {
					color: ' . $wishlist_notification_text_color . ' !important;
				}';
				array_push( $styles, $style );
			}
		}

		$wishlist_button_position_loop = wpmozo_wishlist_lite()->get_single_option( 'wishlist_button_position_loop', 'after_thumbnail' );
		$wishlist_button_position_loop = apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );

		if ( 'after_thumbnail' === $wishlist_button_position_loop ) {
			$wishlist_button_image_position_loop = wpmozo_wishlist_lite()->get_single_option( 'wishlist_button_position_on_image_loop', 'top_right' );
			if ( 'top_left' === $wishlist_button_image_position_loop ) {
				$style = '.woocommerce-page .product .wpmozo_wishlist_button_on_image, .wpmozo_wishlist_enabled .wpmozo_wishlist_button_on_image {
					right: unset !important;
					left: 10px;
				}
				.wpmozo_multiple_wishlist_enabled .wpmozo_dropdown.wpmozo_multiple_wishlist_dropdown {
					left: 10px;
					top: 36px;
					transform: translateX(0);
				}';
				array_push( $styles, $style );
			}
			if ( 'top_right' === $wishlist_button_image_position_loop ) {
				$style = '.wpmozo_multiple_wishlist_enabled .wpmozo_dropdown.wpmozo_multiple_wishlist_dropdown {
					right: 10px;
					top: 36px;
					left: auto;
					transform: translateX(0);
				}';
				array_push( $styles, $style );
			}
		}

		if ( is_singular( 'product' ) ) {
			$style = '.wpmozo_wishlist_enabled.single-product .wpmozo_wishlist_button_wrapper {
				clear: both;
				text-align: left;
			}';
			array_push( $styles, $style );
		}

		if ( ! empty( $styles ) ) {
			$styles = esc_html( implode( '', $styles ) );
			$handle = $this->plugin_name . '-inline-styles';
			wp_register_style( $handle, false );
			wp_enqueue_style( $handle );
			wp_add_inline_style( $handle, $styles );
		}

	}

	/**
	 * Add classes to body tag.
	 * 
	 * @since    1.0.0
	 */
	public function add_body_classes( $class ) {
		$classes = array();

		array_push( $classes, 'wpmozo_wishlist_enabled' );

		if ( is_singular( 'product' ) ) {
        	$button_position = wpmozo_wishlist_lite()->get_single_option( 'wishlist_button_position_single', 'after_add_to_cart' );
        	array_push( $classes, 'wpmozo_wishlist_button_' . $button_position  );
        }

        if ( 'on' === wpmozo_wishlist_lite()->get_single_option( 'remove_from_wishlist', 'off' ) ) {
			array_push( $classes, 'wpmozo_wishlist_secondary_click_enabled' );
		}

		return array_merge( $class, $classes );
	}

	/**
	 * Displays add to wishlist button on product page loaded via ajax
	 * 
	 * @since    1.0.1
	 */
	public function ajax_product_wishlist_button_position() {
		if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
			$this->product_wishlist_button_position();
		}
	}

	/**
	 * Displays add to wishlist button on product page
	 * 
	 * @since    1.0.0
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
						add_action( 'woocommerce_before_add_to_cart_button', array( $this, 'product_wishlist_button' ), 10 );
					} else {
						if ( wpmozo_wishlist_lite()->is_using_block_template( 'single-product' ) ) {
							add_filter( 'render_block_woocommerce/add-to-cart-form', array( $this, 'wishlist_before_add_to_cart' ), 10, 3 );
						} else {
							add_action( 'woocommerce_single_product_summary', array( $this, 'product_wishlist_button' ), 29 );
						}
					}
					break;

				case 'after_add_to_cart':
					if ( $product->is_in_stock() ) {
						add_action( 'woocommerce_after_add_to_cart_button', array( $this, 'product_wishlist_button' ), 10 );
					} else {
						if ( wpmozo_wishlist_lite()->is_using_block_template( 'single-product' ) ) {
							add_filter( 'render_block_woocommerce/add-to-cart-form', array( $this, 'wishlist_after_add_to_cart' ), 10, 3 );
						} else {
							add_action( 'woocommerce_single_product_summary', array( $this, 'product_wishlist_button' ), 30 );
						}
					}
					break;

				default:
					break;
			}
    	}
	}

	/**
	 * Displays add to wishlist button on products loop
	 *
	 * @since 	1.0.0
	 * @access 	public
	 */
	public function add_wishlist_button_for_loop() {
		
		$wishlist_button_position_loop = wpmozo_wishlist_lite()->get_single_option( 'wishlist_button_position_loop', 'after_thumbnail' );
		$wishlist_button_position_loop = apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );


		switch ( $wishlist_button_position_loop ) {
			case 'after_thumbnail':
				if ( wpmozo_wishlist_lite()->is_using_block_template( 'archive-product' ) ) {
					add_filter( 'render_block_woocommerce/product-image', array( $this, 'wishlist_on_image' ), 10, 3 );
				} else {
					add_action( 'woocommerce_before_shop_loop_item', array( $this, 'wishlist_button' ), 9, 3 );
				}
				break;

			case 'before_add_to_cart':
				if ( wpmozo_wishlist_lite()->is_using_block_template( 'archive-product' ) ) {
					add_filter( 'render_block_woocommerce/product-button', array( $this, 'wishlist_before_add_to_cart' ), 10, 3 );
				} else {
					add_action( 'woocommerce_after_shop_loop_item', array( $this, 'wishlist_button' ), 9, 3 );
				}
				break;

			case 'after_add_to_cart':
				if ( wpmozo_wishlist_lite()->is_using_block_template( 'archive-product' ) ) {
					add_filter( 'render_block_woocommerce/product-button', array( $this, 'wishlist_after_add_to_cart' ), 10, 3 );
				} else {
					add_action( 'woocommerce_after_shop_loop_item', array( $this, 'wishlist_button' ), 11, 3 );
				}
				break;

			default:
				break;
		}
	}

	/**
	 * Adds wishlist button before add to cart
	 * in woocommerce gutenberg block
	 *
	 * @since    1.0.0
	 * @access   public
	 */
	public function wishlist_before_add_to_cart( $block_content, $block, $instance ) {

		if ( isset( $block['blockName'] ) ) {

			$post_id = $instance->context[ 'postId' ];
			$product = wc_get_product( $post_id );

			if ( $product ) {
				$button = '';
				if ( 'woocommerce/product-button' === $block['blockName'] ) {
					$button = $this->wishlist_button( true, $product->get_id(), false );
				} else if ( 'woocommerce/add-to-cart-form' === $block['blockName'] ) {
					$button = $this->wishlist_button( false, $product->get_id(), false );
				}
				$block_content 	= $button . $block_content;
			}

		}

		return $block_content;
	}

	/**
	 * Adds wishlist button after add to cart
	 * in woocommerce gutenberg block
	 *
	 * @since    1.0.0
	 * @access   public
	 */
	public function wishlist_after_add_to_cart( $block_content, $block, $instance ) {

		if ( isset( $block['blockName'] ) ) {

			$post_id = $instance->context[ 'postId' ];
			$product = wc_get_product( $post_id );

			if ( $product ) {
				$button = '';
				if ( 'woocommerce/product-button' === $block['blockName'] ) {
					$button = $this->wishlist_button( true, $product->get_id(), false );
				} else if ( 'woocommerce/add-to-cart-form' === $block['blockName'] ) {
					$button = $this->wishlist_button( false, $product->get_id(), false );
				}
				$block_content 	= $block_content . $button;
			}

		}

		return $block_content;
	}

	/**
	 * Adds wishlist button on image
	 * in woocommerce gutenberg block
	 *
	 * @since    1.0.0
	 * @access   public
	 */
	public function wishlist_on_image( $block_content, $block, $instance ) {

		if ( isset( $block['blockName'] ) && 'woocommerce/product-image' === $block['blockName'] ) {

			$post_id = $instance->context[ 'postId' ];
			$product = wc_get_product( $post_id );

			if ( $product ) {
				$button 		= $this->wishlist_button( true, $product->get_id(), false );
				$block_content 	= $button . $block_content;
			}

		}

		return $block_content;
	}

	/**
	 * Disable search engines indexing
	 * for add to wishlist url
	 *
	 * @since 	1.0.0
	 * @access 	public
	 */
	public function disable_search_engine_indexing( $robots ) {

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET[ 'add_to_wishlist' ] ) ) {
			return wp_robots_no_robots( $robots );
		}

		return $robots;
	}

	/**
	 * Display the product page wishlist button/icon.
	 * 
	 * @since    1.0.0
	 */
	public function product_wishlist_button() {
		$this->wishlist_button(false);
	}

	/**
	 * Display wishlist button via shortcode.
	 * 
	 * @since    1.0.0
	 */
	public function wishlist_button_via_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'product_id' => 0,
		), $atts, 'wpmozo_add_to_wishlist_button' );

		$product_id = intval( $atts['product_id'] );

		return $this->wishlist_button( false, $product_id, false );
	}

	/**
	 * Display the wishlist button/icon.
	 * 
	 * @since    1.0.0
	 */
	public function wishlist_button( $loop = true, $product_id = 0, $echo = true ) {
		global $product;

		$product_id = intval( $product_id );
	
		if ( $product && 0 === $product_id ) {
			$product_id	= intval( $product->get_id() );
		}

		if ( 0 === $product_id ) {
			return false;
		}

		$classes 	= array();
		$echo		= (bool) $echo;
		$loop 		= '' === $loop ? true : (bool) $loop;

		array_push( $classes, 'wpmozo_add_to_wishlist_button' );

		if ( $loop ) {
			$wishlist_button_position_loop = wpmozo_wishlist_lite()->get_single_option( 'wishlist_button_position_loop', 'after_thumbnail' );
			$wishlist_button_position_loop = apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );
			if ( 'after_thumbnail' === $wishlist_button_position_loop && ! is_cart() ) {
				array_push( $classes, 'wpmozo_wishlist_button_on_image' );
			}
		}

		if ( $echo ) {
			echo wp_kses( $this->add_to_wishlist_button( $product_id, $classes, $loop ), wpmozo_wishlist_lite()->get('allowed_html_tags') );
		} else {
			return wp_kses( $this->add_to_wishlist_button( $product_id, $classes, $loop ), wpmozo_wishlist_lite()->get('allowed_html_tags') );
		}
	}

	/**
	 * Returns the add to wishlist button.
	 * 
	 * @since    1.0.0
	 * @access   private
	 * @param 	 integer 	$product_id
	 * @param 	 array 		$classes
	 * @param 	 bool 		$loop
	 * @return   string
	 */
	private function add_to_wishlist_button( $product_id = 0, $classes = array(), $loop = true ) {
		$product_id 	= intval( $product_id );
		$is_wishlisted 	= $this->is_wishlisted( $product_id );

		$wishlist_text  = sprintf(
			// translators: %s: Add to Wishlist Custom Text
			esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
			wpmozo_wishlist_lite()->get_single_option( 'add_to_wishlist_text', esc_html__( 'Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ) )
		);

		$wishlist_text  = apply_filters( 'wpmozo_add_to_wishlist_text', $wishlist_text );
		$title_text 	= $wishlist_text;

		$loop 			= '' === $loop ? true : (bool) $loop;
		$hook 			= $loop ? 'loop' : 'single';
		$default_type   = $loop ? 'icon' : 'text_icon';

		$button_type 	= wpmozo_wishlist_lite()->get_single_option( "wishlist_button_type_{$hook}", $default_type );
		$button_type 	= apply_filters( "wpmozo_wishlist_button_type_{$hook}", $button_type );

		ob_start();
		include plugin_dir_path( __FILE__ ) . 'assets/images/heart-1.svg';
		$heart = ob_get_contents();
		ob_end_clean();

		ob_start();
		include plugin_dir_path( __FILE__ ) . 'assets/images/heart-filled-1.svg';
		$heart_filled = ob_get_contents();
		ob_end_clean();

		if ( 'icon' === $button_type ) {
			$wishlist_text = $heart;
			array_push( $classes, 'wpmozo_wishlist_button_only_icon' );
		}

		if ( 'text_icon' === $button_type ) {
			$wishlist_text .= $heart;
			array_push( $classes, 'wpmozo_wishlist_button_with_icon' );
		}

		if ( is_cart() ) {
			$wishlist_text = sprintf(
				// translators: %s: Move to Wishlist Custom Text
				esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
				wpmozo_wishlist_lite()->get_single_option( 'move_to_wishlist_text', esc_html__( 'Move to Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ) )
			);
			$title_text = $wishlist_text;
			array_push( $classes, 'wpmozo_move_to_wishlist_button' );
			if ( 'icon' === $button_type ) {
				$wishlist_text = $heart;
			}
			if ( 'text_icon' === $button_type ) {
				$wishlist_text .= $heart;
			}
		}

		$show_wishlisted = true;

		if ( 'on' === wpmozo_wishlist_lite()->get_single_option( 'enable_wishlist_on_login', 'on' ) && ! is_user_logged_in() ) {
			$show_wishlisted = false;
		}

		if ( $is_wishlisted && ! is_cart() && $show_wishlisted ) {
			$wishlist_text = sprintf(
				// translators: %s: Wishlisted Custom Text
				esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
				wpmozo_wishlist_lite()->get_single_option( 'added_to_wishlist_text', esc_html__( 'Wishlisted', 'wpmozo-wishlist-lite-for-woocommerce' ) )
			);
			
			array_push( $classes, 'wpmozo_wishlisted' );
			$title_text = $wishlist_text;

			if ( 'on' === wpmozo_wishlist_lite()->get_single_option( 'remove_from_wishlist', 'off' ) ) {
				$title_text = wpmozo_wishlist_lite()->get_single_option( 'remove_from_wishlist_text',  esc_html__( 'Remove from Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ) );
			}

			if ( 'icon' === $button_type ) {
				$wishlist_text = $heart_filled;
			}
			if ( 'text_icon' === $button_type ) {
				$wishlist_text .= $heart_filled;
			}
		}

		/**
	 	 * Filter to add classes
	 	 */
		$button_classes = apply_filters( 'wpmozo_wishlist_button_classes', array() );
		$button_classes = is_array( $button_classes ) ? $button_classes : array_map( 'trim', explode( ' ', $button_classes ) );

		$button_classes = array_merge( array_map( 'sanitize_html_class', $button_classes ), $classes );
		$button_classes = implode( ' ', $button_classes );

		global $wp;
		$wishlist_id 	= wpmozo_wishlist_lite()->get( 'default_wishlist' );
		$query_args 	= array(
			'add_to_wishlist' => absint( $product_id ),
			'wishlist_id'     => absint( $wishlist_id ),
		);

		if ( $is_wishlisted && 'on' === wpmozo_wishlist_lite()->get_single_option( 'remove_from_wishlist', 'off' ) ) {
			unset( $query_args['wishlist_id'] );
		}

		$add_to_wishlist_url = wp_nonce_url(
			add_query_arg(
				$query_args,
				home_url( $wp->request )
			),
			'add_to_wishlist_nonce'
		);

		$button = sprintf(
			'<a href="%1$s" class="%2$s" title="%3$s" data-product_id="%4$s" data-button_type="%5$s">%6$s</a>',
			esc_url( $add_to_wishlist_url ),
			esc_attr( $button_classes ),
			esc_attr( $title_text ),
			absint( $product_id ),
			esc_attr( $button_type ),
			wp_kses( $wishlist_text, wpmozo_wishlist_lite()->get('allowed_html_tags') )
		);

        /**
		 * Filters the HTML output for the button/icon.
		 *
		 * @since 1.0
		 *
		 * @param string 	$button
		 * @param integer  	$product_id
		 * @param string 	$button_classes
		 * @param string 	$add_to_wishlist_text
		 */
        $button = apply_filters( 'wpmozo_wishlist_button', $button, $product_id, $button_classes, $wishlist_text );

        if ( $button ) {
        	return sprintf(
				'<div class="wpmozo_wishlist_button_wrapper">%1$s</div>',
				wp_kses( $button, wpmozo_wishlist_lite()->get('allowed_html_tags') )
			);
        }

        return '';
	}

	/**
	 * Display the wishlist button/icon on cart page.
	 * 
	 * @since    1.1.0
	 */
	public function move_to_wishlist_button( $remove, $cart_item_key ) {
		global $woocommerce;

		if ( is_cart() && ! wp_doing_ajax() ) {
			$cart_item = $woocommerce->cart->get_cart()[$cart_item_key];

			if ( is_array( $cart_item ) ) {
				$product_id 	= $cart_item['product_id'];
				$remove 	   .= $this->wishlist_button( true, $product_id, false );
			}
		}

		return $remove;
	}

	/**
	 * Checks if the product is already in wishlist.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @param 	 integer 	$product_id
	 * @return   boolean
	 */
	public function is_wishlisted( $product_id = 0 ) {
		$product_id = intval( $product_id );

		if ( 0 == $product_id ) {
			return false;
		}

		global $wpdb;
		$table 		= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );
		$user_id 	= wpmozo_wishlist_lite()->get( 'current_user' );

		if ( is_integer( $user_id ) ) {
			$user_id 	= intval( $user_id );
			$id 	 	= $wpdb->get_var(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT `id` FROM `$table` WHERE `product_id` = %d AND `user_id` = %d",
	        		$product_id,
					$user_id
				)
			);
		} else if ( ! is_bool( $user_id ) ) {
			$user_id = sanitize_text_field( $user_id );
			$id = $wpdb->get_var(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT `id` FROM `$table` WHERE `product_id` = %d AND `cookie_id` = %s",
	        		$product_id,
					$user_id
				)
			);
		}
		
		if ( isset( $id ) && ! is_null( $id ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Adds the product to wishlist.
	 * Works on Click event of Add to Wishlist Button
	 * 
	 * @since    1.0.0
	 */
	public function add_to_wishlist() {
		if ( ! isset( $_POST['security'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['security'] ) ), $this->plugin_name . '-frontend-nonce' ) ) {
        	wp_send_json(
        		array(
	        		'success' 		=> false,
	        		'notification' 	=> $this->notification( esc_html__( 'Invalid request.', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
	        	)
        	);
        }

		if ( 'on' === wpmozo_wishlist_lite()->get_single_option( 'enable_wishlist_on_login', 'on' ) && ! is_user_logged_in() ) {
			wp_send_json(
        		array(
	        		'success' 		=> false,
	        		'notification' 	=> $this->notification( esc_html__( 'Login required', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
	        	)
        	);
		}

		$product_id	= isset( $_POST['product_id'] ) ? intval( wp_unslash( $_POST['product_id'] ) ) : 0;

		if ( 0 === $product_id ) {
			wp_send_json(
        		array(
	        		'success' 		=> false,
	        		'notification' 	=> $this->notification( esc_html__( 'Invalid Product', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
	        	)
        	);
		}

		$user_id 			= wpmozo_wishlist_lite()->get( 'current_user', array( 'create' => true ) );
		$is_wishlisted 		= $this->is_wishlisted( $product_id );
		$move_to_wishlist 	= isset( $_POST['move_to_wishlist'] ) && 'yes' === sanitize_text_field( wp_unslash( $_POST['move_to_wishlist'] ) ) ? true : false;
		$button_type		= isset( $_POST['button_type'] ) ? sanitize_text_field( wp_unslash( $_POST['button_type'] ) ) : 'text_icon';
		$button_type 		= in_array( $button_type, array( 'icon', 'text', 'text_icon' ), true ) ? $button_type : 'text_icon';

		ob_start();
		include plugin_dir_path( __FILE__ ) . 'assets/images/heart-1.svg';
		$heart = ob_get_contents();
		ob_end_clean();

		ob_start();
		include plugin_dir_path( __FILE__ ) . 'assets/images/heart-filled-1.svg';
		$heart_filled = ob_get_contents();
		ob_end_clean();

		if ( ! $is_wishlisted ) { 
			if ( ! $user_id ) {
				wp_send_json(
	        		array(
		        		'success' 		=> false,
		        		'notification' 	=> $this->notification( esc_html__( 'Invalid User', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
		        	)
	        	);
			}

			$wishlist_id 		= isset( $_POST['wishlist_id'] ) ? intval( $_POST['wishlist_id'] ) : 0;
			$wishlist_name  	= isset( $_POST['wishlist_name'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['wishlist_name'] ) ) ) : esc_html__( 'My Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' );
			$privacy			= isset( $_POST['privacy'] ) ? trim( sanitize_text_field( wp_unslash( $_POST['privacy'] ) ) ) : 'private';
			$added_on			= time();
			$product 			= wc_get_product( $product_id );
			$price 				= floatval( $product->get_price() );
			$dropdown 			= '';

			if ( 0 !== $wishlist_id ) {
				$wishlisted  	= $this->add_product( $user_id, $wishlist_id, $product_id, $price, $added_on );
			} else {
				$wishlist_id 	= $this->create_wishlist( $user_id, $added_on, $wishlist_name, $privacy );
				$wishlisted  	= $this->add_product( $user_id, $wishlist_id, $product_id, $price, $added_on );
			}

			if ( $wishlisted ) {
				$wishlist_text = sprintf(
					// translators: %s: Wishlisted Custom Text
					esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
					wpmozo_wishlist_lite()->get_single_option( 'added_to_wishlist_text', esc_html__( 'Wishlisted', 'wpmozo-wishlist-lite-for-woocommerce' ) )
				);

				$wishlisted_title_text = $wishlist_text;
				
				if ( 'icon' === $button_type ) {
					$wishlist_text = $heart_filled;
				}
				
				if ( 'text_icon' === $button_type ) {
					$wishlist_text .= $heart_filled;
				}
				
				$result = array(
					'success' 				=> true,
					'notification'   		=> $this->notification( wpmozo_wishlist_lite()->get_single_option( 'added_to_wishlist_notification_text', 'Item Wishlisted' ), $product_id ),
					'wishlisted_text'		=> $wishlist_text,
					'wishlisted_title_text' => $wishlisted_title_text
				);

				if ( 'on' === wpmozo_wishlist_lite()->get_single_option( 'remove_from_wishlist', 'off' ) ) {
					$result['remove_from_wishlist_title_text'] = wpmozo_wishlist_lite()->get_single_option( 'remove_from_wishlist_text',  esc_html__( 'Remove from Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ) );
				}

				if ( $move_to_wishlist ) {
					$cart_id 			= WC()->cart->generate_cart_id( $product_id );
					$cart_item_key 		= WC()->cart->find_product_in_cart( $cart_id );
					$result['removed'] 	= WC()->cart->remove_cart_item( $cart_item_key );
				}
			}
		} else {
			$wishlist_text = sprintf(
				// translators: %s: Wishlisted Custom Text
				esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
				wpmozo_wishlist_lite()->get_single_option( 'added_to_wishlist_text', esc_html__( 'Wishlisted', 'wpmozo-wishlist-lite-for-woocommerce' ) )
			);

			$wishlisted_title_text = $wishlist_text;

			if ( 'icon' === $button_type ) {
				$wishlist_text = $heart_filled;
			}

			if ( 'text_icon' === $button_type ) {
				$wishlist_text .= $heart_filled;
			}

			$result = array(
				'success' 				=> true,
				'notification'   		=> $this->notification( wpmozo_wishlist_lite()->get_single_option( 'already_in_wishlist_notification_text', esc_html__( 'Already in Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ) ), $product_id ),
				'wishlisted_text'		=> $wishlist_text,
				'wishlisted_title_text' => $wishlisted_title_text
			);


			if ( 'on' === wpmozo_wishlist_lite()->get_single_option( 'remove_from_wishlist', 'off' ) ) {
				$result['remove_from_wishlist_title_text'] = wpmozo_wishlist_lite()->get_single_option( 'remove_from_wishlist_text',  esc_html__( 'Remove from Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ) );
			}

			if ( $move_to_wishlist ) {
				$cart_id 			= WC()->cart->generate_cart_id( $product_id );
				$cart_item_key 		= WC()->cart->find_product_in_cart( $cart_id );
				$result['removed'] 	= WC()->cart->remove_cart_item( $cart_item_key );
			}
		}

		wp_send_json( $result );
	}

	/**
	 * Notifications.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param 	 integer 	$product_id
	 * @param 	 string 	$message
	 * @return   string
	 */
	private function notification( $message = '', $product_id = 0 ) {
		$product_id = intval( $product_id );

		if ( 0 === $product_id && '' === trim( $message ) ) {
			return false;
		}

		if ( 0 !== $product_id ) {
			$image = has_post_thumbnail( $product_id ) ? get_the_post_thumbnail( $product_id, 'thumbnail' ) : '';
		}

		$message 	= sprintf(
			// translators: %s: Notification message
			esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
			$message
		);

		return sprintf(
			'<div class="wpmozo_wishlist_notification wpmozo_wishlist_animation wpmozo_wishlist_slideLeft">
				%1$s
				<span>%2$s</span>
			</div>',
			isset( $image ) ? wp_kses( $image, wpmozo_wishlist_lite()->get('allowed_html_tags') ) : '',
			esc_html( $message )
		);
	}

	/**
	 * Destroy Cookie.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @return   boolean
	 */
	private function destroy_cookie() {
		$cookie_name = $this->cookie_name;

		if ( '' === $cookie_name ) {
			return false;
		}

		if ( isset( $_COOKIE[ $cookie_name ] ) && ! empty( $_COOKIE[ $cookie_name ] ) ) {
			return setcookie( $cookie_name, '', time() - 3600, '/');
		}

		return false;
	}

	/**
	 * Insert Product in the database.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param 	 integer 	$user_id
	 * @param 	 string 	$created_on
	 * @param 	 string 	$wishlist_name
	 * @param 	 string 	$privacy
	 * @param 	 string 	$status
	 * @return   integer
	 */
	private function create_wishlist( $user_id, $created_on, $wishlist_name = 'My Wishlist', $privacy = 'private', $status = 'published' ) {
		$cookie_id 	= ! is_user_logged_in() ? trim( sanitize_text_field( $user_id ) ) : '';
		$user_id 	= is_user_logged_in() ? intval( $user_id ) : 0;

		if ( 0 === $user_id && '' === $cookie_id ) {
			return false;
		}

		global $wpdb;
		$table 			= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
		$name  			= trim( sanitize_text_field( $wishlist_name ) );
		$privacy		= trim( sanitize_text_field( $privacy ) );
		$status			= trim( sanitize_text_field( $status ) );
		$created_on 	= trim( sanitize_text_field( $created_on ) );
		$is_default 	= '0';
		$wishlist_id 	= null;

		if ( is_user_logged_in() ) {
			$wishlists = wpmozo_wishlist_lite()->get( 'wishlists',
				array(
					'user_id' => $user_id
				)
			);
			if ( empty( $wishlists ) ) {
				$is_default = '1';
			} else {
				$wishlist_id = $wpdb->get_var(
					$wpdb->prepare(
						// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
						"SELECT `id` FROM `$table` WHERE `name` = %s AND `user_id` = %d",
		        		$name,
						$user_id
					)
				);
			}
		} else {
			$wishlists = wpmozo_wishlist_lite()->get( 'wishlists',
				array(
					'user_id' => $cookie_id
				)
			);
			if ( empty( $wishlists ) ) {
				$is_default = '1';
			} else {
				$wishlist_id = $wpdb->get_var(
					$wpdb->prepare(
						// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
						"SELECT `id` FROM `$table` WHERE `name` = %s AND `cookie_id` = %s",
		        		$name,
						$cookie_id
					)
				);
			}
		}
		
		if ( is_null( $wishlist_id ) ) {
			$row = $wpdb->query(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"INSERT INTO `$table` ( `name`, `user_id`, `cookie_id`, `privacy`, `status`, `is_default`, `created_on` ) VALUES ( %s, %d, %s, %s, %s, %s, %s )",
	        		$name,
	        		$user_id,
	        		$cookie_id,
	        		$privacy,
	        		$status,
	        		$is_default,
	        		$created_on
				)
			);
			if ( $row ) {
				$wishlist_id = $wpdb->insert_id;
			}
		}

		$wpdb->flush();
		return $wishlist_id;
	}

	/**
	 * Insert Product in the database.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param 	 integer 	$user_id
	 * @param 	 integer 	$wishlist_id
	 * @param 	 float 		$price
	 * @param 	 string 	$added_on
	 * @return   boolean
	 */
	private function add_product( $user_id, $wishlist_id, $product_id, $price, $added_on ) {
		$wishlist_id	= intval( $wishlist_id );
		$product_id 	= intval( $product_id );
		$product_name  	= sanitize_text_field( get_the_title( $product_id ) );
		$cookie_id 		= ! is_user_logged_in() ? trim( sanitize_text_field( $user_id ) ) : '';
		$user_id 		= is_user_logged_in() ? intval( $user_id ) : 0;

		if ( ( 0 === $user_id && '' === $cookie_id ) || 0 === $wishlist_id || 0 === $product_id ) {
			return false;
		}

		global $wpdb;
		$table  	= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );
		$price 		= floatval( $price );
		$added_on 	= sanitize_text_field( $added_on );

		$row = (bool) $wpdb->query(
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"INSERT INTO `$table` ( `wishlist_id`, `user_id`, `cookie_id`, `product_id`, `product_name`, `price`, `added_on` ) VALUES ( %d, %d, %s, %d, %s, %f, %s )",
        		$wishlist_id,
        		$user_id,
        		$cookie_id,
        		$product_id,
        		$product_name,
        		$price,
        		$added_on
			)
		);		

		$wpdb->flush();
		return $row;
	}

	/**
	 * Get Products from a particular wishlist selected by user.
	 *
	 * @since    1.0.0
	 * @access   public
	 */
	public function get_wishlisted_products() {
		$nonce = $this->plugin_name . '-frontend-nonce';
		check_ajax_referer( $nonce, 'nonce', true );

        $page 			= ! empty( $_POST['page'] ) ? absint( wp_unslash( $_POST['page'] ) ) : '1';
        $limit 			= 15;
		$offset 		= $page > 1 ? absint( ( $page - 1 ) * $limit ) : 0;

		$args = array(
			'user_id'		=> wpmozo_wishlist_lite()->get( 'current_user' ),
			'limit' 		=> $limit,
			'offset' 		=> $offset
		);

		$wishlisted_products = wpmozo_wishlist_lite()->get( 'products', $args );

		if ( $wishlisted_products && ! is_null( $wishlisted_products ) ) {
			ob_start();
			include plugin_dir_path( __FILE__ ) . 'assets/images/delete.svg';
			$delete_icon = ob_get_contents();
			ob_end_clean();

			$products = '';
			foreach( $wishlisted_products as $wishlisted_product ) {
				$_product = wc_get_product( $wishlisted_product->product_id );
				if ( $_product ) {
					$add_to_cart 	= do_shortcode('[add_to_cart id="' . $wishlisted_product->product_id . '" style="" show_price="false"]');
					$stock_status 	= wpmozo_wishlist_lite()->is_product_in_stock( $_product ) ? '<span class="wpmozo_panel_product_in_stock">In stock</span>' : '<span class="wpmozo_panel_product_out_of_stock">Out of stock</span>';
				 	$products .= sprintf(
						'<div data-product_id="%8$s" data-wishlist_id="%9$s" class="wpmozo_wishlisted_product">
							<div class="wpmozo_wishlisted_product_image"><a href="%3$s" target="_blank">%1$s</a></div>
							<h4 class="wpmozo_wishlisted_product_title"><a href="%3$s" target="_blank">%2$s</a></h4>
							<div class="wpmozo_wishlisted_product_current_price">%4$s</div>
							<div class="wpmozo_wishlisted_product_stock_status">%5$s</div>
							%6$s
							<div class="wpmozo_remove_wishlisted_product">%7$s</div>
						</div>',
						wp_kses_post( $_product->get_image( 'woocommerce_thumbnail', array(), true ) ),
						esc_html( get_the_title( $wishlisted_product->product_id ) ),
						esc_url( get_permalink( $wishlisted_product->product_id ) ),
						wp_kses_post( $_product->get_price_html() ),
						wp_kses_post( $stock_status ),
						wp_kses_post( $add_to_cart ),
						wp_kses( $delete_icon, wpmozo_wishlist_lite()->get('allowed_html_tags') ),
						intval( $wishlisted_product->product_id ),
						intval( $wishlisted_product->wishlist_id )
					);
				}
			}
			wp_send_json(
				array(
					'success'	=> true,
					'products' 	=> $products
				)
			);
		} else {
			wp_send_json(
				array(
					'success'	=> true,
					'products' 	=> esc_html__( 'There are no products in the wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ),
				)
			);
		}
	}

	/**
	 * Get wishlisted product total pages
	 * 
	 * @since     1.0.0
	 */
	public function get_wishlisted_products_total_pages() {
		$nonce = $this->plugin_name . '-frontend-nonce';
		check_ajax_referer( $nonce, 'nonce', true );

		$result = array(
			'success' => false
		);

		$limit 			= 15;
		$args 			= array(
			'user_id' 	=> wpmozo_wishlist_lite()->get( 'current_user' ),
		);
		$total_products = wpmozo_wishlist_lite()->get( 'products_count', $args );
		$total_pages 	= $total_products > 1 ? intval( ceil( $total_products / $limit ) ) : 1;

		wp_send_json(
        	array(
        		'success' => true,
				'total_pages' => $total_pages
			)
		);
	}

	/**
	 * Removes a wishlisted product.
	 *
	 * @since    1.0.0
	 * @access   public
	 */
	public function remove_wishlisted_products() {
		if ( ! isset( $_POST['nonce'], $_POST['product_ids'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['nonce'] ) ), $this->plugin_name . '-frontend-nonce' ) ) {
        	wp_send_json(
        		array(
	        		'success' 		=> false,
	        		'notification' 	=> $this->notification( esc_html__( 'Invalid request.', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
	        	)
        	);
        }

        $product_ids 	= array_map( 'intval', $_POST['product_ids'] );
        $button_type 	= isset( $_POST['button_type'] ) ? sanitize_text_field( wp_unslash( $_POST['button_type'] ) ) : 'text_icon';
		$button_type 	= in_array( $button_type, array( 'icon', 'text', 'text_icon' ), true ) ? $button_type : 'text_icon';

        if ( empty( $product_ids ) ) {
        	wp_send_json(
        		array(
	        		'success' 		=> false,
	        		'notification' 	=> $this->notification( esc_html__( 'Invalid Product.', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
	        	)
        	);
        }

        $user_id 		= wpmozo_wishlist_lite()->get( 'current_user' );
		$products_table = wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );
		$rows_affected  = false;
        
        global $wpdb;

        $product_ids_placeholders = implode( ',', array_fill( 0, count( $product_ids ), '%d' ) );
		
		if ( is_integer( $user_id ) ) {
			$user_id = intval( $user_id );
			$rows_affected = $wpdb->query(
				// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"DELETE FROM $products_table WHERE `user_id` = %d AND `product_id` IN ($product_ids_placeholders)",
					$user_id,
					...$product_ids
				)
			);
		} else if ( ! is_bool( $user_id ) ) {
			$user_id = sanitize_text_field( $user_id );
			$rows_affected = $wpdb->query(
				// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"DELETE FROM $products_table WHERE `cookie_id` = %s AND `product_id` IN ($product_ids_placeholders)",
					$user_id,
					...$product_ids
				)
			);
		}

		if ( $rows_affected ) {
			ob_start();
			include plugin_dir_path( __FILE__ ) . 'assets/images/heart-1.svg';
			$heart = ob_get_contents();
			ob_end_clean();

			$wishlist_text = sprintf(
				// translators: %s: Add to Wishlist Custom Text
				esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
				wpmozo_wishlist_lite()->get_single_option( 'add_to_wishlist_text', esc_html__( 'Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ) )
			);

			$wishlist_title_text = $wishlist_text;

			if ( 'icon' === $button_type ) {
				$wishlist_text = $heart;
			}

			if ( 'text_icon' === $button_type ) {
				$wishlist_text = $wishlist_text . $heart;
			}

			wp_send_json(
        		array(
	        		'success' 				=> true,
	        		'notification' 			=> $this->notification( wpmozo_wishlist_lite()->get_single_option( 'removed_from_wishlist_notification_text', esc_html__( 'Product removed from the wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ) ) ),
	        		'wishlist_text' 		=> $wishlist_text,
	        		'wishlist_title_text' 	=> $wishlist_title_text
	        	)
        	);
		} else {
			wp_send_json(
        		array(
	        		'success' 		=> true,
	        		'notification' 	=> $this->notification( esc_html__( 'Product could not be removed from the wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
	        	)
        	);
		}
	}

	/**
	 * Calls the wp_login hook after user registration
	 *
	 * @since    1.0.0
	 * @access   public
	 */
	public function call_wp_login_on_register( $user_id, $userdata ) {
		$user = get_user_by( 'id', $user_id );
		if ( $user ) {
			do_action( 'wp_login', $user->user_login, $user );
		}
	}

	/**
	 * Remove duplicate wishlists and products and
	 * checks if there is any product left to be
	 * assigned to user when they log in.
	 *
	 * @since    1.0.0
	 * @access   public
	 */
	public function filter_non_logged_in_wishlisted_products( $user_login, $user ) {
		$cookie_name = $this->cookie_name;

		if ( '' === $cookie_name ) {
			return '';
		}

		if ( isset( $_COOKIE[ $cookie_name ] ) && ! empty( $_COOKIE[ $cookie_name ] ) ) {
			$user_id 		= intval( $user->ID );
			$cookie_id  	= sanitize_text_field( wp_unslash( $_COOKIE[ $cookie_name ] ) );
			$wishlist_table = wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
			$products_table = wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );

			global $wpdb;

			// getting all the wishlists of current user while he was logged-in or not
			$wishlists = $wpdb->get_results(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT * FROM $wishlist_table WHERE `user_id` = %d OR `cookie_id` = %s",
					$user_id,
					$cookie_id
				),
				OBJECT_K
			);

			$duplicate_wishlists = array();

			if ( $wishlists ) {
				$logged_in_wishlist 	=  array();
				$logged_out_wishlist 	=  array();
				
				// creating two arrays of wishlists(logged-in & non logged-in)
				foreach( $wishlists as $id => $wishlist ) {
					if ( 0 !== intval( $wishlist->user_id ) ) {
						$logged_in_wishlist[$id]	= sanitize_text_field( $wishlist->name );
					} else if ( 0 === intval( $wishlist->user_id ) && '' !== $wishlist->cookie_id ) {
						$logged_out_wishlist[$id] 	= sanitize_text_field( $wishlist->name );
					}
				}

				// creating array of duplicate wishlists with same name
				$duplicate_wishlists = array_combine(
					array_keys(
						array_intersect(
							$logged_in_wishlist, $logged_out_wishlist
						)
					),
					array_keys(
						array_intersect(
							$logged_out_wishlist, $logged_in_wishlist
						)
					)
				);
			}

			// getting all the products of current user while he was logged-in or not
			$products = $wpdb->get_results(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT * FROM $products_table WHERE `user_id` = %d OR `cookie_id` = %s",
					$user_id,
					$cookie_id
				),
				OBJECT_K
			);

			if ( $products ) {
				$logged_in_products 	=  array();
				$logged_out_products 	=  array();
				
				// creating two arrays of products(logged-in & non logged-in)
				foreach( $products as $id => $prod ) {
					if ( 0 !== intval( $prod->user_id ) ) {
						$logged_in_products[$id] 	= $prod->product_id;
					} else if ( 0 === intval( $prod->user_id ) && '' !== $prod->cookie_id ) {
						$logged_out_products[$id] 	= $prod->product_id;
					}
				}

				// creating array of duplicate products
				$duplicate_products = array_keys( array_intersect( $logged_out_products, $logged_in_products) );
				
				if ( ! empty( $duplicate_products ) ) {
				    $duplicate_products = array_map( 'intval', $duplicate_products ); // Sanitize IDs as integers

				    $duplicate_products_placeholders = implode( ',', array_fill( 0, count( $duplicate_products ), '%d' ) );

				    // deleting duplicate products of non logged-in user
				    $wpdb->query(
				    	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
				    	$wpdb->prepare(
					        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
					        "DELETE FROM $products_table WHERE `id` IN ($duplicate_products_placeholders)",
					        ...$duplicate_products
				    	)
				    );
				}
			}

			if ( ! empty( $wishlists ) && ! empty( $duplicate_wishlists ) ) {

			    // updating duplicate non logged-in wishlist id with logged-in wishlist id
			    foreach ( $duplicate_wishlists as $prev_id => $new_id ) {

			        $wpdb->update(
			            $products_table,
			            [ 'wishlist_id' => intval( $prev_id ) ],
			            [ 'wishlist_id' => intval( $new_id ) ],
			            [ '%d' ],
			            [ '%d' ]
			        );
			    }

			    // deleting duplicate wishlists of non logged-in user
			    $wishlist_ids_to_delete = array_map( 'intval', array_values( $duplicate_wishlists ) );

			    if ( ! empty( $wishlist_ids_to_delete ) ) {
			        $duplicate_wishlists_placeholders = implode( ',', array_fill( 0, count( $wishlist_ids_to_delete ), '%d' ) );

			        $wpdb->query( 
			        	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
			        	$wpdb->prepare(
				            // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
				            "DELETE FROM $wishlist_table WHERE `id` IN ($duplicate_wishlists_placeholders)",
				            ...$wishlist_ids_to_delete
				        )
			        );
			    }
			}

			if ( $wishlists || $products ) {
				update_option( 'wpmozo_transfer_cookies_products', '1' );
			}
		}
	}

	/**
	 * Render a modal to assign cookies product to logged in user.
	 *
	 * @since    1.0.0
	 * @access   public
	 */
	public function render_cookies_products_modal() {
		if ( is_user_logged_in() && '1' === get_option( 'wpmozo_transfer_cookies_products' ) ) {
			$cookie_name = $this->cookie_name;

			if ( '' === $cookie_name ) {
				return '';
			}

			if ( isset( $_COOKIE[ $cookie_name ] ) && ! empty( $_COOKIE[ $cookie_name ] ) ) {
				global $wpdb;
				$cookie_id 				= sanitize_text_field( wp_unslash( $_COOKIE[ $cookie_name ] ) );
				$products_table 		= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );
				$wishlisted_products 	= $wpdb->get_results(
					$wpdb->prepare(
						// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
						"SELECT * FROM $products_table WHERE `user_id` = 0 AND `cookie_id` = %s",
						$cookie_id
					),
					OBJECT_K
				);

				if ( $wishlisted_products ) {
					ob_start();
					include plugin_dir_path( __FILE__ ) . 'assets/images/cross.svg';
					$close = ob_get_contents();
					ob_end_clean();
			?>
					<div id="wpmozo_cookies_products_modal" class="wpmozo_wishlist_modal">
						<div class="wpmozo_wishlist_modal_wrapper">
							<div class="wpmozo_wishlist_modal_content">
								<div class="wpmozo_cookies_products_heading">
									<?php
										$heading = wpmozo_wishlist_lite()->get_single_option( 'guest_wishlist_modal_heading', esc_html__( 'There are products which you might have wishlisted when you are not logged in. Would you like to link them to your account?', 'wpmozo-wishlist-lite-for-woocommerce' ) );
										echo wp_kses_post(
											apply_filters(
												'wpmozo_non_logged_in_products_modal_heading',
												$heading
											)
										);
									?>
								</div>
								<div class="wpmozo_cookies_products">
									<?php
										$wishlisted_products = $wpdb->get_results(
											$wpdb->prepare(
												// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
												"SELECT * FROM $products_table WHERE `user_id` = 0 AND `cookie_id` = %s",
												$cookie_id
											),
											OBJECT_K
										);

										foreach( $wishlisted_products as $wishlisted_product ) {
											$_product = wc_get_product( $wishlisted_product->product_id );
											if ( $_product ) {
												wp_kses_post( 
													printf(
														'<div class="wpmozo_cookies_product">
															<div class="wpmozo_cookies_product_image"><a href="%5$s" target="_blank">%2$s</a></div>
															<h4 class="wpmozo_cookies_product_title"><a href="%5$s" target="_blank">%3$s</a></h4>
															<div class="wpmozo_cookies_product_price">%4$s</div>
															<input type="checkbox" class="wpmozo_cookie_product_checkbox" value="%1$s" />
														</div>',
														intval( $wishlisted_product->product_id ),
														wp_kses_post( $_product->get_image( 'woocommerce_thumbnail', array(), true ) ),
														esc_html( get_the_title( $wishlisted_product->product_id ) ),
														wp_kses_post( $_product->get_price_html() ),
														esc_url( get_permalink( $wishlisted_product->product_id ) )
													)
												);
											}
										}
									?>
								</div>
								<div class="wpmozo_cookies_product_actions">
									<input type="hidden" class="wpmozo_cookies_selected_products" />
									<button class="wpmozo_add_cookies_products"><?php echo wp_kses_post( apply_filters( 'wpmozo_guest_wishlist_modal_button_link_text', esc_html__( 'Link', 'wpmozo-wishlist-lite-for-woocommerce' ) ) ); ?></button>
									<button class="wpmozo_remove_cookies_products"><?php echo wp_kses_post( apply_filters( 'wpmozo_guest_wishlist_modal_button_remove_text', esc_html__( 'Remove', 'wpmozo-wishlist-lite-for-woocommerce' ) ) ); ?></button>
								</div>
							</div>
							<div class="wpmozo_wishlist_modal_close_icon"><?php echo wp_kses( $close, wpmozo_wishlist_lite()->get('allowed_html_tags') ); ?></div>
						</div>
					</div>
			<?php
				}
			}
		}
	}

	/**
	 * Action performed by the user form non-logged wishlist modal.
	 *
	 * @since    1.0.0
	 * @access   public
	 */
	public function cookies_products_action() {
		if ( ! isset( $_POST['security'], $_POST['products'], $_POST['event'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['security'] ) ), $this->plugin_name . '-frontend-nonce' ) ) {
        	wp_send_json(
        		array(
	        		'success' 		=> false,
	        		'notification' 	=> $this->notification( esc_html__( 'Nonce verification failed.', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
	        	)
        	);
        }

        $success 	= false;
		$close 		= false;
		$message 	= esc_html__('Invalid User.', 'wpmozo-wishlist-lite-for-woocommerce');

        if ( isset( $_COOKIE[ $this->cookie_name ] ) && ! empty( $_COOKIE[ $this->cookie_name ] ) ) {
        	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.ValidatedSanitizedInput.MissingUnslash
	        $product_ids 	= array_map( 'intval', explode( ',', $_POST['products'] ) );
	        $action 		= sanitize_text_field( wp_unslash( $_POST['event'] ) );
	        $user_id 		= intval( get_current_user_id() );
	        $cookie_id  	= sanitize_text_field( wp_unslash( $_COOKIE[ $this->cookie_name ] ) );
	        $wishlist_table = wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
			$products_table = wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );

	        if ( empty( $product_ids ) ) {
	        	wp_send_json(
	        		array(
		        		'success' 		=> false,
		        		'notification' 	=> $this->notification( esc_html__( 'Invalid Product.', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
		        	)
	        	);
	        }
	        
	        global $wpdb;
			$product_ids_placeholder = implode( ',', array_fill( 0, count($product_ids), '%d' ) );

			switch( $action ) {
				case 'link':
					global $wpdb;

					$products_rows = $wpdb->get_results(
						// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
					    $wpdb->prepare(
					        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					        "SELECT * FROM $products_table WHERE `cookie_id` = %s AND `product_id` IN ($product_ids_placeholder)",
					        $cookie_id,
					        ...$product_ids
					    ),
					    OBJECT_K
					);

					if ( ! empty( $products_rows ) ) {

					    $product_ids_to_update = array_map( 'intval', array_keys( $products_rows ) );

					    if ( ! empty( $product_ids_to_update ) ) {
					        $placeholders = implode( ',', array_fill( 0, count( $product_ids_to_update ), '%d' ) );

					        $wpdb->query(
					        	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
					        	$wpdb->prepare(
					        		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					            	"UPDATE $products_table SET `user_id` = %d, `cookie_id` = '' WHERE id IN ($placeholders)",
					            	$user_id,
					            	...$product_ids_to_update
					        	)
					    	);
					    }

					    $wishlist_ids_to_update = array_filter( array_map( 'intval', array_column( $products_rows, 'wishlist_id' ) ) );

					    if ( ! empty( $wishlist_ids_to_update ) ) {

					        $placeholders = implode( ',', array_fill( 0, count( $wishlist_ids_to_update ), '%d' ) );

					        $default_wishlist = wpmozo_wishlist_lite()->get( 'default_wishlist', [
					            'user_id' => wpmozo_wishlist_lite()->get( 'current_user' )
					        ] );

					        $unset_default = intval( $default_wishlist ) !== 0;

					        $set_clause = "`user_id` = %d, `cookie_id` = ''";

					        if ( $unset_default ) {
					            $set_clause .= ", `is_default` = '0'";
					        }

					        $wpdb->query(
					        	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
					        	$wpdb->prepare(
					        		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
						            "UPDATE $wishlist_table SET $set_clause WHERE id IN ($placeholders)",
						            $user_id,
						            ...$wishlist_ids_to_update
					        	)
					        );
					    }
					}

					$success = true;
					$message = wp_kses_post(
						wpmozo_wishlist_lite()->get_single_option( 'guest_product_linked_successfully_message', esc_html__( 'Products linked to your wishlist successfully', 'wpmozo-wishlist-lite-for-woocommerce' ) )
					);

					break;

				case 'remove':
					// deleting duplicate products of non logged-in user
					$wpdb->query(
						// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
						$wpdb->prepare(
							// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
							"DELETE FROM $products_table WHERE `cookie_id` = %s AND `product_id` IN ($product_ids_placeholder)",
							$cookie_id,
							...$product_ids
						)
					);

					$success = true;
					$message = wp_kses_post(
						wpmozo_wishlist_lite()->get_single_option( 'guest_product_removed_successfully_message', esc_html__( 'Products removed from your wishlist successfully', 'wpmozo-wishlist-lite-for-woocommerce' ) )
					);

					break;

				default:
					break;
			}

			// getting all the products of current user while he was not logged-in
			$products = $wpdb->get_results(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT * FROM $products_table WHERE `cookie_id` = %s",
					$cookie_id
				),
				OBJECT_K
			);

			if ( ( is_array( $products ) && empty( $products ) ) || is_null( $products ) ) {
				update_option( 'wpmozo_transfer_cookies_products', '0' );
				unset( $_COOKIE[ $this->cookie_name ] );
				setcookie( $this->cookie_name, NULL, -1 );
				$close = true;
			}
		}

		wp_send_json(
    		array(
        		'success' 		=> $success,
        		'notification' 	=> $this->notification( $message ),
        		'close'			=> $close
        	)
    	);
	}

}
