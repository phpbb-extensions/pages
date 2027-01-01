<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* Croatian translation by Ančica Sečan (http://ancica.sunceko.net)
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
	'ACP_PAGES_MANAGE'					=> 'Upravljanje stranicama',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Ovdje možeš dodavati/uređivati/izbrisati prilagođene statične stranice.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Dodaj stranicu',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Korištenjem donje forme možeš dodati novu prilagođenu statičnu stranicu.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Uredi stranicu',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Korištenjem donje forme možeš urediti novu prilagođenu statičnu stranicu.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Naslov',
	'ACP_PAGES_DESCRIPTION'				=> 'Opis',
	'ACP_PAGES_ROUTE'					=> 'Putanja',
	'ACP_PAGES_TEMPLATE'				=> 'Predložak',
	'ACP_PAGES_ORDER'					=> 'Redanje',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'Pogledaj stranicu',
	'ACP_PAGES_VIEW_SAVED'	=> 'Pogledaj spremljenu stranicu (otvara se u novoj kartici)',
	'ACP_PAGES_STATUS'					=> 'Status',
	'ACP_PAGES_ALL_STATUSES'			=> 'Svi statusi',
	'ACP_PAGES_FILTER'					=> 'Filtriraj',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Nijedna stranica ne odgovara ovim filtrima',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Tekst pretrage je predug. Skrati ga i pokušaj ponovno.',
	'ACP_PAGES_PUBLISHED'				=> 'Objavljeno (svi)',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Objavljeno (samo korisnici/e)',
	'ACP_PAGES_PRIVATE'					=> 'Privatno',
	'ACP_PAGES_EMPTY'					=> 'Nije pronađena niti jedna stranica.',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Promijeni raspored poveznica na stranice',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Odaberi mjesto prikaza poveznica i posloži stranice željenim redoslijedom. Spremanjem se mijenja redoslijed na tom mjestu.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Dodijeli barem dvije stranice istom mjestu prikaza poveznica kako bi ih mogao poredati.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Imaš nespremljene promjene.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Spremi redoslijed poveznica',
	'ACP_PAGES_ORDER_SAVED'	=> 'Redoslijed veza stranica je spremljen.',
	'ACP_PAGES_ORDER_STALE'	=> 'Poveznice ili njihov redoslijed su promijenjeni. Pregledaj popis i pokušaj ponovno.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Predmemorija ikona poveznica na stranice',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Isprazni predmemoriju ikona nakon dodavanja, preimenovanja, premještanja ili uklanjanja prilagođenih slikovnih datoteka za poveznice na stranice.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Isprazni predmemoriju ikona',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Jesi li siguran/na da želiš izbrisati stranicu?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Stranice je izbrisana.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Stranicu nije bilo moguće izbrisati.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Stranice je dodana.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Stranice je ažurirana.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Stranicu nije bilo moguće urediti.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Nedostaje traženo polje.',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'Upis nije jedinstven.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'Upis sadrži nedopuštene znakove.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Postavke stranice',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Pristup stranici',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Izgled stranice',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Poveznice na stranicu',
	'ACP_PAGES_FORM_TITLE'				=> 'Naslov stranice',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (obvezno)',
	'ACP_PAGES_FORM_DESC'				=> 'Opis stranice',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Prikazuje se na popisu stranica u AF-u.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Prikaži opis pri prelasku pokazivačem preko poveznice',
	'ACP_PAGES_FORM_ROUTE'				=> 'Usmjerna putanja stranice',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Zadnji dio URL-a stranice, npr. <samp>%1$s<strong>%2$s</strong></samp>. Koristi samo slova, brojeve, spojnice i podvlake.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'vasa-putanja',
	'ACP_PAGES_FORM_CONTENT'			=> 'Sadržaj stranice',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Pretpregled sadržaja',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Ovaj pretpregled pokazuje kako je oblikovan sadržaj tvog nacrta. Iz sigurnosnih razloga umjesto vanjskih slika i medijskih sadržaja prikazuju se rezervirana mjesta, a interaktivne su funkcije onemogućene. Izgled objavljene stranice može se razlikovati ovisno o predlošku i stilu posjetitelja.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Ugrađeni medijski sadržaj',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Izrada pretpregleda…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Pretpregled nije bilo moguće prikazati.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Nacrt je prevelik za pretpregled. Ograničenje za pretpregled je %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Pokušaj ponovno prikazati pretpregled',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Sadržaj može biti dodan korištenjem Markdowna, uobičajenih phpBB BBKodova, smajlića i “magičnih” linkova odnosno omogućavanjem HTML moda.<br />U HTML modu, Markdown, BBKodovi, smajlići i “magični” linkovi neće raditi, ali si slobodan/na koristiti bilo koju ispravnu HTML sintaksu.<br />Sadržaj će biti dodan postojećem HTML predlošku, stoga, nemoj uključivati DOCTYPE, HTML, BODY i(li) HEAD tagove (dok) HTML tagove za uređivanje, uključujuć’ IFRAME, SCRIPT, STYLE, EMBED, VIDEO itd., možeš koristiti.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Obradi Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBKod',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smajlići',
	'ACP_PAGES_STATUS_LINKS'	=> 'Automatske veze',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Predložak stranice',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Upotrijebi prilagođeni predložak stranice',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Predlošci prilagođenih stranica nazvani <samp>pages_*.html</samp> mogu biti dodani u <samp>styles/*/template</samp> mape phpBBa.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Iznad su navedeni instalirani stilovi koji podržavaju odabrani predložak. Ako stil posjetitelja ne podržava odabrani predložak, prikazat će se zadani predložak ako je dostupan.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Datoteka nedostaje',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Svi instalirani stilovi',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Nedostupno u svim instaliranim stilovima',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Nijedan instalirani stil ne podržava spremljeni predložak. Posjetitelji vide zadani predložak ako ga njihov stil podržava. Spremljeni odabir ostaje dok ne odabereš drugi predložak.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Odaberi predložak stranice koji podržava instalirani stil.',
	'ACP_PAGES_FORM_LINKS'				=> 'Lokacije linkova stranice',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Odaberi gdje se prikazuju poveznice na ovu stranicu. Poništi sve odabire za uklanjanje svih poveznica.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ikona poveznice stranice',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Unesi naziv ikone iz zbirke <a href="%s" target="_blank">Font Awesome</a>. Ostavi polje prazno za odgovarajuću prilagođenu sliku ili zadanu ikonu proširenja Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Nema odgovarajuće ikone u učitanoj tablici stilova Font Awesome.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Koristi prilagođenu sliku',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Započni naziv slikovne datoteke s <samp>pages_</samp>, a zatim dodaj vrijednost iz polja <strong>Usmjerna putanja stranice</strong>. Upotrijebi nastavak <samp>.svg</samp>, <samp>.png</samp> ili <samp>.gif</samp>. Primjerice, ako je putanja <samp>%1$s</samp>, nazovi SVG datoteku <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Prenesi sliku u mapu <samp>images/pages/all/</samp> u svojoj instalaciji phpBB-a kako bi se koristila u svim stilovima. Za drugu sliku u određenom stilu prenesi je u <samp>images/pages/&lt;style&gt;/</samp> i zamijeni <samp>&lt;style&gt;</samp> nazivom mape tog stila.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Nakon dodavanja, preimenovanja, premještanja ili uklanjanja slikovne datoteke otvori <strong>%2$s</strong> i odaberi <strong>%1$s</strong> kako bi promjene bile vidljive.',
	'ACP_PAGES_VISIBILITY'	=> 'Vidljivost stranice',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Objavljene stranice dostupne su odabranoj publici. Samo administratori mogu vidjeti privatne stranice.',
	'ACP_PAGES_AUDIENCE'	=> 'Pristup stranici',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Odaberi tko može pristupiti objavljenoj stranici.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Svi',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Samo registrirani korisnici',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Naslov preglednika',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Odaberi oblik naslova koji se prikazuje na karticama preglednika.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Naslov stranice - Naziv web-mjesta',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Naziv web-mjesta - Naslov stranice',
	'PARSE_HTML'						=> 'Parsiraj HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigacija – ispred ČPP-a',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigacija – iza ČPP-a',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigacija – ispred navigacijskog puta',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigacija – iza navigacijskog puta',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Podnožje – ispred vremenske zone',
	'FOOTER_TIMEZONE_AFTER'				=> 'Podnožje – iza vremenske zone',
	'FOOTER_TEAMS_BEFORE'				=> 'Podnožje – ispred poveznice na tim',
	'FOOTER_TEAMS_AFTER'				=> 'Podnožje – iza poveznice na tim',
	'QUICK_LINK_MENU_BEFORE'			=> 'Link(o)Bir – na vrhu izbornika',
	'QUICK_LINK_MENU_AFTER'				=> 'Link(o)Bir – na dnu izbornika',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Navigacija',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Podnožje',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Link(o)Bir',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Ostala mjesta',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Ispred ČPP-a',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Iza ČPP-a',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Ispred navigacijskog puta',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Iza navigacijskog puta',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Ispred vremenske zone',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Iza vremenske zone',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Ispred poveznice na tim',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Iza poveznice na tim',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Na vrhu izbornika',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Na dnu izbornika',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Ispred obavijesti o autorskim pravima',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Iza obavijesti o autorskim pravima',
));
