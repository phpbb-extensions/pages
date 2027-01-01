<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* French translation by ForumsFaciles (www.forumsfaciles.fr) & Galixte (http://www.galixte.com)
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
	$lang = [];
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
// ’ « » “ ” …
//

$lang = array_merge($lang, [
	// Manage page
	'ACP_PAGES_MANAGE'					=> 'Gestion des Pages',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Depuis cette page vous pouvez ajouter, modifier et supprimer des pages personnalisées.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Créer une page',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Au moyen du formulaire ci-dessous, vous pouvez ajouter une nouvelle page personnalisée à votre forum.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Modifier une page',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Au moyen du formulaire ci-dessous, vous pouvez modifier une page personnalisée existante de votre forum.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Titre',
	'ACP_PAGES_DESCRIPTION'				=> 'Description',
	'ACP_PAGES_ROUTE'					=> 'Chemin',
	'ACP_PAGES_TEMPLATE'				=> 'Modèle',
	'ACP_PAGES_ORDER'					=> 'Ordre',
	'ACP_PAGES_LINK'					=> 'Lien',
	'ACP_PAGES_VIEW'					=> 'Voir la page',
	'ACP_PAGES_VIEW_SAVED'	=> 'Afficher la page enregistrée (s\'ouvre dans un nouvel onglet)',
	'ACP_PAGES_STATUS'					=> 'Statut',
	'ACP_PAGES_ALL_STATUSES'			=> 'Tous les statuts',
	'ACP_PAGES_FILTER'					=> 'Filtrer',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Aucune page ne correspond à ces filtres',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'Le texte de recherche est trop long. Raccourcissez-le et réessayez.',
	'ACP_PAGES_PUBLISHED'				=> 'Publiée',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Publiée (membres uniquement)',
	'ACP_PAGES_PRIVATE'					=> 'Privée',
	'ACP_PAGES_EMPTY'					=> 'Aucune page trouvée',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Réorganiser les liens des pages',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Choisissez un emplacement de lien et déplacez ses pages dans l\'ordre souhaité. Les modifications s\'appliquent à cet emplacement lorsque vous enregistrez.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Attribuez au moins deux pages au même emplacement de lien pour définir leur ordre.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Vous avez des modifications non enregistrées.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Enregistrer l’ordre des liens',
	'ACP_PAGES_ORDER_SAVED'	=> 'L\'ordre des liens vers les pages a été enregistré.',
	'ACP_PAGES_ORDER_STALE'	=> 'Les liens des pages ou leur ordre ont changé. Passez en revue la liste actuelle et réessayez.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Cache des icônes de liens de pages',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Purgez le cache des icônes après avoir ajouté, renommé, déplacé ou supprimé des fichiers image personnalisés pour les liens de pages.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Purger le cache des icônes',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> 'Êtes-vous sûr de vouloir supprimer cette page ?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'La page a été supprimée avec succès.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'La page n’a pas été supprimée.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'La page a été ajoutée avec succès.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'La page a été mise à jour avec succès.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'La page n’a pas pu être modifiée.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Un champ obligatoire est manquant',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'La donnée n’était pas unique.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'La donnée contenait des caractères interdits.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Paramètres de la page',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Accès à la page',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Apparence de la page',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Liens vers la page',
	'ACP_PAGES_FORM_TITLE'				=> 'Titre de la page',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (obligatoire)',
	'ACP_PAGES_FORM_DESC'				=> 'Description de la page',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Affichée dans la liste des pages du PCA.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Afficher la description au survol du lien',
	'ACP_PAGES_FORM_ROUTE'				=> 'Route de l’URL de la page',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'La dernière partie de l’URL de la page, par exemple <samp>%1$s<strong>%2$s</strong></samp>. Utilisez uniquement des lettres, des chiffres, des traits d’union et des tirets bas.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'nom-de-la-page',
	'ACP_PAGES_FORM_CONTENT'			=> 'Contenu de la page',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Aperçu du contenu',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Cet aperçu montre la mise en forme du contenu de votre brouillon. Par mesure de sécurité, des éléments de substitution s’affichent à la place des images et médias externes et les fonctions interactives sont désactivées. L’aspect de la page publiée peut varier selon le modèle et le style du visiteur.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Média intégré',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Génération de l’aperçu…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'L’aperçu n’a pas pu être affiché.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'Le brouillon est trop volumineux pour être prévisualisé. La taille maximale pour l’aperçu est de %d Kio.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Réessayer d’afficher l’aperçu',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'Le contenu peut être créé en utilisant Markdown, les BBCodes normaux de phpBB, les smileys et les URL magiques, ou vous pouvez activer le mode HTML. En mode HTML, Markdown, les BBCodes, les smileys et les URL magiques ne fonctionneront pas, mais vous êtes libre d’utiliser n’importe quelle syntaxe HTML valide. Veuillez noter que ce contenu sera ajouté à un modèle HTML existant, vous ne devez donc pas inclure les balises DOCTYPE, HTML, BODY ou HEAD. Cependant, toutes les autres balises de formatage HTML, y compris IFRAME, SCRIPT, STYLE, EMBED, VIDEO, etc. peuvent être utilisées.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Analyser le Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Smileys',
	'ACP_PAGES_STATUS_LINKS'	=> 'Liens automatiques',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Modèle de la page',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Utiliser un modèle de page personnalisé',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Les modèles des pages personnalisées, sont nommés <samp>pages_*.html</samp> et peuvent être ajoutés dans les répertoires <samp>./styles/*/template</samp> de phpBB.',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Les styles installés compatibles avec le modèle choisi sont indiqués ci-dessus. Les visiteurs dont le style ne peut pas le charger voient le modèle par défaut si leur style le prend en charge.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Fichier manquant',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Tous les styles installés',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'Non pris en charge par les styles installés',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Aucun style installé ne prend en charge le modèle enregistré. Les visiteurs voient le modèle par défaut si leur style le prend en charge. Le choix enregistré est conservé tant que vous ne sélectionnez pas un autre modèle.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Choisissez un modèle de page pris en charge par un style installé.',
	'ACP_PAGES_FORM_LINKS'				=> 'Emplacements du lien de la page',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Choisissez où les liens vers cette page apparaissent. Décochez toutes les cases pour supprimer tous les liens vers cette page.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Icône du lien de la page',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Saisissez le nom d’une icône <a href="%s" target="_blank">Font Awesome</a>. Laissez le champ vide pour utiliser l’image personnalisée correspondante ou l’icône par défaut de Pages.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'Aucune icône correspondante dans la feuille de style Font Awesome chargée.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Utiliser une image personnalisée',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Commencez le nom du fichier image par <samp>pages_</samp>, puis ajoutez la valeur du champ <strong>Route de l’URL de la page</strong>. Utilisez l’extension <samp>.svg</samp>, <samp>.png</samp> ou <samp>.gif</samp>. Par exemple, si la route est <samp>%1$s</samp>, nommez le fichier SVG <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Téléversez l’image dans le dossier <samp>images/pages/all/</samp> de votre installation phpBB pour l’utiliser avec tous les styles. Pour utiliser une autre image avec un style précis, téléversez-la dans <samp>images/pages/&lt;style&gt;/</samp> en remplaçant <samp>&lt;style&gt;</samp> par le nom du dossier de ce style.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Après avoir ajouté, renommé, déplacé ou supprimé un fichier image, ouvrez <strong>%2$s</strong> et sélectionnez <strong>%1$s</strong> pour voir vos modifications.',
	'ACP_PAGES_VISIBILITY'	=> 'Visibilité des pages',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Les pages publiées sont disponibles pour le public sélectionné. Seuls les administrateurs peuvent afficher les pages privées.',
	'ACP_PAGES_AUDIENCE'	=> 'Accès à la page',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Choisissez qui peut accéder à la page lors de sa publication.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Tout le monde',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Membres inscrits uniquement',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Titre du navigateur',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Choisissez le format de titre affiché dans les onglets du navigateur.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Titre de la page - Nom du site',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Nom du site - Titre de la page',
	'PARSE_HTML'						=> 'Analyser le HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Barre de navigation – avant la FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Barre de navigation – après la FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Barre de navigation – avant le fil d’Ariane',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Barre de navigation – après le fil d’Ariane',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Pied de page – avant le fuseau horaire',
	'FOOTER_TIMEZONE_AFTER'				=> 'Pied de page – après le fuseau horaire',
	'FOOTER_TEAMS_BEFORE'				=> 'Pied de page – avant le lien de l’équipe',
	'FOOTER_TEAMS_AFTER'				=> 'Pied de page – après le lien de l’équipe',
	'QUICK_LINK_MENU_BEFORE'			=> 'Accès rapide – en haut du menu',
	'QUICK_LINK_MENU_AFTER'				=> 'Accès rapide – en bas du menu',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Barre de navigation',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Pied de page',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Accès rapide',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Autres emplacements',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Avant la FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Après la FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Avant le fil d’Ariane',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Après le fil d’Ariane',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Avant le fuseau horaire',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Après le fuseau horaire',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Avant le lien de l’équipe',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Après le lien de l’équipe',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'En haut du menu',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'En bas du menu',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Avant la mention de droits d’auteur',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Après la mention de droits d’auteur',
]);
