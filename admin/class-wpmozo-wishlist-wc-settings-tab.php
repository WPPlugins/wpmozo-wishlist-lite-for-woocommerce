<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Registers the plugin's settings screen as a WooCommerce settings tab.
 *
 * WooCommerce owns the tab nav, the sub-tab links, the form and its Save
 * button, and draws the fields through WC_Admin_Settings::output_fields(). The
 * admin object supplies them and saves them itself, since the plugin keeps every
 * setting in one option and never stores a default. Extensions add sub-tabs
 * through WooCommerce's woocommerce_get_sections_wpmozo_wishlist filter (Pro's
 * License).
 *
 * @since      2.0.0
 * @author     Elicus <hello@elicus.com>
 */
class WPMOZO_Wishlist_WC_Settings_Tab extends WC_Settings_Page {

	/**
	 * Admin object that renders and saves the sub-tabs.
	 *
	 * @since 	 2.0.0
	 * @access   private
	 * @var 	 WPMOZO_Wishlist_Admin
	 */
	private $admin;

	/**
	 * @since    2.0.0
	 * @param    WPMOZO_Wishlist_Admin    $admin    Renders and saves the sub-tabs.
	 */
	public function __construct( $admin ) {
		$this->id    = $admin->get_settings_page();
		$this->label = esc_html__( 'Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' );
		$this->admin = $admin;

		parent::__construct();
	}

	/**
	 * The sub-tabs. WooCommerce needs the first one keyed '' — it's what the
	 * tab opens on.
	 *
	 * @since    2.0.1
	 * @return   array
	 */
	protected function get_own_sections() {
		return array(
			''        => esc_html__( 'General', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'buttons' => esc_html__( 'Buttons', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'texts'   => esc_html__( 'Texts', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'styles'  => esc_html__( 'Styles', 'wpmozo-wishlist-lite-for-woocommerce' ),
		);
	}

	/**
	 * Output the current sub-tab's fields.
	 *
	 * @since    2.0.0
	 */
	public function output() {
		$this->admin->render_settings_section( $this->current_section() );
	}

	/**
	 * Save the current sub-tab.
	 *
	 * @since    2.0.0
	 */
	public function save() {
		$this->admin->save_settings_section( $this->current_section() );
		$this->do_update_options_action();
	}

	/**
	 * @since    2.0.1
	 * @return   string
	 */
	private function current_section() {
		global $current_section;
		return empty( $current_section ) ? 'general' : $current_section;
	}

}
