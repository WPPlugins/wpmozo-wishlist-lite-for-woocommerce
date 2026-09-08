<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Registers the plugin's settings screen as a WooCommerce settings tab.
 *
 * The tab is a thin shell: WooCommerce owns the tab nav and the surrounding
 * form, while the tab body is the plugin's own auto-saving panel. Because the
 * panel saves each field over AJAX, WooCommerce's own Save button is hidden and
 * save() is a no-op — there is nothing to persist on form submit.
 *
 * @since      2.0.0
 * @author     Elicus <hello@elicus.com>
 */
class WPMOZO_Wishlist_WC_Settings_Tab extends WC_Settings_Page {

	/**
	 * Admin object that renders the panel body.
	 *
	 * @since 	 2.0.0
	 * @access   private
	 * @var 	 WPMOZO_Wishlist_Admin
	 */
	private $admin;

	/**
	 * @since    2.0.0
	 * @param    WPMOZO_Wishlist_Admin    $admin    Renders the settings panel.
	 */
	public function __construct( $admin ) {
		$this->id    = $admin->get_settings_page();
		$this->label = esc_html__( 'Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' );
		$this->admin = $admin;

		parent::__construct();
	}

	/**
	 * No sub-section nav — the panel has its own Settings/Styles/Popular tabs.
	 *
	 * @since    2.0.0
	 * @return   array
	 */
	public function get_sections() {
		return array();
	}

	/**
	 * Output the panel in place of WooCommerce's field table.
	 *
	 * @since    2.0.0
	 */
	public function output() {
		// WooCommerce's own flag — the panel auto-saves, so WC's Save button is hidden.
		$GLOBALS['hide_save_button'] = true; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- WooCommerce's global.
		$this->admin->plugin_settings();
	}

	/**
	 * Nothing to save on submit; the panel auto-saves over AJAX.
	 *
	 * @since    2.0.0
	 */
	public function save() {}

}
