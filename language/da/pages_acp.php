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
	'ACP_PAGES_MANAGE'					=> 'Håndter sider',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Fra denne side kan du tilføje, redigere og slette tilpassede statiske sider.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Opret side',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Med formularen nedenfor kan du oprette en ny tilpasset statisk side til dit board.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Rediger side',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Med formularen nedenfor kan du opdatere en eksisterende tilpasset statisk side til dit board.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Titel',
	'ACP_PAGES_DESCRIPTION'				=> 'Beskrivelse',
	'ACP_PAGES_ROUTE'					=> 'Rute',
	'ACP_PAGES_TEMPLATE'				=> 'Skabelon',
	'ACP_PAGES_ORDER'					=> 'Rækkefølge',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'Vis side',
	'ACP_PAGES_VIEW_SAVED'	=> 'Se gemt side (åbner i en ny fane)',
	'ACP_PAGES_STATUS'					=> 'Status',
	'ACP_PAGES_ALL_STATUSES'			=> 'Alle statusser',
	'ACP_PAGES_FILTER'					=> 'Filtrér',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Ingen sider matcher disse filtre',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Søgeteksten er for lang. Gør den kortere, og prøv igen.',
	'ACP_PAGES_PUBLISHED'				=> 'Udgivet',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Udgivet (kun medlemmer)',
	'ACP_PAGES_PRIVATE'					=> 'Privat',
	'ACP_PAGES_EMPTY'					=> 'Ingen sider fundet',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Omarranger sidelinks',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Vælg en linkplacering, og flyt dens sider i den ønskede rækkefølge. Ændringer gælder for denne placering, når du gemmer.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Tildel mindst to sider til den samme linkplacering for at angive deres rækkefølge.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Du har ikke-gemte ændringer.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Gem rækkefølgen',
	'ACP_PAGES_ORDER_SAVED'	=> 'Rækkefølgen af sidelinkene er blevet gemt.',
	'ACP_PAGES_ORDER_STALE'	=> 'Sidelinks eller deres rækkefølge ændret. Gennemgå den aktuelle liste, og prøv igen.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Cache for sidelinkikoner',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Tøm ikoncachen, når du har tilføjet, omdøbt, flyttet eller fjernet brugerdefinerede billedfiler til sidelinks.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Tøm ikoncachen',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Er du sikker på, at du vil slette siden?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Side slettet.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Side kunne ikke slettes.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Side tilføjet.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Side opdateret.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Side kunne ikke redigeres.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Obligatorisk felt mangler',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'Inputtet var ikke unikt.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'Inputtet indeholder tegn som ikke er tilladte.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Indstillinger for side',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Adgang til siden',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Sidens udseende',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Links til siden',
	'ACP_PAGES_FORM_TITLE'				=> 'Sidens titel',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (obligatorisk)',
	'ACP_PAGES_FORM_DESC'				=> 'Sidens beskrivelse',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Vises i listen over sider i ACP.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Vis beskrivelsen, når markøren holdes over linket',
	'ACP_PAGES_FORM_ROUTE'				=> 'Sidens URL-rute',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Den sidste del af sidens URL, f.eks. <samp>%1$s<strong>%2$s</strong></samp>. Brug kun bogstaver, tal, bindestreger og understregninger.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'din-rute',
	'ACP_PAGES_FORM_CONTENT'			=> 'Sidens indhold',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Forhåndsvisning af indhold',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Denne forhåndsvisning viser, hvordan indholdet i din kladde er formateret. Af sikkerhedshensyn erstattes eksterne billeder og medier med pladsholdere, og interaktive funktioner er deaktiveret. Den udgivne side kan se anderledes ud afhængigt af skabelonen og den besøgendes stil.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Indlejret medie',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Genererer forhåndsvisning…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Forhåndsvisningen kunne ikke vises.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Kladden er for stor til at blive vist i en forhåndsvisning. Grænsen for forhåndsvisning er %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Prøv forhåndsvisning igen',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Indhold kan oprettes med Markdown, normale phpBB-BBkoder, smileys og magiske url’er, eller du kan aktivere HTML-tilstand. I HTML-tilstand virker Markdown, BBkoder, smileys og magiske url’er ikke, men du kan frit bruge gyldig HTML-syntaks. Bemærk venligst at indholdet tilføjes til en eksisterende HTML-skabelon, så du skal ikke inkludere DOCTYPE-, HTML-, BODY- eller HEAD-tags. Alle andre HTML-formateringstags, inklusive IFRAME, SCRIPT, STYLE, EMBED, VIDEO, osv. kan dog stadig bruges.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Fortolk Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smilies',
	'ACP_PAGES_STATUS_LINKS'	=> 'Automatiske links',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Sidens skabelon',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Brug en brugerdefineret sideskabelon',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Tilpassede sideskabeloner ved navn <samp>pages_*.html</samp> kan tilføjes til phpBB’s <samp>styles/*/template</samp>-mapper.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Ovenfor vises de installerede stile, der understøtter den valgte skabelon. Besøgende, hvis stil ikke kan indlæse den, ser standardskabelonen, hvis deres stil understøtter den.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Fil mangler',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Alle installerede stile',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Ikke tilgængelig med nogen installeret stil',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Ingen af de installerede stile understøtter den gemte skabelon. Besøgende ser standardskabelonen, hvis deres stil understøtter den. Dit valg bevares, medmindre du vælger en anden skabelon.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Vælg en sideskabelon, der understøttes af en installeret stil.',
	'ACP_PAGES_FORM_LINKS'				=> 'Placeringer af sidens link',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Vælg, hvor links til denne side skal vises. Ryd hvert afkrydsningsfelt for at fjerne alle links til denne side.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ikon til sidens link',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Indtast navnet på et <a href="%s" target="_blank">Font Awesome</a>-ikon. Lad feltet stå tomt for at bruge et matchende brugerdefineret billede eller standardikonet for Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Intet matchende ikon i det indlæste Font Awesome-stilark.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Brug et brugerdefineret billede',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Start billedets filnavn med <samp>pages_</samp>, og tilføj værdien fra feltet <strong>Sidens URL-rute</strong>. Brug filendelsen <samp>.svg</samp>, <samp>.png</samp> eller <samp>.gif</samp>. Hvis ruten for eksempel er <samp>%1$s</samp>, skal en SVG-fil hedde <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Upload billedet til <samp>images/pages/all/</samp> i din phpBB-installation for at bruge det med alle typografier. Hvis du vil bruge et andet billede til en bestemt typografi, skal du uploade det til <samp>images/pages/&lt;style&gt;/</samp> og erstatte <samp>&lt;style&gt;</samp> med navnet på typografiens mappe.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Når du har tilføjet, omdøbt, flyttet eller fjernet en billedfil, skal du gå til <strong>%2$s</strong> og vælge <strong>%1$s</strong> for at se dine ændringer.',
	'ACP_PAGES_VISIBILITY'	=> 'Sidesynlighed',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Udgivne sider er tilgængelige for den valgte målgruppe. Kun administratorer kan se private sider.',
	'ACP_PAGES_AUDIENCE'	=> 'Adgang til siden',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Vælg, hvem der kan få adgang til siden, når den udgives.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Alle',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Kun registrerede brugere',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Browsertitel',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Vælg titelformatet vist i browserfaner.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Sidetitel - Webstedets navn',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Webstedets navn - Sidetitel',
	'PARSE_HTML'						=> 'Analyser HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigationslinje – før OSS',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigationslinje – efter OSS',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigationslinje – før brødkrummerne',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigationslinje – efter brødkrummerne',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Sidefod – før tidszonen',
	'FOOTER_TIMEZONE_AFTER'				=> 'Sidefod – efter tidszonen',
	'FOOTER_TEAMS_BEFORE'				=> 'Sidefod – før linket til holdet',
	'FOOTER_TEAMS_AFTER'				=> 'Sidefod – efter linket til holdet',
	'QUICK_LINK_MENU_BEFORE'			=> 'Hurtige links – øverst i menuen',
	'QUICK_LINK_MENU_AFTER'				=> 'Hurtige links – nederst i menuen',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Navigationslinje',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Sidefod',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Hurtige links',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Andre placeringer',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Før OSS',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Efter OSS',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Før brødkrummerne',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Efter brødkrummerne',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Før tidszonen',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Efter tidszonen',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Før linket til holdet',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Efter linket til holdet',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Øverst i menuen',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Nederst i menuen',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Før ophavsretsangivelsen',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Efter ophavsretsangivelsen',
));
