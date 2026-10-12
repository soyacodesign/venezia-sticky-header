/**
 * Venezia — Sticky Header Effects for Elementor - Editor JavaScript
 */
(function($) {
	'use strict';

	$(window).on('elementor:init', function() {
		if (!window.elementor) {
			return;
		}

		// Escuchar cambios de controles en el panel de Elementor
		elementor.channels.editor.on('change', function(view) {
			var changedElement = view.container;
			if (!changedElement) {
				return;
			}

			var settings = changedElement.settings.attributes;
			var previewIframe = elementor.$previewContents;
			if (!previewIframe || !previewIframe.length) {
				return;
			}

			var elementId = changedElement.id;
			var $target = previewIframe.find('.elementor-element-' + elementId);
			if (!$target.length) {
				return;
			}

			if (settings.venezia_enable_sticky_effects === 'yes' && settings.venezia_preview_sticky === 'yes') {
				// Solo activar si el switch de vista previa está encendido explícitamente
				$target.addClass('venezia-header-scrolled');

				// Previsualizar logo alternativo si se configuró
				if (settings.venezia_logo_change_image === 'yes' && settings.venezia_logo_scroll_image && settings.venezia_logo_scroll_image.url) {
					var $logo = $target.find('.elementor-widget-theme-site-logo img, .elementor-widget-image img, a.custom-logo-link img');
					if ($logo.length) {
						if (!$logo.attr('data-venezia-orig-src')) {
							$logo.attr('data-venezia-orig-src', $logo.attr('src'));
						}
						$logo.attr('src', settings.venezia_logo_scroll_image.url);
					}
				}
			} else {
				// Por defecto en el editor, mantener en estado normal arriba
				$target.removeClass('venezia-header-scrolled');

				// Restaurar logo original
				var $logo = $target.find('.elementor-widget-theme-site-logo img, .elementor-widget-image img, a.custom-logo-link img');
				if ($logo.length && $logo.attr('data-venezia-orig-src')) {
					$logo.attr('src', $logo.attr('data-venezia-orig-src'));
				}
			}
		});
	});
})(jQuery);
