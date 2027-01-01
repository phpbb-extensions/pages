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
	'ACP_PAGES_ALL_STATUSES'			=> 'Все статусы',
	'ACP_PAGES_FILTER'					=> 'Фильтровать',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Ни одна страница не соответствует этим фильтрам',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Поисковый запрос слишком длинный. Сократите его и повторите попытку.',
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
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (обязательно)',
	'ACP_PAGES_FORM_DESC'				=> 'Описание страницы',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Отображается в списке страниц в панели администратора.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Показывать описание при наведении курсора на ссылку',
	'ACP_PAGES_FORM_ROUTE'				=> 'URL путь страницы',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Последняя часть URL страницы, например <samp>%1$s<strong>%2$s</strong></samp>. Используйте только буквы, цифры, дефисы и знаки подчёркивания.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'vash-marshrut',
	'ACP_PAGES_FORM_CONTENT'			=> 'Содержимое страницы',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Предпросмотр содержимого',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Предпросмотр показывает, как оформлено содержимое черновика. Из соображений безопасности вместо внешних изображений и медиафайлов отображаются заполнители, а интерактивные функции отключены. Внешний вид опубликованной страницы может отличаться в зависимости от шаблона и стиля посетителя.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Встроенное медиа',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Подготовка предпросмотра…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Не удалось отобразить предпросмотр.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Черновик слишком велик для предпросмотра. Ограничение размера для предпросмотра — %d КиБ.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Повторить предпросмотр',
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
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Выше указаны установленные стили, поддерживающие выбранный шаблон. Посетители, чей стиль не может его загрузить, видят шаблон по умолчанию, если их стиль поддерживает его.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Файл отсутствует',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Все установленные стили',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Недоступно ни для одного установленного стиля.',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Ни один установленный стиль не поддерживает сохранённый шаблон. Посетители увидят шаблон по умолчанию, если их стиль его поддерживает. Сохранённый выбор не изменится, пока вы не выберете другой шаблон.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Выберите шаблон страницы, поддерживаемый установленным стилем.',
	'ACP_PAGES_FORM_LINKS'				=> 'Размещение ссылки на страницу',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Выберите, где будут появляться ссылки на эту страницу. Снимите все флажки, чтобы удалить все ссылки на эту страницу.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Значок ссылки страницы',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Введите имя значка из набора <a href="%s" target="_blank">Font Awesome</a>. Оставьте поле пустым, чтобы использовать подходящее пользовательское изображение или стандартный значок расширения «Страницы».',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'В загруженной таблице стилей Font Awesome нет соответствующего значка.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Использовать пользовательское изображение',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Начните имя файла изображения с <samp>pages_</samp> и добавьте значение из поля <strong>URL путь страницы</strong>. Используйте расширение <samp>.svg</samp>, <samp>.png</samp> или <samp>.gif</samp>. Например, если путь — <samp>%1$s</samp>, назовите SVG-файл <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Загрузите изображение в каталог <samp>images/pages/all/</samp> в папке установки phpBB, чтобы использовать его во всех стилях. Чтобы использовать другое изображение для конкретного стиля, загрузите его в <samp>images/pages/&lt;style&gt;/</samp> и замените <samp>&lt;style&gt;</samp> именем каталога этого стиля.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'После добавления, переименования, перемещения или удаления файла изображения откройте <strong>%2$s</strong> и выберите <strong>%1$s</strong>, чтобы увидеть изменения.',
	'ACP_PAGES_VISIBILITY'	=> 'Видимость страницы',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Опубликованные страницы доступны выбранной аудитории. Только администраторы могут просматривать частные страницы.',
	'ACP_PAGES_AUDIENCE'	=> 'Доступ к странице',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Выберите, кто сможет получить доступ к странице после ее публикации.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Все',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Только зарегистрированные пользователи',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Заголовок вкладки браузера',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Выберите формат заголовка, отображаемый на вкладках браузера.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Заголовок страницы - Название сайта',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Название сайта - Заголовок страницы',
	'PARSE_HTML'						=> 'Обрабатывать HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Панель навигации – перед FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Панель навигации – после FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Панель навигации – перед цепочкой навигации',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Панель навигации – после цепочки навигации',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Подвал – перед часовым поясом',
	'FOOTER_TIMEZONE_AFTER'				=> 'Подвал – после часового пояса',
	'FOOTER_TEAMS_BEFORE'				=> 'Подвал – перед ссылкой «Наша команда»',
	'FOOTER_TEAMS_AFTER'				=> 'Подвал – после ссылки «Наша команда»',
	'QUICK_LINK_MENU_BEFORE'			=> 'Ссылки – вверху меню',
	'QUICK_LINK_MENU_AFTER'				=> 'Ссылки – внизу меню',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Панель навигации',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Подвал',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Ссылки',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Другие места',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Перед FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'После FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Перед цепочкой навигации',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'После цепочки навигации',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Перед часовым поясом',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'После часового пояса',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Перед ссылкой «Наша команда»',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'После ссылки «Наша команда»',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Вверху меню',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Внизу меню',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Перед уведомлением об авторских правах',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'После уведомления об авторских правах',
));
