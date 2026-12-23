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

class page_operator_delete_page_test extends page_operator_base
{
	/**
	* Test data for the test_delete_page() function
	*
	* @return array Array of test data
	*/
	public static function delete_page_test_data()
	{
		return array(
			array(1),
			array(2),
			array(3),
			array(4),
		);
	}

	/**
	* Test deleting pages
	*/
	#[DataProvider('delete_page_test_data')]
	public function test_delete_page($page_id)
	{
		// Setup the operator class
		$operator = $this->get_page_operator();

		$result = $operator->delete_page($page_id);

		// Assert the delete operation returned true
		self::assertTrue($result);

		// Try to load the deleted page
		try
		{
			$deleted = $operator->get_page($page_id);
		}
		catch (\OutOfBoundsException $e)
		{
			// Page was not found/deleted
			self::assertSame('PAGE_NOT_FOUND', $e->getMessage());
			$deleted = true;
		}

		self::assertTrue($deleted);
	}

	/**
	* Test data for the test_delete_page_fails() function
	*
	* @return array Array of test data
	*/
	public static function delete_page_fails_data()
	{
		return array(
			array(''),
			array(10),
			array(null),
		);
	}

	/**
	* Test deleting non-existent pages which should throw an exception
	*/
	#[DataProvider('delete_page_fails_data')]
	public function test_delete_page_fails($page_id)
	{
		$this->expectException(\OutOfBoundsException::class);
		$this->expectExceptionMessage('PAGE_NOT_FOUND');

		// Setup the operator class
		$operator = $this->get_page_operator();

		$operator->delete_page($page_id);
	}
}
