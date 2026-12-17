<?php
/**
 * Asks on deactivation whether deleting the plugin later should delete its data.
 *
 * Nothing is deleted here. The answer comes in on the deactivate link, is saved
 * as the plugin deactivates, and uninstall.php acts on it. Bulk deactivation,
 * WP-CLI and the network screen never ask, so they keep the data.
 *
 * @since      2.1.1
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Deactivate {

	/**
	 * 'yes' while deleting the plugin should delete its data too. uninstall.php
	 * reads it by name, since none of the plugin is loaded there.
	 *
	 * @since    2.1.1
	 * @var      string
	 */
	const OPTION = 'wpmozo_wishlist_delete_data';

	/**
	 * Query arg the dialog adds to the deactivate link. Not Pro's, so the two
	 * plugins' answers can't be mistaken for each other.
	 *
	 * @since    2.1.1
	 * @var      string
	 */
	const ARG = 'wpmozo-wishlist-lite-data';

	/**
	 * @since    2.1.1
	 * @param    string    $hook_suffix
	 */
	public static function enqueue( $hook_suffix ) {
		if ( 'plugins.php' !== $hook_suffix || is_network_admin() || ! current_user_can( 'deactivate_plugin', WPMOZO_WISHLIST_BASENAME ) ) {
			return;
		}

		// Network-active: the site's screen has no Deactivate link for it.
		if ( is_multisite() && is_plugin_active_for_network( WPMOZO_WISHLIST_BASENAME ) ) {
			return;
		}

		$file = WPMOZO_WISHLIST_PATH . 'admin/assets/js/deactivate.min.js';
		wp_enqueue_script( 'wpmozo-wishlist-lite-deactivate', WPMOZO_WISHLIST_URL . 'admin/assets/js/deactivate.min.js', array( 'wp-components', 'wp-element', 'wp-i18n' ), file_exists( $file ) ? filemtime( $file ) : WPMOZO_WISHLIST_VERSION, true );
		wp_add_inline_script(
			'wpmozo-wishlist-lite-deactivate',
			'var wpmozoWishlistLiteDeactivate = ' . wp_json_encode(
				array(
					'plugin' => WPMOZO_WISHLIST_BASENAME,
					'arg'    => self::ARG,
				)
			) . ';',
			'before'
		);
		wp_set_script_translations( 'wpmozo-wishlist-lite-deactivate', WPMOZO_WISHLIST_SLUG, WPMOZO_WISHLIST_PATH . 'languages' );
		wp_enqueue_style( 'wp-components' );
	}

	/**
	 * Save the answer. Without one (bulk, WP-CLI, network) the data is kept.
	 *
	 * @since    2.1.1
	 */
	public static function save_choice() {
		// Core checks the deactivate link's own nonce before any deactivation hook runs.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$choice = isset( $_GET[ self::ARG ] ) ? sanitize_key( wp_unslash( $_GET[ self::ARG ] ) ) : '';

		if ( 'delete' === $choice ) {
			update_option( self::OPTION, 'yes', false );
		} else {
			self::forget_choice();
		}
	}

	/**
	 * On activation, so a "delete" from an earlier deactivation can't catch
	 * anyone out months later.
	 *
	 * @since    2.1.1
	 */
	public static function forget_choice() {
		delete_option( self::OPTION );
	}
}
