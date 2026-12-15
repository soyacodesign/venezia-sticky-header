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
	 * Whether the breakpoint inline style was already added.
	 *
	 * @var bool
	 */
	private $breakpoint_style_added = false;

	/**
	 * Whether the breakpoint inline script was already added.
	 *
	 * @var bool
	 */
	private $breakpoint_script_added = false;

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
	 * Enqueue frontend CSS and JS (JS is deferred).
	 *
	 * Conditional JS enqueue on render was discarded: Elementor's Element Cache
	 * can serve cached element markup without firing before_render, leaving the
	 * page without the script.
	 */
	public function enqueue_frontend_assets() {
		wp_enqueue_style(
			'venezia-sticky-header-frontend',
			VENEZIA_URL . 'assets/css/frontend.css',
			[],
			$this->get_asset_version( 'assets/css/frontend.css' )
		);

		$this->register_frontend_script();
		wp_enqueue_script( 'venezia-sticky-header-frontend' );

		$this->add_breakpoint_style();
		$this->add_breakpoint_script();
	}

	/**
	 * Adds the per-device disabling CSS once per request.
	 */
	private function add_breakpoint_style() {
		if ( $this->breakpoint_style_added ) {
			return;
		}
		$this->breakpoint_style_added = true;

		wp_add_inline_style( 'venezia-sticky-header-frontend', $this->get_device_css() );
	}

	/**
	 * Adds the localized breakpoints once per request.
	 */
	private function add_breakpoint_script() {
		if ( $this->breakpoint_script_added ) {
			return;
		}
		$this->breakpoint_script_added = true;

		wp_add_inline_script(
			'venezia-sticky-header-frontend',
			'window.veneziaBreakpoints = ' . wp_json_encode( $this->get_breakpoints() ) . ';',
			'before'
		);
	}

	/**
	 * Reads Elementor's mobile/tablet breakpoints with the standard values as
	 * fallback.
	 *
	 * @return array{mobile:int,tablet:int}
	 */
	private function get_breakpoints() {
		$mobile = 767;
		$tablet = 1024;

		if ( did_action( 'elementor/loaded' ) && isset( \Elementor\Plugin::$instance->breakpoints ) ) {
			$breakpoints = \Elementor\Plugin::$instance->breakpoints->get_breakpoints();

			if ( isset( $breakpoints['mobile'] ) && is_object( $breakpoints['mobile'] ) && method_exists( $breakpoints['mobile'], 'get_value' ) ) {
				$value = (int) $breakpoints['mobile']->get_value();
				if ( $value > 0 ) {
					$mobile = $value;
				}
			}

			if ( isset( $breakpoints['tablet'] ) && is_object( $breakpoints['tablet'] ) && method_exists( $breakpoints['tablet'], 'get_value' ) ) {
				$value = (int) $breakpoints['tablet']->get_value();
				if ( $value > 0 ) {
					$tablet = $value;
				}
			}
		}

		if ( $tablet <= $mobile ) {
			$tablet = $mobile + 1;
		}

		return [
			'mobile' => $mobile,
			'tablet' => $tablet,
		];
	}

	/**
	 * Builds the per-device disabling CSS from Elementor's breakpoints.
	 */
	private function get_device_css() {
		$breakpoints = $this->get_breakpoints();
		$mobile      = $breakpoints['mobile'];
		$tablet      = $breakpoints['tablet'];

		$media = [
			'desktop' => '@media (min-width:' . ( $tablet + 1 ) . 'px)',
			'tablet'  => '@media (min-width:' . ( $mobile + 1 ) . 'px) and (max-width:' . $tablet . 'px)',
			'mobile'  => '@media (max-width:' . $mobile . 'px)',
		];

		$css = '';
		foreach ( $media as $device => $query ) {
			$css .= $query . '{.venezia-off-' . $device . '.venezia-is-sticky{position:static !important;}.venezia-off-' . $device . ' + .venezia-sticky-spacer{display:none !important;}}';
		}

		return $css;
	}

	/**
	 * Register the frontend script with the defer strategy.
	 */
	private function register_frontend_script() {
		$handle = 'venezia-sticky-header-frontend';

		if ( wp_script_is( $handle, 'registered' ) ) {
			return;
		}

		wp_register_script(
			$handle,
			VENEZIA_URL . 'assets/js/frontend.js',
			[],
			$this->get_asset_version( 'assets/js/frontend.js' ),
			true
		);
		wp_script_add_data( $handle, 'strategy', 'defer' );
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
		$this->add_breakpoint_style();
	}

	/**
	 * Enqueue preview scripts inside the iframe.
	 */
	public function enqueue_preview_scripts() {
		$this->register_frontend_script();
		wp_enqueue_script( 'venezia-sticky-header-frontend' );
		$this->add_breakpoint_script();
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
