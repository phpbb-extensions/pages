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

use phpbb\cache\driver\driver_interface;
use phpbb\config\config;
use phpbb\controller\helper;
use phpbb\event\dispatcher_interface;
use phpbb\json_response;
use phpbb\language\language;
use phpbb\log\log;
use phpbb\pages\entity\page_interface;
use phpbb\pages\operators\page as page_operator;
use phpbb\pages\operators\page_interface as page_operator_interface;
use phpbb\pages\routing\route_cache;
use phpbb\pages\url_helper;
use phpbb\pagination;
use phpbb\path_helper;
use phpbb\request\request;
use phpbb\request\request_interface;
use phpbb\template\template;
use phpbb\textformatter\data_access;
use phpbb\user;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
* Admin controller
*/
class admin_controller implements admin_interface
{
	private const PREVIEW_MAX_BYTES = 256 * 1024;
	private const SEARCH_BATCH_SIZE = 16;
	private const LIST_QUERY_STRING_MAX_BYTES = 2048;

	private const PAGE_STATUS_OPTIONS = [
		'all' => 'ACP_PAGES_ALL_STATUSES',
		'published' => 'ACP_PAGES_PUBLISHED',
		'members' => 'ACP_PAGES_PUBLISHED_NO_GUEST',
		'private' => 'ACP_PAGES_PRIVATE',
	];

	/** @var driver_interface */
	protected $cache;

	/** @var route_cache */
	protected $route_cache;

	/** @var helper */
	protected $helper;

	/** @var language */
	protected $lang;

	/** @var log */
	protected $log;

	/** @var page_operator_interface */
	protected $page_operator;

	/** @var request */
	protected $request;

	/** @var template */
	protected $template;

	/** @var user */
	protected $user;

	/** @var pagination */
	protected $pagination;

	/** @var config */
	protected $config;

	/** @var path_helper */
	protected $path_helper;

	/** @var data_access */
	protected $text_formatter_data;

	/** @var ContainerInterface */
	protected $container;

	/** @var dispatcher_interface */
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
	 * @param driver_interface $cache
	 * @param route_cache $route_cache
	 * @param helper $helper
	 * @param language $lang
	 * @param log $log
	 * @param page_operator_interface $page_operator
	 * @param request $request
	 * @param template $template
	 * @param user $user
	 * @param pagination $pagination
	 * @param config $config
	 * @param path_helper $path_helper
	 * @param data_access $text_formatter_data
	 * @param ContainerInterface $phpbb_container Service container for fresh page entities
	 * @param dispatcher_interface $phpbb_dispatcher
	 * @param string $root_path phpBB root path
	 * @param string $php_ext PHP file extension
	 */
	public function __construct(
		driver_interface $cache,
		route_cache $route_cache,
		helper $helper,
		language $lang,
		log $log,
		page_operator_interface $page_operator,
		request $request,
		template $template,
		user $user,
		pagination $pagination,
		config $config,
		path_helper $path_helper,
		data_access $text_formatter_data,
		ContainerInterface $phpbb_container,
		dispatcher_interface $phpbb_dispatcher,
		$root_path,
		$php_ext
	)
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

		[$status, $query, $encoded_query] = $this->get_list_filters();
		$query_too_long = $query !== '' && $encoded_query === '';
		$pagination_url = $this->get_list_url($status, $encoded_query);
		$limit = 10;
		$start = $this->request->variable('start', 0);
		$start = max(0, $start - $start % $limit);
		if ($query_too_long)
		{
			$pages = [];
			$total = $start = 0;
		}
		else if ($query === '')
		{
			$total = $this->page_operator->get_total_pages($status);
			$start = (int) $this->pagination->validate_start($start, $limit, $total);
			$pages = array_map([$this, 'get_list_page_data'], $this->page_operator->get_pages($limit, $start, $status));
		}
		else
		{
			[$pages, $total] = $this->search_pages($status, $query, $start, $limit);
			$start = (int) $this->pagination->validate_start($start, $limit, $total);
		}

