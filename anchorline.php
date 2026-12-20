<?php
/**
 * Plugin Name: Anchorline - Menu Anchor Links
 * Description: Menu items that link to an in-page anchor (like /#contact) are no longer highlighted as the current page. Optionally, highlight them while their section is on screen.
 * Version: 1.0.1
 * Requires at least: 6.3
 * Requires PHP: 7.4
 * Author: Gioxx
 * Author URI: https://gioxx.org
 * Plugin URI: https://github.com/gioxx/wp-anchorline
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: anchorline
 *
 * GitHub Plugin URI: gioxx/wp-anchorline
 * GitHub Branch: main
 * Release Asset: true
 *
 * @package Anchorline
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ANCHORLINE_VERSION', '1.0.1' );
define( 'ANCHORLINE_OPTION', 'anchorline_options' );

/*
 * -------------------------------------------------------------------------
 * Settings
 * -------------------------------------------------------------------------
 */

/**
 * Default settings.
 *
 * @return array{scrollspy: bool, offset: int, current_class: bool}
 */
function anchorline_defaults() {
	return array(
		'scrollspy'     => false,
		'offset'        => 0,
		'current_class' => true,
	);
}

/**
 * Saved settings merged with the defaults.
 *
 * @return array{scrollspy: bool, offset: int, current_class: bool}
 */
function anchorline_options() {
	$saved = get_option( ANCHORLINE_OPTION, array() );
	return array_merge( anchorline_defaults(), is_array( $saved ) ? $saved : array() );
}

/**
 * Sanitizes the settings submitted from Settings > Reading.
 *
 * @param mixed $input Raw input.
 * @return array{scrollspy: bool, offset: int, current_class: bool}
 */
function anchorline_sanitize_options( $input ) {
	$input = is_array( $input ) ? $input : array();

	return array(
		'scrollspy'     => ! empty( $input['scrollspy'] ),
		'offset'        => isset( $input['offset'] ) ? min( 1000, absint( $input['offset'] ) ) : 0,
		'current_class' => ! empty( $input['current_class'] ),
	);
}

/**
 * Registers the settings section on Settings > Reading.
 */
function anchorline_register_settings() {
	register_setting(
		'reading',
		ANCHORLINE_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'anchorline_sanitize_options',
			'default'           => anchorline_defaults(),
		)
	);

	add_settings_section(
		'anchorline',
		__( 'Menu anchor links (Anchorline)', 'anchorline' ),
		'anchorline_render_section',
		'reading'
	);

	add_settings_field(
		'anchorline_scrollspy',
		__( 'Highlight on scroll', 'anchorline' ),
		'anchorline_render_scrollspy_field',
		'reading',
		'anchorline',
		array( 'label_for' => 'anchorline_scrollspy' )
	);

	add_settings_field(
		'anchorline_offset',
		__( 'Top offset', 'anchorline' ),
		'anchorline_render_offset_field',
		'reading',
		'anchorline',
		array( 'label_for' => 'anchorline_offset' )
	);

	add_settings_field(
		'anchorline_current_class',
		__( 'Theme highlight', 'anchorline' ),
		'anchorline_render_current_class_field',
		'reading',
		'anchorline',
		array( 'label_for' => 'anchorline_current_class' )
	);
}
add_action( 'admin_init', 'anchorline_register_settings' );

/**
 * Section intro and credits line.
 */
function anchorline_render_section() {
	echo '<p id="anchorline">' . esc_html__( 'Menu items that point to a section of a page (a link with #) are never marked as the current page. Optionally, they can be highlighted while their section is on screen.', 'anchorline' ) . '</p>';
	echo '<p class="description" style="font-size:11px;">';
	printf(
		/* translators: 1: plugin name, 2: link to the author's site, 3: link to the author's plugin gallery */
		esc_html__( '%1$s by %2$s · %3$s', 'anchorline' ),
		'Anchorline',
		'<a href="https://gioxx.org" target="_blank" rel="noopener noreferrer">Gioxx</a>',
		'<a href="https://wordpress.gxware.org/" target="_blank" rel="noopener noreferrer">' . esc_html__( 'More plugins', 'anchorline' ) . '</a>'
	);
	echo '</p>';
}

