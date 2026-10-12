<?php
/**
 * Plugin Name: Venezia — Sticky Header Effects for Elementor
 * Plugin URI: https://acodesign.dev/
 * Description: Controla y personaliza colores de fondo, menú, botones, iconos y logo al hacer scroll en cabeceras fijas directamente desde el panel Avanzado del contenedor de Elementor.
 * Version: 0.0.1
 * Author: ACO Dev
 * Author URI: https://acodesign.dev/
 * Text Domain: venezia-sticky-header
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Elementor tested up to: 4.3.4
 * Elementor Pro tested up to: 4.3.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'VENEZIA_VERSION', '0.0.1' );
define( 'VENEZIA_FILE', __FILE__ );
define( 'VENEZIA_PATH', plugin_dir_path( __FILE__ ) );
define( 'VENEZIA_URL', plugin_dir_url( __FILE__ ) );

/**
 * Bootstrap Venezia after all plugins are loaded.
 */
function venezia_sticky_header_init() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'venezia_elementor_missing_notice' );
		return;
	}

	require_once VENEZIA_PATH . 'includes/class-plugin.php';
	\Venezia\Plugin::instance();
}
add_action( 'plugins_loaded', 'venezia_sticky_header_init' );

/**
 * Admin notice si Elementor no está activo.
 */
function venezia_elementor_missing_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$message = sprintf(
		/* translators: 1: Plugin name, 2: Elementor link */
		esc_html__( '"%1$s" requiere que %2$s esté instalado y activo.', 'venezia-sticky-header' ),
		'<strong>Venezia — Sticky Header Effects for Elementor</strong>',
		'<strong>Elementor</strong>'
	);

	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
}
