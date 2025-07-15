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
				moveToWishlist  = $this.hasClass('wpmozo_move_to_wishlist_button') ? 'yes' : 'no';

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
						$this.closest('.wpmozo_wishlist_modal').find('.wpmozo_wishlist_modal_close_icon').trigger('click');
					} else {
						$this.closest('.wpmozo_wishlist_modal_content').find('.wpmozo_cookies_products .wpmozo_cookie_product_checkbox:checked').each(function(){
							let $product = $(this).closest('.wpmozo_cookies_product');
							$product.fadeOut('fast', function(){
								setTimeout(function(){
									$product.remove();
								}, 500);
							});
						});
					}
				},
				error: function () {
					alert('Oops!! Something went wrong!! Try later!');
				}
			});
		});

		$('body').on('click', '.wpmozo_remove_wishlisted_product', function(e){
			e.preventDefault();
			let $this 		= $(this),
				$product 	= $this.closest('.wpmozo_wishlisted_product'),
				$productId 	= parseInt( $product.data('product_id') );

			if ( '' === $productId ) {
				return false;
			}	

			if ( confirm( 'Are you sure you want to remove the selected products from the wishlist?' ) ) {		
				$.ajax({
					type: "POST",
					url: wpmozo_wishlist_lite_frontend.ajaxurl,
					data: {
						action: 'wpmozo_remove_wishlisted_products',
						nonce: wpmozo_wishlist_lite_frontend.ajax_nonce,
						product_ids: [ $productId ]
					},
					success: function (response) {
						if ( response.success ) {
							if ( $this.closest('.wpmozo_wishlists').find('.wpmozo_wishlisted_products_pagination_wrapper').length > 0 ) {
		        		    	let fields = {
		        		    		'action': 'wpmozo_get_wishlisted_products_total_pages', 
		        	                'nonce': wpmozo_wishlist_lite_frontend.ajax_nonce
		        		    	};
		        		    	$.ajax({
		        	                type: 'POST',  
		        	                url: wpmozo_wishlist_lite_frontend.ajaxurl,
		        	                data: fields,
		        	                success: function(response) {
	        	                		let $pagination_wrapper = $this.closest('.wpmozo_wishlists').find('.wpmozo_wishlisted_products_pagination_wrapper'),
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
											}

						            	$pagination.twbsPagination('destroy');
						            	$pagination.WPMozoWishlistPagination( $options );
	        	                	}
	        	            	});
	                    	} else {
	                    		$product.fadeOut('fast', function(){
									$(this).remove();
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