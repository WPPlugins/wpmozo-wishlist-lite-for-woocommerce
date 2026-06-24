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

class WPMOZO_Wishlist_Lite {

	/**
	 * The single instance of the class.
	 *
	 * @since 	1.0.0
	 * @access 	protected
	 * @var 	object		$_instance		Main instance of the class.
	 */
	private static $_instance = null;

	/**
	 * The single instance of the Admin class.
	 *
	 * @since 	1.1.0
	 * @access 	protected
	 * @var 	object		$_admin_instance		Main instance of the Admin class.
	 */
	private static $_admin_instance = null;

	/**
	 * The single instance of the Settings class.
	 *
	 * @since 	1.1.0
	 * @access 	protected
	 * @var 	object		$_settings_instance		Main instance of the Settings class.
	 */
    private static $_settings_instance = null;

    /**
	 * The single instance of the Public class.
	 *
	 * @since 	1.1.0
	 * @access 	protected
	 * @var 	object		$_public_instance		Main instance of the Public class.
	 */
    private static $_public_instance = null;

    /**
	 * The single instance of the Shortcode class.
	 *
	 * @since 	1.1.0
	 * @access 	protected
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
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	private $plugin_name = WPMOZO_WISHLIST_LITE_SLUG;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of the plugin.
	 */
	private $plugin_version = WPMOZO_WISHLIST_LITE_VERSION;

	/**
	 * Plugin option name.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_option    The plugin option name where all the settings are stored.
	 */
	private $plugin_option = WPMOZO_WISHLIST_LITE_OPTION;

	/**
	 * Plugin basename.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_basename    The plugin basename.
	 */
	private $plugin_basename = WPMOZO_WISHLIST_LITE_BASENAME;

	/**
	 * The cookie name of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    	$cookie_name		The cookie name for storing used id.
	 */
	private $cookie_name = 'wpmozo_wishlist_user';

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
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - WPMOZO_Wishlist_Lite_Loader. Orchestrates the hooks of the plugin.
	 * - WPMOZO_Wishlist_Lite_i18n. Defines internationalization functionality.
	 * - WPMOZO_Wishlist_Lite_Admin. Defines all hooks for the admin area.
	 * - WPMOZO_Wishlist_Lite_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-wpmozo-wishlist-lite-loader.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-wpmozo-wishlist-lite-admin.php';

