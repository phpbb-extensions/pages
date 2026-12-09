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
	'ACP_PAGES_STATUS'					=> 'Status',
	'ACP_PAGES_PUBLISHED'				=> 'Objavljeno (svi)',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Objavljeno (samo korisnici/e)',
	'ACP_PAGES_PRIVATE'					=> 'Privatno',
	'ACP_PAGES_EMPTY'					=> 'Nije pronađena niti jedna stranica.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Predmemorija ikona poveznica na stranice',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Ispraznite predmemoriju ikona nakon dodavanja, preimenovanja, premještanja ili uklanjanja prilagođenih slikovnih datoteka za poveznice na stranice.',
	'ACP_PAGES_ICON_CACHE_PURGE'			=> 'Ispraznite predmemoriju ikona',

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
	'ACP_PAGES_OPTIONS'					=> 'Opcije stranice',
	'ACP_PAGES_FORM_TITLE'				=> 'Naslov stranice',
	'ACP_PAGES_FORM_TITLE_EXPLAIN'		=> 'Polje je obvezno.',
	'ACP_PAGES_FORM_DESC'				=> 'Opis stranice',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Bit će prikazan samo na popisu stranica u AF.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Prikaži kao naslov poveznice',
	'ACP_PAGES_FORM_ROUTE'				=> 'Usmjerna putanja stranice',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> '<strong>Route</strong> je unikatni identifikator koji se koristi na kraju URLa stranice (a) za definiranje linka (do) stranice, npr. <samp>http://www.phpBB/<strong>route</strong></samp>.<br />Dopuštena su samo slova, brojevi, minusnice i podvlaknice.<br />Polje je obvezno.',
	'ACP_PAGES_FORM_CONTENT'			=> 'Sadržaj stranice',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Sadržaj može biti dodan korištenjem Markdowna, uobičajenih phpBB BBKodova, smajlića i “magičnih” linkova odnosno omogućavanjem HTML moda.<br />U HTML modu, Markdown, BBKodovi, smajlići i “magični” linkovi neće raditi, ali ste slobodan/na koristiti bilo koju ispravnu HTML sintaksu.<br />Sadržaj će biti dodan postojećem HTML predlošku, stoga, nemojte uključivati DOCTYPE, HTML, BODY i(li) HEAD tagove (dok) HTML tagove za uređivanje, uključujuć’ IFRAME, SCRIPT, STYLE, EMBED, VIDEO itd., možete koristiti.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Obradite Markdown',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Predložak stranice',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Predlošci prilagođenih stranica nazvani <samp>pages_*.html</samp> mogu biti dodani u <samp>styles/*/template</samp> mape phpBBa.',
	'ACP_PAGES_FORM_TEMPLATE_SELECT'	=> 'Izaberite predložak',
	'ACP_PAGES_FORM_ORDER'				=> 'Poredak stranica',
	'ACP_PAGES_FORM_ORDER_EXPLAIN'		=> 'Stranice će biti poredane u skladu s ovim poljem, što pomaže kod organizacije redoslijeda prikaza linkova stranica.<br />“Niži” brojevi imaju prednost pred “višim” brojevima.',
	'ACP_PAGES_FORM_LINKS'				=> 'Lokacije linkova stranice',
	'ACP_PAGES_FORM_LINKS_EXPLAIN'		=> 'Izaberite jednu odnosno odaberite više lokacija na kojima će link na stranicu biti prikazan.<br />Za o(do)značavanje više od jedne stavke, koristite CTRL+KLIK (CMD+KLIK na Macu).',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ikona poveznice stranice',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Unesite naziv ikone iz zbirke <a href="%s" target="_blank">Font Awesome</a> za poveznice na ovu stranicu. Ostavite polje prazno za korištenje odgovarajuće prilagođene slike ako postoji ili ugrađene ikone proširenja Pages.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Koristite prilagođenu sliku',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Ostavite polje Font Awesome prazno. Naziv datoteke započnite s <samp>pages_</samp>, zatim dodajte URL putanju stranice i podržani nastavak (<samp>.svg</samp>, <samp>.png</samp> ili <samp>.gif</samp>). Primjerice, za putanju <samp>about</samp> upotrijebite <samp>pages_about.svg</samp>.',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Datoteku smjestite u <samp>images/pages/all/</samp> u instalaciji phpBB-a kako bi se koristila u svim stilovima. Za drugu sliku u određenom stilu koristite <samp>images/pages/&lt;style&gt;/</samp>, pri čemu <samp>&lt;style&gt;</samp> zamijenite nazivom mape tog stila.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Nakon dodavanja, preimenovanja, premještanja ili uklanjanja datoteke ikone odaberite <strong>%1$s</strong> u odjeljku <strong>%2$s</strong>.',
	'ACP_PAGES_FORM_DISPLAY'			=> 'Prikažite stranicu',
	'ACP_PAGES_FORM_DISPLAY_EXPLAIN'	=> 'Ukoliko je onemogućeno, stranica će biti nedostupna [svima osim administratori(ca)ma koji/e će joj (i dalje) moći pristupati i uređivati ju].',
	'ACP_PAGES_FORM_GUESTS'				=> 'Prikažite stranicu gostima',
	'ACP_PAGES_FORM_GUESTS_EXPLAIN'		=> 'Ukoliko je onemogućeno, stranica će biti vidljiva samo registriranim korisnicima/ama.',
	'ACP_PAGES_FORM_VIEW_PAGE'			=> 'Link stranice',
	'ACP_PAGES_TITLE_SWITCH'			=> 'Prvo prikaži naslov stranice',
	'ACP_PAGES_TITLE_SWITCH_EXPLAIN'	=> 'Preglednici prema zadanim postavkama prikazuju naslov ove stranice nakon naziva web-mjesta <samp style="white-space: nowrap">„Naziv web-mjesta - Naslov stranice“</samp>. Omogućivanjem ove opcije naslov stranice prikazat će se prije naziva web-mjesta <samp style="white-space: nowrap">„Naslov stranice - Naziv web-mjesta“</samp>.',
	'PARSE_HTML'						=> 'Parsirajte HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigacija ispred Linkova',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigacija iza Linkova',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigacija ispred Breadcrumbsa',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigacija iza Breadcrumbsa',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Podnožje ispred Vremenske zone',
	'FOOTER_TIMEZONE_AFTER'				=> 'Podnožje iza Vremenske zone',
	'FOOTER_TEAMS_BEFORE'				=> 'Podnožje ispred Tim linka',
	'FOOTER_TEAMS_AFTER'				=> 'Podnožje iza Tim linka',
	'QUICK_LINK_MENU_BEFORE'			=> 'Link(o)Bir na Vrhu',
	'QUICK_LINK_MENU_AFTER'				=> 'Link(o)Bir na Dnu',
));
