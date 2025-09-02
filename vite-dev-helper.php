<?php
/**
 * Plugin Name: Vite Dev Helper
 * Description: A helper plugin to facilitate development with Vite in WordPress.
 * Version: 1.0.0
 * Author: ThemeAtelier
 * License: GPL2
 * Text Domain: vite-dev-helper
 * Domain Path: /languages
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * @package ViteDevHelper
 * @version 1.0.0
 */
add_action( 'admin_head', 'vite_dev_helper_init' );
add_action('init', 'vite_dev_helper_cors_header');
add_action('admin_enqueue_scripts', 'vite_dev_helper_enqueue_scripts');


define( 'VITE_DEV_URL', 'http://localhost:3000/' );

// Enqueue the Vite HMR script in the admin area
function vite_dev_helper_enqueue_scripts() {
wp_enqueue_script_module(
    'vite-dev-script',
    VITE_DEV_URL . 'src/main.jsx',
    array('vite-client'),
    time(),
);

}

/**
 * Dequeue the jQuery UI script.
 *
 * Hooked to the wp_print_scripts action, with a late priority (100),
 * so that it is after the script was enqueued.
 */
function wpdocs_dequeue_script() {
	wp_dequeue_script( 'domain-for-sale-offers');
	wp_dequeue_script( 'chat-help-leads');
}
add_action( 'wp_print_scripts', 'wpdocs_dequeue_script', 100 );



/**
 * Initialize the plugin.
 */
function vite_dev_helper_init() {
    ?>
    <script type="module">
         import RefreshRuntime from '<?php echo VITE_DEV_URL; ?>@react-refresh'
            RefreshRuntime.injectIntoGlobalHook(window);
            window.$RefreshReg$ = () => {};
        </script>
    <?php
}

// Cors header for local development
function vite_dev_helper_cors_header(){
        header("Access-Control-Allow-Origin: *");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
}
