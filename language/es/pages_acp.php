<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* Spanish translation by Raul [ThE KuKa] (www.phpbb-es.com)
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
	'ACP_PAGES_MANAGE'					=> 'Gestionar Páginas',
	'ACP_PAGES_MANAGE_EXPLAIN'			=> 'Desde esta página puede añadir, editar y borrar páginas estáticas personalizadas.',
	'ACP_PAGES_CREATE_PAGE'				=> 'Crear página',
	'ACP_PAGES_CREATE_PAGE_EXPLAIN'		=> 'Usando el siguiente formulario puede crear una nueva página estática personalizada para su foro.',
	'ACP_PAGES_EDIT_PAGE'				=> 'Editar página',
	'ACP_PAGES_EDIT_PAGE_EXPLAIN'		=> 'Usando el siguiente formulario puede actualizar una página estática personalizada existente de su foro.',

	// Display pages list
	'ACP_PAGES_TITLE'					=> 'Título',
	'ACP_PAGES_DESCRIPTION'				=> 'Descripción',
	'ACP_PAGES_ROUTE'					=> 'Ruta',
	'ACP_PAGES_TEMPLATE'				=> 'Plantilla',
	'ACP_PAGES_ORDER'					=> 'Orden',
	'ACP_PAGES_LINK'					=> 'Enlace',
	'ACP_PAGES_VIEW'					=> 'Ver página',
	'ACP_PAGES_VIEW_SAVED'	=> 'Ver página guardada (se abre en una nueva pestaña)',
	'ACP_PAGES_STATUS'					=> 'Estado',
	'ACP_PAGES_ALL_STATUSES'			=> 'Todos los estados',
	'ACP_PAGES_FILTER'					=> 'Filtrar',
	'ACP_PAGES_FILTER_EMPTY'			=> 'Ninguna página coincide con estos filtros',
	'ACP_PAGES_SEARCH_QUERY_TOO_LONG'	=> 'El texto de búsqueda es demasiado largo. Acórtelo y vuelva a intentarlo.',
	'ACP_PAGES_PUBLISHED'				=> 'Publicada',
	'ACP_PAGES_PUBLISHED_NO_GUEST'		=> 'Publicada (sólo para miembros)',
	'ACP_PAGES_PRIVATE'					=> 'Privada',
	'ACP_PAGES_EMPTY'					=> 'No se encontraron páginas',

	// Link ordering
	'ACP_PAGES_ORDER_LINKS'	=> 'Reordenar enlaces de páginas',
	'ACP_PAGES_ORDER_LINKS_HELP'	=> 'Seleccione una ubicación de enlaces y coloque las páginas en el orden deseado. Al guardar, los cambios se aplicarán a esa ubicación.',
	'ACP_PAGES_ORDER_EMPTY'	=> 'Asigne al menos dos páginas a la misma ubicación del enlace para establecer su orden.',
	'ACP_PAGES_ORDER_UNSAVED'	=> 'Hay cambios sin guardar.',
	'ACP_PAGES_ORDER_SAVE'	=> 'Guardar orden de los enlaces',
	'ACP_PAGES_ORDER_SAVED'	=> 'Se ha guardado el orden de los enlaces de las páginas.',
	'ACP_PAGES_ORDER_STALE'	=> 'Los enlaces de las páginas o su orden cambiaron. Revise la lista actual y vuelva a intentarlo.',

	// Page link icon cache
	'ACP_PAGES_ICON_CACHE'				=> 'Caché de iconos de enlaces de página',
	'ACP_PAGES_ICON_CACHE_EXPLAIN'		=> 'Purgue la caché de iconos después de añadir, renombrar, mover o eliminar archivos de imagen personalizados para los enlaces de página.',
	'ACP_PAGES_ICON_CACHE_PURGE'		=> 'Purgar caché de iconos',

	// Messages shown to user
	'ACP_PAGES_DELETE_CONFIRM'			=> '¿Seguro que quiere eliminar esta página?',
	'ACP_PAGES_DELETE_SUCCESS'			=> 'Página borrada correctamente.',
	'ACP_PAGES_DELETE_ERRORED'			=> 'La página no pudo ser borrada.',
	'ACP_PAGES_ADD_SUCCESS'				=> 'Página añadida correctamente.',
	'ACP_PAGES_EDIT_SUCCESS'			=> 'Página actualizada correctamente.',
	'ACP_PAGES_EDIT_ERRORED'			=> 'La página no pudo ser editada.',
	'ACP_PAGES_VALIDATION_REQUIRED'		=> 'Campo requerido ausente',
	'ACP_PAGES_VALIDATION_NOT_UNIQUE'	=> 'La entrada no fue única.',
	'ACP_PAGES_VALIDATION_INVALID_CHARACTERS' => 'La entrada contiene caracteres no válidos.',

	// Add/edit page
	'ACP_PAGES_SETTINGS'				=> 'Ajustes de la página',
	'ACP_PAGES_ACCESS_SETTINGS'			=> 'Acceso a la página',
	'ACP_PAGES_APPEARANCE_SETTINGS'		=> 'Apariencia de la página',
	'ACP_PAGES_LINK_SETTINGS'			=> 'Enlaces a la página',
	'ACP_PAGES_FORM_TITLE'				=> 'Título de la página',
	'ACP_PAGES_REQUIRED_LABEL'		=> '%s (obligatorio)',
	'ACP_PAGES_FORM_DESC'				=> 'Descripción de la página',
	'ACP_PAGES_FORM_DESC_EXPLAIN'		=> 'Se muestra en la lista de páginas del PCA.',
	'ACP_PAGES_FORM_DESC_DISPLAY'		=> 'Mostrar la descripción al pasar el cursor sobre el enlace',
	'ACP_PAGES_FORM_ROUTE'				=> 'Ruta URL de la página',
	'ACP_PAGES_FORM_ROUTE_EXPLAIN'		=> 'La última parte de la URL de la página, por ejemplo, <samp>%1$s<strong>%2$s</strong></samp>. Use solo letras, números, guiones y guiones bajos.',
	'ACP_PAGES_URL_EXAMPLE_ROUTE'		=> 'tu-ruta',
	'ACP_PAGES_FORM_CONTENT'			=> 'Contenido de la página',
	'ACP_PAGES_PREVIEW_CONTENT'			=> 'Vista previa del contenido',
	'ACP_PAGES_PREVIEW_HELP'			=> 'Esta vista previa muestra cómo se formatea el contenido de su borrador. Por seguridad, se muestran marcadores de posición en lugar de las imágenes y los medios externos, y se desactivan las funciones interactivas. El aspecto de la página publicada puede variar según la plantilla y el estilo del visitante.',
	'ACP_PAGES_PREVIEW_MEDIA'			=> 'Medio incrustado',
	'ACP_PAGES_PREVIEW_LOADING'			=> 'Generando vista previa…',
	'ACP_PAGES_PREVIEW_ERROR'			=> 'No se pudo mostrar la vista previa.',
	'ACP_PAGES_PREVIEW_TOO_LARGE'		=> 'El borrador es demasiado grande para la vista previa. El límite es de %d KiB.',
	'ACP_PAGES_PREVIEW_RETRY'			=> 'Volver a intentar la vista previa',
	'ACP_PAGES_FORM_CONTENT_EXPLAIN'	=> 'El contenido puede crearse usando Markdown, BBCodes normales de phpBB, emoticonos y URLs mágicas, o se puede activar el modo HTML. En modo HTML, Markdown, los BBCodes, los emoticonos y las URLs mágicas no funcionarán, pero puede utilizar cualquier sintaxis HTML válida. Tenga en cuenta que este contenido se añadirá a una plantilla HTML existente, por lo que no debe incluir las etiquetas DOCTYPE, HTML, BODY o HEAD. Sin embargo, se pueden utilizar todas las demás etiquetas de formato HTML, incluyendo IFRAME, SCRIPT, STYLE, EMBED, VIDEO, etc.',
	'ACP_PAGES_PARSE_MARKDOWN'			=> 'Analizar Markdown',
	'ACP_PAGES_STATUS_BBCODE'	=> 'BBCode',
	'ACP_PAGES_STATUS_SMILIES'	=> 'Emoticonos',
	'ACP_PAGES_STATUS_LINKS'	=> 'Enlaces automáticos',
	'ACP_PAGES_STATUS_MARKDOWN'	=> 'Markdown',
	'ACP_PAGES_STATUS_HTML'	=> 'HTML',
	'ACP_PAGES_FORM_TEMPLATE'			=> 'Plantilla de la página',
	'ACP_PAGES_CUSTOM_TEMPLATE'			=> 'Usar una plantilla de página personalizada',
	'ACP_PAGES_FORM_TEMPLATE_EXPLAIN'	=> 'Plantillas de página personalizadas denominadas <samp>pages_*.html</samp> pueden ser añadidas a las carpetas phpBB <samp>styles/*/template</samp>',
	'ACP_PAGES_TEMPLATE_STYLES_HELP'	=> 'Arriba se muestran los estilos instalados compatibles con la plantilla elegida. Los visitantes cuyo estilo no puede cargarlo ven la plantilla predeterminada si su estilo la admite.',
	'ACP_PAGES_TEMPLATE_MISSING'	=> 'Falta el archivo',
	'ACP_PAGES_TEMPLATE_ALL_STYLES'		=> 'Todos los estilos instalados',
	'ACP_PAGES_TEMPLATE_NO_STYLES'	=> 'No disponible con ningún estilo instalado',
	'ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE'	=> 'Ningún estilo instalado admite la plantilla guardada. Los visitantes verán la plantilla predeterminada si su estilo la admite. La selección se conserva hasta que elija otra plantilla.',
	'ACP_PAGES_TEMPLATE_UNAVAILABLE'	=> 'Elija una plantilla de página compatible con un estilo instalado.',
	'ACP_PAGES_FORM_LINKS'				=> 'Ubicación del enlace de la página',
	'ACP_PAGES_FORM_LINK_LOCATIONS_HELP'=> 'Elija dónde aparecen los enlaces a esta página. Desmarque todas las casillas para eliminarlos.',
	'ACP_PAGES_FORM_ICON_FONT'			=> 'Icono del enlace de página',
	'ACP_PAGES_FORM_LINK_ICON_EXPLAIN'	=> 'Introduzca el nombre de un icono de <a href="%s" target="_blank">Font Awesome</a>. Deje el campo en blanco para usar una imagen personalizada que coincida o el icono predeterminado de Páginas.',
	'ACP_PAGES_ICON_PREVIEW_UNKNOWN'	=> 'No hay ningún icono coincidente en la hoja de estilo Font Awesome cargada.',
	'ACP_PAGES_CUSTOM_ICON'				=> 'Usar una imagen personalizada',
	'ACP_PAGES_CUSTOM_ICON_FILENAME'	=> 'Empiece el nombre del archivo de imagen con <samp>pages_</samp> y añada el valor del campo <strong>Ruta URL de la página</strong>. Use la extensión <samp>.svg</samp>, <samp>.png</samp> o <samp>.gif</samp>. Por ejemplo, si la ruta es <samp>%1$s</samp>, llame al archivo SVG <samp>pages_%1$s.svg</samp>.',
	'ACP_PAGES_ICON_EXAMPLE_ROUTE'		=> 'demo',
	'ACP_PAGES_CUSTOM_ICON_LOCATION'	=> 'Suba la imagen a <samp>images/pages/all/</samp> dentro de su instalación de phpBB para usarla en todos los estilos. Si quiere usar una imagen distinta en un estilo concreto, súbala a <samp>images/pages/&lt;style&gt;/</samp> y sustituya <samp>&lt;style&gt;</samp> por el nombre de la carpeta de ese estilo.',
	'ACP_PAGES_CUSTOM_ICON_REFRESH'		=> 'Después de añadir, renombrar, mover o eliminar un archivo de imagen, vaya a <strong>%2$s</strong> y seleccione <strong>%1$s</strong> para ver los cambios.',
	'ACP_PAGES_VISIBILITY'	=> 'Visibilidad de la página',
	'ACP_PAGES_VISIBILITY_HELP'	=> 'Las páginas publicadas están disponibles para la audiencia seleccionada. Sólo los administradores pueden ver páginas privadas.',
	'ACP_PAGES_AUDIENCE'	=> 'Acceso a la página',
	'ACP_PAGES_AUDIENCE_HELP'	=> 'Elija quién puede acceder a la página cuando se publique.',
	'ACP_PAGES_AUDIENCE_EVERYONE'	=> 'Todos',
	'ACP_PAGES_AUDIENCE_MEMBERS'	=> 'Solo usuarios registrados',
	'ACP_PAGES_BROWSER_TITLE'	=> 'Título del navegador',
	'ACP_PAGES_TITLE_ORDER_HELP'	=> 'Elija el formato del título que se muestra en las pestañas del navegador.',
	'ACP_PAGES_TITLE_ORDER_PAGE_FIRST'	=> 'Título de la página - Nombre del sitio',
	'ACP_PAGES_TITLE_ORDER_SITE_FIRST'	=> 'Nombre del sitio - Título de la página',
	'PARSE_HTML'						=> 'Reconocer HTML',

	// Page link location names
	'NAV_BAR_LINKS_BEFORE'				=> 'Barra de navegación – antes de las FAQ',
	'NAV_BAR_LINKS_AFTER'				=> 'Barra de navegación – después de las FAQ',
	'NAV_BAR_CRUMBS_BEFORE'				=> 'Barra de navegación – antes de las migas de pan',
	'NAV_BAR_CRUMBS_AFTER'				=> 'Barra de navegación – después de las migas de pan',
	'FOOTER_TIMEZONE_BEFORE'			=> 'Pie de página – antes de la zona horaria',
	'FOOTER_TIMEZONE_AFTER'				=> 'Pie de página – después de la zona horaria',
	'FOOTER_TEAMS_BEFORE'				=> 'Pie de página – antes del enlace al equipo',
	'FOOTER_TEAMS_AFTER'				=> 'Pie de página – después del enlace al equipo',
	'QUICK_LINK_MENU_BEFORE'			=> 'Enlaces rápidos – al principio del menú',
	'QUICK_LINK_MENU_AFTER'				=> 'Enlaces rápidos – al final del menú',

	// Grouped link locations in the page editor
	'ACP_PAGES_LINK_GROUP_NAVIGATION'					=> 'Barra de navegación',
	'ACP_PAGES_LINK_GROUP_FOOTER'						=> 'Pie de página',
	'ACP_PAGES_LINK_GROUP_QUICK_LINKS'					=> 'Enlaces rápidos',
	'ACP_PAGES_LINK_GROUP_OTHER'						=> 'Otras ubicaciones',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE'		=> 'Antes de las FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_AFTER'			=> 'Después de las FAQ',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_BEFORE'		=> 'Antes de las migas de pan',
	'ACP_PAGES_LINK_OPTION_NAV_BAR_CRUMBS_AFTER'		=> 'Después de las migas de pan',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_BEFORE'		=> 'Antes de la zona horaria',
	'ACP_PAGES_LINK_OPTION_FOOTER_TIMEZONE_AFTER'		=> 'Después de la zona horaria',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_BEFORE'			=> 'Antes del enlace al equipo',
	'ACP_PAGES_LINK_OPTION_FOOTER_TEAMS_AFTER'			=> 'Después del enlace al equipo',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_BEFORE'		=> 'Al principio del menú',
	'ACP_PAGES_LINK_OPTION_QUICK_LINK_MENU_AFTER'		=> 'Al final del menú',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE'		=> 'Antes del aviso de derechos de autor',
	'ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER'		=> 'Después del aviso de derechos de autor',
));
