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
     * Setting page title.
     *
     * @since 	 1.0.0
     * @access 	 private
     * @var 	 string
     */
    protected $page_title;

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
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string    $plugin_name   	The name of this plugin.
	 * @param    string    $version  		The version of this plugin.
	 */
	public function __construct( $wpmozo_wishlist, $plugin_settings ) {
		$this->page_title				= esc_html__( 'WPMozo Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' );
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
	 * Render the Insights panel: a tabbed shell whose tabs come from a filter, so
	 * Pro can add its Wishlists browser beside the core Popular report.
	 *
	 * @since    2.0.0
	 */
	public function render_insights_page() {
		$tabs = apply_filters( 'wpmozo_wishlist_insights_tabs', array(
			'popular' => array(
				'label'  => esc_html__( 'Popular Products', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'render' => array( $this, 'render_popular_section' ),
			),
		) );
		?>
		<div class="wpmozo_panel_wrapper">
			<div class="wpmozo_panel_header">
				<div class="wpmozo_panel_logo">
					<?php //phpcs:ignore PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage ?>
					<img src="<?php echo esc_url( plugin_dir_url( __FILE__ ) . 'assets/images/wpmozo-logo.png' ); ?>" />
				</div>
				<h1 class="wpmozo_panel_title"><?php esc_html_e( 'Wishlist Insights', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></h1>
				<ul class="wpmozo_panel_menu">
					<?php
					$active = ' wpmozo_panel_active_menu_item';
					foreach ( $tabs as $id => $tab ) {
						printf(
							'<li class="wpmozo_panel_menu_item%1$s" data-href="#wpmozo_panel_%2$s_section">%3$s</li>',
							esc_attr( $active ),
							esc_attr( $id ),
							esc_html( $tab['label'] )
						);
						$active = '';
					}
					?>
				</ul>
			</div>
			<div class="wpmozo_panel_section_wrapper">
				<?php
				$active = ' wpmozo_panel_active_section';
				foreach ( $tabs as $id => $tab ) {
					echo '<div id="wpmozo_panel_' . esc_attr( $id ) . '_section" class="wpmozo_panel_section' . esc_attr( $active ) . '">';
					if ( isset( $tab['render'] ) && is_callable( $tab['render'] ) ) {
						call_user_func( $tab['render'] );
					}
					echo '</div>';
					$active = '';
				}
				?>
				<div class="wpmozo_panel_ajax_processor wpmozo_panel_loader">
					<div class="wpmozo_panel_processor"></div>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * The Popular Products tab body.
	 *
	 * @since    2.0.0
	 */
	public function render_popular_section() {
		include plugin_dir_path( __FILE__ ) . 'partials/popular.php';
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles( $hook_suffix ) {
		if ( $this->is_settings_screen( $hook_suffix ) || $this->is_insights_screen( $hook_suffix ) ) {
			$css = plugin_dir_path( __FILE__ ) . 'assets/css/admin.min.css';
			wp_enqueue_style( 'wp-color-picker' );
			wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'assets/css/admin.min.css', array(), file_exists( $css ) ? filemtime( $css ) : $this->plugin_version );
		}
	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts( $hook_suffix ) {
		if ( $this->is_settings_screen( $hook_suffix ) || $this->is_insights_screen( $hook_suffix ) ) {
			$nonce = wp_create_nonce( $this->plugin_name . '-admin-nonce' );
			$admin_js = plugin_dir_path( __FILE__ ) . 'assets/js/admin.min.js';
			wp_register_script( 'twbsPagination', plugin_dir_url( __FILE__ ) . 'assets/js/twbsPagination.min.js', array(), '1.4.2', true );
			// Namespaced handle on purpose: Divi registers a generic 'wp-color-picker-alpha' on init,
			// and enqueueing an already-registered handle keeps the first src, so ours never loaded and
			// the fields fell back to Divi's 1.x build — no alpha slider, no clear button.
			$alpha_handle = $this->plugin_name . '-color-picker-alpha';
			wp_enqueue_script( $alpha_handle, plugin_dir_url( __FILE__ ) . 'assets/js/alphaColorPicker.min.js', array( 'jquery', 'wp-color-picker' ), $this->plugin_version, false );
			wp_enqueue_script( $this->plugin_name . '-admin', plugin_dir_url( __FILE__ ) . 'assets/js/admin.min.js', array( 'jquery', $alpha_handle, 'twbsPagination' ), file_exists( $admin_js ) ? filemtime( $admin_js ) : $this->plugin_version, false );
			wp_localize_script( $this->plugin_name . '-admin', 'wpmozo_wishlist_lite_admin', array( 'ajaxurl' => admin_url( 'admin-ajax.php' ), 'ajaxnonce' => $nonce ) );
		}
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
	 * Display settings in the admin area.
	 *
	 * @since    1.0.0
	 */
	public function plugin_settings() {
	?>
        <div class="wpmozo_panel_wrapper">
        	<div class="wpmozo_panel_header">
        		<div class="wpmozo_panel_logo">
        			<?php //phpcs:ignore PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage ?>
        			<img src="<?php echo esc_url( plugin_dir_url( __FILE__ ) . 'assets/images/wpmozo-logo.png' ); ?>" />
        		</div>
        		<h1 class="wpmozo_panel_title"><?php echo esc_html( $this->page_title ) ?></h1>
        		<ul class="wpmozo_panel_menu">
        			<li class="wpmozo_panel_menu_item wpmozo_panel_active_menu_item" data-href="#wpmozo_panel_settings_section"><?php esc_html_e( 'Settings', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></li>
        			<li class="wpmozo_panel_menu_item" data-href="#wpmozo_panel_styling_section"><?php esc_html_e( 'Styles', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></li>
        			<?php
        			// Extra panel tabs (Pro adds its License tab). Same markup, so the
        			// built-in tab-switching JS drives them with no extra script.
        			do_action( 'wpmozo_wishlist_settings_tabs' );
        			?>
        		</ul>
        	</div>
        	<div class="wpmozo_panel_section_wrapper" >
        		<?php include_once plugin_dir_path( __FILE__ ) . 'partials/admin-display.php'; ?>
        		<div class="wpmozo_panel_ajax_processor wpmozo_panel_loader">
        			<div class="wpmozo_panel_processor"></div>
        		</div>
        	</div>
        </div>
        <?php // The panel wrapper floats; with the save button auto-hidden nothing
              // follows it in flow, so clear the float or WooCommerce's settings
              // footer rides up over the panel. ?>
        <div class="wpmozo_panel_clearfix"></div>
    <?php
	}

	/**
	 * Save settings in the database.
	 *
	 * @since    1.0.0
	 */
	public function save_options() {
		$nonce = $this->plugin_name . '-admin-nonce';
		check_ajax_referer( $nonce, 'security', true );

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$options 		= isset( $_POST['options'] ) ? $_POST['options'] : array();
		$plugin_option 	= get_option( $this->plugin_option, array() );
		$defaults 		= $this->settings->saveable_defaults();

		if ( is_array( $options ) && ! empty( $options ) ) {
			foreach( $options as $option ){
	            $name   = sanitize_text_field( $option['name'] );
	            $value  = sanitize_text_field( $option['value'] );

	            // Store real customisations only. An empty value, or one still equal
	            // to the field default, is left unstored so the default (and its
	            // translation) is supplied at read time instead of being frozen here.
	            $is_default = array_key_exists( $name, $defaults ) && $value === sanitize_text_field( $defaults[ $name ] );
	            if ( '' === $value || $is_default ) {
	                unset( $plugin_option[ $name ] );
	            } else {
	                $plugin_option[ $name ] = $value;
	            }
	        }
		}

        update_option( $this->plugin_option, $plugin_option );
       	echo 'success';
        exit;
	}

	/**
	 * Pagination action to get popular products
	 *
	 * @since     1.1.0
	 */
	public function get_popular_products() {
		$nonce = $this->plugin_name . '-admin-nonce';
		check_ajax_referer( $nonce, 'nonce', true );

		$result = array(
			'success' => false
		);

		if ( isset( $_POST['product_search'], $_POST['product_sort_order'], $_POST['products_per_page'] ) ) {
			$search_term 	= sanitize_text_field( wp_unslash( $_POST['product_search'] ) );
			$sort_order 	= sanitize_text_field( wp_unslash( $_POST['product_sort_order'] ) );
			$page 			= ! empty( $_POST['page'] ) ? absint( wp_unslash( $_POST['page'] ) ) : '1';
			$limit 			= absint( wp_unslash( $_POST['products_per_page'] ) );
			$offset 		= $page > 1 ? absint( ( $page - 1 ) * $limit ) : 0;

			$args = array(
				'limit' => $limit,
				'offset' => $offset,
				'search_term' => $search_term,
				'order' => $sort_order
			);

			$popular_products 	= wpmozo_wishlist()->get( 'popular_products', $args );
			$total_products 	= wpmozo_wishlist()->get( 'products_count', $args );
			$total_pages 		= $total_products > 1 ? intval( ceil( $total_products / $limit ) ) : 1;

			if ( $popular_products && ! is_null( $popular_products ) ) {
				ob_start();
				foreach( $popular_products as $popular_product ) {
					if ( FALSE !== get_post_status( $popular_product['product_id'] ) ) {
						?>
						<div class="wpmozo_panel_popular_product">
							<span class="wpmozo_panel_product_image">
								<a href="<?php echo esc_url( get_permalink( $popular_product['product_id'] ) ); ?>">
									<?php echo wp_kses_post( get_the_post_thumbnail( $popular_product['product_id'], 'thumbnail' ) ); ?>
								</a>
							</span>
							<span class="wpmozo_panel_product_name">
								<a href="<?php echo esc_url( get_permalink( $popular_product['product_id'] ) ); ?>">
									<?php
										if ( ! empty( $popular_product['product_name'] ) ) {
											echo esc_html( $popular_product['product_name'] );
										} else {
											echo esc_html( get_the_title( $popular_product['product_id'] ) );
										}
									?>
								</a>
							</span>
							<span class="wpmozo_panel_product_stock_status">
								<?php
								$wpmozo_product = wc_get_product( $popular_product['product_id'] );
								echo wpmozo_wishlist()->is_product_in_stock( $wpmozo_product ) ? '<span class="wpmozo_panel_product_in_stock">In stock</span>' : '<span class="wpmozo_panel_product_out_of_stock">Out of stock</span>';
								?>
							</span>
							<span class="wpmozo_panel_product_wishlist_count"><?php echo intval( $popular_product['wishlist_count'] ); ?></span>
							<span class="wpmozo_panel_popular_product_actions">
								<a href="<?php echo esc_url( get_edit_post_link( $popular_product['product_id'] ) ); ?>" class="wpmozo_panel_edit_product" target="_blank" title="Edit Product"><span class="dashicons dashicons-edit"></span></a>
								<a href="<?php echo esc_url( get_permalink( $popular_product['product_id'] ) ); ?>" class="wpmozo_panel_view_product" target="_blank"><span class="dashicons dashicons-visibility" title="View Product"></span></a>
							</span>
						</div>
						<?php
					}
				}
				$products = ob_get_clean();
				$result['success'] = true;
				$result['products'] = $products;
				$result['total_pages'] = $total_pages;
			}
		}
		wp_send_json( $result );
	}

}
