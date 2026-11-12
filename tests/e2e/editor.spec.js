/**
 * Editor checks: every theme template, template part and pattern parses as
 * valid blocks with the WordPress version under test. Block markup changes
 * between WordPress versions (e.g. WordPress 7 moved text alignment into
 * block supports), and an invalid block shows "This block contains unexpected
 * or invalid content" to editors. This catches that before a site does.
 *
 * Signs in with WP_USER / WP_PASSWORD (default admin / password, the throwaway
 * install made in CI).
 */
const { test, expect } = require( '@playwright/test' );

const USER = process.env.WP_USER || 'admin';
const PASSWORD = process.env.WP_PASSWORD || 'password';

async function signIn( page ) {
	await page.goto( '/wp-login.php' );
	await page.fill( '#user_login', USER );
	await page.fill( '#user_pass', PASSWORD );
	await page.click( '#wp-submit' );
	await page.waitForURL( /wp-admin/ );
}

test( 'every template, template part and pattern is valid in the editor', async ( { page } ) => {
	await signIn( page );
	await page.goto( '/wp-admin/post-new.php?post_type=page' );
	await page.waitForFunction( () => window.wp?.blocks?.getBlockTypes?.().length > 50 && window.wp.apiFetch );

	const result = await page.evaluate( async () => {
		const sources = [];
		const templates = await wp.apiFetch( { path: '/wp/v2/templates?context=edit&per_page=100' } );
		const parts = await wp.apiFetch( { path: '/wp/v2/template-parts?context=edit&per_page=100' } );
		const patterns = await wp.apiFetch( { path: '/wp/v2/block-patterns/patterns' } );

		[ ...templates, ...parts ]
			.filter( ( item ) => item.theme === 'wp-starter-theme' )
			.forEach( ( item ) => sources.push( [ `${ item.type } ${ item.slug }`, item.content.raw ] ) );

		patterns
			.filter( ( pattern ) => pattern.name.startsWith( 'wp-starter/' ) )
			.forEach( ( pattern ) => sources.push( [ `pattern ${ pattern.name }`, pattern.content ] ) );

		const invalid = [];
		const walk = ( blocks, where ) =>
			blocks.forEach( ( block ) => {
				if ( block.isValid === false ) {
					invalid.push( `${ where }: ${ block.name }` );
				}
				walk( block.innerBlocks || [], where );
			} );

		sources.forEach( ( [ where, content ] ) => walk( wp.blocks.parse( content ), where ) );

		return { checked: sources.map( ( [ where ] ) => where ), invalid };
	} );

	expect( result.checked.length ).toBeGreaterThan( 20 );
	expect( result.invalid ).toEqual( [] );
} );

test( 'the patterns page opens in the editor without changes', async ( { page } ) => {
	await signIn( page );

	const [ pattern ] = await ( await page.request.get( '/wp-json/wp/v2/pages?slug=patterns' ) ).json();
	await page.goto( `/wp-admin/post.php?post=${ pattern.id }&action=edit` );
	await page.waitForFunction( () => window.wp?.data?.select( 'core/editor' )?.getCurrentPostId() );
	await page.waitForTimeout( 1500 );

	// Opening a page must not mark it as changed: that happens when the
	// editor has to rewrite block markup.
	const dirty = await page.evaluate( () => wp.data.select( 'core/editor' ).isEditedPostDirty() );
	expect( dirty ).toBe( false );
} );
