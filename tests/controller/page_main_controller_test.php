<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\tests\controller;

use PHPUnit\Framework\Attributes\DataProvider;

class page_main_controller_test extends \phpbb_database_test_case
{
	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\auth\auth */
	protected $auth;

	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\controller\helper */
	protected $controller_helper;

	/** @var \phpbb\language\language */
	protected $lang;

	/** @var \phpbb\pages\operators\page */
	protected $page_operator;

	/** @var \PHPUnit\Framework\MockObject\MockObject|\phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var \phpbb\log\log_interface|\PHPUnit\Framework\MockObject\MockObject */
	protected $log;

	/**
	* Define the extensions to be tested
	*
	* @return array vendor/name of extension(s) to test
	*/
	protected static function setup_extensions()
	{
		return array('phpbb/pages');
	}

	public function getDataSet()
	{
		return $this->createXMLDataSet(__DIR__ . '/../entity/fixtures/page.xml');
	}

	protected function setUp(): void
	{
		parent::setUp();

		global $cache, $config, $phpbb_extension_manager, $phpbb_dispatcher, $user, $phpbb_root_path, $phpEx;

		// Load/Mock classes required by the controller class
		$db = $this->new_dbal();
		$config = new \phpbb\config\config(array());
		$phpbb_dispatcher = new \phpbb_mock_event_dispatcher();
		$this->auth = $this->getMockBuilder('\phpbb\auth\auth')
			->disableOriginalConstructor()
			->getMock();
		$text_formatter_utils = new \phpbb\textformatter\s9e\utils();
		$litedown = $this->getMockBuilder('\phpbb\pages\textformatter\litedown')
			->disableOriginalConstructor()
			->getMock();
		$litedown->method('parse')->willReturnCallback(function ($text) {
			return '<t>' . $text . '</t>';
		});
		$litedown->method('render')->willReturnCallback(function ($text) {
			return $text;
		});
		$router = $this->getMockBuilder('\phpbb\routing\router')
			->disableOriginalConstructor()
			->getMock();
		$router->method('getRouteCollection')->willReturn(new \Symfony\Component\Routing\RouteCollection());

		$entity_factory = new \phpbb\pages\entity\factory(
			$db,
			$config,
			$phpbb_dispatcher,
			'phpbb_pages',
			$text_formatter_utils,
			$litedown,
			$router
		);

		$this->template = $this->getMockBuilder('\phpbb\template\template')
			->getMock()
		;
		$this->log = $this->createMock(\phpbb\log\log_interface::class);

		$lang_loader = new \phpbb\language\language_file_loader($phpbb_root_path, $phpEx);
		$this->lang = new \phpbb\language\language($lang_loader);
		$this->user = new \phpbb\user($this->lang, '\phpbb\datetime');

		$this->controller_helper = $this->getMockBuilder('\phpbb\controller\helper')
			->disableOriginalConstructor()
			->getMock();
		$this->controller_helper->expects(self::atMost(1))
			->method('render')
			->willReturnCallback(function ($template_file, $page_title = '', $status_code = 200, $display_online_list = false) {
				return new \Symfony\Component\HttpFoundation\Response($template_file, $status_code);
			})
		;

		// Global vars called upon during execution
		$cache = new \phpbb_mock_cache();
		$user = $this->getMockBuilder('\phpbb\user')
			->setConstructorArgs(array(
				new \phpbb\language\language(new \phpbb\language\language_file_loader($phpbb_root_path, $phpEx)),
				'\phpbb\datetime'
			))
			->getMock();
		$phpbb_extension_manager = new \phpbb_mock_extension_manager($phpbb_root_path);
		$lang_loader->set_extension_manager($phpbb_extension_manager);
		$this->page_operator = new \phpbb\pages\operators\page(
			$cache,
			$entity_factory,
			$db,
			$phpbb_extension_manager,
			$this->createMock(\phpbb\pages\storage\icon_storage::class),
			$user,
			'phpbb_pages',
			'phpbb_pages_links',
			'phpbb_pages_pages_links'
		);
	}

	public function get_controller()
	{
		return  new \phpbb\pages\controller\main_controller(
			$this->auth,
			$this->page_operator,
			$this->controller_helper,
			$this->lang,
			$this->template,
			$this->user,
			$this->log
		);
	}

	/**
	* Test data for the test_display() function
	*
	* @return array Array of test data
	*/
	public static function display_data()
	{
		return array(
			array('page_1', 200, 'pages_default.html', 2, true, false), // normal viewable page by member
			array('page_3', 200, 'pages_default.html', 2, true, false), // member-only page by member
		);
	}

	/**
	* Test controller display
	*/
	#[DataProvider('display_data')]
	public function test_display($route, $status_code, $page_content, $user_id, $is_registered, $is_bot)
	{
		$this->user->data['user_id'] = $user_id;
		$this->user->data['is_registered'] = $is_registered;
		$this->user->data['is_bot'] = $is_bot;

		$controller = $this->get_controller();

		$response = $controller->display($route);
		self::assertInstanceOf('\Symfony\Component\HttpFoundation\Response', $response);
		self::assertEquals($status_code, $response->getStatusCode());
		self::assertEquals($page_content, $response->getContent());
	}