		/**
		 * The class responsible for defining all settings that occur on the settings page in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/partials/settings/class-wpmozo-wishlist-lite-settings.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-wpmozo-wishlist-lite-public.php';

		/**
		 * The class responsible for defining all shortcodes that occur in the public-facing side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/partials/class-wpmozo-wishlist-lite-shortcodes.php';

		/**
		 * The class responsible for defining compatibility to the themes.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/compatibility/class-wpmozo-wishlist-lite-compatibility.php';

		$this->loader = new WPMOZO_Wishlist_Lite_Loader();

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		global $wp_version;

		if ( is_null( self::$_settings_instance ) ) {
            self::$_settings_instance = new WPMOZO_Wishlist_Lite_Settings( $this->get_plugin_option() );
        }

		if ( is_null( self::$_admin_instance ) ) {
            self::$_admin_instance = new WPMOZO_Wishlist_Lite_Admin( $this, self::$_settings_instance );
        }

		$this->loader->add_action( 'wp_loaded', self::$_admin_instance, 'wp_loaded' );
		$this->loader->add_action( 'admin_menu', self::$_admin_instance, 'admin_menu' );
		$this->loader->add_action( 'admin_enqueue_scripts', self::$_admin_instance, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', self::$_admin_instance, 'enqueue_scripts' );
		$this->loader->add_action( 'wp_ajax_wpmozo_wishlist_panel_save_settings', self::$_admin_instance, 'save_options' );
		$this->loader->add_action( 'wp_ajax_wpmozo_wishlist_panel_activate_license', self::$_admin_instance, 'activate_license' );
		$this->loader->add_action( 'wp_ajax_wpmozo_wishlist_panel_deactivate_license', self::$_admin_instance, 'deactivate_license' );
 		$this->loader->add_filter( 'plugin_action_links_' . $this->get_plugin_basename(), self::$_admin_instance, 'plugin_action_links' );
        $this->loader->add_filter( 'plugin_row_meta', self::$_admin_instance, 'plugin_row_meta', 10, 4 );
		$this->loader->add_action( 'wp_ajax_wpmozo_get_popular_products', self::$_admin_instance, 'get_popular_products' );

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
            self::$_public_instance = new WPMOZO_Wishlist_Lite_Public( $this );
        }

        if ( is_null( self::$_shortcode_instance ) ) {
            self::$_shortcode_instance = new WPMOZO_Wishlist_Lite_Shortcodes();
        }

        $this->loader->add_action( 'wp', self::$_public_instance, 'add_wishlist_button_for_loop' );
		$this->loader->add_filter( 'wp_robots', self::$_public_instance, 'disable_search_engine_indexing' );
		$this->loader->add_action( 'template_redirect', self::$_public_instance, 'product_wishlist_button_position' );
		$this->loader->add_action( 'wp', self::$_public_instance, 'ajax_product_wishlist_button_position' );
		$this->loader->add_action( 'wp_enqueue_scripts', self::$_public_instance, 'add_inline_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', self::$_public_instance, 'enqueue_styles' );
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
		$this->loader->add_filter( 'woocommerce_cart_item_remove_link', self::$_public_instance, 'move_to_wishlist_button', 10 , 2 );		
		$this->loader->add_shortcode( 'wpmozo_add_to_wishlist_button', self::$_public_instance, 'wishlist_button_via_shortcode' );
		$this->loader->add_shortcode( 'wpmozo_wishlists', self::$_shortcode_instance, 'wishlists' );
		
		$wishlist_compatibility = new WPMOZO_Wishlist_Lite_Compatibility(self::$_public_instance);
		$this->loader->add_action( 'wp', $wishlist_compatibility, 'load_compatibility_files' );
		
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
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
				return false;
				break;
		}
	}

	/**
	 * Retrieve the value for the option.
	 *
	 * @since     1.0.0
	 * @param 	  string 	$option
	 * @param 	  string 	$default
	 * @return    mixed  	The option value.
	 */
	public function get_single_option( $option, $default = '' ) {
		$plugin_option  = get_option( $this->get_plugin_option() );
		$option 		= sanitize_text_field( $option );
		$default 		= sanitize_text_field( $default );
		if ( isset( $plugin_option[ $option ] ) ) {
			return $plugin_option[ $option ];
		} else {
			return $default;
		}
	}