		$list_url = $this->get_list_url($status, $encoded_query, $start);
		foreach ($pages as $page)
		{
			$icon_path = $page['ICON_FONT'] ? '' : $this->page_operator->get_page_icon_path($page['PAGES_ROUTE']);

			$this->template->assign_block_vars('pages', $page + array(
				'ICON_PATH'			=> url_helper::encode_url_path($icon_path),
				'U_DELETE'			=> $this->get_list_action_url($list_url, 'delete', $page['ID']),
				'U_EDIT'			=> $this->get_list_action_url($list_url, 'edit', $page['ID']),
				'U_PAGES_ROUTE'		=> $this->helper->route('phpbb_pages_dynamic_route_' . $page['ID']),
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
			'S_SEARCH_QUERY_TOO_LONG' => $query_too_long,
			'S_FILTERS_ACTIVE' => $status !== 'all' || $query !== '',
		));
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
			$post = request_interface::POST;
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
		/** @var page_interface $entity */
		$entity = $this->container->get('phpbb.pages.entity');
		$this->add_edit_page_data($entity, $this->u_action);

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
		[$status, , $encoded_query] = $this->get_list_filters();
		$list_url = $this->get_list_url($status, $encoded_query, $this->request->variable('start', 0));
		try
		{
			/** @var page_interface $entity */
			$entity = $this->container->get('phpbb.pages.entity')->load($page_id);
		}
		catch (\OutOfBoundsException | \InvalidArgumentException $e)
		{
			trigger_error($this->lang->lang('ACP_PAGES_EDIT_ERRORED') . adm_back_link($list_url), E_USER_WARNING);
			return;
		}

		$this->add_edit_page_data($entity, $list_url);

		// Set output vars for display in the template
		$this->template->assign_vars(array(
			'S_EDIT_PAGE'	=> true,
			'U_VIEW_PAGE'	=> $this->helper->route('phpbb_pages_dynamic_route_' . $entity->get_id()),
			'U_ACTION'		=> $list_url . "&amp;page_id={$page_id}&amp;action=edit",
		));
	}

