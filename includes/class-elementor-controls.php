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
				'label'        => esc_html__( 'Habilitar Efectos al Scroll', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'No', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Aplica los cambios de estilo únicamente cuando se haga scroll hacia abajo.', 'venezia-sticky-header' ),
			]
		);

		// Switcher para vista previa en el editor.
		$element->add_control(
			'venezia_preview_sticky',
			[
				'label'        => esc_html__( '👁️ Vista Previa en Editor', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Activo', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'Normal', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Activa temporalmente la apariencia de scroll en el editor para previsualizar los colores.', 'venezia-sticky-header' ),
				'condition'    => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Fijar cabecera automáticamente.
		$element->add_control(
			'venezia_make_sticky',
			[
				'label'        => esc_html__( 'Fijar Cabecera (Sticky Header)', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'No', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => 'yes',
				'description'  => esc_html__( 'Mantiene la cabecera fija arriba en pantalla.', 'venezia-sticky-header' ),
				'condition'    => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Ocultar al bajar / Mostrar al subir (Hide on Scroll Down).
		$element->add_control(
			'venezia_hide_on_scroll',
			[
				'label'        => esc_html__( 'Ocultar al Bajar / Mostrar al Subir', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'No', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Oculta la cabecera automáticamente al deslizar hacia abajo y la revela al deslizar hacia arriba.', 'venezia-sticky-header' ),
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
				'label'       => esc_html__( 'Punto de Inicio Sticky (px)', 'venezia-sticky-header' ),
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
				'description' => esc_html__( 'Distancia de scroll necesaria antes de que la cabecera se fije arriba.', 'venezia-sticky-header' ),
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
				'label'       => esc_html__( 'Desactivar Sticky en', 'venezia-sticky-header' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => [
					'desktop' => esc_html__( 'Escritorio (Desktop)', 'venezia-sticky-header' ),
					'tablet'  => esc_html__( 'Tableta (Tablet)', 'venezia-sticky-header' ),
					'mobile'  => esc_html__( 'Móvil (Mobile)', 'venezia-sticky-header' ),
				],
				'default'     => [],
				'label_block' => true,
				'description' => esc_html__( 'Selecciona los dispositivos donde la cabecera no debe fijarse.', 'venezia-sticky-header' ),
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
				'label'       => esc_html__( 'Distancia de Scroll para Activar (px)', 'venezia-sticky-header' ),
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
				'description' => esc_html__( 'Píxeles de scroll hacia abajo necesarios antes de activar los colores y efectos.', 'venezia-sticky-header' ),
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Duración de transición fluida.
		$element->add_control(
			'venezia_transition_duration',
			[
				'label'      => esc_html__( 'Duración de Transición (segundos)', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Cabecera y Fondo al Scrollear', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Fondo Sticky', 'venezia-sticky-header' ),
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
				'label'      => esc_html__( 'Desenfoque / Blur (Glassmorphism)', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color Borde Inferior', 'venezia-sticky-header' ),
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
				'label'      => esc_html__( 'Grosor Borde Inferior (px)', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Sombra al Scrollear', 'venezia-sticky-header' ),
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
				'label'      => esc_html__( 'Padding Sticky (Achicar Cabecera)', 'venezia-sticky-header' ),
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
				'label'      => esc_html__( 'Altura Mínima Sticky (px)', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Logo al Scrollear', 'venezia-sticky-header' ),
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
				'label'        => esc_html__( 'Cambiar Imagen de Logo al Scrollear', 'venezia-sticky-header' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Sí', 'venezia-sticky-header' ),
				'label_off'    => esc_html__( 'No', 'venezia-sticky-header' ),
				'return_value' => 'yes',
				'default'      => '',
				'description'  => esc_html__( 'Muestra un archivo de logo diferente cuando se hace scroll (ej. versión oscura para fondo claro).', 'venezia-sticky-header' ),
				'condition'    => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		$element->add_control(
			'venezia_logo_scroll_image',
			[
				'label'       => esc_html__( 'Logo Alternativo para Scroll', 'venezia-sticky-header' ),
				'type'        => Controls_Manager::MEDIA,
				'default'     => [
					'url' => '',
				],
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
					'venezia_logo_change_image'     => 'yes',
				],
				'description' => esc_html__( 'Sube o selecciona el logo que se mostrará al hacer scroll.', 'venezia-sticky-header' ),
			]
		);

		// Invertir color con filtro CSS (blanco a negro).
		$element->add_control(
			'venezia_logo_invert',
			[
				'label'       => esc_html__( 'Invertir Color de Logo (%)', 'venezia-sticky-header' ),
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
				'description' => esc_html__( 'Útil si el logo es blanco y quieres que se vuelva negro (100%) sin subir otra imagen.', 'venezia-sticky-header' ),
				'condition'   => [
					'venezia_enable_sticky_effects' => 'yes',
				],
			]
		);

		// Brillo de imagen.
		$element->add_control(
			'venezia_logo_brightness',
			[
				'label'      => esc_html__( 'Brillo del Logo (%)', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color Logo (SVG Relleno / Texto)', 'venezia-sticky-header' ),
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
				'label'      => esc_html__( 'Altura Máxima del Logo Sticky (px)', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Menú de Navegación al Scrollear', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Enlaces del Menú', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu--main a, {{WRAPPER}}.venezia-header-scrolled .e-n-menu .e-n-menu-item-title' => 'color: {{VALUE}} !important;',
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
				'label'     => esc_html__( 'Color Enlaces al Pasar Ratón (Hover)', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item:hover, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu--main a:hover, {{WRAPPER}}.venezia-header-scrolled .e-n-menu .e-n-menu-item-title:hover' => 'color: {{VALUE}} !important;',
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
				'label'     => esc_html__( 'Color Enlace Activo', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item.elementor-item-active, {{WRAPPER}}.venezia-header-scrolled .e-n-menu .e-n-menu-item.e-active .e-n-menu-item-title' => 'color: {{VALUE}} !important;',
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
				'label'     => esc_html__( 'Color de Subrayado / Puntero', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item:before, {{WRAPPER}}.venezia-header-scrolled .elementor-nav-menu .elementor-item:after' => 'background-color: {{VALUE}} !important; border-color: {{VALUE}} !important;',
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
				'label'     => esc_html__( 'Color Icono Menú Móvil (Hamburguesa)', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Fondo Submenú Desplegable', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color Texto en Submenú', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Botones al Scrollear', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Texto del Botón', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Fondo del Botón', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Borde del Botón', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Texto Hover del Botón', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Fondo Hover del Botón', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Borde Hover del Botón', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Iconos al Scrollear', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Iconos', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-icon, {{WRAPPER}}.venezia-header-scrolled .elementor-icon i, {{WRAPPER}}.venezia-header-scrolled .elementor-icon svg, {{WRAPPER}}.venezia-header-scrolled .elementor-social-icon, {{WRAPPER}}.venezia-header-scrolled .elementor-widget-icon i' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important; stroke: {{VALUE}} !important;',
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
				'label'     => esc_html__( 'Color de Iconos al Pasar Ratón (Hover)', 'venezia-sticky-header' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}}.venezia-header-scrolled .elementor-icon:hover, {{WRAPPER}}.venezia-header-scrolled .elementor-icon:hover i, {{WRAPPER}}.venezia-header-scrolled .elementor-icon:hover svg, {{WRAPPER}}.venezia-header-scrolled .elementor-social-icon:hover' => 'color: {{VALUE}} !important; fill: {{VALUE}} !important; stroke: {{VALUE}} !important;',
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
				'label'     => esc_html__( 'Color de Fondo del Icono', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Textos y Títulos al Scrollear', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Títulos y Textos', 'venezia-sticky-header' ),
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
				'label'     => esc_html__( 'Color de Otros Enlaces Generales', 'venezia-sticky-header' ),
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
