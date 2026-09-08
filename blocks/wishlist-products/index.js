/**
 * Editor script for the Wishlist products block.
 *
 * No JSX and no imports, same as the parent block — Lite runs this straight from
 * source against the WordPress script globals.
 *
 * This block exists so that WordPress owns the product grid. Layout and blockGap CSS
 * is bound to a block's *first tag*, and block-supports/layout.php has no filters, so
 * the grid cannot be pointed at a wrapper nested inside the parent. Making the grid a
 * block root is what buys the 7.1 Desktop/Tablet/Mobile switcher for columns and gap.
 *
 * The core registers no settings of its own here — columns and gap are core supports.
 * The panel list is still a filterable `slot`, the same shape the parent block uses, so
 * anything about the products themselves belongs on this block rather than the wishlist
 * around it. Pro's view and column-visibility panels come in this way.
 */
( function ( wp ) {
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var Placeholder = wp.components.Placeholder;
	var __ = wp.i18n.__;
	var el = wp.element.createElement;
	var applyFilters = wp.hooks.applyFilters;
	var cloneElement = wp.element.cloneElement;

	// Order by priority (lower first, like WP hooks; ties keep insertion order since
	// Array.sort is stable) and key each element by its name.
	function slot( hook, items, context ) {
		return applyFilters( hook, items, context )
			.slice()
			.sort( function ( a, b ) {
				return ( a.priority || 10 ) - ( b.priority || 10 );
			} )
			.map( function ( item ) {
				return cloneElement( item.element, { key: item.name } );
			} );
	}

	registerBlockType( 'wpmozo/wishlist-products', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;

			var panels = slot( 'wpmozo_wishlist_products_block_panels', [], {
				attributes: attributes,
				setAttributes: setAttributes,
			} );

			// The wishlist is per-visitor and the shortcode bails on REST requests, so
			// there are no real cards to draw here. Query Loop can skip a placeholder
			// because you can click an actual post; there is nothing to click here, and
			// the product settings live on this block — so without something visible
			// and labelled, they are effectively unreachable.
			//
			// Just "Products": this block renders the list view as well as the grid, so
			// naming either layout — or a column count that only one of them uses —
			// would be wrong half the time.
			return el(
				'div',
				useBlockProps(),
				panels.length ? el( InspectorControls, null, panels ) : null,
				el( Placeholder, {
					icon: 'grid-view',
					label: __( 'Products', 'wpmozo-wishlist-lite-for-woocommerce' ),
					instructions: __(
						'Saved products appear here on the published page. How they look is set on this block.',
						'wpmozo-wishlist-lite-for-woocommerce'
					),
				} )
			);
		},

		save: function () {
			return null;
		},
	} );
} )( window.wp );
