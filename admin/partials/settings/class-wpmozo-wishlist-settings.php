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
     * Allowed HTML tags.
     *
     * @since    1.0.0
     * @access   protected
     * @var      array    $allowed_html_tags    The allowed HTML tags.
     */
    public $allowed_html_tags;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param    string    $plugin_option  		The plugin option name.
	 */
	public function __construct( $plugin_option ) {
		$this->plugin_option = $plugin_option;
        $this->allowed_html_tags = array(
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
                'title' => true,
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
                'min' => true,
                'max' => true,
                'step' => true,
                'disabled' => true,
                'readonly' => true
            ),
            'textarea' => array(
                'id' => true,
                'value' => true,
                'class' => true,
                'name' => true,
                'data-*' => true,
                'disabled' => true,
                'rows' => true,
                'cols' => true,
            ),
            'em'     => array(
                'class' => array(),
            ),
            'strong' => array(
                'class' => array(),
            ),
            'i' => array(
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
            'g' => array(),
            'path' => array(
                'd' => true,
                'fill' => true,
            )
        );
	}

	/**
	 * Render one settings tab from its declarative field definitions.
	 *
	 * Each tab file returns an array of field arrays, every one carrying its own
	 * 'type'. Walking them here reproduces exactly what the old inline templates
	 * echoed, while keeping the field list — and its defaults — readable as data.
	 *
	 * The wpmozo_wishlist_settings_fields filter is the extension seam: Pro inserts
	 * its premium fields into a section's list here, and because saveable_defaults()
	 * reads the same filtered list, those fields save with no extra hook.
	 *
	 * @since     1.3.0
	 * @param     string    $file    Field-definition file within this directory.
	 * @return    string    Rendered, kses-filtered HTML for the tab.
	 */
	public function render_group( $file ) {
		// A section can be virtual — no core file, its fields supplied entirely by
		// the filter (Pro's own-store License tab is built this way).
		$path    = __DIR__ . '/' . $file;
		$fields  = file_exists( $path ) ? include $path : array();
		$section = basename( $file, '.php' );
		$fields  = apply_filters( 'wpmozo_wishlist_settings_fields', is_array( $fields ) ? $fields : array(), $section );
		$html    = '';
		foreach ( $fields as $atts ) {
			$html .= wp_kses( $this->render( $atts['type'], $atts ), $this->allowed_html_tags );
		}
		return $html;
	}

	/**
	 * Declared default for every option the settings screen can save.
	 *
	 * Read from the same files the screen renders, through the same
	 * wpmozo_wishlist_settings_fields filter, so a field's default and the value
	 * its input is seeded with can never drift apart. dont_save fields (shortcodes)
	 * are skipped since they are never persisted.
	 *
	 * @since     1.3.0
	 * @return    array    option name => default value.
	 */
	public function saveable_defaults() {
		$defaults = array();
		foreach ( array( 'setting-options.php', 'style-options.php' ) as $file ) {
			$fields = include __DIR__ . '/' . $file;
			$fields = apply_filters( 'wpmozo_wishlist_settings_fields', is_array( $fields ) ? $fields : array(), basename( $file, '.php' ) );
			$this->collect_defaults( $fields, $defaults );
		}
		return $defaults;
	}

	/**
	 * Flatten a field tree into option name => default, recursing into fieldsets.
	 *
	 * @since     1.3.0
	 * @param     array    $fields
	 * @param     array    $defaults    Collected by reference.
	 * @return    void
	 */
	private function collect_defaults( $fields, &$defaults ) {
		foreach ( $fields as $field ) {
			if ( isset( $field['fields'] ) && is_array( $field['fields'] ) ) {
				$this->collect_defaults( $field['fields'], $defaults );
				continue;
			}
			if ( ! isset( $field['name'] ) || ! array_key_exists( 'default', $field ) || ! empty( $field['dont_save'] ) ) {
				continue;
			}
			$defaults[ $field['name'] ] = $field['default'];
		}
	}

	/**
	 * Dispatch a field to its renderer.
	 *
	 * Resolved by method name rather than a switch so Pro can add premium field
	 * types (its own render_* methods) by subclassing, without touching this
	 * dispatcher. A couple of type strings don't map one-to-one to their method.
	 *
	 * @since     1.3.0
	 * @param     string    $type
	 * @param     array     $atts
	 * @return    string
	 */
	public function render( $type, $atts ) {
		$aliases = array(
			'fontsizeslider' => 'render_fontsizefield',
			'radiobuttons'   => 'render_radio_buttons',
		);
		$method = isset( $aliases[ $type ] ) ? $aliases[ $type ] : 'render_' . $type;

		if ( method_exists( $this, $method ) ) {
			return $this->$method( $atts );
		}

		return esc_html__( 'Please define a field type.', 'wpmozo-wishlist-lite-for-woocommerce' );
	}

	/**
	 * Common field pieces every renderer builds the same way: the dependency
	 * data-attributes, the save marker class, and the flattened extra attrs.
	 *
	 * Renderers destructure what they need into the same local names their
	 * sprintf() already uses, so the markup templates stay untouched.
	 *
	 * @since     1.3.0
	 * @param     array    $atts
	 * @return    array
	 */
	protected function field_attrs( $atts ) {
		$attrs = isset( $atts['attrs'] ) ? $atts['attrs'] : '';

		if ( is_array( $attrs ) ) {
			array_walk( $attrs, function( &$value, $key ) {
				$value = $key . '="'. $value .'"';
			});
			$attrs = implode( ' ', $attrs );
		}

		return array(
			'dependency'       => isset( $atts['dependency'] ) && $atts['dependency'] ? ' data-dependency="yes"'                                        : '',
			'depend'           => isset( $atts['depends_on'] )                        ? ' data-depends_on="' . $atts['depends_on'] . '"'                 : '',
			'depends_on_value' => isset( $atts['depends_on_value'] )                  ? ' data-depends_on_value="' . $atts['depends_on_value'] . '"'     : '',
			'save_class'       => isset( $atts['dont_save'] ) && $atts['dont_save']   ? ''                                                               : ' wpmozo_panel_value',
			'attrs'            => $attrs,
		);
	}

	private function render_textfield( $atts ) {
		$label              = $atts['label'];
        $name 	            = $atts['name'];
        $default	        = $atts['default'];
        $info 	            = $atts['info'];
        [ 'dependency' => $dependency, 'depend' => $depend, 'depends_on_value' => $depends_on_value, 'save_class' => $save_class, 'attrs' => $attrs ] = $this->field_attrs( $atts );
        $label_field = '';
        $value = $default;

        $plugin_option = get_option( $this->plugin_option );
        if ( isset( $plugin_option ) && isset( $plugin_option[ $name ] ) ) {
    	    $value = $plugin_option[ $name ];
        }

        if ( $label ) {
            $label_field = sprintf(
                '<div class="wpmozo_panel_label_control">
                    <label for="%1$s">%2$s</label>
                </div>',
                $name,
                $label
            );
        }

        return sprintf(
            '<div class="wpmozo_panel_field" %1$s %2$s %9$s>
                %3$s
                <div class="wpmozo_panel_field_control">
                    <input type="text" id="%4$s" class="wpmozo_panel_textfield%5$s" name="%4$s" value="%6$s" %7$s />
                </div>
                <span class="wpmozo_panel_settings_info">%8$s</span>
            </div>',
            $dependency,
            $depend,
            $label_field,
            $name,
            $save_class,
            $value,
            $attrs,
            $info,
            $depends_on_value
        );
	}

	private function render_fontsizefield( $atts ) {
		$label   = $atts['label'];
		$name    = $atts['name'];
		$default = $atts['default'];
		$info    = $atts['info'];
		[ 'dependency' => $dependency, 'depend' => $depend, 'depends_on_value' => $depends_on_value, 'save_class' => $save_class ] = $this->field_attrs( $atts );
		$label_field = '';
		$value = $default;

		$plugin_option = get_option( $this->plugin_option );
		if ( isset( $plugin_option ) && isset( $plugin_option[ $name ] ) ) {
			$value = $plugin_option[ $name ];
		}

		preg_match( '/^([0-9\.]+)([a-z%]*)$/i', $value, $matches );
		$numeric_value = isset( $matches[1] ) ? $matches[1] : intval( $value );
		$unit_value    = isset( $matches[2] ) && $matches[2] !== '' ? $matches[2] : 'px';

		if ( $label ) {
			$label_field = sprintf(
				'<div class="wpmozo_panel_label_control">
					<label for="%1$s">%2$s</label>
				</div>',
				$name,
				$label
			);
		}

		$options     = array( 'px', 'pt', 'pc', 'em', 'rem', 'vh', 'vw', '%' );
		$option_html = '';
		foreach ( $options as $option ) {
			$option_html .= '<option value="' . esc_attr( $option ) . '" ' . selected( $unit_value, esc_attr( $option ), false ) . '>' . esc_html( $option ) . '</option>';
		}

		return sprintf(
			'<div class="wpmozo_panel_field" %1$s %2$s %9$s>
				%3$s
				<div class="wpmozo_panel_field_control">
					<div class="wpmozo_panel_font_range_slider">
						<input type="range" min="0" max="100" step="1" value="%6$s" class="wpmozo_range_slider" />
						<div class="wpmozo_font_size_input_group">
							<input type="number" min="0" max="100" step="1" value="%6$s" class="wpmozo_range_slider_value" />
							<select class="wpmozo_font_size_unit">%10$s</select>
						</div>
					</div>
					<input type="hidden" id="%4$s" class="%5$s" name="%4$s" value="%7$s" />
				</div>
				<span class="wpmozo_panel_settings_info">%8$s</span>
			</div>',
			$dependency,
			$depend,
			$label_field,
			$name,
			$save_class,
			$numeric_value,
			$value,
			$info,
			$depends_on_value,
			$option_html
		);
	}

    private function render_shortcode( $atts ) {
        $label              = $atts['label'];
        $name               = $atts['name'];
        $default            = $atts['default'];
        $info               = $atts['info'];
        [ 'dependency' => $dependency, 'depend' => $depend, 'depends_on_value' => $depends_on_value, 'save_class' => $save_class, 'attrs' => $attrs ] = $this->field_attrs( $atts );
        $label_field = '';
        $value = $default;

        if ( $label ) {
            $label_field = sprintf(
                '<div class="wpmozo_panel_label_control">
                    <label for="%1$s">%2$s</label>
                </div>',
                $name,
                $label
            );
        }

        ob_start();
        include WPMOZO_WISHLIST_PATH . 'admin/assets/images/copy.svg';
        include WPMOZO_WISHLIST_PATH . 'admin/assets/images/check.svg';
        $copy_svg = ob_get_contents();
        ob_end_clean();
        $copy = '<span class="wpmozo_copy_shortcode" title="'. esc_html__( 'Copy Shortcode', 'wpmozo-wishlist-lite-for-woocommerce' ) .'">'. $copy_svg .'</span>';

        return sprintf(
            '<div class="wpmozo_panel_field" %1$s %2$s %9$s>
                %3$s
                <div class="wpmozo_panel_field_control">
                    <input type="text" id="%4$s" class="wpmozo_panel_textfield%5$s" name="%4$s" value="%6$s" %7$s readonly />
                    %10$s
                </div>
                <span class="wpmozo_panel_settings_info">%8$s</span>
            </div>',
            $dependency,
            $depend,
            $label_field,
            $name,
            $save_class,
            $value,
            $attrs,
            $info,
            $depends_on_value,
            $copy
        );
    }

    private function render_textarea( $atts ) {
        $label              = $atts['label'];
        $name               = $atts['name'];
        $default            = $atts['default'];
        $info               = $atts['info'];
        [ 'dependency' => $dependency, 'depend' => $depend, 'depends_on_value' => $depends_on_value, 'save_class' => $save_class, 'attrs' => $attrs ] = $this->field_attrs( $atts );
        $label_field = '';
        $value = $default;

        $plugin_option = get_option( $this->plugin_option );
        if ( isset( $plugin_option ) && isset( $plugin_option[ $name ] ) ) {
            $value = $plugin_option[ $name ];
        }

        if ( $label ) {
            $label_field = sprintf(
                '<div class="wpmozo_panel_label_control">
                    <label for="%1$s">%2$s</label>
                </div>',
                $name,
                $label
            );
        }

        return sprintf(
            '<div class="wpmozo_panel_field" %1$s %2$s %9$s>
                %3$s
                <div class="wpmozo_panel_field_control">
                    <textarea id="%4$s" class="wpmozo_panel_textarea%5$s" name="%4$s" %7$s>%6$s</textarea>
                </div>
                <span class="wpmozo_panel_settings_info">%8$s</span>
            </div>',
            $dependency,
            $depend,
            $label_field,
            $name,
            $save_class,
            $value,
            $attrs,
            $info,
            $depends_on_value
        );
    }

	private function render_dropdown( $atts ) {
		$label  	        = $atts['label'];
        $name 		        = $atts['name'];
        $default            = $atts['default'];
        $info 		        = $atts['info'];
        $options            = $atts['options'];
        [ 'dependency' => $dependency, 'depend' => $depend, 'depends_on_value' => $depends_on_value, 'save_class' => $save_class, 'attrs' => $attrs ] = $this->field_attrs( $atts );
        $label_field = '';
        $value = $default;

        $plugin_option = get_option( $this->plugin_option );
        if ( isset( $plugin_option ) && isset( $plugin_option[ $name ] ) ) {
    	    $value = $plugin_option[ $name ];
        }

        if ( is_array( $options ) && ! empty( $options ) ) {
	        $list = '';
	        foreach( $options as $key => $option ) {
	            $selected   = ( $key == $value ) ? 'selected' : '';
                $list      .= sprintf(
                    '<option value="%1$s" %2$s>%3$s</option>',
                    $key,
                    $selected,
                    $option
                );
	        }

            if ( $label ) {
                $label_field = sprintf(
                    '<div class="wpmozo_panel_label_control">
                        <label for="%1$s">%2$s</label>
                    </div>',
                    $name,
                    $label
                );
            }

            return sprintf(
                '<div class="wpmozo_panel_field" %1$s %2$s %9$s>
                    %3$s
                        <div class="wpmozo_panel_field_control">
                            <div class="wpmozo_panel_select">
                                <select id="%4$s" class="wpmozo_panel_dropdown%5$s" name="%4$s" %6$s>
                                    %7$s
                                </select>
                            </div>
                        </div>
                        <span class="wpmozo_panel_settings_info">%8$s</span>
                </div>',
                $dependency,
                $depend,
                $label_field,
                $name,
                $save_class,
                $attrs,
                $list,
                $info,
                $depends_on_value
            );
        } else {
        	return '';
        }
	}

	private function render_toggle( $atts ) {
		$label  	 = $atts['label'];
        $name 		 = $atts['name'];
        $default	 = $atts['default'];
        $info 		 = $atts['info'];
        [ 'dependency' => $dependency, 'depend' => $depends_on, 'save_class' => $save_class, 'attrs' => $attrs ] = $this->field_attrs( $atts );
        $dependent   = isset( $atts['dependent'] ) ? ' data-dependent="' . $atts['dependent'] . '"' : '';
        $label_field = '';

        $value = $default;

        $plugin_option = get_option( $this->plugin_option );
        if ( isset( $plugin_option ) && isset( $plugin_option[ $name ] ) ) {
    	    $value = $plugin_option[ $name ];
        }

        if ( $label ) {
            $label_field = sprintf(
                '<div class="wpmozo_panel_label_control">
                    <label for="%1$s">%2$s</label>
                </div>',
                $name,
                $label
            );
        }

        $checked	= 'on' === $value ? ' checked="checked"' : '';

        return sprintf(
            '<div class="wpmozo_panel_field"  %1$s %2$s %3$s>
                %4$s
                <div class="wpmozo_panel_field_control">
                    <input type="checkbox" id="%5$s" class="wpmozo_panel_toggle%6$s" value="%7$s" name="%5$s" %8$s %9$s />
                    <span class="wpmozo_panel_toggle_slider"></span>
                </div>
                <span class="wpmozo_panel_settings_info">%10$s</span>
            </div>',
            $dependency,
            $dependent,
            $depends_on,
            $label_field,
            $name,
            $save_class,
            $value,
            $checked,
            $attrs,
            $info
        );
	}

	private function render_colorpicker( $atts ) {
		$label              = $atts['label'];
        $name 	            = $atts['name'];
        $value	            = $atts['default'];
        $info 	            = $atts['info'];
        [ 'dependency' => $dependency, 'depend' => $depend, 'depends_on_value' => $depends_on_value, 'save_class' => $save_class, 'attrs' => $attrs ] = $this->field_attrs( $atts );
        $label_field = '';
        $plugin_option = get_option( $this->plugin_option );
        if ( isset( $plugin_option ) && isset( $plugin_option[ $name ] ) ) {
    	    $value = $plugin_option[ $name ];
        }

        if ( $label ) {
            $label_field = sprintf(
                '<div class="wpmozo_panel_label_control">
                    <label for="%1$s">%2$s</label>
                </div>',
                $name,
                $label
            );
        }

        return sprintf(
            '<div class="wpmozo_panel_field" %1$s %2$s %9$s>
                %3$s
                <div class="wpmozo_panel_field_control">
                    <input type="text" id="%4$s" class="wpmozo_panel_colorpicker%5$s" name="%4$s" value="%6$s" %7$s />
                </div>
                <span class="wpmozo_panel_settings_info">%8$s</span>
            </div>',
            $dependency,
            $depend,
            $label_field,
            $name,
            $save_class,
            $value,
            $attrs,
            $info,
            $depends_on_value
        );
	}

	private function render_fieldset( $atts ) {
        $label              = $atts['label'];
		$name               = $atts['name'];
		$fields 	        = $atts['fields'];
		$cols   	        = $atts['cols'];
        $dependency         = isset( $atts['dependency'] ) && $atts['dependency']  ? ' data-dependency="yes"'                          : '';
        $depend             = isset( $atts['depends_on'] )                         ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $depends_on_value   = isset( $atts['depends_on_value'] )                   ? ' data-depends_on_value="' . $atts['depends_on_value'] . '"'  : '';
        $cols_class         = isset( $atts['cols'] )	                            ? ' wpmozo_panel_fields_cols_' . $cols                     : '';
        $label_field        = '';

        if ( is_array( $fields ) && ! empty( $fields ) ) {
        	$fieldset_fields = '';
        	foreach ( $fields as $index => $field ) {
        		$type = $field['type'];
        		$fieldset_fields .= $this->render( $type, $field );
                if ( $atts['cols'] && 0 !== intval( $atts['cols'] ) ) {
                    if ( 0 === ( $index + 1 ) % $cols && ( $index + 1 ) !== count( $fields ) ) {
                       $fieldset_fields .= '<p class="wpmozo_panel_clearfix"></p>';
                    }
                }
            }

            if ( $label ) {
                $label_field = sprintf(
                    '<div class="wpmozo_panel_label_control">
                        <label for="%1$s">%2$s</label>
                    </div>',
                    $name,
                    $label
                );
            }

            return sprintf(
                '<div id="%1$s" class="wpmozo_panel_field" %2$s %3$s %7$s>
                    %4$s
                    <div class="wpmozo_panel_field_control">
                        <div class="wpmozo_panel_fieldset%5$s">
                            %6$s
                        </div>
                    </div>
                </div>',
                $name,
                $dependency,
                $depend,
                $label_field,
                $cols_class,
                $fieldset_fields,
                $depends_on_value
            );
        }
	}

    private function render_button( $atts ) {
        $label       = $atts['label'];
        $name        = $atts['name'];
        $dependency  = isset( $atts['dependency'] ) && $atts['dependency']  ? ' data-dependency="yes"'                          : '';
        $depend      = isset( $atts['depends_on'] )                         ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $attrs       = isset( $atts['attrs'] )                              ? $atts['attrs']                                    : '';

        if ( is_array( $attrs ) ) {
            array_walk( $attrs, function( &$value, $key ) {
                $value = $key . '="'. $value .'"';
            });
            $attrs = implode( ' ', $attrs );
        }

        return sprintf(
            '<div class="wpmozo_panel_field" %1$s %2$s>
                <div class="wpmozo_panel_field_control">
                    <a href="#" id="%3$s" class="wpmozo_panel_button" name="%3$s" %4$s>%5$s</a>
                </div>
            </div>',
            $dependency,
            $depend,
            $name,
            $attrs,
            $label
        );
    }

    private function render_buttonset( $atts ) {
        $name        = $atts['name'];
        $fields      = $atts['fields'];
        $cols        = $atts['cols'];
        $dependency  = isset( $atts['dependency'] ) && $atts['dependency']   ? ' data-dependency="yes"'                          : '';
        $depend      = isset( $atts['depends_on'] )                          ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $cols_class  = isset( $atts['cols'] )                                ? ' wpmozo_panel_fields_cols_' . $cols                     : '';

        if ( is_array( $fields ) && ! empty( $fields ) ) {
            $button_fields = '';
            foreach ( $fields as $index => $field ) {
                $type = $field['type'];
                $button_fields .= $this->render( $type, $field );
                if ( $atts['cols'] && 0 !== intval( $atts['cols'] ) ) {
                    if ( 0 === ( $index + 1 ) % $cols && ( $index + 1 ) !== count( $fields ) ) {
                        $button_fields .= '<p class="wpmozo_panel_clearfix"></p>';
                    }
                }
            }

            return sprintf(
                '<div id="%1$s" class="wpmozo_panel_field" %2$s %3$s>
                    <div class="wpmozo_panel_field_control">
                        <div class="wpmozo_panel_buttonset%4$s">
                            %5$s
                        </div>
                    </div>
                    <span class="wpmozo_panel_settings_info">%6$s</span>
                </div>',
                $name,
                $dependency,
                $depend,
                $cols_class,
                $button_fields,
                $info
            );
        }
    }
}
