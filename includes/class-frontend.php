<?php
namespace Venezia;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles Frontend rendering logic and attributes for Venezia.
 */
class Frontend {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'elementor/frontend/container/before_render', [ $this, 'add_container_attributes' ] );
		add_action( 'elementor/frontend/section/before_render', [ $this, 'add_container_attributes' ] );
	}

	/**
	 * Add attributes to container / section wrapper before render.
	 *
	 * @param \Elementor\Element_Base $element
	 */
	public function add_container_attributes( $element ) {
		$settings = $element->get_settings_for_display();

		if ( empty( $settings['venezia_enable_sticky_effects'] ) || 'yes' !== $settings['venezia_enable_sticky_effects'] ) {
			return;
		}

		$element->add_render_attribute( '_wrapper', 'class', 'venezia-sticky-header' );

		// Sticky standalone mode (fijar cabecera).
		if ( ! empty( $settings['venezia_make_sticky'] ) && 'yes' === $settings['venezia_make_sticky'] ) {
			$element->add_render_attribute( '_wrapper', 'class', 'venezia-is-sticky' );
		}

		// Scroll offset threshold.
		$offset = 50;
		if ( isset( $settings['venezia_scroll_offset']['size'] ) && '' !== $settings['venezia_scroll_offset']['size'] ) {
			$offset = (int) $settings['venezia_scroll_offset']['size'];
		}
		$element->add_render_attribute( '_wrapper', 'data-venezia-offset', (string) $offset );

		// Logo alternativo para scroll.
		if ( ! empty( $settings['venezia_logo_change_image'] ) && 'yes' === $settings['venezia_logo_change_image'] && ! empty( $settings['venezia_logo_scroll_image']['url'] ) ) {
			$element->add_render_attribute( '_wrapper', 'data-venezia-logo-alt', esc_url( $settings['venezia_logo_scroll_image']['url'] ) );
		}
	}
}
