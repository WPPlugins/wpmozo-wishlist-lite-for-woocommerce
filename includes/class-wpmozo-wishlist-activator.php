<?php
/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Activator {

	/**
     * Runs when plugin is activated
     *
     * @access public
     * @return void
     */
	public static function activate() {
        add_option( 'wpmozo_wishlist_activated', 'yes' );

        include_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-wpmozo-wishlist-deactivate.php';
        WPMOZO_Wishlist_Deactivate::forget_choice();
	}

}
