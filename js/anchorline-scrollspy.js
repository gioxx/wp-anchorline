/**
 * Anchorline: highlight a menu anchor link while its section is on screen.
 *
 * Works with classic menus (.menu-item) and the Navigation block
 * (.wp-block-navigation-item). Only links that point to an element of the
 * current page are tracked; everything else is left alone.
 */
( function () {
	'use strict';

	var settings = window.anchorlineSettings || {};
	var offset = parseInt( settings.offset, 10 ) || 0;
	var useCurrentClass = settings.currentClass !== false;

	var ACTIVE = 'anchorline-active';
	var CURRENT = 'current-menu-item';
	var SUSPENDED = 'anchorline-suspended';

	function samePage( url ) {
		return url.origin === window.location.origin &&
			url.pathname.replace( /\/+$/, '' ) === window.location.pathname.replace( /\/+$/, '' );
	}

	function init() {
		var links = document.querySelectorAll(
			'.menu-item > a[href*="#"], .wp-block-navigation-item a[href*="#"]'
		);
		var entries = [];
		var targets = [];

		Array.prototype.forEach.call( links, function ( link ) {
			var url, id, target, item;
			try {
				url = new URL( link.getAttribute( 'href' ), window.location.href );
				id = decodeURIComponent( url.hash.slice( 1 ) );
			} catch ( e ) {
				return;
			}
			if ( ! id || ! samePage( url ) ) {
				return;
			}
			target = document.getElementById( id );
			item = link.closest( 'li' );
			if ( ! target || ! item ) {
				return;
			}
			entries.push( { link: link, item: item, target: target } );
			if ( targets.indexOf( target ) === -1 ) {
				targets.push( target );
			}
		} );

		if ( ! entries.length ) {
			return;
		}

		// Items WordPress marked as the current page (not anchors): they step
		// aside while a section is highlighted, so only one item looks current.
		var pageItems = Array.prototype.filter.call(
			document.querySelectorAll( '.' + CURRENT + ', .current_page_item' ),
			function ( el ) {
				return ! entries.some( function ( entry ) {
					return entry.item === el;
				} );
			}
		);

		var active = null;
		var ticking = false;

		function pick() {
			var line = offset + window.innerHeight * 0.25;
			var best = null;
			var bestTop = -Infinity;
			var atBottom = window.innerHeight + window.scrollY >=
				document.documentElement.scrollHeight - 2;

			targets.forEach( function ( target ) {
				var top = target.getBoundingClientRect().top;
				// At the bottom of the page the last sections may never reach
				// the line: take the lowest one that is on screen.
				var limit = atBottom ? window.innerHeight : line;
				if ( top <= limit && top > bestTop ) {
					best = target;
					bestTop = top;
				}
			} );

			return best;
		}

		function apply( target ) {
			if ( target === active ) {
				return;
			}
			active = target;

			entries.forEach( function ( entry ) {
				var on = entry.target === target;
				entry.item.classList.toggle( ACTIVE, on );
				if ( useCurrentClass ) {
					entry.item.classList.toggle( CURRENT, on );
				}
				if ( on ) {
					entry.link.setAttribute( 'aria-current', 'location' );
				} else if ( entry.link.getAttribute( 'aria-current' ) === 'location' ) {
					entry.link.removeAttribute( 'aria-current' );
				}
			} );

			if ( useCurrentClass ) {
				pageItems.forEach( function ( el ) {
					if ( target ) {
						if ( el.classList.contains( CURRENT ) ) {
							el.classList.remove( CURRENT );
							el.classList.add( SUSPENDED );
						}
					} else if ( el.classList.contains( SUSPENDED ) ) {
						el.classList.remove( SUSPENDED );
						el.classList.add( CURRENT );
					}
				} );
			}
		}

		function update() {
			ticking = false;
			apply( pick() );
		}

		function schedule() {
			if ( ! ticking ) {
				ticking = true;
				window.requestAnimationFrame( update );
			}
		}

		window.addEventListener( 'scroll', schedule, { passive: true } );
		window.addEventListener( 'resize', schedule );
		window.addEventListener( 'hashchange', schedule );
		window.addEventListener( 'load', schedule );
		update();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
