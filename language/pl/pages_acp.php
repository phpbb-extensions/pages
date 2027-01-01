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
	'ACP_PAGES_MANAGE'					=> 'Zarządzanie stronami',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Tutaj możesz dodawać, edytować i usuwać niestandardowe strony.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Utwórz stronę',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Za pomocą poniższego formularza możesz stworzyć nową niestandardową stronę.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Edytuj stronę',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Za pomocą poniższego formularza możesz zaktualizować niestandardową stronę.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Tytuł',
	'ACP_PAGES_DESCRIPTION'				=> 'Opis',
	'ACP_PAGES_ROUTE'					=> 'Ścieżka',
	'ACP_PAGES_TEMPLATE'				=> 'Szablon',
	'ACP_PAGES_ORDER'					=> 'Kolejność',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'Przejdź do strony',
	'ACP_PAGES_VIEW_SAVED'	=> 'Wyświetl zapisaną stronę (otwiera się w nowej karcie)',
	'ACP_PAGES_STATUS'					=> 'Status',
	'ACP_PAGES_ALL_STATUSES'			=> 'Wszystkie statusy',
	'ACP_PAGES_FILTER'					=> 'Filtruj',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Żadna strona nie spełnia kryteriów filtrowania',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Tekst wyszukiwania jest za długi. Skróć go i spróbuj ponownie.',
	'ACP_PAGES_PUBLISHED'				=> 'Opublikowany',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Opublikowany (tylko dla użytkowników)',
	'ACP_PAGES_PRIVATE'					=> 'Prywatny',
	'ACP_PAGES_EMPTY'					=> 'Nie znaleziono strony',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Zmień kolejność linków do stron',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Wybierz lokalizację łącza i przesuń jego strony w żądanej kolejności. Zmiany dotyczą tej lokalizacji po zapisaniu.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Przypisz co najmniej dwie strony do tej samej lokalizacji linków, aby ustalić ich kolejność.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Masz niezapisane zmiany.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Zapisz kolejność linków',
	'ACP_PAGES_ORDER_SAVED'	=> 'Kolejność linków do stron została zapisana.',
	'ACP_PAGES_ORDER_STALE'	=> 'Zmieniły się linki do stron lub ich kolejność. Przejrzyj bieżącą listę i spróbuj ponownie.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Pamięć podręczna ikon odnośników do stron',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Wyczyść pamięć podręczną ikon po dodaniu, zmianie nazwy, przeniesieniu lub usunięciu plików niestandardowych obrazów używanych w odnośnikach do stron.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Wyczyść pamięć podręczną ikon',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Czy na pewno chcesz usunąć tę stronę?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Strona została usunięta.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Strona nie może zostać usunięta.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Strona została dodana.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Strona została zaktualizowana.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Strona nie może zostać edytowana.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Uzupełnij wymagane pola.',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'Taka ścieżka już istnieje.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'Ścieżka zawiera niedozwolone znaki.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Ustawienia strony',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Dostęp do strony',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Wygląd strony',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Linki do strony',
	'ACP_PAGES_FORM_TITLE'				=> 'Tytuł strony',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (wymagane)',
	'ACP_PAGES_FORM_DESC'				=> 'Opis strony',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Wyświetlany na liście stron w panelu administracyjnym.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Pokaż opis po najechaniu kursorem na odnośnik',
	'ACP_PAGES_FORM_ROUTE'				=> 'Ścieżka URL strony',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Ostatnia część adresu URL strony, np. <samp>%1$s<strong>%2$s</strong></samp>. Używaj tylko liter, cyfr, myślników i podkreśleń.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'twoja-sciezka',
	'ACP_PAGES_FORM_CONTENT'			=> 'Zawartość strony',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Podgląd treści',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Ten podgląd pokazuje, jak sformatowana jest treść twojej wersji roboczej. Ze względów bezpieczeństwa zamiast zewnętrznych obrazów i multimediów wyświetlane są elementy zastępcze, a funkcje interaktywne są wyłączone. Wygląd opublikowanej strony może się różnić w zależności od szablonu i stylu odwiedzającego.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Osadzone multimedia',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Generowanie podglądu…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Nie można wyświetlić podglądu.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Wersja robocza jest za duża, aby wyświetlić podgląd. Limit rozmiaru wynosi %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Ponów próbę wyświetlenia podglądu',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Treść może być tworzona przy użyciu Markdown, standardowych znaczników BBCode phpBB, emotikonów i automatycznie rozpoznawanych adresów URL albo można włączyć tryb HTML. W trybie HTML Markdown, BBCode, emotikony i automatycznie rozpoznawane adresy URL nie będą działać, ale można używać dowolnej poprawnej składni HTML. Należy pamiętać, że treść zostanie dodana do istniejącego szablonu HTML, dlatego nie należy dołączać znaczników DOCTYPE, HTML, BODY ani HEAD. Można jednak używać wszystkich innych znaczników formatowania HTML, w tym IFRAME, SCRIPT, STYLE, EMBED, VIDEO itd.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Przetwarzaj Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCod',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Uśmieszki',
	'ACP_PAGES_STATUS_LINKS'	=> 'Automatyczne linki',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Szablon strony',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Użyj niestandardowego szablonu strony',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Niestandardowe szablony stron, których nazwy mają postać <samp>pages_*.html</samp>, można dodawać do folderów <samp>styles/*/template</samp> w phpBB.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Powyżej wymieniono zainstalowane style, które obsługują wybrany szablon. Odwiedzający, których styl nie może go załadować, zobaczą szablon domyślny, jeśli ich styl go obsługuje.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Brak pliku',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Wszystkie zainstalowane style',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Niedostępne w żadnym zainstalowanym stylu',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Żaden zainstalowany styl nie obsługuje zapisanego szablonu. Odwiedzający zobaczą szablon domyślny, jeśli ich styl go obsługuje. Zapisany wybór pozostanie bez zmian, dopóki nie wybierzesz innego szablonu.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Wybierz szablon strony obsługiwany przez zainstalowany styl.',
	'ACP_PAGES_FORM_LINKS'				=> 'Lokalizacja linku do strony',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Wybierz miejsca wyświetlania linków do tej strony. Odznacz wszystkie pola, aby usunąć wszystkie linki do tej strony.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ikona odnośnika do strony',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Wprowadź nazwę ikony z zestawu <a href="%s" target="_blank">Font Awesome</a>. Pozostaw pole puste, aby użyć pasującego obrazu niestandardowego lub domyślnej ikony rozszerzenia Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Brak pasującej ikony w załadowanym arkuszu stylów Font Awesome.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Użyj niestandardowego obrazu',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Rozpocznij nazwę pliku obrazu od <samp>pages_</samp>, a następnie dodaj wartość z pola <strong>Ścieżka URL strony</strong>. Użyj rozszerzenia <samp>.svg</samp>, <samp>.png</samp> lub <samp>.gif</samp>. Jeśli na przykład ścieżka to <samp>%1$s</samp>, nazwij plik SVG <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Prześlij obraz do katalogu <samp>images/pages/all/</samp> w swojej instalacji phpBB, aby używać go we wszystkich stylach. Aby użyć innego obrazu w konkretnym stylu, prześlij go do <samp>images/pages/&lt;style&gt;/</samp>, zastępując <samp>&lt;style&gt;</samp> nazwą katalogu tego stylu.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Po dodaniu pliku obrazu, zmianie jego nazwy, przeniesieniu lub usunięciu przejdź do sekcji <strong>%2$s</strong> i wybierz <strong>%1$s</strong>, aby zobaczyć zmiany.',
	'ACP_PAGES_VISIBILITY'	=> 'Widoczność strony',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Opublikowane strony są dostępne dla wybranej grupy odbiorców. Tylko administratorzy mogą przeglądać strony prywatne.',
	'ACP_PAGES_AUDIENCE'	=> 'Dostęp do strony',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Wybierz, kto może uzyskać dostęp do strony po jej opublikowaniu.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Wszyscy',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Tylko zarejestrowani użytkownicy',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Tytuł przeglądarki',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Wybierz format tytułu wyświetlany na kartach przeglądarki.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Tytuł strony - Nazwa witryny',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Nazwa witryny - Tytuł strony',
	'PARSE_HTML'						=> 'HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Pasek nawigacji – przed FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Pasek nawigacji – po FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Pasek nawigacji – przed ścieżką nawigacji',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Pasek nawigacji – po ścieżce nawigacji',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Stopka – przed strefą czasową',
	'FOOTER_TIMEZONE_AFTER'				=> 'Stopka – po strefie czasowej',
	'FOOTER_TEAMS_BEFORE'				=> 'Stopka – przed linkiem do zespołu administracyjnego',
	'FOOTER_TEAMS_AFTER'				=> 'Stopka – po linku do zespołu administracyjnego',
	'QUICK_LINK_MENU_BEFORE'			=> 'Szybkie linki – na górze menu',
	'QUICK_LINK_MENU_AFTER'				=> 'Szybkie linki – na dole menu',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Pasek nawigacji',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Stopka',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Szybkie linki',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Inne lokalizacje',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Przed FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Po FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Przed ścieżką nawigacji',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Po ścieżce nawigacji',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Przed strefą czasową',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Po strefie czasowej',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Przed linkiem do zespołu administracyjnego',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Po linku do zespołu administracyjnego',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Na górze menu',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Na dole menu',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Przed informacją o prawach autorskich',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Po informacji o prawach autorskich',
));
