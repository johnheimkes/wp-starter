/**
 * Colour scheme toggle: editor preview (the front end is rendered by render.php).
 * Plain script, no build step.
 */
( function ( blocks, blockEditor, element, i18n ) {
	var el = element.createElement;

	blocks.registerBlockType( 'wp-starter/color-scheme-toggle', {
		edit: function () {
			return el(
				'div',
				blockEditor.useBlockProps(),
				el(
					'span',
					{ className: 'starter-color-scheme-toggle', title: i18n.__( 'Switch to light mode', 'wp-starter-theme' ) },
					el(
						'svg',
						{ className: 'starter-color-scheme-toggle__sun', width: 24, height: 24, viewBox: '0 0 24 24', fill: 'none', stroke: 'currentColor', strokeWidth: 2, strokeLinecap: 'round', 'aria-hidden': true },
						el( 'circle', { cx: 12, cy: 12, r: 4.5 } ),
						el( 'path', { d: 'M12 1.5v2.5M12 20v2.5M1.5 12H4M20 12h2.5M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M4.6 19.4l1.8-1.8M17.6 6.4l1.8-1.8' } )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.element, window.wp.i18n );
