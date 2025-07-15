<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://wpmozo.com/
 * @since      1.0.0
 */
?>
<div id="wpmozo_panel_settings_section" class="wpmozo_panel_section wpmozo_panel_active_section">
	<?php
		include_once plugin_dir_path( __FILE__ ) . 'settings/setting-options.php';
	?>
	<div class="wpmozo_panel_save_button">
		<a class="wpmozo_panel_save_options" href="javascript:void(0)">
			<?php
            include WPMOZO_WISHLIST_LITE_PATH . 'admin/assets/images/floppy-disk.svg';
            include WPMOZO_WISHLIST_LITE_PATH . 'admin/assets/images/floppy-disk-solid.svg';
			?>
			<span class="wpmozo_panel_save_text" data-text="<?php echo esc_html__( 'Save', 'wpmozo-wishlist-lite-for-woocommerce' ); ?>"><?php echo esc_html__( 'Save', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></span>
		</a>
	</div>
</div>

<div id="wpmozo_panel_styling_section" class="wpmozo_panel_section">
	<?php
		include_once plugin_dir_path( __FILE__ ) . 'settings/style-options.php';
	?>
	<div class="wpmozo_panel_save_button">
		<a class="wpmozo_panel_save_options" href="javascript:void(0)">
			<?php
            include WPMOZO_WISHLIST_LITE_PATH . 'admin/assets/images/floppy-disk.svg';
            include WPMOZO_WISHLIST_LITE_PATH . 'admin/assets/images/floppy-disk-solid.svg';
			?>
			<span class="wpmozo_panel_save_text" data-text="<?php echo esc_html__( 'Save', 'wpmozo-wishlist-lite-for-woocommerce' ); ?>"><?php echo esc_html__( 'Save', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></span>
		</a>
	</div>
</div>

<div id="wpmozo_panel_popular_section" class="wpmozo_panel_section">
	<?php
		include_once plugin_dir_path( __FILE__ ) . 'popular.php';
	?>
</div>