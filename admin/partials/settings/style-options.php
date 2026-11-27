<?php
// Field definitions for the Styles sub-tab. Turned into WooCommerce settings fields by WPMOZO_Wishlist_Settings::wc_fields().
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

return array(
	// Add to Wishlist Button Colors
	array(
		'type'		=> 'fieldset',
		'label' 	=> esc_html__( 'Add to Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'		=> 'add_to_wishlist_styles',
		'cols'		=> '3',
		'fields'	=> array(
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Background Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'add_to_wishlist_background_color',
				'default'	=> '',
				'attrs'		=> array(
					'data-alpha-enabled' => true,
				),
				'info'		=> esc_html__( 'Define the background color for \'Add to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Border Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'add_to_wishlist_border_color',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the border color for \'Add to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Text Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'add_to_wishlist_text_color',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the text color for \'Add to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Hover Background Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'add_to_wishlist_background_color_hover',
				'default'	=> '',
				'attrs'		=> array(
					'data-alpha-enabled' => true,
				),
				'info'		=> esc_html__( 'Define the hover background color for \'Add to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Hover Border Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'add_to_wishlist_border_color_hover',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the hover border color for \'Add to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Hover Text Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'add_to_wishlist_text_color_hover',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the hover text color for \'Add to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
		),
	),

	// Added to Wishlist Button Colors
	array(
		'type'		=> 'fieldset',
		'label' 	=> esc_html__( 'Added to Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'		=> 'added_to_wishlist_styles',
		'cols'		=> '3',
		'fields'	=> array(
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Background Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'added_to_wishlist_background_color',
				'default'	=> '',
				'attrs'		=> array(
					'data-alpha-enabled' => true,
				),
				'info'		=> esc_html__( 'Define the background color for \'Added to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Border Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'added_to_wishlist_border_color',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the border color for \'Added to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Text Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'added_to_wishlist_text_color',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the text color for \'Added to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Hover Background Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'added_to_wishlist_background_color_hover',
				'default'	=> '',
				'attrs'		=> array(
					'data-alpha-enabled' => true,
				),
				'info'		=> esc_html__( 'Define the hover background color for \'Added to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Hover Border Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'added_to_wishlist_border_color_hover',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the hover border color for \'Added to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Hover Text Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'added_to_wishlist_text_color_hover',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the hover text color for \'Added to Wishlist\' button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
		),
	),

	// Price drop badge styling. Enable / wording live under the Settings tab.
	array(
		'type'		=> 'fieldset',
		'label' 	=> esc_html__( 'Price Drop Badge', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'			=> 'price_drop_badge_styles',
		'cols'			=> '3',
		'dependency'	=> true,
		'depends_on'	=> 'enable_price_drop_badge',
		'fields'		=> array(
			array(
				'type'		=> 'fontsizeslider',
				'label' 	=> esc_html__( 'Font Size', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'price_drop_badge_font_size',
				'default'	=> '13px',
				'info'		=> esc_html__( 'Size of the badge text.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Text Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'price_drop_badge_text_color',
				'default'	=> '',
				'info'		=> esc_html__( 'Color of the price drop text and amount. Leave blank for the default.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
		),
	),

	// Wishlist Notification Colors
	array(
		'type'		=> 'fieldset',
		'label' 	=> esc_html__( 'Wishlist Notification', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'		=> 'wishlist_notification_styles',
		'cols'		=> '3',
		'fields'	=> array(
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Background Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'wishlist_notification_background_color',
				'default'	=> '',
				'attrs'		=> array(
					'data-alpha-enabled' => true,
				),
				'info'		=> esc_html__( 'Define the background color for wishlist notification.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Text Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'wishlist_notification_text_color',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the text color for wishlist notification.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
		),
	),

	// The bar that offers to undo a removal. Blank colours keep the stylesheet's
	// dark bar and white button; the countdown follows the text colour.
	array(
		'type'		=> 'fieldset',
		'label' 	=> esc_html__( 'Undo Notice', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'		=> 'undo_notice_styles',
		'cols'		=> '3',
		'fields'	=> array(
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Background Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'undo_notice_background_color',
				'default'	=> '',
				'attrs'		=> array(
					'data-alpha-enabled' => true,
				),
				'info'		=> esc_html__( 'Define the background color for the notice that offers to undo a removal from the wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Text Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'undo_notice_text_color',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the color for the notice text and its countdown.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'fontsizeslider',
				'label' 	=> esc_html__( 'Text Font Size', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'undo_notice_font_size',
				'default'	=> '15px',
				'info'		=> esc_html__( 'Define the font size for the notice text.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Delete Icon Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'undo_notice_icon_color',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the color for the trash icon in the notice.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Undo Button Background Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'undo_notice_button_background_color',
				'default'	=> '',
				'attrs'		=> array(
					'data-alpha-enabled' => true,
				),
				'info'		=> esc_html__( 'Define the background color for the Undo button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'colorpicker',
				'label' 	=> esc_html__( 'Undo Button Text Color', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'undo_notice_button_text_color',
				'default'	=> '',
				'info'		=> esc_html__( 'Define the text color for the Undo button.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'fontsizeslider',
				'label' 	=> esc_html__( 'Undo Button Font Size', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'undo_notice_button_font_size',
				'default'	=> '15px',
				'info'		=> esc_html__( 'Define the font size for the Undo button text.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
		),
	),
);
