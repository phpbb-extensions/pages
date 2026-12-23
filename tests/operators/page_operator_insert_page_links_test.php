<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\tests\operators;

use PHPUnit\Framework\Attributes\DataProvider;

class page_operator_insert_page_links_test extends page_operator_base
{
	/**
	* Test data for the test_add_page_links() function
	*
	* @return array Array of test data
	*/
	public static function insert_page_links_test_data()
	{
		return array(
			// page_id, page_link_ids
			array(1, array(1, 2)),
			array(2, array(2)),
			array(3, array()), // no data to insert
		);
	}

	/**
	* Test inserting page links
	*/
	#[DataProvider('insert_page_links_test_data')]
	public function test_insert_page_links($page_id, $data)
	{
		// Setup the operator class
		$operator = $this->get_page_operator();

		// Add the page links
		$operator->insert_page_links($page_id, $data);

		// Now get the page link data as an array
		$page_links = $operator->get_page_links($page_id);

		$page_link_ids = array();
		foreach ($page_links as $page_link)
		{
			$page_link_ids[] = $page_link['page_link_id'];
		}

		// Assert the page link data was inserted
		self::assertEquals($data, $page_link_ids);
	}

	/**
	* Verify that edits preserve order by location and re-added links append at the end.
	*/
	public function test_link_order_is_independent_and_survives_edits()
	{
		$operator = $this->get_page_operator();
		$operator->insert_page_links(2, array(1, 2));

		self::assertTrue($operator->save_page_link_order(2, array(2, 1), '1,2'));
		self::assertFalse($operator->save_page_link_order(2, array(1, 1), '2,1'));
		self::assertFalse($operator->save_page_link_order(2, array(1, 2), '1,2'));
		$operator->insert_page_links(2, array(1, 2));
		$operator->insert_page_links(3, array(2));

		self::assertEquals(array(1, 2), array_column($operator->get_page_links(array(), 1), 'page_id'));
		self::assertEquals(array(2, 1, 3), array_column($operator->get_page_links(array(), 2), 'page_id'));
		self::assertFalse($operator->save_page_link_order(2, array(1, 2), '2,1'));

		$operator->insert_page_links(1, array(1));
		$operator->insert_page_links(1, array(1, 2));
		self::assertEquals(array(2, 3, 1), array_column($operator->get_page_links(array(), 2), 'page_id'));
	}

	/**
	* Verify that an invalid location leaves existing link order intact.
	*/
	public function test_save_link_order_rejects_invalid_location()
	{
		$operator = $this->get_page_operator();

		self::assertFalse($operator->save_page_link_order(0, array(2, 1), '1,2'));
		self::assertEquals(array(1, 2), array_column($operator->get_page_links(array(), 1), 'page_id'));
	}

	/**
	* Verify that migration preserves legacy order at each location before removing the old column.
	*/
	public function test_upgrade_preserves_link_order_and_removes_legacy_column()
	{
		global $phpbb_root_path, $phpEx;
		$prefix = 'pages_order_upgrade_';
		$tools = (new \phpbb\db\tools\factory())->get($this->new_doctrine_dbal());
		$args = array($this->config, $this->db, $tools, $phpbb_root_path, $phpEx, $prefix, array());
		$legacy = new \phpbb\pages\migrations\v10x\m1_initial_schema(...$args);
		$seed = new \phpbb\pages\migrations\v30x\m13_link_order(...$args);
		$cleanup = new \phpbb\pages\migrations\v30x\m14_remove_page_order(...$args);
		$pages = $prefix . 'pages';
		$links = $prefix . 'pages_pages_links';

		try
		{
			$tools->perform_schema_changes($legacy->update_schema());
			$page_ids = array();
			foreach (array(8, 2, 2) as $legacy_order)
			{
				$this->db->sql_query('INSERT INTO ' . $pages . ' ' . $this->db->sql_build_array('INSERT', array(
					'page_order' => $legacy_order,
					'page_content' => '',
				)));
				$page_ids[] = (int) $this->db->sql_nextid();
			}
			list($first, $second, $third) = $page_ids;
			$this->db->sql_multi_insert($links, array(
				array('page_id' => $first, 'page_link_id' => 1),
				array('page_id' => $second, 'page_link_id' => 1),
				array('page_id' => $third, 'page_link_id' => 1),
				array('page_id' => $first, 'page_link_id' => 2),
				array('page_id' => $second, 'page_link_id' => 2),
			));

			$tools->perform_schema_changes($seed->update_schema());
			$seed->seed_link_order();
			self::assertFalse($cleanup->effectively_installed());
			$tools->perform_schema_changes($cleanup->update_schema());

			self::assertFalse($tools->sql_column_exists($pages, 'page_order'));
			self::assertTrue($cleanup->effectively_installed());
			$seed->seed_link_order();

			$result = $this->db->sql_query('SELECT page_id, link_order FROM ' . $links . ' ORDER BY page_link_id, link_order');
			$rows = $this->db->sql_fetchrowset($result);
			$this->db->sql_freeresult($result);
			self::assertSame(array($second, $third, $first, $second, $first), array_map('intval', array_column($rows, 'page_id')));
			self::assertSame(array(1, 2, 3, 1, 2), array_map('intval', array_column($rows, 'link_order')));
		}
		finally
		{
			$tools->perform_schema_changes($legacy->revert_schema());
		}
	}

	/**
	* Test data for the test_insert_page_links_fails() function
	*
	* @return array Array of test data
	*/
	public static function insert_page_links_fails_test_data()
	{
		return array(
			// page_id, page_link_ids
			array('', array(1, 2)),
			array(100, array(1, 2)),
			array(null, array(1, 2)),
		);
	}

	/**
	* Test inserting page links fails
	*/
	#[DataProvider('insert_page_links_fails_test_data')]
	public function test_insert_page_links_fails($page_id, $data)
	{
		$this->expectException(\OutOfBoundsException::class);

		// Setup the operator class
		$operator = $this->get_page_operator();

		// Add the page links
		$operator->insert_page_links($page_id, $data);
	}
}
