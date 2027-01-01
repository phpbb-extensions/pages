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

use PHPUnit\Framework\Attributes\Depends;
use PHPUnit\Framework\Attributes\Group;

#[Group('functional')]
class main_controller_test extends pages_functional_base
{
	/**
	* Verify style-specific template fallback and logging of loader details without exposing them to visitors.
	*/
	public function test_template_fallback_is_per_style_and_loader_errors_are_private()
	{
		global $phpbb_root_path;

		$this->login();
		$this->admin_login();
		$style_path = uniqid('pages_template_style_');
		$style_name = $style_path . ' & template';
		$style_dir = $phpbb_root_path . 'styles/' . $style_path;
		$template_dir = $style_dir . '/template';
		$template = 'pages_visitor_style.html';
		$broken_template = 'pages_visitor_broken.html';
		$error_template = 'message_body.html';
		self::assertTrue(mkdir($template_dir, 0777, true));

		try
		{
			file_put_contents($template_dir . '/' . $template, "{% include 'overall_header.html' %}<p class=\"visitor-template\">{{ PAGE_CONTENT }}</p>{% include 'overall_footer.html' %}");
			file_put_contents($template_dir . '/' . $broken_template, "{% include 'pages_fixture_missing_partial.html' %}");

			$result = $this->db->sql_query("SELECT style_id FROM " . STYLES_TABLE . " WHERE style_path = 'prosilver'");
			$parent_id = (int) $this->db->sql_fetchfield('style_id', false, $result);
			$this->db->sql_freeresult($result);
			$this->db->sql_query('INSERT INTO ' . STYLES_TABLE . ' ' . $this->db->sql_build_array('INSERT', array(
				'style_name' => htmlspecialchars($style_name, ENT_COMPAT),
				'style_path' => $style_path,
				'style_active' => 1,
				'style_parent_id' => $parent_id,
				'style_parent_tree' => 'prosilver',
			)));
			$style_id = (int) $this->db->sql_nextid();

			$content = 'Same page on both styles';
			$route = $this->create_page('Visitor style fallback', $content, array('page_template' => $template));
			$crawler = self::request('GET', "index.php/{$route}?sid={$this->sid}");
			self::assertSame($content, trim($crawler->filter('.pages-content')->text()));

			$crawler = self::request('GET', "index.php/{$route}?style={$style_id}&sid={$this->sid}");
			self::assertSame($content, trim($crawler->filter('.visitor-template')->text()));

			$route = $this->create_page('Visitor with missing partial', $content, array('page_template' => $broken_template));
			$error_url = "index.php/{$route}?style={$style_id}&sid={$this->sid}";
			$crawler = self::request('GET', $error_url, array(), false);
			self::assert_response_html(500);
			self::assertSame($this->lang('PAGE_RENDER_UNAVAILABLE'), trim($crawler->filter('#message p')->text()));
			self::assertStringNotContainsString('pages_fixture_missing_partial.html', self::get_content());
			self::assertStringNotContainsString(realpath($style_dir), self::get_content());

			file_put_contents($template_dir . '/' . $error_template, "{% include 'pages_fixture_missing_error_partial.html' %}");
			self::request('GET', $error_url, array(), false);
			self::assertSame(500, self::$client->getResponse()->getStatusCode());
			self::assertSame($this->lang('PAGE_RENDER_UNAVAILABLE'), self::get_content());

			$crawler = self::request('GET', "adm/index.php?i=acp_logs&mode=critical&sid={$this->sid}");
			$log = $crawler->filter('#main')->text();
			self::assertStringContainsString('Page template error', $log);
			self::assertStringContainsString($route, $log);
			self::assertStringContainsString($broken_template, $log);
			self::assertStringContainsString($style_name, $log);
			self::assertStringContainsString('pages_fixture_missing_partial.html', $log);
		}
		finally
		{
			if (isset($style_id))
			{
				$this->db->sql_query('DELETE FROM ' . STYLES_TABLE . ' WHERE style_id = ' . $style_id);
			}
			foreach (array($template, $broken_template, $error_template) as $filename)
			{
				if (is_file($template_dir . '/' . $filename))
				{
					unlink($template_dir . '/' . $filename);
				}
			}
			rmdir($template_dir);
			rmdir($style_dir);
		}
	}

	/**
	* Verify that the public page and navigation use the custom template and icon assets.
	*/
	public function test_custom_icon_and_style_template_assets()
	{
		global $phpbb_root_path;

		$this->login();
		$this->admin_login();

		$name = uniqid('pages_fixture_');
		$route_prefix = substr($name, strlen('pages_'));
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

			$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}&q=" . rawurlencode($route_prefix));
			foreach (array_keys($icons) as $path)
			{
				if (pathinfo($path, PATHINFO_EXTENSION) === 'svg')
				{
					self::assertCount(1, $crawler->filter('.pages-page-title > .pages-link-icon:first-child > .pages-link-icon-mask'));
				}
				else
				{
					self::assertCount(1, $crawler->filter('.pages-page-title > .pages-link-icon:first-child > img[src$="images/pages/' . $path . '"]'));
				}
			}

			$route = $route_prefix . '_png';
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
	 */
	#[Depends('test_display')]
	public function test_display_legacy($route)
	{
		// Load the page
		$crawler = self::request('GET', "index.php/page/{$route}?sid={$this->sid}");

		// Assert the expected page exists
		self::assertStringContainsString('Front End Test Page', $crawler->filter('#page-body')->text());
	}

