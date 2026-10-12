/**
 * Venezia — Sticky Header Effects for Elementor - Frontend JavaScript
 * High performance Vanilla JS with requestAnimationFrame & passive listeners.
 */
(function() {
	'use strict';

	function initVeneziaHeaders() {
		var headers = document.querySelectorAll('.venezia-sticky-header');
		if (!headers.length) {
			return;
		}

		headers.forEach(function(header) {
			if (header._veneziaInitialized) {
				return;
			}
			header._veneziaInitialized = true;

			var offset = parseInt(header.getAttribute('data-venezia-offset'), 10) || 50;
			var altLogoUrl = header.getAttribute('data-venezia-logo-alt');
			var logoImg = null;
			var originalLogoSrc = '';
			var originalLogoSrcset = '';

			// Configuración de logo alternativo si existe
			if (altLogoUrl) {
				logoImg = header.querySelector('.elementor-widget-theme-site-logo img, .elementor-widget-image img, a.custom-logo-link img');
				if (logoImg) {
					originalLogoSrc = logoImg.currentSrc || logoImg.src;
					originalLogoSrcset = logoImg.getAttribute('srcset') || '';
					logoImg.setAttribute('data-venezia-orig-src', originalLogoSrc);
					if (originalLogoSrcset) {
						logoImg.setAttribute('data-venezia-orig-srcset', originalLogoSrcset);
					}

					// Pre-cargar la imagen alternativa para swap instantáneo sin parpadeo
					var preload = new Image();
					preload.src = altLogoUrl;
				}
			}

			var isScrolled = false;
			var ticking = false;

			function updateState() {
				var scrollY = window.pageYOffset || document.documentElement.scrollTop || 0;
				var shouldScroll = scrollY > offset;

				if (shouldScroll !== isScrolled) {
					isScrolled = shouldScroll;

					if (isScrolled) {
						// Aplicar estilos de scroll únicamente al bajar
						header.classList.add('venezia-header-scrolled');

						// Cambiar logo a alternativo
						if (logoImg && altLogoUrl) {
							logoImg.style.opacity = '0.4';
							setTimeout(function() {
								logoImg.src = altLogoUrl;
								logoImg.removeAttribute('srcset');
								logoImg.style.opacity = '1';
							}, 100);
						}
					} else {
						// Remover estilos de scroll al regresar arriba
						header.classList.remove('venezia-header-scrolled');

						// Restaurar logo original
						if (logoImg && originalLogoSrc) {
							logoImg.style.opacity = '0.4';
							setTimeout(function() {
								logoImg.src = originalLogoSrc;
								if (originalLogoSrcset) {
									logoImg.setAttribute('srcset', originalLogoSrcset);
								}
								logoImg.style.opacity = '1';
							}, 100);
						}
					}
				}

				ticking = false;
			}

			function onScroll() {
				if (!ticking) {
					window.requestAnimationFrame(updateState);
					ticking = true;
				}
			}

			window.addEventListener('scroll', onScroll, { passive: true });
			// Ejecutar estado inicial
			updateState();
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initVeneziaHeaders);
	} else {
		initVeneziaHeaders();
	}

	// Integración con Elementor Frontend Hooks si está disponible
	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction('frontend/element_ready/global', initVeneziaHeaders);
	}
})();
