# Venezia — Sticky Header Effects for Elementor

[![Latest Release](https://img.shields.io/github/v/release/soyacodesign/venezia-sticky-header?include_prereleases&color=blue&style=flat-square)](https://github.com/soyacodesign/venezia-sticky-header/releases)
[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-21759b?style=flat-square&logo=wordpress&logoColor=white)](https://wordpress.org/)
[![Elementor](https://img.shields.io/badge/Elementor-3.0%2B-92003b?style=flat-square&logo=elementor&logoColor=white)](https://elementor.com/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?style=flat-square&logo=php&logoColor=white)](https://php.net/)
[![License: GPL v2](https://img.shields.io/badge/License-GPLv2-green.svg?style=flat-square)](LICENSE)

**Venezia** is a high-performance, lightweight WordPress plugin for Elementor that adds native sticky header transition controls directly inside the **Advanced** tab of Containers and Sections.

Customize background colors, blur effects (glassmorphism), navigation menus, pointers, buttons, icons, and logo transitions on scroll — without writing custom CSS or JavaScript.

## Preview

![Venezia Sticky Header before and after scroll](.github/assets/header-preview.jpg)

---

## Key Features

- **Zero Layout Shift (CLS ≈ 0)**: Smart dynamic spacers prevent sudden layout jumps when headers pin or unpin.
- **60fps Fluid Transitions**: Uses GPU-accelerated compositing (`transform`, `opacity`) and non-blocking passive scroll listeners with `requestAnimationFrame`.
- **Transparent Header Support**: Effortlessly convert any header into an overlay transparent header that transitions smoothly to an opaque or colored background on scroll.
- **Full Styling Controls on Scroll**:
  - Background color, bottom border, border radius, and box shadows.
  - Backdrop blur / Glassmorphism effects.
  - Navigation menu text, hover, active, and dropdown colors.
  - Menu pointers (underlines, framed borders, and animations).
  - Button text, backgrounds, and hover states.
  - Icons (Elementor icons, social icons, SVGs, WooCommerce cart).
  - Logo switching (dark/light logo replacement on scroll).
- **Elementor Native Integration**: Works with both Elementor Flexbox Containers and Legacy Sections. Fully responsive with mobile-specific triggers.
- **Privacy & Lightweight**: Zero external trackers, zero bloat, no jQuery on the frontend. About 28 KB of frontend CSS + JS (≈7.5 KB gzipped), or ~36 KB (≈10 KB gzipped) including the Elementor editor assets.

---

## Requirements

- **WordPress**: 5.8 or higher
- **PHP**: 7.4 or higher
- **Elementor**: 3.0 or higher (Free or Pro)

---

## Installation

1. Download the latest `venezia-sticky-header.zip` from [GitHub Releases](https://github.com/soyacodesign/venezia-sticky-header/releases/latest).
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**.
3. Select the downloaded `.zip` file and click **Install Now**.
4. Click **Activate Plugin**.

---

## Usage

1. Open your Header template in **Elementor**.
2. Select your header's parent **Container** (or Section).
3. Navigate to **Advanced → Venezia — Sticky Header Effects**.
4. Turn on **Enable Scroll Effects** (keep **Sticky Header** enabled) and configure your desired scroll effects.
5. Save your template.

---

## Distribution

This repository is maintained for development, testing, and automated build releases. Official public distribution is planned via the WordPress.org Plugin Directory.

---

## License

This plugin is licensed under the [GNU General Public License v2.0 or later](LICENSE).

