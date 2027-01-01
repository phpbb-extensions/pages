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
	'ACP_PAGES_VIEW_SAVED'	=> 'Zobraziť uloženú stránku (otvorí sa na novej karte)',
	'ACP_PAGES_STATUS'					=> 'Stav',
	'ACP_PAGES_ALL_STATUSES'			=> 'Všetky stavy',
	'ACP_PAGES_FILTER'					=> 'Filtrovať',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Týmto filtrom nezodpovedajú žiadne stránky',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Hľadaný text je príliš dlhý. Skráťte ho a skúste to znova.',
	'ACP_PAGES_PUBLISHED'				=> 'Publikované',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Publikované (len pre členov)',
	'ACP_PAGES_PRIVATE'					=> 'Súkromná',
	'ACP_PAGES_EMPTY'					=> 'Nenájdené žiadné stránky',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Zmeňte poradie odkazov na stránky',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Vyberte umiestnenie odkazu a presuňte jeho stránky do požadovaného poradia. Po uložení sa zmeny použijú na toto miesto.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Priraďte aspoň dve stránky k rovnakému umiestneniu odkazu a nastavte ich poradie.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Máte neuložené zmeny.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Uložiť poradie odkazov',
	'ACP_PAGES_ORDER_SAVED'	=> 'Poradie odkazov na stránky bolo uložené.',
	'ACP_PAGES_ORDER_STALE'	=> 'Odkazy na stránky alebo ich poradie sa zmenilo. Skontrolujte aktuálny zoznam a skúste to znova.',
	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Vyrovnávacia pamäť ikon odkazov na stránky',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Po pridaní, premenovaní, presunutí alebo odstránení súborov vlastných obrázkov pre odkazy na stránky vymažte vyrovnávaciu pamäť ikon.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Vymazať vyrovnávaciu pamäť ikon',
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
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Prístup k stránke',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Vzhľad stránky',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Odkazy na stránku',
	'ACP_PAGES_FORM_TITLE'				=> 'Názov stránky',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (povinné)',
	'ACP_PAGES_FORM_DESC'				=> 'Popis stránky',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Zobrazuje sa v zozname stránok v ACP.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Zobraziť popis pri prejdení kurzorom na odkaz',
	'ACP_PAGES_FORM_ROUTE'				=> 'URL adresa stránky',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Posledná časť adresy URL stránky, napríklad <samp>%1$s<strong>%2$s</strong></samp>. Použite len písmená, číslice, spojovníky a podčiarkovníky.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'vasa-cesta',
	'ACP_PAGES_FORM_CONTENT'			=> 'Obsah stránky',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Náhľad obsahu',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Tento náhľad ukazuje, ako je naformátovaný obsah vášho konceptu. Z bezpečnostných dôvodov sú externé obrázky a médiá nahradené zástupnými prvkami a interaktívne funkcie sú vypnuté. Vzhľad zverejnenej stránky sa môže líšiť v závislosti od šablóny a štýlu návštevníka.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Vložené médium',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Vytvára sa náhľad…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Náhľad sa nepodarilo zobraziť.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Koncept je príliš veľký na zobrazenie náhľadu. Maximálna veľkosť pre náhľad je %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Skúsiť zobraziť náhľad znova',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Obsah sa môže vytvoriť pomocou Markdownu, BBCode, smajlíkov a magic URL adries. Môžete tiež povoliť HTML režim, v ktorom Markdown, BBCode, smajlíky ani magic URL adresy nebudú fungovať, ale môžete používať ľubovolnú platnú HTML syntax. Pamätajte, že tento obsah bude pridaný do už existujúcej šablony, takže by ste nemali používať DOCTYPE, HTML, BODY alebo HEAD tagy. Všetky ostatné formátovacie HTML značky ako napr. IFRAME, SCRIPT, STYLE, EMBED, VIDEO, atď. môžete použiť.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Spracovať Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smajlíci',
	'ACP_PAGES_STATUS_LINKS'	=> 'Automatické odkazy',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Šablóna stránky',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Použiť vlastnú šablónu stránky',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Šablóny pre vlastnú stránku s názvom <samp>pages_*.html</samp> umiesnite do zložky phpBB motivov: <samp>styles/*/template</samp>.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Vyššie sú uvedené nainštalované štýly, ktoré podporujú vybranú šablónu. Ak štýl návštevníka vybranú šablónu nepodporuje, zobrazí sa predvolená šablóna, ak je pre daný štýl dostupná.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Chýba súbor',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Všetky nainštalované štýly',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Nie je k dispozícii so žiadnym nainštalovaným štýlom',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Uloženú šablónu nepodporuje žiadny nainštalovaný štýl. Návštevníci uvidia predvolenú šablónu, ak ju ich štýl podporuje. Uložený výber sa zachová, kým nevyberiete inú šablónu.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Vyberte šablónu stránky podporovanú nainštalovaným štýlom.',
	'ACP_PAGES_FORM_LINKS'				=> 'Umiestnenie odkazov na stránku',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Vyberte, kde sa zobrazia odkazy na túto stránku. Ak chcete odstrániť všetky odkazy na túto stránku, zrušte začiarknutie všetkých políčok.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ikona odkazu stránky',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Zadajte názov ikony zo sady <a href="%s" target="_blank">Font Awesome</a>. Ak pole necháte prázdne, použije sa zodpovedajúci vlastný obrázok alebo predvolená ikona rozšírenia Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Žiadna zodpovedajúca ikona v načítanej šablóne so štýlmi Font Awesome.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Použiť vlastný obrázok',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Názov súboru obrázka začnite predponou <samp>pages_</samp> a pridajte hodnotu z poľa <strong>URL adresa stránky</strong>. Použite príponu <samp>.svg</samp>, <samp>.png</samp> alebo <samp>.gif</samp>. Ak je napríklad cesta <samp>%1$s</samp>, pomenujte súbor SVG <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Nahrajte obrázok do priečinka <samp>images/pages/all/</samp> vo svojej inštalácii phpBB, aby sa používal vo všetkých štýloch. Ak chcete pre konkrétny štýl použiť iný obrázok, nahrajte ho do priečinka <samp>images/pages/&lt;style&gt;/</samp> a nahraďte <samp>&lt;style&gt;</samp> názvom priečinka daného štýlu.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Po pridaní, premenovaní, presunutí alebo odstránení súboru obrázka prejdite do časti <strong>%2$s</strong> a vyberte možnosť <strong>%1$s</strong>, aby sa zmeny prejavili.',
	'ACP_PAGES_VISIBILITY'	=> 'Viditeľnosť stránky',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Zverejnené stránky sú dostupné pre vybrané publikum. Súkromné stránky môžu zobraziť iba správcovia.',
	'ACP_PAGES_AUDIENCE'	=> 'Prístup k stránke',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Vyberte, kto bude mať prístup na stránku, keď bude zverejnená.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Všetci',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Iba registrovaní používatelia',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Názov prehliadača',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Vyberte formát nadpisu zobrazený na kartách prehliadača.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Názov stránky - Názov webu',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Názov webu - Názov stránky',
	'PARSE_HTML'						=> 'Spracovávať HTML',
	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigačný panel – pred odkazom FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigačný panel – za odkazom FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigačný panel – pred omrvinkovou navigáciou',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigačný panel – za omrvinkovou navigáciou',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Pätička – pred časovou zónou',
	'FOOTER_TIMEZONE_AFTER'				=> 'Pätička – za časovou zónou',
	'FOOTER_TEAMS_BEFORE'				=> 'Pätička – pred odkazom „Tím“',
	'FOOTER_TEAMS_AFTER'				=> 'Pätička – za odkazom „Tím“',
	'QUICK_LINK_MENU_BEFORE'			=> 'Rýchle odkazy – v hornej časti ponuky',
	'QUICK_LINK_MENU_AFTER'				=> 'Rýchle odkazy – v dolnej časti ponuky',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Navigačný panel',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Pätička',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Rýchle odkazy',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Ďalšie umiestnenia',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Pred odkazom FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Za odkazom FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Pred omrvinkovou navigáciou',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Za omrvinkovou navigáciou',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Pred časovou zónou',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Za časovou zónou',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Pred odkazom „Tím“',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Za odkazom „Tím“',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'V hornej časti ponuky',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'V dolnej časti ponuky',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Pred upozornením na autorské práva',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Za upozornením na autorské práva',
));
