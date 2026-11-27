<?php
// Field definitions for the General, Buttons and Texts sub-tabs. Each top-level field
// names its sub-tab in 'section'. Turned into WooCommerce settings fields by WPMOZO_Wishlist_Settings::wc_fields().
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// Targets for the empty-wishlist CTA. Anything that isn't a page — a product
// category archive, say — goes through the Custom URL option. Prefixed because
// this file is included, so its variables read as globals to a static analyser.
$wpmozo_wishlist_cta_targets = array( 'shop' => esc_html__( 'Shop page', 'wpmozo-wishlist-lite-for-woocommerce' ) );
foreach ( get_pages() as $wpmozo_wishlist_cta_page ) {
	$wpmozo_wishlist_cta_targets[ $wpmozo_wishlist_cta_page->ID ] = $wpmozo_wishlist_cta_page->post_title
		? esc_html( $wpmozo_wishlist_cta_page->post_title )
		: '#' . $wpmozo_wishlist_cta_page->ID;
}
$wpmozo_wishlist_cta_targets['custom'] = esc_html__( 'Custom URL', 'wpmozo-wishlist-lite-for-woocommerce' );

return array(
	// Frontend Wishlist page
	array(
		'type'		=> 'shortcode',
		'section'	=> 'general',
		'label' 	=> esc_html__( 'Wishlist Shortcode', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'		=> 'wishlist_shortcode',
		'default'	=> '[wpmozo_wishlists]',
		'dont_save'	=> true,
		'info'		=> esc_html__( 'Copy this shortcode and paste it on the desired page to display wishlists.', 'wpmozo-wishlist-lite-for-woocommerce' ),
	),

	// Remove form wishlist on second click
	array(
		'type'			=> 'toggle',
		'section'		=> 'general',
		'label' 		=> esc_html__( 'Remove from Wishlist on second click', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'			=> 'remove_from_wishlist',
		'default'		=> 'off',
		'info'			=> esc_html__( 'Define whether to remove the product from wishlist if add to wishlist button is clicked again.', 'wpmozo-wishlist-lite-for-woocommerce' ),
	),

	// Enable Wishlist only on login
	array(
		'type'			=> 'toggle',
		'section'		=> 'general',
		'label' 		=> esc_html__( 'Enable Wishlist for logged in users only', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'			=> 'enable_wishlist_on_login',
		'default'		=> 'on',
		'info'			=> esc_html__( 'Define whether to enable wishlist feature while logged in or not.', 'wpmozo-wishlist-lite-for-woocommerce' ),
	),

	// Price drop badge (its wording is under Texts, its styling under Styles)
	array(
		'type'			=> 'toggle',
		'section'		=> 'general',
		'label' 		=> esc_html__( 'Enable Price Drop Badge', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'			=> 'enable_price_drop_badge',
		'default'		=> 'on',
		'info'			=> esc_html__( 'Show a badge under the price on the wishlist page for products whose price has dropped since they were saved.', 'wpmozo-wishlist-lite-for-woocommerce' ),
	),

	// Empty wishlist CTA
	array(
		'type'		=> 'dropdown',
		'section'	=> 'general',
		'label' 	=> esc_html__( 'Browse Products Link', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'		=> 'empty_wishlist_cta_link',
		'default'	=> 'shop',
		'options'	=> $wpmozo_wishlist_cta_targets,
		'info'		=> esc_html__( 'Where the \'Browse products\' link takes the customer when their wishlist is empty.', 'wpmozo-wishlist-lite-for-woocommerce' ),
	),

	array(
		'type'				=> 'textfield',
		'section'			=> 'general',
		'label' 			=> esc_html__( 'Browse Products URL', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'				=> 'empty_wishlist_cta_url',
		'default'			=> '',
		'dependency'		=> true,
		'depends_on'		=> 'empty_wishlist_cta_link',
		'depends_on_value'	=> 'custom',
		'info'				=> esc_html__( 'Full URL to link to, e.g. a product category archive. Falls back to the shop page if left blank.', 'wpmozo-wishlist-lite-for-woocommerce' ),
	),

	// Read by WPMOZO_Wishlist_Privacy. Erasure requests ignore it and always delete.
	array(
		'type'			=> 'toggle',
		'section'		=> 'general',
		'label' 		=> esc_html__( 'Delete Wishlists when a user is deleted', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'			=> 'delete_wishlists_with_user',
		'default'		=> 'on',
		'info'			=> esc_html__( 'Delete a user\'s wishlists along with their account. Requests under Tools > Erase Personal Data always delete them.', 'wpmozo-wishlist-lite-for-woocommerce' ),
	),

	// Wishlist Button product page
	array(
		'type'		=> 'fieldset',
		'section'	=> 'buttons',
		'label' 	=> esc_html__( 'Add to Wishlist Single', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'		=> 'wishlist_button_single',
		'cols'		=> '1',
		'fields'	=> array(
			array(
				'type'		=> 'dropdown',
				'label' 	=> esc_html__( 'Position', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'wishlist_button_position_single',
				'default'	=> 'after_add_to_cart',
				'options'	=> array(
					// Not on_image: the value also becomes a body class, and that one is the
					// loop's on-image button class.
					'on_product_image'		=> esc_html__( 'On Product Image', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'before_add_to_cart'	=> esc_html__( 'Before Add to Cart', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'after_add_to_cart'		=> esc_html__( 'After Add to Cart', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'use_shortcode'			=> esc_html__( 'Use Shortcode', 'wpmozo-wishlist-lite-for-woocommerce' ),
				),
				'info'		=> esc_html__( 'Select where you want to display add to wishlist button on product page.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'				=> 'dropdown',
				'label' 			=> esc_html__( 'Position on Image', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'				=> 'wishlist_button_position_on_image_single',
				'default'			=> 'top_right',
				'options'			=> array(
					'top_left'	=> esc_html__( 'Top Left', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'top_right'	=> esc_html__( 'Top Right', 'wpmozo-wishlist-lite-for-woocommerce' ),
				),
				'dependency'		=> true,
				'depends_on'		=> 'wishlist_button_position_single',
				'depends_on_value'	=> 'on_product_image',
				'info'				=> esc_html__( 'Select where you want to display add to wishlist on image.', 'wpmozo-wishlist-lite-for-woocommerce' ),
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
				// On the product image it's always the icon, so the field goes while that's chosen.
				'dependency'		=> true,
				'depends_on'		=> 'wishlist_button_position_single',
				'depends_on_value'	=> 'before_add_to_cart,after_add_to_cart,use_shortcode',
				'info'		=> esc_html__( 'Select what you want to display for add to wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
		),
	),

	// Wishlist Button loop
	array(
		'type'		=> 'fieldset',
		'section'	=> 'buttons',
		'label' 	=> esc_html__( 'Add to Wishlist Loop', 'wpmozo-wishlist-lite-for-woocommerce' ),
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
				// Icon, not text_icon: the loop renderer falls back to icon, and a
				// value equal to this default is never stored, so declaring anything
				// else here makes that option impossible to actually select.
				'default'	=> 'icon',
				'options'	=> array(
					'text'		=> esc_html__( 'Text', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'icon'		=> esc_html__( 'Icon', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'text_icon'	=> esc_html__( 'Text & Icon', 'wpmozo-wishlist-lite-for-woocommerce' ),
				),
				'info'		=> esc_html__( 'Select what you want to display for add to wishlist.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
		),
	),

	// Wishlist Button cart page
	array(
		'type'		=> 'fieldset',
		'section'	=> 'buttons',
		'label' 	=> esc_html__( 'Move to Wishlist Cart', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'		=> 'wishlist_button_cart',
		'cols'		=> '1',
		'fields'	=> array(
			array(
				'type'		=> 'dropdown',
				'label' 	=> esc_html__( 'Position', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'wishlist_button_position_cart',
				'default'	=> 'after_remove',
				'options'	=> array(
					'after_remove'	=> esc_html__( 'Beside Remove Icon', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'after_name'	=> esc_html__( 'Under Product Name', 'wpmozo-wishlist-lite-for-woocommerce' ),
					// The cart table has no shortcode seam the way the product page does,
					// so hiding the button is offered here instead.
					'none'			=> esc_html__( 'Don\'t Show', 'wpmozo-wishlist-lite-for-woocommerce' ),
				),
				'info'		=> esc_html__( 'Select where you want to display the move to wishlist button on the cart page.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
			array(
				'type'		=> 'dropdown',
				'label' 	=> esc_html__( 'Type', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'		=> 'wishlist_button_type_cart',
				'default'	=> 'icon',
				'options'	=> array(
					'text'		=> esc_html__( 'Text', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'icon'		=> esc_html__( 'Icon', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'text_icon'	=> esc_html__( 'Text & Icon', 'wpmozo-wishlist-lite-for-woocommerce' ),
				),
				'info'		=> esc_html__( 'Select what you want to display for move to wishlist on the cart page.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
		),
	),

	// Wishlist Texts
	array(
		'type'		=> 'fieldset',
		'section'	=> 'texts',
		'label' 	=> esc_html__( 'Wishlist Texts', 'wpmozo-wishlist-lite-for-woocommerce' ),
		'name'		=> 'wishlist_texts',
		'cols'		=> '2',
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
			array(
				'type'			=> 'textfield',
				'label' 		=> esc_html__( 'Price Drop Badge Text', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'name'			=> 'price_drop_badge_text',
				'default'		=> esc_html__( 'Price drop by', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'dependency'	=> true,
				'depends_on'	=> 'enable_price_drop_badge',
				'info'			=> esc_html__( 'Wording shown before the amount, e.g. "Price drop by".', 'wpmozo-wishlist-lite-for-woocommerce' ),
			),
		),
	),

	// Guest Wishlist Modal Texts
	array(
		'type'				=> 'fieldset',
		'section'			=> 'texts',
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
	),
);
