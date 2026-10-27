<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * The Popular Products tab of Wishlist Insights: every wishlisted product, with
 * the number of wishlists it is in.
 *
 * @since      2.0.1
 * @author     Elicus <hello@elicus.com>
 */
class WPMOZO_Wishlist_Popular_List_Table extends WPMOZO_Wishlist_List_Table {

	/**
	 * @since    2.0.1
	 * @param    array    $view    Query args that identify this view.
	 */
	public function __construct( $view ) {
		parent::__construct( $view, array(
			'singular' => 'wpmozo-popular-product',
			'plural'   => 'wpmozo-popular-products',
		) );
	}

	/**
	 * @since    2.0.1
	 * @return   array
	 */
	public function get_columns() {
		return array(
			'product'   => esc_html__( 'Product', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'stock'     => esc_html__( 'Stock', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'wishlists' => esc_html__( 'Wishlists', 'wpmozo-wishlist-lite-for-woocommerce' ),
		);
	}

	/**
	 * @since    2.0.1
	 * @return   array
	 */
	protected function get_sortable_columns() {
		return array(
			'product'   => array( 'product', false ),
			'wishlists' => array( 'wishlists', true, '', '', 'desc' ),
		);
	}

	/**
	 * @since    2.0.1
	 * @return   string
	 */
	protected function get_primary_column_name() {
		return 'product';
	}

	/**
	 * @since    2.0.1
	 * @return   string
	 */
	protected function search_label() {
		return esc_html__( 'Search Products', 'wpmozo-wishlist-lite-for-woocommerce' );
	}

	/**
	 * @since    2.0.1
	 */
	public function prepare_items() {
		$per_page = $this->items_per_page();
		$search   = $this->search_term();
		$orderby  = $this->sort_column( array( 'product' => 'product_name', 'wishlists' => 'wishlist_count' ), 'wishlists' );

		$items = wpmozo_wishlist()->get( 'popular_products', array(
			'limit'       => $per_page,
			'offset'      => ( $this->get_pagenum() - 1 ) * $per_page,
			'search_term' => $search,
			'orderby'     => $orderby,
			'order'       => $this->sort_order( 'wishlist_count' === $orderby ? 'DESC' : 'ASC' ),
		) );

		$this->items = array();
		foreach ( (array) $items as $item ) {
			$item['product'] = wc_get_product( $item['product_id'] );
			$this->items[]   = $item;
		}

		// Grouped by product, so the pages run over distinct products, not rows.
		$this->set_pagination_args( array(
			'total_items' => (int) wpmozo_wishlist()->get( 'products_count', array( 'search_term' => $search, 'distinct' => true ) ),
			'per_page'    => $per_page,
		) );
	}

	/**
	 * @since    2.0.1
	 */
	public function no_items() {
		esc_html_e( 'Currently there are no products in wishlists', 'wpmozo-wishlist-lite-for-woocommerce' );
	}

	/**
	 * Where the product's name and wishlist count lead. Pro points both at the
	 * page listing who added it.
	 *
	 * @since    2.0.1
	 * @param    array     $item
	 * @return   string
	 */
	protected function product_url( $item ) {
		return (string) get_edit_post_link( $item['product_id'], 'raw' );
	}

	/**
	 * @since    2.0.1
	 * @param    array     $item
	 * @return   array
	 */
	protected function product_actions( $item ) {
		$actions = array();
		$edit    = get_edit_post_link( $item['product_id'] );
		if ( $edit ) {
			$actions['edit'] = sprintf( '<a href="%1$s">%2$s</a>', esc_url( $edit ), esc_html__( 'Edit', 'wpmozo-wishlist-lite-for-woocommerce' ) );
		}
		$actions['view'] = sprintf( '<a href="%1$s">%2$s</a>', esc_url( $item['product']->get_permalink() ), esc_html__( 'View', 'wpmozo-wishlist-lite-for-woocommerce' ) );
		return $actions;
	}

	/**
	 * @since    2.0.1
	 * @param    array     $item
	 * @param    string    $column_name
	 * @param    string    $primary
	 * @return   string
	 */
	protected function handle_row_actions( $item, $column_name, $primary ) {
		if ( $primary !== $column_name || ! $item['product'] ) {
			return '';
		}
		return $this->row_actions( $this->product_actions( $item ) );
	}

	/**
	 * @since    2.0.1
	 * @param    array     $item
	 * @return   string
	 */
	protected function column_product( $item ) {
		// A deleted product keeps its rows, under the name it was saved with.
		if ( ! $item['product'] ) {
			return $this->product_cell( false, $item['product_name'], '' );
		}
		return $this->product_cell( $item['product'], $item['product']->get_name(), $this->product_url( $item ) );
	}

	/**
	 * @since    2.0.1
	 * @param    array     $item
	 * @return   string
	 */
	protected function column_stock( $item ) {
		return $item['product'] ? $this->stock_label( wpmozo_wishlist()->is_product_in_stock( $item['product'] ) ) : '&ndash;';
	}

	/**
	 * @since    2.0.1
	 * @param    array     $item
	 * @return   string
	 */
	protected function column_wishlists( $item ) {
		return esc_html( number_format_i18n( $item['wishlist_count'] ) );
	}

}
