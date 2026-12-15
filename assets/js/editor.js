/**
 * Venezia — Sticky Header Effects for Elementor - Editor JavaScript
 */
(function($) {
	'use strict';

	$(window).on('elementor:init', function() {
		if (!window.elementor) {
			return;
		}

		// Listen for control changes in the Elementor panel.
		elementor.channels.editor.on('change', function(view) {
			var changedElement = view && view.container;
			if (!changedElement) {
				return;
			}

			var settingsModel = changedElement.settings;
			var settings = (settingsModel && settingsModel.attributes) ? settingsModel.attributes : {};

			var previewContents = elementor.$previewContents;
			if (!previewContents || !previewContents.length) {
				return;
			}

			var elementId = changedElement.id;
			var $target = previewContents.find('.elementor-element-' + elementId);
			if (!$target.length) {
				return;
			}

			var headerEl = $target[0];

			// $previewContents[0] is the preview Document, so defaultView is its window.
			var iframeWin = previewContents[0].defaultView || window;
			var altLogoUrl = (settings.venezia_logo_change_image === 'yes' && settings.venezia_logo_scroll_image && settings.venezia_logo_scroll_image.url) ? settings.venezia_logo_scroll_image.url : '';

			var isPreviewOn = settings.venezia_enable_sticky_effects === 'yes' && settings.venezia_preview_sticky === 'yes';

			// Editor previews do not carry server-side render attributes, so derive
			// the logo control flags from the settings model instead.
			var logoInvert = settings.venezia_logo_invert || {};
			var logoBrightness = settings.venezia_logo_brightness || {};
			var logoMaxHeight = settings.venezia_logo_max_height || {};
			var logoSvgColor = settings.venezia_logo_svg_color;
			var hasLogoControls = (logoInvert.size !== undefined && logoInvert.size !== '') ||
				(logoBrightness.size !== undefined && logoBrightness.size !== '') ||
				(logoMaxHeight.size !== undefined && logoMaxHeight.size !== '') ||
				(logoSvgColor !== undefined && logoSvgColor !== '');

			// Delegate to the frontend public API when available (T3.4).
			if (iframeWin.Venezia && typeof iframeWin.Venezia.preview === 'function') {
				iframeWin.Venezia.preview(headerEl, isPreviewOn, altLogoUrl, hasLogoControls);
			} else {
				var getFallbackLogo = function() {
					if (iframeWin.Venezia && typeof iframeWin.Venezia.getLogoImg === 'function') {
						var img = iframeWin.Venezia.getLogoImg(headerEl);
						return img ? $(img) : $();
					}
					var $logo = $target.find('.elementor-widget-theme-site-logo img');
					if ($logo.length) return $logo;
					$logo = $target.find('a.custom-logo-link img, img.custom-logo');
					if ($logo.length) return $logo;
					var $candidates = $target.find('.elementor-widget-image img');
					for (var i = 0; i < $candidates.length; i++) {
						var $candidate = $($candidates[i]);
						if (!$candidate.closest('.e-n-menu, .elementor-widget-n-menu, .elementor-nav-menu, .elementor-nav-menu--dropdown, .elementor-menu-cart, .e-off-canvas').length) {
							return $candidate;
						}
					}
					return $();
				};

				if (isPreviewOn) {
					$target.addClass('venezia-header-scrolled');
					if (altLogoUrl) {
						var $logo = getFallbackLogo();
						if ($logo.length) {
							if (!$logo.attr('data-venezia-orig-src')) {
								$logo.attr('data-venezia-orig-src', $logo.attr('src'));
							}
							$logo.attr('src', altLogoUrl);
						}
					}
				} else {
					$target.removeClass('venezia-header-scrolled');
					var $logoReset = getFallbackLogo();
					if ($logoReset.length && $logoReset.attr('data-venezia-orig-src')) {
						$logoReset.attr('src', $logoReset.attr('data-venezia-orig-src'));
					}
				}
			}
		});
	});
})(jQuery);
