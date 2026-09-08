<?php if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly ?>
<?php
// Included from inside WPMOZO_Wishlist_Admin::render_popular_section(), so the
// variables below are method-scoped rather than globals. The sniff reads this
// file standalone and cannot see that.
// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
?>
<div class="wpmozo_panel_filters">
	<div class="wpmozo_panel_searchbox">
		<input type="text" id="wpmozo_panel_popular_product_search" name="product_search" class="wpmozo_panel_popular_products_filter" placeholder="<?php esc_html_e( 'Search...', 'wpmozo-wishlist-lite-for-woocommerce' ); ?>" />
	</div>
	<div class="wpmozo_panel_filter wpmozo_panel_sort_filter">
		<label for="wpmozo_panel_popular_product_sorting"><?php esc_html_e( 'Sort By', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></label>
		<div class="wpmozo_panel_select">
			<select id="wpmozo_panel_popular_product_sorting" name="product_sort_order" class="wpmozo_panel_popular_products_filter">
				<option value="DESC"><?php esc_html_e( 'Wishlist Count Desc', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></option>
				<option value="ASC"><?php esc_html_e( 'Wishlist Count Asc', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></option>
			</select>
		</div>
	</div>
	<div class="wpmozo_panel_filter wpmozo_panel_per_page_filter">
		<label for="wpmozo_panel_popular_product_per_page"><?php esc_html_e( 'Show', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></label>
		<div class="wpmozo_panel_select">
			<select id="wpmozo_panel_popular_product_per_page" name="products_per_page" class="wpmozo_panel_popular_products_filter">
				<option value="10">10</option>
				<option value="15" selected="selected">15</option>
				<option value="20">20</option>
				<option value="25">25</option>
				<option value="30">30</option>
			</select>
		</div>
		<span><?php esc_html_e( 'results per page', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></span>
	</div>
</div>

<?php
$limit 				= 15;
$popular_products 	= wpmozo_wishlist()->get( 'popular_products', array( 'limit' => $limit ) );
$total_products		= wpmozo_wishlist()->get( 'products_count' );
$total_pages 		= $total_products > 1 ? intval( ceil( $total_products / $limit ) ) : 1;

if ( $popular_products && ! is_null( $popular_products ) ) {
?>

	<div class="wpmozo_panel_popular_products_headers">
		<span class="wpmozo_panel_product_header_field"><?php esc_html_e( 'Image', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></span>
		<span class="wpmozo_panel_product_header_field"><?php esc_html_e( 'Name', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></span>
		<span class="wpmozo_panel_product_header_field"><?php esc_html_e( 'Stock status', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></span>
		<span class="wpmozo_panel_product_header_field"><?php esc_html_e( 'Wishlist count', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></span>
		<span class="wpmozo_panel_product_header_field"></span>
	</div>
	<div class="wpmozo_panel_popular_products">
	<?php
	foreach( $popular_products as $popular_product ) {
		if ( FALSE !== get_post_status( $popular_product['product_id'] ) ) {
			?>
			<div class="wpmozo_panel_popular_product">
				<span class="wpmozo_panel_product_image">
					<a href="<?php echo esc_url( get_permalink( $popular_product['product_id'] ) ); ?>" target="_blank">
						<?php echo wp_kses_post( get_the_post_thumbnail( $popular_product['product_id'], 'thumbnail' ) ); ?>
					</a>
				</span>
				<span class="wpmozo_panel_product_name">
					<a href="<?php echo esc_url( get_permalink( $popular_product['product_id'] ) ); ?>" target="_blank">
						<?php
							if ( ! empty( $popular_product['product_name'] ) ) {
								echo esc_html( $popular_product['product_name'] );
							} else {
								echo esc_html( get_the_title( $popular_product['product_id'] ) );
							}
						?>
					</a>
				</span>
				<span class="wpmozo_panel_product_stock_status">
					<?php
					$wpmozo_product = wc_get_product( $popular_product['product_id'] );
					echo wpmozo_wishlist()->is_product_in_stock( $wpmozo_product ) ? '<span class="wpmozo_panel_product_in_stock">In stock</span>' : '<span class="wpmozo_panel_product_out_of_stock">Out of stock</span>';
					?>
				</span>
				<span class="wpmozo_panel_product_wishlist_count"><?php echo intval( $popular_product['wishlist_count'] ); ?></span>
				<span class="wpmozo_panel_popular_product_actions">
					<a href="<?php echo esc_url( get_edit_post_link( $popular_product['product_id'] ) ); ?>" class="wpmozo_panel_edit_product" target="_blank" title="Edit Product"><span class="dashicons dashicons-edit"></span></a>
					<a href="<?php echo esc_url( get_permalink( $popular_product['product_id'] ) ); ?>" class="wpmozo_panel_view_product" target="_blank"><span class="dashicons dashicons-visibility" title="View Product"></span></a>
					<?php
						// Per-row seam: Pro hangs its "view users" drill-down here so the
						// button shows on this first render too, not only after an AJAX filter.
						do_action( 'wpmozo_wishlist_popular_product_actions', $popular_product );
					?>
				</span>
			</div>
			<?php
		}
	}
	?>
	</div>
	<div class="wpmozo_panel_pagination_wrapper wpmozo_popular_products_pagination_wrapper" data-total_pages="<?php echo intval( $total_pages ); ?>">
		<ul></ul>
	</div>
	<?php
} else {
	?><div class="wpmozo_no_result_message"><?php esc_html_e( 'Currently there are no products in wishlists', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></div><?php
}
?>