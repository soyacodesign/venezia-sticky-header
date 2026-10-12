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
	 * Get cache-busted asset version based on file modification time.
	 *
	 * @param string $relative_path Path relative to plugin root.
	 * @return string Version string or timestamp.
	 */
	private function get_asset_version( $relative_path ) {
		$file = VENEZIA_PATH . $relative_path;
		return file_exists( $file ) ? (string) filemtime( $file ) : VENEZIA_VERSION;
	}

	/**
	 * Enqueue frontend CSS & JS.
	 */
	public function enqueue_frontend_assets() {
		wp_enqueue_style(
			'venezia-sticky-header-frontend',
			VENEZIA_URL . 'assets/css/frontend.css',
			[],
			$this->get_asset_version( 'assets/css/frontend.css' )
		);

		wp_enqueue_script(
			'venezia-sticky-header-frontend',
			VENEZIA_URL . 'assets/js/frontend.js',
			[],
			$this->get_asset_version( 'assets/js/frontend.js' ),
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
			$this->get_asset_version( 'assets/css/frontend.css' )
		);
	}

	/**
	 * Enqueue preview scripts inside the iframe.
	 */
	public function enqueue_preview_scripts() {
		wp_enqueue_script(
			'venezia-sticky-header-frontend',
			VENEZIA_URL . 'assets/js/frontend.js',
			[],
			$this->get_asset_version( 'assets/js/frontend.js' ),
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
			$this->get_asset_version( 'assets/css/editor.css' )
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
			$this->get_asset_version( 'assets/js/editor.js' ),
			true
		);
	}
}
