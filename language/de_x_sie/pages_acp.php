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
	'ACP_PAGES_MANAGE'					=> 'Seiten verwalten',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Von dieser Seite aus können Sie selbstdefiniert statische Seiten hinzufügen, verwalten und löschen.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Erstelle Seite',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Mit dem Formular unten können Sie neue selbstdefinierte statische Seiten für Ihr Forum anlegen.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Bearbeite Seite',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Mit dem Formular unten können Sie eine bestehende selbstdefinierte statische Seite aktualisieren.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Titel',
	'ACP_PAGES_DESCRIPTION'				=> 'Beschreibung',
	'ACP_PAGES_ROUTE'					=> 'Route',
	'ACP_PAGES_TEMPLATE'				=> 'Vorlage',
	'ACP_PAGES_ORDER'					=> 'Reihenfolge',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'Zeige Seite',
	'ACP_PAGES_VIEW_SAVED'	=> 'Gespeicherte Seite anzeigen (öffnet sich in einem neuen Tab)',
	'ACP_PAGES_STATUS'					=> 'Status',
	'ACP_PAGES_ALL_STATUSES'			=> 'Alle Status',
	'ACP_PAGES_FILTER'					=> 'Filtern',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Keine Seiten entsprechen diesen Filtern',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Der Suchtext ist zu lang. Kürzen Sie ihn und versuchen Sie es erneut.',
	'ACP_PAGES_PUBLISHED'				=> 'Veröffentlicht',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Veröffentlicht (nur Benutzer)',
	'ACP_PAGES_PRIVATE'					=> 'Privat',
	'ACP_PAGES_EMPTY'					=> 'Keine Seite gefunden',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Seitenlinks neu anordnen',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Wählen Sie eine Position für die Seitenlinks und bringen Sie die Seiten in die gewünschte Reihenfolge. Beim Speichern werden die Änderungen für diese Position übernommen.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Weisen Sie mindestens zwei Seiten derselben Linkposition zu, um ihre Reihenfolge festzulegen.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Sie haben nicht gespeicherte Änderungen.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Linkreihenfolge speichern',
	'ACP_PAGES_ORDER_SAVED'	=> 'Die Reihenfolge der Seitenlinks wurde gespeichert.',
	'ACP_PAGES_ORDER_STALE'	=> 'Seitenlinks oder deren Reihenfolge haben sich geändert. Überprüfen Sie die aktuelle Liste und versuchen Sie es erneut.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Cache für Symbole von Seitenlinks',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Leeren Sie den Symbolcache, nachdem Sie benutzerdefinierte Bilddateien für Seitenlinks hinzugefügt, umbenannt, verschoben oder entfernt haben.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Symbolcache leeren',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Sind Sie sicher, dass Sie diese Seite löschen wollen?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Seite erfolgreich gelöscht.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'Seite konnte nicht gelöscht werden.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Seite erfolgreich hinzugefügt.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Seite erfolgreich aktualisiert.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'Seite konnte nicht bearbeitet werden.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Erforderliche Eingabe fehlt',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'Die Eingabe war nicht einmalig.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'Die Eingabe enthielt illegale Zeichen.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Seiten Einstellungen',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Seitenzugriff',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Seitendarstellung',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Seitenlinks',
	'ACP_PAGES_FORM_TITLE'				=> 'Seitentitel',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (Pflichtfeld)',
	'ACP_PAGES_FORM_DESC'				=> 'Seiten Beschreibung',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Wird in der Seitenübersicht im ACP angezeigt.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Beschreibung beim Überfahren des Links anzeigen',
	'ACP_PAGES_FORM_ROUTE'				=> 'Seite URL route',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Der letzte Teil der Seiten-URL, z. B. <samp>%1$s<strong>%2$s</strong></samp>. Verwenden Sie nur Buchstaben, Ziffern, Bindestriche und Unterstriche.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'ihre-route',
	'ACP_PAGES_FORM_CONTENT'			=> 'Seiten Inhalt',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Inhaltsvorschau',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Diese Vorschau zeigt Ihnen, wie der Inhalt Ihres Entwurfs formatiert ist. Aus Sicherheitsgründen werden externe Bilder und Medien durch Platzhalter ersetzt und interaktive Funktionen deaktiviert. Die veröffentlichte Seite kann je nach Vorlage und Style des Besuchers anders aussehen.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Eingebettetes Medium',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Vorschau wird erstellt…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'Die Vorschau konnte nicht angezeigt werden.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Der Entwurf ist zu groß für die Vorschau. Die maximale Größe für die Vorschau beträgt %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Vorschau erneut versuchen',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Inhalt kann durch Markdown, BBCode, Smilies und magische URLs erstellt werden, oder Sie können den HTML-Modus nutzen. Im HTML-Modus funktionieren Markdown, BBCodes, Smilies und magische URLs nicht, aber es steht Ihnen frei, beliebige valide HTML-Syntax zu verwenden. Bitte beachten Sie, dass dieser Inhalt zu bestehendem HTML hinzugefügt wird und Sie deshalb auf DOCTYPE-, HTML-, BODY- und HEAD-Tags verzichten müssen. Alle anderen HTML-Formatierungs-Tags inkl. IFRAME, SCRIPT, STYLE, EMBED, VIDEO etc. können jedoch verwendet werden.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Markdown verarbeiten',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smileys',
	'ACP_PAGES_STATUS_LINKS'	=> 'Automatische Links',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Seiten Vorlage',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Eine benutzerdefinierte Seitenvorlage verwenden',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Selbsterstellte Seiten-Vorlagen mit dem Namensschema <samp>pages_*.html</samp> können in phpBBs Verzeichnisstruktur unter <samp>styles/*/template</samp> abgelegt werden.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Oben stehen die installierten Styles, die die gewählte Vorlage unterstützen. Besucher sehen die Standardvorlage, wenn ihr Style die gewählte Vorlage nicht unterstützt und die Standardvorlage verfügbar ist.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Datei fehlt',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Alle installierten Styles',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'In keinem installierten Style verfügbar',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Kein installierter Style unterstützt die gespeicherte Vorlage. Besucher sehen die Standardvorlage, sofern ihr Style sie unterstützt. Ihre Auswahl bleibt gespeichert, bis Sie eine andere Vorlage wählen.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Wählen Sie eine Seitenvorlage, die ein installierter Style unterstützt.',
	'ACP_PAGES_FORM_LINKS'				=> 'Seiten Link Orte',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Wählen Sie aus, wo Links zu dieser Seite angezeigt werden. Deaktivieren Sie alle Kontrollkästchen, um alle Links zu dieser Seite zu entfernen.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Symbol für Seitenlink',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Geben Sie den Namen eines <a href="%s" target="_blank">Font Awesome</a>-Symbols ein. Lassen Sie das Feld leer, um ein passendes eigenes Bild oder das Standard-Symbol von Pages zu verwenden.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Kein passendes Symbol im geladenen Font Awesome-Stylesheet.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Benutzerdefiniertes Bild verwenden',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Beginnen Sie den Dateinamen des Bildes mit <samp>pages_</samp> und fügen Sie den Wert aus dem Feld <strong>Seite URL route</strong> an. Verwenden Sie die Dateiendung <samp>.svg</samp>, <samp>.png</samp> oder <samp>.gif</samp>. Lautet die Route zum Beispiel <samp>%1$s</samp>, nennen Sie die SVG-Datei <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Laden Sie das Bild in Ihrer phpBB-Installation in das Verzeichnis <samp>images/pages/all/</samp> hoch, um es in allen Styles zu verwenden. Wenn Sie für einen bestimmten Style ein anderes Bild verwenden möchten, laden Sie es nach <samp>images/pages/&lt;style&gt;/</samp> hoch und ersetzen Sie <samp>&lt;style&gt;</samp> durch den Verzeichnisnamen dieses Styles.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Wenn Sie eine Bilddatei hinzugefügt, umbenannt, verschoben oder entfernt haben, öffnen Sie <strong>%2$s</strong> und wählen Sie <strong>%1$s</strong>, damit die Änderungen sichtbar werden.',
	'ACP_PAGES_VISIBILITY'	=> 'Sichtbarkeit der Seite',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Veröffentlichte Seiten stehen der ausgewählten Zielgruppe zur Verfügung. Nur Administratoren können private Seiten anzeigen.',
	'ACP_PAGES_AUDIENCE'	=> 'Zugriff auf die Seite',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Wählen Sie aus, wer auf die Seite zugreifen kann, wenn sie veröffentlicht wird.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Alle',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Nur registrierte Benutzer',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Browsertitel',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Wählen Sie das Titelformat, das in den Browser-Registerkarten angezeigt wird.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Seitentitel - Name der Website',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Name der Website - Seitentitel',
	'PARSE_HTML'						=> 'HTML verarbeiten',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Navigationsleiste – vor FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Navigationsleiste – nach FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Navigationsleiste – vor der Brotkrümelnavigation',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Navigationsleiste – nach der Brotkrümelnavigation',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Fußzeile – vor der Zeitzone',
	'FOOTER_TIMEZONE_AFTER'				=> 'Fußzeile – nach der Zeitzone',
	'FOOTER_TEAMS_BEFORE'				=> 'Fußzeile – vor dem Team-Link',
	'FOOTER_TEAMS_AFTER'				=> 'Fußzeile – nach dem Team-Link',
	'QUICK_LINK_MENU_BEFORE'			=> 'Schnellzugriff – oben im Menü',
	'QUICK_LINK_MENU_AFTER'				=> 'Schnellzugriff – unten im Menü',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Navigationsleiste',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Fußzeile',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Schnellzugriff',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Weitere Positionen',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Vor FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Nach FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Vor der Brotkrümelnavigation',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Nach der Brotkrümelnavigation',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Vor der Zeitzone',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Nach der Zeitzone',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Vor dem Team-Link',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Nach dem Team-Link',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Oben im Menü',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Unten im Menü',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Vor dem Urheberrechtshinweis',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Nach dem Urheberrechtshinweis',
));
