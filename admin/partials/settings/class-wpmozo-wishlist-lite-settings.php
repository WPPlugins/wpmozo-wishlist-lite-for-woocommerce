<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * The common settings of the plugin.
 *
 * Defines the settings of the plugin.
 *
 * @since      1.0.0
 * @author     Elicus <hello@elicus.com>
 */
class WPMOZO_Wishlist_Lite_Settings {

	/**
	 * Plugin option name.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_option    The plugin option name where all the settings are stored.
	 */
	private $plugin_option;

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
	 * @param    string    $plugin_name   	The name of this plugin.
	 * @param    string    $version  		The version of this plugin.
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

	public function render( $type, $atts ) {
		switch ( $type ) {
			case 'textfield':
                return $this->render_textfield( $atts );
                break;
            case 'shortcode':
                return $this->render_shortcode( $atts );
                break;
            case 'textarea':
                return $this->render_textarea( $atts );
                break;
            case 'dropdown':
                return $this->render_dropdown( $atts );
                break;
            case 'toggle':
                return $this->render_toggle( $atts );
                break;
            case 'colorpicker':
                return $this->render_colorpicker( $atts );
                break;
            case 'button':
                return $this->render_button( $atts );
                break;
            case 'fieldset':
                return $this->render_fieldset( $atts );
                break;
            case 'buttonset':
                return $this->render_buttonset( $atts );
                break;
			default:
				return 'Please define a field type.';
		}
	}

