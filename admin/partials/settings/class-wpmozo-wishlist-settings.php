<?php
/**
 * The common settings of the plugin.
 *
 * Defines the settings od the plugin.
 *
 * @since      1.0.0
 * @author     Elicus <hello@elicus.com>
 */

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

class WPMOZO_Wishlist_Settings {

	/**
	 * Plugin option name.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_option    The plugin option name where all the settings are stored.
	 */
	protected $plugin_option;

	/**
	 * The core sub-tabs of the WooCommerce settings tab and the field file each
	 * one draws from. General, Buttons and Texts share setting-options.php, split
	 * by the 'section' key on its top-level fields.
	 *
	 * @since    2.0.1
	 * @access   private
	 * @var      array
	 */
	private $section_files = array(
		'general' => 'setting-options.php',
		'buttons' => 'setting-options.php',
		'texts'   => 'setting-options.php',
		'styles'  => 'style-options.php',
	);

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string    $plugin_option  		The plugin option name.
	 */
	public function __construct( $plugin_option ) {
		$this->plugin_option = $plugin_option;
	}

	/**
	 * A field-definition file's fields, after the wpmozo_wishlist_settings_fields
	 * filter.
	 *
	 * The filter is the extension seam: Pro inserts its premium fields into a
	 * file's list here, and because saveable_defaults() reads the same filtered
	 * list, those fields save with no extra hook. It still receives the file name
	 * ('setting-options', 'style-options'), not the sub-tab.
	 *
	 * @since     2.0.1
	 * @param     string    $file    Field-definition file within this directory.
	 * @return    array
	 */
	private function group_fields( $file ) {
		// A group can be virtual — no core file, its fields supplied entirely by
		// the filter (Pro's own-store License sub-tab is built this way).
		$path   = __DIR__ . '/' . $file;
		$fields = file_exists( $path ) ? include $path : array();
		return apply_filters( 'wpmozo_wishlist_settings_fields', is_array( $fields ) ? $fields : array(), basename( $file, '.php' ) );
	}

	/**
	 * The top-level fields shown on one sub-tab.
	 *
	 * A field with no 'section' of its own — Pro's premium fields, which the
	 * filter slots in after the core field they follow — joins the sub-tab of the
	 * field before it. A sub-tab the core doesn't define is filled by the filter
	 * alone, under its own name.
	 *
	 * @since     2.0.1
	 * @param     string    $section    Sub-tab key.
	 * @return    array
	 */
	public function section_fields( $section ) {
		if ( ! isset( $this->section_files[ $section ] ) ) {
			return $this->group_fields( $section . '.php' );
		}

		$file    = $this->section_files[ $section ];
		$current = array_search( $file, $this->section_files, true );
		$fields  = array();
		foreach ( $this->group_fields( $file ) as $field ) {
			if ( isset( $field['section'] ) ) {
				$current = $field['section'];
			}
			if ( $current === $section ) {
				$fields[] = $field;
			}
		}
		return $fields;
	}

	/**
	 * The fields on one sub-tab that the settings form saves, by option name.
	 *
	 * @since     2.0.1
	 * @param     string    $section    Sub-tab key.
	 * @return    array     option name => field definition.
	 */
	public function saveable_fields( $section ) {
		return $this->flatten( $this->section_fields( $section ) );
	}

	/**
	 * Declared default for every option the settings screen can save.
	 *
	 * Read from the same files the screen renders, through the same filter, so a
	 * field's default and the value its input is seeded with can never drift
	 * apart. dont_save fields (shortcodes) are skipped since they are never
	 * persisted.
	 *
	 * @since     1.3.0
	 * @return    array    option name => default value.
	 */
	public function saveable_defaults() {
		$fields = array_merge( $this->group_fields( 'setting-options.php' ), $this->group_fields( 'style-options.php' ) );
		return wp_list_pluck( $this->flatten( $fields ), 'default' );
	}

	/**
	 * Flatten a field tree into option name => field, recursing into fieldsets.
	 *
	 * @since     2.0.1
	 * @param     array    $fields
	 * @param     bool     $all       Include fields that are never saved, too.
	 * @return    array
	 */
	private function flatten( $fields, $all = false ) {
		$flat = array();
		foreach ( $fields as $field ) {
			if ( isset( $field['fields'] ) && is_array( $field['fields'] ) ) {
				$flat += $this->flatten( $field['fields'], $all );
				continue;
			}
			if ( ! isset( $field['name'] ) ) {
				continue;
			}
			if ( ! $all && ( ! array_key_exists( 'default', $field ) || ! empty( $field['dont_save'] ) ) ) {
				continue;
			}
			$flat[ $field['name'] ] = $field;
		}
		return $flat;
	}

