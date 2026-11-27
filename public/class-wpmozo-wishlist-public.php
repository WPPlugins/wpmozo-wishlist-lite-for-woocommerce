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

class WPMOZO_Wishlist_Public {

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
	public $plugin_version;

	/**
	 * Plugin option name.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_option    	The plugin option name where all the settings are stored.
	 */
	protected $plugin_option;

	/**
	 * The cookie name of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    	$cookie_name		The cookie name for storing used id.
	 */
	protected $cookie_name;

	/**
	 * Set while product_image_wishlist_button() draws the button on the product image,
	 * so the button methods (Pro's overrides included) know which one they're drawing.
	 *
	 * @since    2.1.0
	 * @access   protected
	 * @var      bool
	 */
	protected $on_product_image = false;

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
	 * Registered everywhere, enqueued only where needs_frontend_assets() says so.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {
		$css = plugin_dir_path( __FILE__ ) . 'assets/css/frontend.min.css';
		wp_register_style( $this->plugin_name . '-public', plugin_dir_url( __FILE__ ) . 'assets/css/frontend.min.css', array(), file_exists( $css ) ? filemtime( $css ) : $this->plugin_version, 'all' );

		if ( $this->needs_frontend_assets() ) {
			wp_enqueue_style( $this->plugin_name . '-public' );
		}
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * Registered everywhere, enqueued only where needs_frontend_assets() says so.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {
		$nonce 			= wp_create_nonce( $this->plugin_name . '-frontend-nonce' );
		$wishlist_id 	= wpmozo_wishlist()->get( 'default_wishlist' );

		// frontend.js waits for DOM ready anyway, so deferring costs nothing. It goes in
		// the footer too: WordPress drops the defer when a blocking script depends on
		// this one, and blocking in the footer is harmless. Don't count on the order
		// that implies, though. On a classic theme the Cart block's script registers
		// mid-page, after core has cached this script's dependents while printing
		// jQuery, so the defer stays and cart-block.js runs first.
		$args = array(
			'in_footer' => true,
			'strategy'  => 'defer',
		);

		$js = plugin_dir_path( __FILE__ ) . 'assets/js/frontend.min.js';
		wp_register_script( 'twbsPagination', plugin_dir_url( __FILE__ ) . 'assets/js/twbsPagination.min.js', array(), '1.4.2', $args );
		wp_register_script( $this->plugin_name . '-public', plugin_dir_url( __FILE__ ) . 'assets/js/frontend.min.js', array( 'jquery', 'twbsPagination' ), file_exists( $js ) ? filemtime( $js ) : $this->plugin_version, $args );
		$current_url = get_permalink();
		wp_localize_script( $this->plugin_name . '-public', 'wpmozo_wishlist_lite_frontend', array( 'default_wishlist' => absint( $wishlist_id ), 'ajaxurl' => admin_url( 'admin-ajax.php' ), 'ajax_nonce' => $nonce, 'current_url' => $current_url, 'i18n' => array( 'removed' => __( 'Item removed from wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ), /* translators: %d: number of products removed. */ 'removed_multiple' => __( '%d items removed from wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ), 'undo' => __( 'Undo', 'wpmozo-wishlist-lite-for-woocommerce' ), /* translators: %d: seconds left to undo the removal. */ 'seconds_left' => __( '%d sec', 'wpmozo-wishlist-lite-for-woocommerce' ) ) ) );

		if ( $this->needs_frontend_assets() ) {
			wp_enqueue_script( $this->plugin_name . '-public' );
		}
	}

	/**
	 * Whether this page is known to show a wishlist button or wishlist before it renders.
	 *
	 * A product loop can still turn up anywhere (a [products] shortcode in a widget, a
	 * page builder's shop module), so the render paths also call
	 * enqueue_frontend_assets(). Deciding here still matters: before WordPress 6.9 a
	 * classic theme prints a stylesheet enqueued mid-page in the footer, and a shop
	 * page can load its buttons over AJAX with none in the first render.
	 *
	 * @since     2.1.1
	 * @access    protected
	 * @return    bool
	 */
	protected function needs_frontend_assets() {
		$needed = is_woocommerce() || is_cart();

		// The modal render_cookies_products_modal() prints in the footer.
		if ( ! $needed && is_user_logged_in() && '1' === get_option( 'wpmozo_transfer_cookies_products' ) ) {
			$needed = '' !== $this->cookie_name && ! empty( $_COOKIE[ $this->cookie_name ] );
		}

		if ( ! $needed && is_singular() ) {
			$post   = get_queried_object();
			$needed = $post instanceof WP_Post && (
				has_shortcode( $post->post_content, 'wpmozo_wishlists' )
				|| has_shortcode( $post->post_content, 'wpmozo_add_to_wishlist_button' )
				|| has_block( 'wpmozo/wishlists', $post )
			);
		}

		/**
		 * Filters whether the frontend stylesheet and script load up front on this page.
		 *
		 * @since 2.1.1
		 *
		 * @param bool $needed
		 */
		return (bool) apply_filters( 'wpmozo_wishlist_load_frontend_assets', $needed );
	}

	/**
	 * Enqueue the frontend stylesheet and script from wherever a button or wishlist renders.
	 *
	 * Covers the pages needs_frontend_assets() can't predict. A block theme renders its
	 * template before wp_head, so these still reach the head, and since WordPress 6.9 a
	 * classic theme hoists a late stylesheet there too. Enqueuing before
	 * enqueue_styles() has registered the handle is fine: WordPress holds it until then.
	 *
	 * @since    2.1.1
	 */
	public function enqueue_frontend_assets() {
		wp_enqueue_style( $this->plugin_name . '-public' );
		wp_enqueue_script( $this->plugin_name . '-public' );
	}

	/**
	 * Markup for one wishlist product card.
	 *
	 * Shared by the shortcode's first render and the AJAX pagination render so the
	 * two can never drift. Extensions reuse it rather than replacing it: the
	 * wpmozo_wishlist_card_* filters inject premium columns (variation, quantity,
	 * saved price, select box, move-to-wishlist) at fixed anchors, and $read_only
	 * drops the owner-only remove control for shared/single-list views.
	 *
	 * @since     2.0.0
	 * @param     object    $wishlisted_product    Wishlisted-products row (product_id, wishlist_id, price).
	 * @param     bool      $read_only             Hide owner-only controls (shared views). Default false.
	 * @return    string
	 */
	public function wishlisted_product_row( $wishlisted_product, $read_only = false ) {
		$_product = wc_get_product( $wishlisted_product->product_id );
		if ( ! $_product ) {
			return '';
		}

		static $delete_icon = null;
		if ( null === $delete_icon ) {
			ob_start();
			include plugin_dir_path( __FILE__ ) . 'assets/images/delete.svg';
			$delete_icon = ob_get_clean();
		}

		$product_id  = intval( $wishlisted_product->product_id );
		$wishlist_id = intval( $wishlisted_product->wishlist_id );
		$add_to_cart = do_shortcode( '[add_to_cart id="' . $product_id . '" style="" show_price="false"]' );
		$add_to_cart = apply_filters( 'wpmozo_wishlist_card_add_to_cart', $add_to_cart, $wishlisted_product, $read_only );

		// get_image() returns WC's placeholder for an imageless product, but a store
		// can filter the placeholder away — keep an empty box so the row still lines
		// up with its neighbours instead of collapsing the image column.
		$image_html = $_product->get_image( 'woocommerce_thumbnail', array(), true );
		if ( '' === trim( (string) $image_html ) ) {
			$image_html = '<span class="wpmozo_wishlisted_product_no_image" aria-hidden="true"></span>';
		}

		$stock_status = wpmozo_wishlist()->is_product_in_stock( $_product )
			? '<span class="wpmozo_wishlisted_product_in_stock">' . esc_html__( 'In stock', 'wpmozo-wishlist-lite-for-woocommerce' ) . '</span>'
			: '<span class="wpmozo_wishlisted_product_out_of_stock">' . esc_html__( 'Out of stock', 'wpmozo-wishlist-lite-for-woocommerce' ) . '</span>';

		$price_drop = $this->price_drop_badge( $wishlisted_product, $_product );

		// Owner-only, so a shared/read-only view drops it.
		$remove_button = '';
		if ( ! $read_only ) {
			$remove_button = sprintf(
				'<button type="button" class="wpmozo_remove_wishlisted_product" aria-label="%1$s" title="%1$s">%2$s</button>',
				esc_attr__( 'Remove from wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ),
				wp_kses( $delete_icon, wpmozo_wishlist()->get( 'allowed_html_tags' ) )
			);
		}

		// Extension anchors — Pro fills these to add its premium columns (select box,
		// variation, saved price, quantity, move-to-wishlist) without replacing this
		// renderer. All empty in Lite, so the card renders exactly as before.
		$root_attributes = apply_filters( 'wpmozo_wishlist_card_root_attributes', '', $wishlisted_product, $read_only );
		$root_class      = apply_filters( 'wpmozo_wishlist_card_root_class', '', $wishlisted_product, $read_only );
		$before_image    = apply_filters( 'wpmozo_wishlist_card_before_image', '', $wishlisted_product, $read_only );
		$after_title     = apply_filters( 'wpmozo_wishlist_card_after_title', '', $wishlisted_product, $read_only );
		$before_price    = apply_filters( 'wpmozo_wishlist_card_before_price', '', $wishlisted_product, $read_only );
		$after_price     = apply_filters( 'wpmozo_wishlist_card_after_price', '', $wishlisted_product, $read_only );
		$extra_actions   = apply_filters( 'wpmozo_wishlist_card_actions', '', $wishlisted_product, $read_only );

		return sprintf(
			'<div data-product_id="%7$s" data-wishlist_id="%8$s"%10$s class="wpmozo_wishlisted_product%11$s">
				%12$s<div class="wpmozo_wishlisted_product_image"><a href="%3$s" target="_blank">%1$s</a></div>
				<h4 class="wpmozo_wishlisted_product_title"><a href="%3$s" target="_blank">%2$s</a>%13$s</h4>
				%14$s<div class="wpmozo_wishlisted_product_current_price">%4$s%9$s</div>
				%15$s<div class="wpmozo_wishlisted_product_stock_status">%5$s</div>
				<div class="wpmozo_wishlisted_product_actions">
					%6$s
					%16$s
					%17$s
				</div>
			</div>',
			wp_kses_post( $image_html ),
			esc_html( get_the_title( $product_id ) ),
			esc_url( get_permalink( $product_id ) ),
			wp_kses_post( $_product->get_price_html() ),
			wp_kses_post( $stock_status ),
			wp_kses_post( $add_to_cart ),
			$product_id,
			$wishlist_id,
			$price_drop,
			$root_attributes,
			$root_class,
			$before_image,
			$after_title,
			$before_price,
			$after_price,
			$extra_actions,
			$remove_button
		);
	}

	/**
	 * Inline style rules for the price-drop badge's colour/size settings.
	 *
	 * Each override is emitted only when set, so a blank field keeps the colour and
	 * size the stylesheet ships. Shared (protected) so an extension with its own
	 * add_inline_styles() gets the same rules.
	 *
	 * @since     2.0.0
	 * @access    protected
	 * @param     mixed    $plugin_option    The saved settings array.
	 * @return    array    Style rules to append.
	 */
	protected function price_drop_inline_styles( $plugin_option ) {
		if ( ! is_array( $plugin_option ) ) {
			return array();
		}

		$styles      = array();
		$badge_font = isset( $plugin_option['price_drop_badge_font_size'] ) ? trim( $plugin_option['price_drop_badge_font_size'] ) : '';
		$badge_color = isset( $plugin_option['price_drop_badge_text_color'] ) ? esc_attr( $plugin_option['price_drop_badge_text_color'] ) : '';

		$badge_decl = '';
		if ( '' !== $badge_font && preg_match( '/^[0-9]+(\.[0-9]+)?(px|pt|pc|em|rem|vh|vw|%)$/', $badge_font ) ) {
			$badge_decl .= 'font-size:' . $badge_font . ';';
			array_push( $styles, '.wpmozo_wishlist_enabled .wpmozo_wishlisted_product_price_drop .wpmozo_price_drop_arrow{width: ' . $badge_font . '; height:'. $badge_font .'}' );
		}
		if ( '' !== $badge_color ) {
			$badge_decl .= 'color:' . $badge_color . ';';
			array_push( $styles, '.wpmozo_wishlist_enabled .wpmozo_wishlisted_product_price_drop .wpmozo_price_drop_arrow{stroke: ' . $badge_color . ';}' );
		}
		if ( '' !== $badge_decl ) {
			array_push( $styles, '.wpmozo_wishlist_enabled .wpmozo_wishlisted_product .wpmozo_wishlisted_product_price_drop span {' . $badge_decl . '}' );
		}

		return $styles;
	}

	/**
	 * Inline style rules for the undo notice's colour and size settings.
	 *
	 * Reads the stored settings rather than get_single_option(), so only real
	 * customisations are printed: a field left at its default is never stored.
	 * The body prefix puts them above the stylesheet's own rules, its phone-width
	 * font size included. Shared (protected) so Pro's add_inline_styles() gets
	 * the same rules.
	 *
	 * @since     2.1.0
	 * @access    protected
	 * @param     mixed    $plugin_option    The saved settings array.
	 * @return    array    Style rules to append.
	 */
	protected function undo_notice_inline_styles( $plugin_option ) {
		if ( ! is_array( $plugin_option ) ) {
			return array();
		}

		$bar    = 'body .wpmozo_wishlist_undo_bar';
		$button = $bar . ' .wpmozo_wishlist_undo_button';
		$rules  = array(
			// The stylesheet frosts whatever colour this variable holds.
			'undo_notice_background_color'        => array( $bar, '--wpmozo-undo-bg' ),
			'undo_notice_text_color'              => array( $bar, 'color' ),
			'undo_notice_font_size'               => array( $bar, 'font-size' ),
			'undo_notice_icon_color'              => array( $bar . ' .wpmozo_wishlist_undo_icon', 'color' ),
			'undo_notice_button_background_color' => array( $button, 'background' ),
			'undo_notice_button_text_color'       => array( $button, 'color' ),
			// The countdown is sized in ems off this too, which keeps it the button's height.
			'undo_notice_button_font_size'        => array( $button . ',' . $bar . ' .wpmozo_wishlist_undo_countdown', 'font-size' ),
		);

		$styles = array();
		foreach ( $rules as $option => $rule ) {
			list( $selector, $property ) = $rule;
			$value = isset( $plugin_option[ $option ] ) ? trim( $plugin_option[ $option ] ) : '';

			// Saving only runs these through sanitize_text_field(), which lets a ; or }
			// through, so anything that isn't plainly a size or a colour is dropped.
			$valid = 'font-size' === $property
				? preg_match( '/^[0-9]+(\.[0-9]+)?(px|pt|pc|em|rem|vh|vw|%)$/', $value )
				: preg_match( '/^[#a-z0-9(),.%\s]+$/i', $value );

			if ( $valid ) {
				$styles[] = $selector . '{' . $property . ':' . $value . '}';
			}
		}

		return $styles;
	}

	/**
	 * The price-drop badge for a wishlist row, or '' when there is no drop.
	 *
	 * The row keeps the price captured when the product was saved, so a lower
	 * current price means it got cheaper since. Simple products only — a variable
	 * product's saved price is a "from" figure that shifts with which variations
	 * are in stock, so it would flag false drops.
	 *
	 * Shared (protected) so an extension that renders its own card markup gets the
	 * same badge instead of reimplementing it.
	 *
	 * @since     2.0.0
	 * @access    protected
	 * @param     object        $wishlisted_product    Wishlisted-products row.
	 * @param     WC_Product    $_product              The resolved product.
	 * @return    string
	 */
	protected function price_drop_badge( $wishlisted_product, $_product ) {
		if ( 'on' !== wpmozo_wishlist()->get_single_option( 'enable_price_drop_badge' ) ) {
			return '';
		}

		$saved_price = isset( $wishlisted_product->price ) ? (float) $wishlisted_product->price : 0;
		if ( ! $_product->is_type( 'simple' ) || $saved_price <= 0 ) {
			return '';
		}

		$current_price = (float) $_product->get_price();
		if ( $current_price <= 0 || $current_price >= $saved_price ) {
			return '';
		}

		$badge_label = wpmozo_wishlist()->get_single_option( 'price_drop_badge_text' );
		$drop_arrow   = '<svg class="wpmozo_price_drop_arrow" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v13M6 12l6 6 6-6"/></svg>';

		return sprintf(
			'<div class="wpmozo_wishlisted_product_price_drop">%1$s<span class="wpmozo_price_drop_text">%2$s %3$s</span></div>',
			$drop_arrow,
			esc_html( $badge_label ),
			wp_kses_post( wc_price( $saved_price - $current_price ) )
		);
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

		$wishlist_button_position_loop = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_loop' );
		$wishlist_button_position_loop = apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );

		if ( 'after_thumbnail' === $wishlist_button_position_loop ) {
			$wishlist_button_image_position_loop = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_on_image_loop' );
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

		// Price-drop badge: font size and text colour. Each override is emitted only
		// when set, so a blank field keeps the stylesheet default.
		$styles = array_merge( $styles, $this->price_drop_inline_styles( $plugin_option ) );
		$styles = array_merge( $styles, $this->undo_notice_inline_styles( $plugin_option ) );

		// On the frontend stylesheet's own handle, so the CSS prints wherever that does,
		// including the pages where a render path enqueues it late, and nowhere else.
		if ( ! empty( $styles ) ) {
			wp_add_inline_style( $this->plugin_name . '-public', esc_html( implode( '', $styles ) ) );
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
        	$button_position = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_single' );
        	array_push( $classes, 'wpmozo_wishlist_button_' . $button_position  );
        }

        if ( 'on' === wpmozo_wishlist()->get_single_option( 'remove_from_wishlist' ) ) {
			array_push( $classes, 'wpmozo_wishlist_secondary_click_enabled' );
		}

		// Pro appends its multiple-wishlist body classes here.
		return apply_filters( 'wpmozo_wishlist_body_classes', array_merge( $class, $classes ) );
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
        	$product = wc_get_product( get_the_ID() );  // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- WooCommerce's global, populated not defined.
    	}

    	if ( $product ) {
    		$wishlist_button_position_single = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_single' );
			$wishlist_button_position_single = apply_filters( 'wpmozo_wishlist_button_position_single', $wishlist_button_position_single );

			switch ( $wishlist_button_position_single ) {
				case 'before_add_to_cart':
					if ( $product->is_in_stock() ) {
						add_action( 'woocommerce_before_add_to_cart_button', array( $this, 'product_wishlist_button' ), 10 );
					} else {
						if ( wpmozo_wishlist()->is_using_block_template( 'single-product' ) ) {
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
						if ( wpmozo_wishlist()->is_using_block_template( 'single-product' ) ) {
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
		
		$wishlist_button_position_loop = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_loop' );
		$wishlist_button_position_loop = apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );

		// Both sets go on whatever the theme or archive template. Product Collection and
		// Products blocks can sit on any page, classic themes included, and block themes
		// still render classic loops from a [products] shortcode or a page builder widget.
		// Where WooCommerce fires the classic hooks around block products itself, the block
		// callbacks take ours back off first (see remove_classic_loop_hooks()).
		switch ( $wishlist_button_position_loop ) {
			case 'after_thumbnail':
				add_filter( 'render_block_woocommerce/product-image', array( $this, 'wishlist_on_image' ), 10, 3 );
				add_action( 'woocommerce_before_shop_loop_item', array( $this, 'wishlist_button' ), 9, 3 );
				break;

			case 'before_add_to_cart':
				add_filter( 'render_block_woocommerce/product-button', array( $this, 'wishlist_before_add_to_cart' ), 10, 3 );
				add_action( 'woocommerce_after_shop_loop_item', array( $this, 'wishlist_button' ), 9, 3 );
				break;

			case 'after_add_to_cart':
				add_filter( 'render_block_woocommerce/product-button', array( $this, 'wishlist_after_add_to_cart' ), 10, 3 );
				add_action( 'woocommerce_after_shop_loop_item', array( $this, 'wishlist_button' ), 11, 3 );
				break;

			default:
				break;
		}
	}

	/**
	 * Take the classic loop hooks off when the block belongs to an inherited product loop.
	 *
	 * On a blockified shop or product taxonomy page, WooCommerce's
	 * ArchiveProductTemplatesCompatibility marks every block of a Product Collection (or
	 * Products block) that inherits the query with isInherited, then fires
	 * woocommerce_before_shop_loop_item and woocommerce_after_shop_loop_item around each
	 * product once its blocks have rendered. The block filter has added the button by
	 * then. The hooks stay off for the rest of the request, as WooCommerce's own loop
	 * callbacks do there.
	 *
	 * @since     2.1.1
	 * @access    protected
	 * @param     array    $block    The parsed block being rendered.
	 */
	protected function remove_classic_loop_hooks( $block ) {
		if ( empty( $block['attrs']['isInherited'] ) ) {
			return;
		}

		remove_action( 'woocommerce_before_shop_loop_item', array( $this, 'wishlist_button' ), 9 );
		remove_action( 'woocommerce_after_shop_loop_item', array( $this, 'wishlist_button' ), 9 );
		remove_action( 'woocommerce_after_shop_loop_item', array( $this, 'wishlist_button' ), 11 );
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

			$this->remove_classic_loop_hooks( $block );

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

			$this->remove_classic_loop_hooks( $block );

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

			$this->remove_classic_loop_hooks( $block );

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
	 * woocommerce_product_thumbnails: the product page's button, on its main image.
	 *
	 * The hook runs inside the gallery's slide wrapper, which FlexSlider turns into a
	 * strip that slides along, so product-image.js lifts the button out onto the
	 * gallery itself and moves it below a zoom icon or sale badge in its corner.
	 *
	 * @since    2.1.0
	 */
	public function product_image_wishlist_button() {
		$position = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_single' );
		$position = apply_filters( 'wpmozo_wishlist_button_position_single', $position );

		if ( 'on_product_image' !== $position ) {
			return;
		}

		$this->on_product_image = true;
		$button 				= $this->wishlist_button( false, 0, false );
		$this->on_product_image = false;

		if ( ! $button ) {
			return;
		}

		$js = WPMOZO_WISHLIST_PATH . 'public/assets/js/product-image.min.js';
		wp_enqueue_script(
			WPMOZO_WISHLIST_SLUG . '-product-image',
			WPMOZO_WISHLIST_URL . 'public/assets/js/product-image.min.js',
			array( 'jquery' ),
			file_exists( $js ) ? filemtime( $js ) : WPMOZO_WISHLIST_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		echo wp_kses(
			sprintf(
				'<div class="wpmozo_product_image_wishlist wpmozo_product_image_wishlist_%1$s">%2$s</div>',
				esc_attr( $this->product_image_corner() ),
				$button
			),
			wpmozo_wishlist()->get( 'allowed_html_tags' )
		);
	}

	/**
	 * The corner of the product image the button goes in.
	 *
	 * @since    2.1.0
	 * @access   protected
	 * @return   string    top_left or top_right.
	 */
	protected function product_image_corner() {
		return 'top_left' === wpmozo_wishlist()->get_single_option( 'wishlist_button_position_on_image_single' ) ? 'top_left' : 'top_right';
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

		$this->enqueue_frontend_assets();

		$classes 	= array();
		$echo		= (bool) $echo;
		$loop 		= '' === $loop ? true : (bool) $loop;

		array_push( $classes, 'wpmozo_add_to_wishlist_button' );

		if ( $loop ) {
			$wishlist_button_position_loop = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_loop' );
			$wishlist_button_position_loop = apply_filters( 'wpmozo_wishlist_button_position_loop', $wishlist_button_position_loop );
			if ( 'after_thumbnail' === $wishlist_button_position_loop && ! is_cart() ) {
				array_push( $classes, 'wpmozo_wishlist_button_on_image' );
			}
		}

		// Not the loop's on-image class: the loop's Position on Image prints its corner
		// for every button carrying that one.
		if ( ! $loop && $this->on_product_image ) {
			array_push( $classes, 'wpmozo_product_image_button' );
		}

		if ( $echo ) {
			echo wp_kses( $this->add_to_wishlist_button( $product_id, $classes, $loop ), wpmozo_wishlist()->get('allowed_html_tags') );
		} else {
			return wp_kses( $this->add_to_wishlist_button( $product_id, $classes, $loop ), wpmozo_wishlist()->get('allowed_html_tags') );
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
	protected function add_to_wishlist_button( $product_id = 0, $classes = array(), $loop = true ) {
		$product_id 	= intval( $product_id );
		$is_wishlisted 	= $this->is_wishlisted( $product_id );

		$wishlist_text  = sprintf(
			// translators: %s: Add to Wishlist Custom Text
			esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
			wpmozo_wishlist()->get_single_option( 'add_to_wishlist_text' )
		);

		$wishlist_text  = apply_filters( 'wpmozo_add_to_wishlist_text', $wishlist_text );
		$title_text 	= $wishlist_text;

		$loop 			= '' === $loop ? true : (bool) $loop;
		$hook 			= $loop ? 'loop' : 'single';

		$button_type 	= wpmozo_wishlist()->get_single_option( "wishlist_button_type_{$hook}" );
		$button_type 	= apply_filters( "wpmozo_wishlist_button_type_{$hook}", $button_type );

		// The cart row is rendered through the loop path but has a control of its own,
		// since a cart line has less room than a product tile.
		if ( is_cart() ) {
			$button_type = wpmozo_wishlist()->get_single_option( 'wishlist_button_type_cart' );
			$button_type = apply_filters( 'wpmozo_wishlist_button_type_cart', $button_type );
		}

		// On the product image it's always the icon; text would sit over the photo.
		if ( ! $loop && $this->on_product_image ) {
			$button_type = 'icon';
		}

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
				wpmozo_wishlist()->get_single_option( 'move_to_wishlist_text' )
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

		if ( 'on' === wpmozo_wishlist()->get_single_option( 'enable_wishlist_on_login' ) && ! is_user_logged_in() ) {
			$show_wishlisted = false;
		}

		if ( $is_wishlisted && ! is_cart() && $show_wishlisted ) {
			$wishlist_text = sprintf(
				// translators: %s: Wishlisted Custom Text
				esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
				wpmozo_wishlist()->get_single_option( 'added_to_wishlist_text' )
			);
			
			array_push( $classes, 'wpmozo_wishlisted' );
			$title_text = $wishlist_text;

			if ( 'on' === wpmozo_wishlist()->get_single_option( 'remove_from_wishlist' ) ) {
				$title_text = wpmozo_wishlist()->get_single_option( 'remove_from_wishlist_text' );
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
		$wishlist_id 	= wpmozo_wishlist()->get( 'default_wishlist' );
		$query_args 	= array(
			'add_to_wishlist' => absint( $product_id ),
			'wishlist_id'     => absint( $wishlist_id ),
		);

		if ( $is_wishlisted && 'on' === wpmozo_wishlist()->get_single_option( 'remove_from_wishlist' ) ) {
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
			wp_kses( $wishlist_text, wpmozo_wishlist()->get('allowed_html_tags') )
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
				wp_kses( $button, wpmozo_wishlist()->get('allowed_html_tags') )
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

		if ( 'after_remove' !== $this->cart_button_position() ) {
			return $remove;
		}

		if ( is_cart() && ! wp_doing_ajax() ) {
			$cart_item = $woocommerce->cart->get_cart()[$cart_item_key];

			if ( is_array( $cart_item ) ) {
				$remove .= $this->cart_row_button( $cart_item['product_id'], $cart_item_key );
			}
		}

		return $remove;
	}

	/**
	 * The same button under the product's name instead of beside the remove cross.
	 *
	 * @since    2.0.0
	 * @access   public
	 * @param 	 array 	 $cart_item
	 * @param 	 string  $cart_item_key
	 */
	public function move_to_wishlist_button_after_name( $cart_item, $cart_item_key ) {
		if ( 'after_name' !== $this->cart_button_position() ) {
			return;
		}

		if ( ! is_cart() || wp_doing_ajax() || ! is_array( $cart_item ) ) {
			return;
		}

		echo wp_kses( $this->cart_row_button( $cart_item['product_id'], $cart_item_key ), wpmozo_wishlist()->get('allowed_html_tags') );
	}

	/**
	 * A cart row's button, carrying its line's key.
	 *
	 * The button only knows the parent product, and a variation's line can't be found
	 * from that, because the line's hash includes the variation. The key goes under the
	 * same attribute the Cart block puts on its rows, so frontend.js reads either one.
	 *
	 * @since    2.1.0
	 * @access   protected
	 * @param    integer    $product_id
	 * @param    string     $cart_item_key
	 * @return   string
	 */
	protected function cart_row_button( $product_id, $cart_item_key ) {
		$button = new WP_HTML_Tag_Processor( (string) $this->wishlist_button( true, $product_id, false ) );

		if ( $button->next_tag( array( 'class_name' => 'wpmozo_add_to_wishlist_button' ) ) ) {
			$button->set_attribute( 'data-cart-item-key', $cart_item_key );
		}

		return $button->get_updated_html();
	}

	/**
	 * Where the cart row's button goes, or 'none' to leave the row alone.
	 *
	 * Public since 2.1.0, for the Cart block integration.
	 *
	 * @since     2.0.0
	 * @access    public
	 * @return    string
	 */
	public function cart_button_position() {
		$position = wpmozo_wishlist()->get_single_option( 'wishlist_button_position_cart' );

		return apply_filters( 'wpmozo_wishlist_button_position_cart', $position );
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
		$table 		= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );
		$user_id 	= wpmozo_wishlist()->get( 'current_user' );

		if ( is_integer( $user_id ) ) {
			$user_id 	= intval( $user_id );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$id 	 	= $wpdb->get_var(
				$wpdb->prepare(
					"SELECT `id` FROM %i WHERE `product_id` = %d AND `user_id` = %d",
	        		$table,
	        		$product_id,
					$user_id
				)
			);
		} else if ( ! is_bool( $user_id ) ) {
			$user_id = sanitize_text_field( $user_id );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$id = $wpdb->get_var(
				$wpdb->prepare(
					"SELECT `id` FROM %i WHERE `product_id` = %d AND `cookie_id` = %s",
	        		$table,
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

		if ( 'on' === wpmozo_wishlist()->get_single_option( 'enable_wishlist_on_login' ) && ! is_user_logged_in() ) {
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

		$user_id 			= wpmozo_wishlist()->get( 'current_user', array( 'create' => true ) );
		$is_wishlisted 		= $this->is_wishlisted( $product_id );
		$move_to_wishlist 	= isset( $_POST['move_to_wishlist'] ) && 'yes' === sanitize_text_field( wp_unslash( $_POST['move_to_wishlist'] ) ) ? true : false;
		$cart_item_key 		= isset( $_POST['cart_item_key'] ) ? sanitize_key( wp_unslash( $_POST['cart_item_key'] ) ) : '';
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
					wpmozo_wishlist()->get_single_option( 'added_to_wishlist_text' )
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
					'notification'   		=> $this->notification( wpmozo_wishlist()->get_single_option( 'added_to_wishlist_notification_text' ), $product_id ),
					'wishlisted_text'		=> $wishlist_text,
					'wishlisted_title_text' => $wishlisted_title_text
				);

				if ( 'on' === wpmozo_wishlist()->get_single_option( 'remove_from_wishlist' ) ) {
					$result['remove_from_wishlist_title_text'] = wpmozo_wishlist()->get_single_option( 'remove_from_wishlist_text' );
				}

				if ( $move_to_wishlist ) {
					$result['removed'] 	= $this->remove_moved_cart_line( $product_id, $cart_item_key );
				}
			}
		} else {
			$wishlist_text = sprintf(
				// translators: %s: Wishlisted Custom Text
				esc_html__( '%s', 'wpmozo-wishlist-lite-for-woocommerce' ), // phpcs:ignore WordPress.WP.I18n.NoEmptyStrings
				wpmozo_wishlist()->get_single_option( 'added_to_wishlist_text' )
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
				'notification'   		=> $this->notification( wpmozo_wishlist()->get_single_option( 'already_in_wishlist_notification_text' ), $product_id ),
				'wishlisted_text'		=> $wishlist_text,
				'wishlisted_title_text' => $wishlisted_title_text
			);


			if ( 'on' === wpmozo_wishlist()->get_single_option( 'remove_from_wishlist' ) ) {
				$result['remove_from_wishlist_title_text'] = wpmozo_wishlist()->get_single_option( 'remove_from_wishlist_text' );
			}

			if ( $move_to_wishlist ) {
				$result['removed'] 	= $this->remove_moved_cart_line( $product_id, $cart_item_key );
			}
		}

		wp_send_json( $result );
	}

	/**
	 * Take a product moved to the wishlist out of the cart.
	 *
	 * Both carts send the line's key, which also finds a variation's line. Without one
	 * (a cached page from before 2.1.0, or a button a filter rebuilt) the line is looked
	 * up by its hash, which matches a simple product's line only.
	 *
	 * @since    2.1.0
	 * @access   protected
	 * @param    integer    $product_id
	 * @param    string     $cart_item_key    The line's key, or '' when unknown.
	 * @return   bool
	 */
	protected function remove_moved_cart_line( $product_id, $cart_item_key = '' ) {
		$cart_item = '' !== $cart_item_key ? WC()->cart->get_cart_item( $cart_item_key ) : array();

		// Only ever the line of the product being moved, whatever key was sent.
		if ( empty( $cart_item ) || absint( $cart_item['product_id'] ) !== absint( $product_id ) ) {
			$cart_item_key = WC()->cart->find_product_in_cart( WC()->cart->generate_cart_id( $product_id ) );
		}

		return $cart_item_key ? WC()->cart->remove_cart_item( $cart_item_key ) : false;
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
	protected function notification( $message = '', $product_id = 0 ) {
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
			isset( $image ) ? wp_kses( $image, wpmozo_wishlist()->get('allowed_html_tags') ) : '',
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
	protected function destroy_cookie() {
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
	 * Delete guest wishlists whose cookie has expired.
	 *
	 * Nothing can tell the server that a cookie is gone — a guest who cleared their
	 * browser looks the same as one who has not been back. But create_user() issues
	 * the cookie once and never refreshes it, and the wishlist row is written in the
	 * same request, so `created_on` plus the configured duration is precisely when
	 * the guest lost access. After that the rows are unreachable and would otherwise
	 * accumulate forever. A day of grace covers clock differences.
	 *
	 * @since     2.0.0
	 * @access    public
	 * @return    int    Number of wishlists deleted.
	 */
	public function cleanup_expired_guest_wishlists() {
		// Pro declares cookie_duration; without Pro it isn't a field, so the fallback applies.
		$cookie_days = absint( wpmozo_wishlist()->get_single_option( 'cookie_duration', 30 ) );
		$cookie_days = $cookie_days > 0 ? $cookie_days : 30;
		$cutoff 	 = time() - ( ( $cookie_days + 1 ) * DAY_IN_SECONDS );

		global $wpdb;
		$wishlist_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
		$products_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );

		// created_on is stored as a unix timestamp in a varchar column, so compare numerically.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
		$expired = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT `id` FROM %i WHERE `user_id` = 0 AND `cookie_id` != '' AND CAST( `created_on` AS UNSIGNED ) < %d LIMIT 500",
				$wishlist_table,
				$cutoff
			)
		);

		if ( empty( $expired ) ) {
			return 0;
		}

		$expired 	  = array_map( 'absint', $expired );
		$placeholders = implode( ',', array_fill( 0, count( $expired ), '%d' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
		$wpdb->query(
			// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"DELETE FROM %i WHERE `wishlist_id` IN ($placeholders)",
				$products_table,
				...$expired
			)
		);

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
		$wpdb->query(
			// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
			$wpdb->prepare(
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				"DELETE FROM %i WHERE `id` IN ($placeholders)",
				$wishlist_table,
				...$expired
			)
		);

		return count( $expired );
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
	protected function create_wishlist( $user_id, $created_on, $wishlist_name = 'My Wishlist', $privacy = 'private', $status = 'published' ) {
		$cookie_id 	= ! is_user_logged_in() ? trim( sanitize_text_field( $user_id ) ) : '';
		$user_id 	= is_user_logged_in() ? intval( $user_id ) : 0;

		if ( 0 === $user_id && '' === $cookie_id ) {
			return false;
		}

		global $wpdb;
		$table 			= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
		$name  			= trim( sanitize_text_field( $wishlist_name ) );
		$privacy		= trim( sanitize_text_field( $privacy ) );
		$status			= trim( sanitize_text_field( $status ) );
		$created_on 	= trim( sanitize_text_field( $created_on ) );
		$is_default 	= '0';
		$wishlist_id 	= null;

		if ( is_user_logged_in() ) {
			$wishlists = wpmozo_wishlist()->get( 'wishlists',
				array(
					'user_id' => $user_id
				)
			);
			if ( empty( $wishlists ) ) {
				$is_default = '1';
			} else {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
				$wishlist_id = $wpdb->get_var(
					$wpdb->prepare(
						"SELECT `id` FROM %i WHERE `name` = %s AND `user_id` = %d",
		        		$table,
		        		$name,
						$user_id
					)
				);
			}
		} else {
			$wishlists = wpmozo_wishlist()->get( 'wishlists',
				array(
					'user_id' => $cookie_id
				)
			);
			if ( empty( $wishlists ) ) {
				$is_default = '1';
			} else {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
				$wishlist_id = $wpdb->get_var(
					$wpdb->prepare(
						"SELECT `id` FROM %i WHERE `name` = %s AND `cookie_id` = %s",
		        		$table,
		        		$name,
						$cookie_id
					)
				);
			}
		}
		
		if ( is_null( $wishlist_id ) ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$row = $wpdb->query(
				$wpdb->prepare(
					"INSERT INTO %i ( `name`, `user_id`, `cookie_id`, `privacy`, `status`, `is_default`, `created_on` ) VALUES ( %s, %d, %s, %s, %s, %s, %s )",
	        		$table,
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
	protected function add_product( $user_id, $wishlist_id, $product_id, $price, $added_on ) {
		$wishlist_id	= intval( $wishlist_id );
		$product_id 	= intval( $product_id );
		$product_name  	= sanitize_text_field( get_the_title( $product_id ) );
		$cookie_id 		= ! is_user_logged_in() ? trim( sanitize_text_field( $user_id ) ) : '';
		$user_id 		= is_user_logged_in() ? intval( $user_id ) : 0;

		if ( ( 0 === $user_id && '' === $cookie_id ) || 0 === $wishlist_id || 0 === $product_id ) {
			return false;
		}

		global $wpdb;
		$table  	= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );
		$price 		= floatval( $price );
		$added_on 	= sanitize_text_field( $added_on );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
		$row = (bool) $wpdb->query(
			$wpdb->prepare(
				"INSERT INTO %i ( `wishlist_id`, `user_id`, `cookie_id`, `product_id`, `product_name`, `price`, `added_on` ) VALUES ( %d, %d, %s, %d, %s, %f, %s )",
        		$table,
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
			'user_id'		=> wpmozo_wishlist()->get( 'current_user' ),
			'limit' 		=> $limit,
			'offset' 		=> $offset
		);

		$wishlisted_products = wpmozo_wishlist()->get( 'products', $args );

		if ( $wishlisted_products && ! is_null( $wishlisted_products ) ) {
			$products = '';
			foreach( $wishlisted_products as $wishlisted_product ) {
				$products .= $this->wishlisted_product_row( $wishlisted_product );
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
			'user_id' 	=> wpmozo_wishlist()->get( 'current_user' ),
		);
		$total_products = wpmozo_wishlist()->get( 'products_count', $args );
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

        $user_id 		= wpmozo_wishlist()->get( 'current_user' );
		$products_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );
		$rows_affected  = false;
        
        global $wpdb;

        $product_ids_placeholders = implode( ',', array_fill( 0, count( $product_ids ), '%d' ) );
		
		if ( is_integer( $user_id ) ) {
			$user_id = intval( $user_id );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$rows_affected = $wpdb->query(
				// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"DELETE FROM %i WHERE `user_id` = %d AND `product_id` IN ($product_ids_placeholders)",
					$products_table,
					$user_id,
					...$product_ids
				)
			);
		} else if ( ! is_bool( $user_id ) ) {
			$user_id = sanitize_text_field( $user_id );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$rows_affected = $wpdb->query(
				// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"DELETE FROM %i WHERE `cookie_id` = %s AND `product_id` IN ($product_ids_placeholders)",
					$products_table,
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
				wpmozo_wishlist()->get_single_option( 'add_to_wishlist_text' )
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
	        		'notification' 			=> $this->notification( wpmozo_wishlist()->get_single_option( 'removed_from_wishlist_notification_text' ) ),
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
			// Core's own hook, fired deliberately so the guest-to-user wishlist merge
			// runs on registration too.
			do_action( 'wp_login', $user->user_login, $user ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WordPress core hook.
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
			$wishlist_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
			$products_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );

			global $wpdb;

			// getting all the wishlists of current user while he was logged-in or not
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$wishlists = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT * FROM %i WHERE `user_id` = %d OR `cookie_id` = %s",
					$wishlist_table,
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
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$products = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT * FROM %i WHERE `user_id` = %d OR `cookie_id` = %s",
					$products_table,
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
				    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
				    $wpdb->query(
				    	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
				    	$wpdb->prepare(
					        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
					        "DELETE FROM %i WHERE `id` IN ($duplicate_products_placeholders)",
					        $products_table,
					        ...$duplicate_products
				    	)
				    );
				}
			}

			if ( ! empty( $wishlists ) && ! empty( $duplicate_wishlists ) ) {

			    // updating duplicate non logged-in wishlist id with logged-in wishlist id
			    foreach ( $duplicate_wishlists as $prev_id => $new_id ) {

			        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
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

			        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			        $wpdb->query( 
			        	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
			        	$wpdb->prepare(
				            // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
				            "DELETE FROM %i WHERE `id` IN ($duplicate_wishlists_placeholders)",
				            $wishlist_table,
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
				$products_table 		= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
				$wishlisted_products 	= $wpdb->get_results(
					$wpdb->prepare(
						"SELECT * FROM %i WHERE `user_id` = 0 AND `cookie_id` = %s",
						$products_table,
						$cookie_id
					),
					OBJECT_K
				);

				if ( $wishlisted_products ) {
					$this->enqueue_frontend_assets();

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
										$heading = wpmozo_wishlist()->get_single_option( 'guest_wishlist_modal_heading' );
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
										// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
										$wishlisted_products = $wpdb->get_results(
											$wpdb->prepare(
												"SELECT * FROM %i WHERE `user_id` = 0 AND `cookie_id` = %s",
												$products_table,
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
							<div class="wpmozo_wishlist_modal_close_icon"><?php echo wp_kses( $close, wpmozo_wishlist()->get('allowed_html_tags') ); ?></div>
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
	        $wishlist_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
			$products_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );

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

					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
					$products_rows = $wpdb->get_results(
						// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
					    $wpdb->prepare(
					        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					        "SELECT * FROM %i WHERE `cookie_id` = %s AND `product_id` IN ($product_ids_placeholder)",
					        $products_table,
					        $cookie_id,
					        ...$product_ids
					    ),
					    OBJECT_K
					);

					if ( ! empty( $products_rows ) ) {

					    $product_ids_to_update = array_map( 'intval', array_keys( $products_rows ) );

					    if ( ! empty( $product_ids_to_update ) ) {
					        $placeholders = implode( ',', array_fill( 0, count( $product_ids_to_update ), '%d' ) );

					        // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
					        $wpdb->query(
					        	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
					        	$wpdb->prepare(
					        		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					            	"UPDATE %i SET `user_id` = %d, `cookie_id` = '' WHERE id IN ($placeholders)",
					            	$products_table,
					            	$user_id,
					            	...$product_ids_to_update
					        	)
					    	);
					    }

					    $wishlist_ids_to_update = array_filter( array_map( 'intval', array_column( $products_rows, 'wishlist_id' ) ) );

					    if ( ! empty( $wishlist_ids_to_update ) ) {

					        $placeholders = implode( ',', array_fill( 0, count( $wishlist_ids_to_update ), '%d' ) );

					        $default_wishlist = wpmozo_wishlist()->get( 'default_wishlist', [
					            'user_id' => wpmozo_wishlist()->get( 'current_user' )
					        ] );

					        $unset_default = intval( $default_wishlist ) !== 0;

					        $set_clause = "`user_id` = %d, `cookie_id` = ''";

					        if ( $unset_default ) {
					            $set_clause .= ", `is_default` = '0'";
					        }

					        // phpcs:ignore PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
					        $wpdb->query(
					        	// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
					        	$wpdb->prepare(
					        		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare
						            "UPDATE %i SET $set_clause WHERE id IN ($placeholders)",
						            $wishlist_table,
						            $user_id,
						            ...$wishlist_ids_to_update
					        	)
					        );
					    }
					}

					$success = true;
					$message = wp_kses_post(
						wpmozo_wishlist()->get_single_option( 'guest_product_linked_successfully_message' )
					);

					break;

				case 'remove':
					// deleting duplicate products of non logged-in user
					// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
					$wpdb->query(
						// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber
						$wpdb->prepare(
							// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
							"DELETE FROM %i WHERE `cookie_id` = %s AND `product_id` IN ($product_ids_placeholder)",
							$products_table,
							$cookie_id,
							...$product_ids
						)
					);

					$success = true;
					$message = wp_kses_post(
						wpmozo_wishlist()->get_single_option( 'guest_product_removed_successfully_message' )
					);

					break;

				default:
					break;
			}

			// getting all the products of current user while he was not logged-in
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$products = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT * FROM %i WHERE `cookie_id` = %s",
					$products_table,
					$cookie_id
				),
				OBJECT_K
			);

			if ( ( is_array( $products ) && empty( $products ) ) || is_null( $products ) ) {
				update_option( 'wpmozo_transfer_cookies_products', '0' );
				// Through destroy_cookie() so the path matches the one the cookie was
				// set with. This runs on admin-ajax, so a setcookie() without a path
				// expires /wp-admin and leaves the real cookie sitting at /.
				$this->destroy_cookie();
				unset( $_COOKIE[ $this->cookie_name ] );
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
