<?php
/**
 * Removes the plugin settings when Anchorline is deleted.
 *
 * @package Anchorline
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'anchorline_options' );