	/**
	 * Settle dependencies on a field that lives on another sub-tab.
	 *
	 * admin.js shows and hides dependent fields from the controlling input, but
	 * only the current sub-tab is on the page. When none of a field's controls
	 * are here (the price drop badge styles, say, follow the General toggle), its
	 * visibility is decided now from the saved value, the same test admin.js runs.
	 *
	 * @since     2.0.1
	 * @param     array    $fields
	 * @param     array    $names    Names of the fields on this sub-tab.
	 * @param     array    $saved    Saved options over their defaults.
	 * @return    array
	 */
	private function settle_outside_dependencies( $fields, $names, $saved ) {
		foreach ( $fields as $index => $field ) {
			if ( ! empty( $field['dependency'] ) && isset( $field['depends_on'] ) ) {
				$controls = array_map( 'trim', explode( ',', $field['depends_on'] ) );

				if ( ! array_intersect( $controls, $names ) ) {
					// No depends_on_value means "shown while the toggle is on".
					$wanted = isset( $field['depends_on_value'] ) ? explode( ',', (string) $field['depends_on_value'] ) : array( 'on' );
					$shown  = false;
					foreach ( $controls as $control ) {
						if ( isset( $saved[ $control ] ) && in_array( (string) $saved[ $control ], $wanted, true ) ) {
							$shown = true;
						}
					}
					unset( $field['dependency'], $field['depends_on'], $field['depends_on_value'] );
					$field['hidden'] = ! $shown;
				}
			}

			if ( isset( $field['fields'] ) && is_array( $field['fields'] ) ) {
				$field['fields'] = $this->settle_outside_dependencies( $field['fields'], $names, $saved );
			}
			$fields[ $index ] = $field;
		}
		return $fields;
	}


	/**
	 * One sub-tab as WooCommerce settings fields, for WC_Admin_Settings::output_fields().
	 *
	 * Toggles, dropdowns, text and number fields become WooCommerce's own
	 * checkbox, select, text and number fields. Fieldsets become headed sections,
	 * and the few controls WooCommerce has no type for (a shortcode to copy, a
	 * colour with transparency, a size with its unit) are drawn by this class
	 * through WooCommerce's woocommerce_admin_field_{type} action.
	 *
	 * @since     2.0.1
	 * @param     string    $section    Sub-tab key.
	 * @return    array
	 */
	public function wc_fields( $section ) {
		$fields = $this->section_fields( $section );
		$names  = array_keys( $this->flatten( $fields, true ) );
		$saved  = get_option( $this->plugin_option, array() );
		$saved  = array_merge( $this->saveable_defaults(), is_array( $saved ) ? $saved : array() );
		$fields = $this->settle_outside_dependencies( $fields, $names, $saved );

		$wc   = array();
		$open = false;
		foreach ( $fields as $field ) {
			if ( 'fieldset' === $field['type'] ) {
				if ( $open ) {
					$wc[] = array( 'type' => 'wpmozo_section_end' );
					$open = false;
				}
				$wc[] = array(
					'type'   => 'wpmozo_section',
					'id'     => $field['name'],
					'title'  => $field['label'],
					'wpmozo' => $field,
				);
				foreach ( $field['fields'] as $child ) {
					$wc[] = $this->wc_field( $child, $saved );
				}
				$wc[] = array( 'type' => 'wpmozo_section_end' );
				continue;
			}

			// Fields outside a fieldset share an untitled section.
			if ( ! $open ) {
				$wc[] = array( 'type' => 'wpmozo_section', 'id' => '', 'title' => '', 'wpmozo' => array() );
				$open = true;
			}
			$wc[] = $this->wc_field( $field, $saved );
		}
		if ( $open ) {
			$wc[] = array( 'type' => 'wpmozo_section_end' );
		}
		return $wc;
	}

