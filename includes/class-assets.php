<?php
namespace Venezia;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles Assets registration and enqueueing for Venezia.
 */
class Assets {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_frontend_assets' ] );
		add_action( 'elementor/preview/enqueue_styles', [ $this, 'enqueue_preview_assets' ] );
		add_action( 'elementor/preview/enqueue_scripts', [ $this, 'enqueue_preview_scripts' ] );
		add_action( 'elementor/editor/after_enqueue_styles', [ $this, 'enqueue_editor_styles' ] );
		add_action( 'elementor/editor/after_enqueue_scripts', [ $this, 'enqueue_editor_scripts' ] );
	}

	/**
	 * Enqueue frontend CSS & JS.
	 */
	public function enqueue_frontend_assets() {
		wp_enqueue_style(
			'venezia-sticky-header-frontend',
			VENEZIA_URL . 'assets/css/frontend.css',
			[],
			VENEZIA_VERSION
		);

		wp_enqueue_script(
			'venezia-sticky-header-frontend',
			VENEZIA_URL . 'assets/js/frontend.js',
			[],
			VENEZIA_VERSION,
			true
		);
	}

	/**
	 * Enqueue preview styles.
	 */
	public function enqueue_preview_assets() {
		wp_enqueue_style(
			'venezia-sticky-header-frontend',
			VENEZIA_URL . 'assets/css/frontend.css',
			[],
			VENEZIA_VERSION
		);
	}

	/**
	 * Enqueue preview scripts inside the iframe.
	 */
	public function enqueue_preview_scripts() {
		wp_enqueue_script(
			'venezia-sticky-header-frontend',
			VENEZIA_URL . 'assets/js/frontend.js',
			[ 'jquery' ],
			VENEZIA_VERSION,
			true
		);
	}

	/**
	 * Enqueue editor styles for Elementor panel.
	 */
	public function enqueue_editor_styles() {
		wp_enqueue_style(
			'venezia-sticky-header-editor',
			VENEZIA_URL . 'assets/css/editor.css',
			[],
			VENEZIA_VERSION
		);
	}

	/**
	 * Enqueue editor scripts for Elementor panel.
	 */
	public function enqueue_editor_scripts() {
		wp_enqueue_script(
			'venezia-sticky-header-editor',
			VENEZIA_URL . 'assets/js/editor.js',
			[ 'jquery' ],
			VENEZIA_VERSION,
			true
		);
	}
}