	/**
	* Verify that an available custom template renders the page.
	*/
	public function test_display_uses_available_custom_template()
	{
		$db = $this->new_dbal();
		$db->sql_query("UPDATE phpbb_pages SET page_template = 'pages_custom.html' WHERE page_route = 'page_1'");
		$this->user->data['is_registered'] = true;
		$this->template->expects(self::once())->method('get_source_file_for_handle')->with('pages_custom.html')->willReturn('pages_custom.html');
		$this->log->expects(self::never())->method('add');

		$response = $this->get_controller()->display('page_1');

		self::assertSame(200, $response->getStatusCode());
		self::assertSame('pages_custom.html', $response->getContent());
	}

	/**
	* Provide the empty result and exception cases for a missing template source.
	*
	* @return array
	*/
	public static function missing_template_lookup_data()
	{
		return array(
			'loader error' => array(true),
			'empty source file' => array(false),
		);
	}

	#[DataProvider('missing_template_lookup_data')]
	public function test_display_falls_back_when_the_selected_template_is_missing($throw)
	{
		$db = $this->new_dbal();
		$db->sql_query("UPDATE phpbb_pages SET page_template = 'pages_custom.html' WHERE page_route = 'page_1'");
		$this->user->data['is_registered'] = true;
		$this->log->expects(self::never())->method('add');
		$template_names = array();
		$this->template->expects(self::exactly(2))
			->method('get_source_file_for_handle')
			->willReturnCallback(static function ($name) use ($throw, &$template_names) {
				$template_names[] = $name;
				if ($name === 'pages_custom.html')
				{
					if ($throw)
					{
						throw new \Twig\Error\LoaderError('Template not found in /private/board/styles');
					}
					return '';
				}
				return 'pages_default.html';
			});

		$response = $this->get_controller()->display('page_1');
		self::assertSame(array('pages_custom.html', 'pages_default.html'), $template_names);
		self::assertSame(200, $response->getStatusCode());
		self::assertSame('pages_default.html', $response->getContent());
	}

	/**
	* Verify that the plain-text error response omits loader details when error rendering also fails.
	*/
	public function test_display_hides_loader_details_when_both_page_and_error_templates_are_missing()
	{
		$this->user->data['is_registered'] = true;
		$this->user->data['user_id'] = 2;
		$this->user->ip = '127.0.0.1';
		$this->user->style = array('style_name' => 'prosilver');
		$this->template->expects(self::once())
			->method('get_source_file_for_handle')
			->with('pages_default.html')
			->willThrowException(new \Twig\Error\LoaderError('Template "<missing>" not found in /private/board/styles'));
		$this->controller_helper->expects(self::once())
			->method('message')
			->with('PAGE_RENDER_UNAVAILABLE', array(), 'INFORMATION', 500)
			->willThrowException(new \Twig\Error\LoaderError('Error template missing in /private/board/styles'));
		$this->log->expects(self::once())
			->method('add')
			->with('critical', 2, '127.0.0.1', 'ACP_PAGES_TEMPLATE_ERROR_LOG', false, array(
				'page_1',
				'pages_default.html',
				'prosilver',
				'Template &quot;&lt;missing&gt;&quot; not found in /private/board/styles',
			));

		$response = $this->get_controller()->display('page_1');
		self::assertSame(500, $response->getStatusCode());
		self::assertSame('text/plain; charset=UTF-8', $response->headers->get('Content-Type'));
		self::assertSame('This page is temporarily unavailable.', $response->getContent());
	}

	/**
	 * Test data for the test_display_fails() function
	 *
	 * @return array Array of test data
	 */
	public static function display_fails_data()
	{
		return array(
			array('page_4', 404, 'PAGE_NOT_AVAILABLE', 2, true, false), // disabled page, member sees page missing message
			array('page_4', 404, 'PAGE_NOT_AVAILABLE', ANONYMOUS, false, false), // disabled page, guest sees page missing message
			array('page_3', 404, 'PAGE_NOT_AVAILABLE', ANONYMOUS, false, false), // member-only page, guest sees page missing message
			array('page_3', 404, 'PAGE_NOT_AVAILABLE', 99, false, true), // member-only page, bot sees page missing message
			array('page_foo', 404, 'PAGE_NOT_AVAILABLE', 2, true, false), // non-existent page, loads page missing message
		);
	}

	/**
	 * Test controller display throws 404 exceptions
	 */
	#[DataProvider('display_fails_data')]
	public function test_display_fails($route, $status_code, $page_content, $user_id, $is_registered, $is_bot)
	{
		$this->user->data['user_id'] = $user_id;
		$this->user->data['is_registered'] = $is_registered;
		$this->user->data['is_bot'] = $is_bot;

		$controller = $this->get_controller();

		try
		{
			$controller->display($route);
			self::fail('The expected \phpbb\exception\http_exception was not thrown');
		}
		catch (\phpbb\exception\http_exception $exception)
		{
			self::assertEquals($status_code, $exception->getStatusCode());
			self::assertEquals($page_content, $exception->getMessage());
		}
	}
}
