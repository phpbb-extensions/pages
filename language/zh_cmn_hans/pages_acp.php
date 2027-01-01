<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* @简体中文语言　David Yin <https://www.phpbbchinese.com/>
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
	'ACP_PAGES_MANAGE'					=> '管理单页',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> '在这里您可以添加，编辑，或者删除单页。',
	'ACP_PAGES_CREATE_PAGE'				=> '添加单页',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> '使用下面表单，您可以为您的论坛添加一个单页。',
	'ACP_PAGES_EDIT_PAGE'				=> '编辑单页',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> '使用下面的表单，您可以更新一个现存的单页。',

	// Display pages list
	'ACP_PAGES_TITLE'					=> '标题',
	'ACP_PAGES_DESCRIPTION'				=> '描述',
	'ACP_PAGES_ROUTE'					=> '路径',
	'ACP_PAGES_TEMPLATE'				=> '模板',
	'ACP_PAGES_ORDER'					=> '顺序',
	'ACP_PAGES_LINK'					=> '链接',
	'ACP_PAGES_VIEW'					=> '查看单页',
	'ACP_PAGES_VIEW_SAVED'	=> '查看保存的页面（在新选项卡中打开）',
	'ACP_PAGES_STATUS'					=> '状态',
	'ACP_PAGES_ALL_STATUSES'			=> '所有状态',
	'ACP_PAGES_FILTER'					=> '筛选',
	'ACP_PAGES_FILTER_EMPTY'			=> '没有符合这些筛选条件的单页',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> '搜索文本过长。请缩短后重试。',
	'ACP_PAGES_PUBLISHED'				=> '已发表',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> '已发表 （仅会员）',
	'ACP_PAGES_PRIVATE'					=> '私有',
	'ACP_PAGES_EMPTY'					=> '没有单页',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> '重新排序页面链接',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> '选择一个链接位置并将其页面移动到所需的顺序。保存时更改将应用到此位置。',
	'ACP_PAGES_ORDER_EMPTY'	=> '将至少两个页面分配到同一链接位置以设置它们的顺序。',
	'ACP_PAGES_ORDER_UNSAVED'	=> '您有未保存的更改。',
	'ACP_PAGES_ORDER_SAVE'	=> '保存链接顺序',
	'ACP_PAGES_ORDER_SAVED'	=> '页面链接的顺序已保存。',
	'ACP_PAGES_ORDER_STALE'	=> '页面链接或其顺序已更改。查看当前列表并重试。',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> '单页链接图标缓存',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> '添加、重命名、移动或删除单页链接的自定义图片文件后，请清除图标缓存。',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> '清除图标缓存',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> '您确认想要删除此单页？',
	'ACP_PAGES_DELETE_SUCCESS'			=> '单页已成功删除。',
	'ACP_PAGES_DELETE_ERRORED'			=> '单页无法被删除。',
	'ACP_PAGES_ADD_SUCCESS'				=> '单页已成功添加。',
	'ACP_PAGES_EDIT_SUCCESS'			=> '单页已完成更新。',
	'ACP_PAGES_EDIT_ERRORED'			=> '单页无法被编辑。',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> '必填项缺失',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> '输入值不是唯一。',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => '输入值包含非法字符。',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> '单页设置',
	'ACP_PAGES_ACCESS_SETTINGS'			=> '页面访问权限',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> '页面外观',
	'ACP_PAGES_LINK_SETTINGS'			=> '页面链接',
	'ACP_PAGES_FORM_TITLE'				=> '单页标题',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s（必填）',
	'ACP_PAGES_FORM_DESC'				=> '单页描述',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> '显示在 ACP 的单页列表中。',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> '鼠标悬停在链接上时显示描述',
	'ACP_PAGES_FORM_ROUTE'				=> '单页 URL 路径',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> '单页 URL 的最后一部分，例如 <samp>%1$s<strong>%2$s</strong></samp>。只能使用字母、数字、连字符和下划线。',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'ni-de-lujing',
	'ACP_PAGES_FORM_CONTENT'			=> '单页内容',
	'ACP_PAGES_PREVIEW_CONTENT'			=> '内容预览',
	'ACP_PAGES_PREVIEW_HELP'			=> '此预览展示草稿内容的排版效果。出于安全考虑，外部图片和媒体以占位符显示，交互功能已禁用。发布后的单页外观可能因模板和访客使用的样式而异。',
	'ACP_PAGES_PREVIEW_MEDIA'			=> '嵌入式媒体',
	'ACP_PAGES_PREVIEW_LOADING'			=> '正在生成预览…',
	'ACP_PAGES_PREVIEW_ERROR'			=> '无法显示预览。',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> '草稿过大，无法预览。预览大小上限为 %d KiB。',
	'ACP_PAGES_PREVIEW_RETRY'			=> '重试预览',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> '内容可以使用 Markdown、常规 phpBB BBCode、表情和自动识别的 URL 创建，或者您可以启用 HTML 模式。在 HTML 模式下，Markdown、BBCode、表情和自动识别的 URL 将不会生效，但您可以自由使用任何有效的 HTML 语法。请注意，此内容将被添加到现有 HTML 模板中，因此不应包含 DOCTYPE、HTML、BODY 或 HEAD 标签。但是，可以使用其他所有 HTML 格式标签，包括 IFRAME、SCRIPT、STYLE、EMBED、VIDEO 等。',
	'ACP_PAGES_PARSE_MARKDOWN'			=> '解析 Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BB代码',
	'ACP_PAGES_STATUS_SMILIES'	=> '表情符号',
	'ACP_PAGES_STATUS_LINKS'	=> '自动链接',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> '超文本标记语言',
	'ACP_PAGES_FORM_TEMPLATE'			=> '单页模板',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> '使用自定义页面模板',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> '定制单页模板 <samp>pages_*.html</samp> 可以加入到 phpBB 的 <samp>styles/*/template</samp> 文件夹。',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> '上方会列出支持所选模板的已安装样式。如果访客使用的样式不支持所选模板，将在该样式支持时显示默认模板。',
	'ACP_PAGES_TEMPLATE_MISSING'	=> '缺少文件',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> '所有已安装的样式',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> '已安装的样式均不支持',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> '已安装的样式均不支持已保存的模板。如果访客使用的样式支持默认模板，将显示默认模板。选择其他模板之前，已保存的选择会保留。',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> '选择已安装样式支持的页面模板。',
	'ACP_PAGES_FORM_LINKS'				=> '单页链接位置',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> '选择此页面链接的显示位置。清除每个复选框可删除指向此页面的所有链接。',
	'ACP_PAGES_FORM_ICON_FONT'			=> '单页链接图标',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> '输入 <a href="%s" target="_blank">Font Awesome</a> 图标名称。留空时使用匹配的自定义图片或单页扩展的默认图标。',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> '加载的 Font Awesome 样式表中没有匹配的图标。',
	'ACP_PAGES_CUSTOM_ICON'				=> '使用自定义图片',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> '图片文件名以 <samp>pages_</samp> 开头，接着填入<strong>单页 URL 路径</strong>字段的值。文件扩展名可以是 <samp>.svg</samp>、<samp>.png</samp> 或 <samp>.gif</samp>。例如，路径为 <samp>%1$s</samp> 时，SVG 文件应命名为 <samp>pages_%1$s.svg</samp>。',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> '将图片上传到 phpBB 安装目录下的 <samp>images/pages/all/</samp>，即可在所有风格中使用。要为某个风格使用不同的图片，请将图片上传到 <samp>images/pages/&lt;style&gt;/</samp>，并将 <samp>&lt;style&gt;</samp> 替换为该风格的文件夹名称。',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> '添加、重命名、移动或删除图片文件后，请前往<strong>%2$s</strong>，选择<strong>%1$s</strong>以查看更改。',
	'ACP_PAGES_VISIBILITY'	=> '页面可见性',
	'ACP_PAGES_VISIBILITY_HELP'	=> '已发布的页面可供选定的受众使用。只有管理员可以查看私人页面。',
	'ACP_PAGES_AUDIENCE'	=> '页面访问权限',
	'ACP_PAGES_AUDIENCE_HELP'	=> '选择发布页面后谁可以访问该页面。',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> '所有人',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> '仅注册用户',
	'ACP_PAGES_BROWSER_TITLE'	=> '浏览器标题',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> '选择浏览器选项卡中显示的标题格式。',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> '页面标题 - 站点名称',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> '站点名称 - 页面标题',
	'PARSE_HTML'						=> '解析 HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> '导航栏 – 常见问题链接前',
	'NAV_BAR_LINKS_AFTER'				=> '导航栏 – 常见问题链接后',
	'NAV_BAR_CRUMBS_BEFORE'				=> '导航栏 – 面包屑导航前',
	'NAV_BAR_CRUMBS_AFTER'				=> '导航栏 – 面包屑导航后',
	'FOOTER_TIMEZONE_BEFORE'			=> '页脚 – 时区前',
	'FOOTER_TIMEZONE_AFTER'				=> '页脚 – 时区后',
	'FOOTER_TEAMS_BEFORE'				=> '页脚 – 管理团队链接前',
	'FOOTER_TEAMS_AFTER'				=> '页脚 – 管理团队链接后',
	'QUICK_LINK_MENU_BEFORE'			=> '快速链接 – 菜单顶部',
	'QUICK_LINK_MENU_AFTER'				=> '快速链接 – 菜单底部',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> '导航栏',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> '页脚',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> '快速链接',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> '其他位置',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> '常见问题链接前',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> '常见问题链接后',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> '面包屑导航前',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> '面包屑导航后',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> '时区前',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> '时区后',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> '管理团队链接前',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> '管理团队链接后',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> '菜单顶部',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> '菜单底部',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> '版权声明前',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> '版权声明后',
));
