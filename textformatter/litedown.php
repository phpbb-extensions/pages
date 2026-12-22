<?php
/**
 *
 * Pages extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 phpBB Limited <https://www.phpbb.com>
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbb\pages\textformatter;

use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Enables LiteDown only while parsing Pages content
 */
class litedown
{
	/** @var ContainerInterface */
	protected $container;

	/** @var \phpbb\event\dispatcher_interface */
	protected $dispatcher;

	/**
	 * @param ContainerInterface $container Service container
	 * @param \phpbb\event\dispatcher_interface $dispatcher Event dispatcher
	 */
	public function __construct(ContainerInterface $container, \phpbb\event\dispatcher_interface $dispatcher)
	{
		$this->container = $container;
		$this->dispatcher = $dispatcher;
	}

	/**
	 * Parse Pages content with LiteDown
	 *
	 * @param string $text          Unparsed content
	 * @param bool   $allow_bbcode  Allow BBCode
	 * @param bool   $allow_urls    Allow magic URLs
	 * @param bool   $allow_smilies Allow smilies
	 * @param bool   $decode_entities Decode request-escaped HTML entities
	 * @return string Parsed XML
	 */
	public function parse($text, $allow_bbcode, $allow_urls, $allow_smilies, $decode_entities = true)
	{
		// Apply the same per-message formatter policy as the regular Pages parser.
		// Otherwise listeners can inherit options from an earlier parse in this request.
		$options = $this->dispatcher->trigger_event('core.message_parser_check_message', array(
			'allow_bbcode' => (bool) $allow_bbcode,
			'allow_magic_url' => (bool) $allow_urls,
			'allow_smilies' => (bool) $allow_smilies,
			'allow_img_bbcode' => true,
			'allow_flash_bbcode' => true,
			'allow_quote_bbcode' => true,
			'allow_url_bbcode' => true,
			'update_this_message' => true,
			'mode' => 'phpbb_pages',
			'message' => $text,
			'bbcode_bitfield' => '',
			'bbcode_uid' => '',
			'return' => false,
			'warn_msg' => array(),
		));

		/** @var \phpbb\textformatter\s9e\parser $parser */
		$parser = $this->container->get('phpbb.pages.text_formatter.parser');

		$options['allow_bbcode'] ? $parser->enable_bbcodes() : $parser->disable_bbcodes();
		$options['allow_magic_url'] ? $parser->enable_magic_url() : $parser->disable_magic_url();
		$options['allow_smilies'] ? $parser->enable_smilies() : $parser->disable_smilies();
		foreach (array('img', 'flash', 'quote', 'url') as $bbcode)
		{
			$options['allow_' . $bbcode . '_bbcode'] ? $parser->enable_bbcode($bbcode) : $parser->disable_bbcode($bbcode);
		}
		$parser->set_vars(array(
			'max_font_size'  => 0,
			'max_img_height' => 0,
			'max_img_width'  => 0,
			'max_smilies'    => 0,
			'max_urls'       => 0,
		));

		return $parser->parse($decode_entities ? html_entity_decode($options['message'], ENT_QUOTES) : $options['message']);
	}

	/**
	 * Render parsed Pages Markdown
	 *
	 * @param string $xml         Parsed XML
	 * @param bool   $censor_text Whether to apply word censors
	 * @return string Rendered HTML
	 */
	public function render($xml, $censor_text = true)
	{
		/** @var \phpbb\textformatter\s9e\renderer $renderer */
		$renderer = $this->container->get('phpbb.pages.text_formatter.renderer');
		$old_censor = $renderer->get_viewcensors();

		if (!$censor_text && $old_censor)
		{
			$renderer->set_viewcensors(false);
		}

		try
		{
			return $renderer->render($xml);
		}
		finally
		{
			if (!$censor_text && $old_censor)
			{
				$renderer->set_viewcensors($old_censor);
			}
		}
	}
}
