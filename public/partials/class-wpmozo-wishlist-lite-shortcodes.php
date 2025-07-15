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

class WPMOZO_Wishlist_Lite_Shortcodes {

	/**
	 * The order number of the shortcode.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      object    	$order
	 */
	private $order = 0;

	public function wishlists( $atts ) {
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

		ob_start();

		$order_class = 'wpmozo_wishlists_' . $this->order;

		?>
		<div class="wpmozo_wishlists <?php echo esc_attr( $order_class ); ?>">
			<?php

			$limit 	= 15;
			$args 	= array(
				'user_id' 	=> wpmozo_wishlist_lite()->get( 'current_user' ),
				'limit' 	=> $limit
			);
			$wishlisted_products 	= wpmozo_wishlist_lite()->get( 'products', $args );
			$total_products 		= wpmozo_wishlist_lite()->get( 'products_count', $args );
			$total_pages 			= $total_products > 1 ? intval( ceil( $total_products / $limit ) ) : 1;
			if ( isset( $wishlisted_products ) && $wishlisted_products && ! is_null( $wishlisted_products ) ) {
				?>
				<div class="wpmozo_wishlisted_products_wrapper">
					<?php
					$this->wishlisted_products( $wishlisted_products );
					?>
				</div>
				<div class="wpmozo_wishlists_pagination_wrapper wpmozo_wishlisted_products_pagination_wrapper" data-total_pages="<?php echo intval( $total_pages ); ?>">
					<ul></ul>
				</div>
				<?php
			} else {
				echo esc_html__( 'There are no products in the wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' );
			}
			?>
		</div>
		<?php
		$this->print_styles( $atts );
		$this->order++;

		$wishlists_html = ob_get_clean();

		return $wishlists_html;
	}

	private function  wishlisted_products( $wishlisted_products ) {
		ob_start();
		include plugin_dir_path( __DIR__ ) . 'assets/images/delete.svg';
		$delete_icon = ob_get_contents();
		ob_end_clean();

		foreach( $wishlisted_products as $wishlisted_product ) {
			$_product = wc_get_product( $wishlisted_product->product_id );
			if ( $_product ) {
				$add_to_cart 	= do_shortcode('[add_to_cart id="' . $wishlisted_product->product_id . '" style="" show_price="false"]');
				$stock_status 	= wpmozo_wishlist_lite()->is_product_in_stock( $_product ) ? '<span class="wpmozo_panel_product_in_stock">In stock</span>' : '<span class="wpmozo_panel_product_out_of_stock">Out of stock</span>';
			 	wp_kses_post(
					printf(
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
					)
				);
			}
		}
	}

	private function print_styles( $atts ) {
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
			wp_register_style( $handle, false );
			wp_enqueue_style( $handle );
			wp_add_inline_style( $handle, $styles );
		}

	}

}