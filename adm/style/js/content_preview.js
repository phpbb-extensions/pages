document.addEventListener('DOMContentLoaded', () => {
	'use strict';

	const toggle = document.getElementById('pages-content-preview-toggle');
	if (!toggle || !('srcdoc' in HTMLIFrameElement.prototype)) {
		return;
	}

	const editButton = toggle.querySelector('[aria-controls="pages-content-editor"]');
	const previewButton = toggle.querySelector('[aria-controls="pages-content-preview"]');
	const form = editButton.form;
	const textarea = form.elements.namedItem('page_content');
	const editor = document.getElementById('pages-content-editor');
	const preview = document.getElementById('pages-content-preview');
	const frame = document.getElementById('pages-content-preview-frame');
	const status = document.getElementById('pages-content-preview-status');
	const retry = document.getElementById('pages-content-preview-retry');
	const url = new URL(form.action);
	url.searchParams.set('action', 'preview');
	url.searchParams.delete('page_id');

	let pending;
	let selection;

	/**
	 * Load an approved smiley as a data URL for the preview.
	 *
	 * @param {URL} source Smiley URL
	 * @param {AbortSignal} signal Signal for the current preview
	 * @returns {Promise<string>} Data URL, or an empty string if the image cannot be embedded
	 */
	async function loadSmiley(source, signal) {
		try {
			const response = await fetch(source, {
				credentials: 'omit',
				mode: 'same-origin',
				redirect: 'error',
				referrerPolicy: 'no-referrer',
				signal,
			});
			if (!response.ok) {
				return '';
			}
			const image = await response.blob();
			if (image.size > 1024 * 1024 || !/^image\/(?:avif|gif|jpeg|png|svg\+xml|webp)$/i.test(image.type)) {
				return '';
			}

			return await new Promise((resolve, reject) => {
				const reader = new FileReader();
				reader.onload = () => resolve(reader.result);
				reader.onerror = () => reject(reader.error);
				reader.readAsDataURL(image);
			});
		} catch (error) {
			return '';
		}
	}

	/**
	 * Create a labeled preview placeholder for an image or embedded media.
	 *
	 * @param {string} type Placeholder kind
	 * @param {string} label Image alt text or media title
	 * @param {string} fallback Accessible label when no label was supplied
	 * @returns {HTMLSpanElement}
	 */
	function createPlaceholder(type, label, fallback) {
		const placeholder = document.createElement('span');
		placeholder.className = `pages-asset-placeholder pages-${type}-placeholder`;
		placeholder.setAttribute('role', 'img');
		placeholder.setAttribute('aria-label', label || fallback);

		const icon = document.createElement('span');
		icon.className = 'pages-placeholder-icon';
		icon.setAttribute('aria-hidden', 'true');
		icon.innerHTML = type === 'image'
			? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8" cy="9" r="1.5"/><path d="m3 17 5-4 3 2 4-5 6 6"/></svg>'
			: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m10 9 5 3-5 3z" fill="currentColor"/></svg>';
		placeholder.append(icon);

		if (label) {
			const text = document.createElement('span');
			text.textContent = label;
			placeholder.title = label;
			placeholder.append(text);
		}
		return placeholder;
	}

	/**
	 * Preserve the original asset dimensions and aspect ratio on its placeholder.
	 *
	 * @param {Element} element Original image or media element
	 * @param {HTMLSpanElement} placeholder Preview placeholder
	 */
	function copyPlaceholderSize(element, placeholder) {
		const style = element.style || {};
		for (const dimension of ['width', 'height']) {
			const attr = element.getAttribute(dimension) || '';
			if (style[dimension]) {
				placeholder.style[dimension] = style[dimension];
			} else if (/^\d+(?:\.\d+)?%?$/.test(attr)) {
				placeholder.style[dimension] = attr.endsWith('%') ? attr : attr + 'px';
			}
		}
		if (style.maxWidth && style.maxWidth !== 'none') {
			placeholder.style.maxWidth = `min(100%, ${style.maxWidth})`;
		}
		if (style.aspectRatio) {
			placeholder.style.aspectRatio = style.aspectRatio;
		} else if (/^[1-9]\d*(?:\.\d+)?px$/.test(placeholder.style.width) &&
			/^[1-9]\d*(?:\.\d+)?px$/.test(placeholder.style.height)) {
			placeholder.style.aspectRatio = `${parseFloat(placeholder.style.width)} / ${parseFloat(placeholder.style.height)}`;
			placeholder.style.removeProperty('height');
		}
	}

	/**
	 * Replace a media embed with a placeholder that fits its layout.
	 *
	 * @param {Element} media Embedded media element
	 */
	function replaceMedia(media) {
		const title = (media.getAttribute('title') || '').trim();
		const placeholder = createPlaceholder('media', title, frame.dataset.mediaLabel);
		const parentStyle = media.parentElement && media.parentElement.style;
		const mediaStyle = media.style || {};
		if (mediaStyle.position === 'absolute' && parentStyle && parentStyle.position === 'relative' &&
			(parentStyle.paddingTop || parentStyle.paddingBottom || parentStyle.aspectRatio)) {
			// Keep the sizing of an absolutely positioned player inside a responsive wrapper.
			placeholder.style.cssText = 'position: absolute; inset: 0; width: 100%; height: 100%;';
		} else {
			copyPlaceholderSize(media, placeholder);
			if (media.localName === 'audio') {
				placeholder.classList.add('pages-audio-placeholder');
			}
		}
		media.replaceWith(placeholder);
	}

	/**
	 * Prepare rendered draft HTML for the preview iframe.
	 *
	 * @param {string} content Rendered draft HTML
	 * @param {string[]} smilies Board-relative paths of approved smileys
	 * @param {AbortSignal} signal Signal for the current preview
	 * @returns {Promise<string>} HTML with navigation removed and unsupported assets replaced
	 */
	async function prepareContent(content, smilies, signal) {
		// Template contents stay inert while we remove navigation and resolve images.
		const draft = document.createElement('template');
		draft.innerHTML = content;
		for (const node of draft.content.querySelectorAll('.codebox a[onclick^="selectCode("], base, link, meta, animate, set, animateMotion, animateTransform')) {
			node.remove();
		}
		for (const link of draft.content.querySelectorAll('a, area, math, math [href], math [xlink\\:href]')) {
			link.removeAttribute('href');
			link.removeAttribute('xlink:href');
		}

		for (const media of draft.content.querySelectorAll('iframe, video, audio, object, embed')) {
			if (draft.content.contains(media)) {
				replaceMedia(media);
			}
		}

		// The formatter keeps the original Unicode emoji in the image's alt text.
		for (const emoji of draft.content.querySelectorAll('img.emoji[alt]')) {
			const text = emoji.getAttribute('alt');
			if (text.trim()) {
				emoji.replaceWith(document.createTextNode(text));
			}
		}

		const allowed = new Set(smilies.map(path => new URL(path, document.baseURI).href));
		const images = new Map();
		await Promise.all(Array.from(draft.content.querySelectorAll('img[src]'), async image => {
			let source;
			try {
				source = new URL(image.getAttribute('src'), document.baseURI);
			} catch (error) {
				return;
			}
			if (source.origin !== url.origin || !allowed.has(source.href)) {
				return;
			}
			if (!images.has(source.href)) {
				images.set(source.href, loadSmiley(source, signal));
			}
			const embedded = await images.get(source.href);
			if (embedded) {
				image.removeAttribute('srcset');
				image.setAttribute('src', embedded);
			}
		}));
		for (const image of draft.content.querySelectorAll('img[src], img[srcset], picture img')) {
			if (!draft.content.contains(image) || /^data:/i.test((image.getAttribute('src') || '').trim())) {
				continue;
			}
			const alt = (image.getAttribute('alt') || '').trim();
			const placeholder = createPlaceholder('image', alt, frame.dataset.imageLabel);
			copyPlaceholderSize(image, placeholder);
			const picture = image.closest('picture');
			(picture || image).replaceWith(placeholder);
		}
		return draft.innerHTML;
	}

	/**
	 * Request and display the current draft, canceling any previous preview request.
	 *
	 * @returns {Promise<void>}
	 */
	async function renderPreview() {
		if (pending) {
			pending.abort();
		}

		const request = new AbortController();
		pending = request;
		const body = new URLSearchParams();
		for (const name of ['page_content', 'creation_time', 'form_token']) {
			body.set(name, form.elements.namedItem(name).value);
		}
		for (const parser of form.querySelectorAll('.pages-parser-options input:checked')) {
			body.set(parser.name, parser.value);
		}

		frame.hidden = true;
		frame.removeAttribute('srcdoc');
		status.textContent = status.dataset.loading;
		retry.hidden = true;
		try {
			const response = await fetch(url, {method: 'POST', body, signal: request.signal});
			if (!response.ok) {
				throw new Error();
			}
			const data = await response.json();
			if (pending !== request) {
				return;
			}
			if (!data.success || typeof data.content !== 'string') {
				status.textContent = data.message || status.dataset.error;
				retry.hidden = false;
				return;
			}

			const content = await prepareContent(data.content, data.smilies, request.signal);
			if (pending !== request) {
				return;
			}

			const policy = document.createElement('meta');
			policy.httpEquiv = 'Content-Security-Policy';
			policy.content = "default-src 'none'; img-src data:; style-src 'unsafe-inline'; base-uri 'none'; form-action 'none'";
			frame.srcdoc = '<!doctype html><html><head><meta charset="utf-8">' +
				'<meta name="referrer" content="no-referrer">' + policy.outerHTML +
				'<meta name="viewport" content="width=device-width, initial-scale=1">' +
				'<style>' +
				'body { margin: 16px; color: #333; font: 14px/1.5 system-ui, sans-serif; overflow-wrap: anywhere; }' +
				'img { max-width: 100%; height: auto; } pre { overflow: auto; }' +
				'blockquote, .codebox { margin: 0 0 1em; padding: 8px 12px; background: #f5f7fa; border: 1px solid #d8e0e8; border-radius: 4px; }' +
				'blockquote cite, .codebox p { margin: 0; font-weight: 600; } blockquote cite { display: block; }' +
				'table { border-collapse: collapse; } td, th { border: 1px solid #d8e0e8; padding: 4px 8px; } th { background: #f5f7fa; }' +
				'.pages-asset-placeholder { display: inline-flex; box-sizing: border-box; max-width: 100%; flex-direction: column; align-items: center; justify-content: center; gap: 4px; padding: 4px; overflow: hidden; vertical-align: middle; text-align: center; background: #f5f7fa; border: 1px dashed #b9c5d0; border-radius: 4px; color: #536579; }' +
				'.pages-placeholder-icon { width: 26px; max-width: 100%; flex-shrink: 0; } .pages-placeholder-icon svg { display: block; width: 100%; }' +
				'.pages-image-placeholder { width: 240px; aspect-ratio: 12 / 5; }' +
				'.pages-media-placeholder { width: 640px; aspect-ratio: 16 / 9; }' +
				'.pages-audio-placeholder { width: 300px; aspect-ratio: 300 / 54; }' +
				'</style></head><body>' + content + '</body></html>';
			frame.hidden = false;
			status.textContent = '';
		} catch (error) {
			if (pending === request) {
				status.textContent = status.dataset.error;
				retry.hidden = false;
			}
		} finally {
			if (pending === request) {
				pending = undefined;
			}
		}
	}

	previewButton.addEventListener('click', () => {
		if (!preview.hidden) {
			return;
		}

		selection = [textarea.selectionStart, textarea.selectionEnd, textarea.selectionDirection, textarea.scrollTop, textarea.scrollLeft];
		preview.style.height = `${editor.offsetHeight}px`;
		editor.hidden = true;
		preview.hidden = false;
		editButton.setAttribute('aria-pressed', 'false');
		previewButton.setAttribute('aria-pressed', 'true');
		renderPreview();
	});

	editButton.addEventListener('click', () => {
		if (preview.hidden) {
			return;
		}

		if (pending) {
			pending.abort();
			pending = undefined;
		}
		preview.hidden = true;
		frame.hidden = true;
		frame.removeAttribute('srcdoc');
		editor.hidden = false;
		editButton.setAttribute('aria-pressed', 'true');
		previewButton.setAttribute('aria-pressed', 'false');
		textarea.focus({preventScroll: true});
		textarea.setSelectionRange(selection[0], selection[1], selection[2]);
		textarea.scrollTop = selection[3];
		textarea.scrollLeft = selection[4];
	});

	retry.addEventListener('click', renderPreview);
	form.querySelector('.pages-parser-options').addEventListener('change', () => {
		if (!preview.hidden) {
			renderPreview();
		}
	});
	form.addEventListener('reset', () => {
		if (!preview.hidden) {
			window.setTimeout(() => {
				if (!preview.hidden) {
					renderPreview();
				}
			}, 0);
		}
	});

	toggle.hidden = false;
});
