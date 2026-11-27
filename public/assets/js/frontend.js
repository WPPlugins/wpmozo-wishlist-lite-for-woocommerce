(function( $ ) {
	'use strict';

	$.fn.WPMozoWishlistPagination = function( $options = {} ) {
        let $defaults = {
                paginationClass: 'wpmozo_wishlist_frontend_pagination',
                href: false,
                hideOnlyOnePage: true,
                totalPages: 1,
                visiblePages: 10,
                startPage: 1,
                initiateStartPageClick: false,
                first: false,
                last: false,
                prev: 'Prev',
                next: 'Next',
            },
            $pagination = this;
        
        $options = $.extend({}, $defaults, $options);
        $pagination.twbsPagination($options);
    }

	$(function() {

		if ( $('body').find('#wpmozo_cookies_products_modal').length > 0 ) {
			setTimeout( function(){
				$('body').find('#wpmozo_cookies_products_modal').fadeIn(500);
			}, 3000 );
		}

		if ( ! $('body').hasClass('wpmozo_wishlist_secondary_click_enabled') ) {
			$('body').find('.wpmozo_add_to_wishlist_button.wpmozo_wishlisted').each(function(){
				$(this).attr('disabled',true);
			});
		}

	    if ( $('body').find('.wpmozo_wishlisted_products_pagination_wrapper').length > 0 ) {
	        let $pagination_wrapper = $('body').find('.wpmozo_wishlisted_products_pagination_wrapper'),
	            $wrapper            = $pagination_wrapper.closest('.wpmozo_wishlists'),
	            $pagination         = $pagination_wrapper.find('ul'),
	            $totalPages         = isNaN( $pagination_wrapper.data('total_pages') ) || 0 === parseInt( $pagination_wrapper.data('total_pages') ) ? 1 : parseInt( $pagination_wrapper.data('total_pages') ),
	            $options            = {
	                totalPages: $totalPages,
	                onPageClick: function (event, page) {
	                    $wrapper.fadeTo( 'fast', 0.2 );
	                    $.ajax({
	                        type: 'POST',  
	                        url: wpmozo_wishlist_lite_frontend.ajaxurl,
	                        data: {
	                            action: 'wpmozo_get_wishlisted_products', 
	                            nonce: wpmozo_wishlist_lite_frontend.ajax_nonce,
	                            page: page
	                        },
	                        success: function(response) {
	                            $wrapper.fadeTo( '100', 1 );
	                            if ( response.success ) {
	                                $wrapper.find('.wpmozo_wishlisted_products_wrapper').html(response.products);
	                                rehidePendingRemoval();

	                                let topHeaderHeight     = 0,
	                                    mainHeaderHeight    = 0,
	                                    tbHeaderHeight      = 0;

	                                if ( $('body').find('#top-header').length > 0 && $('body').hasClass('et_fixed_nav') ) {
	                                    topHeaderHeight = parseFloat( $('#top-header').innerHeight() );
	                                }
	                                
	                                if ( $('body').find('#main-header').length > 0 && $('body').hasClass('et_fixed_nav') ) {
	                                    mainHeaderHeight = parseFloat( $('#main-header').innerHeight() );
	                                }

	                                if ( $('body').find('.et-l--header').length > 0 && $('body').find('.et-l--header .et_builder_inner_content').hasClass('has_et_pb_sticky') ) {
	                                    tbHeaderHeight = parseFloat( $('.et-l--header').innerHeight() );
	                                }

	                                let headerHeight = topHeaderHeight + mainHeaderHeight + tbHeaderHeight + 50;
	                                $('html, body').animate({
	                                    scrollTop: ( $wrapper.offset().top - headerHeight )
	                                });
	                            }
	                        }
	                    });
	                }
	            };
	        $pagination.WPMozoWishlistPagination( $options );
	    }

		$('body').on('click', '.wpmozo_add_to_wishlist_button', function(e) {
			e.preventDefault();

			if (
				$(this).hasClass('wpmozo_freeze') ||
				( $(this).hasClass('wpmozo_wishlisted') && ! $('body').hasClass('wpmozo_wishlist_secondary_click_enabled') )
			) {
				return false;
			}
			
			let $this 	  		= $(this),
				productId 		= parseInt( $this.data('product_id') ),
				buttonType		= $this.data('button_type'),
				wishlistId  	= wpmozo_wishlist_lite_frontend.default_wishlist ? wpmozo_wishlist_lite_frontend.default_wishlist : 0,
				wishlistName 	= 'My Wishlist',
				wishlistPrivacy = 'private',
				moveToWishlist  = $this.hasClass('wpmozo_move_to_wishlist_button') ? 'yes' : 'no',
				// Cart block rows carry their line's key; in the classic cart the button
				// carries it itself, and closest() starts at the button.
				cartItemKey 	= $this.closest('[data-cart-item-key]').attr('data-cart-item-key') || '';

			if ( ( productId && 0 === productId ) || ! productId ) {
				return false;
			}

			$this.addClass('wpmozo_freeze');

			if ( $this.hasClass('wpmozo_wishlisted') && $('body').hasClass('wpmozo_wishlist_secondary_click_enabled') ) {
				let $data = {
					'action'		: 'wpmozo_remove_wishlisted_products',
					'nonce'			: wpmozo_wishlist_lite_frontend.ajax_nonce,
					'button_type'	: buttonType,
					'product_ids'	: [ productId ]
				};

				wpmozo_wishist_perform_ajax( $data, function(response) {
					$this.removeClass('wpmozo_freeze');
					if ( response['success'] ) {
						$this.removeClass('wpmozo_wishlisted');
						$('body').append( response['notification'] );
						$('body').find('.wpmozo_wishlist_notification').fadeIn('fast', function(){
							$this.html( response['wishlist_text'] );
							$this.attr( 'title', response['wishlist_title_text'] ); 
							let $notification = $(this);
							setTimeout( function(){
								$notification.removeClass('wpmozo_wishlist_slideLeft');
								$notification.addClass('wpmozo_wishlist_slideRight');
								setTimeout( function(){
									$notification.remove();
								}, 500);
							}, 2000);
						});
					}
				});
			} else {
				$.ajax({
					type: "POST",
					url: wpmozo_wishlist_lite_frontend.ajaxurl,
					data: {
						action: 'wpmozo_add_product_to_wishlist',
						security: wpmozo_wishlist_lite_frontend.ajax_nonce,
						product_id: productId,
						button_type: buttonType,
						wishlist_id: wishlistId,
						wishlist_name: wishlistName,
						move_to_wishlist: moveToWishlist,
						cart_item_key: cartItemKey,
						privacy: wishlistPrivacy
					},
					success: function (response) {
						$this.removeClass('wpmozo_freeze');
						if ( response ) {
							if ( response['success'] ) {
								$this.addClass('wpmozo_wishlisted');
								$this.attr('disabled',true);
								$this.html( response['wishlisted_text'] );
								if ( response['removed_from_wishlist_text'] ) {
									$this.attr( 'title', response['removed_from_wishlist_text'] );
								} else {
									$this.attr( 'title', response['wishlisted_title_text'] );
								}
								if ( $this.hasClass('wpmozo_move_to_wishlist_button') ) {
									if ( response.removed ) {
										$( document.body ).trigger('wc_update_cart');
										$this.parents('.cart_item').fadeOut();
									}
								}
								$('body').append( response['notification'] );
								$('body').find('.wpmozo_wishlist_notification').fadeIn('fast', function(){
									let $notification = $(this);
									setTimeout( function(){
										$notification.removeClass('wpmozo_wishlist_slideLeft');
										$notification.addClass('wpmozo_wishlist_slideRight');
										setTimeout( function(){
											$notification.remove();
										}, 500);
									}, 2000);
								});
							} else {
								$('body').append( response['notification'] );
								$('body').find('.wpmozo_wishlist_notification').fadeIn('fast', function(){
									let $notification = $(this);
									setTimeout( function(){
										$notification.removeClass('wpmozo_wishlist_slideLeft');
										$notification.addClass('wpmozo_wishlist_slideRight');
										setTimeout( function(){
											$notification.remove();
										}, 500);
									}, 2000);
								});
							}
						}
					},
					error: function () {
						alert('Oops!! Something went wrong!! Try later!');
					}
				});
			}
		});

		$('body').on( 'click', '.wpmozo_cookie_product_checkbox', function() {
			let selected = new Array();
	        $(this).closest('.wpmozo_cookies_products').find('.wpmozo_cookie_product_checkbox:checked').each(function(){
	            selected.push( $(this).val() );
	        });
	        $(this).closest('.wpmozo_wishlist_modal').find('.wpmozo_cookies_selected_products').val(selected);
		});

		$('body').on( 'click', '.wpmozo_add_cookies_products, .wpmozo_remove_cookies_products', function(e){
			e.preventDefault();
			let $this 		= $(this),
				$action 	= $this.hasClass('wpmozo_add_cookies_products') ? 'link' : 'remove',
				$products 	= $this.closest('.wpmozo_cookies_product_actions').find('.wpmozo_cookies_selected_products').val();
			
			if ( '' === $products ) {
				return false;
			}
					
			$.ajax({
				type: "POST",
				url: wpmozo_wishlist_lite_frontend.ajaxurl,
				data: {
					action: 'wpmozo_cookies_products_action',
					security: wpmozo_wishlist_lite_frontend.ajax_nonce,
					event: $action,
					products: $products
				},
				success: function (response) {
					let $selected 		= parseInt( $products.split(',').length ),
						$total_products = parseInt( $this.closest('.wpmozo_wishlist_modal').find('.wpmozo_cookies_product').length );

					if ( $selected === $total_products ) {
						$('body').append( response['notification'] );
						$('body').find('.wpmozo_wishlist_notification').fadeIn('fast', function(){
							let $notification = $(this);
							setTimeout( function(){
								$notification.removeClass('wpmozo_wishlist_slideLeft');
								$notification.addClass('wpmozo_wishlist_slideRight');
								setTimeout( function(){
									$notification.remove();
								}, 500);
							}, 2000);
						});
						$this.closest('.wpmozo_wishlist_modal').find('.wpmozo_wishlist_modal_close_icon').trigger('click');
					} else {
						$this.closest('.wpmozo_wishlist_modal_content').find('.wpmozo_cookies_products .wpmozo_cookie_product_checkbox:checked').each(function(){
							let $product = $(this).closest('.wpmozo_cookies_product');
							$product.fadeOut('fast', function(){
								setTimeout(function(){
									$product.remove();
								}, 500);
							});
							$('body').append( response['notification'] );
							$('body').find('.wpmozo_wishlist_notification').fadeIn('fast', function(){
								let $notification = $(this);
								setTimeout( function(){
									$notification.removeClass('wpmozo_wishlist_slideLeft');
									$notification.addClass('wpmozo_wishlist_slideRight');
									setTimeout( function(){
										$notification.remove();
									}, 500);
								}, 2000);
							});
						});
					}
				},
				error: function () {
					alert('Oops!! Something went wrong!! Try later!');
				}
			});
		});

		// One pending batch of soft-removed cards rather than one timer per card.
		// Committing a removal redraws the lists from the database, so a card still
		// sitting in its own undo window came straight back.
		let pendingRemoval = null;

		// The countdown ring's animation in frontend.css runs for the same 6s.
		const UNDO_SECONDS = 6;

		// Every card on the page for these products. A page can carry more than one
		// wishlist block, and the same product shows up in each of them.
		function cardsFor( ids ) {
			return $( $.map( ids, function( id ){
				return '.wpmozo_wishlisted_product[data-product_id="' + id + '"]';
			}).join(',') );
		}

		// Detach the bar and its timer, handing the batch to the caller to finish.
		function takePendingRemoval() {
			let batch = pendingRemoval;

			if ( batch ) {
				clearTimeout( batch.timer );
				clearInterval( batch.ticker );
				batch.$bar.remove();
				pendingRemoval = null;
			}

			return batch;
		}

		function restorePendingRemoval( batch ) {
			cardsFor( batch.ids ).removeClass('wpmozo_pending_removal').show();
		}

		// Redrawing a list brings back the cards whose undo window is still open.
		function rehidePendingRemoval() {
			if ( pendingRemoval ) {
				cardsFor( pendingRemoval.ids ).addClass('wpmozo_pending_removal').hide();
			}
		}

		function removalUndoText( count ) {
			let i18n = ( wpmozo_wishlist_lite_frontend.i18n || {} );

			if ( count > 1 ) {
				return ( i18n.removed_multiple || '%d items removed from wishlist.' ).replace( '%d', count );
			}

			return i18n.removed || 'Item removed from wishlist.';
		}

		function undoSecondsText( seconds ) {
			let i18n = ( wpmozo_wishlist_lite_frontend.i18n || {} );

			return ( i18n.seconds_left || '%d sec' ).replace( '%d', seconds );
		}

		// Back to a full ring and the full count, for a new bar or an extended window.
		function restartUndoCountdown( batch ) {
			let ring 		= batch.$bar.find('.wpmozo_wishlist_undo_ring').get(0),
				$seconds 	= batch.$bar.find('.wpmozo_wishlist_undo_seconds'),
				left 		= UNDO_SECONDS;

			// Taking the animation off and forcing a layout before handing it back is
			// what makes the browser run it again from the start.
			ring.style.animation = 'none';
			ring.getBoundingClientRect();
			ring.style.animation = '';

			$seconds.text( undoSecondsText( left ) );
			clearInterval( batch.ticker );
			batch.ticker = setInterval( function(){
				left = Math.max( left - 1, 1 );
				$seconds.text( undoSecondsText( left ) );
			}, 1000 );
		}

		// Pull a paginated list back from the server so its page count and contents
		// catch up with what was just deleted.
		function refreshWishlistedProducts( $list, scrollIntoView ) {
							if ( $list.find('.wpmozo_wishlisted_products_pagination_wrapper').length > 0 ) {
		        		    	let fields = {
		        		    		'action': 'wpmozo_get_wishlisted_products_total_pages', 
		        	                'nonce': wpmozo_wishlist_lite_frontend.ajax_nonce
		        		    	};
		        		    	$.ajax({
		        	                type: 'POST',  
		        	                url: wpmozo_wishlist_lite_frontend.ajaxurl,
		        	                data: fields,
		        	                success: function(response) {
	        	                		let $pagination_wrapper = $list.find('.wpmozo_wishlisted_products_pagination_wrapper'),
	    						            $wrapper   			= $pagination_wrapper.closest('.wpmozo_wishlists'),
	    						            $pagination         = $pagination_wrapper.find('ul'),
											totalPages 			= response.total_pages,
											currentPage 		= $pagination.twbsPagination('getCurrentPage'),
											$options 			= {
												startPage: currentPage,
							                	totalPages: totalPages,
							                	initiateStartPageClick: true,
												onPageClick: function (event, page) {
								                    $.ajax({
								                        type: 'POST',  
								                        url: wpmozo_wishlist_lite_frontend.ajaxurl,
								                        data: {
								                            action: 'wpmozo_get_wishlisted_products', 
								                            nonce: wpmozo_wishlist_lite_frontend.ajax_nonce,
								                            page: page
								                        },
								                        success: function(response) {
								                            if ( response.success ) {
								                                $wrapper.find('.wpmozo_wishlisted_products_wrapper').html(response.products);
								                                rehidePendingRemoval();

								                                let topHeaderHeight     = 0,
								                                    mainHeaderHeight    = 0,
								                                    tbHeaderHeight      = 0;

								                                if ( $('body').find('#top-header').length > 0 && $('body').hasClass('et_fixed_nav') ) {
								                                    topHeaderHeight = parseFloat( $('#top-header').innerHeight() );
								                                }
								                                
								                                if ( $('body').find('#main-header').length > 0 && $('body').hasClass('et_fixed_nav') ) {
								                                    mainHeaderHeight = parseFloat( $('#main-header').innerHeight() );
								                                }

								                                if ( $('body').find('.et-l--header').length > 0 && $('body').find('.et-l--header .et_builder_inner_content').hasClass('has_et_pb_sticky') ) {
								                                    tbHeaderHeight = parseFloat( $('.et-l--header').innerHeight() );
								                                }

								                                // Only the list the customer acted on scrolls; the others are being
								                                // refreshed behind their back and must not yank the page around.
								                                if ( scrollIntoView ) {
									                                let headerHeight = topHeaderHeight + mainHeaderHeight + tbHeaderHeight + 50;
									                                $('html, body').animate({
									                                    scrollTop: ( $wrapper.offset().top - headerHeight )
									                                });
								                                }
								                            }
								                        }
								                    });
								                }
											}

						            	$pagination.twbsPagination('destroy');
						            	$pagination.WPMozoWishlistPagination( $options );
	        	                	}
	        	            	});
			}
		}

		function commitRemoval( batch ) {
			$.ajax({
				type: "POST",
				url: wpmozo_wishlist_lite_frontend.ajaxurl,
				data: {
					action: 'wpmozo_remove_wishlisted_products',
					nonce: wpmozo_wishlist_lite_frontend.ajax_nonce,
					product_ids: batch.ids
				},
				success: function (response) {
					if ( response.success ) {
						cardsFor( batch.ids ).remove();
						$('body').find('.wpmozo_wishlists').each( function(){
							refreshWishlistedProducts( $(this), this === batch.origin );
						});
					} else {
						restorePendingRemoval( batch );
					}
				},
				error: function () {
					// deletion failed — put the cards back
					restorePendingRemoval( batch );
					alert('Oops!! Something went wrong!! Try later!');
				}
			});
		}

		// Leaving the page inside the undo window used to lose the removal outright:
		// the timer died with the page and nothing ever reached the server. A beacon
		// still goes out while the page is unloading, so send what is pending.
		//
		// The beacon arrives, but on a reload it arrives too late to matter: pagehide
		// runs after the browser has already asked for the next page, so that page is
		// rendered from a table the product is still in and the card comes back for one
		// load. Hence the ids are also carried across and settled on the way in.
		const REMOVAL_STASH = 'wpmozo_pending_removal';

		function flushRemovalOnUnload() {
			if ( ! pendingRemoval ) {
				return;
			}

			let batch	= takePendingRemoval(),
				payload	= new URLSearchParams();

			try {
				sessionStorage.setItem( REMOVAL_STASH, JSON.stringify( batch.ids ) );
			} catch ( e ) {
				// Private mode or a full quota; the beacon below is still worth a try.
			}

			if ( ! navigator.sendBeacon ) {
				return;
			}

			payload.append( 'action', 'wpmozo_remove_wishlisted_products' );
			payload.append( 'nonce', wpmozo_wishlist_lite_frontend.ajax_nonce );
			$.each( batch.ids, function( index, id ){
				payload.append( 'product_ids[]', id );
			});

			navigator.sendBeacon( wpmozo_wishlist_lite_frontend.ajaxurl, payload );
		}

		// Hide what left with the last page straight away, then re-send it. The
		// handler reports success whether or not the beacon got there first, so
		// re-sending settles both outcomes without waiting for another reload, and
		// the redraw afterwards puts the card back if the delete really did fail.
		function settleStashedRemoval() {
			let stashed;

			try {
				stashed = JSON.parse( sessionStorage.getItem( REMOVAL_STASH ) || '[]' );
				sessionStorage.removeItem( REMOVAL_STASH );
			} catch ( e ) {
				return;
			}

			if ( ! Array.isArray( stashed ) || ! stashed.length ) {
				return;
			}

			cardsFor( stashed ).hide();

			$.ajax({
				type: 'POST',
				url: wpmozo_wishlist_lite_frontend.ajaxurl,
				data: {
					action: 'wpmozo_remove_wishlisted_products',
					nonce: wpmozo_wishlist_lite_frontend.ajax_nonce,
					product_ids: stashed
				},
				complete: function () {
					$('body').find('.wpmozo_wishlists').each( function(){
						refreshWishlistedProducts( $(this), false );
					});
				}
			});
		}

		$(window).on( 'pagehide', flushRemovalOnUnload );

		settleStashedRemoval();

		$('body').on('click', '.wpmozo_remove_wishlisted_product', function(e){
			e.preventDefault();
			let $product 	= $(this).closest('.wpmozo_wishlisted_product'),
				$productId 	= parseInt( $product.data('product_id') );

			if ( ! $productId || $product.hasClass('wpmozo_pending_removal') ) {
				return false;
			}

			// Soft-remove with an undo window: hide the card now and only delete it
			// server-side once the window closes, so an accidental click is recoverable.
			cardsFor( [ $productId ] ).addClass('wpmozo_pending_removal').hide();

			if ( ! pendingRemoval ) {
				// The countdown stays out of the status region, or a screen reader would
				// read every tick.
				let i18n = ( wpmozo_wishlist_lite_frontend.i18n || {} ),
					$undo = $(
						'<div class="wpmozo_wishlist_undo_bar" role="status">' +
							'<svg class="wpmozo_wishlist_undo_icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' +
								'<path d="M3.5 6h17M9 6V4.5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1V6M5.5 6l1 13.5A1.5 1.5 0 0 0 8 21h8a1.5 1.5 0 0 0 1.5-1.5l1-13.5M9.5 10v7M12 10v7M14.5 10v7"/>' +
							'</svg>' +
							'<span class="wpmozo_wishlist_undo_text"></span> ' +
							'<button type="button" class="wpmozo_wishlist_undo_button"></button>' +
							'<span class="wpmozo_wishlist_undo_countdown" aria-hidden="true">' +
								'<svg viewBox="0 0 36 36" focusable="false">' +
									'<circle class="wpmozo_wishlist_undo_track" cx="18" cy="18" r="15.9155"/>' +
									'<circle class="wpmozo_wishlist_undo_ring" cx="18" cy="18" r="15.9155"/>' +
								'</svg>' +
								'<span class="wpmozo_wishlist_undo_seconds"></span>' +
							'</span>' +
						'</div>'
					);

				$undo.find('.wpmozo_wishlist_undo_button').text( i18n.undo || 'Undo' ).on('click', function(){
					restorePendingRemoval( takePendingRemoval() );
				});
				$('body').append( $undo );

				// origin only decides which list may scroll when the redraw lands.
				pendingRemoval = { ids: [], $bar: $undo, timer: null, ticker: null, origin: $product.closest('.wpmozo_wishlists').get(0) };
			}

			pendingRemoval.ids.push( $productId );
			pendingRemoval.$bar.find('.wpmozo_wishlist_undo_text').text( removalUndoText( pendingRemoval.ids.length ) );

			// Each further removal extends the window so the whole burst commits once.
			clearTimeout( pendingRemoval.timer );
			pendingRemoval.timer = setTimeout( function(){
				commitRemoval( takePendingRemoval() );
			}, UNDO_SECONDS * 1000 );
			restartUndoCountdown( pendingRemoval );
		});

		$('body').on( 'click', '.wpmozo_wishlist_modal_close_icon', function(e) {
			e.preventDefault();
			let $modal = $(this).closest('.wpmozo_wishlist_modal');
			$modal.fadeOut('fast');
		});

		/* Close modal on esc key after its fully rendered */
		$(document).on('keyup', function(e){
			if ( e.keyCode === 27 ) {
				let $modal = $('body').find('.wpmozo_wishlist_modal');
				$modal.fadeOut('fast');
			}
		});

	});

	function wpmozo_wishist_perform_ajax( $data, callback ) {
	    $.ajax({
	    	type: 'POST',  
	    	url: wpmozo_wishlist_lite_frontend.ajaxurl, 
	    	data: $data,
	    	success: function(response) {
	    	    callback(response);
	    	},
	    	error: function() {
	    	 	callback('error');  
	    	}
		});
	}

	/* Script Vadlidation */
	function validateScript(pass){
	    let filter =  /<script>/i;
	    if ( filter.test(pass) ) {
	        return false;   
	    } else {
	        return true;
	    }
	}

	/* HTML Vadlidation */
	function validateHTML(pass){
	    let filter =  /</;
	    if ( filter.test(pass) ) {
	        return false;   
	    } else {
	        return true;
	    }
	}

})( jQuery );