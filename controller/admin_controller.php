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

use phpbb\pages\url_helper;
use phpbb\pages\entity\page_interface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
* Admin controller
*/
class admin_controller implements admin_interface
{
	private const PREVIEW_MAX_BYTES = 256 * 1024;
	private const PAGE_STATUS_OPTIONS = [
		'all' => 'ACP_PAGES_ALL_STATUSES',
		'published' => 'ACP_PAGES_PUBLISHED',
		'members' => 'ACP_PAGES_PUBLISHED_NO_GUEST',
		'private' => 'ACP_PAGES_PRIVATE',
	];

	/** @var \phpbb\cache\driver\driver_interface */
	protected $cache;

	/** @var \phpbb\pages\routing\route_cache */
	protected $route_cache;

	/** @var \phpbb\controller\helper */
	protected $helper;

	/** @var \phpbb\language\language */
	protected $lang;

	/** @var \phpbb\log\log */
	protected $log;

	/** @var \phpbb\pages\operators\page_interface */
	protected $page_operator;

	/** @var \phpbb\request\request */
	protected $request;

	/** @var \phpbb\template\template */
	protected $template;

	/** @var \phpbb\user */
	protected $user;

	/** @var \phpbb\pagination */
	protected $pagination;

	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\path_helper */
	protected $path_helper;

	/** @var \phpbb\textformatter\data_access */
	protected $text_formatter_data;

	/** @var ContainerInterface */
	protected $container;

	/** @var \phpbb\event\dispatcher_interface */
	protected $dispatcher;

	/** @var string phpBB root path */
	protected $root_path;

	/** @var string phpEx */
	protected $php_ext;

	/** @var string Custom form action */
	protected $u_action;

	/**
	 * Constructor
	 *
	 * @param \phpbb\cache\driver\driver_interface  $cache            Cache driver interface
	 * @param \phpbb\pages\routing\route_cache      $route_cache      Route cache
	 * @param \phpbb\controller\helper              $helper           Controller helper object
	 * @param \phpbb\language\language              $lang             Language object
	 * @param \phpbb\log\log                        $log              The phpBB log system
	 * @param \phpbb\pages\operators\page_interface $page_operator    Pages operator object
	 * @param \phpbb\request\request                $request          Request object
	 * @param \phpbb\template\template              $template         Template object
	 * @param \phpbb\user                           $user             User object
	 * @param \phpbb\pagination                     $pagination       Pagination service
	 * @param \phpbb\config\config                  $config           Board configuration
	 * @param \phpbb\path_helper                    $path_helper      Board path helper
	 * @param \phpbb\textformatter\data_access      $text_formatter_data Text formatter data access
	 * @param ContainerInterface                    $phpbb_container  Service container for fresh page entities
	 * @param \phpbb\event\dispatcher_interface     $phpbb_dispatcher Event dispatcher
	 * @param string                                $root_path        phpBB root path
	 * @param string                                $php_ext          phpEx
	 * @access public
	 */
	public function __construct(\phpbb\cache\driver\driver_interface $cache, \phpbb\pages\routing\route_cache $route_cache, \phpbb\controller\helper $helper, \phpbb\language\language $lang, \phpbb\log\log $log, \phpbb\pages\operators\page_interface $page_operator, \phpbb\request\request $request, \phpbb\template\template $template, \phpbb\user $user, \phpbb\pagination $pagination, \phpbb\config\config $config, \phpbb\path_helper $path_helper, \phpbb\textformatter\data_access $text_formatter_data, ContainerInterface $phpbb_container, \phpbb\event\dispatcher_interface $phpbb_dispatcher, $root_path, $php_ext)
	{
		$this->cache = $cache;
		$this->route_cache = $route_cache;
		$this->helper = $helper;
		$this->lang = $lang;
		$this->log = $log;
		$this->page_operator = $page_operator;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->pagination = $pagination;
		$this->config = $config;
		$this->path_helper = $path_helper;
		$this->text_formatter_data = $text_formatter_data;
		$this->container = $phpbb_container;
		$this->dispatcher = $phpbb_dispatcher;
		$this->root_path = $root_path;
		$this->php_ext = $php_ext;
	}

