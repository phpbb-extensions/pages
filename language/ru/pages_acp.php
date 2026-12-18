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
	'ACP_PAGES_MANAGE'					=> 'Управление «Страницами»',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Здесь вы можете добавить, изменить или удалить страницы.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Создать страницу',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Используйте форму для создания новой страницы.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Изменить страницу',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Используя форму ниже вы можете изменить страницу.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Имя',
	'ACP_PAGES_DESCRIPTION'				=> 'Описание',
	'ACP_PAGES_ROUTE'					=> 'Путь',
	'ACP_PAGES_TEMPLATE'				=> 'Шаблон',
	'ACP_PAGES_ORDER'					=> 'Порядок',
	'ACP_PAGES_LINK'					=> 'Ссылка',
	'ACP_PAGES_VIEW'					=> 'Просмотр страницы',
	'ACP_PAGES_VIEW_SAVED'	=> 'Посмотреть сохраненную страницу (откроется в новой вкладке)',
	'ACP_PAGES_STATUS'					=> 'Статус',
	'ACP_PAGES_PUBLISHED'				=> 'Публичная',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Публичная (только для зарегистрированных  пользователей)',
	'ACP_PAGES_PRIVATE'					=> 'Приватная',
	'ACP_PAGES_EMPTY'					=> 'Страницы не найдены',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Изменить порядок ссылок на страницы',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Выберите расположение ссылки и переместите ее страницы в нужном порядке. Изменения применяются к этому местоположению при сохранении.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Добавьте ссылки как минимум на две страницы в одно место, чтобы задать их порядок.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'У вас есть несохраненные изменения.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Сохранить порядок ссылок',
	'ACP_PAGES_ORDER_SAVED'	=> 'Порядок ссылок на страницах сохранен.',
	'ACP_PAGES_ORDER_STALE'	=> 'Ссылки на страницы или их порядок изменены. Просмотрите текущий список и повторите попытку.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Кеш значков ссылок на страницы',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Очистите кеш значков после добавления, переименования, перемещения или удаления файлов пользовательских изображений для ссылок на страницы.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Очистить кеш значков',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Вы действительно хотите удалить страницу?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Страница успешно удалена.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Страница не может быть удалена.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Страница успешно добавлена.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Страница успешно обновлена.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Страница не может быть отредактирована.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Отсутствует обязательное поле',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'Данные повторяются',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'Введенные данные содержут недопустимые символы',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Настройки страницы',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Доступ к странице',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Оформление страницы',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Ссылки на страницу',
	'ACP_PAGES_FORM_TITLE'				=> 'Имя страницы',
	'ACP_PAGES_FORM_TITLE_EXPLAIN'		=> 'Это обязательное поле.',
	'ACP_PAGES_FORM_DESC'				=> 'Описание страницы',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Только для отображения в админ.панели в списке страниц.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Показывать как заголовок ссылки',
	'ACP_PAGES_FORM_ROUTE'				=> 'URL путь страницы',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Путь, по которому страница будет доступна, например, <samp>%1$s<strong>%2$s</strong></samp>. Разрешены только буквы и цифры, обязательное поле.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'vash-marshrut',
	'ACP_PAGES_FORM_CONTENT'			=> 'Содержимое страницы',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Содержимое можно создавать с помощью Markdown, обычных BBCode phpBB, смайликов и автоматически распознаваемых URL-адресов либо включить режим HTML. В режиме HTML Markdown, BBCode, смайлики и автоматически распознаваемые URL-адреса не работают, но можно использовать любой допустимый HTML-синтаксис. Обратите внимание, что это содержимое будет добавлено в существующий HTML-шаблон, поэтому не следует включать теги DOCTYPE, HTML, BODY или HEAD. Все остальные теги форматирования HTML, включая IFRAME, SCRIPT, STYLE, EMBED, VIDEO и другие, можно использовать.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Обрабатывать Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Смайлы',
	'ACP_PAGES_STATUS_LINKS'	=> 'Автоматические ссылки',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Шаблон страницы',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Использовать собственный шаблон страницы',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Свои шаблоны страниц называйте <samp>pages_*.html</samp> и располагайте по пути <samp>styles/*/template</samp> ',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Под списком указаны установленные стили, поддерживающие выбранный шаблон. Посетители, чей стиль не может его загрузить, видят шаблон по умолчанию, если их стиль поддерживает его.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Файл отсутствует',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Все установленные стили',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Недоступно ни для одного установленного стиля.',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Ни один установленный стиль не поддерживает сохранённый шаблон. Посетители увидят шаблон по умолчанию, если их стиль его поддерживает. Сохранённый выбор не изменится, пока вы не выберете другой шаблон.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Выберите шаблон страницы, поддерживаемый установленным стилем.',
	'ACP_PAGES_FORM_LINKS'				=> 'Размещение ссылки на страницу',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Выберите, где будут появляться ссылки на эту страницу. Снимите все флажки, чтобы удалить все ссылки на эту страницу.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Значок ссылки страницы',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Введите имя значка из набора <a href="%s" target="_blank">Font Awesome</a>, чтобы использовать его в ссылках на эту страницу. Оставьте поле пустым, чтобы использовать подходящее пользовательское изображение, если оно есть, или встроенный значок расширения «Страницы».',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'В загруженной таблице стилей Font Awesome нет соответствующего значка.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Использовать пользовательское изображение',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Оставьте поле Font Awesome пустым. Имя файла должно начинаться с <samp>pages_</samp>, далее укажите путь страницы в URL и поддерживаемое расширение (<samp>.svg</samp>, <samp>.png</samp> или <samp>.gif</samp>). Например, для пути <samp>%1$s</samp> используйте файл <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'o-nas',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Поместите файл в каталог <samp>images/pages/all/</samp> вашей установки phpBB, чтобы использовать его во всех стилях. Для отдельного изображения в конкретном стиле используйте <samp>images/pages/&lt;style&gt;/</samp>, заменив <samp>&lt;style&gt;</samp> именем каталога стиля.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'После добавления, переименования, перемещения или удаления файла значка выберите <strong>%1$s</strong> в разделе <strong>%2$s</strong>.',
	'ACP_PAGES_VISIBILITY'	=> 'Видимость страницы',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Опубликованные страницы доступны выбранной аудитории. Только администраторы могут просматривать частные страницы.',
	'ACP_PAGES_AUDIENCE'	=> 'Доступ к странице',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Выберите, кто сможет получить доступ к странице после ее публикации.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Все',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Только зарегистрированные пользователи',
	'ACP_PAGES_FORM_VIEW_PAGE'			=> 'Ссылка на страницу',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Заголовок вкладки браузера',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Выберите формат заголовка, отображаемый на вкладках браузера.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Заголовок страницы - Название сайта',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Название сайта - Заголовок страницы',
	'PARSE_HTML'						=> 'Обрабатывать HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Верхнее меню перед Ссылками',
	'NAV_BAR_LINKS_AFTER'				=> 'Верхнее меню после Ссылок',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Верхнее меню перед Breadcrumbs',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Верхнее меню после Breadcrumbs',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Футер, перед Часовым Поясом',
	'FOOTER_TIMEZONE_AFTER'				=> 'Футер, после Часового Пояса',
	'FOOTER_TEAMS_BEFORE'				=> 'Футер, перед ссылкой Наша Команда',
	'FOOTER_TEAMS_AFTER'				=> 'Футер, после ссылки Наша Команда',
	'QUICK_LINK_MENU_BEFORE'			=> 'Ссылки в верхнем меню',
	'QUICK_LINK_MENU_AFTER'				=> 'Ссылки в нижнем меню',
));
