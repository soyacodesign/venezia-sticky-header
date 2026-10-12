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

			var headerEl = $target[0];
			var iframeWin = previewIframe[0].contentWindow || window;
			var altLogoUrl = (settings.venezia_logo_change_image === 'yes' && settings.venezia_logo_scroll_image && settings.venezia_logo_scroll_image.url) ? settings.venezia_logo_scroll_image.url : '';

			var isPreviewOn = settings.venezia_enable_sticky_effects === 'yes' && settings.venezia_preview_sticky === 'yes';

			// Delegar vista previa limpia a la API pública de frontend si está disponible (T3.4)
			if (iframeWin.Venezia && typeof iframeWin.Venezia.preview === 'function') {
				iframeWin.Venezia.preview(headerEl, isPreviewOn, altLogoUrl);
			} else {
				if (isPreviewOn) {
					$target.addClass('venezia-header-scrolled');
					if (altLogoUrl) {
						var $logo = $target.find('.elementor-widget-theme-site-logo img, .elementor-widget-image img, a.custom-logo-link img');
						if ($logo.length) {
							if (!$logo.attr('data-venezia-orig-src')) {
								$logo.attr('data-venezia-orig-src', $logo.attr('src'));
							}
							$logo.attr('src', altLogoUrl);
						}
					}
				} else {
					$target.removeClass('venezia-header-scrolled');
					var $logoReset = $target.find('.elementor-widget-theme-site-logo img, .elementor-widget-image img, a.custom-logo-link img');
					if ($logoReset.length && $logoReset.attr('data-venezia-orig-src')) {
						$logoReset.attr('src', $logoReset.attr('data-venezia-orig-src'));
					}
				}
			}
		});
	});
})(jQuery);
