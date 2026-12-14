<?php
/**
 * Plugin Name: Venezia — Sticky Header Effects for Elementor
 * Plugin URI: https://acodesign.dev/
 * Description: Customize background colors, navigation menus, buttons, icons, and logo transitions on scroll for sticky headers directly from Elementor.
 * Version: 0.0.3
 * Author: ACO Dev
 * Author URI: https://acodesign.dev/
 * Text Domain: venezia-sticky-header
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Elementor tested up to: 4.3.4
 * Elementor Pro tested up to: 4.3.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VENEZIA_VERSION', '0.0.3' );
define( 'VENEZIA_FILE', __FILE__ );
define( 'VENEZIA_PATH', plugin_dir_path( __FILE__ ) );
define( 'VENEZIA_URL', plugin_dir_url( __FILE__ ) );

/**
 * Load plugin textdomain for translations.
 */
function venezia_sticky_header_load_textdomain() {
	load_plugin_textdomain(
		'venezia-sticky-header',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages/'
	);
}
add_action( 'init', 'venezia_sticky_header_load_textdomain' );

/**
 * Bootstrap Venezia after Elementor is loaded.
 */
function venezia_sticky_header_init() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	require_once VENEZIA_PATH . 'includes/class-plugin.php';
	\Venezia\Plugin::instance();
}
add_action( 'plugins_loaded', 'venezia_sticky_header_init', 20 );

/**
 * Notice if Elementor is not active.
 */
function venezia_elementor_missing_notice() {
	if ( did_action( 'elementor/loaded' ) ) {
		return;
	}

	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$message = sprintf(
		/* translators: 1: Plugin name, 2: Elementor link */
		esc_html__( '"%1$s" requires %2$s to be installed and active.', 'venezia-sticky-header' ),
		'<strong>Venezia — Sticky Header Effects for Elementor</strong>',
		'<strong>Elementor</strong>'
	);

	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
}
add_action( 'admin_notices', 'venezia_elementor_missing_notice' );
