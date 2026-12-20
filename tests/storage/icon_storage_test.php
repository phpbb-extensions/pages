<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\tests\storage;

use phpbb\filesystem\exception\filesystem_exception;
use phpbb\pages\storage\icon_storage;

class icon_storage_test extends \phpbb_test_case
{
	private $root;
	private $filesystem;
	private $storage;

	/**
	* Create a temporary board root for icon storage tests.
	*/
	protected function setUp(): void
	{
		parent::setUp();

		$this->root = tempnam(sys_get_temp_dir(), 'pages-storage-');
		self::assertNotFalse($this->root);
		unlink($this->root);
		$this->filesystem = new \phpbb\filesystem\filesystem();
		$this->filesystem->mkdir($this->root);
		$this->storage = new icon_storage($this->root . '/');
	}

	/**
	* Remove the temporary board root after each test.
	*/
	protected function tearDown(): void
	{
		$this->filesystem->remove($this->root);
		parent::tearDown();
	}

	/**
	* Verify that scanning succeeds with an empty result if the icon directory is absent.
	*/
	public function test_scan_returns_no_icons_when_the_root_is_missing()
	{
		self::assertSame(array(), $this->storage->get_icons());
	}

	/**
	* Verify that a file at the target path is reported as a directory creation failure.
	*/
	public function test_directory_creation_reports_the_path_of_a_blocking_file()
	{
		$blocked_directory = $this->root . '/images/pages/all';
		$this->filesystem->mkdir(dirname($blocked_directory));
		touch($blocked_directory);

		try
		{
			$this->storage->create_directories($this->filesystem, array());
			self::fail('Expected folder creation to fail when blocked by a file.');
		}
		catch (filesystem_exception $e)
		{
			self::assertSame($blocked_directory, $e->get_filename());
			self::assertInstanceOf(filesystem_exception::class, $e->getPrevious());
		}
	}

	/**
	* Verify that directory creation rejects a symlink without writing to its target.
	*/
	public function test_directory_creation_rejects_a_symlink()
	{
		$directory = $this->root . '/images/pages';
		$target = $this->root . '/target';
		$this->filesystem->mkdir(array(dirname($directory), $target));
		if (!function_exists('symlink') || !@symlink($target, $directory))
		{
			self::markTestSkipped('Creating symlinks is unavailable.');
		}

		try
		{
			$this->storage->create_directories($this->filesystem, array());
			self::fail('Expected folder creation to reject a symlink.');
		}
		catch (filesystem_exception $e)
		{
			self::assertSame($directory, $e->get_filename());
			self::assertTrue(is_link($directory));
			self::assertSame(array('.', '..'), scandir($target));
		}
	}
}
