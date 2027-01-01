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

use PHPUnit\Framework\Attributes\Group;

#[Group('functional')]
class admin_controller_test extends pages_functional_base
{
	/**
	* Test setup
	*/
	protected function setUp(): void
	{
		parent::setUp();
		$this->login();
		$this->admin_login();
	}

	/**
	* Test Pages ACP module appears
	*/
	public function test_acp_module()
	{
		// Load Pages ACP page
		$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}");

		// Assert Pages module appears in sidebar
		$this->assertContainsLang('ACP_PAGES', $crawler->filter('.menu-block')->text());
		$this->assertContainsLang('ACP_PAGES_MANAGE', $crawler->filter('#activemenu')->text());

		// Assert Pages display appears
		$this->assertContainsLang('ACP_PAGES_EMPTY', $crawler->filter('#main')->text());
		$this->assertContainsLang('ACP_PAGES_MANAGE', $crawler->filter('#main')->text());
		$cache_panel = $crawler->filter('#main #pages_purge_icons');
		$this->assertContainsLang('ACP_PAGES_ICON_CACHE', $cache_panel->filter('h2')->text());
	}

	/**
	* Test Pages ACP icon cache purge
	*/
	public function test_acp_purge_icons()
	{
		global $phpbb_root_path;

		// Let the web server create the cache file. On Windows, PHPUnit and IIS
		// run as different users, so IIS cannot reliably delete a CLI-created file.
		$route = $this->create_page('Icon Cache Test Page', 'Icon cache test page', array('page_icon_font' => ''));
		self::request('GET', 'index.php');

		$cache = $this->get_cache_driver();
		$cache_key = \phpbb\pages\operators\page::ICON_CACHE_KEY;
		$cached_icons = $cache->get($cache_key);
		self::assertIsArray($cached_icons);

		$icon = "images/pages/all/pages_{$route}.gif";
		$path = $phpbb_root_path . $icon;
		self::assertArrayNotHasKey($icon, $cached_icons);
		self::assertFileDoesNotExist($path);
		file_put_contents($path, base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7'));

		try
		{
			// A request without a valid form key must not purge the icon cache.
			$crawler = self::request('POST', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&action=purge_icons&sid={$this->sid}");
			$this->assertContainsLang('FORM_INVALID', $crawler->filter('.errorbox')->text());
			$cache->unload();
			$cache->load();
			self::assertSame($cached_icons, $cache->get($cache_key));

			// Manage Pages rebuilds the icon cache as it renders the refreshed list.
			$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}");
			$form = $crawler->selectButton($this->lang('ACP_PAGES_ICON_CACHE_PURGE'))->form();
			$crawler = self::submit($form);
			$cache->unload();
			$cache->load();
			self::assertArrayHasKey($icon, $cache->get($cache_key));
			self::assertCount(1, $crawler->filter('.pages-page-title img[src$="' . $icon . '"]'));
		}
		finally
		{
			unlink($path);
		}
	}

	/**
	* Test Pages ACP Create Page
	*/
	public function test_acp_create()
	{
		// Load Pages ACP page
		$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}");

		// Jump to the create page
		$create_link = $crawler->selectLink($this->lang('ACP_PAGES_CREATE_PAGE'));
		self::assertCount(1, $create_link->filter('.fa-plus[aria-hidden="true"]'));
		$crawler = self::$client->click($create_link->link());
		$this->assertContainsLang('ACP_PAGES_CREATE_PAGE', $crawler->filter('#main h1')->text());
		$this->assertContainsLang('ACP_PAGES_CUSTOM_ICON', $crawler->filter('.pages-icon-picker ~ details > summary')->text());
		$icon_field = $crawler->filter('#page_icon_font[role="combobox"]');
		$suggestions = $crawler->filter('[role="listbox"]#' . $icon_field->attr('aria-controls'));
		self::assertSame(1, $suggestions->count());
		self::assertSame('false', $icon_field->attr('aria-expanded'));
		$stylesheets = $crawler->filter('head link[rel="stylesheet"]')->extract(array('href'));
		self::assertContains($suggestions->attr('data-stylesheet'), $stylesheets);
		self::assertSame(1, $crawler->filter('link[rel="stylesheet"][href*="/css/pages_acp.css"]')->count());
		self::assertSame(0, $crawler->filter('input[name="page_order"]')->count());

		// Confirm error when submitting without required field data
		$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
		$crawler = self::submit($form, array('page_route' => 'invalid "route"'));
		self::assertGreaterThan(0, $crawler->filter('.pages-notice-error[role=alert]')->count());
		self::assertStringContainsString($this->lang('ACP_PAGES_FORM_TITLE') . $this->lang('COLON') . ' ' . $this->lang('ACP_PAGES_VALIDATION_REQUIRED'), $crawler->text());
		self::assertSame('invalid "route"', $crawler->filter('#page_route')->attr('value'));

		// Create page
		$page_title = 'Functional 😀 中文 Кириллица Page';
		$route = $this->create_page($page_title, 'This is a functional test page', array('page_icon_font' => 'star'));

		// Confirm new page appears in Pages list
		$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}");
		$filters = $crawler->selectButton($this->lang('ACP_PAGES_FILTER'))->form();
		$query = '😀 中文 кириллица';
		$crawler = self::submit($filters, array('q' => $query, 'status' => 'published'));
		self::assertSame('POST', self::$client->getInternalRequest()->getMethod());
		self::assertSame($query, $crawler->filter('input[name="q"]')->attr('value'));
		self::assertCount(1, $crawler->filter('.pages-page-title'));
		self::assertSame('published', $crawler->filter('select[name="status"] option[selected]')->attr('value'));
		$title = $crawler->filterXPath('//tr[td/code = "' . $route . '"]')->filter('.pages-page-title');
		self::assertSame($page_title, $title->text());
		$icon = $title->children()->first();
		self::assertContains('fa-star', explode(' ', $icon->attr('class')));
		self::assertSame('true', $icon->attr('aria-hidden'));

		// Confirm the log entry has been added correctly
		$crawler = self::request('GET', "adm/index.php?i=acp_logs&mode=admin&sid={$this->sid}");
		self::assertStringContainsString(strip_tags($this->lang('ACP_PAGES_ADDED_LOG', $page_title)), $crawler->text());
	}

	/**
	* Verify the field length limit and server rejection when a POST bypasses it.
	*/
	public function test_acp_search_rejects_an_oversized_post_query()
	{
		$query = str_repeat('漢', 1000);
		$this->create_page('Long CJK search sample', $query);

		$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}");
		self::assertSame('160', $crawler->filter('input[name="q"]')->attr('maxlength'));
		$filters = $crawler->selectButton($this->lang('ACP_PAGES_FILTER'))->form();
		$crawler = self::submit($filters, array('q' => $query));

		self::assertSame('POST', self::$client->getInternalRequest()->getMethod());
		$this->assertContainsLang('ACP_PAGES_SEARCH_QUERY_TOO_LONG', $crawler->filter('.pages-notice-error[role=alert]')->text());
		self::assertSame($query, $crawler->filter('input[name="q"]')->attr('value'));
		self::assertCount(0, $crawler->filter('.pages-page-title, .pages-table-pagination'));
	}

	/**
	* Verify that saving the order at one location changes its public links independently.
	*/
	public function test_acp_order_page_links_by_location()
	{
		$first = 'First ordered page';
		$second = 'Second ordered page';
		$this->create_page($first, 'First page content', array('page_links' => array(1, 2), 'page_icon_font' => 'star'));
		$this->create_page($second, 'Second page content', array('page_links' => array(1, 2), 'page_icon_font' => ''));

		/**
		* Read the page titles in the order shown by the ACP.
		*/
		$managed_titles = static function ($crawler) {
			return $crawler->filter('#pages_order_links .pages-page-title > span:last-child')->each(static function ($node) {
				return $node->text();
			});
		};

		/**
		* Read the two test page titles in public navigation order.
		*/
		$public_titles = static function ($crawler) use ($first, $second) {
			$titles = $crawler->filter('#nav-main > li > a > span:last-child')->each(static function ($node) {
				return $node->text();
			});
			return array_values(array_intersect($titles, array($first, $second)));
		};
		$index = "index.php?sid={$this->sid}";
		self::assertSame(array($first, $second, $first, $second), $public_titles(self::request('GET', $index)));

		$manage_url = "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}";
		$crawler = self::request('GET', $manage_url);
		$order_button = $crawler->selectLink($this->lang('ACP_PAGES_ORDER_LINKS'));
		self::assertCount(1, $order_button->filter('.fa-arrow-down-short-wide[aria-hidden="true"]'));
		$order_link = $order_button->link();
		$crawler = self::$client->click($order_link);
		self::assertSame(array($first, $second), $managed_titles($crawler));
		self::assertSame($first, $crawler->filter('#pages_order_links .pages-page-title > .fa-star[aria-hidden="true"]:first-child + span')->text());
		self::assertSame($second, $crawler->filter('#pages_order_links .pages-page-title > .pages-link-icon[aria-hidden="true"]:first-child + span')->text());
		self::assertSame(1, $crawler->filter('input[type="submit"][name="save_order"][disabled]')->count());
		self::assertSame(2, $crawler->filter('#pages_order_links .actions .acp-icon-move-up')->count());
		self::assertSame(2, $crawler->filter('#pages_order_links .actions .acp-icon-move-down')->count());
		self::assertSame(1, $crawler->filter('script[src*="/js/order_links.js"]')->count());

		$form = $crawler->filter('button[name="move_up"]:not([disabled])')->form();
		$crawler = self::submit($form);
		self::assertSame(array($second, $first), $managed_titles($crawler));
		self::assertSame(array($first, $second, $first, $second), $public_titles(self::request('GET', $index)));

		$form = $crawler->filter('button[name="move_down"]:not([disabled])')->form();
		$crawler = self::submit($form);
		self::assertSame(array($first, $second), $managed_titles($crawler));

		$form = $crawler->filter('button[name="move_down"]:not([disabled])')->form();
		$crawler = self::submit($form);
		$crawler = self::submit($crawler->filter('input[type="submit"][name="save_order"]')->form(), array('form_token' => 'expired'));
		$this->assertContainsLang('FORM_INVALID', $crawler->filter('.errorbox')->text());
		self::assertSame(array($second, $first), $managed_titles($crawler));
		self::assertSame(array($first, $second, $first, $second), $public_titles(self::request('GET', $index)));

		$crawler = self::submit($crawler->filter('input[type="submit"][name="save_order"]')->form());
		$this->assertContainsLang('ACP_PAGES_ORDER_SAVED', $crawler->text());
		self::assertSame(array($second, $first, $first, $second), $public_titles(self::request('GET', $index)));

		$crawler = self::$client->click($order_link);
		$crawler = self::$client->click($crawler->selectLink($this->lang('NAV_BAR_LINKS_AFTER'))->link());
		self::assertSame($this->lang('NAV_BAR_LINKS_AFTER'), $crawler->filter('[aria-current="page"]')->text());
		self::assertSame(array($first, $second), array_values(array_intersect($managed_titles($crawler), array($first, $second))));
	}

	/**
	* Verify that clearing all link locations survives a failed validation and can be saved.
	*/
	public function test_acp_edit_preserves_cleared_link_locations_after_validation_error()
	{
		$route = $this->create_page('Clear page links', '<p>HTML content</p>', array(
			'parse_html' => true,
			'parse_bbcode' => false,
			'parse_magic_url' => false,
			'parse_smilies' => false,
		));
		$manage_url = "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}";
		$crawler = self::request('GET', $manage_url);
		$edit_link = $crawler->filterXPath('//tr[td/code = "' . $route . '"]')->filter('.pages-page-title')->link();
		$crawler = self::$client->click($edit_link);

		$saved_page_link = $crawler->filter('#add_edit_page a[rel="noopener"]');
		self::assertSame('_blank', $saved_page_link->attr('target'));
		$this->assertContainsLang('ACP_PAGES_VIEW_SAVED', $saved_page_link->text());
		self::assertSame('2', $crawler->filter('#page_links input[checked]')->attr('value'));
		self::assertSame(1, $crawler->filter('#pages-bbcode-toolbar[hidden]')->count());
		self::assertSame($this->lang('ON'), $crawler->filter('[data-parse-status="parse_html"]')->text());
		self::assertSame($this->lang('OFF'), $crawler->filter('[data-parse-status="parse_bbcode"]')->text());

		$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
		$crawler->filter('#page_links input')->each(static function ($checkbox, $index) use ($form) {
			$form['page_links[' . $index . ']']->untick();
		});
		$crawler = self::submit($form, array('page_route' => 'invalid route'));
		self::assertSame(1, $crawler->filter('.pages-notice-error[role=alert]')->count());
		self::assertSame('invalid route', $crawler->filter('#page_route')->attr('value'));
		self::assertSame(0, $crawler->filter('#page_links input[checked]')->count());

		$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
		$crawler = self::submit($form, array('page_route' => $route));
		$this->assertContainsLang('ACP_PAGES_EDIT_SUCCESS', $crawler->text());
		$crawler = self::$client->click($edit_link);
		self::assertSame(0, $crawler->filter('#page_links input[checked]')->count());
	}

	/**
	* Verify that editing a page preserves its missing template until an administrator chooses a replacement.
	*/
	public function test_acp_edit_keeps_missing_template_until_a_replacement_is_selected()
	{
		global $phpbb_root_path;

		$template = uniqid('pages_picker_') . '.html';
		$path = $phpbb_root_path . 'styles/prosilver/template/' . $template;
		self::assertFileDoesNotExist($path);
		file_put_contents($path, '<p>{{ PAGE_CONTENT }}</p>');

		try
		{
			$title = 'Template picker fixture';
			$route = $this->create_page($title, 'Page content', array('page_template' => $template));
			$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}");
			$edit_link = $crawler->filterXPath('//tr[td/code = "' . $route . '"]')->filter('.pages-page-title')->link();
			$crawler = self::$client->click($edit_link);
			self::assertSame($template, trim($crawler->filter('#page_template option[selected]')->text()));
			$this->assertContainsLang('ACP_PAGES_TEMPLATE_ALL_STYLES', $crawler->filter('#page-template-styles')->text());
			self::assertSame(0, $crawler->filter('#page-template-warning')->count());

			unlink($path);
			$crawler = self::$client->click($edit_link);
			$selected = $crawler->filter('#page_template option[selected]');
			self::assertSame($template, $selected->attr('value'));
			$this->assertContainsLang('ACP_PAGES_TEMPLATE_MISSING', $selected->text());
			self::assertSame(1, $crawler->filter('#page-template-styles p[hidden]')->count());
			$this->assertContainsLang('ACP_PAGES_TEMPLATE_SAVED_UNAVAILABLE', $crawler->filter('#page-template-warning')->text());

			$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
			$crawler = self::submit($form, array('page_title' => 'Updated template picker fixture'));
			$this->assertContainsLang('ACP_PAGES_EDIT_SUCCESS', $crawler->text());
			$crawler = self::$client->click($edit_link);
			$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
			self::assertSame($template, $form['page_template']->getValue());
			self::assertSame('Updated template picker fixture', $form['page_title']->getValue());

			$crawler = self::submit($form, array('page_template' => 'pages_default.html'));
			$this->assertContainsLang('ACP_PAGES_EDIT_SUCCESS', $crawler->text());
			$crawler = self::$client->click($edit_link);
			self::assertSame('pages_default.html', $crawler->filter('#page_template option[selected]')->attr('value'));
			self::assertSame(0, $crawler->filter('#page-template-warning')->count());
		}
		finally
		{
			if (is_file($path))
			{
				unlink($path);
			}
		}
	}

	/**
	* Test managing a stored route that now conflicts with phpBB
	*/
	public function test_acp_edit_stored_route_conflict()
	{
		$title = 'Legacy feed page';
		$route = $this->create_page($title, 'Legacy content');
		$other_title = 'Page with a free route';
		$this->create_page($other_title, 'Another page');

		// Simulate a route saved before the collision was checked.
		$this->db->sql_query('UPDATE ' . self::$config['table_prefix'] . "pages
			SET page_route = 'feed'
			WHERE page_route = '" . $this->db->sql_escape($route) . "'");

		$manage_url = "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}";
		$crawler = self::request('GET', $manage_url);
		self::assertStringContainsString($other_title, $crawler->filter('#main')->text());
		$row = $crawler->filterXPath('//tr[td/a/span[@class="pages-page-title-text"] = "Legacy feed page"]');
		self::assertSame('feed', $row->filter('td')->eq(2)->text());
		$edit_link = $row->filter('.pages-page-title')->link();

		$crawler = self::$client->click($edit_link);
		$this->assertContainsLang('ACP_PAGES_CUSTOM_ICON', $crawler->filter('.pages-icon-picker ~ details > summary')->text());
		$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
		self::assertSame('feed', $form['page_route']->getValue());
		$updated_title = 'Edited legacy feed page';
		$crawler = self::submit($form, array('page_title' => $updated_title));
		$this->assertContainsLang('ACP_PAGES_EDIT_SUCCESS', $crawler->text());

		$crawler = self::$client->click($edit_link);
		$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
		self::assertSame($updated_title, $form['page_title']->getValue());
		self::assertSame('feed', $form['page_route']->getValue());
		$crawler = self::submit($form, array('page_route' => $route));
		$this->assertContainsLang('ACP_PAGES_EDIT_SUCCESS', $crawler->text());

		$crawler = self::request('GET', 'index.php/' . $route);
		self::assertSame($updated_title, $crawler->filter('.pages-title')->text());
	}

	/**
	* Preview uses the draft's parser settings and leaves saved pages and links intact.
	*/
	public function test_acp_content_preview()
	{
		$route = $this->create_page('Preview fixture', 'Saved content');
		$acp = "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}";
		$crawler = self::request('GET', $acp . '&action=add');
		self::assertSame('', $crawler->filter('#pages-content-preview-frame')->attr('sandbox'));
		$tokens = array(
			'form_token' => $crawler->filter('input[name="form_token"]')->attr('value'),
			'creation_time' => $crawler->filter('input[name="creation_time"]')->attr('value'),
		);

		$db = $this->get_db();

		/**
		* Capture the page, link, and log rows to check for preview side effects.
		*
		* @return array
		*/
		$snapshot = static function () use ($db) {
			$tables = array('pages', 'pages_pages_links', 'log');
			$rows = array();
			foreach ($tables as $table)
			{
				$result = $db->sql_query('SELECT * FROM ' . self::$config['table_prefix'] . $table);
				$rows[$table] = $db->sql_fetchrowset($result);
				$db->sql_freeresult($result);
			}
			return $rows;
		};
		$before = $snapshot();
		$preview_url = $acp . '&action=preview';

		$emoji = '👍🏽 👩🏽‍💻 👨‍👩‍👧‍👦';
		$drafts = array(
			'parse_bbcode' => '[b]' . $emoji . '[/b] :)',
			'parse_markdown' => '**' . $emoji . "**\n\nhttps://example.com\n\n:)",
		);
		foreach ($drafts as $parser => $draft)
		{
			self::request('POST', $preview_url, array('page_content' => $draft, $parser => 'on', 'parse_magic_url' => 'on', 'parse_smilies' => 'on') + $tokens, false);
			$response = json_decode(self::get_content(), true);
			self::assertTrue($response['success'] ?? false, $parser);
			$rendered = new \Symfony\Component\DomCrawler\Crawler($response['content']);
			$rendered->filter('img.emoji')->each(static function ($image) {
				$node = $image->getNode(0);
				$node->parentNode->replaceChild($node->ownerDocument->createTextNode($node->getAttribute('alt')), $node);
			});
			self::assertSame($emoji, $rendered->filter('strong')->text(), $parser);
			self::assertContains($rendered->filter('img.smilies')->attr('src'), $response['smilies'], $parser);
			if ($parser === 'parse_markdown')
			{
				self::assertStringContainsString('href="https://example.com"', $response['content']);
			}
		}
		foreach ($response['smilies'] as $smiley)
		{
			self::assertMatchesRegularExpression('#/images/smilies/[^/]+$#', $smiley);
		}

		self::request('POST', $preview_url, array('page_content' => '<em>Draft HTML</em>', 'parse_html' => 'on', 'parse_markdown' => 'on') + $tokens, false);
		self::assertSame('<em>Draft HTML</em>', json_decode(self::get_content(), true)['content']);

		self::request('POST', $preview_url, array('page_content' => '[b]Draft[/b]', 'form_token' => 'invalid') + $tokens, false);
		self::assertFalse(json_decode(self::get_content(), true)['success']);
		self::request('GET', $preview_url . '&' . http_build_query($tokens), array(), false);
		self::assertFalse(json_decode(self::get_content(), true)['success']);

		self::assertSame($before, $snapshot());
		$crawler = self::request('GET', 'index.php/' . $route);
		self::assertSame('Saved content', trim($crawler->filter('.content')->text()));

		self::request('POST', $preview_url, array('page_content' => str_repeat('x', 256 * 1024 + 1)) + $tokens, false);
		$response = json_decode(self::get_content(), true);
		self::assertFalse($response['success']);
		self::assertSame($this->lang('ACP_PAGES_PREVIEW_TOO_LARGE', 256), $response['message']);
		self::assertArrayNotHasKey('content', $response);

		$this->logout();
		self::request('POST', $preview_url, array('page_content' => 'Unauthorized draft') + $tokens, false);
		$response = json_decode(self::get_content(), true);
		self::assertNotSame(true, $response['success'] ?? false);
		self::assertStringNotContainsString('Unauthorized draft', self::get_content());
	}

	/**
	* Test Markdown parsing is limited to opted-in Pages content
	*/
	public function test_acp_create_markdown()
	{
		$markdown_route = 'markdown-' . time();
		$this->create_page('Markdown Page', "# Heading\n\n**Strong text**", array(
			'page_route' => $markdown_route,
			'parse_markdown' => true,
		));

		$crawler = self::request('GET', "index.php/{$markdown_route}");
		self::assertSame('Heading', $crawler->filter('.content h1')->text());
		self::assertSame('Strong text', $crawler->filter('.content strong')->text());

		$plain_route = 'plain-' . time();
		$this->create_page('Plain Page', '**Plain text**', array(
			'page_route' => $plain_route,
			'parse_markdown' => false,
		));

		$crawler = self::request('GET', "index.php/{$plain_route}");
		self::assertSame(0, $crawler->filter('.content strong')->count());
		self::assertStringContainsString('**Plain text**', $crawler->filter('.content')->text());

		// Pages Markdown formatter must not change regular forum post storage
		$post_text = "**Forum text**\n\nSecond paragraph";
		$post = $this->create_topic(2, 'Pages Markdown Isolation', $post_text);
		$result = $this->db->sql_query('SELECT post_text
			FROM ' . POSTS_TABLE . '
			WHERE post_id = ' . (int) $post['post_id']);
		$stored_post_text = $this->db->sql_fetchfield('post_text');
		$this->db->sql_freeresult($result);

		self::assertSame("<t>**Forum text**<br/>\n<br/>\nSecond paragraph</t>", $stored_post_text);
	}

	/**
	* Test Pages ACP manage permission
	*/
	public function test_pages_acp_permissions()
	{
		$this->add_lang_ext('phpbb/pages', 'permissions_pages');
		$crawler = self::request('GET', "adm/index.php?i=acp_permissions&mode=setting_group_global&sid={$this->sid}");
		$form = $crawler->selectButton('submit')->form();

		// Select Administrative permissions option
		$form->get('type')->setValue('a_');
		$crawler = self::submit($form);

		$this->assertContainsLang('ACL_A_PAGES', $crawler->text());
	}

	/**
	 * Verify the edit form returns to the filtered list on cancel and save.
	 */
	public function test_edit_returns_to_filtered_list()
	{
		$query = 'Edit & "return" fixture';
		$this->create_page('Edit return fixture', $query);
		$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}&status=published&q=" . rawurlencode($query));
		$edit = $crawler->filter('.pages-page-title')->link();
		$crawler = self::$client->click($edit);
		$crawler = self::$client->click($crawler->selectLink($this->lang('CANCEL'))->link());
		self::assertSame($query, $crawler->filter('input[name="q"]')->attr('value'));
		self::assertSame('published', $crawler->filter('select[name="status"] option[selected]')->attr('value'));

		$crawler = self::$client->click($crawler->filter('.pages-page-title')->link());
		$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
		$crawler = self::submit($form, array('page_title' => 'Updated edit return fixture'));
		$this->assertContainsLang('ACP_PAGES_EDIT_SUCCESS', $crawler->filter('.successbox')->text());
		$crawler = self::$client->click($crawler->filter('.successbox a')->link());
		self::assertSame($query, $crawler->filter('input[name="q"]')->attr('value'));
		self::assertSame('published', $crawler->filter('select[name="status"] option[selected]')->attr('value'));
		self::assertSame('Updated edit return fixture', $crawler->filter('.pages-page-title-text')->text());
	}

	/**
	* Verify that confirming or canceling a delete preserves the filtered list context.
	*/
	public function test_delete_confirmation_preserves_filtered_list()
	{
		$query = 'Delete & "return" fixture';
		for ($number = 1; $number <= 11; $number++)
		{
			$this->create_page('Delete confirmation fixture ' . $number, $query);
		}

		$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&sid={$this->sid}&status=published&start=10&q=" . rawurlencode($query));
		$delete = $crawler->filter('.pages-icon-danger');
		self::assertCount(1, $delete);
		self::assertNull($delete->attr('data-ajax'));

		$crawler = self::$client->click($delete->link());
		$this->assertContainsLang('ACP_PAGES_DELETE_CONFIRM', $crawler->filter('#confirm')->text());
		$crawler = self::submit($crawler->filter('#confirm input[name="cancel"]')->form());

		self::assertSame('POST', self::$client->getInternalRequest()->getMethod());
		self::assertSame($query, $crawler->filter('input[name="q"]')->attr('value'));
		self::assertSame('published', $crawler->filter('select[name="status"] option[selected]')->attr('value'));
		self::assertSame('2', $crawler->filter('.pages-table-pagination [aria-current="page"]')->text());
		self::assertSame('Delete confirmation fixture 11', $crawler->filter('.pages-page-title-text')->text());

		$crawler = self::$client->click($crawler->filter('.pages-icon-danger')->link());
		$crawler = self::submit($crawler->filter('#confirm input[name="confirm"]')->form());
		$this->assertContainsLang('ACP_PAGES_DELETE_SUCCESS', $crawler->filter('.successbox')->text());

		$back_link = $crawler->filter('.successbox a')->link();
		parse_str(parse_url($back_link->getUri(), PHP_URL_QUERY), $back_params);
		self::assertSame($query, $back_params['q']);
		self::assertSame('published', $back_params['status']);
		self::assertSame('10', $back_params['start']);
		self::assertArrayNotHasKey('action', $back_params);

		$crawler = self::$client->click($back_link);
		self::assertSame($query, $crawler->filter('input[name="q"]')->attr('value'));
		self::assertSame('published', $crawler->filter('select[name="status"] option[selected]')->attr('value'));
		self::assertCount(10, $crawler->filter('.pages-page-title'));
		self::assertNotContains('Delete confirmation fixture 11', $crawler->filter('.pages-page-title-text')->extract(array('_text')));
	}
}
