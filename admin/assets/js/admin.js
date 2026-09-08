(function( $ ) {
	'use strict';

	$.fn.WPMozoWishlistPanelPagination = function( $options = {} ) {
        let $defaults = {
                paginationClass: 'wpmozo_panel_pagination',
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

		// Settings auto-save: any field change persists its whole section, so the
		// panel has no Save button. Saving the section (not just the one field) keeps
		// it a single round trip and matches what the old button submitted.
		function wpmozoUpdateOptions( $this ) {
			$('.wpmozo_panel_ajax_processor').fadeIn('slow');

			let $section = $this.closest('.wpmozo_panel_active_section'),
				options  = [];

			$section.find('.wpmozo_panel_field').each(function(){
				let $input  = $(this).find('.wpmozo_panel_value'),
					name    = $input.attr('name'),
					value   = $input.val(),
					params  = { 'name' : name, 'value' : value };
				options.push(params);
			});

			$.ajax({
				type: "POST",
				url: wpmozo_wishlist_lite_admin.ajaxurl,
				data: {
					action: 'wpmozo_wishlist_panel_save_settings',
					security: wpmozo_wishlist_lite_admin.ajaxnonce,
					options: options,
				},
				success: function (response) {
					if ( 'success' === response.trim() ) {
						setTimeout( function() {
							$('.wpmozo_panel_ajax_processor').fadeOut('slow');
						}, 800);
					}
				},
				error: function () {
					$('.wpmozo_panel_ajax_processor').fadeOut('slow');
					alert('Oops!! Something went wrong!! Try later!');
				}
			});
		}

		function wpmozoDebounce(fn, delay) {
			let timer;
			return function(...args) {
				clearTimeout(timer);
				timer = setTimeout(() => fn.apply(this, args), delay);
			};
		}

		// Font-size slider: keep the range, the number and the unit in sync and mirror
		// them into the hidden .wpmozo_panel_value, which is what actually gets saved.
		function wpmozoUpdateRangeBg($range) {
			let val = ( $range.val() - $range.attr('min') ) / ( $range.attr('max') - $range.attr('min') ),
				percent = val * 100;
			$range.css('background', 'linear-gradient(to right, #3cda85 0%, #3cda85 ' + percent + '%, #e2e8f0 ' + percent + '%, #e2e8f0 100%)');
		}

		function wpmozoUpdateRangeOptionValue($size, $unit, $option, save) {
			$option.val( $size.val() + $unit.val() );
			// don't fire a save on the initial sync, only on real user input
			if ( save ) {
				$option.trigger('change');
			}
		}

		function wpmozoSyncRange($range, $size) {
			$size.val( $range.val() );
			wpmozoUpdateRangeBg( $range );
		}

		const wpmozoDebouncedUpdateRangeOptionValue = wpmozoDebounce(function($size, $unit, $option) {
			wpmozoUpdateRangeOptionValue($size, $unit, $option, true);
		}, 500);

		$('body').find('.wpmozo_range_slider').each(function(){
			let $this   = $(this),
				$size   = $this.closest('.wpmozo_panel_font_range_slider').find('.wpmozo_range_slider_value'),
				$unit   = $this.closest('.wpmozo_panel_font_range_slider').find('.wpmozo_font_size_unit'),
				$option = $this.closest('.wpmozo_panel_field_control').find('.wpmozo_panel_value');

			$this.on('input change', function(){
				wpmozoSyncRange($this, $size);
				wpmozoDebouncedUpdateRangeOptionValue($size, $unit, $option);
			});

			$size.on('input change', function(){
				let val = parseFloat( $size.val() ) || 0;
				$this.val(val);
				wpmozoUpdateRangeOptionValue($size, $unit, $option, true);
				wpmozoUpdateRangeBg($this);
			});

			$unit.on('change', function(){
				wpmozoUpdateRangeOptionValue($size, $unit, $option, true);
			});

			wpmozoUpdateRangeBg($this);
			wpmozoUpdateRangeOptionValue($size, $unit, $option, false);
		});

		$('body').on('click', '.wpmozo_copy_shortcode:not(.wpmozo_copied)', function() {
			let $this 		= $(this),
				$shortcode 	= $this.prev('.wpmozo_panel_textfield').val(),
				$temp 		= $("<input>");

			$this.addClass('wpmozo_copied');
			$("body").append($temp);
			$temp.val($shortcode).select();
			document.execCommand("copy");
			$temp.remove();
			
			$this.find('.wpmozo_copy_svg').fadeOut('fast',function(){
				$this.find('.wpmozo_check_svg').fadeIn('fast');
			});

			setTimeout(function(){
				$this.find('.wpmozo_check_svg').fadeOut('fast',function(){
					$this.find('.wpmozo_copy_svg').fadeIn('fast');
					$this.removeClass('wpmozo_copied');
				});
			}, 2000);
		});

		// WooCommerce's settings script hides every .iris-picker on a body click, for its own
		// colour fields. Our picker's close() runs after that and toggles the panel straight
		// back into view, so dismissing it takes two clicks. End the close on an explicit hide.
		$.widget( 'wp.wpColorPicker', $.wp.wpColorPicker, {
			close : function() {
				this._super();
				this.element.iris( 'hide' );
			}
		});

		$('.wpmozo_panel_colorpicker').wpColorPicker({
			change : function( e, ui ) {
				if ( $( e.target ).is( $('.wpmozo_panel_value') ) ) {
					let $this = $( e.target );
					// let the picker settle on the released colour before saving
					setTimeout( function() {
						wpmozoUpdateOptions( $this );
					}, 500);
				}
			},
			clear : function() {
				// Clear empties the input but fires no change event, so save it here.
				let $input = $(this).closest('.wp-picker-container').find('.wpmozo_panel_value');
				if ( $input.length ) {
					wpmozoUpdateOptions( $input );
				}
			}
		});

		$('body').on( 'click', '.wpmozo_panel_menu_item', function(){
	        if ( $(this).hasClass('wpmozo_panel_active_menu_item') ) {
	            return false;
	        }

	        let section 	= $($(this).data('href')),
	        	saveText 	= $('.wpmozo_panel_save_options').find('.wpmozo_panel_save_text').data('text');

	        $('.wpmozo_panel_menu_item').removeClass('wpmozo_panel_active_menu_item');
	        $(this).addClass('wpmozo_panel_active_menu_item');
	        $('.wpmozo_panel_section').removeClass('wpmozo_panel_active_section');
	        section.addClass('wpmozo_panel_active_section');
	        $('.wpmozo_panel_save_options').removeClass('success');
	    	$('.wpmozo_panel_save_options').removeClass('error');
	    	$('.wpmozo_panel_save_options').find('.wpmozo_panel_save_text').text(saveText);
	    });

	    $('body').on('click', '.wpmozo_panel_toggle', function(){
	        if ( true === $(this).prop('checked') ) {
	            $(this).val('on');
	        } else {
	            $(this).val('off');
	        }
	    });

	    // A field shows when ANY of its depends_on fields currently holds one of the
	    // depends_on_value options — OR across the list, and each option list is
	    // comma-separated. data-relation is emitted in markup but not read; every
	    // dependency in these panels is an OR.
	    $('.wpmozo_panel_field[data-dependency="yes"]').each(function(){
	        let ids  = $(this).data('depends_on').split(','),
	        	flag = 0;

	        if ( $(this).data('depends_on_value') ) {
	        	let dependsOnValue = String( $(this).data('depends_on_value') ).split(',');
	        	$.each(ids, function (i) {
		        	let id = '#' + $.trim(ids[i]);
		        	if ( dependsOnValue.includes($(id).val()) ) {
	                    flag = 1;
	                }
		        });
	        } else {
	        	$.each(ids, function (i) {
		        	let id = '#' + $.trim(ids[i]);
		        	if ( $(id).prop('checked') ) {
	                    flag = 1;
	                }
		        });
	        }

	        if ( flag === 1 ) {
                $(this).css('display', 'block');
            } else {
            	$(this).css('display', 'none');
            }
	    });

	    $('body').find('.wpmozo_panel_field[data-dependency="yes"]').each(function(){
	    	let $this = $(this),
	    		ids	  = $this.data('depends_on').split(',');

	    	if ( $(this).data('depends_on_value') ) {
	    		let dependsOnValue = String( $(this).data('depends_on_value') ).split(',');
	    		$.each(ids, function (i) {
		    		let id = '#' + $.trim(ids[i]);
		    		// Re-check every depends_on field, not just the one that changed,
		    		// so an OR dependency stays visible while any of them matches.
		    		$(id).on('click change', function(){
		    			let flag = 0;
		    			$.each(ids, function (j) {
		    				if ( dependsOnValue.includes($('#' + $.trim(ids[j])).val()) ) {
		    					flag = 1;
		    				}
		    			});
		    			if ( flag === 1 ) {
		    				$this.fadeIn('fast');
		    			} else {
		    				$this.fadeOut('fast');
		    			}
		    		});
	    		});
	    	} else {
	    		$.each(ids, function (i) {
		    		let id = '#' + $.trim(ids[i]);
		    		$(id).on('click', function(){
		    			if ( $(this).prop('checked') ) {
		    				$this.fadeIn('fast');
		    			} else {
		    				$this.fadeOut('fast');
		    			}
		    		});
	    		});
	    	}
	    });
	    
	    $('body').on('change', '.wpmozo_panel_value', function() {
	    	wpmozoUpdateOptions( $(this) );
	    });

	    let tab = wpmozo_get_uri_attributes('tab');
	    if( tab !== '' && typeof(tab) !== undefined ) {
	        $('.wpmozo_panel_menu li[data-href=#wpmozo_panel_'+tab+'_section]').trigger('click');
	    }

	    /* Works on filter */
	    $('body').on('change', '.wpmozo_panel_popular_products_filter', function(){
	    	let fields = {
	    		'action': 'wpmozo_get_popular_products', 
                'nonce': wpmozo_wishlist_lite_admin.ajaxnonce
	    	};

	    	$('.wpmozo_panel_popular_products_filter').each(function(){
	            fields[$(this).attr('name')] = $(this).val();
	    	});

	    	let $wrapper = $(this).closest('.wpmozo_panel_section');
	    	$wrapper.fadeTo( 'fast', 0.2 );

	    	$.ajax({
                type: 'POST',  
                url: wpmozo_wishlist_lite_admin.ajaxurl,
                data: fields,
                success: function(response) {
                	$wrapper.fadeTo( '100', 1 );
                    if ( response.success ) {
                        $wrapper.find('.wpmozo_panel_popular_products').html(response.products);
                        if ( $('body').find('.wpmozo_popular_products_pagination_wrapper').length > 0 ) {
					        let $pagination_wrapper = $('body').find('.wpmozo_popular_products_pagination_wrapper'),
					            $wrapper            = $pagination_wrapper.closest('.wpmozo_panel_section'),
					            $pagination         = $pagination_wrapper.find('ul'),
					            $options            = {
					                totalPages: response.total_pages,
					                onPageClick: function (event, page) {
					                    $wrapper.fadeTo( 'fast', 0.2 );
					                    let searchTerm 	= $wrapper.find('#wpmozo_panel_popular_product_search').val(),
					                    	sortOrder 	= $wrapper.find('#wpmozo_panel_popular_product_sorting').val(),
					                    	limit 		= parseInt( $wrapper.find('#wpmozo_panel_popular_product_per_page').val() );
					                    $.ajax({
					                        type: 'POST',  
					                        url: wpmozo_wishlist_lite_admin.ajaxurl,
					                        data: {
					                            action: 'wpmozo_get_popular_products', 
					                            nonce: wpmozo_wishlist_lite_admin.ajaxnonce,
					                            product_search: searchTerm,
					                            product_sort_order: sortOrder,
					                            page: page,
					                            products_per_page: limit
					                        },
					                        success: function(response) {	                     
					                            $wrapper.fadeTo( '100', 1 );
					                            if ( response.success ) {
					                                $wrapper.find('.wpmozo_panel_popular_products').html(response.products);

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
					                                $( 'html, body' ).animate({
					                                    scrollTop: ( $wrapper.offset().top - headerHeight )
					                                });
					                            }
					                        }
					                    });
					                }
					            };

	                        $pagination.twbsPagination('destroy');
							$pagination.WPMozoWishlistPanelPagination( $options );
						}
                    }
                }
            });
	    });
	
		/* Pagination */
	    if ( $('body').find('.wpmozo_popular_products_pagination_wrapper').length > 0 ) {
	        let $pagination_wrapper = $('body').find('.wpmozo_popular_products_pagination_wrapper'),
	            $wrapper            = $pagination_wrapper.closest('.wpmozo_panel_section'),
	            $pagination         = $pagination_wrapper.find('ul'),
	            $totalPages         = isNaN( $pagination_wrapper.data('total_pages') ) || 0 === parseInt( $pagination_wrapper.data('total_pages') ) ? 1 : parseInt( $pagination_wrapper.data('total_pages') ),
	            $options            = {
	                totalPages: $totalPages,
	                onPageClick: function (event, page) {
	                    $wrapper.fadeTo( 'fast', 0.2 );
	                    let searchTerm 	= $wrapper.find('#wpmozo_panel_popular_product_search').val(),
	                    	sortOrder 	= $wrapper.find('#wpmozo_panel_popular_product_sorting').val(),
	                    	limit 		= parseInt( $wrapper.find('#wpmozo_panel_popular_product_per_page').val() );
	                    $.ajax({
	                        type: 'POST',  
	                        url: wpmozo_wishlist_lite_admin.ajaxurl,
	                        data: {
	                            action: 'wpmozo_get_popular_products', 
	                            nonce: wpmozo_wishlist_lite_admin.ajaxnonce,
	                            product_search: searchTerm,
	                            product_sort_order: sortOrder,
	                            page: page,
	                            products_per_page: limit
	                        },
	                        success: function(response) {	                     
	                            $wrapper.fadeTo( '100', 1 );
	                            if ( response.success ) {
	                                $wrapper.find('.wpmozo_panel_popular_products').html(response.products);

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
	        $pagination.WPMozoWishlistPanelPagination( $options );
	    }

	    /* Other than Settings Js */
	    $('body').on('click', '.wpmozo_panel_wishlist_wrapper', function() {
	    	$('.wpmozo_panel_wishlisted_products').not($(this).next('.wpmozo_panel_wishlisted_products')).slideUp();
	    	$('.wpmozo_panel_wishlist').not($(this).parent('.wpmozo_panel_wishlist')).removeClass('wpmozo_panel_active_wishlist');
	    	$(this).parent('.wpmozo_panel_wishlist').toggleClass('wpmozo_panel_active_wishlist');
	    	$(this).next('.wpmozo_panel_wishlisted_products').slideToggle();
	    });
	 
	});	

})( jQuery );

function wpmozo_get_uri_attributes( att ) {
    let uri     = decodeURIComponent( window.location.search.substring(1) ),
    	atts    = uri.split('&'),
    	params  = [],
    	i       = '';
    
    for (i = 0; i < atts.length; i++) {
        params = atts[i].split('=');

        if (params[0] === att) {
            return params[1] === undefined ? true : params[1];
        }
    }
}