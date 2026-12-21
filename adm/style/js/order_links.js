document.addEventListener('DOMContentLoaded', () => {
	'use strict';

	const form = document.getElementById('pages_order_links');
	if (!form) {
		return;
	}

	const draft = form.elements.namedItem('ordered_pages');
	const originalOrder = form.elements.namedItem('original_order').value;
	const save = form.elements.namedItem('save_order');
	const unsaved = document.getElementById('pages-order-unsaved');

	/**
	 * Request a browser confirmation before discarding an unsaved link order.
	 *
	 * @param {BeforeUnloadEvent} event Page unload event
	 */
	function warnBeforeLeaving(event) {
		event.preventDefault();
		event.returnValue = true; // Legacy browsers need a truthy value.
	}

	/**
	 * Toggle the save controls and navigation warning based on whether the link order changed.
	 */
	function updateSaveControls() {
		const dirty = draft.value !== originalOrder;
		save.disabled = !dirty;
		unsaved.hidden = !dirty;
		if (dirty) {
			window.addEventListener('beforeunload', warnBeforeLeaving);
		} else {
			window.removeEventListener('beforeunload', warnBeforeLeaving);
		}
	}

	form.addEventListener('click', event => {
		const button = event.target.closest('.pages-order-move');
		if (!button || button.disabled) {
			return;
		}

		const moveUp = button.name === 'move_up';
		const row = button.closest('tr');
		const neighbor = moveUp ? row.previousElementSibling : row.nextElementSibling;
		if (!neighbor) {
			return;
		}

		event.preventDefault();
		const body = row.parentNode;
		body.insertBefore(row, moveUp ? neighbor : neighbor.nextSibling);

		const rows = Array.from(body.rows);
		const order = rows.map((item, index) => {
			const first = index === 0;
			const last = index === rows.length - 1;
			const up = item.querySelector('[name="move_up"]');
			const down = item.querySelector('[name="move_down"]');
			item.querySelector('.pages-order-position').textContent = index + 1;
			up.disabled = first;
			down.disabled = last;

			return item.dataset.pageId;
		});
		draft.value = order.join(',');
		updateSaveControls();

		const focus = button.disabled ? row.querySelector(moveUp ? '[name="move_down"]' : '[name="move_up"]') : button;
		focus.focus();
	});

	form.addEventListener('submit', () => {
		window.removeEventListener('beforeunload', warnBeforeLeaving);
	});
	window.addEventListener('pageshow', updateSaveControls);
	updateSaveControls();
});
