<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* Czech translation by R3gi (regiprogi@gmail.com)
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
	'ACP_PAGES_MANAGE'					=> 'Správa stránek',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Zde můžete přidat, upravit či odstranit vlastní statické stránky.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Vytvořit stránku',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Pomocí následujícího formuláře můžete vytvořit vlastní statickou stránku pro své fórum.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Upravit stránku',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Pomocí následujícího formuláře můžete aktualizovat již existující vlastní statickou stránku pro své fórum.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Název',
	'ACP_PAGES_DESCRIPTION'				=> 'Popis',
	'ACP_PAGES_ROUTE'					=> 'Cesta',
	'ACP_PAGES_TEMPLATE'				=> 'Šablona',
	'ACP_PAGES_ORDER'					=> 'Pořadí',
	'ACP_PAGES_LINK'					=> 'Odkaz',
	'ACP_PAGES_VIEW'					=> 'Zobrazit stránku',
	'ACP_PAGES_VIEW_SAVED'	=> 'Zobrazit uloženou stránku (otevře se na nové kartě)',
	'ACP_PAGES_STATUS'					=> 'Stav',
	'ACP_PAGES_ALL_STATUSES'			=> 'Všechny stavy',
	'ACP_PAGES_FILTER'					=> 'Filtrovat',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Těmto filtrům neodpovídají žádné stránky',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Hledaný text je příliš dlouhý. Zkraťte jej a zkuste to znovu.',
	'ACP_PAGES_PUBLISHED'				=> 'Publikováno',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Publikováno (pouze pro členy)',
	'ACP_PAGES_PRIVATE'					=> 'Soukromá',
	'ACP_PAGES_EMPTY'					=> 'Nenalezeny žádné stránky',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Změnit pořadí odkazů na stránky',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Vyberte umístění odkazu a přesuňte jeho stránky do požadovaného pořadí. Při uložení se na toto umístění použijí změny.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Přiřaďte alespoň dvě stránky ke stejnému umístění odkazu a nastavte jejich pořadí.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Máte neuložené změny.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Uložit pořadí odkazů',
	'ACP_PAGES_ORDER_SAVED'	=> 'Pořadí odkazů na stránky bylo uloženo.',
	'ACP_PAGES_ORDER_STALE'	=> 'Odkazy na stránky nebo jejich pořadí se změnilo. Zkontrolujte aktuální seznam a zkuste to znovu.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Mezipaměť ikon odkazů stránek',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Po přidání, přejmenování, přesunutí nebo odstranění vlastních obrázků pro odkazy stránek vymažte mezipaměť ikon.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Vymazat mezipaměť ikon',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Opravdu chcete tuto stránku smazat?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Stránka byla úspěšně odstraněna.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Stránku nelze odstranit.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Stránka byla úspěšně přidána.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Stránka byla úspěšně aktualizována.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Stránku nelze upravit.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Požadované pole chybí',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'Vstupní údaje nejsou jedinečné.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'Vstupní údaje obsahují nepovolené znaky.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Nastavení stránky',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Přístup ke stránce',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Vzhled stránky',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Odkazy na stránku',
	'ACP_PAGES_FORM_TITLE'				=> 'Název stránky',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (povinné)',
	'ACP_PAGES_FORM_DESC'				=> 'Popis stránky',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Zobrazuje se v seznamu stránek v ACP.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Zobrazit popis při najetí na odkaz',
	'ACP_PAGES_FORM_ROUTE'				=> 'URL adresa stránky',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Poslední část adresy URL stránky, například <samp>%1$s<strong>%2$s</strong></samp>. Použijte jen písmena, číslice, spojovníky a podtržítka.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'vase-cesta',
	'ACP_PAGES_FORM_CONTENT'			=> 'Obsah stránky',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Náhled obsahu',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Tento náhled ukazuje formátování obsahu vašeho konceptu. Z bezpečnostních důvodů jsou externí obrázky a média nahrazeny zástupnými prvky a interaktivní funkce jsou vypnuté. Vzhled zveřejněné stránky se může lišit podle šablony a stylu návštěvníka.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Vložené médium',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Vytváření náhledu…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Náhled se nepodařilo zobrazit.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Koncept je příliš velký na zobrazení náhledu. Maximální velikost pro náhled je %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Zkusit náhled znovu',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Obsah lze vytvořit pomocí Markdownu, BBCode, smajlíků a magic URL adres. Můžete také povolit HTML režim, ve kterém Markdown, BBCode, smajlíci ani magic URL adresy nebudou fungovat, ale můžete používat libovolnou platnou HTML syntaxi. Pamatujte, že tento obsah bude přidán do již existující šablony, takže byste neměli používat DOCTYPE, HTML, BODY nebo HEAD tagy. Všechny ostatní formátovací HTML značky jako např. IFRAME, SCRIPT, STYLE, EMBED, VIDEO, atp. použít lze.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Zpracovat Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smajlíci',
	'ACP_PAGES_STATUS_LINKS'	=> 'Automatické odkazy',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Šablona stránky',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Použít vlastní šablonu stránky',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Šablony pro vlastní stránku s názvem <samp>pages_*.html</samp> umístěte do složky phpBB motivů: <samp>styles/*/template</samp>.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Výše jsou uvedeny nainstalované styly, které podporují vybranou šablonu. Pokud styl návštěvníka vybranou šablonu nepodporuje, zobrazí se výchozí šablona, je-li pro tento styl dostupná.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Chybí soubor',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Všechny nainstalované styly',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Není k dispozici s žádným nainstalovaným stylem',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Uloženou šablonu nepodporuje žádný nainstalovaný styl. Návštěvníci uvidí výchozí šablonu, pokud ji jejich styl podporuje. Uložená volba zůstane zachována, dokud nevyberete jinou šablonu.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Vyberte šablonu stránky podporovanou nainstalovaným stylem.',
	'ACP_PAGES_FORM_LINKS'				=> 'Umístění odkazů na stránku',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Vyberte, kde se zobrazí odkazy na tuto stránku. Chcete-li odstranit všechny odkazy na tuto stránku, zrušte zaškrtnutí všech políček.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ikona odkazu stránky',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Zadejte název ikony z knihovny <a href="%s" target="_blank">Font Awesome</a>. Prázdné pole použije odpovídající vlastní obrázek nebo výchozí ikonu Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Žádná odpovídající ikona v načtené šabloně stylů Font Awesome.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Použít vlastní obrázek',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Název souboru obrázku začněte předponou <samp>pages_</samp> a připojte hodnotu z pole <strong>URL adresa stránky</strong>. Použijte příponu <samp>.svg</samp>, <samp>.png</samp> nebo <samp>.gif</samp>. Pokud je například cesta <samp>%1$s</samp>, pojmenujte soubor SVG <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Nahrajte obrázek do složky <samp>images/pages/all/</samp> ve své instalaci phpBB, aby se používal ve všech stylech. Chcete-li pro určitý styl použít jiný obrázek, nahrajte jej do složky <samp>images/pages/&lt;style&gt;/</samp> a nahraďte <samp>&lt;style&gt;</samp> názvem složky daného stylu.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Po přidání, přejmenování, přesunutí nebo odstranění souboru obrázku přejděte do části <strong>%2$s</strong> a zvolte <strong>%1$s</strong>, aby se změny projevily.',
	'ACP_PAGES_VISIBILITY'	=> 'Viditelnost stránky',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Publikované stránky jsou dostupné vybranému publiku. Soukromé stránky mohou zobrazit pouze správci.',
	'ACP_PAGES_AUDIENCE'	=> 'Přístup ke stránce',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Vyberte, kdo bude mít přístup ke stránce, když je publikována.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Všichni',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Pouze registrovaní uživatelé',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Název prohlížeče',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Vyberte formát titulků zobrazený na kartách prohlížeče.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Název stránky - Název webu',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Název webu - Název stránky',
	'PARSE_HTML'						=> 'Zpracovávat HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigační panel – před odkazem FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigační panel – za odkazem FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigační panel – před drobečkovou navigací',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigační panel – za drobečkovou navigací',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Patička – před časovou zónou',
	'FOOTER_TIMEZONE_AFTER'				=> 'Patička – za časovou zónou',
	'FOOTER_TEAMS_BEFORE'				=> 'Patička – před odkazem „Tým“',
	'FOOTER_TEAMS_AFTER'				=> 'Patička – za odkazem „Tým“',
	'QUICK_LINK_MENU_BEFORE'			=> 'Rychlé odkazy – nahoře v nabídce',
	'QUICK_LINK_MENU_AFTER'				=> 'Rychlé odkazy – dole v nabídce',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Navigační panel',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Patička',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Rychlé odkazy',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Další umístění',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Před odkazem FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Za odkazem FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Před drobečkovou navigací',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Za drobečkovou navigací',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Před časovou zónou',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Za časovou zónou',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Před odkazem „Tým“',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Za odkazem „Tým“',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Nahoře v nabídce',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Dole v nabídce',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Před upozorněním na autorská práva',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Za upozorněním na autorská práva',
));