	/**
	 * Render draft page content without saving.
	 */
	public function preview_page()
	{
		$response = new json_response();
		header('Cache-Control: no-store');
		if (!check_form_key('phpbb_pages_add_edit_page', -1))
		{
			$response->send(array('success' => false, 'message' => $this->lang->lang('FORM_INVALID')));
			return;
		}

		$post = request_interface::POST;
		$content = $this->request->variable('page_content', '', true, $post);
		if (strlen(htmlspecialchars_decode($content, ENT_QUOTES)) > self::PREVIEW_MAX_BYTES)
		{
			$response->send(array('success' => false, 'message' => $this->lang->lang('ACP_PAGES_PREVIEW_TOO_LARGE', self::PREVIEW_MAX_BYTES / 1024)));
			return;
		}

		/** @var page_interface $entity */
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
	 *
	 * @return string[]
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
	 * @param page_interface $entity Page being created or edited
	 * @param string $list_url ACP list URL with the current list context
	 * @return void
	 * @access protected
	 * @throws \OutOfBoundsException
	 */
	protected function add_edit_page_data($entity, string $list_url)
	{
		$errors = array();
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
			'page_template'				=> $this->request->variable('page_template', $saved_template, false, request_interface::POST),
			'page_links'				=> $this->request->variable('page_links', array(0), false, request_interface::POST),
			'page_icon_font'			=> $this->request->variable('page_icon_font', ''),
			'page_display'				=> $this->request->variable('page_display', 0),
			'page_display_to_guests'	=> $this->request->variable('page_guest_display', 0),
			'page_title_switch'			=> $this->request->variable('page_title_switch', 0),
		);
		if ($data['page_template'] === '')
		{
			$data['page_template'] = $saved_template;
		}

		$content_parse_options = [
			'bbcode' => true,
			'magic_url' => true,
			'smilies' => true,
			'markdown' => false,
			'html' => false,
		];

		if ($submit || $entity->get_id())
		{
			foreach (array_keys($content_parse_options) as $option)
			{
				$content_parse_options[$option] = $submit
					? $this->request->variable('parse_' . $option, false)
					: $entity->{'content_' . $option . '_enabled'}();
			}
		}

		// Apply Markdown and HTML last because they can override other options.
		foreach ($content_parse_options as $option => $enabled)
		{
			$entity->{($enabled ? 'content_enable_' : 'content_disable_') . $option}();
		}

		// If the form has been submitted, set all data and save it
		if ($submit)
		{
			// Allow unlimited time to submit the edit form.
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

			foreach ($map_fields as $setter => $value)
			{
				try
				{
					$entity->$setter($value);
					if ($setter === 'set_template' && empty($template_styles[$entity->get_template()])
						&& (!$entity->get_id() || $entity->get_template() !== $saved_template))
					{
						$errors[] = $this->lang->lang('ACP_PAGES_TEMPLATE_UNAVAILABLE');
					}
				}
				catch (\InvalidArgumentException $e)
				{
					$errors[] = $this->lang->lang($field_labels[$setter]) . $this->lang->lang('COLON') . ' ' . $this->lang->lang($e->getMessage());
				}
			}

			if (empty($errors))
			{
				if ($entity->get_id())
				{
					$entity->save();
					$log_operation = 'ACP_PAGES_EDITED_LOG';
					$message = 'ACP_PAGES_EDIT_SUCCESS';
				}
				else
				{
					$entity = $this->page_operator->add_page($entity);
					$log_operation = 'ACP_PAGES_ADDED_LOG';
					$message = 'ACP_PAGES_ADD_SUCCESS';
				}

				$this->page_operator->insert_page_links($entity->get_id(), $data['page_links']);
				$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, $log_operation, time(), array(utf8_encode_ncr($entity->get_title())));
				$this->route_cache->purge();

				trigger_error($this->lang->lang($message) . adm_back_link($list_url));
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

			'U_BACK'			=> $list_url,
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
		[$status, , $encoded_query] = $this->get_list_filters();
		$list_url = $this->get_list_url($status, $encoded_query, $this->request->variable('start', 0));
		try
		{
			/** @var page_interface $entity */
			$entity = $this->container->get('phpbb.pages.entity')->load($page_id);

			$this->page_operator->delete_page($page_id);
			$this->route_cache->purge();
		}
		catch (\OutOfBoundsException | \InvalidArgumentException $e)
		{
			// Display an error message if delete failed
			trigger_error($this->lang->lang('ACP_PAGES_DELETE_ERRORED') . adm_back_link($list_url), E_USER_WARNING);
			return;
		}

		// Log the action
		$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'ACP_PAGES_DELETED_LOG', time(), array(utf8_encode_ncr($entity->get_title())));

		// If AJAX was used, show user a result message
		if ($this->request->is_ajax())
		{
			$response = new json_response();
			$response->send(array(
				'MESSAGE_TITLE'	=> $this->lang->lang('INFORMATION'),
				'MESSAGE_TEXT'	=> $this->lang->lang('ACP_PAGES_DELETE_SUCCESS'),
				'REFRESH_DATA'	=> array(
					'time'	=> 0,
					'url'	=> str_replace('&amp;', '&', $list_url),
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

		$this->cache->destroy(page_operator::ICON_CACHE_KEY);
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

	/**
	 * Read the visibility and search filters. Omit the encoded value for oversized queries.
	 *
	 * @return array{string, string, string} Visibility, search text, and encoded search text
	 */
	private function get_list_filters(): array
	{
		$status = $this->request->variable('status', 'all');
		$status = isset(self::PAGE_STATUS_OPTIONS[$status]) ? $status : 'all';
		$query = htmlspecialchars_decode($this->request->variable('q', '', true), ENT_COMPAT);
		$query = preg_replace('/\A\s+|\s+\z/u', '', $query) ?? '';
		$encoded_query = rawurlencode($query);
		// Budget for the longest row action, including the ACP base URL and pagination offset.
		$list_url = $this->get_list_url($status, $encoded_query, PHP_INT_MAX);
		$delete_url = $this->get_list_action_url($list_url, 'delete', PHP_INT_MAX);
		$query_string = parse_url(str_replace('&amp;', '&', $delete_url), PHP_URL_QUERY);
		return [$status, $query, strlen((string) $query_string) <= self::LIST_QUERY_STRING_MAX_BYTES ? $encoded_query : ''];
	}

	/**
	 * Build the ACP list URL with its active filters and page offset.
	 *
	 * @param string $status Visibility filter
	 * @param string $encoded_query URL-encoded search text, or an empty string if omitted
	 * @param int $start Page offset, or zero for the first page
	 * @return string ACP list URL with HTML-escaped separators
	 */
	private function get_list_url(string $status, string $encoded_query, int $start = 0): string
	{
		$url = $this->u_action;
		if ($status !== 'all')
		{
			$url .= '&amp;status=' . $status;
		}
		if ($encoded_query !== '')
		{
			$url .= '&amp;q=' . $encoded_query;
		}
		if ($start > 0)
		{
			$url .= '&amp;start=' . $start;
		}
		return $url;
	}

	/**
	 * Build an ACP row action URL while preserving the list filters and offset.
	 *
	 * @param string $list_url ACP list URL with HTML-escaped separators
	 * @param string $action Row action
	 * @param int $page_id Page identifier
	 * @return string Row action URL with HTML-escaped separators
	 */
	private function get_list_action_url(string $list_url, string $action, int $page_id): string
	{
		return $list_url . '&amp;action=' . $action . '&amp;page_id=' . $page_id;
	}

	/**
	 * Extract the metadata needed by the ACP list.
	 *
	 * @param page_interface $page Page entity
	 * @return array List row fields
	 */
	private function get_list_page_data(page_interface $page): array
	{
		return [
			'ID' => $page->get_id(),
			'PAGES_TITLE' => $page->get_title(),
			'PAGES_DESCRIPTION' => $page->get_description(),
			'PAGES_ROUTE' => $page->get_route(),
			'PAGES_TEMPLATE' => $page->get_template(),
			'ICON_FONT' => $page->get_icon_font(),
			'STATUS' => $this->get_page_status($page),
		];
	}

	/**
	 * Normalize Unicode text and fold case for substring matching.
	 *
	 * @param string $text UTF-8 search query or searchable page text
	 * @return string Normalized, case-folded text
	 */
	private function fold_search_text(string $text): string
	{
		$text = utf8_normalize_nfc($text);
		if (defined('MB_CASE_FOLD'))
		{
			return mb_convert_case($text, MB_CASE_FOLD, 'UTF-8');
		}

		return utf8_case_fold($text);
	}

	/**
	 * Search page bodies in small batches and retain only matching list metadata.
	 *
	 * @param string $status Visibility filter
	 * @param string $query Search text
	 * @param int $start Requested page offset
	 * @param int $limit Number of results per page
	 * @return array{0: array[], 1: int} List rows and total match count
	 */
	private function search_pages(string $status, string $query, int $start, int $limit): array
	{
		$after_id = 0;
		$total = 0;
		$pages = [];
		$folded_query = $this->fold_search_text($query);

		while ($batch = $this->page_operator->get_pages(self::SEARCH_BATCH_SIZE, 0, $status, $after_id))
		{
			foreach ($batch as $page)
			{
				$after_id = $page->get_id();
				$search_text = implode("\n", [
					$page->get_title(),
					$page->get_description(),
					$page->get_route(),
					$page->get_content_for_edit(),
				]);
				$search_text = htmlspecialchars_decode(utf8_decode_ncr($search_text), ENT_COMPAT);
				if (strpos($this->fold_search_text($search_text), $folded_query) === false)
				{
					continue;
				}

				// Keep the last available page until we reach the requested one.
				if ($total <= $start && $total % $limit === 0)
				{
					$pages = [];
				}
				if ($total - $start < $limit)
				{
					$pages[] = $this->get_list_page_data($page);
				}
				$total++;
			}
			unset($batch, $page, $search_text);
		}

		return [$pages, $total];
	}

	/**
	 * Get the status used by the ACP list and filter.
	 *
	 * @param page_interface $page Page to classify
	 * @return string Status key from PAGE_STATUS_OPTIONS
	 */
	private function get_page_status(page_interface $page): string
	{
		if (!$page->get_page_display())
		{
			return 'private';
		}

		return $page->get_page_display_to_guests() ? 'published' : 'members';
	}
}
