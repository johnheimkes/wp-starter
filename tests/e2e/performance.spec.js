/**
 * Performance budget: page weight, request count and layout shift for the home
 * page and the patterns page. The limits leave room to grow (measured in
 * November 2026: about 265 KB, 9 requests and no layout shift for the home
 * page); raise them deliberately if a feature really needs more.
 *
 * /patterns/ is a test page that holds every section pattern at once, so its
 * HTML grows with each new pattern (about 170 KB with 23 sections, December
 * 2026). It gets its own HTML limit; everything else uses the same budget.
 *
 * The theme uses system fonts, so no font files should load at all.
 */
const { test, expect } = require( '@playwright/test' );

const BUDGET = {
	requests: 20,
	htmlKB: 150,
	jsKB: 100,
	cssKB: 100,
	fontKB: 0,
	totalKB: 450,
	layoutShift: 0.05,
};

const PAGE_BUDGET = {
	'/patterns/': { htmlKB: 250 },
};

for ( const path of [ '/', '/patterns/' ] ) {
	test( `${ path } stays within the performance budget`, async ( { page } ) => {
		await page.goto( path, { waitUntil: 'load' } );

		const measured = await page.evaluate( async () => {
			const layoutShift = await new Promise( ( resolve ) => {
				let total = 0;
				new PerformanceObserver( ( list ) => {
					list.getEntries().forEach( ( entry ) => {
						if ( ! entry.hadRecentInput ) {
							total += entry.value;
						}
					} );
				} ).observe( { type: 'layout-shift', buffered: true } );
				setTimeout( () => resolve( total ), 1000 );
			} );

			const resources = performance.getEntriesByType( 'resource' );
			const navigation = performance.getEntriesByType( 'navigation' )[ 0 ];
			const kb = ( test ) => Math.round( resources.filter( test ).reduce( ( sum, entry ) => sum + ( entry.encodedBodySize || 0 ), 0 ) / 1024 );

			return {
				requests: resources.length + 1,
				htmlKB: Math.round( navigation.encodedBodySize / 1024 ),
				jsKB: kb( ( entry ) => /\.m?js(\?|$)/.test( entry.name ) ),
				cssKB: kb( ( entry ) => /\.css(\?|$)/.test( entry.name ) ),
				fontKB: kb( ( entry ) => /\.woff2?(\?|$)/.test( entry.name ) ),
				totalKB: kb( () => true ) + Math.round( navigation.encodedBodySize / 1024 ),
				layoutShift: Number( layoutShift.toFixed( 3 ) ),
			};
		} );

		console.log( `${ path }: ${ JSON.stringify( measured ) }` );

		const budget = { ...BUDGET, ...PAGE_BUDGET[ path ] };
		const over = Object.keys( budget ).filter( ( key ) => measured[ key ] > budget[ key ] ).map( ( key ) => `${ key }: ${ measured[ key ] } > ${ budget[ key ] }` );
		expect( over ).toEqual( [] );
	} );
}
