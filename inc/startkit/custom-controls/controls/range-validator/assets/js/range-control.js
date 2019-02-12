wp.customize.controlConstructor['startkit-range'] = wp.customize.Control.extend({

	ready: function() {
		'use strict';

		var control = this,
			slider = control.container.find( '.startkit-range-defi' ),
			output = control.container.find( '.startkit-range-value' );

		slider[0].oninput = function() {
			control.setting.set( this.value );
		}

		if ( control.params.default !== false ) {
			var reset = control.container.find( '.startkit-resets-range-value' );

			reset[0].onclick = function() {
				control.setting.set( control.params.default );
			}
		}
	}

});
