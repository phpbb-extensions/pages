<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\tests\entity;

use PHPUnit\Framework\Attributes\DataProvider;

/**
* Tests related to ids on page entity
*/
class page_entity_id_test extends page_entity_base
{
	/**
	* Test data for the test_id() function
	*
	* @return array Array of test data
	*/
	public static function id_test_data()
	{
		$rows = parent::get_page_rows();

		return array(
			array(
				$rows[1],
				1,
			),
			array(
				$rows[2],
				2,
			),
			array(
				$rows[3],
				3,
			),
			array(
				$rows[4],
				4,
			),
		);
	}

	/**
	* Test getting id
	*/
	#[DataProvider('id_test_data')]
	public function test_id($data, $expected)
	{
		// Setup the entity class
		$entity = $this->get_page_entity();

		// Set the data
		$entity->hydrate($data);

		// Assert that the id matches what is expected
		self::assertEquals($expected, $entity->get_id());
	}
}