	/**
	 * One field definition as a WooCommerce settings field. The definition rides
	 * along under 'wpmozo' for the renderers this class adds.
	 *
	 * @since     2.0.1
	 * @param     array    $field
	 * @param     array    $saved    Saved options over their defaults.
	 * @return    array
	 */
	protected function wc_field( $field, $saved ) {
		$name  = $field['name'];
		$value = isset( $saved[ $name ] ) ? $saved[ $name ] : ( isset( $field['default'] ) ? $field['default'] : '' );
		$attrs = isset( $field['attrs'] ) && is_array( $field['attrs'] ) ? $field['attrs'] : array();

		$wc = array(
			'id'                => $name,
			'title'             => isset( $field['label'] ) ? $field['label'] : '',
			'desc'              => isset( $field['info'] ) ? $field['info'] : '',
			'value'             => $value,
			'default'           => isset( $field['default'] ) ? $field['default'] : '',
			// Its toggle is on another sub-tab and is off; see settle_outside_dependencies().
			'row_class'         => ! empty( $field['hidden'] ) ? 'wpmozo-hidden' : '',
			'custom_attributes' => array_merge( $attrs, $this->dependency_attributes( $field ) ),
			'wpmozo'            => $field,
		);

		switch ( $field['type'] ) {
			case 'toggle':
				$wc['type']  = 'checkbox';
				$wc['value'] = 'on' === $value ? 'yes' : 'no';
				break;
			case 'dropdown':
				$wc['type']    = 'select';
				$wc['options'] = $field['options'];
				break;
			case 'textfield':
				$wc['type'] = 'text';
				break;
			case 'textarea':
				$wc['type'] = 'textarea';
				$wc['css']  = 'min-height: 80px;';
				break;
			case 'numberfield':
				$wc['type'] = 'number';
				foreach ( array( 'min', 'max', 'step' ) as $limit ) {
					if ( isset( $field[ $limit ] ) ) {
						$wc['custom_attributes'][ $limit ] = $field[ $limit ];
					}
				}
				break;
			default:
				$wc['type'] = 'wpmozo_' . $field['type'];
		}
		return $wc;
	}

	/**
	 * The data attributes admin.js reads to show a field only while its control
	 * holds one of the listed values. A toggle counts as 'on' or 'off', and a
	 * field that names no value follows its toggle being on.
	 *
	 * @since     2.0.1
	 * @param     array    $field
	 * @return    array
	 */
	protected function dependency_attributes( $field ) {
		if ( empty( $field['dependency'] ) || empty( $field['depends_on'] ) ) {
			return array();
		}
		return array(
			'data-wpmozo-depends-on'    => $field['depends_on'],
			'data-wpmozo-depends-value' => isset( $field['depends_on_value'] ) ? $field['depends_on_value'] : 'on',
		);
	}

	/**
	 * Field types this class draws itself, without the wpmozo_ prefix. Each is
	 * drawn by render_wc_{type}(); Pro adds its own.
	 *
	 * @since     2.0.1
	 * @return    array
	 */
	protected function custom_field_types() {
		return array( 'section', 'section_end', 'shortcode', 'colorpicker', 'fontsizeslider' );
	}

	/**
	 * Hook the custom types onto WooCommerce's field output.
	 *
	 * @since     2.0.1
	 */
	public function register_field_types() {
		foreach ( $this->custom_field_types() as $type ) {
			if ( ! has_action( 'woocommerce_admin_field_wpmozo_' . $type ) ) {
				add_action( 'woocommerce_admin_field_wpmozo_' . $type, array( $this, 'render_wc_' . $type ) );
			}
		}
	}

	/**
	 * A settings row in WooCommerce's markup around a control the caller built
	 * and escaped.
	 *
	 * @since     2.0.1
	 * @param     array     $value      The field as output_fields() passes it.
	 * @param     string    $control
	 * @param     string    $label_for  Element the row title labels; '' for a group.
	 */
	protected function wc_row( $value, $control, $label_for = null ) {
		$label_for = null === $label_for ? $value['id'] : $label_for;
		$field     = $value['wpmozo'];
		$depends   = '';
		foreach ( $this->dependency_attributes( $field ) as $attribute => $attribute_value ) {
			$depends .= ' ' . $attribute . '="' . esc_attr( $attribute_value ) . '"';
		}
		?>
		<tr class="<?php echo esc_attr( $value['row_class'] ); ?>"<?php echo $depends; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?>>
			<th scope="row" class="titledesc">
				<?php if ( '' !== $label_for ) { ?>
					<label for="<?php echo esc_attr( $label_for ); ?>"><?php echo esc_html( $value['title'] ); ?></label>
				<?php } else { ?>
					<?php echo esc_html( $value['title'] ); ?>
				<?php } ?>
			</th>
			<td class="forminp forminp-<?php echo esc_attr( sanitize_title( $value['type'] ) ); ?>">
				<?php echo $control; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built and escaped by the caller. ?>
				<?php if ( '' !== $value['desc'] ) { ?>
					<p class="description"><?php echo wp_kses_post( $value['desc'] ); ?></p>
				<?php } ?>
			</td>
		</tr>
		<?php
	}

