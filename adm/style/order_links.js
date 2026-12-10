(function($) {

'use strict';

$(function() {
	var $form = $('#pages_order_links');
	var $draft = $form.find('[name="ordered_pages"]');
	var originalOrder = $form.find('[name="original_order"]').val();
	var $save = $form.find('[name="save_order"]');
	var $unsaved = $('#pages-order-unsaved');

	function warnBeforeLeaving(event) {
		event.preventDefault();
		event.returnValue = '';
	}

	function updateSaveControls() {
		var dirty = $draft.val() !== originalOrder;
		$save.prop('disabled', !dirty);
		$unsaved.prop('hidden', !dirty);
		if (dirty) {
			window.addEventListener('beforeunload', warnBeforeLeaving);
		} else {
			window.removeEventListener('beforeunload', warnBeforeLeaving);
		}
	}

	$form.on('click', '.pages-order-move', function(event) {
		var moveUp = this.name === 'move_up';
		var callbacks = typeof phpbb !== 'undefined' && phpbb.ajaxCallbacks;
		var moveRow = callbacks && callbacks[moveUp ? 'row_up' : 'row_down'];
		if (typeof moveRow !== 'function') {
			return;
		}

		event.preventDefault();
		// Use the ACP row and icon updates without making an AJAX request.
		moveRow.call(this, {success: true});

		var $rows = $form.find('tbody tr');
		var order = $rows.map(function(index) {
			var $row = $(this);
			$row.find('.pages-order-position').text(index + 1);
			$row.find('[name="move_up"]').prop('disabled', index === 0);
			$row.find('[name="move_down"]').prop('disabled', index === $rows.length - 1);
			return $row.attr('data-page-id');
		}).get().join(',');
		$draft.val(order);
		updateSaveControls();

		var $row = $(this).closest('tr');
		var $focus = this.disabled ? $row.find(moveUp ? '[name="move_down"]' : '[name="move_up"]') : $(this);
		$focus.trigger('focus');
	});

	$form.on('submit', function() {
		window.removeEventListener('beforeunload', warnBeforeLeaving);
	});
	$(window).on('pageshow', updateSaveControls);
	updateSaveControls();
});

})(jQuery);
