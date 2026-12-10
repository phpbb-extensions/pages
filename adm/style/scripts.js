(function($) { // Avoid conflicts with other libraries

'use strict';

$(function() {

	var $form = $('#add_edit_page');
	var $route = $('#page_route');
	var $iconField = $('#page_icon_font');
	var $preview = $('#pages-icon-preview');
	var $status = $('#pages-parse-status');
	var $html = $form.find('.html-on');
	var $otherParsers = $form.find('.html-off');
	var iconPaths = JSON.parse($preview.attr('data-icons') || '{}');
	var rootPath = $preview.attr('data-root');
	var $fontIcon = $preview.find('i');
	var $image = $('<img>', {alt: '', hidden: true}).appendTo($preview.find('.pages-icon-image'));
	var $mask = $preview.find('.pages-icon-mask');
	var $defaultIcon = $preview.find('.pages-icon-default');
	var $unknownIcon = $('#pages-icon-unknown');
	var $pageTemplate = $('#page_template');
	var $templateStyles = $('#page-template-styles p');

	function updateTemplateStyles() {
		var styles = $pageTemplate.find(':selected').attr('data-styles') || '';
		$templateStyles.find('span').text(styles);
		$templateStyles.prop('hidden', !styles);
	}

	$pageTemplate.on('change', updateTemplateStyles);

	function updateParseSettings() {
		var html = $html.prop('checked');
		var bbcode = !html && $form.find('[name="parse_bbcode"]').prop('checked');

		$('#pages-bbcode-toolbar').prop('hidden', !bbcode);
		$form.find('.pages-editor').toggleClass('pages-editor-bbcode', Boolean(bbcode));
		$status.find('[data-parse-status]').each(function() {
			var $indicator = $(this);
			var name = $indicator.attr('data-parse-status');
			var enabled = name === 'parse_html' ? html : !html && $form.find('[name="' + name + '"]').prop('checked');
			$indicator.text($status.attr(enabled ? 'data-on' : 'data-off'));
		});
	}

	$html.add($otherParsers).on('change', function() {
		if (this.checked) {
			(this === $html[0] ? $otherParsers : $html).prop('checked', false);
		}
		updateParseSettings();
	});

	$('#page_title').on('blur', function() {
		var title = $(this).val();
		$route.val(function(index, route) {
			return (route) ? route : title.toLowerCase().replace(/[^a-z\d\-_\s]/gi, '').trim().replace(/\s+/g, '-');
		});
		updateIconPreview();
	});

	function updateIconPreview() {
		var name = $iconField.val().trim();
		var route = $route.val().trim();
		var path = Object.prototype.hasOwnProperty.call(iconPaths, route) ? iconPaths[route] : '';
		var unknown = false;

		$fontIcon.add($image).add($mask).add($defaultIcon).prop('hidden', true);
		if (name) {
			unknown = true;
			if (/^[a-z]+[a-z\d-]+$/.test(name)) {
				$fontIcon.attr('class', 'icon fa-' + name + ' fa-fw').prop('hidden', false);
				var glyph = window.getComputedStyle($fontIcon[0], '::before').content;
				if (glyph && glyph !== 'none' && glyph !== 'normal' && glyph !== '""' && glyph !== "''") {
					unknown = false;
				}
				$fontIcon.prop('hidden', unknown);
			}
		} else if (path) {
			var url = rootPath + path;
			if (/\.svg$/.test(path)) {
				var maskImage = 'url("' + url + '")';
				$mask.css({'-webkit-mask-image': maskImage, 'mask-image': maskImage}).prop('hidden', false);
			} else {
				$image.attr('src', url).prop('hidden', false);
			}
		} else {
			$defaultIcon.prop('hidden', false);
		}

		$unknownIcon.prop('hidden', !unknown);
	}

	$route.add($iconField).on('input', updateIconPreview);
	$form.on('reset', function() {
		window.setTimeout(function() {
			updateParseSettings();
			updateIconPreview();
			updateTemplateStyles();
		}, 0);
	});

	updateParseSettings();
	updateTemplateStyles();
	$preview.prop('hidden', false);
	updateIconPreview();
	$(window).one('load', updateIconPreview);

});

})(jQuery); // Avoid conflicts with other libraries
