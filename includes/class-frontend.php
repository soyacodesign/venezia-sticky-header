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

		// Sticky standalone mode (pins the header).
		if ( ! empty( $settings['venezia_make_sticky'] ) && 'yes' === $settings['venezia_make_sticky'] ) {
			$element->add_render_attribute( '_wrapper', 'data-venezia-make-sticky', 'yes' );
		}

		// Transparent header (Hero Overlay).
		if ( ! empty( $settings['venezia_transparent_header'] ) && 'yes' === $settings['venezia_transparent_header'] ) {
			$element->add_render_attribute( '_wrapper', 'class', 'venezia-transparent-header' );
			$element->add_render_attribute( '_wrapper', 'data-venezia-transparent', 'yes' );
		}

		// Hide on scroll down (T3.1).
		if ( ! empty( $settings['venezia_hide_on_scroll'] ) && 'yes' === $settings['venezia_hide_on_scroll'] ) {
			$element->add_render_attribute( '_wrapper', 'data-venezia-hide-scroll', 'yes' );
		}

		// Sticky start offset (T3.3).
		$start_offset = 0;
		if ( isset( $settings['venezia_sticky_start_offset']['size'] ) && '' !== $settings['venezia_sticky_start_offset']['size'] ) {
			$start_offset = (int) $settings['venezia_sticky_start_offset']['size'];
		}
		$element->add_render_attribute( '_wrapper', 'data-venezia-start-offset', (string) $start_offset );

		// Disable on devices (T3.2).
		if ( ! empty( $settings['venezia_disable_on'] ) && is_array( $settings['venezia_disable_on'] ) ) {
			foreach ( $settings['venezia_disable_on'] as $device ) {
				$element->add_render_attribute( '_wrapper', 'class', 'venezia-off-' . sanitize_html_class( $device ) );
			}
		}

		// Scroll offset threshold.
		$offset = 50;
		if ( isset( $settings['venezia_scroll_offset']['size'] ) && '' !== $settings['venezia_scroll_offset']['size'] ) {
			$offset = (int) $settings['venezia_scroll_offset']['size'];
		}
		$element->add_render_attribute( '_wrapper', 'data-venezia-offset', (string) $offset );

		// Alternate logo for scroll.
		if ( ! empty( $settings['venezia_logo_change_image'] ) && 'yes' === $settings['venezia_logo_change_image'] && ! empty( $settings['venezia_logo_scroll_image']['url'] ) ) {
			$element->add_render_attribute( '_wrapper', 'data-venezia-logo-alt', esc_url( $settings['venezia_logo_scroll_image']['url'] ) );
		}

		// Logo CSS filters (invert/brightness): JS tags the resolved logo so the
		// filter never reaches images inside menus, carts or off-canvas widgets.
		$has_logo_filter = ( isset( $settings['venezia_logo_invert']['size'] ) && '' !== $settings['venezia_logo_invert']['size'] )
			|| ( isset( $settings['venezia_logo_brightness']['size'] ) && '' !== $settings['venezia_logo_brightness']['size'] );

		if ( $has_logo_filter ) {
			$element->add_render_attribute( '_wrapper', 'data-venezia-logo-filter', 'yes' );
		}

		// Size/SVG controls also target only the resolved logo.
		$has_logo_size = false;
		$logo_size_keys = [ 'venezia_logo_max_height', 'venezia_logo_max_height_tablet', 'venezia_logo_max_height_mobile' ];
		foreach ( $logo_size_keys as $logo_size_key ) {
			if ( isset( $settings[ $logo_size_key ]['size'] ) && '' !== $settings[ $logo_size_key ]['size'] ) {
				$has_logo_size = true;
				break;
			}
		}

		$has_logo_svg    = isset( $settings['venezia_logo_svg_color'] ) && '' !== $settings['venezia_logo_svg_color'];
		$has_logo_target = $has_logo_filter || $has_logo_size || $has_logo_svg;

		if ( $has_logo_target ) {
			$element->add_render_attribute( '_wrapper', 'data-venezia-logo-target', 'yes' );
		}
	}
}
