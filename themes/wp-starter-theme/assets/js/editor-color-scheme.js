/**
 * Editor: "Preview light colour scheme" in the Options (⋮) menu.
 *
 * The site's default palette is Dark and switches to Light for visitors who
 * prefer it (App/Theme/ColorScheme.php). This lets editors check the light
 * variant while editing. It only changes the preview in this browser; the
 * saved content and site colours are untouched. Plain script, no build step.
 */
( function ( plugins, editor, element, i18n, data ) {
	var config = window.starterColorSchemePreview;
	var MenuItem = editor && editor.PluginMoreMenuItem;

	if ( ! config || ! MenuItem ) {
		return;
	}

	var KEY = 'starter-editor-preview-light';
	var STYLE_ID = 'starter-light-preview';

	function isOn() {
		try {
			return window.localStorage.getItem( KEY ) === '1';
		} catch ( e ) {
			return false;
		}
	}

	function remember( on ) {
		try {
			if ( on ) {
				window.localStorage.setItem( KEY, '1' );
			} else {
				window.localStorage.removeItem( KEY );
			}
		} catch ( e ) {}
	}

	/** The editor canvas: the iframe's document, or the page itself when not iframed. */
	function canvases() {
		var docs = [];

		document.querySelectorAll( 'iframe[name="editor-canvas"]' ).forEach( function ( frame ) {
			if ( frame.contentDocument && frame.contentDocument.head ) {
				docs.push( frame.contentDocument );
			}
		} );

		return docs.length ? docs : [ document ];
	}

	function apply( on ) {
		canvases().forEach( function ( doc ) {
			var style = doc.getElementById( STYLE_ID );

			if ( on && ! style ) {
				style = doc.createElement( 'style' );
				style.id = STYLE_ID;
				style.textContent = config.css;
				doc.head.appendChild( style );
			} else if ( ! on && style ) {
				style.remove();
			}
		} );
	}

	// The canvas iframe is recreated when switching templates or devices.
	data.subscribe( function () {
		apply( isOn() );
	} );

	function PreviewItem() {
		var state = element.useState( isOn() );
		var on = state[ 0 ];
		var setOn = state[ 1 ];

		return element.createElement(
			MenuItem,
			{
				icon: on ? 'yes' : undefined,
				role: 'menuitemcheckbox',
				isSelected: on,
				onClick: function () {
					remember( ! on );
					setOn( ! on );
					apply( ! on );
				},
			},
			i18n.__( 'Preview light colour scheme', 'wp-starter-theme' )
		);
	}

	plugins.registerPlugin( 'starter-color-scheme-preview', { render: PreviewItem } );
} )( window.wp.plugins, window.wp.editor, window.wp.element, window.wp.i18n, window.wp.data );
