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
	const iconPaths = JSON.parse(preview.dataset.icons || '{}');
	const rootPath = preview.dataset.root;
	const fontIcon = preview.querySelector('i');
	const image = document.createElement('img');
	const mask = preview.querySelector('.pages-icon-mask');
	const defaultIcon = preview.querySelector('.pages-icon-default');
	const unknownIcon = document.getElementById('pages-icon-unknown');
	const pageTemplate = document.getElementById('page_template');
	const templateStyles = document.querySelector('#page-template-styles p');

	image.alt = '';
	image.hidden = true;
	preview.querySelector('.pages-icon-image').appendChild(image);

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
		const path = Object.prototype.hasOwnProperty.call(iconPaths, pageRoute) ? iconPaths[pageRoute] : '';
		let unknown = false;

		[fontIcon, image, mask, defaultIcon].forEach(icon => {
			icon.hidden = true;
		});
		if (name) {
			unknown = true;
			if (/^[a-z]+[a-z\d-]+$/.test(name)) {
				fontIcon.className = `icon fa-${name} fa-fw`;
				fontIcon.hidden = false;
				const glyph = window.getComputedStyle(fontIcon, '::before').content;
				unknown = !glyph || glyph === 'none' || glyph === 'normal' || glyph === '""' || glyph === "''";
				fontIcon.hidden = unknown;
			}
		} else if (path) {
			const url = rootPath + path;
			if (/\.svg$/.test(path)) {
				const maskImage = `url("${url}")`;
				mask.style.setProperty('-webkit-mask-image', maskImage);
				mask.style.setProperty('mask-image', maskImage);
				mask.hidden = false;
			} else {
				image.src = url;
				image.hidden = false;
			}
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
});
