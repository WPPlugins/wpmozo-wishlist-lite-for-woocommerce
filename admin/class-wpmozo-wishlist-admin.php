<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @since      1.0.0
 * @author     Elicus <hello@elicus.com>
 */
class WPMOZO_Wishlist_Admin {

	/**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string
     */
    protected $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string
     */
    protected $plugin_version;

	/**
     * Plugin Option.
     *
     * @since 	 1.0.0
     * @access   private
     * @var 	 string
     */
	protected $plugin_option;

	/**
     * Settings Class Object.
     *
     * @since 	 1.0.0
     * @access   private
     * @var 	 Object
     */
	protected $settings;

	/**
     * Settings page.
     *
     * @since 	 1.0.0
     * @access   private
     * @var 	 string
     */
	protected $settings_page;

	/**
	 * Slug of the Wishlist Insights submenu.
	 *
	 * @since    2.0.0
	 * @var      string
	 */
	protected $insights_slug = 'wpmozo-wishlist-insights';

	/**
	 * Screen hook of the Wishlist Insights submenu, set when it is registered.
	 *
	 * @since    2.0.0
	 * @var      string
	 */
	protected $insights_hook = '';

	/**
	 * The list table for the Insights view being shown, built on the screen's
	 * load hook.
	 *
	 * @since    2.0.1
	 * @var      WPMOZO_Wishlist_List_Table|null
	 */
	protected $insights_table = null;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string    $plugin_name   	The name of this plugin.
	 * @param    string    $version  		The version of this plugin.
	 */
	public function __construct( $wpmozo_wishlist, $plugin_settings ) {
		$this->settings_page 			= 'wpmozo_wishlist'; // WooCommerce settings tab id

        $this->plugin_name 				= $wpmozo_wishlist->get_plugin_name();
		$this->plugin_version 			= $wpmozo_wishlist->get_plugin_version();
        $this->plugin_option 			= $wpmozo_wishlist->get_plugin_option();
        $this->settings  				= $plugin_settings;
	}

	/**
	 * Runs after WordPress loaded
	 *
	 * @since    1.0.0
	 */
	public function wp_loaded() {
		if ( 'yes' === get_option( 'wpmozo_wishlist_activated' ) ) {
			delete_option( 'wpmozo_wishlist_activated' );
		}
		$this->add_tables();
		$this->maybe_cleanup_default_options();
		$this->maybe_unslash_options();
		$this->maybe_delete_orphan_rows();
	}

	/**
     * Update wishlist tables in database.
     *
     * @access public
     * @return void
     */
	private function add_tables() {
        $db_version = get_option( WPMOZO_WISHLIST_DB_OPTION, '0.0.0' );

        if ( version_compare( $db_version, WPMOZO_WISHLIST_DB_VERSION, '<' ) ) {

        	global $wpdb;
			$wishlist_table		= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
			$products_table		= wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );
			$charset_collate 	= $wpdb->get_charset_collate();
			$sql				= array();

			$sql[] = "CREATE TABLE $wishlist_table (
	                id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	                name varchar(100) NOT NULL,
	                user_id bigint(20) unsigned NOT NULL,
	                cookie_id varchar(255) NULL,
	                privacy varchar(15) NOT NULL default 'private',
	                status varchar(15) NOT NULL default 'published',
	                is_default varchar(10) NOT NULL default '1',
	                created_on varchar(15) NOT NULL,
	                PRIMARY KEY (id),
	                INDEX user_id (user_id),
	                INDEX user_wishlist (name, user_id)
	            ) $charset_collate;";

			// Extensions add their own product columns (Pro appends `quantity`) here.
			$extra_product_columns     = apply_filters( 'wpmozo_wishlist_table_columns', array(), 'products' );
			$extra_product_columns_sql = '';
			foreach ( $extra_product_columns as $column_definition ) {
				$extra_product_columns_sql .= "\n" . rtrim( trim( $column_definition ), ',' ) . ',';
			}

