/**
 * Contact details binding in the editor: show the saved phone, email,
 * address and opening hours in blocks connected to "Contact details" (wp-starter/contact), the
 * same as on the front end. The values come from Settings → General and are
 * read-only here.
 *
 * Plain script, no build step. Data: window.starterContactBinding.fields.
 */
( function ( blocks, data ) {
	if ( ! blocks.registerBlockBindingsSource ) {
		return;
	}

	var fields = ( window.starterContactBinding || {} ).fields || {};

	blocks.registerBlockBindingsSource( {
		name: 'wp-starter/contact',
		getValues: function ( props ) {
			var values = {};
			var attributes = props.select( 'core/block-editor' ).getBlockAttributes( props.clientId ) || {};

			Object.keys( props.bindings ).forEach( function ( attribute ) {
				var args = props.bindings[ attribute ].args || {};
				var keys = String( args.fields || 'phone,email' ).split( ',' );
				var lines = keys
					.map( function ( key ) {
						return fields[ key.trim() ] || '';
					} )
					.filter( Boolean );

				// Nothing saved yet: keep the block's own placeholder text.
				values[ attribute ] = lines.length ? lines.join( '<br>' ) : attributes[ attribute ];
			} );

			return values;
		},
		canUserEditValue: function () {
			return false;
		},
	} );
} )( window.wp.blocks, window.wp.data );