	/**
	 * Opens a section: WooCommerce's heading and form table, inside a wrapper so a
	 * whole fieldset can be shown or hidden with its toggle.
	 *
	 * @since     2.0.1
	 * @param     array    $value
	 */
	public function render_wc_section( $value ) {
		$field   = $value['wpmozo'];
		$depends = '';
		foreach ( $this->dependency_attributes( $field ) as $attribute => $attribute_value ) {
			$depends .= ' ' . $attribute . '="' . esc_attr( $attribute_value ) . '"';
		}
		printf(
			'<div class="wpmozo-settings-section"%1$s%2$s%3$s>',
			'' !== $value['id'] ? ' id="' . esc_attr( $value['id'] ) . '"' : '',
			! empty( $field['hidden'] ) ? ' hidden' : '',
			$depends // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
		);
		if ( '' !== $value['title'] ) {
			echo '<h2>' . esc_html( $value['title'] ) . '</h2>';
		}
		echo '<table class="form-table">';
	}

	/**
	 * @since     2.0.1
	 */
	public function render_wc_section_end() {
		echo '</table></div>';
	}

	/**
	 * A shortcode to paste elsewhere: read-only, with a Copy button. Never saved,
	 * so the input has no name.
	 *
	 * @since     2.0.1
	 * @param     array    $value
	 */
	public function render_wc_shortcode( $value ) {
		$this->wc_row(
			$value,
			sprintf(
				'<input type="text" id="%1$s" class="code wpmozo-shortcode" value="%2$s" size="%3$d" readonly /> <button type="button" class="button wpmozo-copy-shortcode" data-copied="%4$s">%5$s</button>',
				esc_attr( $value['id'] ),
				esc_attr( $value['value'] ),
				strlen( $value['value'] ) + 2,
				esc_attr__( 'Copied', 'wpmozo-wishlist-lite-for-woocommerce' ),
				esc_html__( 'Copy', 'wpmozo-wishlist-lite-for-woocommerce' )
			)
		);
	}

	/**
	 * WordPress's colour picker, with the alpha slider wherever the field asks
	 * for data-alpha-enabled.
	 *
	 * @since     2.0.1
	 * @param     array    $value
	 */
	public function render_wc_colorpicker( $value ) {
		$attributes = '';
		$attrs      = isset( $value['wpmozo']['attrs'] ) && is_array( $value['wpmozo']['attrs'] ) ? $value['wpmozo']['attrs'] : array();
		foreach ( $attrs as $attribute => $attribute_value ) {
			$attributes .= ' ' . esc_attr( $attribute ) . '="' . esc_attr( $attribute_value ) . '"';
		}
		$this->wc_row(
			$value,
			sprintf(
				'<input type="text" id="%1$s" name="%1$s" class="wpmozo-color-picker" value="%2$s"%3$s />',
				esc_attr( $value['id'] ),
				esc_attr( $value['value'] ),
				$attributes
			)
		);
	}

	/**
	 * A size and its unit. They post separately and the save joins them, so the
	 * stored value is what it always was: '16px', '1.2em'.
	 *
	 * @since     2.0.1
	 * @param     array    $value
	 */
	public function render_wc_fontsizeslider( $value ) {
		preg_match( '/^([0-9.]+)([a-z%]*)$/i', (string) $value['value'], $matches );
		$number = isset( $matches[1] ) ? $matches[1] : '';
		$unit   = ! empty( $matches[2] ) ? $matches[2] : 'px';

		$units = '';
		foreach ( self::font_size_units() as $option ) {
			$units .= sprintf( '<option value="%1$s"%2$s>%1$s</option>', esc_attr( $option ), selected( $unit, $option, false ) );
		}

		$this->wc_row(
			$value,
			sprintf(
				'<input type="number" id="%1$s" name="%1$s" class="wpmozo-font-size" value="%2$s" min="0" step="any" /> <select name="%1$s_unit" class="wpmozo-font-size-unit" aria-label="%3$s">%4$s</select>',
				esc_attr( $value['id'] ),
				esc_attr( $number ),
				esc_attr__( 'Unit', 'wpmozo-wishlist-lite-for-woocommerce' ),
				$units
			)
		);
	}

	/**
	 * Units a font-size field offers.
	 *
	 * @since     2.0.1
	 * @return    array
	 */
	public static function font_size_units() {
		return array( 'px', 'pt', 'pc', 'em', 'rem', 'vh', 'vw', '%' );
	}

}
