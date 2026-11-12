/**
 * Screenshot comparisons: full-page screenshots of the home page and the page
 * with every pattern, in the default Dark scheme and in Light, compared with
 * the approved images in tests/e2e/__screenshots__. Any visible change fails
 * the check, and the run's "playwright-traces" artifact shows the difference.
 *
 * After an intended visual change, the failing run's "playwright-traces-latest"
 * artifact holds the new images (*-actual.png): check them, then copy them over
 * the files in tests/e2e/__screenshots__ (dropping "-actual") and commit.
 *
 * Runs on the current WordPress release only (nightly may change core styles).
 */
const { test, expect } = require( '@playwright/test' );

test.skip( process.env.WP_VERSION === 'nightly', 'Screenshots are compared on the current WordPress release only.' );

const SHOTS = [
	[ 'home', '/' ],
	[ 'home-light', '/?preset=light' ],
	[ 'patterns', '/patterns/' ],
	[ 'patterns-light', '/patterns/?preset=light' ],
];

for ( const [ name, url ] of SHOTS ) {
	test( `${ name } looks as approved`, async ( { page } ) => {
		await page.setViewportSize( { width: 1280, height: 800 } );
		// Dark system setting (the default scheme), and no autoplay or transitions.
		await page.emulateMedia( { colorScheme: 'dark', reducedMotion: 'reduce' } );
		await page.goto( url, { waitUntil: 'networkidle' } );
		await page.evaluate( () => document.fonts.ready );

		await expect( page ).toHaveScreenshot( `${ name }.png`, {
			fullPage: true,
			animations: 'disabled',
			caret: 'hide',
			// Dates and the copyright year change over time.
			mask: [ page.locator( 'time, .wp-block-post-date, .site-footer [class*="copyright"], .site-footer p:last-child' ) ],
			maxDiffPixelRatio: 0.01,
		} );
	} );
}
