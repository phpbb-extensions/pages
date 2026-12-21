<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages;

final class url_helper
{
	/**
	 * URL-encode each path segment while preserving slash separators.
	 */
	public static function encode_url_path(string $path): string
	{
		return implode('/', array_map('rawurlencode', explode('/', $path)));
	}
}
