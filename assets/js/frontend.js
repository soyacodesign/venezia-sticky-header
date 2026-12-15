/**
 * Venezia — Sticky Header Effects for Elementor - Frontend JavaScript
 * High performance Vanilla JS with requestAnimationFrame & centralized passive listener.
 */
(function() {
	'use strict';

	var registeredHeaders = [];
	var ticking = false;
	var lastScrollY = window.pageYOffset || document.documentElement.scrollTop || 0;

	// Breakpoints are localized from Elementor's breakpoint manager (with the
	// standard defaults as fallback). The matching CSS rules are also generated
	// from the same values in includes/class-assets.php.
	var veneziaBreakpoints = (window.veneziaBreakpoints && typeof window.veneziaBreakpoints === 'object') ? window.veneziaBreakpoints : null;
	var BP_MOBILE_MAX = veneziaBreakpoints ? (parseInt(veneziaBreakpoints.mobile, 10) || 767) : 767;
	var BP_TABLET_MAX = veneziaBreakpoints ? (parseInt(veneziaBreakpoints.tablet, 10) || 1024) : 1024;
	if (BP_TABLET_MAX <= BP_MOBILE_MAX) {
		BP_TABLET_MAX = BP_MOBILE_MAX + 1;
	}
	var BP_TABLET_MIN = BP_MOBILE_MAX + 1;
	var BP_DESKTOP_MIN = BP_TABLET_MAX + 1;

	var MQ_DESKTOP = window.matchMedia ? window.matchMedia('(min-width: ' + BP_DESKTOP_MIN + 'px)') : null;
	var MQ_TABLET = window.matchMedia ? window.matchMedia('(min-width: ' + BP_TABLET_MIN + 'px) and (max-width: ' + BP_TABLET_MAX + 'px)') : null;
	var MQ_MOBILE = window.matchMedia ? window.matchMedia('(max-width: ' + BP_MOBILE_MAX + 'px)') : null;

	/**
	 * Resolves the active Elementor breakpoint (desktop, tablet or mobile).
	 */
	function getViewportDevice() {
		if (MQ_DESKTOP && MQ_DESKTOP.matches) {
			return 'desktop';
		}
		if (MQ_TABLET && MQ_TABLET.matches) {
			return 'tablet';
		}
		if (MQ_MOBILE && MQ_MOBILE.matches) {
			return 'mobile';
		}

		var width = window.innerWidth || document.documentElement.clientWidth || 0;
		if (width >= BP_DESKTOP_MIN) {
			return 'desktop';
		}
		if (width >= BP_TABLET_MIN) {
			return 'tablet';
		}
		return 'mobile';
	}

	/**
	 * Parses an integer data attribute, falling back only when it is missing or
	 * invalid. `0` is a valid value and must never be replaced by the default.
	 */
	function getIntAttribute(element, name, fallback) {
		var raw = element.getAttribute(name);
		if (raw === null || raw === '') {
			return fallback;
		}

		var value = parseInt(raw, 10);
		return isNaN(value) ? fallback : value;
	}

	/**
	 * Computes total reserved block size for the header.
	 */
	function getReservedHeight(header) {
		var rect = header.getBoundingClientRect();
		var style = window.getComputedStyle(header);
		var marginTop = parseFloat(style.marginTop) || 0;
		var marginBottom = parseFloat(style.marginBottom) || 0;
		return rect.height + marginTop + marginBottom;
	}

	/**
	 * Creates or updates spacer element or fallback compensation to avoid layout jump (CLS = 0).
	 *
	 * Order is read-then-write on purpose: every measurement happens before the
	 * first DOM mutation. The reserved height is always the natural in-flow height,
	 * never the scrolled (shrunk) height, otherwise the page content shifts.
	 */
	function ensureSpacer(entry) {
		var header = entry.header;
		var parent = header.parentElement;
		if (!parent) {
			return;
		}

		var parentStyle = window.getComputedStyle(parent);
		var parentDisplay = parentStyle.display || '';
		var flexDirection = parentStyle.flexDirection || '';
		var parentPaddingTop = parseFloat(parentStyle.paddingTop) || 0;

		var isBlockLayout = (parentDisplay === 'block' || parentDisplay === 'flow-root' || parentDisplay === 'list-item');
		var isFlexColumn = (parentDisplay.indexOf('flex') !== -1 && flexDirection.indexOf('column') === 0);

		var isStuck = header.classList.contains('venezia-is-sticky');
		var isShrunk = header.classList.contains('venezia-header-scrolled');

		// While stuck or shrunk the live height is polluted: reuse the cached
		// natural height. In normal flow it is safe (and more accurate) to measure.
		var height = (isStuck || isShrunk) ? (entry.naturalHeight || getReservedHeight(header)) : getReservedHeight(header);
		entry.naturalHeight = height;

		if (isBlockLayout || isFlexColumn) {
			// Sibling spacer is safe.
			if (!entry.spacer) {
				var spacer = document.createElement('div');
				spacer.className = 'venezia-sticky-spacer';
				header.parentNode.insertBefore(spacer, header.nextSibling);
				entry.spacer = spacer;

				if (window.ResizeObserver) {
					var ro = new ResizeObserver(function() {
						onHeaderResize(entry);
					});
					ro.observe(header);
					entry.resizeObserver = ro;
				}
			}
			entry.spacer.style.height = height + 'px';
			return;
		}

		// Sibling spacer would break flex-row/grid layout. Compensate next sibling or parent.
		var nextElem = header.nextElementSibling;
		if (nextElem && !nextElem.classList.contains('venezia-sticky-spacer')) {
			if (entry.compensatedElement !== nextElem) {
				entry.compensatedElement = nextElem;
				entry.originalMarginBlockStart = nextElem.style.marginBlockStart || '';
			}
			nextElem.style.marginBlockStart = height + 'px';
			return;
		}

		if (entry.compensatedParent !== parent) {
			entry.compensatedParent = parent;
			entry.originalPaddingTop = parent.style.paddingTop || '';
			entry.originalPaddingTopBase = parentPaddingTop;
		}
		parent.style.paddingTop = (entry.originalPaddingTopBase + height) + 'px';
	}

	/**
	 * ResizeObserver callback. Never follows the scrolled (shrunk) height: the
	 * spacer only reserves the natural in-flow height.
	 */
	function onHeaderResize(entry) {
		if (entry.isStickyActive || entry.isScrolled) {
			return;
		}

		var height = getReservedHeight(entry.header);
		if (!height) {
			return;
		}

		entry.naturalHeight = height;
		if (entry.spacer) {
			entry.spacer.style.height = height + 'px';
		}
	}

	/**
	 * Re-measures the natural height (and, optionally, the natural top position)
	 * while temporary state classes are stripped. Only used on resize, never
	 * inside the scroll loop.
	 */
	function refreshNaturalHeight(entry, measureTop, currentScrollY) {
		var header = entry.header;
		var scrollY = typeof currentScrollY === 'number' ? currentScrollY : (window.pageYOffset || document.documentElement.scrollTop || 0);
		var hadSticky = header.classList.contains('venezia-is-sticky');
		var hadScrolled = header.classList.contains('venezia-header-scrolled');
		var hadHidden = header.classList.contains('venezia-header-hidden');
		var hadTransparent = header.classList.contains('venezia-transparent-header');

		header.classList.remove('venezia-is-sticky');
		header.classList.remove('venezia-header-scrolled');
		header.classList.remove('venezia-header-hidden');
		header.classList.remove('venezia-transparent-header');

		entry.naturalHeight = getReservedHeight(header);

		if (measureTop) {
			entry.initialTop = Math.round(header.getBoundingClientRect().top + scrollY);
		}

		if (hadTransparent) {
			header.classList.add('venezia-transparent-header');
		}
		if (hadSticky) {
			header.classList.add('venezia-is-sticky');
		}
		if (hadScrolled) {
			header.classList.add('venezia-header-scrolled');
		}
		if (hadHidden) {
			header.classList.add('venezia-header-hidden');
		}

		// Undo any scroll anchoring shift caused by removing the fixed state.
		var shiftedY = window.pageYOffset || document.documentElement.scrollTop || 0;
		if (Math.abs(shiftedY - scrollY) > 1) {
			window.scrollTo(0, scrollY);
		}

		return entry.naturalHeight;
	}

	function removeSpacer(entry) {
		if (entry.spacer && entry.spacer.parentNode) {
			entry.spacer.parentNode.removeChild(entry.spacer);
			entry.spacer = null;
		}
		if (entry.resizeObserver) {
			entry.resizeObserver.disconnect();
			entry.resizeObserver = null;
		}
		if (entry.compensatedElement) {
			entry.compensatedElement.style.marginBlockStart = entry.originalMarginBlockStart || '';
			entry.compensatedElement = null;
			entry.originalMarginBlockStart = '';
		}
		if (entry.compensatedParent) {
			entry.compensatedParent.style.paddingTop = entry.originalPaddingTop || '';
			entry.compensatedParent = null;
			entry.originalPaddingTop = '';
			entry.originalPaddingTopBase = 0;
		}
	}

	/**
	 * Find the header logo element using strict priority order.
	 * Avoids matching images nested inside menus, mega menus, or cart widgets.
	 */
	function getLogoImg(scope) {
		if (!scope) {
			return null;
		}

		// 1. Dedicated Elementor site logo widget
		var logo = scope.querySelector('.elementor-widget-theme-site-logo img');
		if (logo) {
			return logo;
		}

		// 2. Standard WordPress custom logo links or classes
		logo = scope.querySelector('a.custom-logo-link img, img.custom-logo');
		if (logo) {
			return logo;
		}

		// 3. Fallback: general image widget, excluding any image inside menus or carts
		var candidates = scope.querySelectorAll('.elementor-widget-image img');
		for (var i = 0; i < candidates.length; i++) {
			var img = candidates[i];
			if (typeof img.closest === 'function') {
				if (!img.closest('.e-n-menu, .elementor-widget-n-menu, .elementor-nav-menu, .elementor-nav-menu--dropdown, .elementor-menu-cart, .e-off-canvas')) {
					return img;
				}
			} else {
				return img;
			}
		}

		return null;
	}

	/**
	 * Find an inline SVG logo using the same priority and menu exclusions.
	 */
	function getLogoSvg(scope) {
		if (!scope) {
			return null;
		}

		var svg = scope.querySelector('.elementor-widget-theme-site-logo svg');
		if (svg) {
			return svg;
		}

		svg = scope.querySelector('a.custom-logo-link svg, svg.custom-logo');
		if (svg) {
			return svg;
		}

		var candidates = scope.querySelectorAll('.elementor-widget-image svg');
		for (var i = 0; i < candidates.length; i++) {
			var candidate = candidates[i];
			if (typeof candidate.closest === 'function') {
				if (!candidate.closest('.e-n-menu, .elementor-widget-n-menu, .elementor-nav-menu, .elementor-nav-menu--dropdown, .elementor-menu-cart, .e-off-canvas')) {
					return candidate;
				}
			} else {
				return candidate;
			}
		}

		return null;
	}

	/**
	 * Preloads the alternate logo after page load/idle so it does not compete
	 * with LCP images on slow connections.
	 */
	function scheduleAltLogoPreload(url) {
		if (!url) {
			return;
		}

		var preload = function() {
			var img = new Image();
			img.src = url;
		};

		var afterLoad = function() {
			if (typeof window.requestIdleCallback === 'function') {
				window.requestIdleCallback(preload, { timeout: 3000 });
			} else {
				window.setTimeout(preload, 200);
			}
		};

		if (document.readyState === 'complete') {
			afterLoad();
		} else {
			window.addEventListener('load', afterLoad, { passive: true });
		}
	}

	/**
	 * Toggle logo swap smoothly with data attributes.
	 */
	function setLogoState(entry, isScrolled) {
		// Cancel any pending swap so rapid threshold crossings cannot leave the
		// alternate logo behind (e.g. at scrollY = 0).
		if (entry.logoTimer) {
			clearTimeout(entry.logoTimer);
			entry.logoTimer = null;
		}

		if (!entry.logoImg) {
			return;
		}

		if (isScrolled) {
			if (!entry.altLogoUrl) {
				return;
			}

			if (!entry.logoImg.getAttribute('data-venezia-orig-src')) {
				entry.logoImg.setAttribute('data-venezia-orig-src', entry.logoImg.currentSrc || entry.logoImg.src);
				var srcset = entry.logoImg.getAttribute('srcset');
				if (srcset) {
					entry.logoImg.setAttribute('data-venezia-orig-srcset', srcset);
				}
			}
			entry.logoImg.style.opacity = '0.3';
			entry.logoTimer = setTimeout(function() {
				entry.logoTimer = null;
				entry.logoImg.src = entry.altLogoUrl;
				entry.logoImg.removeAttribute('srcset');
				entry.logoImg.style.opacity = '1';
			}, 100);
		} else {
			var origSrc = entry.logoImg.getAttribute('data-venezia-orig-src');
			var origSrcset = entry.logoImg.getAttribute('data-venezia-orig-srcset');
			if (origSrc) {
				entry.logoImg.style.opacity = '0.3';
				entry.logoTimer = setTimeout(function() {
					entry.logoTimer = null;
					entry.logoImg.src = origSrc;
					if (origSrcset) {
						entry.logoImg.setAttribute('srcset', origSrcset);
					}
					entry.logoImg.style.opacity = '1';
				}, 100);
			}
		}
	}

	/**
	 * Update single header on scroll.
	 */
	function evaluateHeader(entry, currentScrollY, scrollDiff, viewportDevice) {
		var header = entry.header;
		var offset = entry.offset;
		var startOffset = entry.startOffset;
		var isMakeSticky = entry.isMakeSticky;
		var isHideOnScroll = entry.isHideOnScroll;
		var isDisabled = header.classList.contains('venezia-off-' + viewportDevice);
		// Elementor Pro Sticky already fixes the header and reserves space with its
		// own clone: never double-position it, keep only the scroll style effects.
		var usesElementorSticky = header.classList.contains('elementor-sticky');

		// 1. Sticky position & spacer (F3 start offset & T1.2 CLS)
		if (isMakeSticky && !isDisabled && !usesElementorSticky) {
			var triggerPoint = entry.initialTop + startOffset;
			var shouldBeSticky = currentScrollY > triggerPoint;
			if (shouldBeSticky !== entry.isStickyActive) {
				entry.isStickyActive = shouldBeSticky;
				if (shouldBeSticky) {
					// Compensate while the header is still in flow (read -> write).
					if (!entry.isTransparent) {
						ensureSpacer(entry);
					}
					header.classList.add('venezia-is-sticky');
				} else {
					header.classList.remove('venezia-is-sticky');
					header.classList.remove('venezia-header-hidden');
					if (!entry.isTransparent) {
						removeSpacer(entry);
					}
				}
			}
		} else if (entry.isStickyActive || header.classList.contains('venezia-is-sticky')) {
			// Sticky disabled for this viewport: drop positioning and inline compensation.
			entry.isStickyActive = false;
			header.classList.remove('venezia-is-sticky');
			header.classList.remove('venezia-header-hidden');
			if (!entry.isTransparent) {
				removeSpacer(entry);
			}
		}

		// 2. Scrolled styles (effects & color changes)
		var shouldHaveEffects = currentScrollY > offset;
		if (shouldHaveEffects !== entry.isScrolled) {
			entry.isScrolled = shouldHaveEffects;
			if (shouldHaveEffects) {
				header.classList.add('venezia-header-scrolled');
				setLogoState(entry, true);
			} else {
				header.classList.remove('venezia-header-scrolled');
				setLogoState(entry, false);
			}
		}

		// 3. Hide on scroll down / reveal on scroll up (F1)
		if (isHideOnScroll && entry.isStickyActive) {
			if (scrollDiff > 5 && currentScrollY > offset + 60) {
				// Scrolling down -> hide
				header.classList.add('venezia-header-hidden');
			} else if (scrollDiff < -5) {
				// Scrolling up -> reveal
				header.classList.remove('venezia-header-hidden');
			}
		} else if (!entry.isStickyActive) {
			header.classList.remove('venezia-header-hidden');
		}
	}

	/**
	 * Current scroll position clamped to the document range: iOS Safari can
	 * report negative values or values past the bottom while rubber-banding.
	 */
	function getClampedScrollY() {
		var y = window.pageYOffset || document.documentElement.scrollTop || 0;
		var doc = document.documentElement;
		var body = document.body;
		var max = Math.max(doc.scrollHeight || 0, body ? (body.scrollHeight || 0) : 0) - window.innerHeight;

		if (y < 0) {
			return 0;
		}
		if (max > 0 && y > max) {
			return max;
		}
		return y;
	}

	/**
	 * Centralized scroll loop running via rAF (T2.1).
	 */
	function onScrollFrame() {
		var currentScrollY = getClampedScrollY();
		var scrollDiff = currentScrollY - lastScrollY;
		var viewportDevice = getViewportDevice();

		for (var i = 0; i < registeredHeaders.length; i++) {
			evaluateHeader(registeredHeaders[i], currentScrollY, scrollDiff, viewportDevice);
		}

		lastScrollY = currentScrollY;
		ticking = false;
	}

	function requestTick() {
		if (!registeredHeaders.length) {
			return;
		}
		if (!ticking) {
			window.requestAnimationFrame(onScrollFrame);
			ticking = true;
		}
	}

	/**
	 * Scans DOM for headers and registers them.
	 */
	function initVeneziaHeaders() {
		var elements = document.querySelectorAll('.venezia-sticky-header');
		if (!elements.length) {
			return;
		}

		elements.forEach(function(header) {
			if (header._veneziaRegistered) {
				return;
			}
			header._veneziaRegistered = true;

			// Elementor's sticky clone duplicates the header markup and its classes:
			// registering it would pin the placeholder and add a second spacer.
			if (header.classList.contains('elementor-sticky__spacer')) {
				return;
			}

			var offset = getIntAttribute(header, 'data-venezia-offset', 50);
			var startOffset = getIntAttribute(header, 'data-venezia-start-offset', 0);
			var altLogoUrl = header.getAttribute('data-venezia-logo-alt');
			var hasLogoFilter = header.getAttribute('data-venezia-logo-filter') === 'yes';
			var isMakeSticky = header.getAttribute('data-venezia-make-sticky') === 'yes';
			var isHideOnScroll = header.getAttribute('data-venezia-hide-scroll') === 'yes';
			var isTransparent = header.getAttribute('data-venezia-transparent') === 'yes' || header.classList.contains('venezia-transparent-header');

			// Always tag the resolved logo: CSS rules only exist when the matching
			// logo controls are set, and this keeps working with cached markup.
			var logoImg = getLogoImg(header);
			if (logoImg) {
				logoImg.classList.add('venezia-logo-target');
				if (hasLogoFilter) {
					logoImg.classList.add('venezia-logo-filter');
				}
			}
			var logoSvg = getLogoSvg(header);
			if (logoSvg) {
				logoSvg.classList.add('venezia-logo-target');
			}
			if (altLogoUrl) {
				scheduleAltLogoPreload(altLogoUrl);
			}

			var currentScrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
			var initialTop = 0;
			var naturalHeight = 0;

			if (isTransparent) {
				header.classList.remove('venezia-transparent-header');
				initialTop = Math.round(header.getBoundingClientRect().top + currentScrollY);
				naturalHeight = getReservedHeight(header);
				header.classList.add('venezia-transparent-header');
				header.style.setProperty('--venezia-transparent-top', initialTop + 'px');
			} else {
				var rect = header.getBoundingClientRect();
				initialTop = Math.round(rect.top + currentScrollY);
				naturalHeight = getReservedHeight(header);
			}

			var entry = {
				header: header,
				offset: offset,
				startOffset: startOffset,
				initialTop: initialTop,
				naturalHeight: naturalHeight,
				isMakeSticky: isMakeSticky,
				isHideOnScroll: isHideOnScroll,
				isTransparent: isTransparent,
				altLogoUrl: altLogoUrl,
				logoImg: logoImg,
				logoTimer: null,
				spacer: null,
				resizeObserver: null,
				compensatedElement: null,
				compensatedParent: null,
				originalMarginBlockStart: '',
				originalPaddingTop: '',
				originalPaddingTopBase: 0,
				isStickyActive: false,
				isScrolled: false
			};

			registeredHeaders.push(entry);
			evaluateHeader(entry, currentScrollY, 0, getViewportDevice());
		});
	}

	/**
	 * Recalculate natural positions on window resize.
	 */
	var resizeTimeout = null;
	function onWindowResize() {
		if (!registeredHeaders.length) {
			return;
		}
		if (resizeTimeout) {
			clearTimeout(resizeTimeout);
		}
		resizeTimeout = setTimeout(function() {
			var currentScrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
			var viewportDevice = getViewportDevice();
			for (var i = 0; i < registeredHeaders.length; i++) {
				var entry = registeredHeaders[i];
				var wasSticky = entry.isStickyActive;

				// One pass: natural height and, when not sticky, natural initial top.
				refreshNaturalHeight(entry, !wasSticky, currentScrollY);

				if (wasSticky) {
					if (entry.spacer) {
						var spacerRect = entry.spacer.getBoundingClientRect();
						entry.initialTop = Math.round(spacerRect.top + currentScrollY);
					}
				} else if (entry.isTransparent) {
					entry.header.style.setProperty('--venezia-transparent-top', entry.initialTop + 'px');
				}

				// Re-evaluate device state immediately (no need to wait for scroll).
				evaluateHeader(entry, currentScrollY, 0, viewportDevice);

				// Refresh spacer/compensation with the new natural height.
				if (entry.isStickyActive && !entry.isTransparent) {
					ensureSpacer(entry);
				}
			}
		}, 150);
	}

	/**
	 * Public API for Elementor Editor Preview (T3.4).
	 */
	window.Venezia = window.Venezia || {};
	window.Venezia.getLogoImg = getLogoImg;
	window.Venezia.preview = function(headerElement, state, altLogoUrl, hasLogoControls) {
		if (!headerElement) {
			return;
		}

		// Reuse a stable entry so pending logo timers are cancelled between rapid
		// control changes in the editor.
		var fakeEntry = headerElement._veneziaPreviewEntry;
		if (!fakeEntry) {
			fakeEntry = {
				header: headerElement,
				logoImg: null,
				altLogoUrl: '',
				logoTimer: null,
				addedBaseClass: false
			};
			headerElement._veneziaPreviewEntry = fakeEntry;
		}

		fakeEntry.logoImg = getLogoImg(headerElement);
		fakeEntry.altLogoUrl = altLogoUrl || '';

		var hasLogoFilterAttr = headerElement.getAttribute('data-venezia-logo-filter') === 'yes';
		var useLogoFilter = !!hasLogoControls || hasLogoFilterAttr;

		if (fakeEntry.logoImg) {
			fakeEntry.logoImg.classList.add('venezia-logo-target');
		}
		if (fakeEntry.logoImg && useLogoFilter) {
			fakeEntry.logoImg.classList.add('venezia-logo-filter');
		}
		var previewSvg = getLogoSvg(headerElement);
		if (previewSvg) {
			previewSvg.classList.add('venezia-logo-target');
		}

		if (state) {
			// Elementor's editor re-renders containers without the server-side render
			// attributes, so add the base class here to let scrolled rules match.
			if (!headerElement.classList.contains('venezia-sticky-header')) {
				headerElement.classList.add('venezia-sticky-header');
				fakeEntry.addedBaseClass = true;
			}
			headerElement.classList.add('venezia-header-scrolled');
			setLogoState(fakeEntry, true);
		} else {
			headerElement.classList.remove('venezia-header-scrolled');
			headerElement.classList.remove('venezia-header-hidden');
			if (fakeEntry.addedBaseClass) {
				headerElement.classList.remove('venezia-sticky-header');
				fakeEntry.addedBaseClass = false;
			}
			setLogoState(fakeEntry, false);
		}
	};

	// Single global scroll listener with passive flag (T2.1)
	window.addEventListener('scroll', requestTick, { passive: true });
	window.addEventListener('resize', onWindowResize, { passive: true });

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initVeneziaHeaders);
	} else {
		initVeneziaHeaders();
	}

	/**
	 * Registers the per-element hooks once the Elementor frontend API exists.
	 * Only containers and sections can host Venezia controls, so listening to
	 * element_ready/global would rescan the DOM for every widget on the page.
	 */
	var hooksBound = false;
	function bindElementorHooks() {
		if (hooksBound || !window.elementorFrontend || !window.elementorFrontend.hooks) {
			return;
		}
		window.elementorFrontend.hooks.addAction('frontend/element_ready/container', initVeneziaHeaders);
		window.elementorFrontend.hooks.addAction('frontend/element_ready/section', initVeneziaHeaders);
		hooksBound = true;
	}

	function onElementorFrontendInit() {
		bindElementorHooks();
		initVeneziaHeaders();
	}

	// Elementor dispatches 'elementor/frontend/init' as a native CustomEvent on
	// window, so late-rendered headers are picked up even if this script runs
	// before elementorFrontend exists. The jQuery listener covers Elementor 3.x.
	window.addEventListener('elementor/frontend/init', onElementorFrontendInit);

	if (window.jQuery) {
		window.jQuery(window).on('elementor/frontend/init', onElementorFrontendInit);
	}

	bindElementorHooks();
})();
