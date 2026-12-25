<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\storage;

use phpbb\filesystem\exception\filesystem_exception;
use phpbb\filesystem\filesystem_interface;

class icon_storage
{
	public const DIRECTORY = 'images/pages';
	public const EXTENSIONS = array('svg', 'png', 'gif');

	/** @var string */
	private $root;

	/**
	 * Resolve the page icon storage directory for this board.
	 *
	 * @param string $root_path Board root path with a trailing slash
	 */
	public function __construct($root_path)
	{
		$this->root = $root_path . self::DIRECTORY;
	}

	/**
	 * @param filesystem_interface $filesystem
	 * @param array $styles
	 * @return void
	 */
	public function create_directories(filesystem_interface $filesystem, array $styles)
	{
		$directories = array($this->root);
		foreach (array_unique(array_merge(array('all', 'prosilver'), $styles)) as $style)
		{
			if ($this->is_path_component($style))
			{
				$directories[] = $this->root . '/' . $style;
			}
		}

		foreach ($directories as $directory)
		{
			if (is_link($directory))
			{
				throw new filesystem_exception('FILESYSTEM_CANNOT_CREATE_DIRECTORY', $directory);
			}

			try
			{
				$filesystem->mkdir($directory);
			}
			catch (filesystem_exception $e)
			{
				throw new filesystem_exception($e->getMessage(), $directory, array(), $e);
			}

			$index = $directory . '/index.htm';
			if (!file_exists($index) && !is_link($index))
			{
				$filesystem->touch($index);
			}
		}
	}

	/**
	 * Return board-relative file paths in the same format as the phpBB finder.
	 *
	 * @return array
	 */
	public function get_icons()
	{
		$paths = array();
		if (!is_dir($this->root) || is_link($this->root) || !is_readable($this->root))
		{
			return $paths;
		}

		foreach (new \FilesystemIterator($this->root) as $folder)
		{
			if (!$folder->isDir() || $folder->isLink() || !$folder->isReadable() || !$this->is_path_component($folder->getFilename()))
			{
				continue;
			}

			foreach (new \FilesystemIterator($folder->getPathname()) as $entry)
			{
				$filename = $entry->getFilename();
				if (!$entry->isLink() && $entry->isFile() && $entry->isReadable()
					&& $this->is_path_component($filename) && strpos($filename, 'pages_') === 0
					&& in_array(pathinfo($filename, PATHINFO_EXTENSION), self::EXTENSIONS, true))
				{
					$paths[self::DIRECTORY . '/' . $folder->getFilename() . '/' . $filename] = 'phpbb/pages';
				}
			}
		}

		return $paths;
	}

	/**
	 * Check whether a style or icon name is a single, non-hidden path component.
	 *
	 * @param string $name Directory or file name
	 * @return bool
	 */
	private function is_path_component($name)
	{
		return $name !== '' && $name[0] !== '.' && !preg_match('~[/\\\\:\x00-\x1f\x7f]~', $name);
	}
}