	/**
	 * Test breadcrumb list positions and shortcut group dividers
	 */
	public function test_breadcrumb_positions()
	{
		$this->login();
		$this->admin_login();

		$this->create_page('First Breadcrumb Page', 'First breadcrumb page', array(
			'page_links' => array(3),
		));
		$route = $this->create_page('Second Breadcrumb Page', 'Second breadcrumb page', array(
			'page_links' => array(3),
		));
		$this->create_page('Third Breadcrumb Page', 'Third breadcrumb page', array(
			'page_links' => array(4),
		));
		$this->create_page('Fourth Breadcrumb Page', 'Fourth breadcrumb page', array(
			'page_links' => array(4),
		));

		$crawler = self::request('GET', "index.php/{$route}?sid={$this->sid}");
		$shortcuts = $crawler->filter('#nav-breadcrumbs > li.breadcrumbs[data-skip-responsive]');
		$page_positions = $shortcuts->each(function ($node) {
			return $node->filter('meta[itemprop="position"]')->each(function ($position) {
				return (int) $position->attr('content');
			});
		});
		$core_positions = $crawler->filter('#nav-breadcrumbs > li.breadcrumbs:not([data-skip-responsive]) meta[itemprop="position"]')->each(function ($node) {
			return (int) $node->attr('content');
		});

		self::assertSame(array(array(1), array(1), array(1), array(1)), $page_positions);
		self::assertSame(range(1, count($core_positions)), $core_positions);

		self::assertSame(1, $shortcuts->filter('.pages-breadcrumb-divider-after')->count());
		self::assertSame(1, $shortcuts->filter('.pages-breadcrumb-divider-before')->count());
		self::assertStringContainsString('Second Breadcrumb Page', $shortcuts->filter('.pages-breadcrumb-divider-after')->text());
		self::assertStringContainsString('Third Breadcrumb Page', $shortcuts->filter('.pages-breadcrumb-divider-before')->text());
		self::assertSame('Second Breadcrumb Page', $crawler->filter('#nav-breadcrumbs > li.breadcrumbs:not([data-skip-responsive]) .crumb')->last()->text());
	}

	public function test_policy_footer_links()
	{
		$crawler = self::request('GET', 'index.php');
		self::assertCount(0, $crawler->filter('.pages-policy-links'));

		$this->login();
		$this->admin_login();
		$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&action=add&sid={$this->sid}");
		self::assertSame(array('Navigation bar', 'Quick links', 'Footer'), $crawler->filter('#page_links .pages-link-group-title')->each(function ($title) {
			return $title->text();
		}));
		self::assertSame(array(
			array('Before FAQ', 'After FAQ', 'Before breadcrumbs', 'After breadcrumbs'),
			array('Top of menu', 'Bottom of menu'),
			array('Before time zone', 'After time zone', 'Before team link', 'After team link', 'Before copyright', 'After copyright'),
		), $crawler->filter('#page_links .pages-link-group')->each(function ($group) {
			return $group->filter('label')->each(function ($label) {
				return trim($label->text());
			});
		}));
		$locations = $crawler->filter('#page_links label')->each(function ($label) {
			return array('label' => trim($label->text()), 'id' => (int) $label->filter('input')->attr('value'));
		});
		$location_ids = array_column($locations, 'id', 'label');
		$above_copyright = $this->lang('ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_BEFORE');
		$above_privacy = $this->lang('ACP_PAGES_LINK_OPTION_FOOTER_COPYRIGHT_AFTER');
		self::assertArrayHasKey($above_copyright, $location_ids);
		self::assertArrayHasKey($above_privacy, $location_ids);

		$route = $this->create_page('Community Guidelines', 'Public guidelines', array(
			'page_links' => array($location_ids[$above_copyright], $location_ids[$above_privacy], $location_ids[$this->lang('ACP_PAGES_LINK_OPTION_NAV_BAR_LINKS_BEFORE')]),
			'page_icon_font' => 'book',
		));
		$this->create_page('Member Guidelines', 'Member guidelines', array(
			'page_links' => array($location_ids[$above_privacy]),
			'page_guest_display' => 0,
		));

		$crawler = self::request('GET', "index.php?sid={$this->sid}");
		$rows = $crawler->filter('#page-footer .pages-policy-links');
		self::assertCount(2, $rows);
		self::assertSame('Community Guidelines', $rows->first()->filter('.footer-link-text')->text());
		self::assertCount(1, $rows->first()->filter('a'));
		self::assertCount(1, $crawler->filter('.pages-policy-links:first-child + .footer-row .footer-copyright'));
		$links = $rows->last()->filter('a');
		self::assertSame(array('Community Guidelines', 'Member Guidelines'), $links->each(function ($link) {
			return $link->filter('.footer-link-text')->text();
		}));
		self::assertStringContainsString($route, $links->first()->attr('href'));
		self::assertCount(0, $rows->filter('.icon, .pages-link-icon'));
		self::assertCount(1, $crawler->filter('#nav-main > li > a > .fa-book'));
		self::assertCount(1, $crawler->filter('.pages-policy-links > span[aria-hidden="true"]'));
		self::assertSame(array('Privacy', 'Terms'), $crawler->filter('.pages-policy-links + .footer-row .footer-link-text')->each(function ($link) {
			return $link->text();
		}));

		$this->logout();
		$crawler = self::request('GET', 'index.php');
		$links = $crawler->filter('.pages-policy-links a .footer-link-text');
		self::assertSame(array('Community Guidelines', 'Community Guidelines'), $links->each(function ($link) {
			return $link->text();
		}));
		self::assertCount(0, $crawler->filter('.pages-policy-links > span[aria-hidden="true"]'));
	}
}
