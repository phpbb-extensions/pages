document.addEventListener('DOMContentLoaded', () => {
	'use strict';

	const form = document.getElementById('add_edit_page');
	const route = document.getElementById('page_route');
	const iconField = document.getElementById('page_icon_font');
	const preview = document.getElementById('pages-icon-preview');
	const status = document.getElementById('pages-parse-status');
	const htmlParser = form.querySelector('.html-on');
	const otherParsers = form.querySelectorAll('.html-off');
	const toolbar = document.getElementById('pages-bbcode-toolbar');
	const editor = form.querySelector('.pages-editor');
	const iconPreviews = JSON.parse(preview.dataset.icons || '{}');
	const rootPath = preview.dataset.root;
	const fontIcon = preview.querySelector('i');
	const variants = preview.querySelector('.pages-icon-variants');
	const defaultIcon = preview.querySelector('.pages-icon-default');
	const unknownIcon = document.getElementById('pages-icon-unknown');
	const pageTemplate = document.getElementById('page_template');
	const templateStyles = document.querySelector('#page-template-styles p');
	const iconSuggestions = document.getElementById('pages-font-awesome-icons');

	async function loadIconSuggestions() {
		const url = new URL(iconSuggestions.dataset.stylesheet, document.baseURI).href;
		const stylesheet = Array.from(document.styleSheets).find(sheet => sheet.href === url);
		if (!stylesheet) {
			return;
		}

		let selectors;
		try {
			selectors = Array.from(stylesheet.cssRules, rule => rule.selectorText || '').join(',');
		} catch (error) {
			// Cross-origin stylesheets can only be read if the host allows CORS.
			try {
				const response = await fetch(url);
				if (!response.ok) {
					return;
				}
				selectors = await response.text();
			} catch (error) {
				return;
			}
		}

		const iconSelector = /(?:^|[{},])\s*\.fa-([a-z][a-z\d-]+)::?before\s*(?=[,{]|$)/g;
		const names = new Set();
		let match;
		while ((match = iconSelector.exec(selectors)) !== null) {
			names.add(match[1]);
		}

		const options = document.createDocumentFragment();
		Array.from(names).sort().forEach(name => {
			const option = document.createElement('option');
			option.value = name;
			options.appendChild(option);
		});
		iconSuggestions.appendChild(options);
	}

	function updateTemplateStyles() {
		const option = pageTemplate.options[pageTemplate.selectedIndex];
		const styles = option && option.dataset.styles || '';
		templateStyles.querySelector('span').textContent = styles;
		templateStyles.hidden = !styles;
	}

	function updateParseSettings() {
		const html = Boolean(htmlParser && htmlParser.checked);
		const bbcodeParser = form.elements.namedItem('parse_bbcode');
		const bbcode = !html && Boolean(bbcodeParser && bbcodeParser.checked);

		if (toolbar) {
			toolbar.hidden = !bbcode;
		}
		if (editor) {
			editor.classList.toggle('pages-editor-bbcode', bbcode);
		}
		if (status) {
			status.querySelectorAll('[data-parse-status]').forEach(indicator => {
				const name = indicator.dataset.parseStatus;
				const parser = form.elements.namedItem(name);
				const enabled = name === 'parse_html' ? html : !html && parser && parser.checked;
				indicator.textContent = enabled ? status.dataset.on : status.dataset.off;
			});
		}
	}

	function updateIconPreview() {
		const name = iconField.value.trim();
		const pageRoute = route.value.trim();
		const icons = Object.prototype.hasOwnProperty.call(iconPreviews, pageRoute) ? iconPreviews[pageRoute] : [];
		let unknown = false;

		fontIcon.hidden = true;
		defaultIcon.hidden = true;
		variants.textContent = '';
		if (name) {
			unknown = true;
			if (/^[a-z]+[a-z\d-]+$/.test(name)) {
				fontIcon.className = `icon fa-${name} fa-fw`;
				fontIcon.hidden = false;
				const glyph = window.getComputedStyle(fontIcon, '::before').content;
				unknown = !glyph || glyph === 'none' || glyph === 'normal' || glyph === '""' || glyph === "''";
				fontIcon.hidden = unknown;
			}
		} else if (icons.length) {
			icons.forEach(({path, styles}) => {
				const variant = document.createElement('span');
				variant.className = 'pages-icon-variant';
				const url = rootPath + path;
				if (!path) {
					variant.appendChild(defaultIcon.firstElementChild.cloneNode(true));
				} else if (/\.svg$/.test(path)) {
					const mask = document.createElement('span');
					const maskImage = `url("${url}")`;
					mask.className = 'pages-icon-mask';
					mask.setAttribute('aria-hidden', 'true');
					mask.style.setProperty('-webkit-mask-image', maskImage);
					mask.style.setProperty('mask-image', maskImage);
					variant.appendChild(mask);
				} else {
					const image = document.createElement('img');
					image.alt = '';
					image.src = url;
					variant.appendChild(image);
				}
				const label = document.createElement('span');
				label.textContent = styles;
				variant.appendChild(label);
				variants.appendChild(variant);
			});
		} else {
			defaultIcon.hidden = false;
		}

		unknownIcon.hidden = !unknown;
	}

	if (htmlParser) {
		htmlParser.addEventListener('change', () => {
			if (htmlParser.checked) {
				otherParsers.forEach(parser => {
					parser.checked = false;
				});
			}
			updateParseSettings();
		});
	}
	otherParsers.forEach(parser => {
		parser.addEventListener('change', () => {
			if (parser.checked && htmlParser) {
				htmlParser.checked = false;
			}
			updateParseSettings();
		});
	});

	document.getElementById('page_title').addEventListener('blur', event => {
		if (!route.value) {
			route.value = event.currentTarget.value.toLowerCase().replace(/[^a-z\d_\s-]/gi, '').trim().replace(/\s+/g, '-');
		}
		updateIconPreview();
	});
	route.addEventListener('input', updateIconPreview);
	iconField.addEventListener('input', updateIconPreview);
	pageTemplate.addEventListener('change', updateTemplateStyles);
	form.addEventListener('reset', () => {
		window.setTimeout(() => {
			updateParseSettings();
			updateIconPreview();
			updateTemplateStyles();
		}, 0);
	});

	updateParseSettings();
	updateTemplateStyles();
	preview.hidden = false;
	updateIconPreview();
	window.addEventListener('load', updateIconPreview, {once: true});
	loadIconSuggestions();
});