	/**
	 * Retrieve the database table name.
	 *
	 * @since     1.0.0
	 * @param 	  string 	$table
	 * @return    string    The database table name of the plugin.
	 */
	private function get_plugins_table( $args = '' ) {
		$defaults = array(
			'table' => '',
		);

		foreach ( $defaults as $key => $default ) {
            ${$key} = wp_unslash( $this->array_get( $args, $key, $default ) );
        }

		global $wpdb;
		
		switch ( $table ) {
			case 'wishlist':
				$table = trim( sanitize_text_field( $wpdb->prefix . 'wpmozo_wishlists' ) );
				break;
			case 'products':
				$table = trim( sanitize_text_field( $wpdb->prefix . 'wpmozo_wishlisted_products' ) );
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
		$table 			= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
		$user_id 		= $user_id ? $user_id : $this->get( 'current_user' );
		$is_default		= '1';
		
		if ( is_integer( $user_id ) ) {
			$user_id 		= intval( $user_id );
			$wishlist_id 	= $wpdb->get_var(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT `id` FROM `$table` WHERE `is_default` = %s and `user_id` = %d",
	        		$is_default,
					$user_id
				)
			);
		} else if ( ! is_bool( $user_id ) ) {
			$user_id 		= sanitize_text_field( $user_id );
			$wishlist_id 	= $wpdb->get_var(
				$wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					"SELECT `id` FROM `$table` WHERE `is_default` = %s and `cookie_id` = %s",
	        		$is_default,
					$user_id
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

        $table 		= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
		$wishlists  = false;

		global $wpdb;
		if ( $user_id ) {
			if ( is_integer( $user_id ) ) {
				$user_id = absint( $user_id );

				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        		$query = "SELECT * FROM $table WHERE `user_id` = %d";

				if ( $limit > 0 ) {
			        $query .= " LIMIT %d OFFSET %d";
			    }

			    if ( $limit > 0 ) {
		        	$prepared_query = $wpdb->prepare(
		        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				        $query,
				        $user_id,
				        absint( $limit ),
				        absint( $offset )
				    );
				    // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				    $wishlists = $wpdb->get_results( $prepared_query, OBJECT );
		        } else {
		        	$prepared_query = $wpdb->prepare(
		        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				        $query,
				        $user_id
				    );
		        }
		        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		        $wishlists = $wpdb->get_results( $prepared_query, OBJECT );

			} else {
				$user_id = sanitize_text_field( $user_id );

				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        		$query = "SELECT * FROM $table WHERE `cookie_id` = %s";

        		if ( $limit > 0 ) {
			        $query .= " LIMIT %d OFFSET %d";
			    }

			    if ( $limit > 0 ) {
		        	$prepared_query = $wpdb->prepare(
		        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				        $query,
				        $user_id,
				        absint( $limit ),
				        absint( $offset )
				    );
				    // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				    $wishlists = $wpdb->get_results( $prepared_query, OBJECT );
		        } else {
		        	$prepared_query = $wpdb->prepare(
		        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				        $query,
				        $user_id
				    );
		        }
		        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		        $wishlists = $wpdb->get_results( $prepared_query, OBJECT );
			}
		} else if ( $all ) {
			$order = strtoupper( $order );
        	$order = in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : 'DESC';

			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        	$query = "SELECT * FROM $table ORDER BY `created_on` $order";

        	if ( $limit > 0 ) {
		        $query .= " LIMIT %d OFFSET %d";
		    }

		    if ( $limit > 0 ) {
	        	$prepared_query = $wpdb->prepare(
	        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $query,
			        absint( $limit ),
			        absint( $offset )
			    );
	        } else {
	        	$prepared_query = $wpdb->prepare(
	        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $query,
			        '%' . $wpdb->esc_like( $search_term ) . '%'
			    );
	        }
	        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	        $wishlists = $wpdb->get_results( $prepared_query, OBJECT );

		}

		return $wishlists;
	}

	/**
	 * Retrieve wishlisted products.
	 *
	 * @since     1.0.0
	 * @param 	  array 		$args
	 * @return    array|bool  	User's wishlisted products array.
	 */
	private function get_wishlisted_products( $args = array() ) {
		$defaults = array(
			'user_id' 		=> '',
			'wishlist_id' 	=> 0,
			'all'			=> false,
			'limit' 		=> 30,
			'offset' 		=> 0,
		);

		foreach ( $defaults as $key => $default ) {
            ${$key} = wp_unslash( $this->array_get( $args, $key, $default ) );
        }

        $wishlist_id 	= intval( $wishlist_id );
        $table 			= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );
        $products 		= false;

        if ( $limit > 0 ) {
	        $limit_query = " LIMIT %d OFFSET %d";
	    } else {
	    	$limit_query = '';
	    }

        global $wpdb;

        if ( $user_id ) {
			if ( is_integer( $user_id ) ) {
				$user_id = intval( $user_id );
				if ( 0 !== $wishlist_id ) {
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$query = "SELECT * FROM $table WHERE `user_id` = %d AND `wishlist_id` = %d $limit_query";

				    if ( $limit > 0 ) {
			        	$prepared_query = $wpdb->prepare(
			        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					        $query,
					        absint( $user_id ),
					        absint( $wishlist_id ),
					        absint( $limit ),
					        absint( $offset )
					    );
			        } else {
			        	$prepared_query = $wpdb->prepare(
			        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					        $query,
					        absint( $user_id ),
					        absint( $wishlist_id )
					    );
			        }
			        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $products = $wpdb->get_results( $prepared_query, OBJECT );

				} else {
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$query = "SELECT * FROM $table WHERE `user_id` = %d $limit_query";

				    if ( $limit > 0 ) {
			        	$prepared_query = $wpdb->prepare(
			        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					        $query,
					        absint( $user_id ),
					        absint( $limit ),
					        absint( $offset )
					    );
			        } else {
			        	$prepared_query = $wpdb->prepare(
			        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					        $query,
					        absint( $user_id )
					    );
			        }
			        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $products = $wpdb->get_results( $prepared_query, OBJECT );

				}
			} else if ( ! is_bool( $user_id ) ) {
				$user_id = sanitize_text_field( $user_id );
				if ( 0 !== $wishlist_id ) {
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$query = "SELECT * FROM $table WHERE `cookie_id` = %s AND `wishlist_id` = %d $limit_query";

				    if ( $limit > 0 ) {
			        	$prepared_query = $wpdb->prepare(
			        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					        $query,
					        sanitize_text_field( $user_id ),
					        absint( $wishlist_id ),
					        absint( $limit ),
					        absint( $offset )
					    );
			        } else {
			        	$prepared_query = $wpdb->prepare(
			        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					        $query,
					        sanitize_text_field( $user_id ),
					        absint( $wishlist_id )
					    );
			        }

			        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $products = $wpdb->get_results( $prepared_query, OBJECT );

				} else {
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$query = "SELECT * FROM $table WHERE `cookie_id` = %s $limit_query";

				    if ( $limit > 0 ) {
			        	$prepared_query = $wpdb->prepare(
			        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					        $query,
					        sanitize_text_field( $user_id ),
					        absint( $limit ),
					        absint( $offset )
					    );
			        } else {
			        	$prepared_query = $wpdb->prepare(
			        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
					        $query,
					        sanitize_text_field( $user_id )
					    );
			        }
			        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $products = $wpdb->get_results( $prepared_query, OBJECT );

				}
			}
        } else if ( $all ) {
        	// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        	$query = "SELECT * FROM $table $limit_query";

		    if ( $limit > 0 ) {
	        	$prepared_query = $wpdb->prepare(
	        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $query,
			        absint( $limit ),
			        absint( $offset )
			    );
	        } else {
	        	$prepared_query = $query;
	        }
	        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	        $products = $wpdb->get_results( $prepared_query, OBJECT );

        } else if ( $wishlist_id && current_user_can( 'administrator' ) ) {
        	if ( 0 !== $wishlist_id ) {
        		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        		$query = "SELECT * FROM $table WHERE `wishlist_id` = %d $limit_query";
        		
			    if ( $limit > 0 ) {
		        	$prepared_query = $wpdb->prepare(
		        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				        $query,
				        absint( $wishlist_id ),
				        absint( $limit ),
				        absint( $offset )
				    );
		        } else {
		        	$prepared_query = $wpdb->prepare(
		        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				        $query,
				        absint( $wishlist_id )
				    );
		        }

		        // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		        $products = $wpdb->get_results( $prepared_query, OBJECT );
			}
        }

		return $products;
	}

	/**
	 * Retrieve popular products.
	 *
	 * @since     1.0.0
	 * @return    array  	Most Wishlisted products array.
	 */
	private function get_popular_products( $args = array() ) {
		$defaults = array(
			'limit' => 15,
			'offset' => 0,
			'search_term' => '',
			'order' => 'DESC'
		);

		foreach ( $defaults as $key => $default ) {
            ${$key} = sanitize_text_field( wp_unslash( $this->array_get( $args, $key, $default ) ) );
        }

        $order = strtoupper( $order );
        $order = in_array( $order, array( 'ASC', 'DESC' ), true ) ? $order : 'DESC';

        $table = wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );

        // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        $query = "SELECT `product_id`, `product_name`, COUNT(*) as wishlist_count FROM $table WHERE `product_name` LIKE %s GROUP BY product_id ORDER BY wishlist_count $order";

        if ( $limit > 0 ) {
	        $query .= " LIMIT %d OFFSET %d";
	    }

        global $wpdb;

        if ( $limit > 0 ) {
        	$prepared_query = $wpdb->prepare(
        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		        $query,
		        '%' . $wpdb->esc_like( $search_term ) . '%',
		        absint( $limit ),
		        absint( $offset )
		    );
        } else {
        	$prepared_query = $wpdb->prepare(
        		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		        $query,
		        '%' . $wpdb->esc_like( $search_term ) . '%'
		    );
        }

	    // Execute the query and get the results
	    // phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	    $products = $wpdb->get_results( $prepared_query, ARRAY_A );

		return $products;
	}