	/**
	* Display the pages
	*
	* @return void
	* @access public
	*/
	public function display_pages()
	{
		add_form_key('phpbb_pages_purge_icons');

		$status = $this->request->variable('status', 'all');
		$status = isset(self::PAGE_STATUS_OPTIONS[$status]) ? $status : 'all';
		$query = trim(htmlspecialchars_decode($this->request->variable('q', '', true), ENT_COMPAT));
		$filters_active = $status !== 'all' || $query !== '';
		$pagination_url = $this->u_action;
		$limit = 10;

		if ($filters_active)
		{
			$matches = $this->get_filtered_pages($status, $query);
			$total = count($matches);
			if ($status !== 'all')
			{
				$pagination_url .= '&amp;status=' . $status;
			}
			if ($query !== '')
			{
				$pagination_url .= '&amp;q=' . rawurlencode($query);
			}
		}
		else
		{
			$total = $this->page_operator->get_total_pages();
		}

		$start = (int) $this->pagination->validate_start($this->request->variable('start', 0), $limit, $total);
		$start -= $start % $limit;
		$entities = $filters_active ? array_slice($matches, $start, $limit) : $this->page_operator->get_pages($limit, $start);

		// Process each page entity for display
		/* @var $entity \phpbb\pages\entity\page */
		foreach ($entities as $entity)
		{
			$route = $entity->get_route();
			$icon_font = $entity->get_icon_font();
			$icon_path = $icon_font ? '' : $this->page_operator->get_page_icon_path($route);

			// Set output block vars for display in the template
			$this->template->assign_block_vars('pages', array(
				'PAGES_TITLE'		=> $entity->get_title(),
				'PAGES_DESCRIPTION'	=> $entity->get_description(),
				'PAGES_ROUTE'		=> $route,
				'PAGES_TEMPLATE'	=> $entity->get_template(),
				'ICON_FONT'			=> $icon_font,
				'ICON_PATH'			=> url_helper::encode_url_path($icon_path),

				'STATUS'				=> $this->get_page_status($entity),

				'U_DELETE'			=> "{$this->u_action}&amp;action=delete&amp;page_id=" . $entity->get_id(),
				'U_EDIT'			=> "{$this->u_action}&amp;action=edit&amp;page_id=" . $entity->get_id(),
				'U_PAGES_ROUTE'		=> $this->helper->route('phpbb_pages_dynamic_route_' . $entity->get_id()),
			));
		}

		$this->pagination->generate_template_pagination($pagination_url, 'pagination', 'start', $total, $limit, $start);

		// Set output vars for display in the template
		$this->template->assign_vars(array(
			'U_ACTION'		=> $this->u_action,
			'U_ADD_PAGE'	=> "{$this->u_action}&amp;action=add",
			'U_ORDER_LINKS'	=> "{$this->u_action}&amp;action=order_links",
			'PAGE_STATUS_OPTIONS' => self::PAGE_STATUS_OPTIONS,
			'S_STATUS_FILTER' => $status,
			'S_SEARCH_QUERY' => $query,
			'S_FILTERS_ACTIVE' => $filters_active,
		));
	}

	/**
	 * Match decoded page content and metadata before paginating the list.
	 */
	private function get_filtered_pages(string $status, string $query): array
	{
		$query = utf8_strtolower($query);
		return array_filter($this->page_operator->get_pages(), function (page_interface $page) use ($status, $query) {
			if ($status !== 'all' && $this->get_page_status($page) !== $status)
			{
				return false;
			}
			if ($query === '')
			{
				return true;
			}

			$search_text = implode("\n", [
				$page->get_title(),
				$page->get_description(),
				$page->get_route(),
				$page->get_content_for_edit(),
			]);
			$search_text = htmlspecialchars_decode(utf8_decode_ncr($search_text), ENT_COMPAT);
			return strpos(utf8_strtolower($search_text), $query) !== false;
		});
	}

	private function get_page_status(page_interface $page): string
	{
		if (!$page->get_page_display())
		{
			return 'private';
		}

		return $page->get_page_display_to_guests() ? 'published' : 'members';
	}

