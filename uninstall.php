<?php
/**
 * Uninstall Venezia — Sticky Header Effects for Elementor
 *
 * Cleans up options, transients or metadata when plugin is deleted.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Delete cached transients if present
delete_transient( 'venezia_sticky_header_active_docs' );