/**
 * "Highlight on scroll" checkbox.
 */
function anchorline_render_scrollspy_field() {
	$options = anchorline_options();
	printf(
		'<label><input type="checkbox" id="anchorline_scrollspy" name="%1$s[scrollspy]" value="1" %2$s> %3$s</label>',
		esc_attr( ANCHORLINE_OPTION ),
		checked( $options['scrollspy'], true, false ),
		esc_html__( 'Highlight an anchor menu item while its section is on screen', 'anchorline' )
	);
	echo '<p class="description">' . esc_html__( 'Adds a small script (about 2 KB) to the front end. The item gets the anchorline-active class and aria-current="location".', 'anchorline' ) . '</p>';
}

/**
 * "Top offset" number field.
 */
function anchorline_render_offset_field() {
	$options = anchorline_options();
	printf(
		'<input type="number" id="anchorline_offset" name="%1$s[offset]" value="%2$d" min="0" max="1000" step="1" class="small-text"> %3$s',
		esc_attr( ANCHORLINE_OPTION ),
		(int) $options['offset'],
		esc_html__( 'pixels', 'anchorline' )
	);
	echo '<p class="description">' . esc_html__( 'Height of a fixed or sticky header, so a section counts as on screen only once it is below the header.', 'anchorline' ) . '</p>';
}

/**
 * "Theme highlight" checkbox.
 */
function anchorline_render_current_class_field() {
	$options = anchorline_options();
	printf(
		'<label><input type="checkbox" id="anchorline_current_class" name="%1$s[current_class]" value="1" %2$s> %3$s</label>',
		esc_attr( ANCHORLINE_OPTION ),
		checked( $options['current_class'], true, false ),
		esc_html__( 'Also add current-menu-item, so the theme styles the item like the current page', 'anchorline' )
	);
	echo '<p class="description">' . esc_html__( 'While a section is highlighted, the menu item of the page itself loses current-menu-item and current_page_item, so only one item looks current.', 'anchorline' ) . '</p>';
}

/*
 * -------------------------------------------------------------------------
 * Server side: anchor items are never "current"
 * -------------------------------------------------------------------------
 */

/**
 * Whether a menu item links to an in-page anchor.
 *
 * A bare "#" (often used as a placeholder for dropdown parents) is not an anchor.
 *
 * @param WP_Post|object $item Menu item.
 * @return bool
 */
function anchorline_is_anchor_item( $item ) {
	$url       = isset( $item->url ) ? (string) $item->url : '';
	$hash      = strpos( $url, '#' );
	$is_anchor = false !== $hash && strlen( $url ) > $hash + 1;

	/**
	 * Filters whether a menu item is treated as an anchor link.
	 *
	 * @param bool           $is_anchor Whether the item links to an in-page anchor.
	 * @param WP_Post|object $item      Menu item.
	 */
	return (bool) apply_filters( 'anchorline_is_anchor_item', $is_anchor, $item );
}

/**
 * Removes the "current" state from anchor items, and the parent/ancestor state
 * that WordPress gave to their parents only because of them.
 *
 * Runs on wp_nav_menu_objects, after WordPress has set the classes and before
 * the walker prints them (and aria-current, which follows $item->current).
 *
 * @param array $items Menu items, with classes already set.
 * @return array
 */
