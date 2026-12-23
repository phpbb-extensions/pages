<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\tests\entity;

use PHPUnit\Framework\Attributes\DataProvider;

/**
* Tests related to the content on page entity
*/
class page_entity_content_test extends page_entity_base
{
	protected function setUp(): void
	{
		parent::setUp();

		global $cache, $db, $request, $user, $phpbb_path_helper;

		$cache = new \phpbb_mock_cache();

		$db = $this->db;

		$request = new \phpbb_mock_request();

		$user = new \phpbb_mock_user();
		$user->optionset('viewcensors', false);
		$user->style['style_path'] = 'prosilver';

		$phpbb_path_helper = $this->getMockBuilder('\phpbb\path_helper')
			->disableOriginalConstructor()
			->getMock();

		// This is needed to set up the s9e text formatter services
		// This can lead to a test failure if PCRE is old.
		$this->get_test_case_helpers()->set_s9e_services();
	}

	/**
	* Test data for the test_content() function
	*
	* @return array Array of test data
	*/
	public static function content_test_data()
	{
		return array(
			// sent to set_content()
			array('This is a test message.'),
			array('This is a test message. :)'),
			array('This is a test [b]message[/b].'),
			array('This is a test [b]message[/b]. :)'),
			array('This is a test message. http://test.com'),
			array('This is a test message. :) http://test.com'),
			array('This is a test [b]message[/b]. http://test.com'),
			array('This is a test [b]message[/b]. :) http://test.com'),
		);
	}

	/**
	* Test setting content
	*
	* This function automatically handles different options for parsing the
	* content and tests them all
	*/
	#[DataProvider('content_test_data')]
	public function test_content($content)
	{
		// Setup the entity class
		$entity = $this->get_page_entity();

		// Set the content
		$result = $entity->set_content($content);

		// Assert the returned value is what we expect
		self::assertInstanceOf('\phpbb\pages\entity\page', $result);

		// We start with all options set to false
		$enable_bbcode = $enable_magic_url = $enable_smilies = $censor_text = false;
		$i = 0;

		// We continue until all options are set to true (should be 2 ^ 4 (16) times)
		while (!$enable_bbcode || !$enable_magic_url || !$enable_smilies || !$censor_text)
		{
			// We're using bitwise operation to figure out what option is set at each iteration
			$enable_bbcode = (bool) ($i & 1);
			$enable_magic_url = (bool) ($i & 2);
			$enable_smilies = (bool) ($i & 4);
			$censor_text = (bool) ($i & 8);

			// Enable/disable bbcodes/smilies/magic url based on the options
			// The content is automatically reparsed once the option is set
			if ($enable_bbcode)
			{
				$entity->content_enable_bbcode();
			}
			else
			{
				$entity->content_disable_bbcode();
			}

			if ($enable_magic_url)
			{
				$entity->content_enable_magic_url();
			}
			else
			{
				$entity->content_disable_magic_url();
			}

			if ($enable_smilies)
			{
				$entity->content_enable_smilies();
			}
			else
			{
				$entity->content_disable_smilies();
			}

			// Get what we're expecting from
			$test = $this->content_test_helper($content, $enable_bbcode, $enable_magic_url, $enable_smilies, $censor_text);

			self::assertSame($test['edit'], $entity->get_content_for_edit());

			self::assertSame($test['display'], $entity->get_content_for_display($censor_text));

			// Increment the options
			$i++;
		}
	}

	/**
	* Pages parse outside forum post limits without modifying those limits.
	*/
	public function test_content_ignores_forum_post_limits()
	{
		$this->config['min_post_chars'] = 20;
		$this->config['max_post_chars'] = 60;
		$this->config['max_post_urls'] = 1;

		$short_content = '[b]Short[/b]';
		$long_text = str_repeat('Long ', 15) . 'page';
		$long_content = '[b]' . $long_text . '[/b] https://example.com/one https://example.com/two';
		$entity = $this->get_page_entity()->content_enable_bbcode()->content_enable_magic_url();

		$entity->set_content($short_content);
		self::assertSame($short_content, $entity->get_content_for_edit());
		$display = new \Symfony\Component\DomCrawler\Crawler($entity->get_content_for_display());
		self::assertSame('Short', $display->filter('strong')->text());

		$entity->set_content($long_content);
		self::assertSame($long_content, $entity->get_content_for_edit());
		$display = new \Symfony\Component\DomCrawler\Crawler($entity->get_content_for_display());
		self::assertSame($long_text, $display->filter('strong')->text());
		self::assertSame(2, $display->filter('a[href^="https://example.com/"]')->count());

		self::assertSame(20, $this->config['min_post_chars']);
		self::assertSame(60, $this->config['max_post_chars']);
		self::assertSame(1, $this->config['max_post_urls']);

		$uid = $bitfield = $flags = '';
		$warnings = generate_text_for_storage($short_content, $uid, $bitfield, $flags, true, true);
		self::assertStringContainsString('TOO_FEW_CHARS_LIMIT', implode(' ', $warnings));
		$warnings = generate_text_for_storage($long_content, $uid, $bitfield, $flags, true, true);
		self::assertStringContainsString('TOO_MANY_CHARS_LIMIT', implode(' ', $warnings));
	}

