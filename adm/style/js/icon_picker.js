document.addEventListener('DOMContentLoaded', () => {
	'use strict';

	const field = document.getElementById('page_icon_font');
	const list = document.getElementById('pages-font-awesome-icons');
	const viewport = window.visualViewport;
	let names = [];
	let active = -1;
	let preferredHeight = 0;

	/**
	 * Read and sort the icon names exposed by the active Font Awesome stylesheet.
	 *
	 * @returns {Promise<string[]>} Available icon names, or an empty list if the stylesheet cannot be read
	 */
	async function loadIconNames() {
		const url = new URL(list.dataset.stylesheet, document.baseURI).href;
		const stylesheet = Array.from(document.styleSheets).find(sheet => sheet.href === url);
		if (!stylesheet) {
			return [];
		}

		let selectors;
		try {
			selectors = Array.from(stylesheet.cssRules, rule => rule.selectorText || '').join(',');
		} catch (error) {
			// Cross-origin stylesheets can only be read if the host allows CORS.
			try {
				const response = await fetch(url);
				if (!response.ok) {
					return [];
				}
				selectors = await response.text();
			} catch (error) {
				return [];
			}
		}

		const iconSelector = /(?:^|[{},])\s*\.fa-([a-z][a-z\d-]+)::?before\s*(?=[,{]|$)/g;
		const found = new Set();
		let match;
		while ((match = iconSelector.exec(selectors)) !== null) {
			found.add(match[1]);
		}

		return Array.from(found).sort();
	}

	/**
	 * Hide suggestions and clear the active option.
	 */
	function close() {
		list.hidden = true;
		field.setAttribute('aria-expanded', 'false');
		field.removeAttribute('aria-activedescendant');
		active = -1;
	}

	/**
	 * Place suggestions above or below the field and constrain their height to the viewport.
	 */
	function positionList() {
		if (list.hidden) {
			return;
		}

		const anchor = field.parentElement.getBoundingClientRect();
		const top = viewport ? viewport.offsetTop : 0;
		const height = viewport ? viewport.height : document.documentElement.clientHeight;
		const above = anchor.top - top;
		const below = top + height - anchor.bottom;
		const openAbove = below < preferredHeight && above > below;
		const available = openAbove ? above : below;
		list.classList.toggle('pages-icon-options-above', openAbove);
		list.style.setProperty('--pages-icon-options-height', `${Math.max(0, Math.min(preferredHeight, available))}px`);
	}

	/**
	 * Measure the natural suggestion list height, then fit it to the viewport.
	 */
	function fitList() {
		if (!list.hidden) {
			list.style.removeProperty('--pages-icon-options-height');
			preferredHeight = list.offsetHeight;
			positionList();
		}
	}

	/**
	 * Filter available icons by the current field value and display matching suggestions.
	 */
	function showMatches() {
		const query = field.value.trim().toLowerCase().replace(/^fa-/, '');
		const matches = names.filter(name => name.includes(query));
		close();
		list.textContent = '';
		if (!matches.length) {
			return;
		}

		const options = document.createDocumentFragment();
		matches.forEach((name, index) => {
			const option = document.createElement('span');
			option.id = `${list.id}-${index}`;
			option.className = 'pages-icon-option';
			option.setAttribute('role', 'option');
			option.setAttribute('aria-selected', 'false');

			const icon = document.createElement('i');
			icon.className = `icon fa pages-font-icon fa-${name} fa-fw`;
			icon.setAttribute('aria-hidden', 'true');
			const label = document.createElement('span');
			label.textContent = name;

			option.appendChild(icon);
			option.appendChild(label);
			options.appendChild(option);
		});
		list.appendChild(options);
		list.scrollTop = 0;
		list.hidden = false;
		fitList();
		field.setAttribute('aria-expanded', 'true');
	}

	/**
	 * Apply the selected icon and notify the preview of the field change.
	 *
	 * @param {HTMLElement} option Selected icon suggestion
	 */
	function choose(option) {
		field.value = option.textContent;
		field.dispatchEvent(new Event('input', {bubbles: true}));
		close();
	}

	field.addEventListener('focus', showMatches);
	field.addEventListener('click', () => {
		if (list.hidden) {
			showMatches();
		}
	});
	field.addEventListener('input', showMatches);
	field.addEventListener('blur', close);
	field.form.addEventListener('reset', close);
	window.addEventListener('resize', fitList);
	window.addEventListener('scroll', positionList, {passive: true});
	if (viewport) {
		viewport.addEventListener('resize', fitList);
		viewport.addEventListener('scroll', positionList, {passive: true});
	}

	field.addEventListener('keydown', event => {
		if (event.isComposing) {
			return;
		}

		if (!list.hidden && event.key === 'Escape') {
			event.preventDefault();
			close();
		} else if (!list.hidden && event.key === 'Enter' && active >= 0) {
			event.preventDefault();
			choose(list.children[active]);
		} else if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
			if (list.hidden) {
				showMatches();
			}
			if (list.hidden) {
				return;
			}

			event.preventDefault();
			const last = list.children.length - 1;
			if (active >= 0) {
				list.children[active].setAttribute('aria-selected', 'false');
			}
			if (event.key === 'ArrowUp') {
				active = active < 0 ? last : Math.max(0, active - 1);
			} else {
				active = Math.min(last, active + 1);
			}
			const option = list.children[active];
			option.setAttribute('aria-selected', 'true');
			field.setAttribute('aria-activedescendant', option.id);
			option.scrollIntoView({block: 'nearest'});
		}
	});

	list.addEventListener('mousedown', event => {
		if (event.target.closest('.pages-icon-option')) {
			event.preventDefault();
		}
	});
	list.addEventListener('click', event => {
		const option = event.target.closest('.pages-icon-option');
		if (option) {
			choose(option);
		}
	});

	loadIconNames().then(available => {
		names = available;
		if (document.activeElement === field) {
			showMatches();
		}
	});
});
