# Changelog

All notable changes to this project are documented in this file.

## [1.0.0] - 2026-12-12

### Added
- Menu items that link to an in-page anchor are never marked as current (`current-menu-item`, `current_page_item`, `aria-current="page"`). Their parents lose the `current-menu-parent` / `current-menu-ancestor` state that came only from the anchor item.
- `anchorline_is_anchor_item` filter.
- Optional scroll highlight (Settings > Reading): `anchorline-active` and `aria-current="location"` on the item whose section is on screen, optional `current-menu-item` for theme styling, top offset for sticky headers. Works with classic menus and the Navigation block.
- Settings link on the Plugins screen, plus "View on GitHub" and "More plugins by Gioxx" links.

Born as a must-use plugin on [gioxx.org](https://gioxx.org), where the "Software" menu item links to a section of the home page.
