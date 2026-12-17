/**
 * Asks, when WPMozo Wishlist Lite for WooCommerce is deactivated from its row on
 * the Plugins screen, whether deleting the plugin later should delete its data.
 *
 * Nothing is deleted here. The answer goes out on the deactivate link as a query
 * arg, PHP saves it while the plugin deactivates, and uninstall.php acts on it.
 *
 * No JSX and no imports, like the block scripts: Lite ships without a JS build.
 * While Pro is active WordPress shows no Deactivate link for Lite, so this only
 * comes up once Pro is off.
 */
( function ( wp, config ) {
	if ( ! config || ! config.plugin || ! config.arg ) {
		return;
	}

	var el = wp.element.createElement;
	var useState = wp.element.useState;
	var components = wp.components;
	var __ = wp.i18n.__;
	var root;

	function Dialog( props ) {
		var choiceState = useState( 'keep' );
		var choice = choiceState[ 0 ];
		var leavingState = useState( false );
		var leaving = leavingState[ 0 ];

		function deactivate() {
			var url = new URL( props.href, window.location.href );
			if ( 'delete' === choice ) {
				url.searchParams.set( config.arg, 'delete' );
			}
			leavingState[ 1 ]( true );
			window.location.href = url.toString();
		}

		return el(
			components.Modal,
			{ title: __( 'Deactivate WPMozo Wishlist Lite for WooCommerce', 'wpmozo-wishlist-lite-for-woocommerce' ), size: 'medium', onRequestClose: props.onClose },
			el( 'p', { style: { marginTop: 0 } }, __( 'Deactivating keeps all of the plugin’s data. Choose what should happen to it if you later delete the plugin from this site.', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
			el( components.RadioControl, {
				label: __( 'If you delete the plugin', 'wpmozo-wishlist-lite-for-woocommerce' ),
				selected: choice,
				onChange: choiceState[ 1 ],
				options: [
					{
						value: 'keep',
						label: __( 'Keep the data', 'wpmozo-wishlist-lite-for-woocommerce' ),
						description: __( 'Reactivating or reinstalling picks up where you left off, with every wishlist still there.', 'wpmozo-wishlist-lite-for-woocommerce' ),
					},
					{
						value: 'delete',
						label: __( 'Delete the data when I delete the plugin', 'wpmozo-wishlist-lite-for-woocommerce' ),
						description: __( 'Removes every wishlist your customers and guests have saved, with the products in them, and the settings under WooCommerce › Settings › Wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ),
					},
				],
			} ),
			'delete' === choice &&
				el(
					'div',
					{ style: { marginTop: '16px' } },
					el( components.Notice, { status: 'warning', isDismissible: false }, __( 'Nothing is deleted yet. It happens when you click Delete for WPMozo Wishlist Lite for WooCommerce on this screen. Your customers lose their wishlists, and it can’t be undone.', 'wpmozo-wishlist-lite-for-woocommerce' ) )
				),
			el( 'p', { style: { color: '#757575', fontSize: '12px', marginBottom: 0 } }, __( 'Either way, products, orders and customer accounts aren’t touched.', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
			el(
				components.Flex,
				{ justify: 'flex-end', style: { marginTop: '24px' } },
				el( components.Button, { variant: 'tertiary', onClick: props.onClose, disabled: leaving }, __( 'Cancel', 'wpmozo-wishlist-lite-for-woocommerce' ) ),
				el( components.Button, { variant: 'primary', onClick: deactivate, isBusy: leaving, disabled: leaving }, __( 'Deactivate', 'wpmozo-wishlist-lite-for-woocommerce' ) )
			)
		);
	}

	function close() {
		root.render( null );
	}

	// Delegated: the plugins list can redraw a row after an update, which would
	// drop a listener bound to the link itself.
	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest( 'tr[data-plugin="' + config.plugin + '"] .deactivate a' );
		if ( ! link || event.metaKey || event.ctrlKey || event.shiftKey ) {
			return;
		}
		event.preventDefault();

		if ( ! root ) {
			var host = document.createElement( 'div' );
			document.body.appendChild( host );
			root = wp.element.createRoot( host );
		}
		root.render( el( Dialog, { href: link.href, onClose: close } ) );
	} );
} )( window.wp, window.wpmozoWishlistLiteDeactivate );
