# Anchorline - Menu Anchor Links

[Italiano](README.it.md)

A WordPress plugin for menus that link to sections of a page.

Available on the WordPress.org Plugin Directory: [Anchorline - Menu Anchor Links](https://wordpress.org/plugins/anchorline/).

Add a menu item that points to `https://example.com/#services` and WordPress marks it as the current page as soon as you are on the home page: it ignores the part after `#`, so every anchor item on that page looks "current" at the same time. Anchorline fixes that.

## What it does

**Always on, no settings:**

- Menu items that link to an anchor never get `current-menu-item` or `aria-current="page"`.
- Their parents lose the `current-menu-parent` and `current-menu-ancestor` classes they got only because of the anchor item, so dropdown parents are not highlighted either. Parents that are current for another reason keep their classes.
- A bare `#` (a common placeholder for dropdown parents) is not treated as an anchor.

**Optional scroll highlight** (Settings > Reading, off by default):

- While a section is on screen, its menu item gets `anchorline-active` and `aria-current="location"`.
- With "Theme highlight" on, it also gets `current-menu-item`, so the theme styles it like the current page with no extra CSS; meanwhile the page's own menu item steps aside, so only one item looks current.
- "Top offset" accounts for fixed or sticky headers.
- About 2 KB of vanilla JavaScript, loaded only when the option is on.

The server-side fix works with classic menus (`wp_nav_menu()`), which most themes use. The scroll highlight works with classic menus and the Navigation block.

## Developers

`anchorline_is_anchor_item` filters whether a menu item is treated as an anchor link:

```php
// Treat only links to the front page as anchors.
add_filter( 'anchorline_is_anchor_item', function ( $is_anchor, $item ) {
	return $is_anchor && 0 === strpos( $item->url, home_url( '/#' ) );
}, 10, 2 );
```

## Installation

From the WordPress dashboard: **Plugins > Add New**, search for "Anchorline", then install and activate it. Updates arrive through the usual WordPress update screen. The fix works as soon as the plugin is active; the scroll highlight is in Settings > Reading.

Without WordPress.org: from the [releases](https://github.com/gioxx/wp-anchorline/releases) page download `anchorline-<version>.zip` and upload it from **Plugins > Add New > Upload Plugin**. Updates from GitHub work with [Git Updater](https://git-updater.com/).

## License

[GPLv2 or later](LICENSE).

More plugins: [wordpress.gxware.org](https://wordpress.gxware.org/)
