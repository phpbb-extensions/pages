<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* @translated into Swedish by Holger (http://www.maskinisten.net)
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
	'ACP_PAGES_MANAGE'					=> 'Hantera sidor',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Här kan du skapa, uppdatera och radera egna statiska sidor.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Skapa sida',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Använd formuläret nedan till att skapa en egen statisk sida till ditt forum.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Ändra sida',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Använd formuläret nedan till att uppdatera en existerande egen statisk sida till ditt forum.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Rubrik',
	'ACP_PAGES_DESCRIPTION'				=> 'Beskrivning',
	'ACP_PAGES_ROUTE'					=> 'Nod',
	'ACP_PAGES_TEMPLATE'				=> 'Mall',
	'ACP_PAGES_ORDER'					=> 'Ordningsföljd',
	'ACP_PAGES_LINK'					=> 'Länk',
	'ACP_PAGES_VIEW'					=> 'Visa sida',
	'ACP_PAGES_VIEW_SAVED'	=> 'Visa sparad sida (öppnas i en ny flik)',
	'ACP_PAGES_STATUS'					=> 'Status',
	'ACP_PAGES_ALL_STATUSES'			=> 'Alla statusar',
	'ACP_PAGES_FILTER'					=> 'Filtrera',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Inga sidor matchar dessa filter',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Söktexten är för lång. Korta ned den och försök igen.',
	'ACP_PAGES_PUBLISHED'				=> 'Publicerad',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Publicerad (endast för medlemmar)',
	'ACP_PAGES_PRIVATE'					=> 'Privat',
	'ACP_PAGES_EMPTY'					=> 'Ingen sida',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Ordna om sidlänkar',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Välj en länkplats och flytta dess sidor till önskad ordning. Ändringar gäller för den här platsen när du sparar.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Tilldela minst två sidor till samma länkplats för att ställa in deras ordning.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Du har osparade ändringar.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Spara länkordningen',
	'ACP_PAGES_ORDER_SAVED'	=> 'Ordningen på sidlänkarna har sparats.',
	'ACP_PAGES_ORDER_STALE'	=> 'Sidlänkar eller deras ordning har ändrats. Granska den aktuella listan och försök igen.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Cache för sidlänkarnas ikoner',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Töm ikoncachen när du har lagt till, bytt namn på, flyttat eller tagit bort anpassade bildfiler för sidlänkar.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Töm ikoncachen',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Är du säker på att du vill radera denna sida?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Sidan har raderats.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Sidan kunde ej raderas.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Sidan har skapats.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Sidan har uppdaterats.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Sidan kunde inte redigeras.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Erforderligt fält saknas',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'Inmatningen var ej unik.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'Inmatningen innehöll otillåtna tecken.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Sidinställningar',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Åtkomst till sidan',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Sidans utseende',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Länkar till sidan',
	'ACP_PAGES_FORM_TITLE'				=> 'Sidans rubrik',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (obligatoriskt)',
	'ACP_PAGES_FORM_DESC'				=> 'Sidans beskrivning',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Visas i sidlistan i ACP.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Visa beskrivningen när pekaren hålls över länken',
	'ACP_PAGES_FORM_ROUTE'				=> 'Sidans URL-nod',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Den sista delen av sidans URL, till exempel <samp>%1$s<strong>%2$s</strong></samp>. Använd bara bokstäver, siffror, bindestreck och understreck.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'din-sokvag',
	'ACP_PAGES_FORM_CONTENT'			=> 'Sidans innehåll',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Förhandsgranskning av innehåll',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Den här förhandsgranskningen visar hur innehållet i ditt utkast är formaterat. Av säkerhetsskäl ersätts externa bilder och medier med platshållare och interaktiva funktioner är inaktiverade. Den publicerade sidan kan se annorlunda ut beroende på mallen och besökarens stil.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Inbäddat medium',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Skapar förhandsgranskning…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Förhandsgranskningen kunde inte visas.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Utkastet är för stort för att förhandsgranskas. Storleksgränsen för förhandsgranskning är %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Försök förhandsgranska igen',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Innehållet kan skapas med Markdown, normala phpBB-BBCode, smilies och magiska länkar eller så kan du aktivera HTML-läget. I HTML-läget kommer Markdown, BBCode, smilies och magiska länkar inte att fungera, men du kan använda valfri giltig HTML-kod. Observera att detta innehåll kommer att läggas till en existerande HTML-mall, så du bör inte lägga till taggarna DOCTYPE, HTML, BODY eller HEAD. Alla andra HTML-formaterande taggar inklusive IFRAME, SCRIPT, STYLE, EMBED, VIDEO, osv. får användas.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Tolka Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smilies',
	'ACP_PAGES_STATUS_LINKS'	=> 'Automatiska länkar',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Sidmall',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Använd en anpassad sidmall',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Egna sidmallar med benämningen <samp>pages_*.html</samp> kan läggas till i phpBBs katalog <samp>styles/*/template</samp>.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Installerade stilar som stöder den valda mallen visas ovan. Besökare vars stil inte kan ladda den ser standardmallen om deras stil stöder det.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Fil saknas',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Alla installerade stilar',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Inte tillgänglig med någon installerad stil',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Ingen installerad stil stöder den sparade mallen. Besökare ser standardmallen om deras stil stöder den. Ditt val sparas tills du väljer en annan mall.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Välj en sidmall som stöds av en installerad stil.',
	'ACP_PAGES_FORM_LINKS'				=> 'Sidlänkens placering',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Välj var länkar till den här sidan ska visas. Avmarkera alla kryssrutor för att ta bort alla länkar till den här sidan.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Ikon för sidlänk',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Ange namnet på en ikon från <a href="%s" target="_blank">Font Awesome</a>. Lämna fältet tomt för att använda en matchande anpassad bild eller standardikonen i Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Ingen matchande ikon i den laddade Font Awesome-formatmallen.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Använd en anpassad bild',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Börja bildens filnamn med <samp>pages_</samp> och lägg sedan till värdet från fältet <strong>Sidans URL-nod</strong>. Använd filändelsen <samp>.svg</samp>, <samp>.png</samp> eller <samp>.gif</samp>. Om noden till exempel är <samp>%1$s</samp> ska SVG-filen heta <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Ladda upp bilden till <samp>images/pages/all/</samp> i din phpBB-installation för att använda den i alla stilar. Om du vill använda en annan bild för en viss stil laddar du upp den till <samp>images/pages/&lt;style&gt;/</samp> och ersätter <samp>&lt;style&gt;</samp> med namnet på den stilens mapp.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'När du har lagt till, bytt namn på, flyttat eller tagit bort en bildfil går du till <strong>%2$s</strong> och väljer <strong>%1$s</strong> för att se ändringarna.',
	'ACP_PAGES_VISIBILITY'	=> 'Sidans synlighet',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Publicerade sidor är tillgängliga för den valda publiken. Endast administratörer kan visa privata sidor.',
	'ACP_PAGES_AUDIENCE'	=> 'Åtkomst till sidan',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Välj vem som kan komma åt sidan när den publiceras.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Alla',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Endast registrerade användare',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Webbläsarens titel',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Välj titelformatet som visas i webbläsarens flikar.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Sidtitel - Webbplatsens namn',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Webbplatsens namn - Sidtitel',
	'PARSE_HTML'						=> 'Tolka HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigeringsfält – före FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigeringsfält – efter FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigeringsfält – före brödsmulorna',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigeringsfält – efter brödsmulorna',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Fotrad – före tidszonen',
	'FOOTER_TIMEZONE_AFTER'				=> 'Fotrad – efter tidszonen',
	'FOOTER_TEAMS_BEFORE'				=> 'Fotrad – före teamlänken',
	'FOOTER_TEAMS_AFTER'				=> 'Fotrad – efter teamlänken',
	'QUICK_LINK_MENU_BEFORE'			=> 'Snabblänkar – överst i menyn',
	'QUICK_LINK_MENU_AFTER'				=> 'Snabblänkar – nederst i menyn',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Navigeringsfält',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Fotrad',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Snabblänkar',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Andra platser',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Före FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Efter FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Före brödsmulorna',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Efter brödsmulorna',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Före tidszonen',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Efter tidszonen',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Före teamlänken',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Efter teamlänken',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Överst i menyn',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Nederst i menyn',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Före upphovsrättsmeddelandet',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Efter upphovsrättsmeddelandet',
));
