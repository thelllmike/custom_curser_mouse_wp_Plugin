/**
 * Enqueue Custom Cursor Script
 *
 * INSTRUCTIONS:
 * 1. Upload "custom-cursor.js" to: wp-content/themes/YOUR-THEME/js/custom-cursor.js
 * 2. Paste this snippet at the bottom of your theme's functions.php
 *    (Appearance → Theme File Editor → functions.php)
 */
function custom_cursor_script() {
    wp_enqueue_script(
        'custom-cursor',
        get_stylesheet_directory_uri() . '/js/custom-cursor.js',
        array(),
        '1.0',
        true
    );
}
add_action( 'wp_enqueue_scripts', 'custom_cursor_script' );
