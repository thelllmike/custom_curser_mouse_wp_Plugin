<?php
/**
 * Plugin Name: Custom Mouse Cursor
 * Plugin URI: https://example.com
 * Description: Replaces the default cursor with a modern circular dot + ring cursor. Smooth animation, hover effects on links/buttons, click animation. Desktop only. Customize colors and sizes from Settings → Custom Cursor.
 * Version: 1.0.0
 * Author: Developer
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: custom-mouse-cursor
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Custom_Mouse_Cursor {

    private $option_name = 'cmc_settings';

    public function __construct() {
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_action( 'wp_head', array( $this, 'output_css_variables' ) );
        add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'settings_link' ) );
    }

    /**
     * Default option values.
     */
    public function get_defaults() {
        return array(
            'cursor_color'      => '#0073aa',
            'dot_size'          => '8',
            'ring_size'         => '36',
            'ring_border'       => '2',
            'hover_scale'       => '1.6',
            'click_scale'       => '0.85',
            'smoothness'        => '0.15',
            'enabled'           => '1',
        );
    }

    /**
     * Get saved settings merged with defaults.
     */
    public function get_settings() {
        $saved = get_option( $this->option_name, array() );
        return wp_parse_args( $saved, $this->get_defaults() );
    }

    /**
     * Enqueue front-end CSS and JS.
     */
    public function enqueue_assets() {
        $settings = $this->get_settings();
        if ( empty( $settings['enabled'] ) ) {
            return;
        }

        wp_enqueue_style(
            'custom-mouse-cursor',
            plugin_dir_url( __FILE__ ) . 'assets/custom-cursor.css',
            array(),
            '1.0.0'
        );

        wp_enqueue_script(
            'custom-mouse-cursor',
            plugin_dir_url( __FILE__ ) . 'assets/custom-cursor.js',
            array(),
            '1.0.0',
            true
        );
    }

    /**
     * Output CSS variables from settings into <head>.
     */
    public function output_css_variables() {
        $s = $this->get_settings();
        if ( empty( $s['enabled'] ) ) {
            return;
        }

        $color      = sanitize_hex_color( $s['cursor_color'] ) ?: '#0073aa';
        $dot        = floatval( $s['dot_size'] );
        $ring       = floatval( $s['ring_size'] );
        $border     = floatval( $s['ring_border'] );
        $hover      = floatval( $s['hover_scale'] );
        $click      = floatval( $s['click_scale'] );
        $smooth     = floatval( $s['smoothness'] );

        echo "<style>
:root {
    --cursor-color: {$color};
    --cursor-dot-size: {$dot}px;
    --cursor-ring-size: {$ring}px;
    --cursor-ring-border: {$border}px;
    --cursor-hover-scale: {$hover};
    --cursor-click-scale: {$click};
    --cursor-smoothness: {$smooth};
}
</style>\n";
    }

    /**
     * Add settings page under Settings menu.
     */
    public function add_settings_page() {
        add_options_page(
            'Custom Cursor Settings',
            'Custom Cursor',
            'manage_options',
            'custom-mouse-cursor',
            array( $this, 'render_settings_page' )
        );
    }

    /**
     * Add Settings link on Plugins page.
     */
    public function settings_link( $links ) {
        $url  = admin_url( 'options-general.php?page=custom-mouse-cursor' );
        $link = '<a href="' . esc_url( $url ) . '">Settings</a>';
        array_unshift( $links, $link );
        return $links;
    }

    /**
     * Register settings.
     */
    public function register_settings() {
        register_setting( 'cmc_settings_group', $this->option_name, array( $this, 'sanitize_settings' ) );
    }

    /**
     * Sanitize settings on save.
     */
    public function sanitize_settings( $input ) {
        $clean = array();
        $clean['cursor_color']  = sanitize_hex_color( $input['cursor_color'] ) ?: '#0073aa';
        $clean['dot_size']      = floatval( $input['dot_size'] );
        $clean['ring_size']     = floatval( $input['ring_size'] );
        $clean['ring_border']   = floatval( $input['ring_border'] );
        $clean['hover_scale']   = floatval( $input['hover_scale'] );
        $clean['click_scale']   = floatval( $input['click_scale'] );
        $clean['smoothness']    = floatval( $input['smoothness'] );
        $clean['enabled']       = ! empty( $input['enabled'] ) ? '1' : '0';
        return $clean;
    }

    /**
     * Render the settings page.
     */
    public function render_settings_page() {
        $s = $this->get_settings();
        ?>
        <div class="wrap">
            <h1>Custom Mouse Cursor Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields( 'cmc_settings_group' ); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Enable Custom Cursor</th>
                        <td>
                            <label>
                                <input type="checkbox" name="<?php echo $this->option_name; ?>[enabled]" value="1" <?php checked( $s['enabled'], '1' ); ?> />
                                Show custom cursor on the front end
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Cursor Color</th>
                        <td>
                            <input type="color" name="<?php echo $this->option_name; ?>[cursor_color]" value="<?php echo esc_attr( $s['cursor_color'] ); ?>" />
                            <code><?php echo esc_html( $s['cursor_color'] ); ?></code>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Dot Size (px)</th>
                        <td>
                            <input type="number" name="<?php echo $this->option_name; ?>[dot_size]" value="<?php echo esc_attr( $s['dot_size'] ); ?>" min="2" max="30" step="1" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Ring Size (px)</th>
                        <td>
                            <input type="number" name="<?php echo $this->option_name; ?>[ring_size]" value="<?php echo esc_attr( $s['ring_size'] ); ?>" min="10" max="100" step="1" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Ring Border (px)</th>
                        <td>
                            <input type="number" name="<?php echo $this->option_name; ?>[ring_border]" value="<?php echo esc_attr( $s['ring_border'] ); ?>" min="1" max="10" step="0.5" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Hover Scale</th>
                        <td>
                            <input type="number" name="<?php echo $this->option_name; ?>[hover_scale]" value="<?php echo esc_attr( $s['hover_scale'] ); ?>" min="1" max="3" step="0.1" />
                            <p class="description">How much the ring grows on hover (1.0 = no change)</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Click Scale</th>
                        <td>
                            <input type="number" name="<?php echo $this->option_name; ?>[click_scale]" value="<?php echo esc_attr( $s['click_scale'] ); ?>" min="0.3" max="1" step="0.05" />
                            <p class="description">How much the ring shrinks on click (1.0 = no change)</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Smoothness (lerp)</th>
                        <td>
                            <input type="number" name="<?php echo $this->option_name; ?>[smoothness]" value="<?php echo esc_attr( $s['smoothness'] ); ?>" min="0.05" max="1" step="0.05" />
                            <p class="description">Ring follow speed. Lower = smoother/slower (0.05), Higher = snappier (0.3+)</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button( 'Save Settings' ); ?>
            </form>
        </div>
        <?php
    }
}

new Custom_Mouse_Cursor();
