<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* Slovak translation by ansysko (ansysko@ansysko.eu)
*
* @copyright (c) 2015 phpBB Limited <https://www.phpbb.com>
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
	'ACP_PAGES_MANAGE'					=> 'Správa stránok',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Tu môžete pridať, upraviť alebo odstrániť vlastné statické stránky.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Vytvoriť stránku',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Pomocou nasledujúceho formulára môžete vytvoriť vlastnú statickú stránku pre svoje fórum.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Upraviť stránku',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Pomocou nasledujúceho formulára môžete aktualizovať už existujúcu vlastnú statickú stránku pre svoje fórum.',
	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Názov',
	'ACP_PAGES_DESCRIPTION'				=> 'Popis',
	'ACP_PAGES_ROUTE'					=> 'Cesta',
	'ACP_PAGES_TEMPLATE'				=> 'Šablóna',
	'ACP_PAGES_ORDER'					=> 'Poradie',
	'ACP_PAGES_LINK'					=> 'Odkaz',
	'ACP_PAGES_VIEW'					=> 'Zobraziť stránku',
	'ACP_PAGES_STATUS'					=> 'Stav',
	'ACP_PAGES_PUBLISHED'				=> 'Publikované',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Publikované (len pre členov)',
	'ACP_PAGES_PRIVATE'					=> 'Súkromná',
	'ACP_PAGES_EMPTY'					=> 'Nenájdené žiadné stránky',
	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Vyrovnávacia pamäť ikon odkazov na stránky',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Po pridaní, premenovaní, presunutí alebo odstránení súborov vlastných obrázkov pre odkazy na stránky vymažte vyrovnávaciu pamäť ikon.',
	'ACP_PAGES_ICON_CACHE_PURGE'			=> 'Vymazať vyrovnávaciu pamäť ikon',
	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Naozaj chcete túto stránku zmazať?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Stránka bola úspešne odstránená.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Stránku nemôžete odstrániť.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Stránka bola úspešne pridaná.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Stránka bola úspešne aktualizovaná.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Stránku nemôžete upraviť.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Požadované pole chýba',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'Vstupné údaje niesu jedinečné.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'Vstupné údaje obsahujú nepovolené znaky.',
	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Nastavenie stránky',
	'ACP_PAGES_OPTIONS'					=> 'Možnosti stránky',
	'ACP_PAGES_FORM_TITLE'				=> 'Názov stránky',
	'ACP_PAGES_FORM_TITLE_EXPLAIN'		=> 'Toto pole je povinné.',
	'ACP_PAGES_FORM_DESC'				=> 'Popis stránky',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Táto informácia bude zobrazená len v zozname stránok v ACP.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Zobraziť ako titulok odkazu',
	'ACP_PAGES_FORM_ROUTE'				=> 'URL adresa stránky',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> '<strong>Cesta</strong> je unikátny identifikátor používaný na konci URL adresy stránky, ktorý určuje podobu odkazu na stránku – napr. <samp>http://www.phpBB/<strong>route</strong></samp>. sú povolené len písmená, čísla, spojovníky a podčiarknutia. Toto pole je povinné.',
	'ACP_PAGES_FORM_CONTENT'			=> 'Obsah stránky',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Obsah sa môže vytvoriť pomocou Markdownu, BBCode, smajlíkov a magic URL adries. Môžete tiež povoliť HTML režim, v ktorom Markdown, BBCode, smajlíky ani magic URL adresy nebudú fungovať, ale môžete používať ľubovolnú platnú HTML syntax. Pamätajte, že tento obsah bude pridaný do už existujúcej šablony, takže by ste nemali používať DOCTYPE, HTML, BODY alebo HEAD tagy. Všetky ostatné formátovacie HTML značky ako napr. IFRAME, SCRIPT, STYLE, EMBED, VIDEO, atď. môžete použiť.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Spracovať Markdown',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Šablóna stránky',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Šablóny pre vlastnú stránku s názvom <samp>pages_*.html</samp> umiesnite do zložky phpBB motivov: <samp>styles/*/template</samp>.',
	'ACP_PAGES_FORM_TEMPLATE_SELECT'	=> 'Výber šablóny',
	'ACP_PAGES_FORM_ORDER'				=> 'Poradie stránok',
	'ACP_PAGES_FORM_ORDER_EXPLAIN'		=> 'Stránky budú radené podľa tohto poľa, ktoré vám umožní organizovať poradie, v ktorom sa odkazy zobrazia. Nižšie čísla majú prednosť pred vyššími.',
	'ACP_PAGES_FORM_LINKS'				=> 'Umiestnenie odkazov na stránku',
	'ACP_PAGES_FORM_LINKS_EXPLAIN'		=> 'Vyberte jednu alebo viac umiestnení, kde bude zobrazený odkaz na túto stránku. Pre označenie/odznačenie viac položiek použite CTRL+CLICK (alebo CMD+CLICK na Macu).',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ikona odkazu stránky',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Zadajte názov ikony zo sady <a href="%s" target="_blank">Font Awesome</a>, ktorá sa použije pri odkazoch na túto stránku. Ak pole necháte prázdne, použije sa zodpovedajúci vlastný obrázok, ak existuje, inak predvolená ikona rozšírenia Pages.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Použiť vlastný obrázok',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Pole Font Awesome nechajte prázdne. Názov súboru začnite predponou <samp>pages_</samp>, za ktorou nasleduje cesta URL stránky a podporovaná prípona (<samp>.svg</samp>, <samp>.png</samp> alebo <samp>.gif</samp>). Pre cestu <samp>about</samp> použite napríklad súbor <samp>pages_about.svg</samp>.',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'V inštalácii phpBB uložte súbor do priečinka <samp>images/pages/all/</samp>, aby sa používal vo všetkých štýloch. Ak chcete pre konkrétny štýl použiť iný obrázok, použite <samp>images/pages/&lt;style&gt;/</samp> a nahraďte <samp>&lt;style&gt;</samp> názvom priečinka daného štýlu.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Po pridaní, premenovaní, presunutí alebo odstránení súboru ikony vyberte možnosť <strong>%1$s</strong> v časti <strong>%2$s</strong>.',
	'ACP_PAGES_FORM_DISPLAY'			=> 'Zobraziť stránku',
	'ACP_PAGES_FORM_DISPLAY_EXPLAIN'	=> 'Pokiaľ je hodnota nastavená na Nie, stránka nebude dostupná. (Poznámka: Administrátori budú mať k stránke prístup aj naďalej, čo umožňuje zobraziť súkromný náhľad stránky počas jej vývoja.)',
	'ACP_PAGES_FORM_GUESTS'				=> 'Zobrazovať stránku návštevníkom',
	'ACP_PAGES_FORM_GUESTS_EXPLAIN'		=> 'Pokiaľ je hodnota nastavená na Nie, stránka bude dostupná len registrovaným členom.',
	'ACP_PAGES_FORM_VIEW_PAGE'			=> 'Odkaz na stránku',
	'ACP_PAGES_TITLE_SWITCH'			=> 'Zobraziť najprv názov stránky',
	'ACP_PAGES_TITLE_SWITCH_EXPLAIN'	=> 'Prehliadače predvolene zobrazia názov tejto stránky za názvom webu <samp style="white-space: nowrap">„Názov webu - Názov stránky“</samp>. Zapnutím tejto možnosti sa názov stránky zobrazí pred názvom webu <samp style="white-space: nowrap">„Názov stránky - Názov webu“</samp>.',
	'PARSE_HTML'						=> 'Spracovávať HTML',
	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigačný panel pred odkazmi',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigačný panel za odkazmi',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigačný panel pred navigáciou',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigačný panel za navigaciou',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Pätička pred časovou zónou',
	'FOOTER_TIMEZONE_AFTER'				=> 'Pätička za časovou zónou',
	'FOOTER_TEAMS_BEFORE'				=> 'Pätička pred odkazom „Tím“',
	'FOOTER_TEAMS_AFTER'				=> 'Pätička za odkazom „Tím“',
	'QUICK_LINK_MENU_BEFORE'			=> 'Menu Rychlé odkazy hore',
	'QUICK_LINK_MENU_AFTER'				=> 'Menu Rychlé odkazy dolu',
));
