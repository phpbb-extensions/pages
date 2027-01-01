<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\tests;

use phpbb\pages\operators\page;
use phpbb\pages\migrations\v30x\m16_icon_directories;
use Symfony\Component\DependencyInjection\Container;

class ext_test extends \phpbb_test_case
{
	private $root;
	private $filesystem;
	private $container;
	private $cache;

	/**
	* Prepare an isolated board root and icon cache.
	*/
	protected function setUp(): void
	{
		parent::setUp();

		$this->root = tempnam(sys_get_temp_dir(), 'pages-enable-');
		self::assertNotFalse($this->root);
		unlink($this->root);
		$this->filesystem = new \phpbb\filesystem\filesystem();
		$this->filesystem->mkdir($this->root);

		$this->cache = new \phpbb_mock_cache(array(page::ICON_CACHE_KEY => array('cached icon')));
		$this->container = new Container();
		$this->container->set('cache.driver', $this->cache);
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
	* Verify that enabling clears the icon cache after migrations without provisioning directories.
	*/
	public function test_enable_clears_icon_cache_after_migrations()
	{
		$extension = $this->get_extension(false, true);
		$directory = $this->root . '/images/pages';

		self::assertTrue($extension->enable_step(false));
		self::assertDirectoryDoesNotExist($directory);
		self::assertSame(array('cached icon'), $this->cache->get(page::ICON_CACHE_KEY));

		self::assertFalse($extension->enable_step(true));
		self::assertFalse(is_dir($directory));
		self::assertFalse($this->cache->get(page::ICON_CACHE_KEY));
	}

	public function test_icon_migration_creates_directories_and_preserves_existing_files()
	{
		$directory = $this->root . '/images/pages';
		$this->filesystem->mkdir($directory . '/all');
		$existing_icon = $directory . '/all/pages_existing.svg';
		$existing_index = $directory . '/all/index.htm';
		file_put_contents($existing_icon, '<svg/>');
		file_put_contents($existing_index, '<html></html>');

		$this->run_icon_migration();

		self::assertSame('', file_get_contents($directory . '/index.htm'));
		self::assertSame('', file_get_contents($directory . '/prosilver/index.htm'));
		self::assertSame('', file_get_contents($directory . '/custom_style/index.htm'));
		self::assertSame('<svg/>', file_get_contents($existing_icon));
		self::assertSame('<html></html>', file_get_contents($existing_index));
	}

	public function test_icon_migration_completes_when_storage_is_unavailable()
	{
		touch($this->root . '/images');

		$this->run_icon_migration();

		self::assertFileExists($this->root . '/images');
		self::assertFalse(is_dir($this->root . '/images/pages'));
	}

	private function run_icon_migration(): void
	{
		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects(self::once())->method('sql_query')
			->with('SELECT style_path FROM test_styles')->willReturn('styles');
		$db->expects(self::once())->method('sql_fetchrowset')
			->with('styles')->willReturn(array(array('style_path' => 'custom_style')));
		$db->expects(self::once())->method('sql_freeresult')->with('styles');

		$migration = new m16_icon_directories(
			new \phpbb\config\config(array()),
			$db,
			$this->createMock(\phpbb\db\tools\tools_interface::class),
			$this->root . '/',
			'php',
			'test_',
			array()
		);
		$migration->create_icon_directories();
	}

	/**
	* Create an extension instance with a scripted migration sequence.
	*
	* @param bool ...$migration_status Whether migrations have finished after each update
	* @return \phpbb\pages\ext
	*/
	private function get_extension(...$migration_status)
	{
		$migrator = $this->createMock(\phpbb\db\migrator::class);
		$migrator->method('get_migrations')->willReturn(array());
		$migrator->expects(self::exactly(count($migration_status)))->method('update');
		$migrator->method('finished')->willReturnOnConsecutiveCalls(...$migration_status);

		$finder = $this->createMock(\phpbb\finder\finder::class);
		$finder->method('extension_directory')->willReturnSelf();
		$finder->method('find_from_extension')->willReturn(array());
		$finder->method('get_classes_from_files')->willReturn(array());

		return new \phpbb\pages\ext(
			$this->container,
			$finder,
			$migrator,
			'phpbb/pages',
			$this->root . '/'
		);
	}
}