	private function render_textfield( $atts ) {
        $label              = $atts['label'];
        $name               = $atts['name'];
        $default            = $atts['default'];
        $info               = $atts['info'];
        $dependency         = isset( $atts['dependency'] ) && $atts['dependency']  ? ' data-dependency="yes"'                          : '';
        $depend             = isset( $atts['depends_on'] )                         ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $depends_on_value   = isset( $atts['depends_on_value'] )                   ? ' data-depends_on_value="' . $atts['depends_on_value'] . '"'  : '';
        $save_class         = isset( $atts['dont_save'] ) && $atts['dont_save']    ? ''                                                : ' wpmozo_panel_value';
        $attrs              = isset( $atts['attrs'] )                              ? $atts['attrs']                                    : '';
        $label_field        = '';

        if ( is_array( $attrs ) ) {
            array_walk( $attrs, function( &$value, $key ) {
                $value = $key . '="'. $value .'"';
            });
            $attrs = implode( ' ', $attrs );
        }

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
                esc_attr( $name ),
                esc_html( $label )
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
            wp_kses( $dependency, $this->allowed_html_tags ),
            wp_kses( $depend, $this->allowed_html_tags ),
            wp_kses( $label_field, $this->allowed_html_tags ),
            esc_attr( $name ),
            esc_attr( $save_class ),
            esc_attr( $value ),
            esc_attr( $attrs ),
            esc_html( $info ),
            wp_kses( $depends_on_value, $this->allowed_html_tags )
        );
    }

    private function render_shortcode( $atts ) {
        $label              = $atts['label'];
        $name               = $atts['name'];
        $default            = $atts['default'];
        $info               = $atts['info'];
        $dependency         = isset( $atts['dependency'] ) && $atts['dependency']  ? ' data-dependency="yes"'                          : '';
        $depend             = isset( $atts['depends_on'] )                         ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $depends_on_value   = isset( $atts['depends_on_value'] )                   ? ' data-depends_on_value="' . $atts['depends_on_value'] . '"'  : '';
        $save_class         = isset( $atts['dont_save'] ) && $atts['dont_save']    ? ''                                                : ' wpmozo_panel_value';
        $attrs              = isset( $atts['attrs'] )                              ? $atts['attrs']                                    : '';
        $label_field        = '';

        if ( is_array( $attrs ) ) {
            array_walk( $attrs, function( &$value, $key ) {
                $value = $key . '="'. $value .'"';
            });
            $attrs = implode( ' ', $attrs );
        }

        $value = $default;

        if ( $label ) { 
            $label_field = sprintf(
                '<div class="wpmozo_panel_label_control">
                    <label for="%1$s">%2$s</label>
                </div>',
                esc_attr( $name ),
                esc_html( $label )
            );
        }

        ob_start();
        include WPMOZO_WISHLIST_LITE_PATH . 'admin/assets/images/copy.svg';
        include WPMOZO_WISHLIST_LITE_PATH . 'admin/assets/images/check.svg';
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
            wp_kses( $dependency, $this->allowed_html_tags ),
            wp_kses( $depend, $this->allowed_html_tags ),
            wp_kses( $label_field, $this->allowed_html_tags ),
            esc_attr( $name ),
            esc_attr( $save_class ),
            esc_attr( $value ),
            esc_attr( $attrs ),
            esc_html( $info ),
            wp_kses( $depends_on_value, $this->allowed_html_tags ),
            wp_kses( $copy, $this->allowed_html_tags )
        );
    }

    private function render_textarea( $atts ) {
        $label              = $atts['label'];
        $name               = $atts['name'];
        $default            = $atts['default'];
        $info               = $atts['info'];
        $dependency         = isset( $atts['dependency'] ) && $atts['dependency']  ? ' data-dependency="yes"'                          : '';
        $depend             = isset( $atts['depends_on'] )                         ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $depends_on_value   = isset( $atts['depends_on_value'] )                   ? ' data-depends_on_value="' . $atts['depends_on_value'] . '"'  : '';
        $save_class         = isset( $atts['dont_save'] ) && $atts['dont_save']    ? ''                                                : ' wpmozo_panel_value';
        $attrs              = isset( $atts['attrs'] )                              ? $atts['attrs']                                    : '';
        $label_field        = '';

        if ( is_array( $attrs ) ) {
            array_walk( $attrs, function( &$value, $key ) {
                $value = $key . '="'. $value .'"';
            });
            $attrs = implode( ' ', $attrs );
        }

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
                esc_attr( $name ),
                esc_html( $label )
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
            wp_kses( $dependency, $this->allowed_html_tags ),
            wp_kses( $depend, $this->allowed_html_tags ),
            wp_kses( $label_field, $this->allowed_html_tags ),
            esc_attr( $name ),
            esc_attr( $save_class ),
            esc_attr( $value ),
            wp_kses( $attrs, $this->allowed_html_tags ),
            esc_html( $info ),
            wp_kses( $depends_on_value, $this->allowed_html_tags )
        );
    }

    private function render_dropdown( $atts ) {
        $label              = $atts['label'];
        $name               = $atts['name'];
        $default            = $atts['default'];
        $info               = $atts['info'];
        $options            = $atts['options'];
        $dependency         = isset( $atts['dependency'] ) && $atts['dependency']  ? ' data-dependency="yes"'                          : '';
        $depend             = isset( $atts['depends_on'] )                         ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $depends_on_value   = isset( $atts['depends_on_value'] )                   ? ' data-depends_on_value="' . $atts['depends_on_value'] . '"'  : '';
        $save_class         = isset( $atts['dont_save'] ) && $atts['dont_save']    ? ''                                                : ' wpmozo_panel_value';
        $attrs              = isset( $atts['attrs'] )                              ? $atts['attrs']                                    : '';
        $label_field        = '';

        if ( is_array( $attrs ) ) {
            array_walk( $attrs, function( &$value, $key ) {
                $value = $key . '="'. $value .'"';
            });
            $attrs = implode( ' ', $attrs );
        }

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
                    esc_attr( $name ),
                    esc_html( $label )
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
                wp_kses( $dependency, $this->allowed_html_tags ),
                wp_kses( $depend, $this->allowed_html_tags ),
                wp_kses( $label_field, $this->allowed_html_tags ),
                esc_attr( $name ),
                esc_attr( $save_class ),
                wp_kses( $attrs, $this->allowed_html_tags ),
                wp_kses( $list, $this->allowed_html_tags ),
                esc_html( $info ),
                wp_kses( $depends_on_value, $this->allowed_html_tags )
            );
        } else {
            return '';
        }
    }

    private function render_toggle( $atts ) {
        $label       = $atts['label'];
        $name        = $atts['name'];
        $default     = $atts['default'];
        $info        = $atts['info'];
        $dependency  = isset( $atts['dependency'] ) && $atts['dependency']  ? ' data-dependency="yes"'                          : '';
        $dependent   = isset( $atts['dependent'] )                          ? ' data-dependent="' . $atts['dependent'] . '"'    : '';
        $depends_on  = isset( $atts['depends_on'] )                         ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $save_class  = isset( $atts['dont_save'] ) && $atts['dont_save']    ? ''                                                : ' wpmozo_panel_value';
        $attrs       = isset( $atts['attrs'] )                              ? $atts['attrs']                                    : '';
        $label_field = '';

        if ( is_array( $attrs ) ) {
            array_walk( $attrs, function( &$value, $key ) {
                $value = $key . '="'. $value .'"';
            });
            $attrs = implode( ' ', $attrs );
        }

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
                esc_attr( $name ),
                esc_html( $label )
            );
        }

        $checked    = 'on' === $value ? ' checked="checked"' : '';

        return sprintf(
            '<div class="wpmozo_panel_field"  %1$s %2$s %3$s>
                %4$s
                <div class="wpmozo_panel_field_control">
                    <input type="checkbox" id="%5$s" class="wpmozo_panel_toggle%6$s" value="%7$s" name="%5$s" %8$s %9$s />
                    <span class="wpmozo_panel_toggle_slider"></span>
                </div>
                <span class="wpmozo_panel_settings_info">%10$s</span>
            </div>',
            wp_kses( $dependency, $this->allowed_html_tags ),
            wp_kses( $dependent, $this->allowed_html_tags ),
            wp_kses( $depends_on, $this->allowed_html_tags ),
            wp_kses( $label_field, $this->allowed_html_tags ),
            esc_attr( $name ),
            esc_attr( $save_class ),
            esc_attr( $value ),
            wp_kses( $checked, $this->allowed_html_tags ),
            wp_kses( $attrs, $this->allowed_html_tags ),
            esc_html( $info )
        );
    }

    private function render_colorpicker( $atts ) {
        $label              = $atts['label'];
        $name               = $atts['name'];
        $value              = $atts['default'];
        $info               = $atts['info'];
        $dependency         = isset( $atts['dependency'] ) && $atts['dependency']  ? ' data-dependency="yes"'  : '';
        $depend             = isset( $atts['depends_on'] )                         ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $depends_on_value   = isset( $atts['depends_on_value'] )                   ? ' data-depends_on_value="' . $atts['depends_on_value'] . '"'  : '';
        $save_class         = isset( $atts['dont_save'] ) && $atts['dont_save']    ? '' : ' wpmozo_panel_value';
        $attrs              = isset( $atts['attrs'] )                              ? $atts['attrs']            : '';
        $label_field        = '';

        if ( is_array( $attrs ) ) {
            array_walk( $attrs, function( &$value, $key ) {
                $value = $key . '="'. $value .'"';
            });
            $attrs = implode( ' ', $attrs );
        }

        $plugin_option = get_option( $this->plugin_option );
        if ( isset( $plugin_option ) && isset( $plugin_option[ $name ] ) ) {
            $value = $plugin_option[ $name ];
        }

        if ( $label ) { 
            $label_field = sprintf(
                '<div class="wpmozo_panel_label_control">
                    <label for="%1$s">%2$s</label>
                </div>',
                esc_attr( $name ),
                esc_html( $label )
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
            wp_kses( $dependency, $this->allowed_html_tags ),
            wp_kses( $depend, $this->allowed_html_tags ),
            wp_kses( $label_field, $this->allowed_html_tags ),
            esc_attr( $name ),
            esc_attr( $save_class ),
            esc_attr( $value ),
            wp_kses( $attrs, $this->allowed_html_tags ),
            esc_html( $info ),
            wp_kses( $depends_on_value, $this->allowed_html_tags )
        );
    }

    private function render_fieldset( $atts ) {
        $label              = $atts['label'];
        $name               = $atts['name'];
        $fields             = $atts['fields'];
        $cols               = $atts['cols'];
        $dependency         = isset( $atts['dependency'] ) && $atts['dependency']  ? ' data-dependency="yes"'                          : '';
        $depend             = isset( $atts['depends_on'] )                         ? ' data-depends_on="' . $atts['depends_on'] . '"'  : '';
        $depends_on_value   = isset( $atts['depends_on_value'] )                   ? ' data-depends_on_value="' . $atts['depends_on_value'] . '"'  : '';
        $cols_class         = isset( $atts['cols'] )                                ? ' wpmozo_panel_fields_cols_' . $cols                     : '';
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
                    esc_attr( $name ),
                    esc_html( $label )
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
                esc_attr( $name ),
                wp_kses( $dependency, $this->allowed_html_tags ),
                wp_kses( $depend, $this->allowed_html_tags ),
                wp_kses( $label_field, $this->allowed_html_tags ),
                esc_attr( $cols_class ),
                wp_kses( $fieldset_fields, $this->allowed_html_tags ),
                wp_kses( $depends_on_value, $this->allowed_html_tags )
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
            wp_kses( $dependency, $this->allowed_html_tags ),
            wp_kses( $depend, $this->allowed_html_tags ),
            esc_attr( $name ),
            wp_kses( $attrs, $this->allowed_html_tags ),
            esc_html( $label )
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
                esc_attr( $name ),
                wp_kses( $dependency, $this->allowed_html_tags ),
                wp_kses( $depend, $this->allowed_html_tags ),
                esc_attr( $cols_class ),
                wp_kses( $button_fields, $this->allowed_html_tags ),
                esc_html( $info )
            );
        }
    }
}