<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2024 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\tests\operators;

class page_operator_get_total_pages_test extends page_operator_base
{
	public function test_get_total_pages()
	{
		// Set up the operator class
		$operator = $this->get_page_operator();

		self::assertEquals(4, $operator->get_total_pages());
	}

	/**
	* Verify that the private filter lists and counts only the hidden fixture page.
	*/
	public function test_get_private_pages()
	{
		$operator = $this->get_page_operator();

		$pages = $operator->get_pages(0, 0, 'private');

		self::assertSame(1, $operator->get_total_pages('private'));
		self::assertCount(1, $pages);
		self::assertSame(4, $pages[0]->get_id());
	}
}
