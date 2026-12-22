<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\controller;

use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Response;
use Twig\Error\Error as TwigError;
use Twig\Error\LoaderError;
use phpbb\exception\http_exception;
use phpbb\log\log_interface;
use phpbb\pages\entity\page_interface;

/**
* Main controller
*/
class main_controller implements main_interface
{
	/** @var \phpbb\auth\auth */
	protected $auth;

	/** @var ContainerInterface */
	protected $container;

	/** @var \phpbb\controller\helper */
	protected $helper;

	/** @var \phpbb\language\language */
	protected $lang;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var log_interface */
	protected $log;

	/**
	* Constructor
	*
	* @param \phpbb\auth\auth         $auth      Authentication object
	* @param ContainerInterface       $container Service container interface
	* @param \phpbb\controller\helper $helper    Controller helper object
	* @param \phpbb\language\language $lang      Language object
	* @param \phpbb\template\template $template  Template object
	* @param \phpbb\user              $user      User object
	* @param log_interface $log Board log
	* @access public
	*/
	public function __construct(\phpbb\auth\auth $auth, ContainerInterface $container, \phpbb\controller\helper $helper, \phpbb\language\language $lang, \phpbb\template\template $template, \phpbb\user $user, log_interface $log)
	{
		$this->auth = $auth;
		$this->container = $container;
		$this->helper = $helper;
		$this->lang = $lang;
		$this->template = $template;
		$this->user = $user;
		$this->log = $log;
	}

	/**
	* Display the page
	*
	* @param string $route The route name for a page
	* @return Response A Symfony Response object
	* @throws http_exception
	* @access public
	*/
	public function display($route)
	{
		// Add the pages controller language file
		$this->lang->add_lang('pages_controller', 'phpbb/pages');

		// Load the page data to display
		$page = $this->load_page_data($route);

		// Set the page title
		$page_title = $page->get_title();

		// Assign the page data to template variables
		$this->template->assign_vars(array(
			'PAGE_TITLE'	=> $page_title,
			'PAGE_CONTENT'	=> $page->get_content_for_display(),
			'S_VIEWTOPIC'	=> $page->get_page_title_switch(), // true will trick page title into showing page name before site name
		));

		// Create breadcrumbs
		$this->template->assign_block_vars('navlinks', array(
			'FORUM_NAME'	=> $page_title,
			'U_VIEW_FORUM'	=> $this->helper->route('phpbb_pages_dynamic_route_' . $page->get_id()),
		));

		$template = $page->get_template();
		try
		{
			$template = $this->resolve_template($template);
			if ($template === page_interface::DEFAULT_TEMPLATE)
			{
				$this->require_template($template);
			}

			return $this->helper->render($template, $page_title);
		}
		catch (TwigError $exception)
		{
			$style_name = htmlspecialchars_decode($this->user->style['style_name'] ?? '', ENT_QUOTES);
			$details = array_map(static function ($value) {
				return utf8_encode_ncr(htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
			}, array($page->get_route(), $template, $style_name, $exception->getMessage()));
			$this->log->add('critical', $this->user->data['user_id'], $this->user->ip, 'ACP_PAGES_TEMPLATE_ERROR_LOG', false, $details);

			return $this->render_error_page();
		}
	}

	/**
	 * Return a generic HTTP 500 response, with a plain-text fallback if error rendering fails.
	 *
	 * @return Response
	 */
	private function render_error_page(): Response
	{
		try
		{
			return $this->helper->message('PAGE_RENDER_UNAVAILABLE', array(), 'INFORMATION', 500);
		}
		catch (\Throwable $exception)
		{
			// Send the generic message even if phpBB cannot render its error page.
			return new Response($this->lang->lang('PAGE_RENDER_UNAVAILABLE'), 500, array('Content-Type' => 'text/plain; charset=UTF-8'));
		}
	}

	/**
	* Choose the default when the visitor's style cannot load a custom template.
	*/
	private function resolve_template(string $template): string
	{
		if ($template === page_interface::DEFAULT_TEMPLATE)
		{
			return $template;
		}

		try
		{
			$this->require_template($template);
			return $template;
		}
		catch (LoaderError $exception)
		{
			return page_interface::DEFAULT_TEMPLATE;
		}
	}

	/**
	* Verify the visitor's style has a source file for the template.
	*
	* @throws LoaderError If the loader cannot resolve the template.
	*/
	private function require_template(string $template): void
	{
		if ($this->template->get_source_file_for_handle($template) === '')
		{
			throw new LoaderError('No source file found for template "' . $template . '".');
		}
	}

	/**
	* Load the page data
	*
	* @param string $route The route name for a page
	* @return page_interface $entity The entity object
	* @throws http_exception
	* @access public
	*/
	protected function load_page_data($route)
	{
		// Initiate the page entity
		/* @var $entity page_interface */
		$entity = $this->container->get('phpbb.pages.entity');

		// Load the requested page by route
		try
		{
			$entity->load(0, $route);
		}
		catch (\OutOfBoundsException | \InvalidArgumentException $e)
		{
			throw new http_exception(404, 'PAGE_NOT_AVAILABLE', array($route));
		}

		// Throw 404 error if page display to guests is disabled
		if (!$this->user->data['is_registered'] && !$entity->get_page_display_to_guests())
		{
			throw new http_exception(404, 'PAGE_NOT_AVAILABLE', array($route));
		}

		// Throw 404 error if page display is disabled and user is not an admin
		if (!$this->auth->acl_get('a_') && !$entity->get_page_display())
		{
			throw new http_exception(404, 'PAGE_NOT_AVAILABLE', array($route));
		}

		return $entity;
	}
}
