<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
// Frontend Wishlist page
$atts = array(
	'label' 	=> esc_html__( 'Wishlist Shortcode', 'wpmozo-wishlist-lite-for-woocommerce' ),
	'name'		=> 'wishlist_shortcode',
	'default'	=> '[wpmozo_wishlists]',
	'dont_save'	=> true,
	'info'		=> esc_html__( 'Copy this shortcode and paste it on the desired page to display wishlists.', 'wpmozo-wishlist-lite-for-woocommerce' ),
);
echo wp_kses( $this->settings->render( 'shortcode', $atts ), $this->settings->allowed_html_tags );

// Remove form wishlist on second click
$atts = array(
	'label' 		=> esc_html__( 'Remove from Wishlist on second click', 'wpmozo-wishlist-lite-for-woocommerce' ),
	'name'			=> 'remove_from_wishlist',
	'default'		=> 'off',
	'info'			=> esc_html__( 'Define whether to remove the product from wishlist if add to wishlist button is clicked again.', 'wpmozo-wishlist-lite-for-woocommerce' ),
);
echo wp_kses( $this->settings->render( 'toggle', $atts ), $this->settings->allowed_html_tags );

// Enable Wishlist only on login
$atts = array(
	'label' 		=> esc_html__( 'Enable Wishlist for logged in users only', 'wpmozo-wishlist-lite-for-woocommerce' ),
	'name'			=> 'enable_wishlist_on_login',
	'default'		=> 'on',
	'info'			=> esc_html__( 'Define whether to enable wishlist feature while logged in or not.', 'wpmozo-wishlist-lite-for-woocommerce' ),
);
echo wp_kses( $this->settings->render( 'toggle', $atts ), $this->settings->allowed_html_tags );

