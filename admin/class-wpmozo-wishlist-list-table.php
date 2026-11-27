<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if ( ! class_exists( 'WP_List_Table' ) ) {
	require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

/**
 * Shared plumbing for the Wishlist Insights list tables.
 *
 * Each table is one view of the Insights screen: a tab (Popular Products here,
 * Pro's Wishlists) or a page drilled into from a row of one. The screen builds
 * the current view on its load hook, before any output, so a row or bulk action
 * can redirect and an out-of-range page number can be corrected, and renders it
 * once the page is drawn.
 *
 * @since      2.0.1
 * @author     Elicus <hello@elicus.com>
 */
abstract class WPMOZO_Wishlist_List_Table extends WP_List_Table {

	/**
	 * Rows per page, set under Screen Options. One option for every view: they
	 * are all the same screen as far as WordPress is concerned.
	 */
	const PER_PAGE_OPTION = 'wpmozo_wishlist_insights_per_page';

	/**
	 * Query args that identify this view: page, tab and a drill-down's id.
	 *
	 * @since    2.0.1
	 * @access   protected
	 * @var      array
	 */
	protected $view;

	/**
	 * @since    2.0.1
	 * @param    array    $view    Query args that identify this view.
	 * @param    array    $args    Passed on to WP_List_Table.
	 */
	public function __construct( $view, $args ) {
		$this->view = $view;
		parent::__construct( $args );
	}

	/**
	 * URL of this view, plus any extra query args.
	 *
	 * @since    2.0.1
	 * @param    array     $args
	 * @return   string
	 */
	public function url( $args = array() ) {
		return add_query_arg( array_merge( $this->view, $args ), admin_url( 'admin.php' ) );
	}

	/**
	 * Title, back link and summary for a drill-down page. A tab returns null and
	 * sits under the screen's own heading and tab bar instead.
	 *
	 * The summary is HTML, so a view can link from it; it escapes its own text.
	 * 'actions' are buttons before the back link, each a 'url' and 'label'.
	 *
	 * @since    2.0.1
	 * @return   array|null    'title', 'back_url', 'back_label', 'summary', and optionally 'actions'.
	 */
	public function heading() {
		return null;
	}

	/**
	 * Confirmation for the action this view just redirected back from.
	 *
	 * @since    2.0.1
	 * @return   string    Plain text, or '' for none.
	 */
	public function notice() {
		return '';
	}

	/**
	 * Run a submitted row or bulk action.
	 *
	 * @since    2.0.1
	 * @return   string    URL to redirect to afterwards, or '' when nothing ran.
	 */
	public function process_action() {
		return '';
	}

	/**
	 * Label of the search box; a view without one can't be searched.
	 *
	 * @since    2.0.1
	 * @return   string
	 */
	protected function search_label() {
		return '';
	}

	/**
	 * Question asked before a bulk action runs; '' to run it straight away.
	 * admin.js asks it.
	 *
	 * @since    2.0.1
	 * @return   string
	 */
	protected function bulk_confirm() {
		return '';
	}

	/**
	 * The table inside its form. GET, like the core list screens, so a search,
	 * sort or page is a URL the admin can come back to.
	 *
	 * @since    2.0.1
	 */
	public function render() {
		$confirm = $this->bulk_confirm();
		?>
		<form method="get"<?php echo '' !== $confirm ? ' data-wpmozo-confirm="' . esc_attr( $confirm ) . '"' : ''; ?>>
			<?php foreach ( $this->view as $key => $value ) { ?>
				<input type="hidden" name="<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $value ); ?>" />
			<?php } ?>
			<?php
			if ( '' !== $this->search_label() ) {
				$this->search_box( $this->search_label(), 'wpmozo-wishlist-search' );
			}
			$this->display();
			?>
		</form>
		<?php
	}

	/**
	 * @since    2.0.1
	 * @return   int
	 */
	protected function items_per_page() {
		return $this->get_items_per_page( self::PER_PAGE_OPTION, 20 );
	}

	/**
	 * The ORDER BY expression for the requested sort, picked from a whitelist so
	 * nothing from the URL reaches the SQL.
	 *
	 * @since    2.0.1
	 * @param    array     $columns     orderby value => SQL expression.
	 * @param    string    $fallback    Key used when the URL asks for none (or junk).
	 * @return   string
	 */
	protected function sort_column( $columns, $fallback ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
		return isset( $columns[ $orderby ] ) ? $columns[ $orderby ] : $columns[ $fallback ];
	}

	/**
	 * @since    2.0.1
	 * @param    string    $fallback    'ASC' or 'DESC'.
	 * @return   string
	 */
	protected function sort_order( $fallback ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$order = isset( $_GET['order'] ) ? strtoupper( sanitize_key( wp_unslash( $_GET['order'] ) ) ) : '';
		return in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : $fallback;
	}

	/**
	 * @since    2.0.1
	 * @return   string
	 */
	protected function search_term() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	}

	/**
	 * The current URL without a submitted action or the rows it was for, plus
	 * $args.
	 *
	 * @since    2.0.1
	 * @param    array     $args
	 * @return   string
	 */
	public function done_url( $args = array() ) {
		$url = remove_query_arg( array( 'action', 'action2', 'bulk_action', '_wpnonce', '_wp_http_referer', 'wishlist_ids', 'row_ids' ) );
		return add_query_arg( $args, $url );
	}

	/**
	 * A row action's link: this view, with its page, sort and search, plus
	 * $args, under the same nonce as the bulk form so one check covers both.
	 *
	 * @since    2.0.1
	 * @param    array     $args
	 * @return   string
	 */
	protected function action_url( $args ) {
		$kept = array();
		foreach ( array( 'paged', 'orderby', 'order', 's' ) as $key ) {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended
			if ( isset( $_GET[ $key ] ) && '' !== $_GET[ $key ] ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended
				$kept[ $key ] = sanitize_text_field( wp_unslash( $_GET[ $key ] ) );
			}
		}
		return wp_nonce_url( $this->url( array_merge( $kept, $args ) ), 'bulk-' . $this->_args['plural'] );
	}

	/**
	 * Image, linked name and an optional detail line (a variation's attributes)
	 * for a product's primary cell.
	 *
	 * @since    2.0.1
	 * @param    WC_Product|false    $product    False once the product is deleted.
	 * @param    string              $name
	 * @param    string              $url        Where the name links; '' for no link.
	 * @param    string              $detail
	 * @return   string
	 */
	protected function product_cell( $product, $name, $url, $detail = '' ) {
		$image = $product ? $product->get_image( array( 40, 40 ) ) : wc_placeholder_img( array( 40, 40 ) );
		$title = '' !== $url ? sprintf( '<a class="row-title" href="%1$s">%2$s</a>', esc_url( $url ), esc_html( $name ) ) : esc_html( $name );

		return wp_kses_post( $image ) . '<strong>' . $title . '</strong>' . ( '' !== $detail ? '<div class="description">' . esc_html( $detail ) . '</div>' : '' );
	}

	/**
	 * @since    2.0.1
	 * @param    bool      $in_stock
	 * @return   string
	 */
	protected function stock_label( $in_stock ) {
		return $in_stock
			? '<span class="wpmozo-in-stock">' . esc_html__( 'In stock', 'wpmozo-wishlist-lite-for-woocommerce' ) . '</span>'
			: '<span class="wpmozo-out-of-stock">' . esc_html__( 'Out of stock', 'wpmozo-wishlist-lite-for-woocommerce' ) . '</span>';
	}

	/**
	 * A stored timestamp in the site's date format.
	 *
	 * @since    2.0.1
	 * @param    string    $timestamp
	 * @return   string
	 */
	protected function date_label( $timestamp ) {
		return esc_html( wp_date( get_option( 'date_format' ), absint( $timestamp ) ) );
	}

}
