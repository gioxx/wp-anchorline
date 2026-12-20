=== Anchorline - Menu Anchor Links ===
Contributors: gioxx
Tags: menu, anchor, navigation, one page, scrollspy
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Menu items that link to a section of a page (like /#contact) stop looking like the current page. Optional highlight while the section is on screen.

== Description ==

Add a menu item that points to a section of your home page, like `https://example.com/#services`, and WordPress highlights it as the current page as soon as you are on the home page, even when nobody is looking at that section. WordPress ignores the part after `#` when it decides which menu item is current, so every anchor item on a page looks "current" at the same time.

Anchorline fixes that, with no settings needed:

* Menu items that link to an anchor never get `current-menu-item` or `aria-current="page"`.
* Their parent items lose the `current-menu-parent` and `current-menu-ancestor` classes they got only because of the anchor item, so dropdown parents are not highlighted either.
* A bare `#`, often used as a placeholder for dropdown parents, is not treated as an anchor.

Optionally, Anchorline can highlight an anchor item while its section is on screen (scroll spy):

* The item gets the `anchorline-active` class and `aria-current="location"`.
* It can also get `current-menu-item`, so your theme styles it like the current page without any extra CSS. Meanwhile the menu item of the page itself steps aside, so only one item looks current.
* A top offset setting accounts for fixed or sticky headers.
* The script is small (about 2 KB), has no dependencies, and is only loaded when the option is on.

Works with classic menus (`wp_nav_menu()`, used by most themes) for the server side fix. The scroll highlight works with classic menus and with the Navigation block.

== Installation ==

1. Install the plugin from Plugins > Add New, or upload the `anchorline` folder to `wp-content/plugins/`.
2. Activate it. The fix for anchor items works right away.
3. To highlight items on scroll, go to Settings > Reading, section "Menu anchor links (Anchorline)".

== Frequently Asked Questions ==

= Which menu items count as anchor links? =

Any item whose URL contains `#` followed by something, for example `/#contact`, `https://example.com/about/#team` or `#pricing`. A URL that is just `#` is ignored. Developers can change the rule with the `anchorline_is_anchor_item` filter, which receives the result and the menu item.

= My theme highlights items with a custom class, not current-menu-item. =

Leave "Theme highlight" off and style the `anchorline-active` class, which is always added while the section is on screen.

= The wrong item is highlighted with my sticky header. =

Set "Top offset" in Settings > Reading to the height of the header in pixels.

= Does it work with page caching? =

Yes. The server side fix changes the menu markup when the page is built, and the scroll highlight runs in the browser.

= Does it store any data or contact external services? =

It stores its three settings in one option, removed when you delete the plugin. It contacts no external service.

== Screenshots ==

1. Without Anchorline: on the home page every anchor item (Services, About us, Contact) is underlined as the current page, together with Home.
2. With Anchorline, no settings needed: only Home is marked as the current page.
3. Optional scroll highlight with a sticky header: the item of the section on screen is highlighted, and Home steps aside.
4. Settings > Reading: scroll highlight, top offset and theme highlight.

== Changelog ==

= 1.0.1 =
* Fix: with the scroll highlight and "Theme highlight" on, the page's own menu item now also loses `current_page_item` while a section is highlighted, so themes that style that class (like Twenty Twenty-One) no longer show two current items.

= 1.0.0 =
* First release: anchor menu items are never marked as current, parents included; optional scroll highlight with top offset and theme highlight.

== Upgrade Notice ==

= 1.0.1 =
Fixes two items looking current with the scroll highlight on themes that style current_page_item.

= 1.0.0 =
First release.
