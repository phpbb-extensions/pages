<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2026 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\tests\operators;

class page_operator_get_page_icon_test extends \phpbb_test_case
{
	/**
	* Verify icon directory and file format precedence, inheritance, and cache refresh.
	*/
	public function test_icon_resolution_and_cache_refresh()
	{
		$root = tempnam(sys_get_temp_dir(), 'pages-icons-');
		unlink($root);
		if (!mkdir($root) && !is_dir($root))
		{
			$this->fail(sprintf('Directory "%s" was not created', $root));
		}

		try
		{
			foreach (array('child', 'parent', 'prosilver', 'unrelated') as $style)
			{
				if (!mkdir("$root/styles/$style/theme/images", 0777, true) && !is_dir("$root/styles/$style/theme/images"))
				{
					$this->fail(sprintf('Directory "%s" was not created', "$root/styles/$style/theme/images"));
				}
			}

			$files = array(
				'child' => array('override.gif', 'svg.svg', 'svg.png', 'svg.gif', 'png.png', 'png.gif', 'unsupported.webp'),
				'parent' => array('inherited.png'),
				'prosilver' => array('override.svg', 'inherited.svg', 'ancestor.gif'),
				'unrelated' => array('missing.svg'),
			);
			foreach ($files as $style => $names)
			{
				foreach ($names as $name)
				{
					touch("$root/styles/$style/theme/images/pages_$name");
				}
			}

			$assets = new \phpbb\pages\storage\icon_storage($root . '/');
			$assets->create_directories(new \phpbb\filesystem\filesystem(), array('child', 'parent'));
			touch("$root/images/pages/all/pages_override.svg");
			touch("$root/images/pages/all/pages_png.svg");
			touch("$root/images/pages/parent/pages_inherited.gif");
			touch("$root/images/pages/child/pages_inherited.png");
			touch("$root/images/pages/prosilver/pages_ancestor.svg");

			$cache = new \phpbb_mock_cache(array('_pages_icons' => array()));
			$user = $this->createMock(\phpbb\user::class);
			$user->style = array(
				'style_path' => 'child',
				'style_parent_id' => 2,
				'style_parent_tree' => 'prosilver/parent',
			);
			$arguments = array(
				$cache,
				$this->createMock(\Symfony\Component\DependencyInjection\ContainerInterface::class),
				$this->createMock(\phpbb\db\driver\driver_interface::class),
				new \phpbb_mock_extension_manager($root . '/'),
				$assets,
				$user,
				'phpbb_pages',
				'phpbb_pages_links',
				'phpbb_pages_pages_links'
			);
			$operator = new \phpbb\pages\operators\page(...$arguments);

			self::assertSame('images/pages/all/pages_override.svg', $operator->get_page_icon_path('override'));
			self::assertSame('styles/child/theme/images/pages_svg.svg', $operator->get_page_icon_path('svg'));
			self::assertSame('images/pages/all/pages_png.svg', $operator->get_page_icon_path('png'));
			self::assertSame('images/pages/child/pages_inherited.png', $operator->get_page_icon_path('inherited'));
			self::assertSame('images/pages/prosilver/pages_ancestor.svg', $operator->get_page_icon_path('ancestor'));
			self::assertSame('', $operator->get_page_icon_path('unsupported'));
			self::assertSame('', $operator->get_page_icon_path('missing'));
			$styles = array(
				array('style_name' => 'Child &amp; Co') + $user->style,
				array('style_name' => 'Parent', 'style_path' => 'parent', 'style_parent_id' => 1, 'style_parent_tree' => 'prosilver'),
				array('style_name' => 'prosilver', 'style_path' => 'prosilver', 'style_parent_id' => 0),
				array('style_name' => 'Unrelated', 'style_path' => 'unrelated', 'style_parent_id' => 0),
			);
			$previews = $operator->get_page_icon_styles($styles);
			self::assertSame(array(
				'images/pages/all/pages_override.svg' => array('Child & Co', 'Parent', 'prosilver', 'Unrelated'),
			), $previews['override']);
			self::assertSame(array(
				'images/pages/child/pages_inherited.png' => array('Child & Co'),
				'images/pages/parent/pages_inherited.gif' => array('Parent'),
				'styles/prosilver/theme/images/pages_inherited.svg' => array('prosilver'),
				'' => array('Unrelated'),
			), $previews['inherited']);
			self::assertSame(array(
				'images/pages/prosilver/pages_ancestor.svg' => array('Child & Co', 'Parent', 'prosilver'),
				'' => array('Unrelated'),
			), $previews['ancestor']);
			self::assertSame(array(
				'' => array('Child & Co', 'Parent', 'prosilver'),
				'styles/unrelated/theme/images/pages_missing.svg' => array('Unrelated'),
			), $previews['missing']);
			self::assertArrayNotHasKey('missing', $operator->get_page_icon_styles(array_slice($styles, 0, 3)));
			self::assertArrayNotHasKey('unsupported', $previews);
			self::assertSame('pages_override.gif', $operator->get_page_icon('override'));
			self::assertSame('', $operator->get_page_icon('ancestor'));

			touch("$root/images/pages/parent/pages_inherited.svg");
			unlink("$root/images/pages/child/pages_inherited.png");
			unlink("$root/images/pages/all/pages_override.svg");
			self::assertSame('images/pages/child/pages_inherited.png', $operator->get_page_icon_path('inherited'));
			$cache->destroy(\phpbb\pages\operators\page::ICON_CACHE_KEY);
			$operator = new \phpbb\pages\operators\page(...$arguments);
			self::assertSame('images/pages/parent/pages_inherited.svg', $operator->get_page_icon_path('inherited'));
			self::assertSame('styles/child/theme/images/pages_override.gif', $operator->get_page_icon_path('override'));
			self::assertSame('pages_override.gif', $operator->get_page_icon('override'));

			$assets->create_directories(new \phpbb\filesystem\filesystem(), array('child', 'parent', 'new_style'));
			self::assertDirectoryExists("$root/images/pages/new_style");
			self::assertFileExists("$root/images/pages/parent/pages_inherited.svg");
			touch("$root/images/pages/all/pages_template.html");
			self::assertArrayNotHasKey('images/pages/all/pages_template.html', $assets->get_icons());

			if (DIRECTORY_SEPARATOR === '/')
			{
				symlink("$root/styles/child/theme/images", "$root/images/pages/linked");
				symlink("$root/styles/child/theme/images/pages_override.gif", "$root/images/pages/all/pages_linked.gif");
				self::assertArrayNotHasKey('images/pages/linked/pages_override.gif', $assets->get_icons());
				self::assertArrayNotHasKey('images/pages/all/pages_linked.gif', $assets->get_icons());
			}
		}
		finally
		{
			(new \phpbb\filesystem\filesystem())->remove($root);
		}
	}
}
