<?php
namespace Venezia;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Venezia Coordinator Class.
 */
class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Controls manager.
	 *
	 * @var Elementor_Controls
	 */
	public $controls;

	/**
	 * Assets manager.
	 *
	 * @var Assets
	 */
	public $assets;

	/**
	 * Frontend manager.
	 *
	 * @var Frontend
	 */
	public $frontend;

	/**
	 * Get singleton instance.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->includes();
		$this->init_components();
	}

	/**
	 * Include required files.
	 */
	private function includes() {
		require_once VENEZIA_PATH . 'includes/class-assets.php';
		require_once VENEZIA_PATH . 'includes/class-elementor-controls.php';
		require_once VENEZIA_PATH . 'includes/class-frontend.php';
	}

	/**
	 * Initialize components.
	 */
	private function init_components() {
		$this->assets   = new Assets();
		$this->controls = new Elementor_Controls();
		$this->frontend = new Frontend();
	}
}
