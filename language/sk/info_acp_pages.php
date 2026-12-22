<?php
/**
*
* Pages extension for the phpBB Forum Software package.
* Slovak translation by ansysko (ansysko@ansysko.eu)
*
* @copyright (c) 2015 phpBB Limited <https://www.phpbb.com>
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
	'ACP_PAGES'				=> 'Stránky',
	'ACP_PAGES_MANAGE'		=> 'Správa stránok',

	// Logs
	'ACP_PAGES_ADDED_LOG'	=> '<strong>Stránka pridaná</strong><br />» %s',
	'ACP_PAGES_EDITED_LOG'	=> '<strong>Stránka upravená</strong><br />» %s',
	'ACP_PAGES_DELETED_LOG'	=> '<strong>Stránka odstránená</strong><br />» %s',
	'ACP_PAGES_LINK_ORDER_LOG'	=> '<strong>Poradie odkazov na stránku bolo aktualizované</strong><br />» %s',
	'ACP_PAGES_TEMPLATE_ERROR_LOG'	=> '<strong>Chyba šablóny stránky</strong><br />Stránka: %1$s<br />Šablóna: %2$s<br />Štýl: %3$s<br />%4$s',
));
