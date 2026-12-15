<?php
namespace Venezia;

use Elementor\Controls_Manager;
use Elementor\Element_Base;
use Elementor\Group_Control_Box_Shadow;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles registration of Venezia Sticky Header Scroll controls in Elementor Container and Section.
 */
class Elementor_Controls {

	/**
	 * Constructor.
	 */
	public function __construct() {
		// Hook for Container (Flexbox Container).
		add_action( 'elementor/element/container/section_layout/after_section_end', [ $this, 'register_sticky_controls' ], 10, 2 );

		// Hook for legacy Section.
		add_action( 'elementor/element/section/section_advanced/after_section_end', [ $this, 'register_sticky_controls' ], 10, 2 );
	}

	/**
	 * Register controls section and options.
	 *
	 * @param Element_Base $element
	 * @param array        $args
	 */
	public function register_sticky_controls( Element_Base $element, $args ) {
		// Child selectors must outrank Elementor's native widget rules (4-5
		// classes) without relying on !important, which Elementor strips when the
		// value is a global color. All chained classes live on the same wrapper.
		$scope = '{{WRAPPER}}.venezia-sticky-header.venezia-header-scrolled.elementor-element';

		$element->start_controls_section(
			'venezia_sticky_header_section',
			[
				'label' => esc_html__( 'Venezia — Sticky Header Effects', 'venezia-sticky-header' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		// Main switcher.
		$element->add_control(
			'venezia_enable_sticky_effects',
			[
				'label'        => esc_html__( 'Enable Scroll Effects', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'No', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Apply style transitions only when scrolling down.', 'venezia-sticky-header' ),
			]
		);

		// Editor preview switcher.
		$element->add_control(
			'venezia_preview_sticky',
			[
				'label'        => esc_html__( '👁️ Preview in Editor', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Active', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'Normal', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Temporarily preview scroll appearance inside Elementor editor.', 'venezia-sticky-header' ),
				'condition'    => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Pin the header automatically.
		$element->add_control(
			'venezia_make_sticky',
			[
				'label'        => esc_html__( 'Sticky Header', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'No', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Fixes header at the top of the viewport.', 'venezia-sticky-header' ),
				'condition'    => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Transparent header / overlay on top of the hero.
		$element->add_control(
			'venezia_transparent_header',
			[
				'label'        => esc_html__( 'Transparent Header (Hero Overlay)', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'No', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Overlays header on top of the hero banner with a transparent background until scroll. Recommended for top-level headers without elements above.', 'venezia-sticky-header' ),
				'condition'    => [
					'venezia_enable_sticky_effects' => 'yes',
					'venezia_make_sticky'           => 'yes',
				],
			]
		);

		// Hide on scroll down / reveal on scroll up (Hide on Scroll Down).
		$element->add_control(
			'venezia_hide_on_scroll',
			[
				'label'        => esc_html__( 'Hide on Scroll Down', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'No', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Hides header when scrolling down and reveals it when scrolling up.', 'venezia-sticky-header' ),
				'condition'    => [
					'venezia_enable_sticky_effects' => 'yes',
					'venezia_make_sticky'           => 'yes',
				],
			]
		);

		// Sticky start offset.
		$element->add_control(
			'venezia_sticky_start_offset',
			[
				'label'       => esc_html__( 'Sticky Start Offset (px)', 'venezia-sticky-header' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => 0,
						'max'  => 1000,
						'step' => 10,
					],
				],
				'default'     => [
					'unit' => 'px',
					'size' => 0,
				],
				'description' => esc_html__( 'Extra scroll offset past the header\'s natural position before it sticks.', 'venezia-sticky-header' ),
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
					'venezia_make_sticky'           => 'yes',
				],
			]
		);

		// Disable on specific devices.
		$element->add_control(
			'venezia_disable_on',
			[
				'label'       => esc_html__( 'Disable Sticky On', 'venezia-sticky-header' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => [
					'desktop' => esc_html__( 'Desktop', 'venezia-sticky-header' ),
					'tablet'  => esc_html__( 'Tablet', 'venezia-sticky-header' ),
					'mobile'  => esc_html__( 'Mobile', 'venezia-sticky-header' ),
				],
				'default'     => [],
				'label_block' => true,
				'description' => esc_html__( 'Select device viewports where sticky header should be disabled.', 'venezia-sticky-header' ),
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
					'venezia_make_sticky'           => 'yes',
				],
			]
		);

		// Scroll distance (offset).
		$element->add_control(
			'venezia_scroll_offset',
			[
				'label'       => esc_html__( 'Scroll Offset Threshold (px)', 'venezia-sticky-header' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ 'px' ],
				'range'       => [
					'px' => [
						'min'  => 0,
						'max'  => 500,
						'step' => 5,
					],
				],
				'default'     => [
					'unit' => 'px',
					'size' => 50,
				],
				'description' => esc_html__( 'Pixels of scroll down before activating styles and colors.', 'venezia-sticky-header' ),
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Smooth transition duration.
		$element->add_control(
			'venezia_transition_duration',
			[
				'label'      => esc_html__( 'Transition Duration (seconds)', 'venezia-sticky-header' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 's' ],
				'range'      => [
					's' => [
						'min'  => 0.1,
						'max'  => 2.0,
						'step' => 0.05,
					],
				],
				'default'    => [
					'unit' => 's',
					'size' => 0.35,
				],
				'selectors'  => [
					'{{WRAPPER}}' => '--venezia-trans-duration: {{SIZE}}{{UNIT}};',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECTION: HEADER & BACKGROUND
		// ==========================================
		$element->add_control(
			'venezia_heading_header',
			[
				'label'     => esc_html__( 'Header & Background on Scroll', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Container background color on scroll.
		$element->add_control(
			'venezia_header_bg_color',
			[
				'label'     => esc_html__( 'Sticky Background Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Glassmorphism blur.
		$element->add_control(
			'venezia_header_blur',
			[
				'label'      => esc_html__( 'Blur Effect (Glassmorphism)', 'venezia-sticky-header' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 30,
						'step' => 1,
					],
				],
				'selectors'  => [
					$scope => '-webkit-backdrop-filter: blur({{SIZE}}{{UNIT}}) !important; backdrop-filter: blur({{SIZE}}{{UNIT}}) !important;',
				],
				'description' => esc_html__( 'Applies a glassmorphism backdrop blur on scroll. Note: a blurred header creates a containing block, so fixed-position elements rendered inside it (cart drawers, off-canvas panels) will be clipped to the header.', 'venezia-sticky-header' ),
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Bottom border.
		$element->add_control(
			'venezia_header_border_color',
			[
				'label'     => esc_html__( 'Bottom Border Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope => 'border-bottom-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		$element->add_control(
			'venezia_header_border_width',
			[
				'label'      => esc_html__( 'Bottom Border Width (px)', 'venezia-sticky-header' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 10,
						'step' => 1,
					],
				],
				'selectors'  => [
					$scope => 'border-bottom-width: {{SIZE}}{{UNIT}} !important; border-bottom-style: solid !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Border radius on scroll (floating pill headers).
		$element->add_control(
			'venezia_header_border_radius',
			[
				'label'      => esc_html__( 'Sticky Border Radius', 'venezia-sticky-header' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', '%' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
					'%' => [
						'min' => 0,
						'max' => 50,
					],
				],
				'selectors'  => [
					$scope => 'border-radius: {{SIZE}}{{UNIT}} !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Box shadow.
		$element->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'      => 'venezia_header_box_shadow',
				'label'     => esc_html__( 'Box Shadow on Scroll', 'venezia-sticky-header' ),
				'selector'  => $scope,
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Responsive padding on scroll (shrink header).
		$element->add_responsive_control(
			'venezia_header_padding',
			[
				'label'      => esc_html__( 'Sticky Padding (Shrink Header)', 'venezia-sticky-header' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					$scope => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Responsive minimum height on scroll.
		$element->add_responsive_control(
			'venezia_header_min_height',
			[
				'label'      => esc_html__( 'Sticky Minimum Height (px)', 'venezia-sticky-header' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 40,
						'max'  => 250,
						'step' => 1,
					],
				],
				'selectors'  => [
					$scope => 'min-height: {{SIZE}}{{UNIT}} !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECTION: LOGO ON SCROLL
		// ==========================================
		$element->add_control(
			'venezia_heading_logo',
			[
				'label'     => esc_html__( 'Logo on Scroll', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Swap the image for an alternate logo.
		$element->add_control(
			'venezia_logo_change_image',
			[
				'label'        => esc_html__( 'Change Logo Image on Scroll', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'No', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Show an alternate logo image when scrolling (e.g. dark logo for light sticky header).', 'venezia-sticky-header' ),
				'condition'    => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		$element->add_control(
			'venezia_logo_scroll_image',
			[
				'label'       => esc_html__( 'Alternate Logo for Scroll', 'venezia-sticky-header' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [
					'url' => '',
				],
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
					'venezia_logo_change_image'     => 'yes',
				],
				'description' => esc_html__( 'Select or upload alternate logo displayed on scroll.', 'venezia-sticky-header' ),
			]
		);

		// Invert color with a CSS filter (white to black).
		$element->add_control(
			'venezia_logo_invert',
			[
				'label'       => esc_html__( 'Invert Logo Color (%)', 'venezia-sticky-header' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => [ '%' ],
				'range'       => [
					'%' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'   => [
					$scope => '--venezia-logo-invert: {{SIZE}}%;',
				],
				'description' => esc_html__( 'Inverts logo color with CSS filter (useful to turn white logo to black without uploading another file).', 'venezia-sticky-header' ),
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Image brightness.
		$element->add_control(
			'venezia_logo_brightness',
			[
				'label'      => esc_html__( 'Logo Brightness (%)', 'venezia-sticky-header' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ '%' ],
				'range'      => [
					'%' => [
						'min'  => 0,
						'max'  => 200,
						'step' => 1,
					],
				],
				'selectors'  => [
					$scope => '--venezia-logo-brightness: {{SIZE}}%;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Fill color for inline SVG or text logos.
		$element->add_control(
			'venezia_logo_svg_color',
			[
				'label'     => esc_html__( 'Logo Color (SVG Fill / Text)', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' svg.venezia-logo-target path, ' . $scope . ' svg.venezia-logo-target' => 'fill: {{VALUE}} !important; color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Shrink the logo on scroll.
		$element->add_responsive_control(
			'venezia_logo_max_height',
			[
				'label'      => esc_html__( 'Sticky Logo Maximum Height (px)', 'venezia-sticky-header' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 20,
						'max'  => 200,
						'step' => 1,
					],
				],
				'selectors'  => [
					$scope . ' .venezia-logo-target' => 'max-height: {{SIZE}}{{UNIT}} !important; width: auto !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECTION: NAVIGATION MENU
		// ==========================================
		$element->add_control(
			'venezia_heading_menu',
			[
				'label'     => esc_html__( 'Navigation Menu on Scroll', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Menu link color.
		$element->add_control(
			'venezia_menu_item_color',
			[
				'label'     => esc_html__( 'Menu Link Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-nav-menu .elementor-nav-menu--main .elementor-item, ' . $scope . ' .elementor-widget-nav-menu .elementor-nav-menu--main a, ' . $scope . ' .elementor-widget-n-menu .e-n-menu .e-n-menu-title-text' => 'color: {{VALUE}} !important;',
					$scope . ' .elementor-widget-n-menu .e-n-menu' => '--n-menu-title-color-normal: {{VALUE}} !important; --n-menu-dropdown-indicator-color-normal: {{VALUE}} !important; --n-menu-icon-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Menu link hover color.
		$element->add_control(
			'venezia_menu_item_hover_color',
			[
				'label'     => esc_html__( 'Menu Link Hover Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-nav-menu .elementor-nav-menu--main .elementor-item:hover, ' . $scope . ' .elementor-widget-nav-menu .elementor-nav-menu--main a:hover, ' . $scope . ' .elementor-widget-n-menu .e-n-menu .e-n-menu-title:hover .e-n-menu-title-text' => 'color: {{VALUE}} !important;',
					$scope . ' .elementor-widget-n-menu .e-n-menu' => '--n-menu-title-color-hover: {{VALUE}} !important; --n-menu-dropdown-indicator-color-hover: {{VALUE}} !important; --n-menu-icon-color-hover: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Active link color.
		$element->add_control(
			'venezia_menu_item_active_color',
			[
				'label'     => esc_html__( 'Active Menu Link Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-nav-menu .elementor-nav-menu--main .elementor-item.elementor-item-active, ' . $scope . ' .elementor-widget-n-menu .e-n-menu .e-n-menu-item.e-active .e-n-menu-title-text, ' . $scope . ' .elementor-widget-n-menu .e-n-menu .e-n-menu-title.e-current .e-n-menu-title-text' => 'color: {{VALUE}} !important;',
					$scope . ' .elementor-widget-n-menu .e-n-menu' => '--n-menu-title-color-active: {{VALUE}} !important; --n-menu-dropdown-indicator-color-active: {{VALUE}} !important; --n-menu-icon-color-active: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Pointer / underline color.
		$element->add_control(
			'venezia_menu_pointer_color',
			[
				'label'     => esc_html__( 'Menu Pointer / Underline Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .elementor-nav-menu--main:not(.e--pointer-framed) .elementor-item:before, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .elementor-nav-menu--main:not(.e--pointer-framed) .elementor-item:after, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .elementor-nav-menu--main:not(.e--pointer-framed) .elementor-item.elementor-item-active:before, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .elementor-nav-menu--main:not(.e--pointer-framed) .elementor-item.elementor-item-active:after, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .elementor-nav-menu--main:not(.e--pointer-framed) .elementor-item.highlighted:before, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .elementor-nav-menu--main:not(.e--pointer-framed) .elementor-item.highlighted:after, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .e--pointer-framed .elementor-item:before, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .e--pointer-framed .elementor-item:after, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .e--pointer-framed .elementor-item.elementor-item-active:before, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .e--pointer-framed .elementor-item.elementor-item-active:after, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .e--pointer-framed .elementor-item.highlighted:before, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-nav-menu .e--pointer-framed .elementor-item.highlighted:after, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item:before, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item:after, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item.elementor-item-active:before, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item.elementor-item-active:after' => 'background-color: {{VALUE}} !important; border-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Hamburger menu icon color (mobile).
		$element->add_control(
			'venezia_menu_toggle_color',
			[
				'label'     => esc_html__( 'Mobile Menu Toggle Color (Hamburger)', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-nav-menu .elementor-menu-toggle i, ' . $scope . ' .elementor-widget-nav-menu .elementor-menu-toggle svg' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important;',
					$scope . ' .elementor-widget-n-menu .e-n-menu .e-n-menu-toggle, ' . $scope . ' .elementor-widget-n-menu .e-n-menu .e-n-menu-toggle .e-n-menu-toggle-icon, ' . $scope . ' .elementor-widget-n-menu .e-n-menu .e-n-menu-toggle .e-n-menu-toggle-icon svg, ' . $scope . ' .elementor-widget-n-menu .e-n-menu .e-n-menu-toggle .e-n-menu-toggle-icon i' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important;',
					$scope . ' .elementor-widget-n-menu .e-n-menu' => '--n-menu-toggle-icon-color: {{VALUE}} !important; --n-menu-toggle-icon-color-hover: {{VALUE}} !important; --n-menu-toggle-icon-color-active: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Dropdown submenu background.
		$element->add_control(
			'venezia_menu_dropdown_bg',
			[
				'label'     => esc_html__( 'Dropdown Submenu Background', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-nav-menu .elementor-nav-menu--dropdown, ' . $scope . ' .elementor-widget-nav-menu .elementor-sub-item' => 'background-color: {{VALUE}} !important;',
					$scope . ' .elementor-widget-n-menu .e-n-menu-content, ' . $scope . ' .elementor-widget-n-menu .e-n-menu-content > .e-con' => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Dropdown submenu text color.
		$element->add_control(
			'venezia_menu_dropdown_color',
			[
				'label'     => esc_html__( 'Dropdown Submenu Text Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-nav-menu .elementor-sub-item, ' . $scope . ' .elementor-widget-nav-menu .elementor-nav-menu--dropdown a' => 'color: {{VALUE}} !important;',
					$scope . ' .elementor-widget-n-menu .e-n-menu-content, ' . $scope . ' .elementor-widget-n-menu .e-n-menu-content .e-n-menu-title-text' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECTION: BUTTONS ON SCROLL
		// ==========================================
		$element->add_control(
			'venezia_heading_buttons',
			[
				'label'     => esc_html__( 'Buttons on Scroll', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Button text.
		$element->add_control(
			'venezia_button_text_color',
			[
				'label'     => esc_html__( 'Button Text Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-button .elementor-button, ' . $scope . ' .elementor-widget-button .elementor-button .elementor-button-text' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Button background.
		$element->add_control(
			'venezia_button_bg_color',
			[
				'label'     => esc_html__( 'Button Background Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-button .elementor-button' => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Button border.
		$element->add_control(
			'venezia_button_border_color',
			[
				'label'     => esc_html__( 'Button Border Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-button .elementor-button' => 'border-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Button hover text.
		$element->add_control(
			'venezia_button_hover_text_color',
			[
				'label'     => esc_html__( 'Button Hover Text Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-button .elementor-button:hover, ' . $scope . ' .elementor-widget-button .elementor-button:hover .elementor-button-text' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Button hover background.
		$element->add_control(
			'venezia_button_hover_bg_color',
			[
				'label'     => esc_html__( 'Button Hover Background Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-button .elementor-button:hover' => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Button hover border.
		$element->add_control(
			'venezia_button_hover_border_color',
			[
				'label'     => esc_html__( 'Button Hover Border Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-button .elementor-button:hover' => 'border-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECTION: ICONS ON SCROLL
		// ==========================================
		$element->add_control(
			'venezia_heading_icons',
			[
				'label'     => esc_html__( 'Icons on Scroll', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Allow site-specific extensions to append icon selectors.
		// Filter must return a string starting with ", " (e.g. ", .my-plugin-icon").
		$icon_extra       = apply_filters( 'venezia_icon_selectors', '', $scope, 'normal' );
		$icon_hover_extra = apply_filters( 'venezia_icon_selectors', '', $scope, 'hover' );

		if ( ! is_string( $icon_extra ) ) {
			$icon_extra = '';
		}
		if ( ! is_string( $icon_hover_extra ) ) {
			$icon_hover_extra = '';
		}

		// Normal icon color.
		$element->add_control(
			'venezia_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-icon .elementor-icon, ' . $scope . ' .elementor-widget-icon .elementor-icon i, ' . $scope . ' .elementor-widget-icon .elementor-icon svg, ' . $scope . ' .elementor-widget-icon .elementor-icon svg path, ' . $scope . ' .elementor-widget .elementor-icon, ' . $scope . ' .elementor-widget .elementor-icon i, ' . $scope . ' .elementor-widget .elementor-icon svg, ' . $scope . ' .elementor-widget .elementor-icon svg path, ' . $scope . ' .elementor-widget-social-icons .elementor-social-icon, ' . $scope . ' .elementor-widget-icon-list .elementor-icon-list-icon, ' . $scope . ' .elementor-widget-icon-list .elementor-icon-list-icon i, ' . $scope . ' .elementor-widget-icon-list .elementor-icon-list-icon svg, ' . $scope . ' .elementor-widget-icon-list .elementor-icon-list-icon svg path, ' . $scope . ' .elementor-widget-search .e-search i, ' . $scope . ' .elementor-widget-search .e-search svg, ' . $scope . ' .elementor-widget-search .e-search svg path' . $icon_extra => 'color: {{VALUE}} !important; fill: {{VALUE}} !important; stroke: {{VALUE}} !important;',
					$scope . ' .elementor-widget-woocommerce-menu-cart .elementor-button-icon svg, ' . $scope . ' .elementor-widget-woocommerce-menu-cart .elementor-button-icon svg path' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important;',
					$scope . ' .elementor-widget-woocommerce-menu-cart .woocommerce-Price-amount' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Icon hover color.
		$element->add_control(
			'venezia_icon_hover_color',
			[
				'label'     => esc_html__( 'Icon Hover Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-icon:hover .elementor-icon, ' . $scope . ' .elementor-widget-icon .elementor-icon:hover, ' . $scope . ' .elementor-widget-icon .elementor-icon:hover i, ' . $scope . ' .elementor-widget-icon .elementor-icon:hover svg, ' . $scope . ' .elementor-widget-icon .elementor-icon:hover svg path, ' . $scope . ' .elementor-widget .elementor-icon:hover, ' . $scope . ' .elementor-widget .elementor-icon:hover i, ' . $scope . ' .elementor-widget .elementor-icon:hover svg, ' . $scope . ' .elementor-widget .elementor-icon:hover svg path, ' . $scope . ' .elementor-widget-social-icons .elementor-social-icon:hover, ' . $scope . ' .elementor-widget-icon-list .elementor-icon-list-item:hover .elementor-icon-list-icon, ' . $scope . ' .elementor-widget-icon-list .elementor-icon-list-item:hover .elementor-icon-list-icon i, ' . $scope . ' .elementor-widget-icon-list .elementor-icon-list-item:hover .elementor-icon-list-icon svg, ' . $scope . ' .elementor-widget-icon-list .elementor-icon-list-item:hover .elementor-icon-list-icon svg path, ' . $scope . ' .elementor-widget-search:hover .e-search i, ' . $scope . ' .elementor-widget-search:hover .e-search svg, ' . $scope . ' .elementor-widget-search:hover .e-search svg path' . $icon_hover_extra => 'color: {{VALUE}} !important; fill: {{VALUE}} !important; stroke: {{VALUE}} !important;',
					$scope . ' .elementor-widget-woocommerce-menu-cart .elementor-menu-cart__toggle_button:hover .elementor-button-icon svg, ' . $scope . ' .elementor-widget-woocommerce-menu-cart .elementor-menu-cart__toggle_button:hover .elementor-button-icon svg path' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important;',
					$scope . ' .elementor-widget-woocommerce-menu-cart .elementor-menu-cart__toggle_button:hover .woocommerce-Price-amount' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Icon background (framed).
		$element->add_control(
			'venezia_icon_bg_color',
			[
				'label'     => esc_html__( 'Icon Background Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-icon, ' . $scope . ' .elementor-social-icon' => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECTION: GENERAL TEXT & HEADINGS
		// ==========================================
		$element->add_control(
			'venezia_heading_typography',
			[
				'label'     => esc_html__( 'Typography & Headings on Scroll', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Headings and text color.
		$element->add_control(
			'venezia_text_color',
			[
				'label'     => esc_html__( 'Headings & Text Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' .elementor-widget-heading .elementor-heading-title, ' . $scope . ' .elementor-widget-text-editor p, ' . $scope . ' .elementor-widget-text-editor span:not(.elementor-screen-only), ' . $scope . ' .elementor-widget-text-editor .elementor-text-editor, ' . $scope . ' .elementor-widget-theme-site-title, ' . $scope . ' .elementor-widget-theme-site-title a, ' . $scope . ' .elementor-widget-icon-list .elementor-icon-list-text, ' . $scope . ' .elementor-widget-search .e-search-input, ' . $scope . ' .elementor-widget-search .e-search-label' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Other general link color.
		$element->add_control(
			'venezia_text_links_color',
			[
				'label'     => esc_html__( 'General Links Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					$scope . ' a:not(.elementor-item):not(.elementor-button):not(.elementor-sub-item):not(.elementor-social-icon):not(.e-n-menu-title)' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		$element->end_controls_section();
	}
}
