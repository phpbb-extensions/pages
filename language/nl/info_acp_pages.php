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
	// ACP modules
	'ACP_PAGES'				=> 'Pagina‘s',
	'ACP_PAGES_MANAGE'		=> 'Beheer Pagina‘s',

	// Logs
	'ACP_PAGES_ADDED_LOG'	=> '<strong>Pagina toegevoegd</strong><br />» %s',
	'ACP_PAGES_EDITED_LOG'	=> '<strong>Pagina gewijzigd</strong><br />» %s',
	'ACP_PAGES_DELETED_LOG'	=> '<strong>Pagina verwijderd</strong><br />» %s',
	'ACP_PAGES_LINK_ORDER_LOG'	=> '<strong>Volgorde van paginalinks bijgewerkt</strong><br />» %s',
	'ACP_PAGES_TEMPLATE_ERROR_LOG'	=> '<strong>Fout in paginasjabloon</strong><br />Pagina: %1$s<br />Sjabloon: %2$s<br />Stijl: %3$s<br />%4$s',
));
