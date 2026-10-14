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
		$element->start_controls_section(
			'venezia_sticky_header_section',
			[
				'label' => esc_html__( 'Venezia — Sticky Header Effects', 'venezia-sticky-header' ),
				'tab'   => Controls_Manager::TAB_ADVANCED,
			]
		);

		// Switcher principal.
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

		// Switcher para vista previa en el editor.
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

		// Fijar cabecera automáticamente.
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

		// Cabecera transparente / Overlay encima del Hero.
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

		// Ocultar al bajar / Mostrar al subir (Hide on Scroll Down).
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

		// Offset de inicio del sticky.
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

		// Desactivar en dispositivos.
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

		// Distancia de scroll (offset).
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

		// Duración de transición fluida.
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
		// SECCIÓN: CABECERA Y FONDO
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

		// Color de fondo del contenedor al hacer scroll.
		$element->add_control(
			'venezia_header_bg_color',
			[
				'label'     => esc_html__( 'Sticky Background Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled' => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Desenfoque Glassmorphism.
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
					'{{WRAPPER}}.venezia-header-scrolled' => '-webkit-backdrop-filter: blur({{SIZE}}{{UNIT}}) !important; backdrop-filter: blur({{SIZE}}{{UNIT}}) !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Borde inferior.
		$element->add_control(
			'venezia_header_border_color',
			[
				'label'     => esc_html__( 'Bottom Border Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled' => 'border-bottom-color: {{VALUE}} !important;',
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
					'{{WRAPPER}}.venezia-header-scrolled' => 'border-bottom-width: {{SIZE}}{{UNIT}} !important; border-bottom-style: solid !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Sombra de caja.
		$element->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name'      => 'venezia_header_box_shadow',
				'label'     => esc_html__( 'Box Shadow on Scroll', 'venezia-sticky-header' ),
				'selector'  => '{{WRAPPER}}.venezia-header-scrolled',
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Padding responsive al scrollear (achicar cabecera).
		$element->add_responsive_control(
			'venezia_header_padding',
			[
				'label'      => esc_html__( 'Sticky Padding (Shrink Header)', 'venezia-sticky-header' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}}.venezia-header-scrolled' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Altura mínima responsive al scrollear.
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
					'{{WRAPPER}}.venezia-header-scrolled' => 'min-height: {{SIZE}}{{UNIT}} !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECCIÓN: LOGO AL SCROLLEAR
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

		// Reemplazar imagen por logo alternativo.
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

		// Invertir color con filtro CSS (blanco a negro).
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
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-theme-site-logo img, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-image img, {{WRAPPER}}.venezia-header-scrolled .custom-logo' => 'filter: invert({{SIZE}}%) !important;',
				],
				'description' => esc_html__( 'Inverts logo color with CSS filter (useful to turn white logo to black without uploading another file).', 'venezia-sticky-header' ),
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Brillo de imagen.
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
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-theme-site-logo img, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-image img' => 'filter: brightness({{SIZE}}%) !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Color de relleno si el logo es SVG inline o texto.
		$element->add_control(
			'venezia_logo_svg_color',
			[
				'label'     => esc_html__( 'Logo Color (SVG Fill / Text)', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-theme-site-logo svg path, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-image svg path, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-theme-site-logo svg, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-image svg' => 'fill: {{VALUE}} !important; color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Reducir tamaño del logo al scrollear.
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
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-theme-site-logo img, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-image img, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-theme-site-logo svg, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-image svg' => 'max-height: {{SIZE}}{{UNIT}} !important; width: auto !important;',
				],
				'condition'  => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECCIÓN: MENÚ DE NAVEGACIÓN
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

		// Color de enlaces del menú.
		$element->add_control(
			'venezia_menu_item_color',
			[
				'label'     => esc_html__( 'Menu Link Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu--main a, {{WRAPPER}}.venezia-header-scrolled .e-n-menu .e-n-menu-title-text' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-n-menu' => '--n-menu-title-color-normal: {{VALUE}} !important; --n-menu-dropdown-indicator-color-normal: {{VALUE}} !important; --n-menu-icon-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Color hover de enlaces del menú.
		$element->add_control(
			'venezia_menu_item_hover_color',
			[
				'label'     => esc_html__( 'Menu Link Hover Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item:hover, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu--main a:hover, {{WRAPPER}}.venezia-header-scrolled .e-n-menu .e-n-menu-title:hover .e-n-menu-title-text' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-n-menu' => '--n-menu-title-color-hover: {{VALUE}} !important; --n-menu-dropdown-indicator-color-hover: {{VALUE}} !important; --n-menu-icon-color-hover: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Color enlace activo.
		$element->add_control(
			'venezia_menu_item_active_color',
			[
				'label'     => esc_html__( 'Active Menu Link Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item.elementor-item-active, {{WRAPPER}}.venezia-header-scrolled .e-n-menu .e-n-menu-item.e-active .e-n-menu-title-text' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-n-menu' => '--n-menu-title-color-active: {{VALUE}} !important; --n-menu-dropdown-indicator-color-active: {{VALUE}} !important; --n-menu-icon-color-active: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Color del indicador / subrayado (pointer).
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

		// Color icono menú hamburguesa (móvil).
		$element->add_control(
			'venezia_menu_toggle_color',
			[
				'label'     => esc_html__( 'Mobile Menu Toggle Color (Hamburger)', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-menu-toggle i, {{WRAPPER}}.venezia-header-scrolled .elementor-menu-toggle svg' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Fondo submenú desplegable.
		$element->add_control(
			'venezia_menu_dropdown_bg',
			[
				'label'     => esc_html__( 'Dropdown Submenu Background', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu--dropdown, {{WRAPPER}}.venezia-header-scrolled .elementor-sub-item' => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Color texto submenú desplegable.
		$element->add_control(
			'venezia_menu_dropdown_color',
			[
				'label'     => esc_html__( 'Dropdown Submenu Text Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-sub-item, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu--dropdown a' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECCIÓN: BOTONES AL SCROLLEAR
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

		// Texto del botón.
		$element->add_control(
			'venezia_button_text_color',
			[
				'label'     => esc_html__( 'Button Text Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-button, {{WRAPPER}}.venezia-header-scrolled .elementor-button .elementor-button-text' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Fondo del botón.
		$element->add_control(
			'venezia_button_bg_color',
			[
				'label'     => esc_html__( 'Button Background Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-button' => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Borde del botón.
		$element->add_control(
			'venezia_button_border_color',
			[
				'label'     => esc_html__( 'Button Border Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-button' => 'border-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Hover texto del botón.
		$element->add_control(
			'venezia_button_hover_text_color',
			[
				'label'     => esc_html__( 'Button Hover Text Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-button:hover, {{WRAPPER}}.venezia-header-scrolled .elementor-button:hover .elementor-button-text' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Hover fondo del botón.
		$element->add_control(
			'venezia_button_hover_bg_color',
			[
				'label'     => esc_html__( 'Button Hover Background Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-button:hover' => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Hover borde del botón.
		$element->add_control(
			'venezia_button_hover_border_color',
			[
				'label'     => esc_html__( 'Button Hover Border Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-button:hover' => 'border-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECCIÓN: ICONOS AL SCROLLEAR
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

		// Color de iconos normal.
		$element->add_control(
			'venezia_icon_color',
			[
				'label'     => esc_html__( 'Icon Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon .elementor-icon, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon .elementor-icon i, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon .elementor-icon svg, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon .elementor-icon svg path, {{WRAPPER}}.venezia-header-scrolled .elementor-icon, {{WRAPPER}}.venezia-header-scrolled .elementor-icon i, {{WRAPPER}}.venezia-header-scrolled .elementor-icon svg, {{WRAPPER}}.venezia-header-scrolled .elementor-icon svg path, {{WRAPPER}}.venezia-header-scrolled .elementor-social-icon, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon i' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important; stroke: {{VALUE}} !important;',
					'{{WRAPPER}}.venezia-header-scrolled .acodesign-wishlist-counter-link, {{WRAPPER}}.venezia-header-scrolled .acodesign-wishlist-counter-link svg, {{WRAPPER}}.venezia-header-scrolled .acodesign-wishlist-counter-link svg path' => 'color: {{VALUE}} !important; stroke: {{VALUE}} !important;',
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-woocommerce-menu-cart .elementor-button-icon svg, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-woocommerce-menu-cart .elementor-button-icon svg path' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important;',
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-woocommerce-menu-cart .woocommerce-Price-amount' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Color de iconos hover.
		$element->add_control(
			'venezia_icon_hover_color',
			[
				'label'     => esc_html__( 'Icon Hover Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon:hover .elementor-icon, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon .elementor-icon:hover, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon .elementor-icon:hover i, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon .elementor-icon:hover svg, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon .elementor-icon:hover svg path, {{WRAPPER}}.venezia-header-scrolled .elementor-icon:hover, {{WRAPPER}}.venezia-header-scrolled .elementor-icon:hover i, {{WRAPPER}}.venezia-header-scrolled .elementor-icon:hover svg, {{WRAPPER}}.venezia-header-scrolled .elementor-icon:hover svg path, {{WRAPPER}}.venezia-header-scrolled .elementor-social-icon:hover' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important; stroke: {{VALUE}} !important;',
					'{{WRAPPER}}.venezia-header-scrolled .acodesign-wishlist-counter-link:hover, {{WRAPPER}}.venezia-header-scrolled .acodesign-wishlist-counter-link:hover svg, {{WRAPPER}}.venezia-header-scrolled .acodesign-wishlist-counter-link:hover svg path' => 'color: {{VALUE}} !important; stroke: {{VALUE}} !important;',
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-woocommerce-menu-cart .elementor-menu-cart__toggle_button:hover .elementor-button-icon svg, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-woocommerce-menu-cart .elementor-menu-cart__toggle_button:hover .elementor-button-icon svg path' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important;',
					'{{WRAPPER}}.venezia-header-scrolled .elementor-widget-woocommerce-menu-cart .elementor-menu-cart__toggle_button:hover .woocommerce-Price-amount' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Fondo de iconos (enmarcados).
		$element->add_control(
			'venezia_icon_bg_color',
			[
				'label'     => esc_html__( 'Icon Background Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-icon, {{WRAPPER}}.venezia-header-scrolled .elementor-social-icon' => 'background-color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// ==========================================
		// SECCIÓN: TEXTOS Y TÍTULOS GENERALES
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

		// Color de títulos y textos.
		$element->add_control(
			'venezia_text_color',
			[
				'label'     => esc_html__( 'Headings & Text Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-heading-title, {{WRAPPER}}.venezia-header-scrolled p, {{WRAPPER}}.venezia-header-scrolled span:not(.elementor-button-text):not(.elementor-screen-only), {{WRAPPER}}.venezia-header-scrolled .elementor-text-editor' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Color de otros enlaces generales.
		$element->add_control(
			'venezia_text_links_color',
			[
				'label'     => esc_html__( 'General Links Color', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled a:not(.elementor-item):not(.elementor-button)' => 'color: {{VALUE}} !important;',
				],
				'condition' => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		$element->end_controls_section();
	}
}
