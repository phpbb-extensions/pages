<?php
/**
 *
 * Pages extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbb\pages\tests\controller;

require_once __DIR__ . '/admin_test_helpers.php';

use phpbb\pages\controller\admin_controller;
use phpbb\pages\controller\admin_test_state;
use PHPUnit\Framework\Attributes\DataProvider;

class admin_controller_test extends \phpbb_database_test_case
{
	private const SEARCH_LIST_URL = 'adm.php?i=-phpbb-pages-acp-pages_module&amp;mode=manage&amp;icat=42&amp;sid=0123456789abcdef0123456789abcdef';

	/** @var admin_controller */
	protected $controller;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\pages\operators\page */
	protected $page_operator;

	/** @var \phpbb\request\request|\PHPUnit\Framework\MockObject\MockObject */
	protected $request;

	/** @var \phpbb\template\template|\PHPUnit\Framework\MockObject\MockObject */
	protected $template;

	/** @var \phpbb\log\log|\PHPUnit\Framework\MockObject\MockObject */
	protected $log;

	/** @var \phpbb\language\language */
	protected $lang;

	/** @var \phpbb\pages\routing\route_cache|\PHPUnit\Framework\MockObject\MockObject */
	protected $route_cache;

	/** @var array */
	protected $variables = array();

	/** @var array */
	protected $post = array();

	/** @var bool */
	protected $ajax = false;

	/** @var array */
	protected $assigned_vars = array();

	/** @var array */
	protected $blocks = array();

	/** @var array */
	protected $smilies = array();

	protected static function setup_extensions()
	{
		return array('phpbb/pages');
	}

	/**
	* Load dedicated search data for pagination, Unicode, and query length cases.
	*
	* @return \PHPUnit\DbUnit\DataSet\IDataSet
	*/
	public function getDataSet()
	{
		switch ($this->name())
		{
			case 'test_display_pages_filters_before_paginating':
			case 'test_display_pages_searches_with_unicode_case_folding':
			case 'test_display_pages_limits_encoded_search_query':
				return $this->createXMLDataSet(__DIR__ . '/fixtures/admin_search.xml');
		}

		return $this->createXMLDataSet(__DIR__ . '/../operators/fixtures/page.xml');
	}

	protected function setUp(): void
	{
		parent::setUp();

		global $config, $phpbb_container, $phpbb_dispatcher, $phpbb_extension_manager, $phpbb_root_path, $phpEx, $user;

		admin_test_state::reset();
		json_response_test_double::reset();

		$this->db = $this->new_dbal();
		$config = new \phpbb\config\config(array(
			'force_server_vars' => true,
			'server_protocol' => 'https://',
			'server_name' => 'board.example.com',
			'server_port' => 443,
			'cookie_secure' => true,
			'script_path' => '/forum/',
			'enable_mod_rewrite' => false,
		));
		$phpbb_dispatcher = new \phpbb_mock_event_dispatcher();
		$cache = new \phpbb_mock_cache();
		$text_formatter_utils = new \phpbb\textformatter\s9e\utils();
		$litedown = $this->getMockBuilder(\phpbb\pages\textformatter\litedown::class)
			->disableOriginalConstructor()
			->getMock();
		$litedown->method('parse')->willReturnCallback(function ($text) {
			return '<t>' . $text . '</t>';
		});
		$litedown->method('render')->willReturnCallback(function ($text) {
			return $text;
		});
		$router = $this->getMockBuilder(\phpbb\routing\router::class)
			->disableOriginalConstructor()
			->getMock();
		$router->method('getRouteCollection')->willReturn(new \Symfony\Component\Routing\RouteCollection());

		$extension_manager = new \phpbb_mock_extension_manager(
			$phpbb_root_path,
			array('phpbb/pages' => array(
				'ext_name' => 'phpbb/pages',
				'ext_active' => '1',
				'ext_path' => 'ext/phpbb/pages/',
			))
		);
		$phpbb_extension_manager = $extension_manager;
		$this->get_test_case_helpers()->set_s9e_services($phpbb_container);
		$user = $this->getMockBuilder(\phpbb\user::class)
			->disableOriginalConstructor()
			->getMock();
		$user->data['user_id'] = 2;
		$user->style = array('style_path' => 'prosilver');
		$user->ip = '127.0.0.1';

		$entity_factory = new \phpbb\pages\entity\factory(
			$this->db,
			$config,
			$phpbb_dispatcher,
			'phpbb_pages',
			$text_formatter_utils,
			$litedown,
			$router
		);
		$icon_storage = $this->createMock(\phpbb\pages\storage\icon_storage::class);
		$icon_storage->method('get_icons')->willReturn(array());
		$this->page_operator = new \phpbb\pages\operators\page(
			$cache,
			$entity_factory,
			$this->db,
			$extension_manager,
			$icon_storage,
			$user,
			'phpbb_pages',
			'phpbb_pages_links',
			'phpbb_pages_pages_links'
		);

		$path_helper = $this->createMock(\phpbb\path_helper::class);
		$path_helper->method('get_web_root_path')->willReturn('./../');
		$text_formatter_data = $this->createMock(\phpbb\textformatter\data_access::class);
		$text_formatter_data->method('get_smilies')->willReturnCallback(function () {
			return $this->smilies;
		});

		$this->request = $this->createMock(\phpbb\request\request::class);
		$this->request->method('variable')->willReturnCallback(function ($name, $default) {
			return array_key_exists($name, $this->variables) ? $this->variables[$name] : $default;
		});
		$this->request->method('is_set_post')->willReturnCallback(function ($name) {
			return !empty($this->post[$name]);
		});
		$this->request->method('is_ajax')->willReturnCallback(function () {
			return $this->ajax;
		});

		$this->template = $this->createMock(\phpbb\template\template::class);
		$this->template->method('assign_vars')->willReturnCallback(function (array $vars) {
			$this->assigned_vars = array_merge($this->assigned_vars, $vars);
		});
		$this->template->method('assign_block_vars')->willReturnCallback(function ($block, array $vars) {
			$this->blocks[$block][] = $vars;
		});

		$loader = new \phpbb\language\language_file_loader($phpbb_root_path, $phpEx);
		$loader->set_extension_manager($extension_manager);
		$this->lang = new \phpbb\language\language($loader);
		$this->lang->set_default_language('en');
		$this->lang->set_user_language('en');
		$this->lang->add_lang('pages_acp', 'phpbb/pages');

		$helper = $this->getMockBuilder(\phpbb\controller\helper::class)
			->disableOriginalConstructor()
			->getMock();
		$helper->method('route')->willReturnCallback(function ($route) {
			return '/' . $route;
		});
		$pagination = new \phpbb\pagination($this->template, $user, $helper, $phpbb_dispatcher);
		$this->log = $this->createMock(\phpbb\log\log::class);
		$this->route_cache = $this->getMockBuilder(\phpbb\pages\routing\route_cache::class)
			->disableOriginalConstructor()
			->getMock();

		$this->controller = new admin_controller(
			$cache,
			$this->route_cache,
			$helper,
			$this->lang,
			$this->log,
			$this->page_operator,
			$this->request,
			$this->template,
			$user,
			$pagination,
			$config,
			$path_helper,
			$text_formatter_data,
			$phpbb_dispatcher,
			$phpbb_root_path,
			$phpEx
		);
		$this->controller->set_page_url('adm.php?i=pages');
	}

	public function test_display_pages_uses_real_entities()
	{
		$this->controller->display_pages();

		self::assertCount(4, $this->blocks['pages']);
		self::assertSame('title_1', $this->blocks['pages'][0]['PAGES_TITLE']);
		self::assertSame('/phpbb_pages_dynamic_route_1', $this->blocks['pages'][0]['U_PAGES_ROUTE']);
		self::assertSame('adm.php?i=pages&amp;action=add', $this->assigned_vars['U_ADD_PAGE']);
	}

	public function test_display_pages_filters_before_paginating()
	{
		$this->variables = array(
			'status' => 'members',
			'q' => 'STAFF &amp; UPDATES',
			'start' => 10,
		);
		$this->controller->display_pages();

		self::assertSame(array('Filter sample 18'), array_column($this->blocks['pages'], 'PAGES_TITLE'));
		self::assertSame('members', $this->blocks['pages'][0]['STATUS']);
		self::assertEquals(2, $this->assigned_vars['CURRENT_PAGE']);
		self::assertEquals(2, $this->assigned_vars['TOTAL_PAGES']);
		self::assertSame('STAFF & UPDATES', $this->assigned_vars['S_SEARCH_QUERY']);
		self::assertSame('adm.php?i=pages&amp;status=members&amp;q=STAFF%20%26%20UPDATES', $this->blocks['pagination'][0]['PAGE_URL']);
		self::assertStringContainsString('&amp;start=10&amp;action=edit', $this->blocks['pages'][0]['U_EDIT']);
		$delete_url = $this->blocks['pages'][0]['U_DELETE'];
		parse_str(parse_url(htmlspecialchars_decode($delete_url), PHP_URL_QUERY), $delete_params);
		self::assertSame('10', $delete_params['start']);
		self::assertSame('members', $delete_params['status']);
		self::assertSame('STAFF & UPDATES', $delete_params['q']);

		$this->setExpectedTriggerError(E_USER_NOTICE, 'Page successfully deleted.|back:adm.php?i=pages&amp;status=members&amp;q=STAFF%20%26%20UPDATES&amp;start=10');
		try
		{
			$this->controller->delete_page((int) $delete_params['page_id']);
		}
		finally
		{
			$this->blocks = $this->assigned_vars = array();
			$this->controller->display_pages();
			self::assertEquals(1, $this->assigned_vars['CURRENT_PAGE']);
			self::assertEquals(1, $this->assigned_vars['TOTAL_PAGES']);
			self::assertCount(10, $this->blocks['pages']);
			self::assertSame('Filter sample 16', $this->blocks['pages'][9]['PAGES_TITLE']);

			$this->blocks = $this->assigned_vars = array();
			$this->variables = array('status' => 'published');
			$this->controller->display_pages();
			self::assertContains('Filter sample 17', array_column($this->blocks['pages'], 'PAGES_TITLE'));
			self::assertSame(array('published'), array_unique(array_column($this->blocks['pages'], 'STATUS')));
		}
	}

	/**
	* Provide page titles and queries that should match after Unicode normalization and case folding.
	*
	* @return array Search cases keyed by description
	*/
	public static function unicode_search_data()
	{
		$cases = array(
			'Greek final sigma' => array('Οδηγός', 'Σ'),
			'German sharp S' => array('Straße directory', 'STRASSE DIRECTORY'),
			'decomposed stored accent' => array("Cafe\u{0301}", 'CAFÉ'),
			'Unicode padding' => array('Padded search title', "\u{3000}Padded search title\u{00A0}"),
		);
		if (defined('MB_CASE_FOLD'))
		{
			$cases['capital sharp S'] = array('STRAẞE guide', 'strasse guide');
			$cases['Georgian uppercase'] = array('Ა', 'ა');
		}
		return $cases;
	}

	/**
	* Verify that Unicode equivalents and queries with surrounding whitespace find the stored page.
	*
	* @param string $title Stored page title
	* @param string $query Search text
	*/
	#[DataProvider('unicode_search_data')]
	public function test_display_pages_searches_with_unicode_case_folding($title, $query)
	{
		$this->variables = array('q' => $query);

		$this->controller->display_pages();

		self::assertArrayHasKey('pages', $this->blocks);
		self::assertSame(array($title), array_column($this->blocks['pages'], 'PAGES_TITLE'));
	}

	/**
	* Provide queries at and above the URL-encoded byte limit.
	*
	* @return array Search length cases keyed by description
	*/
	public static function search_query_length_data()
	{
		$base_query = parse_url(str_replace('&amp;', '&', self::SEARCH_LIST_URL), PHP_URL_QUERY);
		$url_overhead = strlen($base_query . '&status=members&q=&start=' . PHP_INT_MAX . '&action=delete&page_id=' . PHP_INT_MAX);
		$query_budget = 2048 - $url_overhead;
		$prefix = str_repeat('漢', intdiv($query_budget, 9));
		$suffix = 'abcdefghi';

		return array(
			'at the full query string limit' => array($prefix . substr($suffix, 0, $query_budget % 9), false),
			'one byte over the full query string limit' => array($prefix . substr($suffix, 0, $query_budget % 9 + 1), true),
			'at the old q-only limit' => array(str_repeat('漢', 227) . 'abcde', true),
			'pasted CJK passage' => array(str_repeat('漢', 1000), true),
		);
	}

	/**
	* Verify the encoded query limit before matching and generating edit links.
	*
	* @param string $query Search text
	* @param bool $too_long Whether the encoded query exceeds the limit
	*/
	#[DataProvider('search_query_length_data')]
	public function test_display_pages_limits_encoded_search_query($query, $too_long)
	{
		$this->controller->set_page_url(self::SEARCH_LIST_URL);
		$this->variables = array('q' => $query, 'status' => 'members');

		$this->controller->display_pages();

		$pages = $this->blocks['pages'] ?? array();
		self::assertSame($too_long ? array() : array('Long search sample'), array_column($pages, 'PAGES_TITLE'));
		self::assertSame($query, $this->assigned_vars['S_SEARCH_QUERY']);
		self::assertSame($too_long, $this->assigned_vars['S_SEARCH_QUERY_TOO_LONG']);
		if (!$too_long)
		{
			$edit_query = parse_url(str_replace('&amp;', '&', $pages[0]['U_EDIT']), PHP_URL_QUERY);
			self::assertLessThanOrEqual(2048, strlen($edit_query));
			parse_str($edit_query, $params);
			self::assertSame('edit', $params['action']);
			self::assertSame('members', $params['status']);
			self::assertSame($query, $params['q']);
			self::assertSame('25', $params['page_id']);

			$delete_query = parse_url(str_replace('&amp;', '&', $pages[0]['U_DELETE']), PHP_URL_QUERY);
			$longest_query = str_replace('&page_id=25', '&page_id=' . PHP_INT_MAX, $delete_query) . '&start=' . PHP_INT_MAX;
			self::assertSame(2048, strlen($longest_query));
		}
	}

	public function test_add_page_initial_form_uses_real_entity()
	{
		$this->controller->add_page();

		self::assertTrue($this->assigned_vars['S_ADD_PAGE']);
		self::assertFalse($this->assigned_vars['S_ERROR']);
		self::assertSame('', $this->assigned_vars['PAGES_TITLE']);
		self::assertSame('https://board.example.com/forum/index.php/', $this->assigned_vars['PAGES_ROUTE_URL']);
		self::assertSame('', $this->assigned_vars['PAGES_ROUTE']);
		self::assertCount(2, $this->blocks['page_template_options']);
		self::assertSame('Pages & child style, prosilver', $this->assigned_vars['PAGE_TEMPLATE_STYLES']);
		self::assertCount(2, $this->blocks['page_link_groups'][0]['OPTIONS']);
		self::assertSame(1, admin_test_state::$custom_bbcodes_displayed);
	}

	/**
	* Provide request and validation cases for the link order draft.
	*
	* @return array
	*/
	public static function order_draft_data()
	{
		return array(
			'open first eligible location' => array(array(), array(), true, '1,2', null, ''),
			'move up' => array(array('ordered_pages' => '1,2', 'move_up' => 2), array('move_up' => true), true, '2,1', 2, ''),
			'move down' => array(array('ordered_pages' => '1,2', 'move_down' => 1), array('move_down' => true), true, '2,1', 1, ''),
			'first row cannot move up' => array(array('ordered_pages' => '1,2', 'move_up' => 1), array('move_up' => true), true, '1,2', null, ''),
			'unknown row cannot move' => array(array('ordered_pages' => '1,2', 'move_up' => 3), array('move_up' => true), true, '1,2', null, ''),
			'expired form keeps the draft' => array(array('ordered_pages' => '2,1'), array('save_order' => true), false, '2,1', null, 'The submitted form was invalid. Try submitting again.'),
			'membership changed' => array(array('ordered_pages' => '2,3'), array('save_order' => true), true, '1,2', null, 'Page links or their order changed. Review the current list and try again.'),
			'malformed draft' => array(array('ordered_pages' => '2,,1'), array('save_order' => true), true, '1,2', null, 'Page links or their order changed. Review the current list and try again.'),
		);
	}

	#[DataProvider('order_draft_data')]
	public function test_order_draft($variables, $post, $valid_form, $draft, $focused_page, $error)
	{
		$this->variables = $variables + array('location_id' => $post ? 1 : 0, 'original_order' => '1,2');
		$this->post = $post;
		admin_test_state::$valid_form = $valid_form;
		$this->log->expects(self::never())->method('add');

		$this->controller->order_links();

		self::assertSame(array('phpbb_pages_order_links'), admin_test_state::$form_keys);
		self::assertSame('1,2', $this->assigned_vars['ORDER_ORIGINAL']);
		self::assertSame($draft, $this->assigned_vars['ORDER_DRAFT']);
		self::assertSame($draft !== '1,2', $this->assigned_vars['S_ORDER_CHANGED']);
		self::assertSame($error, $this->assigned_vars['ORDER_ERROR']);
		self::assertSame(array_map('intval', explode(',', $draft)), array_column($this->blocks['order_pages'], 'ID'));
		self::assertCount(1, $this->blocks['order_locations']);
		self::assertTrue($this->blocks['order_locations'][0]['S_SELECTED']);
		foreach ($this->blocks['order_pages'] as $page)
		{
			self::assertSame($page['ID'] === $focused_page, $page['S_FOCUS_UP'] || $page['S_FOCUS_DOWN']);
		}
		self::assertEquals(array(1, 2), array_column($this->page_operator->get_page_links(array(), 1), 'page_id'));
	}

	public function test_order_links_ignores_empty_location_labels()
	{
		// Some DBAL drivers return an empty string for a missing location in the left join.
		$this->db->sql_query("UPDATE phpbb_pages_links SET page_link_location = '' WHERE page_link_id = 1");

		$this->controller->order_links();

		self::assertArrayNotHasKey('order_locations', $this->blocks);
		self::assertArrayNotHasKey('order_pages', $this->blocks);
	}

	/**
	* Verify that saving a link order updates and logs the selected location.
	*/
	public function test_order_save_persists_and_logs_the_selected_location()
	{
		$this->variables = array('location_id' => 1, 'ordered_pages' => '2,1', 'original_order' => '1,2');
		$this->post['save_order'] = true;
		$this->log->expects(self::once())->method('add')->with(
			'admin', 2, '127.0.0.1', 'ACP_PAGES_LINK_ORDER_LOG', self::isType('int'), array($this->lang->lang('NAV_BAR_LINKS_BEFORE'))
		);
		$this->setExpectedTriggerError(E_USER_NOTICE, 'Page link order saved.|back:adm.php?i=pages&amp;action=order_links&amp;location_id=1');

		try
		{
			$this->controller->order_links();
		}
		finally
		{
			self::assertEquals(array(2, 1), array_column($this->page_operator->get_page_links(array(), 1), 'page_id'));
		}
	}

	/**
	* Verify that the ACP reports a stale order when links change after form validation.
	*/
	public function test_order_save_reports_a_change_after_validation()
	{
		$this->variables = array('location_id' => 1, 'ordered_pages' => '2,1', 'original_order' => '1,2');
		$this->post['save_order'] = true;
		$operator = $this->createMock(\phpbb\pages\operators\page_interface::class);
		$operator->method('get_page_links')->willReturn($this->page_operator->get_page_links());
		$operator->expects(self::once())->method('save_page_link_order')->with(1, array(2, 1), '1,2')->willReturn(false);
		$this->replace_controller_service('page_operator', $operator);
		$this->log->expects(self::never())->method('add');
		$this->setExpectedTriggerError(E_USER_WARNING, 'Page links or their order changed. Review the current list and try again.|back:adm.php?i=pages&amp;action=order_links&amp;location_id=1');

		$this->controller->order_links();
	}

	/**
	* Verify that submitting an empty template selection preserves the saved template if its file is missing.
	*/
	public function test_edit_preserves_missing_template_when_submitted_value_is_empty()
	{
		$this->db->sql_query("UPDATE phpbb_pages SET page_template = 'pages_missing_fixture.html' WHERE page_id = 1");
		$this->post['submit'] = true;
		$this->variables = $this->valid_page_data('page_1', 'Updated page');
		$this->variables['page_template'] = '';
		$this->setExpectedTriggerError(E_USER_NOTICE, 'Page successfully updated.|back:adm.php?i=pages');

		try
		{
			$this->controller->edit_page(1);
		}
		finally
		{
			$result = $this->db->sql_query('SELECT page_title, page_template FROM phpbb_pages WHERE page_id = 1');
			$page = $this->db->sql_fetchrow($result);
			$this->db->sql_freeresult($result);
			self::assertSame('Updated page', $page['page_title']);
			self::assertSame('pages_missing_fixture.html', $page['page_template']);
		}
	}

	/**
	* Verify that the ACP passes board-relative icon paths and their supported styles to the editor.
	*/
	public function test_add_page_previews_board_relative_icon_paths()
	{
		$operator = $this->createMock(\phpbb\pages\operators\page_interface::class);
		$operator->method('create_page')->willReturn($this->page_operator->create_page());
		$styles = array(array('style_name' => 'Custom'), array('style_name' => 'prosilver'));
		$operator->method('get_installed_styles')->willReturn($styles);
		$operator->method('get_page_template_styles')->willReturn(array());
		$operator->method('get_link_locations')->willReturn(array());
		$operator->expects(self::once())->method('get_page_icon_styles')->with($styles)->willReturn(array(
			'about' => array(
				'images/pages/custom style/pages_about.svg' => array('Custom'),
				'' => array('prosilver'),
			),
			'rules' => array('images/pages/all/pages_rules.svg' => array('Custom', 'prosilver')),
		));
		$this->replace_controller_service('page_operator', $operator);

		$this->controller->add_page();

		self::assertSame(array(
			'about' => array(
				array('path' => 'images/pages/custom%20style/pages_about.svg', 'styles' => 'Custom'),
				array('path' => '', 'styles' => 'prosilver'),
			),
			'rules' => array(array('path' => 'images/pages/all/pages_rules.svg', 'styles' => 'All installed styles')),
		), json_decode($this->assigned_vars['PAGES_ICON_PREVIEWS'], true));
	}

	public function test_edit_page_initial_form_loads_links_and_parse_options()
	{
		global $config;
		$config['enable_mod_rewrite'] = true;
		$this->variables = array('status' => 'published', 'q' => 'Staff &amp; updates', 'start' => 10);

		$this->controller->edit_page(1);

		self::assertTrue($this->assigned_vars['S_EDIT_PAGE']);
		$list_url = 'adm.php?i=pages&amp;status=published&amp;q=Staff%20%26%20updates&amp;start=10';
		self::assertSame($list_url, $this->assigned_vars['U_BACK']);
		self::assertSame($list_url . '&amp;page_id=1&amp;action=edit', $this->assigned_vars['U_ACTION']);
		self::assertSame('title_1', $this->assigned_vars['PAGES_TITLE']);
		self::assertSame('https://board.example.com/forum/', $this->assigned_vars['PAGES_ROUTE_URL']);
		self::assertSame('page_1', $this->assigned_vars['PAGES_ROUTE']);
		self::assertSame('/phpbb_pages_dynamic_route_1', $this->assigned_vars['U_VIEW_PAGE']);
		self::assertTrue($this->blocks['page_link_groups'][0]['OPTIONS'][0]['S_SELECTED']);
		self::assertTrue($this->blocks['page_link_groups'][0]['OPTIONS'][1]['S_SELECTED']);
		self::assertSame(0, $this->assigned_vars['S_PARSE_BBCODE_CHECKED']);
	}

	public function test_edit_page_reports_hydration_failure()
	{
		$operator = $this->getMockBuilder(\phpbb\pages\operators\page::class)
			->disableOriginalConstructor()
			->getMock();
		$operator->method('get_page')->willThrowException(new \InvalidArgumentException('PAGE_FIELD_MISSING:page_title'));
		$this->replace_controller_service('page_operator', $operator);
		$this->setExpectedTriggerError(E_USER_WARNING, 'Page could not be edited.|back:adm.php?i=pages');

		$this->controller->edit_page(1);
	}

	/**
	* Verify that URL examples keep the saved route after a failed edit.
	*/
	public function test_edit_page_examples_keep_saved_route_after_failed_submit()
	{
		admin_test_state::$valid_form = false;
		$this->post['submit'] = true;
		$this->variables = $this->valid_page_data('unsaved-route', 'Updated page');

		$this->controller->edit_page(1);

		self::assertTrue($this->assigned_vars['S_ERROR']);
		self::assertSame('unsaved-route', $this->assigned_vars['PAGES_ROUTE']);
		self::assertSame('page_1', $this->assigned_vars['PAGES_SAVED_ROUTE']);
	}

	/**
	* Verify that an initial edit loads the saved link locations.
	*/
	public function test_page_link_options_load_stored_links_when_no_selection_was_submitted()
	{
		$method = new \ReflectionMethod(admin_controller::class, 'create_page_link_options');
		$method->invoke($this->controller, 1);

		self::assertTrue($this->blocks['page_link_groups'][0]['OPTIONS'][0]['S_SELECTED']);
		self::assertTrue($this->blocks['page_link_groups'][0]['OPTIONS'][1]['S_SELECTED']);
	}

	public function test_add_page_rejects_invalid_form_and_entity_values()
	{
		admin_test_state::$valid_form = false;
		$this->post['submit'] = true;
		$this->variables = array(
			'page_title' => '',
			'page_route' => 'invalid route',
			'page_content' => 'Valid content',
			'page_template' => 'missing.html',
		);

		$this->controller->add_page();

		self::assertTrue($this->assigned_vars['S_ERROR']);
		self::assertStringContainsString('The submitted form was invalid', $this->assigned_vars['ERROR_MSG']);
		self::assertStringContainsString('Page title: Required field missing', $this->assigned_vars['ERROR_MSG']);
		self::assertStringContainsString('Page URL route: The input contained illegal characters.', $this->assigned_vars['ERROR_MSG']);
		self::assertSame('invalid route', $this->assigned_vars['PAGES_ROUTE']);
		self::assertSame('', $this->assigned_vars['PAGES_SAVED_ROUTE']);
		self::assertStringContainsString('Page template: The input contained illegal characters.', $this->assigned_vars['ERROR_MSG']);
	}

	public function test_add_page_reports_duplicate_route_with_friendly_label()
	{
		$this->post['submit'] = true;
		$this->variables = $this->valid_page_data('page_1', 'Duplicate route');

		$this->controller->add_page();

		self::assertTrue($this->assigned_vars['S_ERROR']);
		self::assertStringContainsString('Page URL route: The input was not unique.', $this->assigned_vars['ERROR_MSG']);
		self::assertSame('page_1', $this->assigned_vars['PAGES_ROUTE']);
	}

	/**
	* Verify that a new page cannot be saved with a template unavailable in every installed style.
	*/
	public function test_add_page_rejects_unavailable_template()
	{
		$this->post['submit'] = true;
		$this->variables = $this->valid_page_data('new-page', 'New page');
		$this->variables['page_template'] = 'pages_missing_fixture.html';

		$this->controller->add_page();

		self::assertTrue($this->assigned_vars['S_ERROR']);
		self::assertStringContainsString('Choose a page template supported by an installed style.', $this->assigned_vars['ERROR_MSG']);
	}

	public function test_add_page_submission_persists_and_purges_routes()
	{
		$this->post['submit'] = true;
		$this->variables = $this->valid_page_data('new-page', 'New 😀 中文 page');
		$this->route_cache->expects(self::once())->method('purge');
		$this->log->expects(self::once())
			->method('add')
			->with('admin', 2, '127.0.0.1', 'ACP_PAGES_ADDED_LOG', self::isType('int'), array('New &#128512; &#20013;&#25991; page'));
		$this->setExpectedTriggerError(E_USER_NOTICE, 'Page successfully added.|back:adm.php?i=pages');

		$this->controller->add_page();
	}

	public function test_edit_page_submission_persists_and_purges_routes()
	{
		$this->post['submit'] = true;
		$this->variables = $this->valid_page_data('page-1-updated', 'Updated 😀 Кириллица page');
		$this->variables += array('status' => 'published', 'q' => 'Staff &amp; updates', 'start' => 10);
		$this->route_cache->expects(self::once())->method('purge');
		$this->log->expects(self::once())
			->method('add')
			->with('admin', 2, '127.0.0.1', 'ACP_PAGES_EDITED_LOG', self::isType('int'), array('Updated &#128512; &#1050;&#1080;&#1088;&#1080;&#1083;&#1083;&#1080;&#1094;&#1072; page'));
		$this->setExpectedTriggerError(E_USER_NOTICE, 'Page successfully updated.|back:adm.php?i=pages&amp;status=published&amp;q=Staff%20%26%20updates&amp;start=10');

		$this->controller->edit_page(1);
	}

	public function test_edit_page_reports_missing_page()
	{
		$this->log->expects(self::never())->method('add');
		$this->setExpectedTriggerError(E_USER_WARNING, 'Page could not be edited.|back:adm.php?i=pages');

		$this->controller->edit_page(9999);
	}

	public function test_delete_page_removes_real_page_and_logs()
	{
		$this->db->sql_query("UPDATE phpbb_pages
			SET page_title = 'Deleted &#128512; page'
			WHERE page_id = 1");

		$this->log->expects(self::once())
			->method('add')
			->with('admin', 2, '127.0.0.1', 'ACP_PAGES_DELETED_LOG', self::isType('int'), array('Deleted &#128512; page'));
		$this->route_cache->expects(self::once())->method('purge');

		$this->setExpectedTriggerError(E_USER_NOTICE, 'Page successfully deleted.|back:adm.php?i=pages');
		try
		{
			$this->controller->delete_page(1);
		}
		finally
		{
			self::assertSame(3, $this->page_operator->get_total_pages());
		}
	}

	public function test_delete_page_reports_operator_failure()
	{
		$this->route_cache->expects(self::never())->method('purge');
		$operator = $this->getMockBuilder(\phpbb\pages\operators\page::class)
			->disableOriginalConstructor()
			->getMock();
		$operator->method('delete_page')->willReturn(false);
		$this->replace_controller_service('page_operator', $operator);
		$this->setExpectedTriggerError(E_USER_WARNING, 'Page could not be deleted.|back:adm.php?i=pages');

		$this->controller->delete_page(1);
	}

	public function test_delete_page_reports_missing_page()
	{
		$this->variables = array('status' => 'published', 'q' => 'Search &amp; filter', 'start' => 10);
		$this->log->expects(self::never())->method('add');
		$this->route_cache->expects(self::never())->method('purge');
		$this->setExpectedTriggerError(E_USER_WARNING, 'Page could not be deleted.|back:adm.php?i=pages&amp;status=published&amp;q=Search%20%26%20filter&amp;start=10');

		$this->controller->delete_page(9999);
	}

	public function test_delete_page_reports_lookup_failure()
	{
		$operator = $this->getMockBuilder(\phpbb\pages\operators\page::class)
			->disableOriginalConstructor()
			->getMock();
		$operator->method('get_page')
			->willThrowException(new \OutOfBoundsException('PAGE_NOT_FOUND'));
		$operator->expects(self::never())->method('delete_page');
		$this->log->expects(self::never())->method('add');
		$this->replace_controller_service('page_operator', $operator);
		$this->setExpectedTriggerError(E_USER_WARNING, 'Page could not be deleted.|back:adm.php?i=pages');

		$this->controller->delete_page(99);
	}

	public static function invalid_preview_smilies_paths(): array
	{
		return array(
			'board root' => array('.'),
			'parent directory segment' => array('images/../smilies'),
			'absolute directory' => array('/images/smilies'),
		);
	}

	#[DataProvider('invalid_preview_smilies_paths')]
	public function test_preview_smilies_rejects_invalid_directory($path)
	{
		global $config;

		$config['smilies_path'] = $path;
		$this->variables['page_content'] = 'Draft';

		$this->controller->preview_page();

		$response = json_response_test_double::get_data();
		self::assertTrue($response['success']);
		self::assertSame(array(), $response['smilies']);
	}

	public function test_preview_smilies_encodes_and_deduplicates_registered_images()
	{
		global $config;

		$config['smilies_path'] = 'images/sourires été/';
		$this->variables['page_content'] = 'Draft';
		$this->smilies = array(
			array('smiley_url' => 'big grin.gif'),
			array('smiley_url' => 'big grin.gif'),
			array('smiley_url' => 'clin dœil.PNG'),
			array('smiley_url' => 'notes.txt'),
			array('smiley_url' => 'other/smile.svg'),
		);

		$this->controller->preview_page();

		$response = json_response_test_double::get_data();
		self::assertTrue($response['success']);
		self::assertSame(array(
			'./../images/sourires%20%C3%A9t%C3%A9/big%20grin.gif',
			'./../images/sourires%20%C3%A9t%C3%A9/clin%20d%C5%93il.PNG',
		), $response['smilies']);
	}

	public function test_purge_icons_destroys_only_pages_icon_cache()
	{
		$cache = $this->createMock(\phpbb\cache\driver\driver_interface::class);
		$cache->expects(self::once())->method('destroy')->with(\phpbb\pages\operators\page::ICON_CACHE_KEY);
		$this->replace_controller_service('cache', $cache);

		$this->controller->purge_icons();
	}

	public function test_purge_icons_rejects_invalid_form()
	{
		admin_test_state::$valid_form = false;
		$this->setExpectedTriggerError(E_USER_WARNING, 'The submitted form was invalid. Try submitting again.|back:adm.php?i=pages');

		$this->controller->purge_icons();
	}

	protected function valid_page_data($route, $title)
	{
		return array(
			'page_title' => $title,
			'page_route' => $route,
			'page_description' => 'Description',
			'page_description_display' => true,
			'page_content' => 'Content',
			'parse_bbcode' => true,
			'parse_magic_url' => true,
			'parse_smilies' => true,
			'parse_markdown' => false,
			'parse_html' => false,
			'page_template' => 'pages_default.html',
			'page_links' => array(1, 2),
			'page_icon_font' => 'fa-file',
			'page_display' => 1,
			'page_guest_display' => 1,
			'page_title_switch' => 1,
		);
	}

	protected function replace_controller_service($property, $service)
	{
		$reflection = new \ReflectionProperty(admin_controller::class, $property);
		$reflection->setAccessible(true);
		$reflection->setValue($this->controller, $service);
	}
}
