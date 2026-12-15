=== Venezia — Sticky Header Effects for Elementor ===
Contributors: acodev
Tags: elementor, sticky header, header scroll, logo switcher, header colors
Requires at least: 5.8
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 0.0.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Donate link: https://acodesign.dev/

Customize background colors, navigation menus, buttons, icons, and logo transitions on scroll for sticky headers directly from Elementor.

== Description ==

Venezia is a lightweight, high-performance plugin for Elementor that adds native controls to the "Advanced" tab of Containers (and Sections) to visually transform your header on scroll:

* Sticky Header Background Color with Blur (Glassmorphism) and Box Shadow support.
* Navigation Menu colors (Normal, Hover, Active, Submenus, and Mobile toggle).
* Button styling on scroll (Text, Background, Borders, and Hover states).
* Icon styling on scroll (Normal, Hover, and SVGs).
* Logo adaptations: Image swap for scroll, color inversion filter, and SVG fill.
* Hide on scroll down / reveal on scroll up.
* Transparent Header (Hero Overlay) support.
* Zero layout shift (CLS = 0) via automatic layout spacer.
* Start offset threshold and responsive device toggles.
* Real-time preview toggle inside Elementor Editor.
* Zero external bloat, pure vanilla JavaScript, and 60fps GPU-accelerated CSS transitions.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/venezia-sticky-header` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Edit your header Template or Page using Elementor.
4. Select your Container or Section, go to the Advanced tab, and open the "Venezia — Sticky Header Effects" panel.
5. Turn on "Enable Scroll Effects" and customize your options.

== Frequently Asked Questions ==

= Does it work with Flexbox Containers and Sections? =
Yes. Venezia fully supports both modern Flexbox Containers and legacy Sections.

= Does it require Elementor Pro? =
No, it works seamlessly with both Elementor Free and Elementor Pro.

= How does it prevent layout shifts (CLS)? =
When your sticky header transitions to a fixed position, Venezia dynamically manages layout spacing to ensure the rest of your page never jumps (CLS = 0).

== Changelog ==

= 0.0.4 =
* Fix: Mega Menu (Elementor Pro) toggle and dropdown controls now apply on scroll.
* Fix: General Links Color no longer overrides dropdown submenu text, social icons or Mega Menu titles.
* Fix: Logo max height and SVG color now apply only to the resolved logo, never to images or SVGs inside menus, carts or off-canvas panels.
* Fix: Hide-on-scroll no longer toggles on iOS rubber-band overscroll.
* Fix: The editor preview now reflects the saved toggle when reopening the editor.
* Tweak: Frontend script is deferred and the alternate logo preload waits for load/idle.
* Tweak: Logo targeting no longer depends on server-rendered attributes, so it works with cached Elementor markup.
* Feature: New "Sticky Border Radius" control for rounded floating headers on scroll.
* Tweak: Device disabling follows Elementor's custom breakpoints.
* Tweak: Scroll colors also cover Icon List, Site Title and Search widgets.
* Developer: New `venezia_icon_selectors` filter to extend the icon selectors.

= 0.0.3 =
* Fix: The layout spacer now reserves the header's natural height, so shrinking the header on scroll no longer shifts page content (CLS).
* Fix: Per-device "Disable Sticky On" is now honored by the script, including inline compensation and the hidden state.
* Fix: Scroll offset 0 is respected instead of falling back to 50px.
* Fix: Rapid threshold crossings no longer leave the alternate logo active.
* Fix: Editor preview uses the preview iframe window.
* Fix: Elementor global colors now apply to buttons, menus, headings and icons on scroll.
* Fix: Logo invert and brightness can be combined.
* Fix: The admin bar no longer leaves a gap on screens up to 600px.
* Fix: Sticky padding and minimum height no longer cause a layout jump.
* Fix: Coexists with Elementor Pro Sticky instead of pinning the header twice.
* Fix: The editor preview now applies the scrolled styles inside Elementor.
* Tweak: Removed a private selector hardcoded in the stylesheet.

= 0.0.2 =
* Fix: Remove will-change: transform to prevent containing block trap on position: fixed child drawers (WooCommerce Menu Cart, Off-Canvas).
* Fix: Respect Elementor container z-index with var(--z-index, 9999).

= 0.0.1 =
* Initial release with 60fps GPU animations, layout spacer, transparent hero overlay, responsive toggles, and live editor preview.

== Upgrade Notice ==

= 0.0.4 =
Adds Mega Menu coverage, rounded sticky headers, Elementor custom breakpoints, extra widget coverage and several layout/preview fixes.

= 0.0.3 =
Fixes layout shift on scroll, per-device sticky disabling, zero scroll offsets, logo swap races, global color overrides on scrolled widgets, and the mobile admin bar offset.

= 0.0.2 =
Fixes drawer and modal viewport entrapment for WooCommerce Menu Cart and Off-Canvas widgets.

= 0.0.1 =
Initial release.