	/**
	* Stage moves and save the link order for one location at a time.
	*/
	public function order_links()
	{
		$form_key = 'phpbb_pages_order_links';
		add_form_key($form_key);

		$order_url = "{$this->u_action}&amp;action=order_links";
		$location = $this->request->variable('location_id', 0);
		$groups = array();
		foreach ($this->page_operator->get_page_links(array(), 0, false) as $link)
		{
			if (!empty($link['page_link_location']))
			{
				$groups[$link['page_link_id']][$link['page_id']] = $link;
			}
		}
		$groups = array_filter($groups, static function ($links) {
			return count($links) > 1;
		});
		ksort($groups);

		$error = '';
		$save = $this->request->is_set_post('save_order');
		$move_up = $this->request->is_set_post('move_up');
		$move_down = $this->request->is_set_post('move_down');
		$links = $groups[$location] ?? array();
		$order = array_keys($links);
		$current_order = implode(',', $order);
		$focus_page = 0;
		$focus_up = false;
		if ($save || $move_up || $move_down)
		{
			$post = \phpbb\request\request_interface::POST;
			$draft = $this->request->variable('ordered_pages', '', false, $post);
			$submitted = preg_match('/^[1-9]\d*(?:,[1-9]\d*)*$/D', $draft) ? array_map('intval', explode(',', $draft)) : array();
			$sorted = $submitted;
			$expected = $order;
			sort($sorted);
			sort($expected);
			$matches_current = $links && $sorted === $expected && $this->request->variable('original_order', '', false, $post) === $current_order;
			if (!check_form_key($form_key))
			{
				$error = $this->lang->lang('FORM_INVALID');
				if ($matches_current)
				{
					$order = $submitted;
				}
			}
			else if (!$matches_current)
			{
				$error = $this->lang->lang('ACP_PAGES_ORDER_STALE');
			}
			else if ($save)
			{
				if ($this->page_operator->save_page_link_order($location, $submitted, $current_order))
				{
					$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'ACP_PAGES_LINK_ORDER_LOG', time(), array(
						$this->lang->lang(reset($links)['page_link_location']),
					));
					trigger_error($this->lang->lang('ACP_PAGES_ORDER_SAVED') . adm_back_link($order_url . '&amp;location_id=' . $location));
					return;
				}
				trigger_error($this->lang->lang('ACP_PAGES_ORDER_STALE') . adm_back_link($order_url . '&amp;location_id=' . $location), E_USER_WARNING);
				return;
			}
			else
			{
				$order = $submitted;
				$page_id = $this->request->variable($move_up ? 'move_up' : 'move_down', 0, false, $post);
				$index = array_search($page_id, $order, true);
				if ($index !== false)
				{
					$target = $index + ($move_up ? -1 : 1);
					if (isset($order[$target]))
					{
						$order[$index] = $order[$target];
						$order[$target] = $page_id;
						$focus_page = $page_id;
						$focus_up = $target > 0 && ($move_up || $target === count($order) - 1);
					}
				}
			}
		}

		if (!$links && $groups)
		{
			$location = key($groups);
			$links = $groups[$location];
			$order = array_keys($links);
			$current_order = implode(',', $order);
		}

