<?php
/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist {

	/**
	 * The single instance of the class.
	 *
	 * @since 	1.0.0
	 * @access 	private
	 * @var 	object		$_instance		Main instance of the class.
	 */
	private static $_instance = null;

	/**
	 * The single instance of the Admin class.
	 *
	 * @since 	1.1.0
	 * @access 	private
	 * @var 	object		$_admin_instance		Main instance of the Admin class.
	 */
	private static $_admin_instance = null;

	/**
	 * The single instance of the Settings class.
	 *
	 * @since 	1.1.0
	 * @access 	private
	 * @var 	object		$_settings_instance		Main instance of the Settings class.
	 */
    private static $_settings_instance = null;

    /**
	 * The single instance of the Public class.
	 *
	 * @since 	1.1.0
	 * @access 	private
	 * @var 	object		$_public_instance		Main instance of the Public class.
	 */
    private static $_public_instance = null;

    /**
	 * The single instance of the Shortcode class.
	 *
	 * @since 	1.1.0
	 * @access 	private
	 * @var 	object		$_shortcode_instance		Main instance of the Shortcode class.
	 */
    private static $_shortcode_instance = null;

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      Object    $loader    Maintains and registers all hooks for the plugin.
	 */
	private $loader;

	/**
	 * Declared defaults of every settings field, by locale, built on first use.
	 *
	 * @since    2.0.1
	 * @access   private
	 * @var      array
	 */
	private $option_defaults = array();

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	private $plugin_name = WPMOZO_WISHLIST_SLUG;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of the plugin.
	 */
	private $plugin_version = WPMOZO_WISHLIST_VERSION;

	/**
	 * Plugin option name.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_option    The plugin option name where all the settings are stored.
	 */
	private $plugin_option = WPMOZO_WISHLIST_OPTION;

	/**
	 * Plugin basename.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_basename    The plugin basename.
	 */
	private $plugin_basename = WPMOZO_WISHLIST_BASENAME;

	/**
	 * The cookie name of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    	$cookie_name		The cookie name for storing used id.
	 */
	private $cookie_name = 'wpmozo_wishlist_user';

	/**
	 * Main WPMozo Wishlist Instance.
	 *
	 * Ensures only one instance of WPMozo Wishlist is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 * @static
	 * @return WPMozo Wishlist - Main instance.
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Resolve a collaborator class name so an extension can swap in a subclass.
	 *
	 * The main class news up its collaborators through here rather than naming
	 * them directly, so Pro returns its WPMOZO_Wishlist_Pro_* subclasses via
	 * wpmozo_wishlist_class and the core never has to know they exist. An unknown
	 * key or an unfiltered core key just returns the core class.
	 *
	 * @since    2.0.0
	 * @param    string    $key    One of: settings, admin, public, shortcodes, blocks.
	 * @return   string    Class name to instantiate.
	 */
	public static function resolve( $key ) {
		$map = array(
			'settings'   => 'WPMOZO_Wishlist_Settings',
			'admin'      => 'WPMOZO_Wishlist_Admin',
			'public'     => 'WPMOZO_Wishlist_Public',
			'shortcodes' => 'WPMOZO_Wishlist_Shortcodes',
			'blocks'     => 'WPMOZO_Wishlist_Blocks',
		);
		$class = isset( $map[ $key ] ) ? $map[ $key ] : '';

		return apply_filters( 'wpmozo_wishlist_class', $class, $key );
	}

	/**
	 * Insert a settings field immediately after a named anchor field.
	 *
	 * The placement half of the settings extension contract: Pro drops a field
	 * next to a specific Lite field instead of only at a section's end. The
	 * anchor is matched by `name`, recursing into fieldsets so an anchor nested
	 * in a fieldset works. If the anchor has gone (a Lite field renamed or
	 * removed), the field falls back to the section end rather than vanishing.
	 *
	 * @since    2.0.0
	 * @param    array    $fields    Section field list, by reference.
	 * @param    string   $anchor    `name` of the field to insert relative to.
	 * @param    array    $field     Field definition to insert.
	 */
	public static function insert_field_after( &$fields, $anchor, $field ) {
		if ( ! self::splice_field( $fields, $anchor, $field, 'after' ) ) {
			$fields[] = $field;
		}
	}

	/**
	 * Insert a settings field immediately before a named anchor field.
	 *
	 * @since    2.0.0
	 * @param    array    $fields    Section field list, by reference.
	 * @param    string   $anchor    `name` of the field to insert relative to.
	 * @param    array    $field     Field definition to insert.
	 */
	public static function insert_field_before( &$fields, $anchor, $field ) {
		if ( ! self::splice_field( $fields, $anchor, $field, 'before' ) ) {
			$fields[] = $field;
		}
	}

	/**
	 * Recursively splice a field before/after the first match on `name`.
	 *
	 * @since    2.0.0
	 * @access   private
	 * @return   bool    True once the anchor is found and the field inserted.
	 */
	private static function splice_field( &$fields, $anchor, $field, $position ) {
		foreach ( $fields as $index => &$existing ) {
			if ( isset( $existing['name'] ) && $existing['name'] === $anchor ) {
				$offset = ( 'after' === $position ) ? $index + 1 : $index;
				array_splice( $fields, $offset, 0, array( $field ) );
				return true;
			}
			if ( isset( $existing['fields'] ) && is_array( $existing['fields'] ) && self::splice_field( $existing['fields'], $anchor, $field, $position ) ) {
				return true;
			}
		}
		unset( $existing );

		return false;
	}

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {

		$this->load_dependencies();
		$this->define_admin_hooks();
		$this->define_public_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-wpmozo-wishlist-loader.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-wpmozo-wishlist-admin.php';

		/**
		 * The class responsible for defining all settings that occur on the settings page in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/partials/settings/class-wpmozo-wishlist-settings.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-wpmozo-wishlist-public.php';

		/**
		 * The class responsible for defining all shortcodes that occur in the public-facing side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/partials/class-wpmozo-wishlist-shortcodes.php';

		/**
		 * The class responsible for registering the Wishlists Gutenberg block.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/partials/class-wpmozo-wishlist-blocks.php';

		/**
		 * The class responsible for the Move to Wishlist button on the Cart block.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-wpmozo-wishlist-cart-block.php';

		/**
		 * The class responsible for wishlists in the privacy tools and on user deletion.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-wpmozo-wishlist-privacy.php';

		/**
		 * The class responsible for defining compatibility to the themes.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/compatibility/class-wpmozo-wishlist-compatibility.php';

		/**
		 * The class responsible for the keep-or-delete question on deactivation.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-wpmozo-wishlist-deactivate.php';

		$this->loader = new WPMOZO_Wishlist_Loader();

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		if ( is_null( self::$_settings_instance ) ) {
			$settings_class           = self::resolve( 'settings' );
            self::$_settings_instance = new $settings_class( $this->get_plugin_option() );
        }

		if ( is_null( self::$_admin_instance ) ) {
			$admin_class           = self::resolve( 'admin' );
            self::$_admin_instance = new $admin_class( $this, self::$_settings_instance );
        }

		$this->loader->add_action( 'wp_loaded', self::$_admin_instance, 'wp_loaded' );
		$this->loader->add_filter( 'woocommerce_get_settings_pages', self::$_admin_instance, 'add_wc_settings_tab' );
		$this->loader->add_action( 'admin_menu', self::$_admin_instance, 'register_insights_submenu' );
		$this->loader->add_action( 'admin_enqueue_scripts', self::$_admin_instance, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', self::$_admin_instance, 'enqueue_scripts' );
 		$this->loader->add_filter( 'plugin_action_links_' . $this->get_plugin_basename(), self::$_admin_instance, 'plugin_action_links' );
        $this->loader->add_filter( 'plugin_row_meta', self::$_admin_instance, 'plugin_row_meta', 10, 4 );
		$this->loader->add_filter( 'set_screen_option_wpmozo_wishlist_insights_per_page', self::$_admin_instance, 'save_insights_per_page', 10, 3 );
		$this->loader->add_filter( 'wpmu_drop_tables', self::$_admin_instance, 'drop_site_tables', 10, 2 );
		$this->loader->add_action( 'deleted_post', self::$_admin_instance, 'delete_product_rows', 10, 2 );
		$this->loader->add_action( 'admin_enqueue_scripts', 'WPMOZO_Wishlist_Deactivate', 'enqueue' );

		$privacy = new WPMOZO_Wishlist_Privacy();
		$this->loader->add_filter( 'wp_privacy_personal_data_exporters', $privacy, 'register_exporter' );
		$this->loader->add_filter( 'wp_privacy_personal_data_erasers', $privacy, 'register_eraser' );
		$this->loader->add_action( 'delete_user', $privacy, 'delete_user_wishlists' );
		$this->loader->add_action( 'wpmu_delete_user', $privacy, 'delete_network_user_wishlists' );
		$this->loader->add_action( 'admin_init', $privacy, 'add_policy_content' );

	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		if ( is_null( self::$_public_instance ) ) {
			$public_class           = self::resolve( 'public' );
            self::$_public_instance = new $public_class( $this );
        }

        if ( is_null( self::$_shortcode_instance ) ) {
			$shortcode_class           = self::resolve( 'shortcodes' );
			// Pass the already-built public instance: a subclass must not reach for
			// wpmozo_wishlist() here — we are still inside instance(), so the
			// singleton isn't assigned yet and that would recurse forever.
            self::$_shortcode_instance = new $shortcode_class( self::$_public_instance );
        }

		// A guest wishlist is only reachable through its cookie, so once that expires
		// the rows are stranded. Nothing else ever collects them.
		$this->loader->add_action( 'wpmozo_wishlist_cleanup_guest_wishlists', self::$_public_instance, 'cleanup_expired_guest_wishlists' );
		if ( ! wp_next_scheduled( 'wpmozo_wishlist_cleanup_guest_wishlists' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'wpmozo_wishlist_cleanup_guest_wishlists' );
		}

		$this->loader->add_action( 'wp', self::$_public_instance, 'add_wishlist_button_for_loop' );
		$this->loader->add_filter( 'wp_robots', self::$_public_instance, 'disable_search_engine_indexing' );
		$this->loader->add_action( 'template_redirect', self::$_public_instance, 'product_wishlist_button_position' );
		$this->loader->add_action( 'wp', self::$_public_instance, 'ajax_product_wishlist_button_position' );
		$this->loader->add_action( 'wp_enqueue_scripts', self::$_public_instance, 'enqueue_styles' );
		// After enqueue_styles(): the inline CSS rides on the stylesheet's handle, which
		// has to be registered by then.
		$this->loader->add_action( 'wp_enqueue_scripts', self::$_public_instance, 'add_inline_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', self::$_public_instance, 'enqueue_scripts' );
		$this->loader->add_action( 'wp_ajax_wpmozo_add_product_to_wishlist', self::$_public_instance, 'add_to_wishlist' );
		$this->loader->add_action( 'wp_ajax_nopriv_wpmozo_add_product_to_wishlist', self::$_public_instance, 'add_to_wishlist' );
		$this->loader->add_action( 'wp_ajax_wpmozo_remove_wishlisted_products', self::$_public_instance, 'remove_wishlisted_products' );
		$this->loader->add_action( 'wp_ajax_nopriv_wpmozo_remove_wishlisted_products', self::$_public_instance, 'remove_wishlisted_products' );
		$this->loader->add_action( 'wp_ajax_wpmozo_get_wishlisted_products', self::$_public_instance, 'get_wishlisted_products' );
		$this->loader->add_action( 'wp_ajax_nopriv_wpmozo_get_wishlisted_products', self::$_public_instance, 'get_wishlisted_products' );
		$this->loader->add_action( 'wp_ajax_wpmozo_get_wishlisted_products_total_pages', self::$_public_instance, 'get_wishlisted_products_total_pages' );
		$this->loader->add_action( 'wp_ajax_nopriv_wpmozo_get_wishlisted_products_total_pages', self::$_public_instance, 'get_wishlisted_products_total_pages' );
		$this->loader->add_action( 'wp_login', self::$_public_instance, 'filter_non_logged_in_wishlisted_products', 10, 2 );
		$this->loader->add_action( 'user_register', self::$_public_instance, 'call_wp_login_on_register', 10, 2 );
		$this->loader->add_action( 'wp_footer', self::$_public_instance, 'render_cookies_products_modal' );
		$this->loader->add_action( 'wp_ajax_wpmozo_cookies_products_action', self::$_public_instance, 'cookies_products_action' );
		$this->loader->add_filter( 'body_class', self::$_public_instance, 'add_body_classes' );
		// Both cart placements are hooked and each checks the setting, so switching the
		// position takes effect on the next page load rather than needing a rebuild of
		// what is registered.
		$this->loader->add_filter( 'woocommerce_cart_item_remove_link', self::$_public_instance, 'move_to_wishlist_button', 10 , 2 );
		$this->loader->add_action( 'woocommerce_after_cart_item_name', self::$_public_instance, 'move_to_wishlist_button_after_name', 10 , 2 );
		// The same for the product page's button on its main image. The theme
		// compatibility files place the other positions on their own hooks, but they
		// all render WooCommerce's gallery, and this is the one hook inside it. Block
		// themes too: the Product Image Gallery block renders the same template.
		$this->loader->add_action( 'woocommerce_product_thumbnails', self::$_public_instance, 'product_image_wishlist_button', 5 );
		// The Cart block never runs the two hooks above. Its buttons come with the
		// Store API's cart items instead; registered past init:10 for the same reason
		// as the blocks below.
		$cart_block = new WPMOZO_Wishlist_Cart_Block( self::$_public_instance );
		$this->loader->add_action( 'init', $cart_block, 'register_store_api', 20 );
		$this->loader->add_filter( 'render_block_woocommerce/cart', $cart_block, 'enqueue_assets' );
		$this->loader->add_shortcode( 'wpmozo_add_to_wishlist_button', self::$_public_instance, 'wishlist_button_via_shortcode' );
		$this->loader->add_shortcode( 'wpmozo_wishlists', self::$_shortcode_instance, 'wishlists' );

		// register_block_type has to run on init. The loader itself fires at init:10,
		// so registering past that priority lands the block inside the same init pass
		// (whatever built the instance) instead of missing the request.
		$blocks_class = self::resolve( 'blocks' );
		$blocks       = new $blocks_class( self::$_shortcode_instance );
		$this->loader->add_action( 'init', $blocks, 'register_blocks', 20 );

		$wishlist_compatibility = new WPMOZO_Wishlist_Compatibility( self::$_public_instance );
		$this->loader->add_action( 'wp', $wishlist_compatibility, 'load_compatibility_files' );

	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		// Extension seam: fires with the collaborators built (as Pro subclasses,
		// when Pro is active) but before the loader registers anything, so Pro can
		// queue its own hooks on the same loader via get_loader(). Runs at init:10.
		do_action( 'wpmozo_wishlist_loaded', $this );
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The basename of the plugin used to uniquely identify it within the context of
	 * WordPress.
	 *
	 * @since     1.0.0
	 * @return    string    The basename of the plugin.
	 */
	public function get_plugin_basename() {
		return $this->plugin_basename;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    WPMOZO_Wishlist_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * The public-facing instance.
	 *
	 * Exposed for the class map: Pro's shortcode subclass renders through the
	 * Public object, and the resolver constructs shortcodes with no arguments.
	 *
	 * @since     2.0.0
	 * @return    WPMOZO_Wishlist_Public
	 */
	public function get_public_instance() {
		return self::$_public_instance;
	}

	/**
	 * The admin instance. Exposed for the class map so Pro can queue admin hooks.
	 *
	 * @since     2.0.0
	 * @return    WPMOZO_Wishlist_Admin
	 */
	public function get_admin_instance() {
		return self::$_admin_instance;
	}

	/**
	 * The shortcode instance. Exposed for the class map.
	 *
	 * @since     2.0.0
	 * @return    WPMOZO_Wishlist_Shortcodes
	 */
	public function get_shortcode_instance() {
		return self::$_shortcode_instance;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_plugin_version() {
		return $this->plugin_version;
	}

	/**
	 * Retrieve the option name of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The option name of the plugin.
	 */
	public function get_plugin_option() {
		return $this->plugin_option;
	}

	/**
	 * Retrieve the cookie name of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The option name of the plugin.
	 */
	public function get_cookie_name() {
		return $this->cookie_name;
	}

	/**
	 * Function to get multiple resources.
	 *
	 * The default arm is an extension seam: Pro resolves its own resource keys
	 * (single wishlist, users, counts) through wpmozo_wishlist_get_resource
	 * without having to override this dispatcher.
	 *
	 * @since     1.1.0
	 * @param 	  string 	$get
	 * @param 	  array 	$args
	 * @return    mixed  	Array, String or HTML.
	 */
	public function get( $get, $args = array() ) {
		switch( $get ) {
			case 'default_wishlist':
				return $this->get_default_wishlist( $args );
				break;

			case 'wishlists':
				return $this->get_wishlists( $args );
				break;

			case 'products':
				return $this->get_wishlisted_products( $args );
				break;

			case 'popular_products':
				return $this->get_popular_products( $args );
				break;

			case 'current_user':
				return $this->get_current_user( $args );
				break;

			case 'plugins_table':
				return $this->get_plugins_table( $args );
				break;

			case 'products_count':
				return $this->get_products_count( $args );
				break;

			case 'allowed_html_tags':
				return $this->get_allowed_html_tags();
				break;

			default:
				return apply_filters( 'wpmozo_wishlist_get_resource', false, $get, $args );
				break;
		}
	}

	/**
	 * Retrieve the value for the option.
	 *
	 * Unchanged defaults are never stored (see WPMOZO_Wishlist_Admin::save_settings_section),
	 * so a missing option falls back to the default its settings field declares,
	 * translated for the current locale. Looking it up here rather than taking it
	 * from each caller means the frontend can't fall back to something other than
	 * what the settings screen shows. A stored value is a real customisation and
	 * is returned as-is.
	 *
	 * @since     1.0.0
	 * @param 	  string 	$option
	 * @param 	  string 	$default 	Only for a name no settings field declares.
	 * @return    mixed  	The option value.
	 */
	public function get_single_option( $option, $default = '' ) {
		$plugin_option  = get_option( $this->get_plugin_option() );
		$option 		= sanitize_text_field( $option );

		if ( is_array( $plugin_option ) && isset( $plugin_option[ $option ] ) ) {
			return $plugin_option[ $option ];
		}

		$defaults = $this->option_defaults();
		return array_key_exists( $option, $defaults ) ? $defaults[ $option ] : sanitize_text_field( $default );
	}

	/**
	 * Every settings field's declared default, from the same field files and
	 * filter the settings screen renders.
	 *
	 * Kept per locale, so a switch_to_locale() (an email in the customer's
	 * language, say) gets its own translations. Only kept once init has run:
	 * before then the translations aren't loaded, and a set built that early
	 * would stay untranslated.
	 *
	 * @since     2.0.1
	 * @access    private
	 * @return    array    option name => default.
	 */
	private function option_defaults() {
		$locale = get_locale();
		if ( isset( $this->option_defaults[ $locale ] ) ) {
			return $this->option_defaults[ $locale ];
		}

		$defaults = self::$_settings_instance ? self::$_settings_instance->saveable_defaults() : array();
		if ( did_action( 'init' ) ) {
			$this->option_defaults[ $locale ] = $defaults;
		}
		return $defaults;
	}

	/**
	 * How many products / wishlists a frontend list shows per page.
	 *
	 * One source for the page length so a list and its total-pages count can
	 * never drift apart and break pagination. Filterable per type via
	 * wpmozo_wishlist_products_per_page / wpmozo_wishlist_wishlists_per_page.
	 *
	 * @since     1.3.0
	 * @param 	  string 	$type 	'products' or 'wishlists'.
	 * @return    int
	 */
	public function get_per_page( $type ) {
		$defaults = array(
			'products'  => 15,
			'wishlists' => 10,
		);
		$per_page = isset( $defaults[ $type ] ) ? $defaults[ $type ] : 15;

		return (int) apply_filters( "wpmozo_wishlist_{$type}_per_page", $per_page );
	}

	/**
	 * Ownership WHERE clause for the current user or guest cookie.
	 *
	 * The row-level security rule the plugin rests on, in one place: a logged-in
	 * user is scoped by user_id, a guest by their cookie_id, and any other value
	 * (the `false` "no identity" sentinel) owns no rows. Callers decide for
	 * themselves what to do with false — return empty, bail, or skip the clause.
	 *
	 * @since     1.3.0
	 * @param 	  int|string|bool 	$user_id 	Result of get( 'current_user' ).
	 * @return    array|false 	array( clause, value ) for prepare(), or false.
	 */
	public function owner_scope( $user_id ) {
		if ( is_integer( $user_id ) ) {
			return array( '`user_id` = %d', intval( $user_id ) );
		}
		if ( ! is_bool( $user_id ) ) {
			return array( '`cookie_id` = %s', sanitize_text_field( $user_id ) );
		}
		return false;
	}

	/**
	 * Retrieve the database table name.
	 *
	 * Pass blog_id for another site's table on a network; the current site's
	 * is the default.
	 *
	 * @since     1.0.0
	 * @param 	  string 	$table
	 * @return    string    The database table name of the plugin.
	 */
	private function get_plugins_table( $args = '' ) {
		$defaults = array(
			'table'   => '',
			'blog_id' => 0,
		);

		foreach ( $defaults as $key => $default ) {
            ${$key} = wp_unslash( $this->array_get( $args, $key, $default ) );
        }

		global $wpdb;

		$prefix = $blog_id ? $wpdb->get_blog_prefix( $blog_id ) : $wpdb->prefix;

		switch ( $table ) {
			case 'wishlist':
				$table = trim( sanitize_text_field( $prefix . 'wpmozo_wishlists' ) );
				break;
			case 'products':
				$table = trim( sanitize_text_field( $prefix . 'wpmozo_wishlisted_products' ) );
				break;
			default:
				break;
		}

		return $table;
	}

	/**
	 * Retrieve the default wishlist.
	 *
	 * @since     1.0.0
	 * @param 	  array 		$args
	 * @return    Integer  		Wishlist ID.
	 */
	private function get_default_wishlist( $args = array() ) {
		$defaults = array(
			'user_id' 	=> '',
		);

		foreach ( $defaults as $key => $default ) {
            ${$key} = wp_unslash( $this->array_get( $args, $key, $default ) );
        }

		$wishlist_id = 0;

		global $wpdb;
		$table 			= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
		$user_id 		= $user_id ? $user_id : $this->get( 'current_user' );
		$is_default		= '1';

		$owner = $this->owner_scope( $user_id );
		if ( false !== $owner ) {
			list( $owner_sql, $owner_value ) = $owner;
			// phpcs:ignore PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$wishlist_id 	= $wpdb->get_var(
				// phpcs:ignore WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- $owner_sql carries its own placeholder, which the sniff cannot see.
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT `id` FROM %i WHERE `is_default` = %s and $owner_sql",
					$table,
					$is_default,
					$owner_value
				)
			);
		}

		if ( is_null( $wishlist_id ) ) {
			$wishlist_id = 0;
		}

		$wpdb->flush();

		return $wishlist_id;
	}

	/**
	 * Retrieve the wishlists.
	 *
	 * @since     1.0.0
	 * @param 	  array 		$args
	 * @return    array|bool  	Wishlists array.
	 */
	private function get_wishlists( $args = array() ) {
		$defaults = array(
			'user_id' 		=> '',
			'all'			=> false,
			'limit' 		=> 15,
			'offset' 		=> 0,
			'order' 		=> 'DESC'
		);

		foreach ( $defaults as $key => $default ) {
            ${$key} = wp_unslash( $this->array_get( $args, $key, $default ) );
        }

        $table 		= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
		$wishlists  = array();

		global $wpdb;
		if ( $user_id ) {
			$owner = $this->owner_scope( $user_id );
			if ( false !== $owner ) {
				list( $owner_sql, $owner_value ) = $owner;

				$query  = "SELECT * FROM %i WHERE $owner_sql";
				$params = [ $table, $owner_value ];

				if ( $limit > 0 ) {
					$query   .= " LIMIT %d OFFSET %d";
					$params[] = absint( $limit );
					$params[] = absint( $offset );
				}

				// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				$prepared_query = $wpdb->prepare( $query, ...$params );
				// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
				$wishlists = $wpdb->get_results( $prepared_query, OBJECT );
			}
		} else if ( $all ) {
			$order = strtoupper( $order );
        	$order = in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : 'DESC';

        	$params = [ $table ];
			$query  = "SELECT * FROM %i ORDER BY `created_on` {$order}";

			if ( $limit > 0 ) {
			    $query     .= " LIMIT %d OFFSET %d";
			    $params[]   = absint( $limit );
			    $params[]   = absint( $offset );
			}

			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			$prepared_query = $wpdb->prepare( $query, ...$params );

			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
			$wishlists = $wpdb->get_results( $prepared_query, OBJECT );
		}

		return $wishlists;
	}

	/**
	 * Retrieve wishlisted products.
	 *
	 * @since     1.0.0
	 * @param 	  array 		$args
	 * @return    array  		User's wishlisted products array.
	 */
	private function get_wishlisted_products( $args = array() ) {
		global $wpdb;

		$user_id 		= wp_unslash( $this->array_get( $args, 'user_id', '' ) );
		$all 			= wp_unslash( $this->array_get( $args, 'all', false ) );
		$public 		= wp_unslash( $this->array_get( $args, 'public', false ) );
		$wishlist_id 	= intval( wp_unslash( $this->array_get( $args, 'wishlist_id', 0 ) ) );
		$limit 			= intval( wp_unslash( $this->array_get( $args, 'limit', 30 ) ) );
		$offset 		= absint( wp_unslash( $this->array_get( $args, 'offset', 0 ) ) );

        $table 		= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );
        $products 	= [];

        $where  = [];
    	$params = [ $table ];

    	// Build WHERE conditions
	    if ( $user_id ) {
	        $owner = $this->owner_scope( $user_id );
	        if ( false !== $owner ) {
	            $where[]  = $owner[0];
	            $params[] = $owner[1];
	        }
	        if ( $wishlist_id ) {
	            $where[]  = '`wishlist_id` = %d';
	            $params[] = $wishlist_id;
	        }
	    } elseif ( $all ) {
	        // no where conditions
	    } elseif ( $wishlist_id && ( true === $public || current_user_can( 'administrator' ) ) ) {
	        // Public wishlist viewed by a non-owner (or an admin): scope by wishlist only.
	        $where[]  = '`wishlist_id` = %d';
	        $params[] = $wishlist_id;
	    }

	    // Assemble query
	    $query = "SELECT * FROM %i";
	    if ( $where ) {
	        $query .= ' WHERE ' . implode( ' AND ', $where );
	    } else if ( ! $all  ) {
	    	return [];
	    }

	    if ( $limit > 0 ) {
	        $query    .= ' LIMIT %d OFFSET %d';
	        $params[] = $limit;
	        $params[] = $offset;
	    }

	    // Prepare + run
	    if ( $params ) {
	    	// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	        $query = $wpdb->prepare( $query, ...$params );
	    }

	    // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
	    $products = $wpdb->get_results( $query, OBJECT );

		return $products;
	}

	/**
	 * Retrieve popular products.
	 *
	 * @since     1.0.0
	 * @return    array  	Most Wishlisted products array.
	 */
	private function get_popular_products( $args = array() ) {
		global $wpdb;

		$defaults = array(
			'limit' => 15,
			'offset' => 0,
			'search_term' => '',
			'orderby' => 'wishlist_count',
			'order' => 'DESC'
		);

        $args = wp_parse_args( $args, $defaults );

        $limit       	= intval( $args['limit'] );
    	$offset      	= absint( $args['offset'] );
    	$search_term 	= sanitize_text_field( wp_unslash( $args['search_term'] ) );
    	$orderby     	= 'product_name' === $args['orderby'] ? '`product_name`' : 'wishlist_count';
    	$order       	= strtoupper( sanitize_text_field( wp_unslash( $args['order'] ) ) );
        $order 			= in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : 'DESC';

        $table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );

        // Counting wishlists rather than rows: a customer who saves three variations
        // of the same product has still added it to one wishlist, and the column is
        // labelled "Wishlist count". product_id breaks ties so a page never repeats
        // or skips a product that shares its count with the next page's first row.
        $query = "SELECT `product_id`, `product_name`, COUNT(DISTINCT `wishlist_id`) as wishlist_count FROM %i WHERE `product_name` LIKE %s GROUP BY `product_id` ORDER BY {$orderby} {$order}, `product_id` ASC";

        $params   = [ $table, '%' . $wpdb->esc_like( $search_term ) . '%' ];
	    if ( $limit > 0 ) {
	        $query    .= " LIMIT %d OFFSET %d";
	        $params[] = $limit;
	        $params[] = $offset;
	    }

	    // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	    $prepared_query = $wpdb->prepare( $query, ...$params );
	    // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
	    $products = $wpdb->get_results( $prepared_query, ARRAY_A );

		return $products;
	}

	/**
	 * Retrieve products count.
	 *
	 * Counts rows by default, so a product saved as several variations counts once per
	 * variation and the wishlist pagination matches the rows on screen. Pass
	 * 'distinct' => true for the number of distinct products, which is what the admin
	 * Popular tab paginates over since that list is grouped by product.
	 *
	 * @since     1.1.0
	 * @return    string    Total number of products wishlisted.
	 */
	private function get_products_count( $args = array() ) {
		global $wpdb;

		$user_id 		= trim( wp_unslash( $this->array_get( $args, 'user_id', '' ) ) );
		$wishlist_id 	= trim( wp_unslash( $this->array_get( $args, 'wishlist_id', 0 ) ) );
		$search_term 	= trim( wp_unslash( $this->array_get( $args, 'search_term', '' ) ) );
		$distinct 		= trim( wp_unslash( $this->array_get( $args, 'distinct', false ) ) );

		$table 	= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );
		$where 	= array();
    	$params = array( $table );

    	// User filter
	    if ( is_numeric( $user_id ) && $user_id !== '' ) {
	        $where[]	= '`user_id` = %d';
	        $params[]   = intval( $user_id );
	    } elseif ( ! empty( $user_id ) ) {
	        $where[] 	= '`cookie_id` = %s';
	        $params[]	= sanitize_text_field( $user_id );
	    }

	    // Wishlist filter
	    if ( absint( $wishlist_id ) > 0 ) {
	        $where[] 	= '`wishlist_id` = %d';
	        $params[]   = absint( $wishlist_id );
	    }

	    // Search filter (always applied)
	    $where[] 	= '`product_name` LIKE %s';
	    $params[]   = '%' . $wpdb->esc_like( $search_term ) . '%';

	    // Build query
	    $where_sql = $where ? 'WHERE ' . implode( ' AND ', $where ) : '';
	    $count_sql = $distinct ? 'COUNT(DISTINCT `product_id`)' : 'COUNT(*)';
	    $query     = "SELECT $count_sql as product_count FROM %i $where_sql";

	    // Prepare & Execute
	    // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	    $prepared_query = $wpdb->prepare( $query, $params );
	    // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
	    $count          = $wpdb->get_var( $prepared_query );


		return (int) $count;
	}

	/**
	 * Set Cookie.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @return   mixed 		user id or guest user cookie value
	 */
	private function get_current_user( $args = array() ) {
		$create = trim( sanitize_text_field( wp_unslash( $this->array_get( $args, 'create', false ) ) ) );

		if ( is_user_logged_in() ) {
			return intval( get_current_user_id() );
		}

		$cookie_name = $this->cookie_name;

		if ( '' === $cookie_name ) {
			return false;
		}

		if ( isset( $_COOKIE[ $cookie_name ] ) && ! empty( $_COOKIE[ $cookie_name ] ) ) {
			$user_id = sanitize_text_field( wp_unslash( $_COOKIE[ $cookie_name ] ) );
			return $user_id;
		} else if ( $create ) {
			return $this->create_user();
		}

		return false;
	}

	/**
	 * Create a non logged-in user.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @return   boolean
	 */
	private function create_user() {
		$cookie_name = $this->cookie_name;

		if ( '' === $cookie_name ) {
			return false;
		}

		if ( isset( $_COOKIE[ $cookie_name ] ) && ! empty( $_COOKIE[ $cookie_name ] ) ) {
			$user_id = sanitize_text_field( wp_unslash( $_COOKIE[ $cookie_name ] ) );
			return $user_id;
		} else {
			// The ID is only ever stored and compared, so it just has to be random. Cookies
			// already issued in the old base64 format keep working through the branch above.
			$user_id = bin2hex( random_bytes( 16 ) );
			// Pro declares cookie_duration; without Pro it isn't a field, so the fallback applies.
			$cookie_days = absint( $this->get_single_option( 'cookie_duration', 30 ) );
			$cookie_days = $cookie_days > 0 ? $cookie_days : 30; // guard against a blank/0 setting
			if ( setcookie( $cookie_name, $user_id, time() + ( 86400 * $cookie_days ), '/') ) { // 86400 = 1 day
				return $user_id;
			}
		}

		return false;
	}

	/**
	 * Check if a product is in stock
	 *
	 * @since     1.1.0
	 * @param 	  object 	$wpmozo_product
	 * @return    bool  	True|False
	 */
	public function is_product_in_stock( $wpmozo_product ) {
        $product_type = $wpmozo_product->get_type();

        switch( $product_type ) {
            case 'variable':
                return $this->is_variations_in_stock( $wpmozo_product );
                break;

            case 'grouped':
                return $this->is_grouped_product_in_stock( $wpmozo_product );
                break;

            case 'simple':
                return $wpmozo_product->is_in_stock();
                break;

            default:
                return true;
                break;
        }

        return true;
    }

    /**
	 * Checks if a variation is in stock
	 *
	 * @since     1.1.0
	 * @param 	  object 	$wpmozo_product
	 * @return    bool  	True|False
	 */
    public function is_variations_in_stock( $wpmozo_product ) {
        $variations = $wpmozo_product->get_available_variations();
        foreach( $variations as $variation ) {
            $variation_id   = $variation['variation_id'];
            $variation_obj  = new WC_Product_variation( $variation_id );
            if ( $variation_obj && $variation_obj->is_in_stock() ) {
                return true;
            }
        }
	    return false;
	}

	/**
	 * Checks if a grouped product is in stock
	 *
	 * @since     1.1.0
	 * @param 	  object 	$wpmozo_product
	 * @return    bool  	True|False
	 */
    public function is_grouped_product_in_stock( $wpmozo_product ) {
        $children = $wpmozo_product->get_children();
        if ( is_array( $children ) && ! empty( $children ) ) {
            foreach ( $children as $child ) {
                $child_obj = wc_get_product( $child );
                if ( $child_obj && $child_obj->is_in_stock() ) {
                    return true;
                }
            }
        }
        return false;
	}

	/**
	 * Resolve a wishlist row to its product/variation display data.
	 *
	 * Generic WC resolution shared by every render path — a variation is only
	 * trusted when it truly belongs to the product, so a stale row falls back to
	 * the parent. variation_id 0 (a simple product) just resolves the parent.
	 *
	 * @since     2.0.0
	 * @param 	  int 	$product_id
	 * @param 	  int 	$variation_id
	 * @return    array  	parent, variation, item, attributes, permalink, image_id.
	 */
	public function resolve_wishlist_item( $product_id, $variation_id = 0 ) {
		$product_id 	= absint( $product_id );
		$variation_id 	= absint( $variation_id );

		$parent 	= $product_id ? wc_get_product( $product_id ) : false;
		$variation 	= false;

		if ( $variation_id ) {
			$saved = wc_get_product( $variation_id );
			if ( $saved && $saved->is_type( 'variation' ) && absint( $saved->get_parent_id() ) === $product_id ) {
				$variation = $saved;
			}
		}

		$item = $variation ? $variation : $parent;

		return array(
			'parent' 		=> $parent,
			'variation' 	=> $variation,
			'item' 			=> $item,
			'attributes' 	=> $variation ? (string) wc_get_formatted_variation( $variation, true, true ) : '',
			'permalink' 	=> $item ? $item->get_permalink() : '',
			'image_id' 		=> $variation ? absint( $variation->get_image_id() ) : 0,
		);
	}

	/**
	 * Stock status for a resolved wishlist row.
	 *
	 * Kept out of resolve_wishlist_item() on purpose: a variable parent with no
	 * chosen variation has to load every one of its variations to answer this,
	 * and most callers only want the price or the attributes.
	 *
	 * @since     2.0.0
	 * @param 	  array 	$resolved 	Return value of resolve_wishlist_item().
	 * @return    bool
	 */
	public function is_wishlist_item_in_stock( $resolved ) {
		if ( ! empty( $resolved['variation'] ) ) {
			return $resolved['variation']->is_in_stock();
		}

		return ! empty( $resolved['parent'] ) ? $this->is_product_in_stock( $resolved['parent'] ) : false;
	}

	/**
	 * Is Multiple Wishlist enabled.
	 *
	 * Core reads the option and returns false when it is absent, which it always
	 * is in Lite (the toggle is a Pro field). Frontend render points can therefore
	 * guard their premium branches on this call and it simply no-ops in Lite.
	 *
	 * @since    1.0.0
	 * @access   public
	 * @return   bool
	 */
	public function is_multiple_wishlist_enabled() {
		// A Pro field: without Pro there's nothing declared, so this falls back to off.
		$multiple_wishlist = $this->get_single_option( 'enable_multiple_wishlist', 'off' );
		return 'on' === $multiple_wishlist ? true : false;
	}

	/**
	 * Gets a value from a nested array using an address string.
	 *
	 * @param array  $array   An array which contains value located at `$address`.
	 * @param string|array $address The location of the value within `$array` (dot notation).
	 * @param mixed  $default Value to return if not found. Default is an empty string.
	 *
	 * @return mixed The value, if found, otherwise $default.
	 */
	public function array_get( $array, $address, $default = '' ) {
		$keys   = is_array( $address ) ? $address : explode( '.', $address );
		$value  = $array;

		foreach ( $keys as $key ) {
			if ( ! empty( $key ) && isset( $key[0] ) && '[' === $key[0] ) {
				$index = substr( $key, 1, -1 );

				if ( is_numeric( $index ) ) {
					$key = (int) $index;
				}
			}

			if ( ! isset( $value[ $key ] ) ) {
				return $default;
			}

			$value = $value[ $key ];
		}

		return $value;
	}

	/**
	 * Returns allowed html tags
	 *
	 * @return array
	 */
	private function get_allowed_html_tags() {
		return array(
            'div' => array(
                'class' => true,
                'id' =>  true,
                'data-*' => true,
            ),
            'p' => array(
                'class' => true,
                'id' =>  true,
                'data-*' => true,
            ),
            'span' => array(
                'class' => true,
                'id' =>  true,
                'data-*' => true,
            ),
            'a' => array(
                'class' => true,
                'id' =>  true,
                'href' => true,
                'name' => true,
                'title' => true,
                'target' => true,
                'data-*' => true,
                'disabled' => true,
                'aria-describedby' => true,
                'aria-label' => true,
                'rel' => true,
            ),
            'button' => array(
            	'type' => true,
                'id' => true,
                'value' => true,
                'class' => true,
                'name' => true,
                'data-*' => true,
                'disabled' => true,
                'rel' => true,
                'aria-label' => true,
                'aria-haspopup' => true,
                'aria-expanded' => true,
            ),
            'label' => array(
                'for' => true,
            ),
            'select' => array(
                'class' =>  true,
                'id' => true,
                'name' => true,
                'data-*' => true,
            ),
            'option' => array(
                'name' => true,
                'value' => true,
                'selected' => true,
            ),
            'input' => array(
                'type' => true,
                'id' => true,
                'value' => true,
                'class' => true,
                'name' => true,
                'checked' => true,
                'data-*' => true,
                'disabled' => true,
                'placeholder' => true,
                'min' => true,
                'max' => true,
                'step' => true,
                'inputmode' => true,
                'aria-label' => true,
            ),
            'em'     => array(),
            'strong' => array(
                'class' => array(),
            ),
            'svg' => array(
            	'class' => true,
		        'aria-hidden' => true,
		        'aria-labelledby' => true,
		        'role' => true,
            	'version' => true,
            	'xmlns' => true,
            	'width' => true,
            	'height' => true,
            	'viewbox' => true,
            	'xmlns:xlink' => true,
            	'xml:space' => true,
            ),
            'ul' => array(
            	'class' => true,
            	'id' => true,
            ),
            'li' => array(
            	'class' => true,
            	'id' => true,
            	'data-*' => true,
            ),
            'g' => array(),
            'path' => array(
            	'd' => true,
            	'fill' => true,
            ),
            'i' => array(
            	'class' => true,
            	'aria-hidden' => true,
            )
        );
	}

	public function is_using_block_template( $template ) {

		$is_block = function_exists( 'WC' ) && version_compare( WC()->version, '7.9.0', '>=' );
		$is_block = $is_block && function_exists( 'wp_is_block_theme' ) && wp_is_block_theme();
		$block_templates = array( 'archive-product', 'single-product' );

		if ( $is_block ) {
			$templates 			= get_block_templates( array( 'slug__in' => array( $template ) ) );
			$is_block_template  = function ( $content ) {
				return ! has_block( 'woocommerce/legacy-template', $content );
			};

			// Not $templates[0]: since WordPress 6.7, WooCommerce's own copy (no theme file,
			// never edited) comes back keyed by its id, like woocommerce//archive-product.
			$found = reset( $templates );

			if ( $found ) {
				$content = $found->content;
				if ( ! $is_block_template( $content ) ) {
					$is_block = false;
				} else if ( has_block( 'core/pattern', $content ) ) {
					$blocks = parse_blocks( $content );
					foreach ( $blocks as $block ) {
						$name = $block['blockName'];
						if ( 'core/pattern' === $name ) {
							$registry = WP_Block_Patterns_Registry::get_instance();
							$slug     = $block['attrs']['slug'] ?? '';

							if ( $registry->is_registered( $slug ) ) {
								$pattern = $registry->get_registered( $slug );
								if ( ! $is_block_template( $pattern['content'] ) ) {
									$is_block = false;
									break;
								}
							}
						}
					}
				}
			} elseif ( ! in_array( $template, $block_templates, true ) ) {
				$is_block = false;
			}
		}

		return $is_block;
	}

}
