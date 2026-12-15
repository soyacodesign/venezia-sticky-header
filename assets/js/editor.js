/**
 * Venezia — Sticky Header Effects for Elementor - Editor JavaScript
 */
(function($) {
	'use strict';

	var booted = false;

	function boot() {
		if (booted || !window.elementor || !elementor.channels || !elementor.channels.editor) {
			return;
		}
		booted = true;
		setupPreview();
	}

	function setupPreview() {
		/**
		 * Derives the preview state from Elementor element settings.
		 * Editor previews do not carry server-side render attributes.
		 */
		function getPreviewState(settings) {
			var s = settings || {};
			var altLogoUrl = (s.venezia_logo_change_image === 'yes' && s.venezia_logo_scroll_image && s.venezia_logo_scroll_image.url) ? s.venezia_logo_scroll_image.url : '';
			var isPreviewOn = s.venezia_enable_sticky_effects === 'yes' && s.venezia_preview_sticky === 'yes';
			var logoInvert = s.venezia_logo_invert || {};
			var logoBrightness = s.venezia_logo_brightness || {};
			var logoMaxHeight = s.venezia_logo_max_height || {};
			var logoSvgColor = s.venezia_logo_svg_color;
			var hasLogoControls = (logoInvert.size !== undefined && logoInvert.size !== '') ||
				(logoBrightness.size !== undefined && logoBrightness.size !== '') ||
				(logoMaxHeight.size !== undefined && logoMaxHeight.size !== '') ||
				(logoSvgColor !== undefined && logoSvgColor !== '');

			return {
				isPreviewOn: isPreviewOn,
				altLogoUrl: altLogoUrl,
				hasLogoControls: hasLogoControls
			};
		}

		/**
		 * Applies or removes the scrolled preview styles on one header element.
		 */
		function applyPreview(elementId, settings, iframeWin, previewContents, skipIfApplied) {
			if (!elementId || !iframeWin || !previewContents) {
				return;
			}

			var $target = previewContents.find('.elementor-element-' + elementId);
			if (!$target.length) {
				return;
			}

			var headerEl = $target[0];
			var state = getPreviewState(settings);

			// Polling ticks must not re-apply the logo swap on top of an already
			// previewing element; re-apply while a logo control still has no target
			// (Elementor may render the logo widget after the container).
			if (skipIfApplied && state.isPreviewOn && $target.hasClass('venezia-header-scrolled') && $target.hasClass('venezia-sticky-header')) {
				if (!state.hasLogoControls || $target.find('.venezia-logo-target').length) {
					return;
				}
			}

			// Delegate to the frontend public API when available (T3.4).
			if (iframeWin.Venezia && typeof iframeWin.Venezia.preview === 'function') {
				iframeWin.Venezia.preview(headerEl, state.isPreviewOn, state.altLogoUrl, state.hasLogoControls);
				return;
			}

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

			if (state.isPreviewOn) {
				$target.addClass('venezia-header-scrolled');
				if (state.altLogoUrl) {
					var $logo = getFallbackLogo();
					if ($logo.length) {
						if (!$logo.attr('data-venezia-orig-src')) {
							$logo.attr('data-venezia-orig-src', $logo.attr('src'));
						}
						$logo.attr('src', state.altLogoUrl);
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

		/**
		 * Re-applies a saved "Preview in Editor" state when the editor opens or
		 * reloads the preview, so the canvas matches the saved toggle.
		 *
		 * Returns false while the preview DOM is not ready yet (retry), true once
		 * every saved preview target has been processed.
		 */
		function applySavedPreview(skipIfApplied) {
			var previewContents = elementor && elementor.$previewContents;
			if (!previewContents || !previewContents.length) {
				return false;
			}

			var doc = elementor.documents && elementor.documents.getCurrent ? elementor.documents.getCurrent() : null;
			var root = doc && doc.container ? doc.container : null;
			if (!root) {
				return false;
			}

			var iframeWin = previewContents[0].defaultView || window;
			var stack = [root];
			var candidates = 0;
			var applied = 0;

			while (stack.length) {
				var container = stack.pop();
				if (!container) {
					continue;
				}

				var settingsModel = container.settings;
				var settings = (settingsModel && settingsModel.attributes) ? settingsModel.attributes : null;
				if (settings && container.id && settings.venezia_enable_sticky_effects === 'yes' && settings.venezia_preview_sticky === 'yes') {
					candidates++;
					if (previewContents.find('.elementor-element-' + container.id).length) {
						applyPreview(container.id, settings, iframeWin, previewContents, !!skipIfApplied);
						applied++;
					}
				}

				var children = container.children;
				if (children) {
					var list = Array.isArray(children) ? children : (children.models || []);
					for (var i = 0; i < list.length; i++) {
						stack.push(list[i]);
					}
				}
			}

			return applied >= candidates;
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

			// $previewContents[0] is the preview Document, so defaultView is its window.
			var iframeWin = previewContents[0].defaultView || window;
			applyPreview(changedElement.id, settings, iframeWin, previewContents, false);

			// Elementor can re-render inner widgets right after a control change,
			// dropping the classes added to the logo: re-apply once it settles.
			var reapply = function() {
				var current = elementor && elementor.$previewContents;
				if (!current || !current.length) {
					return;
				}
				var model = changedElement.settings;
				var attrs = (model && model.attributes) ? model.attributes : settings;
				if (attrs.venezia_enable_sticky_effects === 'yes' && attrs.venezia_preview_sticky === 'yes') {
					applyPreview(changedElement.id, attrs, current[0].defaultView || window, current, true);
				}
			};
			window.setTimeout(reapply, 150);
			window.setTimeout(reapply, 500);
		});

		// The preview may already be loaded when this script attaches, and Elementor
		// can replace the preview DOM after preview:loaded (attach-preview), wiping
		// the classes. Keep checking for a while so the saved state survives any
		// late re-render; applyPreview skips work already done.
		var watchTicks = 0;
		var watchTimer = null;

		function watchPreview() {
			watchTimer = null;
			applySavedPreview(true);
			watchTicks++;
			if (watchTicks < 200) {
				watchTimer = window.setTimeout(watchPreview, 300);
			}
		}

		function restartWatch() {
			if (watchTimer) {
				window.clearTimeout(watchTimer);
				watchTimer = null;
			}
			watchTicks = 0;
			window.setTimeout(watchPreview, 300);
		}

		if (typeof elementor.on === 'function') {
			elementor.on('preview:loaded', function() {
				applySavedPreview(false);
				restartWatch();
			});
		}

		restartWatch();
	}

	$(window).on('elementor:init', boot);
	boot();

	// Safety net for script-order races: the event may have fired before this
	// file executed, or the editor globals may appear right after it.
	var bootAttempts = 0;
	(function waitForEditor() {
		boot();
		if (booted || ++bootAttempts > 200) {
			return;
		}
		window.setTimeout(waitForEditor, 200);
	})();
})(jQuery);