		foreach ($groups as $id => $group)
		{
			$this->template->assign_block_vars('order_locations', array(
				'LABEL' => $this->lang->lang(reset($group)['page_link_location']),
				'U_ORDER' => $order_url . '&amp;location_id=' . $id,
				'S_SELECTED' => $id === $location,
			));
		}
		foreach ($order as $page_id)
		{
			$link = $links[$page_id];
			$icon_font = $link['page_icon_font'] ?? '';
			$icon_path = $icon_font ? '' : $this->page_operator->get_page_icon_path($link['page_route'] ?? '');

			$this->template->assign_block_vars('order_pages', array(
				'ID' => $page_id,
				'TITLE' => $link['page_title'],
				'ROUTE' => $link['page_route'],
				'ICON_FONT' => $icon_font,
				'ICON_PATH' => url_helper::encode_url_path($icon_path),
				'S_FOCUS_UP' => $page_id === $focus_page && $focus_up,
				'S_FOCUS_DOWN' => $page_id === $focus_page && !$focus_up,
			));
		}
		$this->template->assign_vars(array(
			'S_ORDER_CHANGED' => implode(',', $order) !== $current_order,
			'ORDER_ERROR' => $error,
			'ORDER_ORIGINAL' => $current_order,
			'ORDER_DRAFT' => implode(',', $order),
			'U_ACTION' => $order_url . '&amp;location_id=' . $location,
			'U_BACK' => $this->u_action,
		));
	}

	/**
	 * Add a page
	 *
	 * @return void
	 * @access public
	 * @throws \OutOfBoundsException
	 */
	public function add_page()
	{
		// Initiate a page entity
		/* @var $entity \phpbb\pages\entity\page */
		$entity = $this->container->get('phpbb.pages.entity');

		// Process the new page
		$this->add_edit_page_data($entity);

		// Set output vars for display in the template
		$this->template->assign_vars(array(
			'S_ADD_PAGE'	=> true,
			'U_ACTION'		=> "{$this->u_action}&amp;action=add",
		));
	}

	/**
	 * Edit a page
	 *
	 * @param int $page_id The page identifier to edit
	 * @return void
	 * @access public
	 * @throws \OutOfBoundsException
	 */
	public function edit_page($page_id)
	{
		try
		{
			// Initiate and load the page entity
			/* @var $entity \phpbb\pages\entity\page */
			$entity = $this->container->get('phpbb.pages.entity')->load($page_id);
		}
		catch (\OutOfBoundsException | \InvalidArgumentException $e)
		{
			trigger_error($this->lang->lang('ACP_PAGES_EDIT_ERRORED') . adm_back_link($this->u_action), E_USER_WARNING);
			return;
		}

		// Process the edited page
		$this->add_edit_page_data($entity);

		// Set output vars for display in the template
		$this->template->assign_vars(array(
			'S_EDIT_PAGE'	=> true,
			'U_VIEW_PAGE'	=> $this->helper->route('phpbb_pages_dynamic_route_' . $entity->get_id()),
			'U_ACTION'		=> "{$this->u_action}&amp;page_id={$page_id}&amp;action=edit",
		));
	}

	/**
	 * Render draft page content without saving.
	 */
	public function preview_page()
	{
		$response = new \phpbb\json_response();
		header('Cache-Control: no-store');
		if (!check_form_key('phpbb_pages_add_edit_page', -1))
		{
			$response->send(array('success' => false, 'message' => $this->lang->lang('FORM_INVALID')));
			return;
		}

		$post = \phpbb\request\request_interface::POST;
		$content = $this->request->variable('page_content', '', true, $post);
		if (strlen(htmlspecialchars_decode($content, ENT_QUOTES)) > self::PREVIEW_MAX_BYTES)
		{
			$response->send(array('success' => false, 'message' => $this->lang->lang('ACP_PAGES_PREVIEW_TOO_LARGE', self::PREVIEW_MAX_BYTES / 1024)));
			return;
		}

		$entity = $this->container->get('phpbb.pages.entity');
		foreach (array('bbcode', 'magic_url', 'smilies', 'markdown', 'html') as $option)
		{
			$enabled = $this->request->variable('parse_' . $option, false, false, $post);
			$entity->{($enabled ? 'content_enable_' : 'content_disable_') . $option}();
		}

		$entity->set_content($content);
		$response->send(array(
			'success' => true,
			'content' => $entity->get_content_for_display(),
			'smilies' => $this->get_preview_smilies(),
		));
	}

	/**
	 * Return URLs for registered image files in a dedicated board directory.
	 */
	private function get_preview_smilies(): array
	{
		$path = rtrim($this->config['smilies_path'], '/');
		$segments = explode('/', $path);
		if (!preg_match('#\A[\p{L}\p{N}_. -]+(?:/[\p{L}\p{N}_. -]+)*\z#u', $path) || array_intersect($segments, array('.', '..')))
		{
			return array();
		}

		$directory = $this->path_helper->get_web_root_path() . url_helper::encode_url_path($path) . '/';
		$urls = array();
		foreach ($this->text_formatter_data->get_smilies() as $smiley)
		{
			$file = $smiley['smiley_url'];
			if (preg_match('/\A[\p{L}\p{N}_. -]+\.(?:avif|gif|jpe?g|png|svg|webp)\z/iu', $file))
			{
				$urls[$directory . rawurlencode($file)] = true;
			}
		}

		return array_keys($urls);
	}

	/**
	 * Process page data to be added or edited
	 *
	 * @param \phpbb\pages\entity\page_interface $entity The page entity object
	 * @return void
	 * @access protected
	 * @throws \OutOfBoundsException
	 */
	protected function add_edit_page_data($entity)
	{
		// Create an array to collect errors that will be output to the user
		$errors = array();

		// Is the form submitted
		$submit = $this->request->is_set_post('submit');
		$saved_route = $entity->get_route();
		$saved_template = $entity->get_template();
		$installed_styles = $this->page_operator->get_installed_styles();
		$style_count = count($installed_styles);
		$all_styles = $this->lang->lang('ACP_PAGES_TEMPLATE_ALL_STYLES');

		/**
		 * Format the supported style names for display in the ACP.
		 *
		 * @param string[] $styles Supported style names
		 * @return string
		 */
		$format_styles = static function (array $styles) use ($style_count, $all_styles) {
			return $styles && count($styles) === $style_count ? $all_styles : implode(', ', $styles);
		};
		$template_styles = array_map($format_styles, $this->page_operator->get_page_template_styles($installed_styles));

		// Load posting language file for the BBCode editor
		$this->lang->add_lang('posting');

		// Add form key for form validation checks
		add_form_key('phpbb_pages_add_edit_page');

		// Collect form data
		$data = array(
			'page_title'				=> $this->request->variable('page_title', '', true),
			'page_route'				=> $this->request->variable('page_route', ''),
			'page_description'			=> $this->request->variable('page_description', '', true),
			'page_description_display'	=> $this->request->variable('page_description_display', false),
			'page_content'				=> $this->request->variable('page_content', '', true),
			'bbcode'					=> $this->request->variable('parse_bbcode', false),
			'magic_url'					=> $this->request->variable('parse_magic_url', false),
			'smilies'					=> $this->request->variable('parse_smilies', false),
			'markdown'					=> $this->request->variable('parse_markdown', false),
			'html'						=> $this->request->variable('parse_html', false),
			'page_template'				=> $this->request->variable('page_template', $saved_template, false, \phpbb\request\request_interface::POST),
			'page_links'				=> $this->request->variable('page_links', array(0), false, \phpbb\request\request_interface::POST),
			'page_icon_font'			=> $this->request->variable('page_icon_font', ''),
			'page_display'				=> $this->request->variable('page_display', 0),
			'page_display_to_guests'	=> $this->request->variable('page_guest_display', 0),
			'page_title_switch'			=> $this->request->variable('page_title_switch', 0),
		);
		if ($data['page_template'] === '')
		{
			$data['page_template'] = $saved_template;
		}

		// Grab the form data's message parsing options (possible values: 1 or 0)
		// If submit use the data from the form
		// If page edit use data stored in the entity
		// If page add use default values
		$content_parse_options = array(
			'bbcode'	=> $submit ? $data['bbcode'] : ($entity->get_id() ? $entity->content_bbcode_enabled() : 1),
			'magic_url'	=> $submit ? $data['magic_url'] : ($entity->get_id() ? $entity->content_magic_url_enabled() : 1),
			'smilies'	=> $submit ? $data['smilies'] : ($entity->get_id() ? $entity->content_smilies_enabled() : 1),
			'markdown'	=> $submit ? $data['markdown'] : ($entity->get_id() ? $entity->content_markdown_enabled() : 0),
			'html'		=> $submit ? $data['html'] : ($entity->get_id() ? $entity->content_html_enabled() : 0),
		);

		// Set the content parse options in the entity
		foreach ($content_parse_options as $function => $enabled)
		{
			$entity->{($enabled ? 'content_enable_' : 'content_disable_') . $function}();
		}

		// Purge temporary variable
		unset($content_parse_options);

		// If the form has been submitted, set all data and save it
		if ($submit)
		{
			// Test if the form is valid
			// Use -1 to allow unlimited time to submit form
			if (!check_form_key('phpbb_pages_add_edit_page', -1))
			{
				$errors[] = $this->lang->lang('FORM_INVALID');
			}

			// Map the form's page data fields to setters
			$map_fields = array(
				'set_title'						=> $data['page_title'],
				'set_route'						=> $data['page_route'],
				'set_description'				=> $data['page_description'],
				'set_description_display'		=> $data['page_description_display'],
				'set_content'					=> $data['page_content'],
				'set_template'					=> $data['page_template'],
				'set_icon_font'					=> $data['page_icon_font'],
				'set_page_display'				=> $data['page_display'],
				'set_page_display_to_guests'	=> $data['page_display_to_guests'],
				'set_page_title_switch'			=> $data['page_title_switch'],

			);
			$field_labels = array(
				'set_title' => 'ACP_PAGES_FORM_TITLE',
				'set_route' => 'ACP_PAGES_FORM_ROUTE',
				'set_description' => 'ACP_PAGES_FORM_DESC',
				'set_template' => 'ACP_PAGES_FORM_TEMPLATE',
				'set_icon_font' => 'ACP_PAGES_FORM_ICON_FONT',
			);

			// Set the mapped page data in the entity
			foreach ($map_fields as $entity_function => $page_data)
			{
				try
				{
					// Calling the $entity_function on the entity and passing it $page_data
					$entity->$entity_function($page_data);
					if ($entity_function === 'set_template' && empty($template_styles[$entity->get_template()])
						&& (!$entity->get_id() || $entity->get_template() !== $saved_template))
					{
						$errors[] = $this->lang->lang('ACP_PAGES_TEMPLATE_UNAVAILABLE');
					}
				}
				catch (\InvalidArgumentException $e)
				{
					// Catch exceptions and add them to errors array
					$errors[] = $this->lang->lang($field_labels[$entity_function]) . $this->lang->lang('COLON') . ' ' . $this->lang->lang($e->getMessage());
				}
			}

			// Purge temporary variable
			unset($map_fields);

			// Insert or update page
			if (empty($errors))
			{
				if ($entity->get_id())
				{
					// Save the edited page entity to the database
					$entity->save();

					// Save the page link location data
					$this->page_operator->insert_page_links($entity->get_id(), $data['page_links']);

					// Log the action
					$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'ACP_PAGES_EDITED_LOG', time(), array(utf8_encode_ncr($entity->get_title())));

					// The result message to use
					$message = 'ACP_PAGES_EDIT_SUCCESS';
				}
				else
				{
					// Add the new page entity to the database
					$entity = $this->page_operator->add_page($entity);

					// Save the page link location data (now that we can access the new id)
					$this->page_operator->insert_page_links($entity->get_id(), $data['page_links']);

					// Log the action
					$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'ACP_PAGES_ADDED_LOG', time(), array(utf8_encode_ncr($entity->get_title())));

					// The result message to use
					$message = 'ACP_PAGES_ADD_SUCCESS';
				}

				// Purge compiled routes so the route collection is rebuilt
				$this->route_cache->purge();

				// Show user confirmation of the page and provide link back to the previous screen
				trigger_error($this->lang->lang($message) . adm_back_link($this->u_action));
			}
		}

		/**
		* Event to add to Pages ACP add/edit pages
		*
		* @event phpbb.pages.acp_add_edit_page
		* @since 1.0.0-RC1
		*/
		$this->dispatcher->trigger_event('phpbb.pages.acp_add_edit_page');

		// Set template vars for Page Template select menu
		$this->create_page_template_options($template_styles, $entity->get_template());

		// Set template vars for Page Link Locations select menu
		$this->create_page_link_options($entity->get_id(), $submit ? $data['page_links'] : null);

		$icon_previews = array();
		foreach ($this->page_operator->get_page_icon_styles($installed_styles) as $route => $paths)
		{
			foreach ($paths as $path => $styles)
			{
				$icon_previews[$route][] = array(
					'path' => url_helper::encode_url_path($path),
					'styles' => $format_styles($styles),
				);
			}
		}

		$bbcode_help = $this->helper->route('phpbb_help_bbcode_controller');
		$bbcode_enabled = $entity->content_bbcode_enabled();
		$smilies_enabled = $entity->content_smilies_enabled();
		$route_url = generate_board_url() . '/' . (empty($this->config['enable_mod_rewrite']) ? 'app.' . $this->php_ext . '/' : '');

		// Set output vars for display in the template
		$this->template->assign_vars(array(
			'S_ERROR'			=> (bool) count($errors),
			'ERROR_MSG'			=> count($errors) ? implode('<br />', $errors) : '',
			'S_SAVED_TEMPLATE_UNAVAILABLE' => $entity->get_id() && empty($template_styles[$saved_template]),
			'PAGE_TEMPLATE_STYLES' => $template_styles[$entity->get_template()] ?? '',

			'PAGES_TITLE'		=> $submit ? $data['page_title'] : $entity->get_title(),
			'PAGES_ROUTE'		=> $submit ? $data['page_route'] : $saved_route,
			'PAGES_ROUTE_URL'	=> $route_url,
			'PAGES_SAVED_ROUTE'	=> $saved_route,
			'PAGES_CONTENT'		=> $submit ? $data['page_content'] : $entity->get_content_for_edit(),
			'PAGES_DESCRIPTION'	=> $submit ? $data['page_description'] : $entity->get_description(),
			'PAGES_ICON_FONT'	=> $submit ? $data['page_icon_font'] : $entity->get_icon_font(),
			'PAGES_ICON_PREVIEWS'	=> json_encode((object) $icon_previews),

			'S_PAGES_DISPLAY'			=> $entity->get_page_display(),
			'S_PAGES_GUEST_DISPLAY'		=> $entity->get_page_display_to_guests(),
			'S_PAGES_TITLE_SWITCH'		=> $entity->get_page_title_switch(),
			'S_PAGES_DESC_DISPLAY'		=> $entity->get_description_display(),

			'S_PARSE_BBCODE_CHECKED'	=> $bbcode_enabled,
			'S_PARSE_SMILIES_CHECKED'	=> $smilies_enabled,
			'S_PARSE_MAGIC_URL_CHECKED'	=> $entity->content_magic_url_enabled(),
			'S_PARSE_MARKDOWN_CHECKED'	=> $entity->content_markdown_enabled(),
			'S_PARSE_HTML_CHECKED'		=> $entity->content_html_enabled(),

			'U_BBCODE_HELP'	=> $bbcode_help,
			'BBCODE_STATUS'	=> $this->lang->lang($bbcode_enabled ? 'BBCODE_IS_ON' : 'BBCODE_IS_OFF', '<a href="' . $bbcode_help . '">', '</a>'),
			'IMG_STATUS'	=> $this->lang->lang($bbcode_enabled ? 'IMAGES_ARE_ON' : 'IMAGES_ARE_OFF'),
			'URL_STATUS'	=> $this->lang->lang($bbcode_enabled ? 'URL_IS_ON' : 'URL_IS_OFF'),
			'SMILIES_STATUS'	=> $this->lang->lang($smilies_enabled ? 'SMILIES_ARE_ON' : 'SMILIES_ARE_OFF'),

			'S_BBCODE_ALLOWED'	=> true,
			'S_SMILIES_ALLOWED'	=> true,
			'S_BBCODE_IMG'		=> true,
			'S_LINKS_ALLOWED'	=> true,

			'U_BACK'			=> $this->u_action,
		));

		// Build custom bbcodes array
		include_once $this->root_path . 'includes/functions_display.' . $this->php_ext;

		display_custom_bbcodes();
	}

	/**
	* Delete a page
	*
	* @param int $page_id The page identifier to delete
	* @return void
	* @access public
	*/
	public function delete_page($page_id)
	{
		try
		{
			// Initiate and load the page entity
			/* @var $entity \phpbb\pages\entity\page */
			$entity = $this->container->get('phpbb.pages.entity')->load($page_id);

			// Delete the page
			$this->page_operator->delete_page($page_id);

			// Purge compiled routes so the route collection is rebuilt
			$this->route_cache->purge();
		}
		catch (\OutOfBoundsException | \InvalidArgumentException $e)
		{
			// Display an error message if delete failed
			trigger_error($this->lang->lang('ACP_PAGES_DELETE_ERRORED') . adm_back_link($this->u_action), E_USER_WARNING);
			return;
		}

		// Log the action
		$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'ACP_PAGES_DELETED_LOG', time(), array(utf8_encode_ncr($entity->get_title())));

		// If AJAX was used, show user a result message
		if ($this->request->is_ajax())
		{
			$json_response = new \phpbb\json_response;
			$json_response->send(array(
				'MESSAGE_TITLE'	=> $this->lang->lang('INFORMATION'),
				'MESSAGE_TEXT'	=> $this->lang->lang('ACP_PAGES_DELETE_SUCCESS'),
				'REFRESH_DATA'	=> array(
					'time'	=> 3
				)
			));
		}
	}

	/**
	* Purge the page icon cache
	*
	* @return void
	* @access public
	*/
	public function purge_icons()
	{
		if (!check_form_key('phpbb_pages_purge_icons'))
		{
			trigger_error($this->lang->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
		}

		$this->cache->destroy(\phpbb\pages\operators\page::ICON_CACHE_KEY);
	}

	/**
	* Set page url
	*
	* @param string $u_action Custom form action
	* @return void
	* @access public
	*/
	public function set_page_url($u_action)
	{
		$this->u_action = $u_action;
	}

	/**
	* Set template var options for page template select menus
	*
	* @param array $template_styles Style coverage labels keyed by template
	* @param string $current Selected template name
	* @return void
	* @access protected
	*/
	protected function create_page_template_options(array $template_styles, $current)
	{
		if (!isset($template_styles[$current]))
		{
			$this->template->assign_block_vars('page_template_options', array(
				'VALUE' => $current,
				'STATUS' => $this->lang->lang('ACP_PAGES_TEMPLATE_MISSING'),
				'S_SELECTED' => true,
			));
		}

		foreach ($template_styles as $name => $styles)
		{
			$this->template->assign_block_vars('page_template_options', array(
				'VALUE' => $name,
				'STYLES' => $styles,
				'STATUS' => $styles ? '' : $this->lang->lang('ACP_PAGES_TEMPLATE_NO_STYLES'),
				'S_SELECTED' => $name === $current,
				'S_DISABLED' => !$styles && $name !== $current,
			));
		}
	}

	/**
	* Set template var options for page link location menus
	*
	* @param int $page_id Page identifier
	* @param array|null $current Submitted link locations, or null to load saved selections
	* @return void
	* @access protected
	*/
	protected function create_page_link_options($page_id = 0, $current = null)
	{
		// Get all page links assigned to the page (if it's being edited)
		if ($current === null)
		{
			$current = $page_id ? array_column($this->page_operator->get_page_links([$page_id]), 'page_link_id') : [];
		}

		$groups = [
			'ACP_PAGES_LINK_GROUP_NAVIGATION'	=> ['NAV_BAR_LINKS_BEFORE', 'NAV_BAR_LINKS_AFTER', 'NAV_BAR_CRUMBS_BEFORE', 'NAV_BAR_CRUMBS_AFTER'],
			'ACP_PAGES_LINK_GROUP_QUICK_LINKS'	=> ['QUICK_LINK_MENU_BEFORE', 'QUICK_LINK_MENU_AFTER'],
			'ACP_PAGES_LINK_GROUP_FOOTER'		=> ['FOOTER_TIMEZONE_BEFORE', 'FOOTER_TIMEZONE_AFTER', 'FOOTER_TEAMS_BEFORE', 'FOOTER_TEAMS_AFTER', 'FOOTER_COPYRIGHT_BEFORE', 'FOOTER_COPYRIGHT_AFTER'],
		];
		$known_locations = array_fill_keys(array_merge(...array_values($groups)), []);
		$other_options = [];

		foreach ($this->page_operator->get_link_locations() as $link)
		{
			$location = $link['page_link_location'];
			$is_known = isset($known_locations[$location]);
			$option = [
				'VALUE'			=> $link['page_link_id'],
				'LABEL'			=> $this->lang->lang($is_known ? 'ACP_PAGES_LINK_OPTION_' . $location : $location),
				'S_SELECTED'	=> in_array($link['page_link_id'], $current),
			];
			if ($is_known)
			{
				$known_locations[$location][] = $option;
			}
			else
			{
				$other_options[] = $option;
			}
		}

		$group_options = [];
		foreach ($groups as $group => $locations)
		{
			$matching_locations = array_intersect_key($known_locations, array_flip($locations));
			$group_options[$group] = array_merge(...array_values($matching_locations));
		}
		$group_options['ACP_PAGES_LINK_GROUP_OTHER'] = $other_options;

		foreach (array_filter($group_options) as $group => $options)
		{
			$this->template->assign_block_vars('page_link_groups', [
				'LABEL'		=> $this->lang->lang($group),
				'OPTIONS'	=> $options,
			]);
		}
	}
}
