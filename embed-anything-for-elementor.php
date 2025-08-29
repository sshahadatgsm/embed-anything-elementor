<?php
/**
 * Plugin Name: Embed Anything for Elementor
 * Description: A powerful Elementor widget for embedding iframes with support for videos, maps, PDFs, and more. SEO-optimized and mobile-friendly.
 * Version: 1.0.0
 * Author: WpErrorFix.com
 * Author URI: https://wperrorfix.com/
 * License: GPL-2.0-or-later
 * Text Domain: embed-anything-elementor
 * Requires at least: 6.0
 * Requires Plugins: elementor
 * Requires PHP: 8.0
 * Elementor tested up to: 3.31.2
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define constants.
define( 'EMBED_ANYTHING_ELEMENTOR_VERSION', '1.0.2' );
define( 'EMBED_ANYTHING_ELEMENTOR_PATH', plugin_dir_path( __FILE__ ) );
define( 'EMBED_ANYTHING_ELEMENTOR_URL', plugin_dir_url( __FILE__ ) );
define( 'EMBED_ANYTHING_ELEMENTOR_TEXT_DOMAIN', 'embed-anything-elementor' );

// Check if Elementor is active.
function embed_anything_elementor_is_elementor_active() {
    return class_exists( 'Elementor\Plugin' ) && did_action( 'elementor/loaded' );
}

// Initialize plugin only if Elementor is active.
function embed_anything_elementor_initialize_plugin() {
    if ( embed_anything_elementor_is_elementor_active() ) {
        require_once EMBED_ANYTHING_ELEMENTOR_PATH . 'includes/class-embed-anything-elementor-loader.php';
        new Embed_Anything_Elementor_Loader();
    } else {
        add_action( 'admin_notices', 'embed_anything_elementor_admin_notice' );
    }
}
add_action( 'plugins_loaded', 'embed_anything_elementor_initialize_plugin' );

// Admin notice if Elementor is not active.
function embed_anything_elementor_admin_notice() {
    ?>
    <div class="notice notice-error">
        <p><?php esc_html_e( 'Embed Anything for Elementor requires Elementor to be installed and activated. Please install and activate Elementor to use this plugin.', 'embed-anything-elementor' ); ?></p>
    </div>
    <?php
}

// Activation and deactivation hooks.
register_activation_hook( __FILE__, 'embed_anything_elementor_activate_plugin' );
register_deactivation_hook( __FILE__, 'embed_anything_elementor_deactivate_plugin' );

function embed_anything_elementor_activate_plugin() {
    if ( ! embed_anything_elementor_is_elementor_active() ) {
        deactivate_plugins( plugin_basename( __FILE__ ) );
        wp_die( esc_html__( 'Embed Anything for Elementor requires Elementor to be installed and activated. Please activate Elementor first.', 'embed-anything-elementor' ) );
    }
}

function embed_anything_elementor_deactivate_plugin() {
    // Cleanup if needed.
}