			$sql[] = "CREATE TABLE $products_table (
	                id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	                wishlist_id bigint(20) unsigned NOT NULL,
	                user_id bigint(20) unsigned NOT NULL,
	                cookie_id varchar(255) NULL,
	                product_id bigint(20) unsigned NOT NULL,
	                product_name varchar(255) NOT NULL,
	                variation_id bigint(20) unsigned,$extra_product_columns_sql
	                price varchar(10) NOT NULL,
	                added_on varchar(15) NOT NULL,
	                PRIMARY KEY (id),
	                INDEX wishlist_product (product_id, wishlist_id),
	                INDEX wishlist_id (wishlist_id),
	                INDEX user_id (user_id)
	            ) $charset_collate;";

			require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
			dbDelta( $sql );
	        if ( empty( $wpdb->last_error ) ) {
	        	update_option( WPMOZO_WISHLIST_DB_OPTION, WPMOZO_WISHLIST_DB_VERSION );
	        }
        }
    }

	/**
	 * wpmu_drop_tables: a site is being deleted from the network.
	 *
	 * WordPress drops only the tables it knows about, so without this a deleted
	 * site's wishlist tables stay behind. They are dropped with IF EXISTS, which
	 * covers sites the plugin never ran on.
	 *
	 * This only runs when the plugin is loaded in the request doing the deletion:
	 * network-activated, or active on the site the deletion runs from (the main
	 * site, for Network Admin and WP-CLI).
	 *
	 * @since    2.1.0
	 * @param    string[]  $tables
	 * @param    int       $blog_id  The site being deleted.
	 * @return   string[]
	 */
	public function drop_site_tables( $tables, $blog_id ) {
		$tables[] = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist', 'blog_id' => $blog_id ) );
		$tables[] = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products', 'blog_id' => $blog_id ) );

		return $tables;
	}

	/**
	 * deleted_post: take a deleted product off every wishlist.
	 *
	 * The wishlist can't show a product that no longer exists and skips its row,
	 * but everything that counts a wishlist's items (its pagination, Pro's item
	 * count, Wishlist Insights) still counted it. A trashed product is left alone:
	 * it can be restored.
	 *
	 * @since    2.1.0
	 * @param    int        $post_id
	 * @param    WP_Post    $post
	 */
	public function delete_product_rows( $post_id, $post ) {
		if ( ! $post instanceof WP_Post || 'product' !== $post->post_type ) {
			return;
		}

		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the plugin's own table.
		$wpdb->delete( wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) ), array( 'product_id' => absint( $post_id ) ), array( '%d' ) );
	}

	/**
	 * Remove the rows of products deleted before 2.1.0, which nothing took off the
	 * wishlists. Runs once.
	 *
	 * @since    2.1.0
	 * @access   private
	 */
	private function maybe_delete_orphan_rows() {
		if ( 'yes' === get_option( 'wpmozo_wishlist_orphans_cleaned' ) ) {
			return;
		}

		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the plugin's own table.
		$wpdb->query( $wpdb->prepare( 'DELETE p FROM %i p LEFT JOIN %i pp ON pp.`ID` = p.`product_id` WHERE pp.`ID` IS NULL', wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) ), $wpdb->posts ) );

		update_option( 'wpmozo_wishlist_orphans_cleaned', 'yes' );
	}

	/**
	 * Strip already-stored defaults from installs saved by an older version.
	 *
	 * Before the settings screen learned to skip defaults it saved every field,
	 * so upgraded sites carry defaults in the option that now belong at read time
	 * (where a translation can supply them). Runs once. The text_source map lists
	 * the English source wording — including spellings used before the option
	 * moved to read-time defaults — so a value written by an older version is
	 * still recognised as untouched; other options match through $defaults.
	 *
	 * @since    2.0.0
	 * @access   private
	 */
	private function maybe_cleanup_default_options() {
		if ( 'yes' === get_option( 'wpmozo_wishlist_defaults_cleaned' ) ) {
			return;
		}

		$stored = get_option( $this->plugin_option, array() );
		if ( is_array( $stored ) && ! empty( $stored ) ) {
			$defaults = $this->settings->saveable_defaults();

			$text_source = array(
				'add_to_wishlist_text'                       => array( 'Wishlist' ),
				'added_to_wishlist_text'                     => array( 'Wishlisted' ),
				'move_to_wishlist_text'                      => array( 'Move to Wishlist' ),
				'remove_from_wishlist_text'                  => array( 'Remove from Wishlist' ),
				'already_in_wishlist_notification_text'      => array( 'Already in Wishlist' ),
				'added_to_wishlist_notification_text'        => array( 'Item Wishlisted' ),
				'removed_from_wishlist_notification_text'    => array( 'Product removed from the wishlist.', 'Product removed from the wishlist' ),
				'guest_wishlist_modal_heading'               => array( 'There are products which you might have wishlisted when you are not logged in. Would you like to link them to your account?' ),
				'guest_product_linked_successfully_message'  => array( 'Products linked to your wishlist successfully' ),
				'guest_product_removed_successfully_message' => array( 'Products removed from your wishlist successfully' ),
			);

			foreach ( $stored as $name => $value ) {
				if ( isset( $text_source[ $name ] ) && in_array( $value, $text_source[ $name ], true ) ) {
					unset( $stored[ $name ] );
					continue;
				}
				if ( array_key_exists( $name, $defaults ) && sanitize_text_field( $value ) === sanitize_text_field( $defaults[ $name ] ) ) {
					unset( $stored[ $name ] );
				}
			}

			update_option( $this->plugin_option, $stored );
		}

		update_option( 'wpmozo_wishlist_defaults_cleaned', 'yes' );
	}

	/**
	 * Take out the backslashes 2.0.0 saved in front of apostrophes and quotes.
	 *
	 * 2.0.0's autosave didn't unslash what it was posted, so Don't was stored as
	 * Don\'t, and each later save there slashed what the field showed once more.
	 * A level comes off while some quote still has an odd run of backslashes in
	 * front of it. A value with no quote shows no sign of it and is left alone.
	 * 2.0.0 also couldn't recognise a slashed default, so a value that turns out
	 * to be its default is dropped. Runs once.
	 *
	 * @since    2.1.0
	 * @access   private
	 */
	private function maybe_unslash_options() {
		if ( 'yes' === get_option( 'wpmozo_wishlist_slashes_cleaned' ) ) {
			return;
		}

		$stored = get_option( $this->plugin_option, array() );
		if ( is_array( $stored ) && ! empty( $stored ) ) {
			$defaults = $this->settings->saveable_defaults();
			$changed  = false;

			foreach ( $stored as $name => $value ) {
				if ( ! is_string( $value ) ) {
					continue;
				}

				$clean = $value;
				while ( preg_match( '/(?<!\\\\)(?:\\\\\\\\)*\\\\[\'"]/', $clean ) ) {
					$clean = stripslashes( $clean );
				}
				if ( $clean === $value ) {
					continue;
				}

				$changed = true;
				if ( array_key_exists( $name, $defaults ) && self::posted_default( $defaults[ $name ] ) === $clean ) {
					unset( $stored[ $name ] );
				} else {
					$stored[ $name ] = $clean;
				}
			}

			if ( $changed ) {
				update_option( $this->plugin_option, $stored );
			}
		}

		update_option( 'wpmozo_wishlist_slashes_cleaned', 'yes' );
	}

	/**
	 * A field's default as the settings form posts it back.
	 *
	 * Text defaults come from esc_html__(), so an apostrophe or ampersand in a
	 * translation is an entity here but plain text in the field, and the two
	 * never matched.
	 *
	 * @since    2.1.0
	 * @param    string    $field_default    The field's declared default.
	 * @return   string
	 */
	private static function posted_default( $field_default ) {
		return sanitize_text_field( wp_specialchars_decode( $field_default, ENT_QUOTES ) );
	}

	/**
	 * Register the settings screen as a WooCommerce settings tab.
	 *
	 * Runs on woocommerce_get_settings_pages, so WC_Settings_Page is loaded by
	 * the time the tab class is required.
	 *
	 * @since    2.0.0
	 * @param    array    $pages    Registered WooCommerce settings pages.
	 * @return   array
	 */
	public function add_wc_settings_tab( $pages ) {
		require_once plugin_dir_path( __FILE__ ) . 'class-wpmozo-wishlist-wc-settings-tab.php';
		$pages[] = new WPMOZO_Wishlist_WC_Settings_Tab( $this );
		return $pages;
	}

	/**
	 * The WooCommerce settings tab id this plugin registers.
	 *
	 * @since    2.0.0
	 * @return   string
	 */
	public function get_settings_page() {
		return $this->settings_page;
	}

	/**
	 * URL of the settings tab.
	 *
	 * @since    2.0.0
	 * @return   string
	 */
	protected function settings_url() {
		return admin_url( 'admin.php?page=wc-settings&tab=' . $this->settings_page );
	}

	/**
	 * Whether the given admin screen is our settings tab.
	 *
	 * @since    2.0.0
	 * @param    string    $hook_suffix
	 * @return   bool
	 */
	protected function is_settings_screen( $hook_suffix ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : '';
		return 'woocommerce_page_wc-settings' === $hook_suffix && $this->settings_page === $tab;
	}

	/**
	 * Register the Wishlist Insights submenu under WooCommerce.
	 *
	 * The data screens — Popular products here in the core, the Wishlists browser
	 * Pro adds — are reporting, not configuration, so they sit under the
	 * WooCommerce menu rather than in the settings tab.
	 *
	 * @since    2.0.0
	 */
	public function register_insights_submenu() {
		$this->insights_hook = add_submenu_page(
			'woocommerce',
			esc_html__( 'Wishlist Insights', 'wpmozo-wishlist-lite-for-woocommerce' ),
			esc_html__( 'Wishlist Insights', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'manage_woocommerce',
			$this->insights_slug,
			array( $this, 'render_insights_page' )
		);
		add_action( 'load-' . $this->insights_hook, array( $this, 'load_insights_page' ) );
	}

	/**
	 * Whether the given admin screen is the Insights submenu.
	 *
	 * @since    2.0.0
	 * @param    string    $hook_suffix
	 * @return   bool
	 */
	protected function is_insights_screen( $hook_suffix ) {
		return '' !== $this->insights_hook && $hook_suffix === $this->insights_hook;
	}

	/**
	 * The Insights tabs, id => label. Pro puts its Wishlists browser first.
	 *
	 * @since    2.0.1
	 * @return   array
	 */
	protected function insights_tabs() {
		return array(
			'popular' => esc_html__( 'Popular Products', 'wpmozo-wishlist-lite-for-woocommerce' ),
		);
	}

	/**
	 * @since    2.0.1
	 * @return   string
	 */
	protected function current_insights_tab() {
		$tabs = $this->insights_tabs();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
		return isset( $tabs[ $tab ] ) ? $tab : (string) key( $tabs );
	}

	/**
	 * The list table for an Insights tab. Pro adds its own tab and the pages
	 * drilled into from a row, so it overrides this and falls back to it.
	 *
	 * @since    2.0.1
	 * @param    string    $tab
	 * @return   WPMOZO_Wishlist_List_Table|null
	 */
	protected function insights_list_table( $tab ) {
		if ( 'popular' === $tab ) {
			return new WPMOZO_Wishlist_Popular_List_Table( array( 'page' => $this->insights_slug, 'tab' => $tab ) );
		}
		return null;
	}

	/**
	 * Build the current Insights view before the page is drawn: run any row or
	 * bulk action (and redirect), register the rows-per-page Screen Option, and
	 * query the rows.
	 *
	 * @since    2.0.1
	 */
	public function load_insights_page() {
		require_once plugin_dir_path( __FILE__ ) . 'class-wpmozo-wishlist-list-table.php';
		require_once plugin_dir_path( __FILE__ ) . 'class-wpmozo-wishlist-popular-list-table.php';

		$this->insights_table = $this->insights_list_table( $this->current_insights_tab() );
		if ( ! $this->insights_table ) {
			return;
		}

		$redirect = $this->insights_table->process_action();
		// A search or page change submits the bulk form too, nonce and all; keep
		// that out of the URL the way the core list screens do.
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( '' === $redirect && ! empty( $_GET['_wp_http_referer'] ) ) {
			$redirect = $this->insights_table->done_url();
		}
		if ( '' !== $redirect ) {
			wp_safe_redirect( $redirect );
			exit;
		}

		add_screen_option( 'per_page', array(
			'default' => 20,
			'option'  => WPMOZO_Wishlist_List_Table::PER_PAGE_OPTION,
		) );
		$this->insights_table->prepare_items();
	}

	/**
	 * Keep the rows-per-page Screen Option when it is saved.
	 *
	 * @since    2.0.1
	 * @param    mixed     $screen_option    False, unless something else already took it.
	 * @param    string    $option
	 * @param    int       $value
	 * @return   int
	 */
	public function save_insights_per_page( $screen_option, $option, $value ) {
		return min( 999, max( 1, absint( $value ) ) );
	}

	/**
	 * Draw the Insights screen: the screen's heading and tabs, or a drill-down's
	 * own heading, then the current view's table.
	 *
	 * @since    2.0.0
	 */
	public function render_insights_page() {
		$table   = $this->insights_table;
		$heading = $table ? $table->heading() : null;
		$notice  = $table ? $table->notice() : '';
		?>
		<div class="wrap">
			<?php if ( $heading ) { ?>
				<h1 class="wp-heading-inline"><?php echo esc_html( $heading['title'] ); ?></h1>
				<?php foreach ( ! empty( $heading['actions'] ) ? $heading['actions'] : array() as $action ) { ?>
					<a href="<?php echo esc_url( $action['url'] ); ?>" class="page-title-action wpmozo-title-action-primary"><?php echo esc_html( $action['label'] ); ?></a>
				<?php } ?>
				<a href="<?php echo esc_url( $heading['back_url'] ); ?>" class="page-title-action"><?php echo esc_html( $heading['back_label'] ); ?></a>
				<hr class="wp-header-end">
				<?php if ( ! empty( $heading['summary'] ) ) { ?>
					<p><?php echo wp_kses_post( $heading['summary'] ); ?></p>
				<?php } ?>
			<?php } else { ?>
				<h1 class="wp-heading-inline"><?php esc_html_e( 'Wishlist Insights', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></h1>
				<hr class="wp-header-end">
				<nav class="nav-tab-wrapper wp-clearfix" aria-label="<?php esc_attr_e( 'Wishlist Insights', 'wpmozo-wishlist-lite-for-woocommerce' ); ?>">
					<?php
					$current = $this->current_insights_tab();
					foreach ( $this->insights_tabs() as $id => $label ) {
						printf(
							'<a href="%1$s" class="nav-tab%2$s"%3$s>%4$s</a>',
							esc_url( add_query_arg( array( 'page' => $this->insights_slug, 'tab' => $id ), admin_url( 'admin.php' ) ) ),
							$current === $id ? ' nav-tab-active' : '',
							$current === $id ? ' aria-current="page"' : '',
							esc_html( $label )
						);
					}
					?>
				</nav>
			<?php } ?>
			<?php if ( '' !== $notice ) { ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
			<?php } ?>
			<?php
			if ( $table ) {
				$table->render();
			}
			?>
		</div>
		<?php
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles( $hook_suffix ) {
		if ( $this->is_settings_screen( $hook_suffix ) || $this->is_insights_screen( $hook_suffix ) ) {
			$css = plugin_dir_path( __FILE__ ) . 'assets/css/admin.min.css';
			wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'assets/css/admin.min.css', $this->is_settings_screen( $hook_suffix ) ? array( 'wp-color-picker' ) : array(), file_exists( $css ) ? filemtime( $css ) : $this->plugin_version );
		}
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts( $hook_suffix ) {
		$settings = $this->is_settings_screen( $hook_suffix );
		if ( ! $settings && ! $this->is_insights_screen( $hook_suffix ) ) {
			return;
		}

		$admin_js = plugin_dir_path( __FILE__ ) . 'assets/js/admin.min.js';
		$deps     = array( 'jquery' );
		if ( $settings ) {
			// Namespaced handle on purpose: Divi registers a generic 'wp-color-picker-alpha' on init,
			// and enqueueing an already-registered handle keeps the first src, so ours never loaded and
			// the fields fell back to Divi's 1.x build — no alpha slider, no clear button.
			$alpha_handle = $this->plugin_name . '-color-picker-alpha';
			wp_enqueue_script( $alpha_handle, plugin_dir_url( __FILE__ ) . 'assets/js/alphaColorPicker.min.js', array( 'jquery', 'wp-color-picker' ), $this->plugin_version, false );
			$deps[] = $alpha_handle;
		}
		wp_enqueue_script( $this->plugin_name . '-admin', plugin_dir_url( __FILE__ ) . 'assets/js/admin.min.js', $deps, file_exists( $admin_js ) ? filemtime( $admin_js ) : $this->plugin_version, false );
	}

	/**
	 * Displays Settings link on plugin page
	 *
	 * @since    1.0.0
	 */
	public function plugin_action_links( $actions ) {
		$links = array(
			'<a href="' . esc_url( $this->settings_url() ) . '">' . esc_html__( 'Settings', 'wpmozo-wishlist-lite-for-woocommerce' ) . '</a>'
		);
		return array_merge( $links, $actions );
	}

	/**
	 * Displays custom links in plugin row
	 *
	 * @since    1.0.0
	 */
	public function plugin_row_meta( $links, $plugin_file, $plugin_data, $status ) {
		if ( strpos( $plugin_file, $this->plugin_name . '.php' ) !== false ) {
			$links[] = '<a href="' . esc_url( $this->settings_url() ) . '">' . esc_html__( 'Settings', 'wpmozo-wishlist-lite-for-woocommerce' ) . '</a>';
			$links[] = '<a href="' . esc_url( 'https://documentation.wpmozo.com/' . $this->plugin_name ) . '">' . esc_html__( 'Documentation', 'wpmozo-wishlist-lite-for-woocommerce' ) . '</a>';
		}
		return $links;
	}

	/**
	 * Who may save the settings tab. WooCommerce already requires
	 * manage_woocommerce to submit it; Pro narrows this to administrators.
	 *
	 * @since    2.0.1
	 * @return   bool
	 */
	public function can_save_settings() {
		return current_user_can( 'manage_woocommerce' );
	}

	/**
	 * Render one sub-tab of the settings tab inside WooCommerce's settings form.
	 *
	 * @since    2.0.1
	 * @param    string    $section    Sub-tab key.
	 */
	public function render_settings_section( $section ) {
		// Pro's License sub-tab activates through its own buttons, and a user who
		// can't save shouldn't be offered the button.
		if ( ! $this->can_save_settings() || ! $this->settings->saveable_fields( $section ) ) {
			$GLOBALS['hide_save_button'] = true; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- WooCommerce's global.
		}
		$this->settings->register_field_types();
		WC_Admin_Settings::output_fields( $this->settings->wc_fields( $section ) );
	}

	/**
	 * Save one sub-tab of the settings tab.
	 *
	 * Runs inside WooCommerce's own save, which has already checked the
	 * woocommerce-settings nonce and manage_woocommerce.
	 *
	 * @since    2.0.1
	 * @param    string    $section    Sub-tab key.
	 */
	public function save_settings_section( $section ) {
		if ( ! $this->can_save_settings() ) {
			return;
		}

		$stored = get_option( $this->plugin_option, array() );
		$stored = is_array( $stored ) ? $stored : array();

		// phpcs:disable WordPress.Security.NonceVerification.Missing
		foreach ( $this->settings->saveable_fields( $section ) as $name => $field ) {
			if ( 'toggle' === $field['type'] ) {
				// An unticked checkbox isn't posted at all.
				$value = isset( $_POST[ $name ] ) ? 'on' : 'off';
			} elseif ( 'fontsizeslider' === $field['type'] && isset( $_POST[ $name ], $_POST[ $name . '_unit' ] ) ) {
				// The size and its unit post separately; the option holds them joined.
				$number = sanitize_text_field( wp_unslash( $_POST[ $name ] ) );
				$unit   = sanitize_text_field( wp_unslash( $_POST[ $name . '_unit' ] ) );
				if ( '' !== $number && ( ! is_numeric( $number ) || ! in_array( $unit, WPMOZO_Wishlist_Settings::font_size_units(), true ) ) ) {
					continue;
				}
				$value = '' === $number ? '' : ( $number + 0 ) . $unit;
			} elseif ( isset( $_POST[ $name ] ) ) {
				$value = sanitize_text_field( wp_unslash( $_POST[ $name ] ) );
			} else {
				continue;
			}

			if ( in_array( $field['type'], array( 'dropdown', 'radiobuttons' ), true ) && ! array_key_exists( $value, $field['options'] ) ) {
				continue;
			}

			// Store real customisations only. An empty value, or one still equal to
			// the field default, is left unstored so the default (and its
			// translation) is supplied at read time instead of being frozen here.
			if ( '' === $value || self::posted_default( $field['default'] ) === $value ) {
				unset( $stored[ $name ] );
			} else {
				$stored[ $name ] = $value;
			}
		}
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		update_option( $this->plugin_option, $stored );
	}

}
