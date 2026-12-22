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

class m13_link_order extends \phpbb\db\migration\migration
{
	/**
	 * {@inheritdoc}
	 */
	public static function depends_on()
	{
		return array(
			'\phpbb\pages\migrations\converter\c2_convert_data',
			'\phpbb\pages\migrations\v30x\m12_unicode_page_details',
		);
	}

	/**
	 * {@inheritdoc}
	 */
	public function update_schema()
	{
		return array(
			'add_columns' => array(
				$this->table_prefix . 'pages_pages_links' => array(
					'link_order' => array('UINT', 0),
				),
			),
		);
	}

	/**
	 * {@inheritdoc}
	 */
	public function update_data()
	{
		return array(
			array('custom', array(array($this, 'seed_link_order'))),
		);
	}

	/**
	 * Seed positions within each link location using the legacy page order and page ID as the tie-breaker.
	 *
	 * @return void
	 */
	public function seed_link_order()
	{
		$pages_table = $this->table_prefix . 'pages';
		if (!$this->db_tools->sql_column_exists($pages_table, 'page_order'))
		{
			// An install using the current schema has no legacy order to copy.
			return;
		}

		$links_table = $this->table_prefix . 'pages_pages_links';
		$sql = 'SELECT ppl.page_id, ppl.page_link_id
			FROM ' . $links_table . ' ppl
			JOIN ' . $pages_table . ' p ON p.page_id = ppl.page_id
			ORDER BY ppl.page_link_id, p.page_order, ppl.page_id';
		$result = $this->db->sql_query($sql);
		$links = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		$positions = array();
		$this->db->sql_transaction('begin');
		foreach ($links as $link)
		{
			$location = (int) $link['page_link_id'];
			$positions[$location] = ($positions[$location] ?? 0) + 1;
			$sql = 'UPDATE ' . $links_table . '
				SET link_order = ' . $positions[$location] . '
				WHERE page_link_id = ' . $location . '
					AND page_id = ' . (int) $link['page_id'];
			$this->db->sql_query($sql);
		}
		$this->db->sql_transaction('commit');
	}

	/**
	 * {@inheritdoc}
	 */
	public function revert_schema()
	{
		return array(
			'drop_columns' => array(
				$this->table_prefix . 'pages_pages_links' => array('link_order'),
			),
		);
	}
}
