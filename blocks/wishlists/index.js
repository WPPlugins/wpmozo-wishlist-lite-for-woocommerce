/**
 * Editor script for the Wishlists block.
 *
 * No JSX and no imports on purpose: Lite ships without a JS build step, so this
 * runs straight from source against the WordPress script globals. Keep it that
 * way. The published markup is produced server-side by the [wpmozo_wishlists]
 * shortcode through the block's render_callback.
 *
 * Columns and gap are not settings of this block. They belong to the child
 * wpmozo/wishlist-products block, whose root *is* the grid — which is the only way
 * to reach WordPress 7.1's responsive viewport switcher, since layout CSS is bound
 * to a block's first tag. The child is locked into the template so a page can never
 * end up with one block and not the other.
 *
 * The panel list is a `slot`: a filterable, priority-ordered array of
 * { name, priority, element }. One InspectorControls holds every panel (separate
 * fills don't sort predictably), and priority (lower first, like WP hooks) decides
 * position, so a Pro panel can drop in anywhere, not just at an end.
 */
( function ( wp ) {
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var InnerBlocks = wp.blockEditor.InnerBlocks;
	var Placeholder = wp.components.Placeholder;
	var __ = wp.i18n.__;
	var applyFilters = wp.hooks.applyFilters;
	var el = wp.element.createElement;
	var cloneElement = wp.element.cloneElement;

	// The child is placed for the author and locked, so it cannot be removed,
	// duplicated or reordered. It is also `parent`-scoped in its block.json, so it
	// never shows up in the inserter on its own.
	var TEMPLATE = [ [ 'wpmozo/wishlist-products' ] ];

	// Run an item list through its filter, order by priority (ties keep insertion
	// order — Array.sort is stable), and key each element by its name.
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

	var heart = el(
		'svg',
		{ viewBox: '0 0 24 24', width: 24, height: 24, 'aria-hidden': 'true' },
		el( 'path', {
			d: 'M12 21s-7.5-4.7-9.6-9A5.3 5.3 0 0 1 12 6.2 5.3 5.3 0 0 1 21.6 12c-2.1 4.3-9.6 9-9.6 9z',
		} )
	);

	registerBlockType( 'wpmozo/wishlists', {
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var context = { attributes: attributes, setAttributes: setAttributes };

			var panels = slot( 'wpmozo_wishlist_block_panels', [], context );

			return el(
				'div',
				useBlockProps(),
				panels.length ? el( InspectorControls, null, panels ) : null,
				// The wishlist is per-visitor and the shortcode bails on REST requests,
				// so there is nothing meaningful to preview in the editor.
				el( Placeholder, {
					icon: heart,
					label: __( 'Wishlists', 'wpmozo-wishlist-lite-for-woocommerce' ),
					instructions: __(
						"The visitor's wishlist appears here on the published page.",
						'wpmozo-wishlist-lite-for-woocommerce'
					),
				} ),
				el( InnerBlocks, { template: TEMPLATE, templateLock: 'all' } )
			);
		},

		// Dynamic block, but the inner blocks still have to be serialised into the post
		// so render_callback receives them as $content.
		save: function () {
			return el( InnerBlocks.Content );
		},
	} );
} )( window.wp );
