/**
 * Move to Wishlist on the Cart block.
 *
 * The block renders its rows in React with no slot for an extension, so each cart
 * item brings the button's markup along in its Store API data (see
 * class-wpmozo-wishlist-cart-block.php) and this places it in the item's row. The
 * click is the classic button's: the public script adds the product to the
 * wishlist and the server removes the cart line.
 */
(function( $, data, hooks, checkout ) {
	'use strict';

	const CART_STORE = 'wc/store/cart';
	const NAMESPACE  = 'wpmozo-wishlist';

	function buttonsByKey() {
		let buttons = {};

		( data.select( CART_STORE ).getCartData().items || [] ).forEach( function( item ) {
			let ours = item.extensions && item.extensions[ NAMESPACE ];

			if ( ours && ours.button ) {
				buttons[ item.key ] = ours;
			}
		});

		return buttons;
	}

	// Where the button goes in a row. Without a remove link (a store can hide it
	// with the showRemoveItemLink filter) it still sits beside the quantity.
	function placeIn( row, slot, position ) {
		if ( 'after_name' === position ) {
			let name = row.querySelector( '.wc-block-components-product-name' );

			if ( name ) {
				name.after( slot );
				return true;
			}
			return false;
		}

		let remove = row.querySelector( '.wc-block-cart-item__remove-link' );

		if ( remove ) {
			remove.after( slot );
			return true;
		}

		let quantity = row.querySelector( '.wc-block-cart-item__quantity' );

		if ( quantity ) {
			quantity.appendChild( slot );
			return true;
		}
		return false;
	}

	function placeButtons() {
		let buttons = buttonsByKey();

		document.querySelectorAll( '.wp-block-woocommerce-cart .wc-block-cart-items__row[data-cart-item-key]' ).forEach( function( row ) {
			let button = buttons[ row.getAttribute( 'data-cart-item-key' ) ],
				slot   = row.querySelector( '.wpmozo_cart_block_button' );

			// A slot that is already there is left alone, so a button the click handler
			// is still updating isn't swapped out from under it.
			if ( slot && button && slot.getAttribute( 'data-position' ) === button.position ) {
				return;
			}

			if ( slot ) {
				slot.remove();
			}

			if ( ! button ) {
				return;
			}

			slot = document.createElement( 'div' );
			slot.className = 'wpmozo_cart_block_button wpmozo_cart_block_button_' + button.position;
			slot.setAttribute( 'data-position', button.position );
			// Server-rendered by wishlist_button() and passed through wp_kses there.
			slot.innerHTML = button.button;

			if ( placeIn( row, slot, button.position ) ) {
				// Pro sets up its tooltips once on page load; these arrived later.
				$( document.body ).trigger( 'wpmozo_wishlist_buttons_added', [ slot ] );
			}
		});
	}

	$(function() {
		let cart = document.querySelector( '.wp-block-woocommerce-cart' ),
			queued = false;

		if ( ! cart ) {
			return;
		}

		// React redraws rows whenever the cart changes, sometimes replacing a row
		// outright, so the buttons are put back after every change rather than once.
		// A microtask, not a frame: placing them doesn't depend on layout, and frames
		// don't run at all in a tab that isn't showing.
		function schedule() {
			if ( queued ) {
				return;
			}
			queued = true;
			Promise.resolve().then( function() {
				queued = false;
				placeButtons();
			});
		}

		new MutationObserver( schedule ).observe( cart, { childList: true, subtree: true } );
		data.subscribe( schedule, CART_STORE );
		schedule();
	});

	// Keys of the lines the latest move took out of the cart.
	let moved = [];

	// The core and Pro scripts both report a moved line with the classic cart's
	// wc_update_cart. On a block cart the wrong thing answers it: WooCommerce loads
	// cart.js on every cart page, and with no classic cart form to refresh, cart.js
	// reloads the whole page. It listens on document, so the event stops here.
	//
	// The block gets the cart through extensionCartUpdate() rather than WooCommerce's
	// wc-blocks_removed_from_cart event, which throws the whole block back to its
	// loading skeleton until the cart has been fetched again. The classic fragments
	// a theme's header cart is drawn from are refreshed alongside.
	$( document.body ).on( 'wc_update_cart', function( e ) {
		e.stopPropagation();

		// Both scripts mark the button wishlisted before reporting the move.
		moved = $( '.wp-block-woocommerce-cart .wc-block-cart-items__row' )
			.has( '.wpmozo_cart_block_button .wpmozo_wishlisted' )
			.map( function() {
				return this.getAttribute( 'data-cart-item-key' );
			})
			.get();

		let done = function() {
			moved = [];
		};

		checkout.extensionCartUpdate( { namespace: NAMESPACE, data: {} } ).then( done, done );
		$( document.body ).trigger( 'wc_fragment_refresh' );
	});

	// A line that leaves the cart without the block removing it gets a "was removed
	// from your cart" notice. These went to the wishlist, which has said so already.
	hooks.addFilter( 'woocommerce_show_cart_item_removed_notice', NAMESPACE, function( show, item ) {
		return -1 === moved.indexOf( item.key ) ? show : false;
	});

})( jQuery, wp.data, wp.hooks, wc.blocksCheckout );
