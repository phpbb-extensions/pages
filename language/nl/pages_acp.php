<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* [Dutch] translated by Dutch Translators (https://github.com/dutch-translators)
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
	'ACP_PAGES_MANAGE'					=> 'Beheer Pagina‘s',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Via deze pagina kan je eigen statische pagina‘s toevoegen, wijzigen en verwijderen.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Pagina aanmaken',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Door het formulier hieronder te gebruiken, kan je een eigen statische pagina aanmaken voor je forum.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Pagina wijzigen',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Door het formulier hieronder te gebruiken, kan je een bestaande eigen statische pagina wijzigen.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Titel',
	'ACP_PAGES_DESCRIPTION'				=> 'Beschrijving',
	'ACP_PAGES_ROUTE'					=> 'Route',
	'ACP_PAGES_TEMPLATE'				=> 'Template',
	'ACP_PAGES_ORDER'					=> 'Volgorde',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'Bekijk pagina',
	'ACP_PAGES_VIEW_SAVED'	=> 'Bekijk opgeslagen pagina (opent in een nieuw tabblad)',
	'ACP_PAGES_STATUS'					=> 'Status',
	'ACP_PAGES_ALL_STATUSES'			=> 'Alle statussen',
	'ACP_PAGES_FILTER'					=> 'Filteren',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Geen pagina’s komen overeen met deze filters',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'De zoektekst is te lang. Kort de tekst in en probeer het opnieuw.',
	'ACP_PAGES_PUBLISHED'				=> 'Gepubliceerd',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Gepubliceerd (alleen leden)',
	'ACP_PAGES_PRIVATE'					=> 'Privé',
	'ACP_PAGES_EMPTY'					=> 'Geen pagina‘s gevonden',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Paginalinks opnieuw rangschikken',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Kies een linklocatie en verplaats de pagina\'s naar de gewenste volgorde. Wijzigingen zijn van toepassing op deze locatie wanneer u opslaat.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Wijs ten minste twee pagina\'s toe aan dezelfde linklocatie om de volgorde ervan in te stellen.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'U heeft niet-opgeslagen wijzigingen.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Linkvolgorde opslaan',
	'ACP_PAGES_ORDER_SAVED'	=> 'De volgorde van de paginalinks is opgeslagen.',
	'ACP_PAGES_ORDER_STALE'	=> 'Paginalinks of hun volgorde zijn gewijzigd. Bekijk de huidige lijst en probeer het opnieuw.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Cache voor pictogrammen van paginalinks',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Leeg de pictogramcache nadat je aangepaste afbeeldingsbestanden voor paginalinks hebt toegevoegd, hernoemd, verplaatst of verwijderd.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Pictogramcache legen',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Weet je zeker dat je deze pagina wilt verwijderen?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Pagina succesvol verwijderd.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Pagina kan niet verwijderd worden.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Pagina succesvol toegevoegd.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Pagina succesvol bijgewerkt.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Pagina kan niet bewerkt worden.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Vereist veld mist',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'De invoer is niet uniek.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'De invoer bevat illegale tekens.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Pagina-instellingen',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Toegang tot de pagina',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Uiterlijk van de pagina',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Links naar de pagina',
	'ACP_PAGES_FORM_TITLE'				=> 'Paginatitel',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (verplicht)',
	'ACP_PAGES_FORM_DESC'				=> 'Paginabeschrijving',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Wordt getoond in de paginalijst in het ACP.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Toon de beschrijving wanneer de aanwijzer boven de link staat',
	'ACP_PAGES_FORM_ROUTE'				=> 'Pagina-URL route',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Het laatste deel van de pagina-URL, bijvoorbeeld <samp>%1$s<strong>%2$s</strong></samp>. Gebruik alleen letters, cijfers, koppeltekens en underscores.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'jouw-route',
	'ACP_PAGES_FORM_CONTENT'			=> 'Pagina-inhoud',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Voorbeeld van de inhoud',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Dit voorbeeld laat zien hoe de inhoud van je concept is opgemaakt. Om veiligheidsredenen worden externe afbeeldingen en media vervangen door tijdelijke aanduidingen en zijn interactieve functies uitgeschakeld. De gepubliceerde pagina kan er anders uitzien, afhankelijk van de template en de stijl van de bezoeker.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Ingesloten media',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Voorbeeld wordt gemaakt…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Het voorbeeld kon niet worden weergegeven.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Het concept is te groot om een voorbeeld weer te geven. De limiet voor het voorbeeld is %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Voorbeeld opnieuw proberen',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Inhoud kan aangemaakt worden met Markdown, normale phpBB-BBCodes, smilies en magische URL’s, of je kan de HTML-modus inschakelen. In HTML-modus werken Markdown, BBCodes, smilies en magische URL’s niet, maar je kan elke geldige HTML-syntaxis gebruiken. Let op dat deze inhoud aan een bestaande HTML-template wordt toegevoegd; voeg daarom geen DOCTYPE-, HTML-, BODY- of HEAD-tags toe. Alle andere HTML-opmaaktags, inclusief IFRAME, SCRIPT, STYLE, EMBED, VIDEO, enz. kunnen wel gebruikt worden.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Markdown verwerken',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smileys',
	'ACP_PAGES_STATUS_LINKS'	=> 'Automatische koppelingen',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Pagina-template',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Een aangepaste paginasjabloon gebruiken',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Eigen pagina-templates genaamd <samp>pages_*.html</samp> kunnen toegevoegd worden aan phpBB’s <samp>styles/*/template</samp> folders.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Hierboven staan de geïnstalleerde stijlen die het gekozen template ondersteunen. Als de stijl van een bezoeker het gekozen template niet ondersteunt, krijgt de bezoeker het standaardtemplate te zien als dat beschikbaar is.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Bestand ontbreekt',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Alle geïnstalleerde stijlen',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'In geen enkele geïnstalleerde stijl beschikbaar',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Geen enkele geïnstalleerde stijl ondersteunt het opgeslagen template. Bezoekers zien het standaardtemplate als hun stijl het ondersteunt. Je keuze blijft opgeslagen totdat je een ander template kiest.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Kies een pagina-template dat door een geïnstalleerde stijl wordt ondersteund.',
	'ACP_PAGES_FORM_LINKS'				=> 'Paginalink-locaties',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Kies waar links naar deze pagina verschijnen. Schakel alle selectievakjes uit om alle links naar deze pagina te verwijderen.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Pictogram voor paginalink',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Voer de naam van een <a href="%s" target="_blank">Font Awesome</a>-pictogram in. Laat het veld leeg voor een passende aangepaste afbeelding of het standaardpictogram van Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Geen overeenkomend pictogram in het geladen Font Awesome-stijlblad.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Een aangepaste afbeelding gebruiken',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Begin de bestandsnaam van de afbeelding met <samp>pages_</samp> en voeg daarna de waarde uit het veld <strong>Pagina-URL route</strong> toe. Gebruik de extensie <samp>.svg</samp>, <samp>.png</samp> of <samp>.gif</samp>. Is de route bijvoorbeeld <samp>%1$s</samp>, noem het SVG-bestand dan <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Upload de afbeelding naar <samp>images/pages/all/</samp> in je phpBB-installatie om die in alle stijlen te gebruiken. Wil je voor een bepaalde stijl een andere afbeelding gebruiken, upload die dan naar <samp>images/pages/&lt;style&gt;/</samp> en vervang <samp>&lt;style&gt;</samp> door de naam van de map van die stijl.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Ga na het toevoegen, hernoemen, verplaatsen of verwijderen van een afbeeldingsbestand naar <strong>%2$s</strong> en kies <strong>%1$s</strong> om je wijzigingen te zien.',
	'ACP_PAGES_VISIBILITY'	=> 'Zichtbaarheid van de pagina',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Gepubliceerde pagina\'s zijn beschikbaar voor de geselecteerde doelgroep. Alleen beheerders kunnen privépagina\'s bekijken.',
	'ACP_PAGES_AUDIENCE'	=> 'Toegang tot de pagina',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Kies wie toegang heeft tot de pagina wanneer deze wordt gepubliceerd.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Iedereen',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Alleen geregistreerde gebruikers',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Browsertitel',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Kies het titelformaat dat wordt weergegeven in browsertabbladen.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Paginatitel - Sitenaam',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Sitenaam - Paginatitel',
	'PARSE_HTML'						=> 'Verwerk HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigatiebalk – vóór de FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigatiebalk – na de FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigatiebalk – vóór de broodkruimels',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigatiebalk – na de broodkruimels',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Voettekst – vóór de tijdzone',
	'FOOTER_TIMEZONE_AFTER'				=> 'Voettekst – na de tijdzone',
	'FOOTER_TEAMS_BEFORE'				=> 'Voettekst – vóór de teamlink',
	'FOOTER_TEAMS_AFTER'				=> 'Voettekst – na de teamlink',
	'QUICK_LINK_MENU_BEFORE'			=> 'Snelle links – bovenaan het menu',
	'QUICK_LINK_MENU_AFTER'				=> 'Snelle links – onderaan het menu',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Navigatiebalk',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Voettekst',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Snelle links',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Andere locaties',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Vóór de FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Na de FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Vóór de broodkruimels',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Na de broodkruimels',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Vóór de tijdzone',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Na de tijdzone',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Vóór de teamlink',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Na de teamlink',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Bovenaan het menu',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Onderaan het menu',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Vóór de copyrightvermelding',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Na de copyrightvermelding',
));
