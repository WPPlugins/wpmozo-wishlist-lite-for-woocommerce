<?php
/**
 * The public-facing shortcodes of the plugin.
 *
 * @since      1.0.0
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Shortcodes {

	/**
	 * The order number of the shortcode.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      object    	$order
	 */
	private $order = 0;

	/**
	 * Markup standing in for the shortcode's own product wrapper, or null.
	 *
	 * @since    2.0.1
	 * @access   protected
	 * @var      string|null
	 */
	protected $products_html = null;

	/**
	 * Product rows already fetched this request, keyed by query args.
	 *
	 * @since    2.0.1
	 * @access   protected
	 * @var      array
	 */
	protected $products_cache = array();

	public function wishlists( $atts ) {
		$atts = $this->share_column_atts( $atts );
		$atts = shortcode_atts(
			array(
				'all'						=> 'yes',
				'columns_desktop' 			=> '4',
				'columns_tablet'			=> '2',
				'columns_phone'				=> '1',
				'columns_gutter_desktop'	=> '30',
				'columns_gutter_tablet'		=> '30',
				'columns_gutter_phone'		=> '30',
			),
			$atts
		);

		if ( defined('REST_REQUEST') && REST_REQUEST ) {
        	return '';
    	}

		wpmozo_wishlist()->get_public_instance()->enqueue_frontend_assets();

		ob_start();

		$order_class = 'wpmozo_wishlists_' . $this->order;

		?>
		<div class="wpmozo_wishlists <?php echo esc_attr( $order_class ); ?>">
			<?php

			$limit 	= 15;
			$args 	= array(
				'user_id' 	=> wpmozo_wishlist()->get( 'current_user' ),
				'limit' 	=> $limit
			);
			$wishlisted_products 	= $this->get_products( $args );
			$total_products 		= wpmozo_wishlist()->get( 'products_count', $args );
			$total_pages 			= $total_products > 1 ? intval( ceil( $total_products / $limit ) ) : 1;
			if ( isset( $wishlisted_products ) && $wishlisted_products && ! is_null( $wishlisted_products ) ) {
				$this->emit_products( $wishlisted_products );
				?>
				<div class="wpmozo_wishlists_pagination_wrapper wpmozo_wishlisted_products_pagination_wrapper" data-total_pages="<?php echo intval( $total_pages ); ?>">
					<ul></ul>
				</div>
				<?php
			} else {
				$this->render_empty_wishlist();
			}
			?>
		</div>
		<?php
		$this->print_styles( $atts );
		$this->order++;

		$wishlists_html = ob_get_clean();

		return $wishlists_html;
	}

	/**
	 * Accept both spellings of the desktop column attributes.
	 *
	 * The core names them columns_desktop / columns_gutter_desktop, Pro's shortcode has
	 * always called them columns / columns_gutter. Each copies across to the other, so
	 * a [wpmozo_wishlists] written for either keeps its columns when Pro is switched on
	 * or off. The core's spelling wins when both are given.
	 *
	 * @since    2.1.0
	 * @access   protected
	 * @param    array|string    $atts    Raw shortcode attributes ('' when there are none).
	 * @return   array
	 */
	protected function share_column_atts( $atts ) {
		$atts = (array) $atts;

		foreach ( array( 'columns_desktop' => 'columns', 'columns_gutter_desktop' => 'columns_gutter' ) as $core => $pro ) {
			if ( isset( $atts[ $core ] ) ) {
				$atts[ $pro ] = $atts[ $core ];
			} elseif ( isset( $atts[ $pro ] ) ) {
				$atts[ $core ] = $atts[ $pro ];
			}
		}

		return $atts;
	}

	/**
	 * Empty-state markup for the wishlist, with a shop CTA.
	 *
	 * Shared (protected) so the core's own empty branch and Pro's forked views
	 * render the same thing — Pro's views used to print a bare "no products" line
	 * and missed the "Browse products" CTA the core added.
	 *
	 * @since    2.0.0
	 * @access   protected
	 */
	protected function render_empty_wishlist() {
		$shop_url = $this->empty_cta_url();
		?>
		<div class="wpmozo_wishlist_empty">
			<p class="wpmozo_wishlist_empty_text"><?php echo esc_html__( 'Your wishlist is empty.', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></p>
			<?php if ( $shop_url ) { ?>
				<a class="wpmozo_wishlist_empty_cta" href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html__( 'Browse products', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></a>
			<?php } ?>
		</div>
		<?php
	}

	/**
	 * Where the empty-state CTA points — the shop page unless the admin picked
	 * another page or gave a URL.
	 *
	 * Anything that doesn't resolve falls back to the shop page rather than to an
	 * empty string: a page deleted after it was selected would otherwise drop the
	 * CTA from the empty state altogether.
	 *
	 * @since    2.0.0
	 * @access   private
	 */
	private function empty_cta_url() {
		$target = wpmozo_wishlist()->get_single_option( 'empty_wishlist_cta_link' );
		$url    = '';

		if ( 'custom' === $target ) {
			$url = wpmozo_wishlist()->get_single_option( 'empty_wishlist_cta_url' );
		} elseif ( is_numeric( $target ) ) {
			$url = get_permalink( absint( $target ) );
		}

		if ( ! $url ) {
			$url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : '';
		}

		return $url;
	}

	// Protected, not private: Pro overrides this, and a private method would still
	// resolve to this one when called from emit_products() below.
	protected function wishlisted_products( $wishlisted_products, $read_only = false ) {
		foreach( $wishlisted_products as $wishlisted_product ) {
			// Card HTML is assembled with each dynamic part escaped inside wishlisted_product_row().
			echo wpmozo_wishlist()->get_public_instance()->wishlisted_product_row( $wishlisted_product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}

	/**
	 * The cards, or whatever the block put in their place.
	 *
	 * The block renders its cards as a child block so core's grid layout support can
	 * own them — layout CSS is bound to a block's first tag, so the grid has to be a
	 * block root. The shortcode leaves $products_html null and keeps its own wrapper.
	 *
	 * @since    2.0.1
	 * @access   protected
	 */
	protected function emit_products( $wishlisted_products, $read_only = false ) {
		if ( null !== $this->products_html ) {
			echo $this->products_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- rendered inner blocks.
			return;
		}
		?>
		<div class="wpmozo_wishlisted_products_wrapper">
			<?php $this->wishlisted_products( $wishlisted_products, $read_only ); ?>
		</div>
		<?php
	}

	/**
	 * Hand the shortcode the markup to use instead of its own product wrapper.
	 *
	 * A setter rather than a shortcode attribute: attributes come from post content,
	 * and this value is raw markup.
	 *
	 * @since    2.0.1
	 */
	public function set_products_html( $html ) {
		$this->products_html = $html;
	}

	/**
	 * The product rows the current request is showing, cached for the request.
	 *
	 * The child block and its parent both need them — the child to render the cards,
	 * the parent for the empty state and the page count — and they render as two
	 * separate callbacks against this one instance.
	 *
	 * @since    2.0.1
	 * @access   protected
	 */
	protected function get_products( $args ) {
		$key = md5( (string) wp_json_encode( $args ) );

		if ( ! array_key_exists( $key, $this->products_cache ) ) {
			$this->products_cache[ $key ] = wpmozo_wishlist()->get( 'products', $args );
		}

		return $this->products_cache[ $key ];
	}

	/**
	 * Just the cards for whatever this request is showing, for the child block.
	 *
	 * Pro overrides this: it has the endpoint view and the wishlists index, where the
	 * core only ever shows the one wishlist.
	 *
	 * @since    2.0.1
	 * @return   string
	 */
	public function products_html_for_current_view() {
		$products = $this->get_products(
			array(
				'user_id' => wpmozo_wishlist()->get( 'current_user' ),
				'limit'   => 15,
			)
		);

		if ( empty( $products ) ) {
			return '';
		}

		ob_start();
		$this->wishlisted_products( $products );

		return ob_get_clean();
	}

	private function print_styles( $atts ) {
		// When the block supplied the cards they sit in a child block whose root is the
		// grid, and core generates that CSS from the layout support. These rules size
		// cards with !important widths and would win, so none of them belong there.
		if ( null !== $this->products_html ) {
			return;
		}

		$columns = array(
			'desktop' => intval( $atts['columns_desktop'] ),
			'tablet' => intval( $atts['columns_tablet'] ),
			'phone' => intval( $atts['columns_phone'] ),
		);

		$columns_gutter = array(
			'desktop' => intval( $atts['columns_gutter_desktop'] ),
			'tablet' => intval( $atts['columns_gutter_tablet'] ),
			'phone' => intval( $atts['columns_gutter_phone'] ),
		);

		$breakpoints 	= array( 'desktop', 'tablet', 'phone' );
		$width 			= array();
		foreach( $breakpoints as $breakpoint ) {
			if ( 1 === absint( $columns[$breakpoint] ) ) {
				$width[$breakpoint] = '100%';
			} else {
				$divided_width 	= 100 / absint( $columns[$breakpoint] );
				if ( 0.0 !== floatval( $columns_gutter[$breakpoint] ) ) {
					$gutter = floatval( ( floatval( $columns_gutter[$breakpoint] ) * ( absint( $columns[$breakpoint] ) - 1 ) ) / absint( $columns[$breakpoint] ) );
					$width[$breakpoint] = 'calc(' . $divided_width . '% - ' . $gutter . 'px)';
				} else {
					$width[$breakpoint] = $divided_width . '%';
				}
			}
		}

		$order_class 	= 'wpmozo_wishlists_' . $this->order;
		$desktop_styles = '@media only screen and ( min-width: 981px ) {';
		$tablet_styles	= '@media only screen and ( min-width: 768px ) and ( max-width: 980px ) {';
		$phone_styles 	= '@media only screen and ( max-width: 767px ) {';

		foreach ( $columns as $device => $cols ) {
			if ( 'desktop' === $device ) {
				$desktop_styles .= sprintf(
					'.%1$s .wpmozo_wishlisted_product {
						width: %2$s !important;
						margin-bottom: %3$spx;
					}',
					esc_html( $order_class ),
					esc_attr( $width['desktop'] ),
					floatval( $columns_gutter['desktop'] )
	            );
				$desktop_styles .= sprintf(
					'.%1$s .wpmozo_wishlisted_product:not(:nth-child(%2$sn+%2$s)) {
						margin-right: %3$spx;
					}',
					esc_html( $order_class ),
					absint( $cols ),
					floatval( $columns_gutter['desktop'] )
	            );
				$desktop_styles .= sprintf(
					'.%1$s .wpmozo_wishlisted_product:nth-child(%2$sn+1) {
						clear: left;
					}',
					esc_html( $order_class ),
					absint( $cols )
	            );
			} else if ( 'tablet' === $device ) {
				$tablet_styles .= sprintf(
					'.%1$s .wpmozo_wishlisted_product {
						width: %2$s !important;
						margin-bottom: %3$spx;
					}',
					esc_html( $order_class ),
					esc_attr( $width['tablet'] ),
					floatval( $columns_gutter['tablet'] )
	            );
				$tablet_styles .= sprintf(
					'.%1$s .wpmozo_wishlisted_product:not(:nth-child(%2$sn+%2$s)) {
						margin-right: %3$spx;
					}',
					esc_html( $order_class ),
					absint( $cols ),
					floatval( $columns_gutter['tablet'] )
	            );
				$tablet_styles .= sprintf(
					'.%1$s .wpmozo_wishlisted_product:nth-child(%2$sn+1) {
						clear: left;
					}',
					esc_html( $order_class ),
					absint( $cols )
	            );
			} else if ( 'phone' === $device ) {
				$phone_styles .= sprintf(
					'.%1$s .wpmozo_wishlisted_product {
						width: %2$s !important;
						margin-bottom: %3$spx;
					}',
					esc_html( $order_class ),
					esc_attr( $width['phone'] ),
					floatval( $columns_gutter['phone'] )
	            );
				$phone_styles .= sprintf(
					'.%1$s .wpmozo_wishlisted_product:not(:nth-child(%2$sn+%2$s)) {
						margin-right: %3$spx;
					}',
					esc_html( $order_class ),
					absint( $cols ),
					floatval( $columns_gutter['phone'] )
	            );
				$phone_styles .= sprintf(
					'.%1$s .wpmozo_wishlisted_product:nth-child(%2$sn+1) {
						clear: left;
					}',
					esc_html( $order_class ),
					absint( $cols )
	            );
			}
		}

		$desktop_styles .= '}';
		$tablet_styles 	.= '}';
		$phone_styles 	.= '}';

		$styles = $desktop_styles . $tablet_styles . $phone_styles;
		$styles = esc_html( $styles );

		if ( ! empty( $styles ) ) {
			$handle = 'wpmozo-wishlist-inline';
			wp_register_style( $handle, false, array(), wpmozo_wishlist()->get_plugin_version() );
			wp_enqueue_style( $handle );
			wp_add_inline_style( $handle, $styles );
		}

	}

}