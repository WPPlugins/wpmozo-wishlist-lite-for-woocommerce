<?php
/**
 * Removes the wishlists and the plugin's settings, on each site where the admin
 * chose that in the deactivation dialog. Anywhere else the data stays for a
 * reinstall, which is what WooCommerce does with its own unless told otherwise.
 *
 * WordPress won't delete this plugin while WPMozo Wishlist (Pro) is installed,
 * since Pro requires it, so Pro's own uninstall has already run by now.
 *
 * @link       https://wpmozo.com/
 * @since      1.0.0
 */

// If uninstall not called from WordPress, then exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

/**
 * Clean up the current site.
 *
 * @since    2.1.1
 */
function wpmozo_wishlist_lite_uninstall_site() {
	global $wpdb;

	// WPMOZO_Wishlist_Deactivate::OPTION; the class isn't loaded during uninstall.
	if ( 'yes' !== get_option( 'wpmozo_wishlist_delete_data' ) ) {
		return;
	}

	$options = array(
		'wpmozo_wishlist_delete_data',
		'wpmozo_wishlist',
		'wpmozo_wishlist_db_version',
		'wpmozo_wishlist_activated',
		'wpmozo_wishlist_defaults_cleaned',
		'wpmozo_wishlist_orphans_cleaned',
		'wpmozo_wishlist_slashes_cleaned',
		'wpmozo_transfer_cookies_products',
	);
	foreach ( $options as $option ) {
		delete_option( $option );
	}

	// Deactivating already clears it, but on a network the plugin may have been
	// deactivated on one site only.
	wp_clear_scheduled_hook( 'wpmozo_wishlist_cleanup_guest_wishlists' );

	foreach ( array( 'wpmozo_wishlisted_products', 'wpmozo_wishlists' ) as $table ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- the plugin's own tables, on uninstall.
		$wpdb->query( $wpdb->prepare( 'DROP TABLE IF EXISTS %i', $wpdb->prefix . $table ) );
	}

	// Wishlist Insights' rows-per-page. A screen option is saved once per user for
	// the whole network, so it goes with the first site that removes its data.
	delete_metadata( 'user', 0, 'wpmozo_wishlist_insights_per_page', '', true );
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $wpmozo_wishlist_lite_site_id ) {
		switch_to_blog( $wpmozo_wishlist_lite_site_id );
		wpmozo_wishlist_lite_uninstall_site();
		restore_current_blog();
	}
} else {
	wpmozo_wishlist_lite_uninstall_site();
}
