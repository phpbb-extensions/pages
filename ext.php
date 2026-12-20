<?php
/**
 *
 * Pages extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2015 phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbb\pages;

/**
* This ext class is optional and can be omitted if left empty.
* However, you can add special (un)installation commands in the
* methods enable_step(), disable_step() and purge_step(). As it is,
* these methods are defined in \phpbb\extension\base, which this
* class extends, but you can overwrite them to give special
* instructions for those cases.
*/
class ext extends \phpbb\extension\base
{
	/**
	 * Create the page icon directories and clear the icon cache after migrations finish.
	 *
	 * @param mixed $old_state State from the previous enable step
	 * @return bool State for the next step, or false when enabling is complete
	 * @throws \phpbb\db\migration\exception If an icon directory cannot be created
	 */
	public function enable_step($old_state)
	{
		$state = parent::enable_step($old_state);
		if ($state !== false)
		{
			return $state;
		}

		$db = $this->container->get('dbal.conn');
		$result = $db->sql_query('SELECT style_path FROM ' . STYLES_TABLE);
		$styles = array_column($db->sql_fetchrowset($result), 'style_path');
		$db->sql_freeresult($result);

		$assets = new \phpbb\pages\storage\icon_storage($this->container->getParameter('core.root_path'));
		try
		{
			$assets->create_directories($this->container->get('filesystem'), $styles);
		}
		catch (\phpbb\filesystem\exception\filesystem_exception $e)
		{
			// Report the affected path through the ACP extension enable screen.
			$language = $this->container->get('language');
			$message = sprintf('%s (%s)', $language->lang($e->getMessage()), htmlspecialchars($e->get_filename(), ENT_QUOTES));
			throw new \phpbb\db\migration\exception($message);
		}

		$this->container->get('cache.driver')->destroy(\phpbb\pages\operators\page::ICON_CACHE_KEY);

		return false;
	}

	/**
	 * Check whether the extension can be enabled.
	 * The current phpBB version should meet or exceed
	 * the minimum version required by this extension:
	 *
	 * Requires phpBB 3.3.2 due to using role_exists check in permission migration.
	 * Not compatible with phpBB 4.0.0-dev due to using updated classes.
	 *
	 * @return bool
	 * @access public
	 */
	public function is_enableable()
	{
		return phpbb_version_compare(PHPBB_VERSION, '3.3.2', '>=')
			&& phpbb_version_compare(PHPBB_VERSION, '4.0.0-dev', '<');
	}
}
