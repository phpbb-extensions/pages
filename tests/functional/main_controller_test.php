<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\tests\functional;

/**
* @group functional
*/
class main_controller_test extends pages_functional_base
{
	public function test_custom_icon_and_style_template_assets()
	{
		global $phpbb_root_path;

		$this->login();
		$this->admin_login();

		$name = uniqid('pages_fixture_');
		$style = $phpbb_root_path . 'styles/prosilver/';
		$images = $phpbb_root_path . 'images/pages/';
		$event = $phpbb_root_path . 'ext/phpbb/pages/styles/prosilver/template/event/phpbb_pages_after_page_content.html';
		$icons = array(
			"all/{$name}_png.png" => base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/XWQAAAAASUVORK5CYII='),
			"prosilver/{$name}_svg.svg" => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><path d="M0 0h16v16H0z"/></svg>',
			"prosilver/{$name}_gif.gif" => base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'),
		);
		$files = array(
			"{$style}template/$name.html" => <<<TWIG
{% INCLUDECSS '$name.css' %}
{% INCLUDEJS '$name.js' %}
{% INCLUDECSS '@phpbb_pages/pages_controller.css' %}
{% include 'overall_header.html' %}
{% include 'partial_$name.html' %}
<p>{{ PAGE_CONTENT }}</p>
{% EVENT phpbb_pages_after_page_content %}
{% include 'overall_footer.html' %}
TWIG
			,
			"{$style}template/partial_$name.html" => '<p>Custom style partial</p>',
			"{$style}theme/$name.css" => '.pages-content {}',
			"{$style}template/$name.js" => '/* Template script */',
			$event => '<p>Custom page event</p>',
		);
		foreach ($icons as $path => $contents)
		{
			$files[$images . $path] = $contents;
		}

		self::assertDirectoryExists($images . 'all');
		self::assertDirectoryExists($images . 'prosilver');
		foreach ($files as $path => $contents)
		{
			self::assertFileDoesNotExist($path);
		}
		try
		{
			foreach ($files as $path => $contents)
			{
				file_put_contents($path, $contents);
			}

			// Refresh the core template finder and Twig event cache for the new files.
			$this->purge_cache();

			$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}");
			self::submit($crawler->selectButton($this->lang('ACP_PAGES_ICON_CACHE_PURGE'))->form());
			foreach (array_keys($icons) as $path)
			{
				$route = substr(pathinfo($path, PATHINFO_FILENAME), strlen('pages_'));
				$this->create_page('Custom style asset', 'Custom page body', array(
					'page_route' => $route,
					'page_template' => "$name.html",
					'page_icon_font' => '',
				));
			}

			$route = substr($name, strlen('pages_')) . '_png';
			$crawler = self::request('GET', "index.php/{$route}?sid={$this->sid}");
			$body = $crawler->filter('#page-body')->text();
			self::assertStringContainsString('Custom style partial', $body);
			self::assertStringContainsString('Custom page body', $body);
			self::assertStringContainsString('Custom page event', $body);
			self::assertCount(1, $crawler->filter('link[href*="/theme/' . $name . '.css"]'));
			self::assertCount(1, $crawler->filter('link[href*="/phpbb/pages/styles/prosilver/theme/pages_controller.css"]'));
			self::assertCount(1, $crawler->filter('script[src*="/template/' . $name . '.js"]'));

			foreach ($icons as $path => $contents)
			{
				$route = substr(pathinfo($path, PATHINFO_FILENAME), strlen('pages_'));
				$link = $crawler->filter("#nav-main > .icon-page-{$route}");
				$extension = pathinfo($path, PATHINFO_EXTENSION);
				self::assertCount(1, $link->filter('.pages-link-icon'));
				self::assertCount(0, $link->filter('.icon, .fa-fw, [class^="fa-"], [class*=" fa-"]'));

				if ($extension !== 'svg')
				{
					$url = $link->filter('img')->attr('src');
				}
				else
				{
					$css = $link->filter('.pages-link-icon-mask')->attr('style');
					self::assertSame(1, preg_match("/(?:^|;\s*)mask-image: url\('([^']+)'\);/", $css, $matches));
					self::assertStringContainsString("-webkit-mask-image: url('{$matches[1]}');", $css);
					$url = preg_replace_callback('/\\\\([0-9a-f]{1,6})\s?/i', static function ($match) {
						return chr(hexdec($match[1]));
					}, $matches[1]);
				}

				$absolute_url = \GuzzleHttp\Psr7\UriResolver::resolve(
					new \GuzzleHttp\Psr7\Uri($crawler->getUri()),
					new \GuzzleHttp\Psr7\Uri($url)
				);
				self::assertSame(self::$root_url . 'images/pages/' . $path, (string) $absolute_url);
				self::request('GET', 'images/pages/' . $path, array(), false);
				self::assertSame(200, self::$client->getResponse()->getStatusCode());
				self::assertSame($contents, self::get_content());
			}
		}
		finally
		{
			(new \phpbb\filesystem\filesystem())->remove(array_keys($files));
			$this->purge_cache();
		}
	}

	/**
	 * Test Page appears in front end
	 *
	 * @return string $route
	 */
	public function test_display()
	{
		$this->login();
		$this->admin_login();

		$page_title = 'Front End Test Page';
		$page_content = 'This is a functional test page for the front end';
		$page_description = 'Functional test page description';

		// Create a page
		$route = $this->create_page($page_title, $page_content, [
			'page_title_switch' => 1,
			'page_description'	=> $page_description,
			'page_description_display' => "on",
		]);

		// Load the page
		$crawler = self::request('GET', "index.php/{$route}?sid={$this->sid}");

		// Assert the expected page exists
		self::assertStringContainsString($page_title, $crawler->filter('#page-body')->text());
		self::assertStringContainsString($page_content, $crawler->filter('#page-body')->text());

		// Assert the page title switch is working
		self::assertStringContainsString("$page_title - yourdomain.com", $crawler->filter('title')->text());

		// Assert the page's link appears
		$page_links = $crawler->filter('#nav-main i.fa-book-open')->count();
		self::assertGreaterThan(0, $page_links, 'No navbar page links found');

		// Assert the page's link is using the correct href route and title
		for ($i = 0; $i < $page_links; $i++)
		{
			$element = $crawler->filter('#nav-main i.fa-book-open')->eq($i);
			if (strpos($element->siblings()->first()->text(), $page_title) !== false)
			{
				$a = $element->closest('a');
				self::assertStringContainsString($route, $a->attr('href'));
				self::assertStringContainsString($page_description, $a->attr('title'));
				return $route;
			}
		}

		// If we did not find the page link, we fail
		self::fail('The page link could not be found in the navbar');

		return null;
	}

	/**
	 * Test Page appears when using legacy /page/route URL paths
	 *
	 * @param string $route
	 * @depends test_display
	 */
	public function test_display_legacy($route)
	{
		// Load the page
		$crawler = self::request('GET', "index.php/page/{$route}?sid={$this->sid}");

		// Assert the expected page exists
		self::assertStringContainsString('Front End Test Page', $crawler->filter('#page-body')->text());
	}

	/**
	 * Test each breadcrumb list maintains its own position sequence
	 */
	public function test_breadcrumb_positions()
	{
		$this->login();
		$this->admin_login();

		$this->create_page('First Breadcrumb Page', 'First breadcrumb page', array(
			'page_links' => array(3),
			'page_order' => 1,
		));
		$this->create_page('Second Breadcrumb Page', 'Second breadcrumb page', array(
			'page_links' => array(3),
			'page_order' => 2,
		));
		$this->create_page('Third Breadcrumb Page', 'Third breadcrumb page', array(
			'page_links' => array(4),
			'page_order' => 3,
		));
		$this->create_page('Fourth Breadcrumb Page', 'Fourth breadcrumb page', array(
			'page_links' => array(4),
			'page_order' => 4,
		));

		$crawler = self::request('GET', "index.php?sid={$this->sid}");
		$page_positions = $crawler->filter('#nav-breadcrumbs > li[data-skip-responsive] meta[itemprop="position"]')->each(function ($node) {
			return $node->filter('meta[itemprop="position"]')->each(function ($position) {
				return (int) $position->attr('content');
			});
		});
		$core_positions = $crawler->filter('#nav-breadcrumbs > li.breadcrumbs:not([data-skip-responsive]) meta[itemprop="position"]')->each(function ($node) {
			return (int) $node->attr('content');
		});

		self::assertSame(array(array(1), array(1), array(1), array(1)), $page_positions);
		self::assertSame(range(1, count($core_positions)), $core_positions);
	}
}