// Wishlist Button product page
$atts = array(
	'label' 	=> esc_html__( 'Wishlist Button Single', 'wpmozo-wishlist-lite-for-woocommerce' ),
	'name'		=> 'wishlist_button_single',
	'cols'		=> '1',
	'fields'	=> array(
		array(
			'type'		=> 'dropdown',
			'label' 	=> esc_html__( 'Position', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'wishlist_button_position_single',
			'default'	=> 'after_add_to_cart',
			'options'	=> array(
				'before_add_to_cart'	=> esc_html__( 'Before Add to Cart', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'after_add_to_cart'		=> esc_html__( 'After Add to Cart', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'use_shortcode'			=> esc_html__( 'Use Shortcode', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			'info'		=> esc_html__( 'Select where you want to display add to wishlist button on product page.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'				=> 'shortcode',
			'label' 			=> esc_html__( 'Add to Wishlist Shortcode', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'				=> 'add_to_wishlist_shortcode_single',
			'default'			=> '[wpmozo_add_to_wishlist_button]',
			'dependency'		=> true,
			'depends_on'		=> 'wishlist_button_position_single',
			'depends_on_value'	=> 'use_shortcode',
			'dont_save'			=> true,
			'info'				=> esc_html__( 'Copy the shortcode above and paste it where you want the \'Add to Wishlist\' button to appear in the product page.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'		=> 'dropdown',
			'label' 	=> esc_html__( 'Type', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'wishlist_button_type_single',
			'default'	=> 'text_icon',
			'options'	=> array(
				'text'		=> esc_html__( 'Text', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'icon'		=> esc_html__( 'Icon', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'text_icon'	=> esc_html__( 'Text & Icon', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			'info'		=> esc_html__( 'Select what you want to display for add to wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
	),
);
echo wp_kses( $this->settings->render( 'fieldset', $atts ), $this->settings->allowed_html_tags );

// Wishlist Button loop
$atts = array(
	'label' 	=> esc_html__( 'Wishlist Button Loop', 'wpmozo-wishlist-lite-for-woocommerce' ),
	'name'		=> 'wishlist_button_loop',
	'cols'		=> '1',
	'fields'	=> array(
		array(
			'type'		=> 'dropdown',
			'label' 	=> esc_html__( 'Position', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'wishlist_button_position_loop',
			'default'	=> 'after_thumbnail',
			'options'	=> array(
				'after_thumbnail' 		=> esc_html__( 'On Product Image', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'before_add_to_cart' 	=> esc_html__( 'Before Add to Cart', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'after_add_to_cart'		=> esc_html__( 'After Add to Cart', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'use_shortcode'			=> esc_html__( 'Use Shortcode', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			'info'		=> esc_html__( 'Select where you want to display add to wishlist button in products loop.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'				=> 'dropdown',
			'label' 			=> esc_html__( 'Position on Image', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'				=> 'wishlist_button_position_on_image_loop',
			'default'			=> 'top_right',
			'options'			=> array(
				'top_left'	=> esc_html__( 'Top Left', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'top_right'	=> esc_html__( 'Top Right', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			'dependency'		=> true,
			'depends_on'		=> 'wishlist_button_position_loop',
			'depends_on_value'	=> 'after_thumbnail',
			'info'				=> esc_html__( 'Select where you want to display add to wishlist on image.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'				=> 'shortcode',
			'label' 			=> esc_html__( 'Add to Wishlist Shortcode', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'				=> 'add_to_wishlist_shortcode_loop',
			'default'			=> '[wpmozo_add_to_wishlist_button]',
			'dependency'		=> true,
			'depends_on'		=> 'wishlist_button_position_loop',
			'depends_on_value'	=> 'use_shortcode',
			'dont_save'			=> true,
			'info'				=> esc_html__( 'Copy the shortcode above and paste it where you want the \'Add to Wishlist\' button to appear in the product loop.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'		=> 'dropdown',
			'label' 	=> esc_html__( 'Type', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'wishlist_button_type_loop',
			'default'	=> 'text_icon',
			'options'	=> array(
				'text'		=> esc_html__( 'Text', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'icon'		=> esc_html__( 'Icon', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'text_icon'	=> esc_html__( 'Text & Icon', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			'info'		=> esc_html__( 'Select what you want to display for add to wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
	),
);
echo wp_kses( $this->settings->render( 'fieldset', $atts ), $this->settings->allowed_html_tags );


// Wishlist Texts
$atts = array(
	'label' 	=> esc_html__( 'Wishlist Texts', 'wpmozo-wishlist-lite-for-woocommerce' ),
	'name'		=> 'wishlist_texts',
	'cols'		=> '1',
	'fields'	=> array(
		array(
			'type'		=> 'textfield',
			'label' 	=> esc_html__( 'Add to Wishlist text', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'add_to_wishlist_text',
			'default'	=> esc_html__( 'Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'info'		=> esc_html__( 'Define the \'Add to Wishlist\' text.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'		=> 'textfield',
			'label' 	=> esc_html__( 'Move to Wishlist text', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'move_to_wishlist_text',
			'default'	=> esc_html__( 'Move to Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'info'		=> esc_html__( 'Define the \'Move to Wishlist\' text on cart page.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'		=> 'textfield',
			'label' 	=> esc_html__( 'Added to Wishlist text', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'added_to_wishlist_text',
			'default'	=> esc_html__( 'Wishlisted', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'info'		=> esc_html__( 'Define the \'Added to Wishlist\' text.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'			=> 'textfield',
			'label' 		=> esc_html__( 'Remove from Wishlist text', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'			=> 'remove_from_wishlist_text',
			'default'		=> esc_html__( 'Remove from Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'dependency'	=> true,
			'depends_on'	=> 'remove_from_wishlist',
			'info'			=> esc_html__( 'Define the \'Remove from Wishlist\' text used for title attribute.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'		=> 'textfield',
			'label' 	=> esc_html__( 'Already in Wishlist Notification text', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'already_in_wishlist_notification_text',
			'default'	=> esc_html__( 'Already in Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'info'		=> esc_html__( 'Define the \'Already in Wishlist\' text.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'		=> 'textfield',
			'label' 	=> esc_html__( 'Added to Wishlist Notification text', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'added_to_wishlist_notification_text',
			'default'	=> esc_html__( 'Item Wishlisted', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'info'		=> esc_html__( 'Define the \'Added to Wishlist\' notification text.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'		=> 'textfield',
			'label' 	=> esc_html__( 'Removed from Wishlist Notification text', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'		=> 'removed_from_wishlist_notification_text',
			'default'	=> esc_html__( 'Product removed from the wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'info'		=> esc_html__( 'Define the \'Removed from Wishlist\' notification text.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
	),
);
echo wp_kses( $this->settings->render( 'fieldset', $atts ), $this->settings->allowed_html_tags );

// Guest Wishlist Modal Texts
$atts = array(
	'label' 			=> esc_html__( 'Guest Wishlist Modal Popup Texts', 'wpmozo-wishlist-lite-for-woocommerce' ),
	'name'				=> 'guest_wishlist_modal_texts',
	'dependency'		=> true,
	'depends_on_value'	=> 'off',
	'depends_on'		=> 'enable_wishlist_on_login',
	'cols'				=> '1',
	'fields'			=> array(
		array(
			'type'				=> 'textarea',
			'label' 			=> esc_html__( 'Modal Popup heading', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'				=> 'guest_wishlist_modal_heading',
			'default'			=> esc_html__( 'There are products which you might have wishlisted when you are not logged in. Would you like to link them to your account?', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'dependency'		=> true,
			'depends_on_value'	=> 'off',
			'depends_on'		=> 'enable_wishlist_on_login',
			'attrs'				=> array(
				'rows'	=> 3,
			),
			'info'				=> esc_html__( 'Define the heading text for wishlist modal which appears when a guest user logged in after wishlisting the products.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'				=> 'textfield',
			'label' 			=> esc_html__( 'Successfully linked message', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'				=> 'guest_product_linked_successfully_message',
			'default'			=> esc_html__( 'Products linked to your wishlist successfully', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'dependency'		=> true,
			'depends_on_value'	=> 'off',
			'depends_on'		=> 'enable_wishlist_on_login',
			'info'				=> esc_html__( 'Define the custom message for the wishlist modal that appears when a guest user logs in and linked the products to their wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		),
		array(
			'type'				=> 'textfield',
			'label' 			=> esc_html__( 'Successfully removed message', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'name'				=> 'guest_product_removed_successfully_message',
			'default'			=> esc_html__( 'Products removed from your wishlist successfully', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'dependency'		=> true,
			'depends_on_value'	=> 'off',
			'depends_on'		=> 'enable_wishlist_on_login',
			'info'				=> esc_html__( 'Define the custom message for the wishlist modal that appears when a guest user logs in and remove the products from guest wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		)
	),
);
echo wp_kses( $this->settings->render( 'fieldset', $atts ), $this->settings->allowed_html_tags );

?>