	public function test_content_uses_pages_parser_mode()
	{
		global $phpbb_dispatcher;

		$mode = null;
		$phpbb_dispatcher = new \phpbb\event\dispatcher();
		$phpbb_dispatcher->addListener('core.modify_text_for_storage_before', static function ($event) use (&$mode) {
			$mode = $event['mode'];
		});

		$this->get_page_entity()->set_content('Page content');

		self::assertSame('phpbb_pages', $mode);
	}

	/**
	* Helper for content test
	*
	* @param string $content The content
	* @param bool $enable_bbcode
	* @param bool $enable_magic_url
	* @param bool $enable_smilies
	* @param bool $censor_text
	* @return array
	*/
	protected function content_test_helper($content, $enable_bbcode, $enable_magic_url, $enable_smilies, $censor_text)
	{
		$return = array();

		// Prepare the text for storage
		$uid = $bitfield = $flags = '';
		generate_text_for_storage($content, $uid, $bitfield, $flags, $enable_bbcode, $enable_magic_url, $enable_smilies);

		// Prepare for edit
		$return['edit'] = generate_text_for_edit($content, $uid, $flags);
		$return['edit'] = $return['edit']['text'];

		// Prepare for display
		$return['display'] = generate_text_for_display($content, $uid, $bitfield, $flags, $censor_text);

		return $return;
	}

	/**
	* Test data for the test_html_content() function
	*
	* @return array Array of test data
	*/
	public static function html_content_test_data()
	{
		return array(
			// sent to set_content()
			array('This is a test message.'),
			array('This is a test <b>message</b>.'),
			array('This is a test <b>message</b><br>This is a new line.'),
			array('This is a test <b>message</b><br>This is a <a href="#">new line</a>. Føó.'),
			array('This is a test <b>message</b><br>This has [b]bbcodes[/b] and smilies :) and urls http://www.phpbb.com to test.'),
			array('<script>if (window.open && !window.closed) console.log("hello world");</script>'),
			array('&lt;b&gt;should stay literal&lt;/b&gt;'),
		);
	}

	/**
	* Test setting html content
	*/
	#[DataProvider('html_content_test_data')]
	public function test_html_content($content)
	{
		// Content will come from either $request->variable or the database.
		// In either case the content is encoded by htmlspecialchars, so
		// we emulate that here on the test content by encoding it.
		$encoded_content = utf8_htmlspecialchars($content);

		// Setup the entity class
		$entity = $this->get_page_entity();

		// Enable HTML
		$entity->content_enable_html();

		// Set the content
		$result = $entity->set_content($encoded_content);

		// Assert the returned value is what we expect
		self::assertInstanceOf('\phpbb\pages\entity\page', $result);

		// Assert that the content for edit matches the original encoded content
		self::assertSame($encoded_content, $entity->get_content_for_edit());

		// Assert that the content for display matches the original content
		self::assertSame($content, $entity->get_content_for_display());
	}

	/**
	* Test Markdown state and HTML exclusivity
	*/
	public function test_markdown_content_option()
	{
		$entity = $this->get_page_entity();

		self::assertFalse($entity->content_markdown_enabled());
		$entity->content_enable_markdown();
		self::assertTrue($entity->content_markdown_enabled());
		self::assertFalse($entity->content_html_enabled());

		$entity->content_enable_html();
		self::assertTrue($entity->content_html_enabled());
		self::assertFalse($entity->content_markdown_enabled());
	}

	/**
	* Test Markdown content uses the isolated LiteDown parser
	*/
	public function test_markdown_content_uses_litedown()
	{
		$this->litedown->expects(self::once())
			->method('parse')
			->with('**Markdown**', false, false, false)
			->willReturn('<r><STRONG>Markdown</STRONG></r>');

		$this->get_page_entity()
			->content_enable_markdown()
			->set_content('**Markdown**');
	}

	public function test_markdown_content_is_rendered_by_litedown()
	{
		$this->litedown->expects(self::once())
			->method('parse')
			->with('**Markdown**', false, false, false)
			->willReturn('<r><STRONG>Markdown</STRONG></r>');
		$this->litedown->expects(self::once())
			->method('render')
			->with('<t>**Markdown**</t>', true)
			->willReturn('<strong>Markdown</strong>');

		$content = $this->get_page_entity()
			->content_enable_markdown()
			->set_content('**Markdown**')
			->get_content_for_display();

		self::assertSame('<t>**Markdown**</t>', $content);
	}

	public function test_enabling_markdown_reparses_existing_content()
	{
		$this->litedown->expects(self::once())
			->method('parse')
			->with('Existing content', false, false, false)
			->willReturn('<t>Existing content</t>');

		$entity = $this->get_page_entity();
		$entity->set_content('Existing content');
		$entity->content_enable_markdown();

		self::assertTrue($entity->content_markdown_enabled());
	}
}
