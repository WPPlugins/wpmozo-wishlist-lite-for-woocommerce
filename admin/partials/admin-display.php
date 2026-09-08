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
		// Field markup is assembled and escaped inside render_group().
		echo $this->settings->render_group( 'setting-options.php' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
</div>

<div id="wpmozo_panel_styling_section" class="wpmozo_panel_section">
	<?php
		echo $this->settings->render_group( 'style-options.php' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
</div>

<?php
	// Extra panel sections matching the tabs added on wpmozo_wishlist_settings_tabs
	// (Pro's License section). The settings object renders their fields.
	do_action( 'wpmozo_wishlist_settings_sections', $this->settings );
?>
