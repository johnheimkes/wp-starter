/**
 * Smoke tests and an accessibility scan of the theme's front end.
 * Pages: the home page, /patterns/ (every section pattern, made by setup.php),
 * WordPress's sample page, and the Projects archive and sample project (also
 * made by setup.php).
 */
const { test, expect } = require( '@playwright/test' );
const AxeBuilder = require( '@axe-core/playwright' ).default;

const PAGES = [ '/', '/patterns/', '/sample-page/', '/projects/', '/projects/sample-project/' ];

// The default (Dark) scheme plus every colour preset in styles/. Presets are
// applied per request by the test helper plugin tests/e2e/preset-switcher.php.
const PRESETS = [ '', 'light', 'midnight', 'sand', 'mono', 'slate', 'sage', 'lagoon', 'plum', 'graphite', 'pine', 'dusk' ];

/** Fail the test on any uncaught error or console error. */
function watchErrors( page ) {
	const errors = [];
	page.on( 'pageerror', ( error ) => errors.push( error.message ) );
	page.on( 'console', ( message ) => {
		if ( message.type() === 'error' ) {
			errors.push( message.text() );
		}
	} );
	return errors;
}

for ( const path of PAGES ) {
	test( `${ path } loads with a skip link and no errors`, async ( { page } ) => {
		const errors = watchErrors( page );
		const response = await page.goto( path );

		expect( response.status() ).toBe( 200 );
		await expect( page.locator( '.skip-link' ) ).toHaveAttribute( 'href', /#/ );
		await expect( page.locator( 'main' ) ).toHaveCount( 1 );
		await expect( page.locator( '.site-header' ) ).toBeVisible();
		expect( errors ).toEqual( [] );
	} );
}

for ( const preset of PRESETS ) {
	for ( const path of PAGES ) {
		const url = preset ? `${ path }?preset=${ preset }` : path;

		test( `${ url } has no serious accessibility problems`, async ( { page } ) => {
			// The default scheme is tested dark; Light is covered by the "light" preset.
			await page.emulateMedia( { colorScheme: 'dark' } );
			await page.goto( url );
			// Let carousels hydrate so their controls are scanned too.
			await page.waitForLoadState( 'networkidle' );

			const results = await new AxeBuilder( { page } )
				.withTags( [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ] )
				.analyze();

			const problems = results.violations
				.filter( ( violation ) => [ 'serious', 'critical' ].includes( violation.impact ) )
				.map( ( violation ) => `${ violation.id }: ${ violation.help } — ${ violation.nodes.map( ( node ) => node.target.join( ' ' ) ).slice( 0, 5 ).join( ', ' ) }` );

			expect( problems ).toEqual( [] );
		} );
	}
}

test( 'mobile menu opens and closes', async ( { page } ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( '/' );

	await page.getByRole( 'button', { name: 'Open menu' } ).click();
	const menu = page.locator( '.site-header .wp-block-navigation__responsive-container' );
	await expect( menu ).toHaveClass( /is-menu-open/ );

	await page.getByRole( 'button', { name: 'Close menu' } ).click();
	await expect( menu ).not.toHaveClass( /is-menu-open/ );
} );

/**
 * Elements that aren't inside `container` but are the topmost thing at some
 * point of its box, sampled on a grid: anything listed paints over it.
 */
function coveringElements( container ) {
	return container.evaluate( ( element ) => {
		const box = element.getBoundingClientRect();
		const found = new Set();
		for ( let x = box.left + 2; x < box.right; x += 8 ) {
			for ( let y = box.top + 2; y < box.bottom; y += 6 ) {
				const top = document.elementFromPoint( x, y );
				if ( top && ! element.contains( top ) ) {
					found.add( `${ top.tagName.toLowerCase() }.${ [ ...top.classList ].join( '.' ) }` );
				}
			}
		}
		return [ ...found ];
	} );
}

// The header's dropdown hangs over the first section (a Cover block hero on
// the home page); it must paint above it and take the clicks.
for ( const path of [ '/', '/patterns/', '/projects/sample-project/' ] ) {
	test( `${ path } header dropdown opens above the page`, async ( { page } ) => {
		await page.setViewportSize( { width: 1280, height: 800 } );
		await page.emulateMedia( { reducedMotion: 'reduce' } );
		await page.goto( path );

		const item = page.locator( '.site-header .wp-block-navigation-submenu' ).first();
		await item.hover();
		const submenu = item.locator( '.wp-block-navigation__submenu-container' );
		await expect( submenu.getByRole( 'link', { name: 'Sample project' } ) ).toBeVisible();

		expect( await coveringElements( submenu ) ).toEqual( [] );
		await submenu.getByRole( 'link', { name: 'Sample project' } ).click();
		await expect( page ).toHaveURL( /\/projects\/sample-project\/$/ );
	} );
}

test( 'mobile menu covers the whole page', async ( { page } ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.goto( '/patterns/' );

	await page.getByRole( 'button', { name: 'Open menu' } ).click();
	const menu = page.locator( '.site-header .wp-block-navigation__responsive-container.is-menu-open' );
	await expect( menu ).toBeVisible();

	expect( await coveringElements( menu ) ).toEqual( [] );
} );

test( 'colour scheme toggle switches and remembers the choice', async ( { page } ) => {
	await page.goto( '/' );

	const html = page.locator( 'html' );
	const toggle = page.locator( '.starter-color-scheme-toggle' );
	const base = () => page.evaluate( () => getComputedStyle( document.documentElement ).getPropertyValue( '--wp--preset--color--base' ).trim() );

	const before = await base();
	await toggle.click();
	await expect( html ).toHaveAttribute( 'data-color-scheme', /light|dark/ );
	const scheme = await html.getAttribute( 'data-color-scheme' );
	expect( await base() ).not.toBe( before );

	await page.reload();
	await expect( html ).toHaveAttribute( 'data-color-scheme', scheme );
} );

test( 'slider: autoplay has a pause button', async ( { page } ) => {
	await page.goto( '/patterns/' );

	const play = page.locator( '[data-wp-interactive="wp-starter/carousel"] .starter-carousel__play' ).first();
	await expect( play ).toBeVisible();
	await expect( play ).toHaveAttribute( 'aria-label', 'Pause slideshow' );

	await play.click();
	await expect( play ).toHaveAttribute( 'aria-label', 'Play slideshow' );

	await play.click();
	await expect( play ).toHaveAttribute( 'aria-label', 'Pause slideshow' );
} );

test( 'slider: no autoplay or pause button with reduced motion', async ( { page } ) => {
	await page.emulateMedia( { reducedMotion: 'reduce' } );
	await page.goto( '/patterns/' );

	const carousel = page.locator( '[data-wp-interactive="wp-starter/carousel"]' ).filter( { has: page.locator( '.starter-carousel__play' ) } ).first();
	await expect( carousel ).toHaveClass( /is-hydrated/ );
	await expect( carousel.locator( '.starter-carousel__play' ) ).toBeHidden();
} );

test( 'slider: arrows and dots move between slides', async ( { page } ) => {
	await page.goto( '/patterns/' );

	const carousel = page.locator( '[data-wp-interactive="wp-starter/carousel"]' ).first();
	await expect( carousel ).toHaveClass( /is-hydrated/ );

	const dots = carousel.locator( '.starter-carousel__dot' );
	const current = carousel.locator( '.starter-carousel__dot[aria-current="true"]' );
	expect( await dots.count() ).toBeGreaterThan( 1 );
	await expect( current ).toHaveAttribute( 'aria-label', 'Go to slide 1' );

	await carousel.locator( '.starter-carousel__arrow--next' ).click();
	await expect( current ).toHaveAttribute( 'aria-label', 'Go to slide 2' );

	await dots.last().click();
	await expect( dots.last() ).toHaveAttribute( 'aria-current', 'true' );

	await carousel.locator( '.starter-carousel__arrow--next' ).click();
	await expect( current ).toHaveAttribute( 'aria-label', 'Go to slide 1' );
} );
