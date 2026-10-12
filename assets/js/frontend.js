/**
 * Venezia — Sticky Header Effects for Elementor - Frontend JavaScript
 * High performance Vanilla JS with requestAnimationFrame & centralized passive listener.
 */
(function() {
	'use strict';

	var registeredHeaders = [];
	var ticking = false;
	var lastScrollY = window.pageYOffset || document.documentElement.scrollTop || 0;

	/**
	 * Creates or updates spacer element to avoid layout jump (CLS = 0).
	 */
	function ensureSpacer(entry) {
		var header = entry.header;
		var parent = header.parentElement;
		if (!parent) {
			return;
		}

		// Guard: If parent is flex/grid, adding a sibling spacer could corrupt layout
		var parentDisplay = window.getComputedStyle(parent).display;
		if (parentDisplay.indexOf('flex') !== -1 || parentDisplay.indexOf('grid') !== -1) {
			return;
		}

		if (!entry.spacer) {
			var spacer = document.createElement('div');
			spacer.className = 'venezia-sticky-spacer';
			header.parentNode.insertBefore(spacer, header.nextSibling);
			entry.spacer = spacer;

			if (window.ResizeObserver) {
				var ro = new ResizeObserver(function() {
					updateSpacerHeight(entry);
				});
				ro.observe(header);
				entry.resizeObserver = ro;
			}
		}

		updateSpacerHeight(entry);
	}

	function updateSpacerHeight(entry) {
		if (!entry.spacer || !entry.header) {
			return;
		}
		var rect = entry.header.getBoundingClientRect();
		var style = window.getComputedStyle(entry.header);
		var marginTop = parseFloat(style.marginTop) || 0;
		var marginBottom = parseFloat(style.marginBottom) || 0;
		var totalHeight = rect.height + marginTop + marginBottom;
		entry.spacer.style.height = totalHeight + 'px';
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
	}

	/**
	 * Toggle logo swap smoothly with data attributes.
	 */
	function setLogoState(entry, isScrolled) {
		if (!entry.logoImg || !entry.altLogoUrl) {
			return;
		}

		if (isScrolled) {
			if (!entry.logoImg.getAttribute('data-venezia-orig-src')) {
				entry.logoImg.setAttribute('data-venezia-orig-src', entry.logoImg.currentSrc || entry.logoImg.src);
				var srcset = entry.logoImg.getAttribute('srcset');
				if (srcset) {
					entry.logoImg.setAttribute('data-venezia-orig-srcset', srcset);
				}
			}
			entry.logoImg.style.opacity = '0.3';
			setTimeout(function() {
				entry.logoImg.src = entry.altLogoUrl;
				entry.logoImg.removeAttribute('srcset');
				entry.logoImg.style.opacity = '1';
			}, 100);
		} else {
			var origSrc = entry.logoImg.getAttribute('data-venezia-orig-src');
			var origSrcset = entry.logoImg.getAttribute('data-venezia-orig-srcset');
			if (origSrc) {
				entry.logoImg.style.opacity = '0.3';
				setTimeout(function() {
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
	function evaluateHeader(entry, currentScrollY, scrollDiff) {
		var header = entry.header;
		var offset = entry.offset;
		var startOffset = entry.startOffset;
		var isMakeSticky = entry.isMakeSticky;
		var isHideOnScroll = entry.isHideOnScroll;

		// 1. Sticky position & spacer (F3 start offset & T1.2 CLS)
		if (isMakeSticky) {
			var shouldBeSticky = currentScrollY >= startOffset;
			if (shouldBeSticky !== entry.isStickyActive) {
				entry.isStickyActive = shouldBeSticky;
				if (shouldBeSticky) {
					header.classList.add('venezia-is-sticky');
					ensureSpacer(entry);
				} else {
					header.classList.remove('venezia-is-sticky');
					removeSpacer(entry);
				}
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
	 * Centralized scroll loop running via rAF (T2.1).
	 */
	function onScrollFrame() {
		var currentScrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
		var scrollDiff = currentScrollY - lastScrollY;

		for (var i = 0; i < registeredHeaders.length; i++) {
			evaluateHeader(registeredHeaders[i], currentScrollY, scrollDiff);
		}

		lastScrollY = currentScrollY;
		ticking = false;
	}

	function requestTick() {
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

			var offset = parseInt(header.getAttribute('data-venezia-offset'), 10) || 50;
			var startOffset = parseInt(header.getAttribute('data-venezia-start-offset'), 10) || 0;
			var altLogoUrl = header.getAttribute('data-venezia-logo-alt');
			var isMakeSticky = header.getAttribute('data-venezia-make-sticky') === 'yes' || header.classList.contains('venezia-is-sticky');
			var isHideOnScroll = header.getAttribute('data-venezia-hide-scroll') === 'yes';

			var logoImg = null;
			if (altLogoUrl) {
				logoImg = header.querySelector('.elementor-widget-theme-site-logo img, .elementor-widget-image img, a.custom-logo-link img');
				if (logoImg) {
					var preload = new Image();
					preload.src = altLogoUrl;
				}
			}

			var entry = {
				header: header,
				offset: offset,
				startOffset: startOffset,
				isMakeSticky: isMakeSticky,
				isHideOnScroll: isHideOnScroll,
				altLogoUrl: altLogoUrl,
				logoImg: logoImg,
				spacer: null,
				resizeObserver: null,
				isStickyActive: false,
				isScrolled: false
			};

			registeredHeaders.push(entry);
			evaluateHeader(entry, window.pageYOffset || document.documentElement.scrollTop || 0, 0);
		});
	}

	/**
	 * Public API for Elementor Editor Preview (T3.4).
	 */
	window.Venezia = window.Venezia || {};
	window.Venezia.preview = function(headerElement, state, altLogoUrl) {
		if (!headerElement) {
			return;
		}
		var logoImg = headerElement.querySelector('.elementor-widget-theme-site-logo img, .elementor-widget-image img, a.custom-logo-link img');
		var fakeEntry = {
			header: headerElement,
			logoImg: logoImg,
			altLogoUrl: altLogoUrl
		};

		if (state) {
			headerElement.classList.add('venezia-header-scrolled');
			if (altLogoUrl) {
				setLogoState(fakeEntry, true);
			}
		} else {
			headerElement.classList.remove('venezia-header-scrolled');
			headerElement.classList.remove('venezia-header-hidden');
			setLogoState(fakeEntry, false);
		}
	};

	// Single global scroll listener with passive flag (T2.1)
	window.addEventListener('scroll', requestTick, { passive: true });

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initVeneziaHeaders);
	} else {
		initVeneziaHeaders();
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/global', initVeneziaHeaders);
	}
})();
