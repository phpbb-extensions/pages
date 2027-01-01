<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
//
// Some characters you may want to copy&paste:
// ’ » “ ” …
//

$lang = array_merge($lang, array(
	// Manage page
	'ACP_PAGES_MANAGE'					=> 'Manage Pages',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'From this page you can add, edit and delete custom static pages.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Create page',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Using the form below you can create a new custom static page for your board.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Edit page',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Using the form below you can update an existing custom static page for your board.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Title',
	'ACP_PAGES_DESCRIPTION'				=> 'Description',
	'ACP_PAGES_ROUTE'					=> 'Route',
	'ACP_PAGES_TEMPLATE'				=> 'Template',
	'ACP_PAGES_ORDER'					=> 'Order',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'View page',
	'ACP_PAGES_VIEW_SAVED'				=> 'View saved page (opens in a new tab)',
	'ACP_PAGES_STATUS'					=> 'Status',
	'ACP_PAGES_ALL_STATUSES'			=> 'All statuses',
	'ACP_PAGES_FILTER'					=> 'Filter',
	'ACP_PAGES_FILTER_EMPTY'			=> 'No pages match these filters',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Search text is too long. Shorten it and try again.',
	'ACP_PAGES_PUBLISHED'				=> 'Published',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Published (member only)',
	'ACP_PAGES_PRIVATE'					=> 'Private',
	'ACP_PAGES_EMPTY'					=> 'No pages found',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'				=> 'Order page links',
	'ACP_PAGES_ORDER_LINKS_HELP'		=> 'Choose a link location and move its pages into the desired order. Changes apply to this location when you save.',
	'ACP_PAGES_ORDER_EMPTY'				=> 'Assign at least two pages to the same link location to set their order.',
	'ACP_PAGES_ORDER_UNSAVED'			=> 'You have unsaved changes.',
	'ACP_PAGES_ORDER_SAVE'				=> 'Save order',
	'ACP_PAGES_ORDER_SAVED'				=> 'Page link order saved.',
	'ACP_PAGES_ORDER_STALE'				=> 'Page links or their order changed. Review the current list and try again.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Page link icon cache',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Purge the icon cache after adding, renaming, moving or removing custom image files for page links.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Purge icon cache',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Are you sure you want to delete this page?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Page successfully deleted.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Page could not be deleted.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Page successfully added.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Page successfully updated.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Page could not be edited.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Required field missing',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'The input was not unique.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'The input contained illegal characters.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Page settings',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Page access',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Page appearance',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Page links',
	'ACP_PAGES_FORM_TITLE'				=> 'Page title',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (required)',
	'ACP_PAGES_FORM_DESC'				=> 'Page description',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Shown in the ACP page list.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Show description on link hover',
	'ACP_PAGES_FORM_ROUTE'				=> 'Page URL route',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'The last part of the page URL, for example <samp>%1$s<strong>%2$s</strong></samp>. Use only letters, numbers, hyphens and underscores.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'your-route',
	'ACP_PAGES_FORM_CONTENT'			=> 'Page content',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Content preview',
	'ACP_PAGES_PREVIEW_HELP'			=> 'This preview shows how your draft content is formatted. For safety, external images and media are shown as placeholders and interactive features are disabled. The published page may look different depending on the template and the visitor’s style.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Media embed',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Rendering preview…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'The preview could not be displayed.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'The draft is too large to preview. The preview limit is %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Retry preview',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Content can be created using Markdown, normal phpBB BBCodes, smilies and magic urls or you can enable HTML mode. In HTML mode, Markdown, BBCodes, smilies and magic urls will not work, but you are free to use any valid HTML syntax. Please note that this content will be added to an existing HTML template, so you should not include DOCTYPE, HTML, BODY or HEAD tags. However, all other HTML formatting tags, including IFRAME, SCRIPT, STYLE, EMBED, VIDEO, etc. can be used.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Parse Markdown',
	'ACP_PAGES_STATUS_BBCODE'			=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'			=> 'Smilies',
	'ACP_PAGES_STATUS_LINKS'			=> 'Automatic links',
	'ACP_PAGES_STATUS_MARKDOWN'			=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'				=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Page template',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Use a custom page template',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Custom page templates named <samp>pages_*.html</samp> can be added to phpBB’s <samp>styles/*/template</samp> folders.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'The installed styles that support the selected template are listed above. Visitors whose style cannot load it see the default template if their style supports it.',
	'ACP_PAGES_TEMPLATE_MISSING'		=> 'File missing',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'All installed styles',
	'ACP_PAGES_TEMPLATE_NO_STYLES'		=> 'Unavailable in installed styles',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE' => 'The saved template is unavailable in all installed styles. Visitors see the default template where supported. The saved selection is kept unless you choose another template.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Choose a page template supported by an installed style.',
	'ACP_PAGES_FORM_LINKS'				=> 'Page link locations',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Choose where links to this page appear. Clear every checkbox to remove all links to this page.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Page link icon',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Enter a <a href="%s" target="_blank">Font Awesome</a> icon name. Leave blank to use a matching custom image or the default Pages icon.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'No matching icon in the loaded Font Awesome stylesheet.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Use a custom image',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Start the image filename with <samp>pages_</samp>, then add the value from the <strong>Page URL route</strong> field. Use <samp>.svg</samp>, <samp>.png</samp> or <samp>.gif</samp> as the file extension. For example, if the route is <samp>%1$s</samp>, name an SVG file <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Upload the image to <samp>images/pages/all/</samp> inside your phpBB installation to use it with every style. To use a different image for a particular style, upload it to <samp>images/pages/&lt;style&gt;/</samp> and replace <samp>&lt;style&gt;</samp> with the name of that style’s folder.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'After you add, rename, move or remove an image file, go to <strong>%2$s</strong> and select <strong>%1$s</strong> to see your changes.',
	'ACP_PAGES_VISIBILITY'				=> 'Page visibility',
	'ACP_PAGES_VISIBILITY_HELP'			=> 'Published pages are available to the selected audience. Only administrators can view private pages.',
	'ACP_PAGES_AUDIENCE'				=> 'Page audience',
	'ACP_PAGES_AUDIENCE_HELP'			=> 'Choose who can access the page when it is published.',
	'ACP_PAGES_AUDIENCE_EVERYONE'		=> 'Everyone',
	'ACP_PAGES_AUDIENCE_MEMBERS'		=> 'Members only',
	'ACP_PAGES_BROWSER_TITLE'			=> 'Browser title',
	'ACP_PAGES_TITLE_ORDER_HELP'		=> 'Choose the title format shown in browser tabs.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Page Title - Site Name',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Site Name - Page Title',
	'PARSE_HTML'						=> 'Parse HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigation bar – before FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigation bar – after FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigation bar – before breadcrumbs',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigation bar – after breadcrumbs',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Footer - before time zone',
	'FOOTER_TIMEZONE_AFTER'				=> 'Footer - after time zone',
	'FOOTER_TEAMS_BEFORE'				=> 'Footer - before team link',
	'FOOTER_TEAMS_AFTER'				=> 'Footer - after team link',
	'FOOTER_COPYRIGHT_BEFORE'			=> 'Footer – before copyright',
	'FOOTER_COPYRIGHT_AFTER'			=> 'Footer – after copyright',
	'QUICK_LINK_MENU_BEFORE'			=> 'Quick links – top of menu',
	'QUICK_LINK_MENU_AFTER'				=> 'Quick links – bottom of menu',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Navigation bar',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Footer',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Quick links',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Other locations',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Before FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'After FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Before breadcrumbs',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'After breadcrumbs',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Before time zone',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'After time zone',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Before team link',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'After team link',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Top of menu',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Bottom of menu',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Before copyright',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'After copyright',
));
