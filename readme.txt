=== WPMozo Wishlist Lite for WooCommerce ===
Contributors: elicus
Tags: woocommerce, wishlist, ecommerce, product wishlist, save for later
Requires at least: 6.4
Tested up to: 7.1
Stable tag: 2.0.0
Requires PHP: 7.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Requires Plugins: woocommerce
WC requires at least: 7.7.0
WC tested up to: 11.0.1

Adds a wishlist to your WooCommerce store, letting customers save their favorite products, revisit them later, and add them to the cart.

== Description ==

**WPMozo Wishlist Lite for WooCommerce** is a lightweight, user-friendly plugin that enhances your WooCommerce store by adding a wishlist feature. Customers can save their favorite products, revisit them later, and add them to their cart with ease, improving engagement and boosting potential sales.

### [Live Demo](https://wishlist.wpmozo.com/)

### Key Features
1. Add to Wishlist Button: Display a customizable "Add to Wishlist" button on product pages, shop pages, or category pages. Choose from text, icon, or text + icon styles.
2. Flexible Button Placement: Position the wishlist button before or after the "Add to Cart" button, or on the product image. 
3. Wishlist Page: Create a dedicated wishlist page using a shortcode to display saved products in a clean, organized layout.
4. Guest and Logged-in Users: Allow both guest and logged-in users to create wishlists, with an option to restrict to logged-in users only.
5. AJAX Support: Add or remove products from the wishlist without reloading the page for a seamless user experience.
6. Customizable Design: Style the wishlist button and page to match your theme without requiring coding.
7. Responsive Design: Fully responsive, ensuring a smooth experience on desktop, tablet, and mobile devices.
8. Shortcode: Developers can add the Wishlist button anywhere they want in a product loop using custom function or query builders. 


This plugin is ideal for WooCommerce store owners looking to increase customer loyalty, encourage return visits, and enhance the shopping experience without complex setup.

