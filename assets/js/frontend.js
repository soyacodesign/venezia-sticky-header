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

		var isBlockLayout = (parentDisplay === 'block' || parentDisplay === 'flow-root' || parentDisplay === 'list-item');
		var isFlexColumn = (parentDisplay.indexOf('flex') !== -1 && flexDirection.indexOf('column') === 0);

		if (isBlockLayout || isFlexColumn) {
			// Sibling spacer is safe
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
		} else {
			// Sibling spacer would break flex-row/grid layout. Compensate next sibling or parent.
			var nextElem = header.nextElementSibling;
			var totalH = getReservedHeight(header);
			if (nextElem && !nextElem.classList.contains('venezia-sticky-spacer')) {
				entry.compensatedElement = nextElem;
				entry.originalMarginBlockStart = nextElem.style.marginBlockStart || '';
				nextElem.style.marginBlockStart = totalH + 'px';
			} else {
				entry.compensatedParent = parent;
				entry.originalPaddingTop = parent.style.paddingTop || '';
				var curPad = parseFloat(parentStyle.paddingTop) || 0;
				parent.style.paddingTop = (curPad + totalH) + 'px';
			}
		}
	}

	function updateSpacerHeight(entry) {
		if (!entry.spacer || !entry.header) {
			return;
		}
		var totalHeight = getReservedHeight(entry.header);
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
		if (entry.compensatedElement) {
			entry.compensatedElement.style.marginBlockStart = entry.originalMarginBlockStart || '';
			entry.compensatedElement = null;
			entry.originalMarginBlockStart = '';
		}
		if (entry.compensatedParent) {
			entry.compensatedParent.style.paddingTop = entry.originalPaddingTop || '';
			entry.compensatedParent = null;
			entry.originalPaddingTop = '';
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
			var triggerPoint = entry.initialTop + startOffset;
			var shouldBeSticky = currentScrollY > triggerPoint;
			if (shouldBeSticky !== entry.isStickyActive) {
				entry.isStickyActive = shouldBeSticky;
				if (shouldBeSticky) {
					header.classList.add('venezia-is-sticky');
					if (!entry.isTransparent) {
						ensureSpacer(entry);
					}
				} else {
					header.classList.remove('venezia-is-sticky');
					if (!entry.isTransparent) {
						removeSpacer(entry);
					}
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
			var isMakeSticky = header.getAttribute('data-venezia-make-sticky') === 'yes';
			var isHideOnScroll = header.getAttribute('data-venezia-hide-scroll') === 'yes';
			var isTransparent = header.getAttribute('data-venezia-transparent') === 'yes' || header.classList.contains('venezia-transparent-header');

			var logoImg = null;
			if (altLogoUrl) {
				logoImg = getLogoImg(header);
				if (logoImg) {
					var preload = new Image();
					preload.src = altLogoUrl;
				}
			}

			var currentScrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
			var initialTop = 0;

			if (isTransparent) {
				header.classList.remove('venezia-transparent-header');
				initialTop = Math.round(header.getBoundingClientRect().top + currentScrollY);
				header.classList.add('venezia-transparent-header');
				header.style.setProperty('--venezia-transparent-top', initialTop + 'px');
			} else {
				var rect = header.getBoundingClientRect();
				initialTop = Math.round(rect.top + currentScrollY);
			}

			var entry = {
				header: header,
				offset: offset,
				startOffset: startOffset,
				initialTop: initialTop,
				isMakeSticky: isMakeSticky,
				isHideOnScroll: isHideOnScroll,
				isTransparent: isTransparent,
				altLogoUrl: altLogoUrl,
				logoImg: logoImg,
				spacer: null,
				resizeObserver: null,
				isStickyActive: false,
				isScrolled: false
			};

			registeredHeaders.push(entry);
			evaluateHeader(entry, currentScrollY, 0);
		});
	}

	/**
	 * Recalculate natural positions on window resize.
	 */
	var resizeTimeout = null;
	function onWindowResize() {
		if (resizeTimeout) {
			clearTimeout(resizeTimeout);
		}
		resizeTimeout = setTimeout(function() {
			var currentScrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
			for (var i = 0; i < registeredHeaders.length; i++) {
				var entry = registeredHeaders[i];
				if (!entry.isStickyActive) {
					if (entry.isTransparent) {
						entry.header.classList.remove('venezia-transparent-header');
						entry.initialTop = Math.round(entry.header.getBoundingClientRect().top + currentScrollY);
						entry.header.classList.add('venezia-transparent-header');
						entry.header.style.setProperty('--venezia-transparent-top', entry.initialTop + 'px');
					} else {
						var rect = entry.header.getBoundingClientRect();
						entry.initialTop = Math.round(rect.top + currentScrollY);
					}
				} else if (entry.spacer) {
					var spacerRect = entry.spacer.getBoundingClientRect();
					entry.initialTop = Math.round(spacerRect.top + currentScrollY);
				}
			}
		}, 150);
	}

	/**
	 * Public API for Elementor Editor Preview (T3.4).
	 */
	window.Venezia = window.Venezia || {};
	window.Venezia.getLogoImg = getLogoImg;
	window.Venezia.preview = function(headerElement, state, altLogoUrl) {
		if (!headerElement) {
			return;
		}
		var logoImg = getLogoImg(headerElement);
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
	window.addEventListener('resize', onWindowResize, { passive: true });

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initVeneziaHeaders);
	} else {
		initVeneziaHeaders();
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/global', initVeneziaHeaders);
	}
})();
