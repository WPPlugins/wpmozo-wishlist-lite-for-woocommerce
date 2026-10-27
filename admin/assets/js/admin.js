(function( $ ) {
	'use strict';

	$(function() {

		$('body').on('click', '.wpmozo-copy-shortcode', function() {
			let $button = $(this),
				$field  = $button.prev('.wpmozo-shortcode'),
				label   = $button.data('label') || $button.text();

			$button.data('label', label);
			$field.trigger('select');
			// The Clipboard API needs a secure origin; plain-http dev sites fall back.
			if ( navigator.clipboard && window.isSecureContext ) {
				navigator.clipboard.writeText( $field.val() );
			} else {
				document.execCommand('copy');
			}

			$button.text( $button.data('copied') );
			setTimeout(function() {
				$button.text( label );
			}, 2000);
		});

		// The colour picker is only loaded on the settings tab.
		if ( $.wp && $.wp.wpColorPicker ) {
			// WooCommerce's settings script hides every .iris-picker on a body click, for its own
			// colour fields. Our picker's close() runs after that and toggles the panel straight
			// back into view, so dismissing it takes two clicks. End the close on an explicit hide.
			$.widget( 'wp.wpColorPicker', $.wp.wpColorPicker, {
				close : function() {
					this._super();
					this.element.iris( 'hide' );
				}
			});

			$('.wpmozo-color-picker').wpColorPicker({
				clear : function( event ) {
					// Clear empties the input but fires no change event, so WooCommerce
					// wouldn't notice the form changed and keeps Save changes disabled.
					// Only on the button's click: the picker also calls clear from the
					// input's own change handler once it's empty, and triggering change
					// from there recurses until the stack overflows.
					if ( 'click' !== event.type ) {
						return;
					}
					$(this).closest('.wp-picker-container').find('.wpmozo-color-picker').trigger('change');
				}
			});
		}

		// A field with data-wpmozo-depends-on shows while ANY of the controls it
		// lists holds one of its data-wpmozo-depends-value values. A checkbox reads
		// as 'on' or 'off', the values the option stores. A control on another
		// sub-tab isn't on the page; the server has already settled those fields.
		function wpmozoControlValue( name ) {
			let $control = $( document.getElementById( name ) );
			if ( $control.is(':checkbox') ) {
				return $control.prop('checked') ? 'on' : 'off';
			}
			return $control.val();
		}

		$('[data-wpmozo-depends-on]').each(function() {
			let $field   = $(this),
				$row     = $field.closest('tr, .wpmozo-settings-section'),
				controls = String( $field.data('wpmozo-depends-on') ).split(',').map( (name) => name.trim() ),
				wanted   = String( $field.data('wpmozo-depends-value') ).split(',').map( (value) => value.trim() ),
				update   = function() {
					$row.toggle( controls.some( (name) => wanted.includes( wpmozoControlValue( name ) ) ) );
				};

			controls.forEach( (name) => $( document.getElementById( name ) ).on( 'change', update ) );
			update();
		});

		// Deleting from the Insights tables can't be undone, so the row links and the
		// bulk Apply button ask first. The question comes from the page, already
		// translated. Only the top button: WordPress copies the bottom select up and
		// clicks the top one for it, so binding both would ask twice.
		$('body').on('click', 'a[data-wpmozo-confirm]', function(event) {
			if ( ! window.confirm( $(this).data('wpmozo-confirm') ) ) {
				event.preventDefault();
			}
		});

		$('#doaction').on('click', function(event) {
			let $form  = $(this).closest('form[data-wpmozo-confirm]'),
				action = $(this).siblings('select').val();
			if ( $form.length && '-1' !== action && ! window.confirm( $form.data('wpmozo-confirm') ) ) {
				event.preventDefault();
			}
		});

	});

})( jQuery );
