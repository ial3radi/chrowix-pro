/**
 * Customizer controls toggles
 *
 * @package Chromax
 */

( function( $ ) {

	/* Internal shorthand */
	var api = wp.customize;

	/**
	 * Trigger hooks
	 */
	CHROMAXControlTrigger = {

	    /**
	     * Trigger a hook.
	     *
	     * @since 1.0.0
	     * @method triggerHook
	     * @param {String} hook The hook to trigger.
	     * @param {Array} args An array of args to pass to the hook.
		 */
	    triggerHook: function( hook, args )
	    {
	    	$( 'body' ).trigger( 'chromax-control-trigger.' + hook, args );
	    },

	    /**
	     * Add a hook.
	     *
	     * @since 1.0.0
	     * @method addHook
	     * @param {String} hook The hook to add.
	     * @param {Function} callback A function to call when the hook is triggered.
	     */
	    addHook: function( hook, callback )
	    {
	    	$( 'body' ).on( 'chromax-control-trigger.' + hook, callback );
	    },

	    /**
	     * Remove a hook.
	     *
	     * @since 1.0.0
	     * @method removeHook
	     * @param {String} hook The hook to remove.
	     * @param {Function} callback The callback function to remove.
	     */
	    removeHook: function( hook, callback )
	    {
		    $( 'body' ).off( 'chromax-control-trigger.' + hook, callback );
	    },
	};

	/**
	 * Helper class that contains data for showing and hiding controls.
	 *
	 * @since 1.0.0
	 * @class CHROMAXCustomizerToggles
	 */
	CHROMAXCustomizerToggles = {
		
		/**
		 *  chromax_enable_post_excerpt
		 */
		'chromax_enable_post_excerpt' :
		[
			{
				controls: [
					'chromax_post_excerpt_length',
					'chromax_blog_excerpt_more',
					'chromax_show_post_btn',
					'chromax_read_btn_txt',
				],
				callback: function( chromax_enable_post_excerpt ) {

					var chromax_enable_post_excerpt = api( 'chromax_enable_post_excerpt' ).get();

					if ( '1' == chromax_enable_post_excerpt ) {
						return true;
					}
					return false;
				}
			}
		],
		
		
	};

} )( jQuery );
