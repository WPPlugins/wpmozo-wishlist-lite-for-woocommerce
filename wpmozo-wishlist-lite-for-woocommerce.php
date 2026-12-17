<?php
/**
 * Plugin Name:             WPMozo Wishlist Lite for WooCommerce
 * Plugin URI:              https://wpmozo.com/product/wpmozo-wishlist-for-woocommerce
 * Description:             A WooCommerce wishlist plugin that allows customers to save their favorite products for future purchases, enhancing user experience.
 * Version:                 2.1.1
 * Author:                  Elicus
 * Author URI:              https://elicus.com
 * License:                 GPLv2 or later
 * License URI:             https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:             wpmozo-wishlist-lite-for-woocommerce
 * Domain Path:             /languages
 * Requires Plugins:        woocommerce
 *
 * Requires PHP:            7.4
 * Requires at least:       6.4
 * WC requires at least:    7.7.0
 * WC tested up to:         11.3
 */

// If this file is called directly, abort.
if ( ! defined('ABSPATH') ) {
    die;
}

define('WPMOZO_WISHLIST_SLUG', 'wpmozo-wishlist-lite-for-woocommerce');
define('WPMOZO_WISHLIST_BASENAME', plugin_basename(__FILE__));
define('WPMOZO_WISHLIST_URL', plugin_dir_url( __FILE__ ));
define('WPMOZO_WISHLIST_PATH', plugin_dir_path( __FILE__ ));
define('WPMOZO_WISHLIST_VERSION', '2.1.1');
define('WPMOZO_WISHLIST_DB_OPTION', 'wpmozo_wishlist_db_version');
define('WPMOZO_WISHLIST_DB_VERSION', '1.0.0');
define('WPMOZO_WISHLIST_OPTION', 'wpmozo_wishlist');

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-wpmozo-wishlist-activator.php
 *
 * @return void
 * @since  1.0.0
 */
function wpmozo_activate_wishlist() {
    include_once plugin_dir_path(__FILE__) . 'includes/class-wpmozo-wishlist-activator.php';
    WPMOZO_Wishlist_Activator::activate();
}
register_activation_hook(__FILE__, 'wpmozo_activate_wishlist');

/**
 * Clear the scheduled guest-cleanup event on deactivation, and save the
 * keep-or-delete answer from the deactivation dialog.
 *
 * @return void
 * @since  2.0.0
 */
function wpmozo_deactivate_wishlist() {
    wp_clear_scheduled_hook( 'wpmozo_wishlist_cleanup_guest_wishlists' );

    include_once plugin_dir_path( __FILE__ ) . 'admin/class-wpmozo-wishlist-deactivate.php';
    WPMOZO_Wishlist_Deactivate::save_choice();
}
register_deactivation_hook(__FILE__, 'wpmozo_deactivate_wishlist');

/**
 * Declare compatibility with HPOS and with the Cart and Checkout blocks.
 *
 * @return void
 * @since  1.1.0
 */
add_action( 'before_woocommerce_init', function() {
    if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
    }
} );


/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 *
 * @return void
 * @since  1.0.0
 */
require plugin_dir_path(__FILE__) . 'includes/class-wpmozo-wishlist.php';

/**
 *
 * Returns the plugin's main class object.
 *
 * @return Object
 * @since  1.0.0
 */
function wpmozo_wishlist() {
    return WPMOZO_Wishlist::instance();
}

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @return void
 * @since  1.0.0
 */
function wpmozo_initiate_wishlist() {
    wpmozo_wishlist()->run();
}
add_action( 'init', 'wpmozo_initiate_wishlist' );
