/**
 * Carousel / Slider group styles: Interactivity API store.
 *
 * The markup and directives are rendered on the server (App/Blocks/Carousel.php).
 * This module counts the scroll positions (one dot each), keeps the current dot
 * in sync with scrolling, and handles the arrows, dots, arrow keys and autoplay.
 */
import { store, getContext, getElement, withScope } from '@wordpress/interactivity';

const reducedMotion = () => window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

const rootOf = ( el ) => el.closest( '[data-wp-interactive="wp-starter/carousel"]' );
const trackOf = ( el ) => rootOf( el ).querySelector( '.starter-carousel__track' );

/** Slides fully visible at once. */
function perView( track ) {
	const first = track.children[ 0 ];
	return Math.max( 1, Math.round( track.clientWidth / ( first.getBoundingClientRect().width || 1 ) ) );
}

/** Index of the slide at the start of the track. */
function currentIndex( track ) {
	const first = track.children[ 0 ];
	const step = first.getBoundingClientRect().width + parseFloat( getComputedStyle( track ).columnGap || 0 );
	return Math.round( track.scrollLeft / ( step || 1 ) );
}

/** Count scroll positions and rebuild the dots. */
function measure( el, context ) {
	const track = trackOf( el );
	const count = Math.max( 1, track.children.length - perView( track ) + 1 );

	if ( count !== context.pages.length ) {
		context.pages = Array.from( { length: count }, ( _, index ) => ( {
			index,
			label: context.dotLabel.replace( '%d', index + 1 ),
		} ) );
	}

	context.current = Math.min( currentIndex( track ), count - 1 );
}

/** Scroll to a position, wrapping around at either end. */
function go( el, index, context ) {
	const track = trackOf( el );
	const last = context.pages.length - 1;

	if ( index < 0 ) {
		index = last;
	} else if ( index > last ) {
		index = 0;
	}

	const slide = track.children[ index ];

	track.scrollTo( {
		left: slide.offsetLeft - track.offsetLeft,
		behavior: reducedMotion() ? 'auto' : 'smooth',
	} );
}

store( 'wp-starter/carousel', {
	state: {
		get playLabel() {
			const context = getContext();
			return context.stopped ? context.labels.play : context.labels.pause;
		},
		get isCurrentPage() {
			const context = getContext();
			return context.page.index === context.current ? 'true' : 'false';
		},
	},
	actions: {
		prev() {
			const context = getContext();
			go( getElement().ref, context.current - 1, context );
		},
		next() {
			const context = getContext();
			go( getElement().ref, context.current + 1, context );
		},
		goTo() {
			const context = getContext();
			go( getElement().ref, context.page.index, context );
		},
		onScroll() {
			const context = getContext();
			context.current = Math.min( currentIndex( getElement().ref ), context.pages.length - 1 );
		},
		onKey( event ) {
			const context = getContext();

			if ( event.key === 'ArrowLeft' || event.key === 'ArrowRight' ) {
				event.preventDefault();
				go( getElement().ref, context.current + ( event.key === 'ArrowLeft' ? -1 : 1 ), context );
			}
		},
		pause() {
			getContext().paused = true;
		},
		resume() {
			getContext().paused = false;
		},
		togglePlay() {
			const context = getContext();
			context.stopped = ! context.stopped;
		},
	},
	callbacks: {
		init() {
			const context = getContext();
			const { ref } = getElement();

			measure( ref, context );
			context.hydrated = true;

			if ( ! context.autoplay || reducedMotion() ) {
				// No autoplay, so no pause button either.
				context.autoplay = false;
				return undefined;
			}

			const timer = window.setInterval(
				withScope( () => {
					if ( ! context.paused && ! context.stopped ) {
						go( ref, context.current + 1, context );
					}
				} ),
				6000
			);

			return () => window.clearInterval( timer );
		},
		measure() {
			measure( getElement().ref, getContext() );
		},
	},
} );
