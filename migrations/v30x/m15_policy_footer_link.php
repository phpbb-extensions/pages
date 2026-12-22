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

class m15_policy_footer_link extends \phpbb\db\migration\migration
{
	private const LOCATIONS = array(
		'overall_footer_copyright_append' => 'FOOTER_COPYRIGHT_AFTER',
		'overall_footer_copyright_prepend' => 'FOOTER_COPYRIGHT_BEFORE',
	);

	/**
	 * {@inheritdoc}
	 */
	public static function depends_on()
	{
		return array('\phpbb\pages\migrations\v30x\m14_remove_page_order');
	}

	/**
	 * {@inheritdoc}
	 */
	public function effectively_installed()
	{
		return count($this->get_location_ids()) === count(self::LOCATIONS);
	}

	/**
	 * {@inheritdoc}
	 */
	public function update_data()
	{
		return array(
			array('custom', array(array($this, 'add_locations'))),
		);
	}

	/**
	 * {@inheritdoc}
	 */
	public function revert_data()
	{
		return array(
			array('custom', array(array($this, 'remove_locations'))),
		);
	}

	/**
	 * Add missing footer policy link locations to the database
	 */
	public function add_locations()
	{
		$missing_locations = array_diff_key(self::LOCATIONS, $this->get_location_ids());
		foreach ($missing_locations as $event_name => $location_name)
		{
			$this->sql_query('INSERT INTO ' . $this->table_prefix . 'pages_links ' . $this->db->sql_build_array('INSERT', array(
				'page_link_location' => $location_name,
				'page_link_event_name' => $event_name,
			)));
		}
	}

	/**
	 * Remove the footer policy link locations and their page assignments
	 */
	public function remove_locations()
	{
		$location_ids = $this->get_location_ids();
		if ($location_ids)
		{
			$where = $this->db->sql_in_set('page_link_id', array_values($location_ids));
			$this->sql_query('begin');
			$this->sql_query('DELETE FROM ' . $this->table_prefix . 'pages_pages_links WHERE ' . $where);
			$this->sql_query('DELETE FROM ' . $this->table_prefix . 'pages_links WHERE ' . $where);
			$this->sql_query('commit');
		}
	}

	/**
	 * Get existing footer policy link location IDs keyed by template event
	 *
	 * @return array
	 */
	private function get_location_ids(): array
	{
		$sql = 'SELECT page_link_id, page_link_event_name
			FROM ' . $this->table_prefix . 'pages_links
			WHERE ' . $this->db->sql_in_set('page_link_event_name', array_keys(self::LOCATIONS));
		$result = $this->sql_query($sql);
		$locations = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		return array_column($locations, 'page_link_id', 'page_link_event_name');
	}
}