	/**
	 * Retrieve products count.
	 *
	 * @since     1.1.0
	 * @return    string    Total number of products wishlisted.
	 */
	private function get_products_count( $args = array() ) {
		$defaults = array(
			'user_id'		=> '',
			'wishlist_id' 	=> 0,
			'search_term' 	=> '',
		);

		foreach ( $defaults as $key => $default ) {
            ${$key} = trim( wp_unslash( $this->array_get( $args, $key, $default ) ) );
        }

		$table 	= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );

		global $wpdb;
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$query 	= "SELECT COUNT( DISTINCT `product_id` ) as product_count FROM $table WHERE `product_name` LIKE %s";

		$prepared_query = $wpdb->prepare(
			// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
	        $query,
	        '%' . $wpdb->esc_like( $search_term ) . '%'
	    );

	    $wishlist_id = absint( $wishlist_id );
	    
    	if ( 0 !== $wishlist_id ) {
	    	if ( is_numeric( $user_id ) ) {
				$user_id = intval( $user_id );
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$query = "SELECT COUNT( DISTINCT `product_id` ) as product_count FROM $table WHERE `user_id` = %d AND `wishlist_id` = %d AND `product_name` LIKE %s";
				$prepared_query = $wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $query,
			        $user_id,
			        $wishlist_id,
			        '%' . $wpdb->esc_like( $search_term ) . '%'
			    );
			} else {
				$user_id = sanitize_text_field( $user_id );
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$query = "SELECT COUNT( DISTINCT `product_id` ) as product_count FROM $table WHERE `cookie_id` = %s AND `wishlist_id` = %d AND `product_name` LIKE %s";
				$prepared_query = $wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $query,
			        $user_id,
			        $wishlist_id,
			        '%' . $wpdb->esc_like( $search_term ) . '%'
			    );
			}
		} else {
			if ( is_numeric( $user_id ) ) {
				$user_id = intval( $user_id );
				// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				$query = "SELECT COUNT( DISTINCT `product_id` ) as product_count FROM $table WHERE `user_id` = %d AND `product_name` LIKE %s";
				$prepared_query = $wpdb->prepare(
					// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
			        $query,
			        $user_id,
			        '%' . $wpdb->esc_like( $search_term ) . '%'
			    );
			} else {
				$user_id = sanitize_text_field( $user_id );
				if ( ! empty( $user_id ) ) {
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$query = "SELECT COUNT( DISTINCT `product_id` ) as product_count FROM $table WHERE `cookie_id` = %s AND `product_name` LIKE %s";
					$prepared_query = $wpdb->prepare(
						// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				        $query,
				        $user_id,
				        '%' . $wpdb->esc_like( $search_term ) . '%'
				    );	
				} else {
					// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
					$query = "SELECT COUNT( DISTINCT `product_id` ) as product_count FROM $table WHERE `product_name` LIKE %s";
					$prepared_query = $wpdb->prepare(
						// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
				        $query,
				        '%' . $wpdb->esc_like( $search_term ) . '%'
				    );
				}
			}
		}

		// phpcs:ignore WordPress.DB.PreparedSQL.NotPrepared
		$count = $wpdb->get_results( $prepared_query, ARRAY_A );

		if ( ! empty( $count[0] ) ) {
			return $count[0]['product_count'];
		}

		return '0';
	}

	/**
	 * Set Cookie.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @return   mixed 		user id or guest user cookie value
	 */
	private function get_current_user( $args = array() ) {
		$defaults = array(
			'create' => false,
		);

		foreach ( $defaults as $key => $default ) {
            ${$key} = trim( sanitize_text_field( wp_unslash( $this->array_get( $args, $key, $default ) ) ) );
        }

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
			$salt_1		= bin2hex( random_bytes(4) );
			$salt_2		= bin2hex( random_bytes(4) );
			$string 	= str_shuffle( 'user@' );
			$time 		= substr( '-1', '5', time() );
			$user_id    = base64_encode( $salt_1 . $string . $time . $salt_2 );
			$user_id 	= sanitize_text_field( str_shuffle( str_replace( '=', '', $user_id ) ) );
			if ( setcookie( $cookie_name, $user_id, time() + (86400 * 30), '/') ) { // 86400 = 1 day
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
            'img' => array(
            	'src' => true,
            	'id' => true,
            	'class' => true,
            	'width' => true,
            	'height' => true,
            	'srcset' => true,
            	'title' => true,
            	'alt' => true,
            	'sizes' => true,
            	'loading' => true,
            	'decoding' => true,
            	'style' => true,
            	'data-*' => true,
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

			if ( isset( $templates[0] ) ) {
				$content = $templates[0]->content;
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