function anchorline_nav_menu_objects( $items ) {
	$by_id     = array();
	$stripped  = array();
	$item_keys = array( 'current-menu-item', 'current_page_item' );

	foreach ( $items as $item ) {
		$by_id[ (int) $item->ID ] = $item;
	}

	foreach ( $items as $item ) {
		$classes = (array) $item->classes;
		if ( ! anchorline_is_anchor_item( $item ) ) {
			continue;
		}
		if ( empty( $item->current ) && ! array_intersect( $item_keys, $classes ) ) {
			continue;
		}
		$item->current = false;
		$item->classes = array_values( array_diff( $classes, $item_keys ) );
		$stripped[]    = $item;
	}

	if ( ! $stripped ) {
		return $items;
	}

	// Menu ancestors of the items that are still current keep their classes.
	$keep = array();
	foreach ( $items as $item ) {
		if ( empty( $item->current ) ) {
			continue;
		}
		$parent = (int) $item->menu_item_parent;
		while ( $parent && isset( $by_id[ $parent ] ) && ! isset( $keep[ $parent ] ) ) {
			$keep[ $parent ] = true;
			$parent          = (int) $by_id[ $parent ]->menu_item_parent;
		}
	}

	// Ancestors of a stripped anchor item lose the state it gave them.
	$visited = array();
	foreach ( $stripped as $item ) {
		$parent = (int) $item->menu_item_parent;
		$depth  = 0;
		while ( $parent && isset( $by_id[ $parent ] ) && ! isset( $visited[ $parent ] ) ) {
			$visited[ $parent ] = true;
			$ancestor           = $by_id[ $parent ];
			if ( ! isset( $keep[ $parent ] ) ) {
				$remove = array( 'current-menu-ancestor', 'current_page_ancestor' );
				if ( 0 === $depth ) {
					$remove[] = 'current-menu-parent';
					$remove[] = 'current_page_parent';
				}
				$ancestor->classes               = array_values( array_diff( (array) $ancestor->classes, $remove ) );
				$ancestor->current_item_ancestor = false;
				if ( 0 === $depth ) {
					$ancestor->current_item_parent = false;
				}
			}
			$parent = (int) $ancestor->menu_item_parent;
			++$depth;
		}
	}

	return $items;
}
add_filter( 'wp_nav_menu_objects', 'anchorline_nav_menu_objects', 20 );

/*
 * -------------------------------------------------------------------------
 * Front end: optional scroll highlight
 * -------------------------------------------------------------------------
 */

/**
 * Enqueues the scroll highlight script when it is enabled.
 */
function anchorline_enqueue_scrollspy() {
	$options = anchorline_options();
	if ( empty( $options['scrollspy'] ) ) {
		return;
	}

	wp_enqueue_script(
		'anchorline-scrollspy',
		plugins_url( 'js/anchorline-scrollspy.js', __FILE__ ),
		array(),
		ANCHORLINE_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	wp_add_inline_script(
		'anchorline-scrollspy',
		'window.anchorlineSettings = ' . wp_json_encode(
			array(
				'offset'       => (int) $options['offset'],
				'currentClass' => (bool) $options['current_class'],
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'anchorline_enqueue_scrollspy' );

/*
 * -------------------------------------------------------------------------
 * Plugins screen
 * -------------------------------------------------------------------------
 */

/**
 * "Settings" link next to Deactivate.
 *
 * @param string[] $links Action links.
 * @return string[]
 */
function anchorline_action_links( $links ) {
	array_unshift(
		$links,
		'<a href="' . esc_url( admin_url( 'options-reading.php#anchorline' ) ) . '">' . esc_html__( 'Settings', 'anchorline' ) . '</a>'
	);
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'anchorline_action_links' );

/**
 * Links under the plugin description: the GitHub repository (unless the row
 * already links to it) and the author's plugin gallery.
 *
 * @param string[] $links Row meta links.
 * @param string   $file  Plugin basename of the row.
 * @return string[]
 */
function anchorline_plugin_row_meta( $links, $file ) {
	if ( plugin_basename( __FILE__ ) !== $file ) {
		return $links;
	}
	if ( false === strpos( implode( ' ', (array) $links ), 'https://github.com/gioxx/wp-anchorline' ) ) {
		$links[] = '<a href="https://github.com/gioxx/wp-anchorline" target="_blank" rel="noopener noreferrer">' . esc_html__( 'View on GitHub', 'anchorline' ) . '</a>';
	}
	$links[] = '<a href="https://wordpress.gxware.org/" target="_blank" rel="noopener noreferrer">' . esc_html__( 'More plugins by Gioxx', 'anchorline' ) . '</a>';

	return $links;
}
add_filter( 'plugin_row_meta', 'anchorline_plugin_row_meta', 10, 2 );
