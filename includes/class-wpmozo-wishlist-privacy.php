<?php
/**
 * Wishlists in WordPress's privacy tools, and when a user is deleted.
 *
 * Only a registered user's rows can be found from an email address. A guest's
 * wishlist is tied to nothing but the cookie in their browser, so the exporter
 * and eraser can't reach it; those rows go when the cookie expires (see
 * WPMOZO_Wishlist_Public::cleanup_expired_guest_wishlists()).
 *
 * @since      2.1.0
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Privacy {

	/**
	 * Wishlist product rows exported per request.
	 *
	 * @since    2.1.0
	 */
	const EXPORT_BATCH = 100;

	/**
	 * @since    2.1.0
	 * @param    array    $exporters
	 * @return   array
	 */
	public function register_exporter( $exporters ) {
		$exporters['wpmozo-wishlist'] = array(
			'exporter_friendly_name' => __( 'Wishlists', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'callback'               => array( $this, 'export' ),
		);

		return $exporters;
	}

	/**
	 * @since    2.1.0
	 * @param    array    $erasers
	 * @return   array
	 */
	public function register_eraser( $erasers ) {
		$erasers['wpmozo-wishlist'] = array(
			'eraser_friendly_name' => __( 'Wishlists', 'wpmozo-wishlist-lite-for-woocommerce' ),
			'callback'             => array( $this, 'erase' ),
		);

		return $erasers;
	}

	/**
	 * A user's wishlists on the first page, and their saved products a batch at a
	 * time.
	 *
	 * @since    2.1.0
	 * @param    string    $email
	 * @param    int       $page
	 * @return   array
	 */
	public function export( $email, $page = 1 ) {
		$user = get_user_by( 'email', $email );

		if ( ! $user ) {
			return array(
				'data' => array(),
				'done' => true,
			);
		}

		global $wpdb;
		$wishlist_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
		$products_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );
		$date_format    = get_option( 'date_format' );
		$page           = max( 1, absint( $page ) );
		$data           = array();

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
		$wishlists = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM %i WHERE `user_id` = %d ORDER BY `id`', $wishlist_table, $user->ID ) );
		$names     = wp_list_pluck( $wishlists, 'name', 'id' );

		if ( 1 === $page ) {
			foreach ( $wishlists as $wishlist ) {
				$data[] = array(
					'group_id'    => 'wpmozo-wishlists',
					'group_label' => __( 'Wishlists', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'item_id'     => 'wpmozo-wishlist-' . $wishlist->id,
					'data'        => array(
						array(
							'name'  => __( 'Name', 'wpmozo-wishlist-lite-for-woocommerce' ),
							'value' => $wishlist->name,
						),
						array(
							'name'  => __( 'Visibility', 'wpmozo-wishlist-lite-for-woocommerce' ),
							'value' => 'public' === $wishlist->privacy ? __( 'Public', 'wpmozo-wishlist-lite-for-woocommerce' ) : __( 'Private', 'wpmozo-wishlist-lite-for-woocommerce' ),
						),
						array(
							'name'  => __( 'Created', 'wpmozo-wishlist-lite-for-woocommerce' ),
							'value' => wp_date( $date_format, (int) $wishlist->created_on ),
						),
					),
				);
			}
		}

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
		$products = $wpdb->get_results(
			$wpdb->prepare(
				'SELECT * FROM %i WHERE `user_id` = %d ORDER BY `id` LIMIT %d OFFSET %d',
				$products_table,
				$user->ID,
				self::EXPORT_BATCH,
				( $page - 1 ) * self::EXPORT_BATCH
			)
		);

		foreach ( $products as $row ) {
			$fields = array(
				array(
					'name'  => __( 'Product', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'value' => $row->product_name,
				),
			);

			$variation = ! empty( $row->variation_id ) ? wc_get_product( $row->variation_id ) : false;
			if ( $variation && $variation->is_type( 'variation' ) ) {
				$fields[] = array(
					'name'  => __( 'Variation', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'value' => wc_get_formatted_variation( $variation, true ),
				);
			}

			// An extension can add its own columns to this table; Pro adds the
			// quantity a shopper sets, which is theirs to export too.
			if ( isset( $row->quantity ) ) {
				$fields[] = array(
					'name'  => __( 'Quantity', 'wpmozo-wishlist-lite-for-woocommerce' ),
					'value' => (string) absint( $row->quantity ),
				);
			}

			$fields[] = array(
				'name'  => __( 'Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'value' => isset( $names[ $row->wishlist_id ] ) ? $names[ $row->wishlist_id ] : '',
			);
			$fields[] = array(
				'name'  => __( 'Price when added', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'value' => html_entity_decode( wp_strip_all_tags( wc_price( (float) $row->price ) ), ENT_QUOTES, 'UTF-8' ),
			);
			$fields[] = array(
				'name'  => __( 'Added', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'value' => wp_date( $date_format, (int) $row->added_on ),
			);

			$data[] = array(
				'group_id'    => 'wpmozo-wishlist-products',
				'group_label' => __( 'Wishlist products', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'item_id'     => 'wpmozo-wishlist-product-' . $row->id,
				'data'        => $fields,
			);
		}

		return array(
			'data' => $data,
			'done' => count( $products ) < self::EXPORT_BATCH,
		);
	}

	/**
	 * Erase a user's wishlists, whatever the delete-with-user setting says: an
	 * erasure request is an explicit one.
	 *
	 * @since    2.1.0
	 * @param    string    $email
	 * @param    int       $page
	 * @return   array
	 */
	public function erase( $email, $page = 1 ) {
		$user     = get_user_by( 'email', $email );
		$deleted  = $user ? $this->delete_rows( $user->ID ) : array( 'wishlists' => 0, 'products' => 0 );
		$messages = array();

		// WordPress only sums up the whole erasure; this line, listed under the
		// request with the other erasers', is how the admin sees wishlists went too.
		if ( $deleted['wishlists'] || $deleted['products'] ) {
			$messages[] = esc_html(
				sprintf(
					/* translators: 1: number of wishlists, e.g. "2 wishlists". 2: number of saved products, e.g. "5 saved products". */
					__( 'Wishlists: deleted %1$s and %2$s.', 'wpmozo-wishlist-lite-for-woocommerce' ),
					/* translators: %d: number of wishlists. */
					sprintf( _n( '%d wishlist', '%d wishlists', $deleted['wishlists'], 'wpmozo-wishlist-lite-for-woocommerce' ), $deleted['wishlists'] ),
					/* translators: %d: number of products saved to those wishlists. */
					sprintf( _n( '%d saved product', '%d saved products', $deleted['products'], 'wpmozo-wishlist-lite-for-woocommerce' ), $deleted['products'] )
				)
			);
		}

		return array(
			'items_removed'  => ! empty( $messages ),
			'items_retained' => false,
			'messages'       => $messages,
			'done'           => true,
		);
	}

	/**
	 * Add the plugin's section to Settings > Privacy > Policy Guide.
	 *
	 * @since    2.1.0
	 * @access   public
	 */
	public function add_policy_content() {
		if ( function_exists( 'wp_add_privacy_policy_content' ) ) {
			wp_add_privacy_policy_content( __( 'WPMozo Wishlist', 'wpmozo-wishlist-lite-for-woocommerce' ), $this->policy_content() );
		}
	}

	/**
	 * The guide's text: notes for the admin, then headed sections they can copy,
	 * laid out like WooCommerce's own.
	 *
	 * It is written from the current settings (guest wishlists and their cookie's
	 * lifetime, the price drop badge, deletion with the account), so changing one
	 * marks the plugin's section as updated in the guide.
	 *
	 * @since    2.1.0
	 * @access   public
	 * @return   string
	 */
	public function policy_content() {
		$guests       = 'on' !== wpmozo_wishlist()->get_single_option( 'enable_wishlist_on_login' );
		$price_drop   = 'on' === wpmozo_wishlist()->get_single_option( 'enable_price_drop_badge' );
		$with_account = 'on' === wpmozo_wishlist()->get_single_option( 'delete_wishlists_with_user' );
		// Pro declares cookie_duration; without Pro the guest cookie lasts 30 days.
		$days         = absint( wpmozo_wishlist()->get_single_option( 'cookie_duration', 30 ) );
		$days         = $days > 0 ? $days : 30;

		$notes = array(
			__( 'This sample text describes what WPMozo Wishlist stores, who can see it and how long it is kept. It follows your current wishlist settings, so look at it again when you change them.', 'wpmozo-wishlist-lite-for-woocommerce' ),
			__( 'A logged-in customer\'s wishlists are included in Tools > Export Personal Data and deleted by Tools > Erase Personal Data.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		);
		if ( $guests ) {
			$notes[] = __( 'A guest\'s wishlist is tied to a cookie in their browser rather than to an email address, so those tools can\'t find it.', 'wpmozo-wishlist-lite-for-woocommerce' );
		}
		if ( ! $with_account ) {
			$notes[] = __( 'Your settings keep a customer\'s wishlists when their account is deleted (WooCommerce > Settings > Wishlist > General). If you keep them, say why and for how long.', 'wpmozo-wishlist-lite-for-woocommerce' );
		}

		$collect = array(
			__( 'When you add a product to a wishlist, we store the product, its price at that moment, and the date you added it.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		);
		if ( $guests ) {
			$collect[] = sprintf(
				/* translators: 1: cookie name. 2: number of days the cookie lasts. */
				_n(
					'If you are logged in, your wishlists are linked to your account. If you are not, your wishlist is linked to a cookie (%1$s) that we set in your browser when you first add a product, for %2$d day. The cookie holds a random code and nothing else, and your wishlist can only be reached from that browser. If you log in later, we offer to add its products to your account.',
					'If you are logged in, your wishlists are linked to your account. If you are not, your wishlist is linked to a cookie (%1$s) that we set in your browser when you first add a product, for %2$d days. The cookie holds a random code and nothing else, and your wishlist can only be reached from that browser. If you log in later, we offer to add its products to your account.',
					$days,
					'wpmozo-wishlist-lite-for-woocommerce'
				),
				wpmozo_wishlist()->get_cookie_name(),
				$days
			);
		} else {
			$collect[] = __( 'You need to be logged in to use a wishlist, and your wishlists are linked to your account.', 'wpmozo-wishlist-lite-for-woocommerce' );
		}
		$collect[] = $price_drop
			? __( 'We use this to show you your wishlists, let you add their products to your cart, and point out products whose price has dropped since you saved them.', 'wpmozo-wishlist-lite-for-woocommerce' )
			: __( 'We use this to show you your wishlists and let you add their products to your cart.', 'wpmozo-wishlist-lite-for-woocommerce' );
		$collect[] = __( 'We also count how many wishlists each product is in, to see which products are popular.', 'wpmozo-wishlist-lite-for-woocommerce' );

		$retention = array(
			__( 'A product stays in your wishlist until you remove it or the wishlist is deleted.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		);
		if ( $with_account ) {
			$retention[] = __( 'If your account is deleted, your wishlists are deleted with it.', 'wpmozo-wishlist-lite-for-woocommerce' );
		}
		if ( $guests ) {
			$retention[] = __( 'A wishlist kept in your browser is deleted once its cookie has expired.', 'wpmozo-wishlist-lite-for-woocommerce' );
		}

		$rights = array(
			__( 'You can ask us for a copy of the wishlists linked to your account, or to have them erased.', 'wpmozo-wishlist-lite-for-woocommerce' ),
		);
		if ( $guests ) {
			$rights[] = __( 'If you used a wishlist without logging in, we can\'t tell that it\'s yours, but you can remove its products yourself at any time.', 'wpmozo-wishlist-lite-for-woocommerce' );
		}

		$sections = array(
			'collect'   => array(
				'title'      => __( 'What we collect and store', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'paragraphs' => $collect,
			),
			'access'    => array(
				'title'      => __( 'Who on our team has access', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'paragraphs' => array(
					__( 'Administrators and shop managers can see how many wishlists each product is in, but not whose wishlists they are.', 'wpmozo-wishlist-lite-for-woocommerce' ),
				),
			),
			'share'     => array(
				'title'      => __( 'What we share with others', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'paragraphs' => array(
					__( 'We don\'t share your wishlists with anyone outside our team.', 'wpmozo-wishlist-lite-for-woocommerce' ),
				),
			),
			'retention' => array(
				'title'      => __( 'How long we keep it', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'paragraphs' => $retention,
			),
			'rights'    => array(
				'title'      => __( 'Your rights', 'wpmozo-wishlist-lite-for-woocommerce' ),
				'paragraphs' => $rights,
			),
		);

		/**
		 * Filters the sections of the suggested privacy policy text, so an extension
		 * can describe what it stores and shows as well.
		 *
		 * @since 2.1.0
		 * @param array $sections Keyed collect, access, share, retention, rights; each
		 *                        a 'title' and plain-text 'paragraphs', escaped on output.
		 */
		$sections = (array) apply_filters( 'wpmozo_wishlist_privacy_policy_sections', $sections );

		$html = '<div class="wp-suggested-text">';
		foreach ( $notes as $note ) {
			$html .= '<p class="privacy-policy-tutorial">' . esc_html( $note ) . '</p>';
		}
		foreach ( $sections as $section ) {
			if ( empty( $section['paragraphs'] ) ) {
				continue;
			}
			$html .= '<h2>' . esc_html( $section['title'] ) . '</h2>';
			foreach ( $section['paragraphs'] as $paragraph ) {
				$html .= '<p>' . esc_html( $paragraph ) . '</p>';
			}
		}

		return $html . '</div>';
	}

	/**
	 * delete_user, on a single site.
	 *
	 * On a network this hook only means the user is being removed from one site:
	 * the account lives on and can sign in there and use the wishlist again, so
	 * the rows stay. Deleting the account itself is wpmu_delete_user.
	 *
	 * @since    2.1.0
	 * @param    int    $user_id
	 */
	public function delete_user_wishlists( $user_id ) {
		if ( is_multisite() || 'on' !== wpmozo_wishlist()->get_single_option( 'delete_wishlists_with_user' ) ) {
			return;
		}

		$this->delete_rows( $user_id );
	}

	/**
	 * wpmu_delete_user: the account is leaving the whole network.
	 *
	 * Each of the user's sites has its own wishlist tables, if the plugin has run
	 * there, and its own setting. This fires before WordPress takes the user off
	 * those sites, so they are all still listed.
	 *
	 * @since    2.1.0
	 * @param    int    $user_id
	 */
	public function delete_network_user_wishlists( $user_id ) {
		global $wpdb;

		foreach ( get_blogs_of_user( $user_id ) as $site ) {
			switch_to_blog( $site->userblog_id );

			$table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- checking for the plugin's own table on this site.
			$has_tables = $table === $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) );

			if ( $has_tables && 'on' === wpmozo_wishlist()->get_single_option( 'delete_wishlists_with_user' ) ) {
				$this->delete_rows( $user_id );
			}

			restore_current_blog();
		}
	}

	/**
	 * Delete a user's wishlists and their products on the current site.
	 *
	 * @since    2.1.0
	 * @access   private
	 * @param    int    $user_id
	 * @return   array  Rows deleted, as 'wishlists' and 'products'.
	 */
	private function delete_rows( $user_id ) {
		$user_id = absint( $user_id );

		// Guest rows are all stored under user_id 0.
		if ( 0 === $user_id ) {
			return array( 'wishlists' => 0, 'products' => 0 );
		}

		global $wpdb;
		$wishlist_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'wishlist' ) );
		$products_table = wpmozo_wishlist()->get( 'plugins_table', array( 'table' => 'products' ) );

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
		$products = (int) $wpdb->query( $wpdb->prepare( 'DELETE FROM %i WHERE `user_id` = %d', $products_table, $user_id ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- custom plugin tables, queried directly by design; every value goes through prepare().
		$wishlists = (int) $wpdb->query( $wpdb->prepare( 'DELETE FROM %i WHERE `user_id` = %d', $wishlist_table, $user_id ) );

		return array(
			'wishlists' => $wishlists,
			'products'  => $products,
		);
	}
}
