/*
 * Bewegung: Auftritt, Scrollen, Kopfzeile.
 *
 * Ohne JavaScript bleibt die Seite ruhig stehen: Erst die Klasse md-motion
 * schaltet die Auftritte ein, die das CSS sonst nicht zeigt. Ist im System
 * „Bewegung reduzieren" gesetzt, passiert gar nichts.
 *
 * Die Datei steht im Kopf, damit md-motion vor dem ersten Aufbau sitzt.
 * Alles, was das DOM braucht, wartet auf DOMContentLoaded.
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' );

	if ( reduce && reduce.matches ) {
		return;
	}

	root.classList.add( 'md-motion' );

	function start() {
		/* Eine Einheit ist das kleinste Element, das steigt: Überschrift, Absatz,
		   Bild, Zeile, Karte, Traum. Die Einheit schluckt ihren Inhalt, damit nicht
		   jeder Absatz in einer Zeile einzeln anfliegt. */
		var UNIT = 'h1,h2,h3,p,figure,.wp-block-buttons,.md-news-row,.md-list-row,.md-term-row,.md-card,.md-dream';

		function unitsIn( section ) {
			if ( section.matches( UNIT ) ) {
				return [ section ];
			}

			return Array.prototype.filter.call( section.querySelectorAll( UNIT ), function ( el ) {
				return ! ( el.parentElement && el.parentElement.closest( UNIT ) );
			} );
		}

		function kindOf( el ) {
			if ( el.matches( 'h1,h2' ) ) {
				return 'type';
			}
			/* Karten bleiben ohne Verschiebung: eine davon klebt am Rand. */
			if ( el.matches( '.md-card' ) ) {
				return 'fade';
			}
			return 'unit';
		}

		if ( 'IntersectionObserver' in window ) {
			/* Die Maske der Überschriften schneidet das Element selbst weg — ein
			   IntersectionObserver darauf meldet nie eine Schnittmenge. Beobachtet
			   wird deshalb die Box darüber, gesetzt wird die Klasse am Element. */
			var watched = new Map();

			var io = new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( ! entry.isIntersecting ) {
						return;
					}

					( watched.get( entry.target ) || [] ).forEach( function ( el ) {
						el.classList.add( 'md-in' );
					} );
					io.unobserve( entry.target );
				} );
			}, { rootMargin: '0px 0px -12% 0px', threshold: 0.01 } );

			function watch( proxy, el ) {
				if ( ! watched.has( proxy ) ) {
					watched.set( proxy, [] );
					io.observe( proxy );
				}
				watched.get( proxy ).push( el );
			}

			Array.prototype.forEach.call( document.querySelectorAll( '.entry-content > *' ), function ( section ) {
				if ( section.classList.contains( 'md-hero' ) ) {
					return;
				}

				unitsIn( section ).forEach( function ( el, index ) {
					if ( el.closest( '.md-hero' ) ) {
						return;
					}

					var kind = kindOf( el );
					el.setAttribute( 'data-md-rv', kind );
					el.style.setProperty( '--md-i', String( Math.min( index, 5 ) ) );
					/* Die Maske der Überschrift schneidet das Element selbst weg — ein
					   IntersectionObserver darauf meldet nie eine Schnittmenge. Beobachtet
					   wird deshalb die Box darüber, gesetzt wird die Klasse am Element. */
					watch( kind === 'type' ? el.parentElement : el, el );
				} );
			} );
		}

		/* Kopfzeile: setzt sich beim Scrollen zusammen, die orange Linie zeigt,
		   wie weit die Seite gelesen ist. Die Marke im Hero zieht leicht nach. */
		var header = document.querySelector( '.md-header' );
		var hero = document.querySelector( '.md-hero' );
		var ticking = false;

		function onScroll() {
			var y = window.pageYOffset || document.documentElement.scrollTop;
			var max = document.documentElement.scrollHeight - window.innerHeight;
			var progress = max > 0 ? Math.min( 1, Math.max( 0, y / max ) ) : 0;

			root.style.setProperty( '--md-progress', progress.toFixed( 4 ) );

			if ( header ) {
				header.classList.toggle( 'md-scrolled', y > 12 );
			}

			if ( hero && y < hero.offsetHeight * 1.5 ) {
				hero.style.setProperty( '--md-parallax', ( y * -0.1 ).toFixed( 1 ) + 'px' );
			}

			ticking = false;
		}

		function requestScroll() {
			if ( ticking ) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame( onScroll );
		}

		window.addEventListener( 'scroll', requestScroll, { passive: true } );
		onScroll();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', start );
	} else {
		start();
	}
}() );
