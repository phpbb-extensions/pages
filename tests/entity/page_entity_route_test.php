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
* Tests related to routes on page entity
*/
class page_entity_route_test extends page_entity_base
{
	/**
	* Test data for the test_route() function
	*
	* @return array Array of test data
	*/
	public static function route_test_data()
	{
		return array(
			// sent to set_route(), expected from get_route()
			array('foo', 'foo'),
			array('foø-bar', 'foø-bar'),
			array('foó-bar', 'foó-bar'),

			// Maximum length
			array(
				str_repeat('a', 100),
				str_repeat('a', 100),
			),
		);
	}

	/**
	* Test setting route
	*/
	#[DataProvider('route_test_data')]
	public function test_route($route, $expected)
	{
		// Setup the entity class
		$entity = $this->get_page_entity();

		// Set the route
		$result = $entity->set_route($route);

		// Assert the returned value is what we expect
		self::assertInstanceOf('\phpbb\pages\entity\page', $result);

		// Assert that the route matches what's expected
		self::assertSame($expected, $entity->get_route());
	}

	/**
	* Test data for the test_route_fails() function
	*
	* @return array Array of test data
	*/
	public static function route_fails_test_data()
	{
		return array(
			// Starts with illegal characters
			array('#foo'),
			array(' foo'),

			// Contains illegal characters
			array('foo bar'),
			array('foo?bar'),
			array('foo#bar'),
			array('foo&bar'),
			array('foo$bar'),
			array('foo/bar'),
			array('foo@bar'),
			array('foo=bar'),
			array('foo+bar'),
			array('foo^bar'),
			array('foo*bar'),
			array('foo\'bar'),
			array('foo\\bar'),

			// Only illegal chars or empty
			array(null),
			array(''),
			array('%'),
			array('('),
			array(')'),
			array('['),
			array(']'),
			array('{'),
			array('}'),
			array('!'),
			array('<'),
			array('>'),
			array(','),
			array(';'),
			array('"'),
			array('`'),
			array('~'),
			array('|'),
			array(':'),

			// Exceeds character maximum length
			array(
				str_repeat('a', 101),
			),

			// Route is not unique
			array('page_1'),
		);
	}

	/**
	* Test setting invalid data on the route which should throw an exception
	*/
	#[DataProvider('route_fails_test_data')]
	public function test_route_fails($route)
	{
		$this->expectException(\InvalidArgumentException::class);

		// Setup the entity class
		$entity = $this->get_page_entity();

		// Load the entity
		$entity->set_route($route);
	}

	/**
	* Test setting a route already registered by phpBB or an extension
	*/
	#[DataProvider('registered_route_data')]
	public function test_registered_route_fails($id, $route)
	{
		$entity = $this->get_page_entity();
		if ($id !== null)
		{
			$entity->hydrate($this->get_page_rows()[$id]);
		}

		$this->expectException(\InvalidArgumentException::class);
		$this->expectExceptionMessage('ACP_PAGES_VALIDATION_NOT_UNIQUE');

		$entity->set_route($route);
	}

	public static function registered_route_data()
	{
		return array(
			'new core conflict' => array(null, 'feed'),
			'changed core conflict' => array(1, 'feed'),
			'new extension conflict' => array(null, 'extension-route'),
			'changed extension conflict' => array(1, 'extension-route'),
		);
	}

	/**
	* Test data for the test_unique_route() function
	*
	* @return array Array of test data
	*/
	public static function unique_route_test_data()
	{
		return array(
			// id, sent to set_route(), expected from get_route()
			array(null, 'foo', 'foo'), // new page, route is unique, expect unqiue route to pass
			array(1, 'page_1', 'page_1'), // existing page, current route = new route, expect route to pass
			array(1, 'bar', 'bar'), // existing page, current route != new route, new route is unique, expect new route to pass
		);
	}

	/**
	* Test setting unique routes
	*/
	#[DataProvider('unique_route_test_data')]
	public function test_unique_route($id, $route, $expected)
	{
		// Setup the entity class
		$entity = $this->get_page_entity();

		// Load the page from the db if it exists
		if (null !== $id)
		{
			$entity->hydrate($this->get_page_rows()[$id]);
		}

		// Set the route
		$result = $entity->set_route($route);

		// Assert the returned value is what we expect
		self::assertInstanceOf('\phpbb\pages\entity\page', $result);

		// Assert that the route matches what's expected
		self::assertSame($expected, $entity->get_route());
	}

	/**
	* Test data for the test_unique_route_fails() function
	*
	* @return array Array of test data
	*/
	public static function unique_route_test_fails_data()
	{
		return array(
			// id // sent to set_route()
			array(null, ''), // new page, no route
			array(null, 'page_1'), // new page, new route is not unique (exists already in db)
			array(1, ''), // existing page, no route
			array(1, 'page_2'), // existing page, current route != new route, new route is not unique (exists already in db)
		);
	}

	/**
	* Test setting non-unique data on the route which should throw an exception
	*/
	#[DataProvider('unique_route_test_fails_data')]
	public function test_unique_route_fails($id, $route)
	{
		$this->expectException(\InvalidArgumentException::class);

		// Setup the entity class
		$entity = $this->get_page_entity();

		// Load the page from the db if it exists
		if (null !== $id)
		{
			$entity->hydrate($this->get_page_rows()[$id]);
		}

		// Set the route
		$entity->set_route($route);
	}
}