### Pro Features
Upgrade to the [WPMozo Wishlist for WooCommerce](https://wpmozo.com/product/wpmozo-wishlist-for-woocommerce/) pro version for advanced features, including:
1. Multiple wishlists per user.
2. Analytics to track popular wishlist items.
3. Admin can view users Wishlist and manage them.

### Documentation and Support
- Check out the [plugin documentation](https://wpmozo.com/documentation/wpmozo-wishlist-for-woocommerce/) for detailed usage instructions.
- Need help? Visit the [plugin support forum](https://wordpress.org/support/plugin/wpmozo-wishlist-lite-for-woocommerce/).
- Have feature suggestions? Contact us via the support forum.

### Like our Plugin?
Do you like our plugin?
- Connect with us on [Facebook](https://www.facebook.com/hellowpmozo/)!
- Follow us on [X](https://x.com/helloelicus)!
- Join our [YouTube](https://www.youtube.com/channel/UCOVS7z4-XeyiUcVDhYkIMNw) channel.
- Rate us on [WordPress](https://wordpress.org/support/plugin/wpmozo-wishlist-lite-for-woocommerce/reviews/?rate=5#new-post).

== Related Plugins ==

- [WPMozo Product Carousel for WooCommerce](https://wordpress.org/plugins/wpmozo-product-carousel-for-woocommerce/) – Display WooCommerce products in a slider.
- [WPMozo Product Grid for WooCommerce](https://wordpress.org/plugins/wpmozo-product-grid-for-woocommerce/) – Showcase WooCommerce products in a grid.
- [WPMozo Addons Lite for Elementor](https://wordpress.org/plugins/wpmozo-addons-lite-for-elementor/) – Extra widgets for Elementor.
- [WPMozo Blocks and Addons](https://wordpress.org/plugins/wpmozo-blocks-and-addons/) – Enhance Gutenberg with custom blocks.

== Screenshots ==

1. WPMozo Wishlist Lite for WooCommerce
2. Position of wishlist icon
3. Wishlist for logged in users
4. Single click to wishlist and double to remove from wishlist
5. Add to cart from Wishlist
6. Wishlist count for products
7. Style control
8. Label control

== Frequently Asked Questions ==

= How do I install WPMozo Wishlist Lite for WooCommerce? =
1. Log in to your WordPress Dashboard.
2. Go to Plugins > Add New.
3. Search for "WPMozo Wishlist Lite for WooCommerce."
4. Click "Install Now" and then activate the plugin.

= Can I customize the wishlist button? =
Yes, you can customize the button’s style (text, icon, or both), position, and appearance to match your theme’s design.

= Is the plugin compatible with all WooCommerce themes? =
The plugin is designed to work seamlessly with most WooCommerce themes, inheriting styles for smooth integration.


= Where can I get support? =
Visit the [plugin support forum](https://wordpress.org/support/plugin/wpmozo-wishlist-lite-for-woocommerce/) for assistance or to report issues.

= How can I report security bugs? =
Report security vulnerabilities through the [Patchstack Vulnerability Disclosure Program](https://patchstack.com/database/vdp/wpmozo-wishlist-lite-for-woocommerce).

== Installation ==

### Minimum Requirements
- PHP 7.0 or higher (PHP 7.3+ recommended).
- MySQL 5.6 or higher, or MariaDB 10.1 or higher.
- WordPress 6.4 or higher.
- WooCommerce 7.7.0 or higher.

### Automatic Installation
1. Log in to your WordPress Dashboard.
2. Go to Plugins > Add New.
3. Search for "WPMozo Wishlist Lite for WooCommerce."
4. Click "Install Now" and then activate the plugin.

### Manual Installation
1. Download the plugin zip file.
2. Upload the extracted folder to the /wp-content/plugins/ directory.
3. Activate the plugin through the Plugins menu in WordPress.

### Updating
Always back up your website before applying updates. If you experience display issues after updating, try flushing permalinks: WordPress > Settings > Permalinks > Save Changes.

== Upgrade Notice ==

* Initial release of the plugin.

== Third Party Code Credits ==

WP Color Picker Alpha
---------------------
GPLv2, https://www.gnu.org/licenses/gpl-2.0.html
https://github.com/kallookoo/wp-color-picker-alpha

twbsPagination
--------------
- File Location: /admin/assets/js/twbsPagination.min.js, /public/assets/js/twbsPagination.min.js
- License: Apache
- License URI: http://www.apache.org/licenses/LICENSE-2.0

Copyright 2014 Eugene Simakin
Licensed under the Apache License, Version 2.0 (the "License");
you may not use this file except in compliance with the License.
You may obtain a copy of the License at
http://www.apache.org/licenses/LICENSE-2.0
Unless required by applicable law or agreed to in writing, software
distributed under the License is distributed on an "AS IS" BASIS,
WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
See the License for the specific language governing permissions and
limitations under the License.

== Changelog ==

2026-08-31 - Version 2.0.0
* ADDED: Price Drop Badge on the wishlist page to highlight products that have dropped in price since being saved, with customizable text, font size, text color, and an enable/disable option.
* ADDED: Wishlists block for the WordPress block editor with column and gap controls.
* ADDED: Undo option when removing products from the wishlist, replacing the confirmation prompt.
* ADDED: Added controls to choose the move to wishlist button position on the cart page and display it as text, an icon, or both.
* ADDED: Added a configurable "Browse Products" call-to-action for empty wishlists.
* FIXED: Resolved an issue where clearing a color setting using the Clear button was not saved.
* FIXED: Resolved an issue where removing a product from one wishlist instance did not update other wishlist instances on the same page until it was refreshed.
* FIXED: Resolved an issue where a guest's wishlist cookie was not cleared after the wishlist was emptied.
* FIXED: Resolved an issue where color pickers in the plugin settings lost their transparency slider and Clear button when another theme or plugin registered its own alpha color picker.
* FIXED: Resolved an issue where an open color picker in the plugin settings required two clicks to close.
* IMPROVEMENT: Automatic cleanup of guest wishlists once the visitor's cookie has expired, so abandoned rows no longer build up in the database.
* IMPROVEMENT: Redesigned wishlist cards by grouping the Add to Cart and Remove actions into a dedicated bottom action row.
* IMPROVEMENT: Moved plugin settings to WooCommerce > Settings > Wishlist instead of a separate top-level menu.
* IMPROVEMENT: Settings are now saved automatically as changes are made.
* IMPROVEMENT: Made the "In Stock" and "Out of Stock" labels on the wishlist page translatable.
* IMPROVEMENT: Rebuilt the plugin core for improved performance and maintainability.

2025-08-05 - Version 1.0.1
* IMPROVEMENT: Compatibility with Astra, Blocksy, Kadence, Hestia, OceanWP, Woostify themes.

2025-07-11 - Version 1.0.0
* Initial release of WPMozo Wishlist Lite for WooCommerce.