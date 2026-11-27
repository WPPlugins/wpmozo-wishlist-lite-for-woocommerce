<?php
/**
 * Registers the Wishlists Gutenberg block.
 *
 * @since      2.0.0
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Blocks {

	/**
	 * The shortcode instance the block renders through.
	 *
	 * @since 	2.0.0
	 * @access 	private
	 * @var 	object		$_shortcode_instance
	 */
	private static $_shortcode_instance = null;

	/**
	 * @since    2.0.0
	 * @param    object    $shortcode_class    The resolved shortcode instance.
	 */
	public function __construct( $shortcode_class ) {
		self::$_shortcode_instance = $shortcode_class;
	}

	/**
	 * Register the Wishlists block.
	 *
	 * @since    2.0.0
	 * @access   public
	 */
	public function register_blocks() {
		$block_path    = WPMOZO_WISHLIST_PATH . 'blocks/wishlists';
		$products_path = WPMOZO_WISHLIST_PATH . 'blocks/wishlist-products';

		// block.json declares the editor script as required, so registration fails
		// outright without it — bail rather than let register_block_type warn.
		if ( ! file_exists( $block_path . '/index.min.js' ) || ! file_exists( $products_path . '/index.min.js' ) ) {
			return;
		}

		register_block_type(
			$block_path,
			array(
				'render_callback' => array( $this, 'render_wishlists' ),
			)
		);

		// The grid. Its own block because layout and blockGap CSS is bound to a block's
		// first tag, so a wrapper nested inside the parent could never carry it — and
		// that binding is what the 7.1 responsive viewport switcher rides on.
		register_block_type(
			$products_path,
			array(
				'render_callback' => array( $this, 'render_products' ),
			)
		);
		add_filter( 'render_block_data', array( $this, 'default_device_columns' ) );

		foreach ( array( 'wpmozo/wishlists', 'wpmozo/wishlist-products' ) as $block ) {
			wp_set_script_translations(
				generate_block_asset_handle( $block, 'editorScript' ),
				WPMOZO_WISHLIST_SLUG,
				WPMOZO_WISHLIST_PATH . 'languages'
			);
		}
	}

	/**
	 * Give the products grid its tablet and phone columns where it has none.
	 *
	 * The grid defaults to 4 columns, and on its own that holds at every width. WordPress
	 * 7.1 keeps per-device layout in style['@tablet'] and style['@mobile'], and block.json
	 * makes those 2 and 1, the shortcode's own counts. A parsed block only carries what
	 * was saved, though — nothing for an untouched block, no breakpoints for one saved
	 * with a gap — so each breakpoint without a layout of its own gets the default here.
	 * The editor script does the same on load. WordPress before 7.1 ignores the keys and
	 * keeps 4 columns.
	 *
	 * @since    2.1.0
	 * @access   public
	 * @param    array    $parsed_block
	 * @return   array
	 */
	public function default_device_columns( $parsed_block ) {
		if ( 'wpmozo/wishlist-products' !== ( $parsed_block['blockName'] ?? '' ) ) {
			return $parsed_block;
		}

		$block_type = WP_Block_Type_Registry::get_instance()->get_registered( 'wpmozo/wishlist-products' );
		$defaults   = $block_type ? (array) ( $block_type->attributes['style']['default'] ?? array() ) : array();

		foreach ( $defaults as $breakpoint => $style ) {
			if ( empty( $parsed_block['attrs']['style'][ $breakpoint ]['layout'] ) && ! empty( $style['layout'] ) ) {
				$parsed_block['attrs']['style'][ $breakpoint ]['layout'] = $style['layout'];
			}
		}

		return $parsed_block;
	}

	/**
	 * The saved attributes of the products block inside this one.
	 *
	 * Only attributes the author actually changed are in the parsed block — Gutenberg
	 * drops the rest — which is what the render_atts seam already expects.
	 *
	 * @since    2.0.1
	 * @access   private
	 * @param    WP_Block|null    $block
	 * @return   array
	 */
	private function products_block_attributes( $block ) {
		$inner = isset( $block->parsed_block['innerBlocks'] ) ? (array) $block->parsed_block['innerBlocks'] : array();

		foreach ( $inner as $child ) {
			if ( 'wpmozo/wishlist-products' === ( $child['blockName'] ?? '' ) ) {
				return isset( $child['attrs'] ) ? (array) $child['attrs'] : array();
			}
		}

		return array();
	}

	/**
	 * Render the product cards for the child block.
	 *
	 * Cards only, as direct children of this block's root, so core's grid lands on
	 * them. Which wishlist and page is being shown is worked out by the shortcode
	 * rather than passed down as context: block context can only carry the parent's
	 * attributes, and the wishlist is decided by the URL.
	 *
	 * @since    2.0.1
	 * @access   public
	 * @return   string
	 */
	public function render_products() {
		$cards = self::$_shortcode_instance->products_html_for_current_view();

		// The wishlists index lists wishlists rather than products, and an empty
		// wishlist gets the parent's empty state. Neither wants a bare grid div.
		if ( '' === trim( (string) $cards ) ) {
			return '';
		}

		// Keep the wrapper class the stylesheets already target, so everything written
		// against .wpmozo_wishlisted_products_wrapper — the list view's borders most of
		// all — still lands. Core's own layout classes are merged in alongside it.
		$attributes = get_block_wrapper_attributes( array( 'class' => 'wpmozo_wishlisted_products_wrapper' ) );

		return sprintf( '<div %1$s>%2$s</div>', $attributes, $cards );
	}

	/**
	 * Render the block through the wishlists shortcode.
	 *
	 * @since    2.0.0
	 * @access   public
	 * @param 	 array 		$attributes
	 * @return   string
	 */
	public function render_wishlists( $attributes = array(), $content = '', $block = null ) {
		// $content is the rendered child block: the cards, already wrapped in the grid
		// core generated for them. Handing it over makes the shortcode print that in
		// place of its own wrapper, and drop the column widths that would fight it.
		// An empty string means no cards, so leave the shortcode to its own devices —
		// its empty state, or the wishlists index.
		if ( '' !== trim( (string) $content ) ) {
			self::$_shortcode_instance->set_products_html( $content );
		}

		// Settings describing the products sit on the child block, which is where an
		// author edits them — but it is this block that draws the header and the view
		// toggle they change, so they are read back off the child before rendering.
		$attributes = array_merge( (array) $attributes, $this->products_block_attributes( $block ) );

		// Extension seam: Pro folds its own block controls (list/grid view, the
		// per-column visibility toggles) into the shortcode atts here. The block
		// attributes those controls set aren't part of the core block, so they ride
		// along in $attributes untouched by the core.
		$atts = apply_filters( 'wpmozo_wishlist_block_render_atts', array(), $attributes );

		$html = self::$_shortcode_instance->wishlists( $atts );

		// The shortcode instance is shared for the whole request, so hand it back as it
		// was found. A page carrying both a block and a [wpmozo_wishlists] shortcode
		// would otherwise render the block's cards a second time inside the shortcode.
		self::$_shortcode_instance->set_products_html( null );

		if ( '' === trim( (string) $html ) ) {
			return '';
		}

		// Dynamic blocks get no wrapper of their own, so print the block supports
		// (colour/spacing/align) ourselves.
		return sprintf( '<div %1$s>%2$s</div>', get_block_wrapper_attributes(), $html );
	}
}
