/**
 * Wishlist button on the product page's main image.
 *
 * woocommerce_product_thumbnails, the one hook inside the gallery, prints the button
 * in the slide wrapper, which FlexSlider turns into a strip that slides along with the
 * photos. So the button moves up onto the gallery itself, where WooCommerce puts its
 * zoom icon, and drops below that icon or a sale badge when one is in its corner.
 */
(function( $ ) {
	'use strict';

	const GAP = 8;

	function place( slot ) {
		let gallery = slot.closest( '.woocommerce-product-gallery' );

		if ( ! gallery ) {
			return;
		}

		if ( slot.parentNode !== gallery ) {
			gallery.appendChild( slot );
		}

		let left = slot.classList.contains( 'wpmozo_product_image_wishlist_top_left' ),
			side = left ? 'left' : 'right';

		// Back to the stylesheet's corner before measuring what's in the way.
		slot.style.top    = '';
		slot.style[ side ] = '';

		let g    = gallery.getBoundingClientRect(),
			s    = slot.getBoundingClientRect(),
			top  = s.top - g.top,
			edge = null,
			// The sale badge sits outside the gallery, before it in the product.
			scope    = gallery.closest( '.product' ) || gallery.parentNode,
			blockers = Array.from( gallery.querySelectorAll( '.woocommerce-product-gallery__trigger' ) ).concat( Array.from( scope.querySelectorAll( '.onsale' ) ) );

		blockers.forEach( function( blocker ) {
			let r = blocker.getBoundingClientRect();

			// Only what's in this corner, overlapping where the button would sit. A
			// related product's badge further down the page doesn't count.
			if ( ! r.width || r.right <= s.left || r.left >= s.right || r.bottom <= g.top || r.top >= g.top + top + s.height ) {
				return;
			}

			top = Math.max( top, r.bottom - g.top + GAP );

			// Under the middle of a round icon like the zoom one, and lined up with the
			// outer edge of anything else, like a "Sale!" label.
			if ( r.width <= 48 && Math.abs( r.width - r.height ) <= 4 ) {
				edge = left ? r.left + r.width / 2 - s.width / 2 - g.left : g.right - r.left - r.width / 2 - s.width / 2;
			} else {
				edge = left ? r.left - g.left : g.right - r.right;
			}
		});

		slot.style.top = top + 'px';

		if ( null !== edge ) {
			slot.style[ side ] = Math.max( 0, edge ) + 'px';
		}
	}

	let queued = false;

	// A microtask rather than a frame, as in cart-block.js: frames don't run in a tab
	// that isn't showing, and the button would sit in the slide strip until it was.
	function placeAll() {
		if ( queued ) {
			return;
		}
		queued = true;
		Promise.resolve().then( function() {
			queued = false;
			document.querySelectorAll( '.wpmozo_product_image_wishlist' ).forEach( place );
		});
	}

	$( placeAll );
	// WooCommerce adds the zoom icon as it sets the gallery up, and a quick view sets
	// one up long after the page has loaded.
	$( document.body ).on( 'wc-product-gallery-after-init', placeAll );
	$( window ).on( 'load resize', placeAll );

})( jQuery );
