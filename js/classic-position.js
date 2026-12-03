/**
 * Move the Featured Image Alt Text meta box to sit directly under the Featured Image box.
 */
(function ($) {
	'use strict';

	$(function () {
		var $featured = $('#postimagediv');
		var $altBox   = $('#fiat_featured_alt_box');

		if ($featured.length && $altBox.length) {
			$altBox.insertAfter($featured);
		}
	});
})(jQuery);
