<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* @Italian translation by systemcrack http://morfeuscommunity.biz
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
	'ACP_PAGES_MANAGE'					=> 'Gestisci Pagine',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Da questa pagina è possibile aggiungere, modificare ed eliminare le pagine statiche.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Crea pagina',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Utilizzando il modulo qui sotto è possibile creare una nuova pagina statica personalizzata per la vostra board.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Modifica pagina',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Utilizzando il modulo qui sotto è possibile aggiornare una pagina statica personalizzata esistente.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Titolo',
	'ACP_PAGES_DESCRIPTION'				=> 'Descrizzione',
	'ACP_PAGES_ROUTE'					=> 'Percorso',
	'ACP_PAGES_TEMPLATE'				=> 'Template/Modello',
	'ACP_PAGES_ORDER'					=> 'Ordine',
	'ACP_PAGES_LINK'					=> 'Link',
	'ACP_PAGES_VIEW'					=> 'Visualizza pagina',
	'ACP_PAGES_VIEW_SAVED'	=> 'Visualizza la pagina salvata (si apre in una nuova scheda)',
	'ACP_PAGES_STATUS'					=> 'Stato',
	'ACP_PAGES_PUBLISHED'				=> 'Pubblicato',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Pubblicato (solo membri)',
	'ACP_PAGES_PRIVATE'					=> 'Privato',
	'ACP_PAGES_EMPTY'					=> 'Nessuna pagina trovata',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Riordina i collegamenti alle pagine',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Scegli una posizione di collegamento e sposta le sue pagine nell\'ordine desiderato. Le modifiche si applicano a questa posizione quando salvi.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Assegna almeno due pagine alla stessa posizione del collegamento per impostarne l\'ordine.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Sono presenti modifiche non salvate.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Salva l’ordine dei link',
	'ACP_PAGES_ORDER_SAVED'	=> 'L\'ordine dei collegamenti alle pagine è stato salvato.',
	'ACP_PAGES_ORDER_STALE'	=> 'I collegamenti alle pagine o il loro ordine sono cambiati. Esamina l\'elenco corrente e riprova.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Cache delle icone dei link alle pagine',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Svuota la cache delle icone dopo aver aggiunto, rinominato, spostato o rimosso file immagine personalizzati per i link alle pagine.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Svuota la cache delle icone',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Sei sicuro di voler cancellare questa pagina?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Pagina cancellata con successo.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'La pagina non può essere cancellata.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Pagina aggiunta con successo.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Pagina aggiornata con successo.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'La pagina non può essere modificata.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Campo obbligatorio mancante',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'L´input non era unico.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'L´input contiene caratteri non validi.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Impostazioni Pagina',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Accesso alla pagina',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Aspetto della pagina',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Link alla pagina',
	'ACP_PAGES_FORM_TITLE'				=> 'Titolo Pagina',
	'ACP_PAGES_FORM_TITLE_EXPLAIN'		=> 'Questo è un campo obbligatorio.',
	'ACP_PAGES_FORM_DESC'				=> 'Descrizione Pagina',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Viene visualizzata solo nell´elenco delle pagine in PCA.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Visualizza come titolo del link',
	'ACP_PAGES_FORM_ROUTE'				=> 'URL percorso pagina',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'Il <strong>percorso</strong> è un identificativo univoco utilizzato alla fine dell´URL di una pagina per definire il link alla pagina, ad esempio, <samp>%1$s<strong>%2$s</strong></samp>. Sono ammessi solo lettere, numeri, trattini e underscore. Questo è un campo obbligatorio.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'il-tuo-percorso',
	'ACP_PAGES_FORM_CONTENT'			=> 'Contenuto della pagina',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Il contenuto può essere creato utilizzando Markdown, i normali BBCode di phpBB, le faccine e gli URL automatici, oppure è possibile attivare la modalità HTML. In modalità HTML, Markdown, BBCode, faccine e URL automatici non funzionano, ma si è liberi di utilizzare qualsiasi sintassi HTML valida. Si prega di notare che questo contenuto verrà aggiunto a un modello HTML esistente, quindi non si dovrebbero includere i tag DOCTYPE, HTML, BODY o HEAD. Tuttavia, tutti gli altri tag di formattazione HTML, inclusi IFRAME, SCRIPT, STYLE, EMBED, VIDEO, ecc. possono essere utilizzati.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Analizza Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Faccine',
	'ACP_PAGES_STATUS_LINKS'	=> 'Collegamenti automatici',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Template pagina',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Usa un template di pagina personalizzato',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Template pagina personalizzata denominato <samp>pages_*.html</samp> può essere aggiunto alla cartella phpBB’s <samp>styles/*/template</samp>.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Sotto il menu sono elencati gli stili installati compatibili con il template scelto. Se lo stile del visitatore non supporta il template scelto, viene usato quello predefinito, se disponibile.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'File mancante',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Tutti gli stili installati',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Incompatibile con tutti gli stili installati',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Nessuno stile installato supporta il template salvato. I visitatori vedono il template predefinito se il loro stile lo supporta. La scelta salvata resta valida finché non selezioni un altro template.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Scegli un template di pagina supportato da uno stile installato.',
	'ACP_PAGES_FORM_LINKS'				=> 'Posizione link alla pagina',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Scegli dove verranno visualizzati i collegamenti a questa pagina. Deseleziona tutte le caselle di controllo per rimuovere tutti i collegamenti a questa pagina.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Icona del link della pagina',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Inserisci il nome di un’icona di <a href="%s" target="_blank">Font Awesome</a> da usare nei link a questa pagina. Lascia vuoto il campo per usare l’immagine personalizzata corrispondente, se esiste, oppure l’icona inclusa nell’estensione Pagine.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Nessuna icona corrispondente nel foglio di stile Font Awesome caricato.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Usa un’immagine personalizzata',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Lascia vuoto il campo Font Awesome. Inizia il nome del file con <samp>pages_</samp>, seguito dal percorso URL della pagina e da un’estensione supportata (<samp>.svg</samp>, <samp>.png</samp> o <samp>.gif</samp>). Ad esempio, usa <samp>pages_%1$s.svg</samp> per il percorso <samp>%1$s</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'chi-siamo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Nella tua installazione di phpBB, metti il file in <samp>images/pages/all/</samp> per usarlo con tutti gli stili. Per usare un’immagine diversa con uno stile specifico, usa <samp>images/pages/&lt;style&gt;/</samp> sostituendo <samp>&lt;style&gt;</samp> con il nome della cartella dello stile.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Dopo aver aggiunto, rinominato, spostato o rimosso un file icona, seleziona <strong>%1$s</strong> in <strong>%2$s</strong>.',
	'ACP_PAGES_VISIBILITY'	=> 'Visibilità della pagina',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Le pagine pubblicate sono disponibili per il pubblico selezionato. Solo gli amministratori possono visualizzare le pagine private.',
	'ACP_PAGES_AUDIENCE'	=> 'Accesso alla pagina',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Scegli chi può accedere alla pagina quando viene pubblicata.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Tutti',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Solo utenti registrati',
	'ACP_PAGES_FORM_VIEW_PAGE'			=> 'Link alla pagina',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Titolo del browser',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Scegli il formato del titolo mostrato nelle schede del browser.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Titolo della pagina - Nome del sito',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Nome del sito - Titolo della pagina',
	'PARSE_HTML'						=> 'Analizza HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Nav Bar Prima dei Links',
	'NAV_BAR_LINKS_AFTER'				=> 'Nav Bar Dopo i Links',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Nav Bar Prima di Breadcrumbs',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Nav Bar Dopo Breadcrumbs',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Footer Prima Time Zone',
	'FOOTER_TIMEZONE_AFTER'				=> 'Footer Dopo Time Zone',
	'FOOTER_TEAMS_BEFORE'				=> 'Footer Prima Team Link',
	'FOOTER_TEAMS_AFTER'				=> 'Footer Dopo Team Link',
	'QUICK_LINK_MENU_BEFORE'			=> 'In cima ai collegamenti rapidi',
	'QUICK_LINK_MENU_AFTER'				=> 'In fondo ai collegamenti rapidi',
));
