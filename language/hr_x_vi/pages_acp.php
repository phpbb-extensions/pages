<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* Croatian translation by Ančica Sečan Matijaščić (http://ancica.sunceko.net)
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
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Ovdje možete dodavati/uređivati/izbrisati prilagođene statične stranice.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Dodajte stranicu',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Korištenjem donje forme možete dodati novu prilagođenu statičnu stranicu.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Uredite stranicu',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Korištenjem donje forme možete urediti novu prilagođenu statičnu stranicu.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Naslov',
	'ACP_PAGES_DESCRIPTION'				=> 'Opis',
	'ACP_PAGES_ROUTE'					=> 'Putanja',
	'ACP_PAGES_TEMPLATE'				=> 'Predložak',
	'ACP_PAGES_ORDER'					=> 'Redanje',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'Pogledajte stranicu',
	'ACP_PAGES_VIEW_SAVED'	=> 'Pogledajte spremljenu stranicu (otvara se u novoj kartici)',
	'ACP_PAGES_STATUS'					=> 'Status',
	'ACP_PAGES_ALL_STATUSES'			=> 'Svi statusi',
	'ACP_PAGES_FILTER'					=> 'Filtrirajte',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Nijedna stranica ne odgovara ovim filtrima',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Tekst pretrage je predug. Skratite ga i pokušajte ponovno.',
	'ACP_PAGES_PUBLISHED'				=> 'Objavljeno (svi)',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Objavljeno (samo korisnici/e)',
	'ACP_PAGES_PRIVATE'					=> 'Privatno',
	'ACP_PAGES_EMPTY'					=> 'Nije pronađena niti jedna stranica.',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Promijenite redoslijed poveznica na stranice',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Odaberite lokaciju veze i premjestite njezine stranice željenim redoslijedom. Promjene se primjenjuju na ovu lokaciju kada spremite.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Dodijelite barem dvije stranice istoj lokaciji veze kako biste postavili njihov redoslijed.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Imate nespremljene promjene.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Spremite redoslijed poveznica',
	'ACP_PAGES_ORDER_SAVED'	=> 'Redoslijed veza stranica je spremljen.',
	'ACP_PAGES_ORDER_STALE'	=> 'Veze na stranicu ili njihov redoslijed promijenjeni. Pregledajte trenutni popis i pokušajte ponovno.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Predmemorija ikona poveznica na stranice',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Ispraznite predmemoriju ikona nakon dodavanja, preimenovanja, premještanja ili uklanjanja prilagođenih slikovnih datoteka za poveznice na stranice.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Ispraznite predmemoriju ikona',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Jeste li siguran/na da želite izbrisati stranicu?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Stranica je izbrisana.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Stranicu nije bilo moguće izbrisati.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Stranica je dodana.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Stranica je ažurirana.',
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
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Prikažite opis pri prelasku pokazivačem preko poveznice',
	'ACP_PAGES_FORM_ROUTE'				=> 'Usmjerna putanja stranice',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Zadnji dio URL-a stranice, npr. <samp>%1$s<strong>%2$s</strong></samp>. Koristite samo slova, brojeve, spojnice i podvlake.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'vasa-putanja',
	'ACP_PAGES_FORM_CONTENT'			=> 'Sadržaj stranice',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Pretpregled sadržaja',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Ovaj pretpregled pokazuje kako je oblikovan sadržaj vašeg nacrta. Iz sigurnosnih razloga umjesto vanjskih slika i medijskih sadržaja prikazuju se rezervirana mjesta, a interaktivne su funkcije onemogućene. Izgled objavljene stranice može se razlikovati ovisno o predlošku i stilu posjetitelja.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Ugrađeni medijski sadržaj',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Izrada pretpregleda…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Pretpregled nije bilo moguće prikazati.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Nacrt je prevelik za pretpregled. Ograničenje za pretpregled je %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Pokušajte ponovno prikazati pretpregled',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Sadržaj može biti dodan korištenjem Markdowna, uobičajenih phpBB BBKodova, smajlića i “magičnih” linkova odnosno omogućavanjem HTML moda.<br />U HTML modu, Markdown, BBKodovi, smajlići i “magični” linkovi neće raditi, ali ste slobodan/na koristiti bilo koju ispravnu HTML sintaksu.<br />Sadržaj će biti dodan postojećem HTML predlošku, stoga, nemojte uključivati DOCTYPE, HTML, BODY i(li) HEAD tagove (dok) HTML tagove za uređivanje, uključujuć’ IFRAME, SCRIPT, STYLE, EMBED, VIDEO itd., možete koristiti.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Obradite Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBKod',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smajlići',
	'ACP_PAGES_STATUS_LINKS'	=> 'Automatske veze',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Predložak stranice',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Upotrijebite prilagođeni predložak stranice',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Predlošci prilagođenih stranica nazvani <samp>pages_*.html</samp> mogu biti dodani u <samp>styles/*/template</samp> mape phpBBa.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Iznad su navedeni instalirani stilovi koji podržavaju odabrani predložak. Ako stil posjetitelja ne podržava odabrani predložak, prikazat će se zadani predložak ako je dostupan.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Datoteka nedostaje',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Svi instalirani stilovi',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Nedostupno u svim instaliranim stilovima',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Nijedan instalirani stil ne podržava spremljeni predložak. Posjetitelji vide zadani predložak ako ga njihov stil podržava. Spremljeni odabir ostaje dok ne odaberete drugi predložak.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Odaberite predložak stranice koji podržava instalirani stil.',
	'ACP_PAGES_FORM_LINKS'				=> 'Lokacije linkova stranice',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Odaberite gdje se pojavljuju veze na ovu stranicu. Poništite svaki potvrdni okvir kako biste uklonili sve veze na ovu stranicu.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ikona poveznice stranice',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Unesite naziv ikone iz zbirke <a href="%s" target="_blank">Font Awesome</a>. Ostavite polje prazno za odgovarajuću prilagođenu sliku ili zadanu ikonu proširenja Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Nema odgovarajuće ikone u učitanoj tablici stilova Font Awesome.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Koristite prilagođenu sliku',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Započnite naziv slikovne datoteke s <samp>pages_</samp>, a zatim dodajte vrijednost iz polja <strong>Usmjerna putanja stranice</strong>. Upotrijebite nastavak <samp>.svg</samp>, <samp>.png</samp> ili <samp>.gif</samp>. Primjerice, ako je putanja <samp>%1$s</samp>, nazovite SVG datoteku <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Prenesite sliku u mapu <samp>images/pages/all/</samp> u svojoj instalaciji phpBB-a kako bi se koristila u svim stilovima. Za drugu sliku u određenom stilu prenesite je u <samp>images/pages/&lt;style&gt;/</samp> i zamijenite <samp>&lt;style&gt;</samp> nazivom mape tog stila.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Nakon dodavanja, preimenovanja, premještanja ili uklanjanja slikovne datoteke otvorite <strong>%2$s</strong> i odaberite <strong>%1$s</strong> kako bi promjene bile vidljive.',
	'ACP_PAGES_VISIBILITY'	=> 'Vidljivost stranice',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Objavljene stranice dostupne su odabranoj publici. Samo administratori mogu vidjeti privatne stranice.',
	'ACP_PAGES_AUDIENCE'	=> 'Pristup stranici',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Odaberite tko može pristupiti stranici kada se objavi.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Svi',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Samo registrirani korisnici',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Naslov preglednika',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Odaberite format naslova prikazan u karticama preglednika.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Naslov stranice - Naziv web-mjesta',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Naziv web-mjesta - Naslov stranice',
	'PARSE_HTML'						=> 'Parsirajte HTML',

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
