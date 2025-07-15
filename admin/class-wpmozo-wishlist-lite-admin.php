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
class WPMOZO_Wishlist_Lite_Admin {

	/**
     * The unique identifier of this plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string
     */
    private $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since    1.0.0
     * @access   private
     * @var      string
     */
    private $plugin_version;

	/**
     * Plugin Option.
     *
     * @since 	 1.0.0
     * @access   private
     * @var 	 string
     */
	private $plugin_option;

    /**
     * Setting page title.
     * 
     * @since 	 1.0.0
     * @access 	 private
     * @var 	 string
     */
    private $page_title;
    
    /**
     * Plugin option page hook.
     *
     * @since 	 1.0.0
     * @access   private
     * @var 	 string
     */
	private $hook_suffix;

	/**
     * Settings Class Object.
     *
     * @since 	 1.0.0
     * @access   private
     * @var 	 Object
     */
	private $settings;

	/**
     * Settings page.
     *
     * @since 	 1.0.0
     * @access   private
     * @var 	 string
     */
	private $settings_page;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string    $plugin_name   	The name of this plugin.
	 * @param    string    $version  		The version of this plugin.
	 */
	public function __construct( $wpmozo_wishlist, $plugin_settings ) {
		$this->page_title				= esc_html__( 'WPMozo Wishlist Lite', 'wpmozo-wishlist-lite-for-woocommerce' );
		$this->settings_page 			= 'wpmozo-wishlist-for-woocommerce';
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
		if ( 'yes' === get_option('wpmozo_wishlist_lite_activated') ) {
			delete_option('wpmozo_wishlist_lite_activated');
		}
		$this->add_tables();
	}

	/**
     * Update wishlist tables in database.
     *
     * @access public
     * @return void
     */
	private function add_tables() {
        $db_version = get_option( WPMOZO_WISHLIST_LITE_DB_OPTION, '0.0.0' );

        if ( version_compare( $db_version, WPMOZO_WISHLIST_LITE_DB_VERSION, '<' ) ) {

        	global $wpdb;
			$wishlist_table		= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
			$products_table		= wpmozo_wishlist_lite()->get( 'plugins_table', array( 'table' => 'products' ) );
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

			$sql[] = "CREATE TABLE $products_table (
	                id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
	                wishlist_id bigint(20) unsigned NOT NULL,
	                user_id bigint(20) unsigned NOT NULL,
	                cookie_id varchar(255) NULL,
	                product_id bigint(20) unsigned NOT NULL,
	                product_name varchar(255) NOT NULL,
	                variation_id bigint(20) unsigned,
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
	        	update_option( WPMOZO_WISHLIST_LITE_DB_OPTION, WPMOZO_WISHLIST_LITE_DB_VERSION );
	        }
        }
    }

	/**
	 * Register the admin menu for the plugin.
	 *
	 * @since    1.0.0
	 */
	public function admin_menu() {
		$this->hook_suffix = add_menu_page( $this->page_title, $this->page_title, 'activate_plugins', $this->settings_page, array( $this, 'plugin_settings' ), 'dashicons-heart', 85 );
	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles( $hook_suffix ) {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in WPMOZO_Wishlist_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The WPMOZO_Wishlist_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		if ( $hook_suffix === $this->hook_suffix ) {
			wp_enqueue_style( 'wp-color-picker' );
			wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'assets/css/admin.min.css', array(), $this->plugin_version );
		}

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts( $hook_suffix ) {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in WPMOZO_Wishlist_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The WPMOZO_Wishlist_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		if ( $hook_suffix === $this->hook_suffix ) {
			$nonce = wp_create_nonce( $this->plugin_name . '-admin-nonce' );
			wp_register_script( 'twbsPagination', plugin_dir_url( __FILE__ ) . 'assets/js/twbsPagination.min.js', array(), '1.4.2', true );
			wp_enqueue_script( 'wp-color-picker-alpha', plugin_dir_url( __FILE__ ) . 'assets/js/alphaColorPicker.min.js', array( 'jquery', 'wp-color-picker' ), $this->plugin_version, false );
			wp_enqueue_script( $this->plugin_name . '-admin', plugin_dir_url( __FILE__ ) . 'assets/js/admin.min.js', array( 'jquery', 'wp-color-picker-alpha', 'twbsPagination' ), $this->plugin_version, false );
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
			'<a href="' . esc_url( admin_url( '?page=' . $this->settings_page ) ) . '">' . esc_html__( 'Settings', 'wpmozo-wishlist-lite-for-woocommerce' ) . '</a>'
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
			$links[] = '<a href="' . esc_url( admin_url( '?page=' . $this->settings_page ) ) . '">' . esc_html__( 'Settings', 'wpmozo-wishlist-lite-for-woocommerce' ) . '</a>';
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
        			<li class="wpmozo_panel_menu_item" data-href="#wpmozo_panel_popular_section"><?php esc_html_e( 'Popular', 'wpmozo-wishlist-lite-for-woocommerce' ); ?></li>
        		</ul>
        	</div>
        	<div class="wpmozo_panel_section_wrapper" >
        		<?php include_once plugin_dir_path( __FILE__ ) . 'partials/admin-display.php'; ?>
        		<div class="wpmozo_panel_ajax_processor wpmozo_panel_loader">
        			<div class="wpmozo_panel_processor"></div>
        		</div>
        	</div>
        </div>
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

		if ( is_array( $options ) && ! empty( $options ) ) {
			foreach( $options as $option ){
	            $name   = sanitize_text_field( $option['name'] );
	            $value  = sanitize_text_field( $option['value'] );
	            if ( '' === $value && isset( $plugin_option[ $name ] ) ) {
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

			$popular_products 	= wpmozo_wishlist_lite()->get( 'popular_products', $args );
			$total_products 	= wpmozo_wishlist_lite()->get( 'products_count', $args );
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
								echo wpmozo_wishlist_lite()->is_product_in_stock( $wpmozo_product ) ? '<span class="wpmozo_panel_product_in_stock">In stock</span>' : '<span class="wpmozo_panel_product_out_of_stock">Out of stock</span>';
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
