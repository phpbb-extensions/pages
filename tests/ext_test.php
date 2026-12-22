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
use Symfony\Component\DependencyInjection\Container;

class ext_test extends \phpbb_test_case
{
	private $root;
	private $filesystem;
	private $container;
	private $cache;

	/**
	* Prepare an isolated board root, icon cache, and style query for extension enable tests.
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
		$this->container->setParameter('core.root_path', $this->root . '/');
		$this->container->set('filesystem', $this->filesystem);
		$this->container->set('cache.driver', $this->cache);

		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects(self::once())->method('sql_query')
			->with('SELECT style_path FROM ' . STYLES_TABLE)->willReturn('styles');
		$db->expects(self::once())->method('sql_fetchrowset')
			->with('styles')->willReturn(array(array('style_path' => 'custom_style')));
		$db->expects(self::once())->method('sql_freeresult')->with('styles');
		$this->container->set('dbal.conn', $db);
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
	* Verify that enabling creates icon folders, preserves existing icons, and clears the cache after migrations finish.
	*/
	public function test_enable_creates_icon_folders_after_migrations()
	{
		$extension = $this->get_extension(false, true);
		$directory = $this->root . '/images/pages';

		self::assertTrue($extension->enable_step(false));
		self::assertDirectoryDoesNotExist($directory);
		self::assertSame(array('cached icon'), $this->cache->get(page::ICON_CACHE_KEY));

		$this->filesystem->mkdir($directory . '/all');
		$existing_icon = $directory . '/all/pages_existing.svg';
		file_put_contents($existing_icon, '<svg/>');

		self::assertFalse($extension->enable_step(true));
		self::assertDirectoryExists($directory . '/all');
		self::assertDirectoryExists($directory . '/prosilver');
		self::assertDirectoryExists($directory . '/custom_style');
		self::assertSame('<svg/>', file_get_contents($existing_icon));
		self::assertFalse($this->cache->get(page::ICON_CACHE_KEY));
	}

	/**
	* Verify that a directory creation failure reports the affected path and preserves the icon cache.
	*/
	public function test_enable_reports_the_failed_directory_and_keeps_the_cache()
	{
		$extension = $this->get_extension(true);
		$blocked_directory = $this->root . '/images/pages/prosilver';
		$this->filesystem->mkdir(dirname($blocked_directory));
		touch($blocked_directory);

		$language = $this->createMock(\phpbb\language\language::class);
		$language->expects(self::once())->method('lang')
			->with('FILESYSTEM_CANNOT_CREATE_DIRECTORY')->willReturn('Unable to create directory');
		$this->container->set('language', $language);

		try
		{
			$extension->enable_step(false);
			self::fail('Expected the extension to report the failed directory.');
		}
		catch (\phpbb\db\migration\exception $e)
		{
			self::assertSame('Unable to create directory (' . $blocked_directory . ')', $e->getMessage());
			self::assertSame(array('cached icon'), $this->cache->get(page::ICON_CACHE_KEY));
		}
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
