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
class pages_functional_base extends \phpbb_functional_test_case
{
	/**
	* Define the extensions to be tested
	*
	* @return array vendor/name of extension(s) to test
	*/
	protected static function setup_extensions()
	{
		return array('phpbb/pages');
	}

	/**
	* Set the test board's start date before the ACP login required to enable Pages.
	*
	* @param string $extension Extension name
	* @return void
	*/
	public function install_ext($extension): void
	{
		$config = new \phpbb\config\db($this->get_db(), $this->get_cache_driver(), self::$config['table_prefix'] . 'config');
		$config->set('board_startdate', time() - 86400);

		parent::install_ext($extension);
	}

	protected function setUp(): void
	{
		parent::setUp();

		// Load all of Pages language files
		$this->add_lang_ext('phpbb/pages', array(
			'info_acp_pages',
			'pages_acp',
			'pages_common',
			'pages_controller',
		));
	}

	/**
	* Creates a page
	*
	* Be sure to call admin_login() before creating
	*
	* @param string $page_title
	* @param string $page_content
	* @param array $additional_form_data Additional form data to be sent
	* @return string
	*/
	public function create_page($page_title, $page_content, $additional_form_data = array())
	{
		$form_data = array_merge(array(
			'page_title'		=> $page_title,
			'page_content'		=> $page_content,
			'page_route'		=> str_replace('.', '_', uniqid('fn_', true)),
			'page_description'	=> '',
			'page_description_display'	=> false,
			'parse_bbcode'		=> true,
			'parse_smilies'		=> true,
			'parse_magic_url'	=> true,
			'parse_html'		=> false,
			'parse_markdown'	=> false,
			'page_template'		=> 'pages_default.html',
			'page_links'		=> array(2),
			'page_display'		=> 1,
			'page_guest_display'=> 1,
			'page_title_switch'	=> 0,
			'page_icon_font'	=> 'book-open',
		), $additional_form_data);

		$crawler = self::request('GET', "adm/index.php?i=\\phpbb\\pages\\acp\\pages_module&mode=manage&action=add&sid={$this->sid}");
		$this->assertContainsLang('ACP_PAGES_CREATE_PAGE', $crawler->text());

		$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
		$crawler->filter('#page_links input')->each(static function ($checkbox, $index) use ($form, $form_data) {
			$form['page_links[' . $index . ']']->setValue(in_array((int) $checkbox->attr('value'), $form_data['page_links']));
		});
		unset($form_data['page_links']);
		$crawler = self::submit($form, $form_data);
		$error = $crawler->filter('.errorbox')->count() ? $crawler->filter('.errorbox')->text() : '';
		self::assertGreaterThan(0, $crawler->filter('.successbox')->count(), $error);
		$this->assertContainsLang('ACP_PAGES_ADD_SUCCESS', $crawler->text());

		return $form_data['page_route'];
	}
}
