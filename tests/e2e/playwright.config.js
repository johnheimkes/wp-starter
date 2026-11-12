// Browser tests against a running WordPress with the theme and plugin active.
// Set WP_BASE_URL to point elsewhere (default: WP-CLI's `wp server` on 8889).
const { defineConfig, devices } = require( '@playwright/test' );

module.exports = defineConfig( {
	testDir: '.',
	timeout: 30000,
	retries: process.env.CI ? 1 : 0,
	reporter: process.env.CI ? [ [ 'github' ], [ 'list' ] ] : 'list',
	// Approved screenshots for visual.spec.js, shared by every platform.
	snapshotPathTemplate: '{testDir}/__screenshots__/{arg}{ext}',
	updateSnapshots: process.env.UPDATE_SCREENSHOTS ? 'all' : 'none',
	use: {
		baseURL: process.env.WP_BASE_URL || 'http://127.0.0.1:8889',
		trace: 'retain-on-failure',
	},
	projects: [ { name: 'chromium', use: { ...devices[ 'Desktop Chrome' ] } } ],
} );
