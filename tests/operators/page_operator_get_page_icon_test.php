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

class page_operator_get_page_icon_test extends \phpbb_test_case
{
	public function test_icon_resolution_and_cache_refresh()
	{
		$root = tempnam(sys_get_temp_dir(), 'pages-icons-');
		unlink($root);
		mkdir($root);

		try
		{
			foreach (array('child', 'parent', 'prosilver', 'unrelated') as $style)
			{
				mkdir("$root/styles/$style/theme/images", 0777, true);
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
				$user,
				'phpbb_pages',
				'phpbb_pages_links',
				'phpbb_pages_pages_links'
			);
			$operator = new \phpbb\pages\operators\page(...$arguments);

			self::assertSame('styles/child/theme/images/pages_override.gif', $operator->get_page_icon_path('override'));
			self::assertSame('styles/child/theme/images/pages_svg.svg', $operator->get_page_icon_path('svg'));
			self::assertSame('styles/child/theme/images/pages_png.png', $operator->get_page_icon_path('png'));
			self::assertSame('styles/parent/theme/images/pages_inherited.png', $operator->get_page_icon_path('inherited'));
			self::assertSame('styles/prosilver/theme/images/pages_ancestor.gif', $operator->get_page_icon_path('ancestor'));
			self::assertSame('', $operator->get_page_icon_path('unsupported'));
			self::assertSame('', $operator->get_page_icon_path('missing'));
			self::assertSame('pages_override.gif', $operator->get_page_icon('override'));
			self::assertSame('', $operator->get_page_icon('ancestor'));

			touch("$root/styles/child/theme/images/pages_inherited.svg");
			unlink("$root/styles/child/theme/images/pages_override.gif");
			self::assertSame('styles/parent/theme/images/pages_inherited.png', $operator->get_page_icon_path('inherited'));
			$cache->destroy(\phpbb\pages\operators\page::ICON_CACHE_KEY);
			$operator = new \phpbb\pages\operators\page(...$arguments);
			self::assertSame('styles/child/theme/images/pages_inherited.svg', $operator->get_page_icon_path('inherited'));
			self::assertSame('styles/prosilver/theme/images/pages_override.svg', $operator->get_page_icon_path('override'));
			self::assertSame('', $operator->get_page_icon('override'));
		}
		finally
		{
			(new \phpbb\filesystem\filesystem())->remove($root);
		}
	}
}
