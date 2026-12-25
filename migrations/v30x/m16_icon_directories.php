<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\migrations\v30x;

use phpbb\db\migration\migration;
use phpbb\filesystem\exception\filesystem_exception;
use phpbb\filesystem\filesystem;
use phpbb\pages\storage\icon_storage;

class m16_icon_directories extends migration
{
	/**
	 * {@inheritdoc}
	 */
	public static function depends_on()
	{
		return array('\phpbb\pages\migrations\v30x\m15_policy_footer_link');
	}

	/**
	 * {@inheritdoc}
	 */
	public function update_data()
	{
		return array(
			array('custom', array(array($this, 'create_icon_directories'))),
		);
	}

	/**
	 * Create the page icon directories. Add subdirectories for each installed board style.
	 *
	 * @return void
	 */
	public function create_icon_directories(): void
	{
		$result = $this->db->sql_query('SELECT style_path FROM ' . $this->table_prefix . 'styles');
		$styles = array_column($this->db->sql_fetchrowset($result), 'style_path');
		$this->db->sql_freeresult($result);

		$assets = new icon_storage($this->phpbb_root_path);
		try
		{
			$assets->create_directories(new filesystem(), $styles);
		}
		catch (filesystem_exception $exception)
		{
			// The board owner can provision the optional directories later.
		}
	}
}
