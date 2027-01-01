<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\operators;

use phpbb\pages\storage\icon_storage;

/**
* Operator for a set of pages
*/
class page implements page_interface
{
	public const ICON_CACHE_KEY = '_pages_link_icons';

	/** @var \phpbb\cache\driver\driver_interface */
	protected $cache;

	/** @var \phpbb\pages\entity\factory */
	protected $entity_factory;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var \phpbb\extension\manager */
	protected $extension_manager;

	/** @var icon_storage */
	protected $icon_storage;

	/** @var \phpbb\user */
	protected $user;

	/** @var array|null */
	private $page_icons;

	/** @var string */
	protected $pages_table;

	/** @var string */
	protected $pages_links_table;

	/** @var string */
	protected $pages_pages_links_table;

	/**
	* Constructor
	*
	* @param \phpbb\cache\driver\driver_interface $cache                    Cache driver interface
	* @param \phpbb\pages\entity\factory         $entity_factory           Page entity factory
	* @param \phpbb\db\driver\driver_interface    $db                       Database connection
	* @param \phpbb\extension\manager             $extension_manager        Extension manager object
	* @param icon_storage                         $icon_storage            Custom icon storage
	* @param \phpbb\user                          $user                     User object
	* @param string                               $pages_table              Table name
	* @param string                               $pages_links_table        Table name
	* @param string                               $pages_pages_links_table  Table name
	* @access public
	*/
	public function __construct(\phpbb\cache\driver\driver_interface $cache, \phpbb\pages\entity\factory $entity_factory, \phpbb\db\driver\driver_interface $db, \phpbb\extension\manager $extension_manager, icon_storage $icon_storage, \phpbb\user $user, $pages_table, $pages_links_table, $pages_pages_links_table)
	{
		$this->cache = $cache;
		$this->entity_factory = $entity_factory;
		$this->db = $db;
		$this->extension_manager = $extension_manager;
		$this->user = $user;
		$this->pages_table = $pages_table;
		$this->pages_links_table = $pages_links_table;
		$this->pages_pages_links_table = $pages_pages_links_table;
		$this->icon_storage = $icon_storage;
	}

	/**
	 * Create an empty page entity.
	 *
	 * @return \phpbb\pages\entity\page_interface
	 */
	public function create_page()
	{
		return $this->entity_factory->create();
	}

	/**
	 * Get one page by identifier or route.
	 *
	 * @param int $id Page identifier
	 * @param string $route Page route
	 * @return \phpbb\pages\entity\page_interface
	 * @throws \OutOfBoundsException If the page is missing
	 * @throws \InvalidArgumentException If stored page data is invalid
	 */
	public function get_page($id = 0, $route = '')
	{
		$sql_where = ($id !== 0)
			? 'page_id = ' . (int) $id
			: "page_route = '" . $this->db->sql_escape($route) . "'";

		$sql = 'SELECT *
			FROM ' . $this->pages_table . '
			WHERE ' . $sql_where;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if ($row === false)
		{
			throw new \OutOfBoundsException('PAGE_NOT_FOUND');
		}

		return $this->create_page()->hydrate($row);
	}

	/**
	 * Get pages in ascending ID order.
	 *
	 * @param int $limit
	 * @param int $start
	 * @param string $status Visibility filter
	 * @param int $after_id Only include IDs greater than this value when positive
	 * @return array Array of page data entities
	 * @throws \InvalidArgumentException If stored page data is invalid
	 * @access public
	 */
	public function get_pages($limit = 0, $start = 0, $status = 'all', $after_id = 0)
	{
		$entities = array();
		$where = $this->get_page_status_condition($status);
		if ($after_id > 0)
		{
			$where .= ' AND page_id > ' . (int) $after_id;
		}

		// Load all page data from the database
		$sql = 'SELECT *
			FROM ' . $this->pages_table . '
			WHERE ' . $where . '
			ORDER BY page_id ASC';
		$result = $this->db->sql_query_limit($sql, $limit, $start);

		while ($row = $this->db->sql_fetchrow($result))
		{
			$entities[] = $this->create_page()->hydrate($row);
		}
		$this->db->sql_freeresult($result);

		// Return all page entities
		return $entities;
	}

	/**
	* Add a page
	*
	* @param \phpbb\pages\entity\page_interface $entity Page entity with new data to insert
	* @return \phpbb\pages\entity\page_interface Added page entity
	* @throws \LogicException If the entity already exists
	* @throws \OutOfBoundsException If the inserted page cannot be reloaded
	* @throws \InvalidArgumentException If stored page data is invalid
	* @access public
	*/
	public function add_page($entity)
	{
		if ($entity->get_id())
		{
			throw new \LogicException('PAGE_ALREADY_INSERTED');
		}

		$data = array_diff_key($entity->get_data(), array('page_id' => null));
		$sql = 'INSERT INTO ' . $this->pages_table . ' ' . $this->db->sql_build_array('INSERT', $data);
		$this->db->sql_query($sql);
		$page_id = (int) $this->db->sql_last_inserted_id();

		return $this->get_page($page_id);
	}

	/**
	 * Persist changes to an existing page.
	 *
	 * @param \phpbb\pages\entity\page_interface $entity Page entity
	 * @return \phpbb\pages\entity\page_interface Persisted page entity
	 * @throws \LogicException If the entity is new
	 * @throws \OutOfBoundsException If the page is missing
	 * @throws \InvalidArgumentException If stored page data is invalid
	 */
	public function save_page($entity)
	{
		$page_id = $entity->get_id();
		if (!$page_id)
		{
			throw new \LogicException('PAGE_NOT_INSERTED');
		}

		$changes = array_diff_key($entity->get_changes(), array('page_id' => null));
		if (!empty($changes))
		{
			$sql = 'UPDATE ' . $this->pages_table . '
				SET ' . $this->db->sql_build_array('UPDATE', $changes) . '
				WHERE page_id = ' . $page_id;
			$this->db->sql_query($sql);
		}

		return $this->get_page($page_id);
	}

	/**
	* Delete a page
	*
	* @param int $page_id The page identifier to delete
	* @return bool True if row was deleted, false otherwise
	* @throws \OutOfBoundsException
	* @access public
	*/
	public function delete_page($page_id)
	{
		$this->begin_page_link_update();
		try
		{
			$this->remove_page_links($page_id);
		}
		catch (\OutOfBoundsException $exception)
		{
			$this->db->sql_transaction('commit');
			throw $exception;
		}

		// Delete the page from the database
		$sql = 'DELETE FROM ' . $this->pages_table . '
			WHERE page_id = ' . (int) $page_id;
		$this->db->sql_query($sql);

		$deleted = (bool) $this->db->sql_affectedrows();
		$this->db->sql_transaction('commit');
		$this->cache->destroy('sql', $this->pages_pages_links_table);

		return $deleted;
	}

	/**
	* Get all custom page link icons (SVG, PNG and GIF)
	* Added by the user to images/pages or legacy style directories
	*
	* @return array Array of icon image paths
	* @access public
	* @deprecated 3.1.0 - To be removed eventually
	*/
	public function get_page_icons()
	{
		if ($this->page_icons !== null)
		{
			return $this->page_icons;
		}

		// For efficiency, found icons are cached
		if (($icons = $this->cache->get(self::ICON_CACHE_KEY)) === false)
		{
			$icons = array_filter($this->find('styles', 'pages_', ''), static function ($path) {
				return in_array(pathinfo($path, PATHINFO_EXTENSION), icon_storage::EXTENSIONS, true);
			}, ARRAY_FILTER_USE_KEY);

			$icons = $this->icon_storage->get_icons() + $icons;

			$this->cache->put(self::ICON_CACHE_KEY, $icons);
		}

		$this->page_icons = $icons;
		return $this->page_icons;
	}

	/**
	* Get a custom page link icon (pages_*.gif)
	* Added by the user to the core style/theme/images directories
	*
	* @param string $name The page name (uses the route name)
	* @return string The icon name
	* @access public
	* @deprecated 3.1.0 - To be removed eventually
	*/
	public function get_page_icon($name)
	{
		$icons = $this->get_page_icons();
		$filename = 'pages_' . $name . '.gif';
		$path = 'styles/' . $this->user->style['style_path'] . '/theme/images/' . $filename;

		return isset($icons[$path]) ? $filename : '';
	}

	/**
	* Get the board-relative path to a custom page link icon.
	*
	* @param string $name Page route name
	* @return string Icon path, or an empty string when no icon matches
	*/
	public function get_page_icon_path($name)
	{
		return $this->find_page_icon($name, $this->get_page_icon_directories($this->user->style));
	}

	/**
	 * Build the icon search path for a style, including inherited and shared directories.
	 *
	 * @param array $style Style path and inheritance data
	 * @return string[] Board-relative directories in lookup order
	 */
	private function get_page_icon_directories(array $style)
	{
		$styles = array($style['style_path']);
		if (!empty($style['style_parent_id']))
		{
			$styles = array_merge($styles, array_reverse(explode('/', $style['style_parent_tree'])));
		}

		$directories = array();
		foreach (array_merge($styles, array('all')) as $style_path)
		{
			$directories[] = icon_storage::DIRECTORY . '/' . $style_path;
		}
		foreach ($styles as $style_path)
		{
			$directories[] = 'styles/' . $style_path . '/theme/images';
		}

		return $directories;
	}

	/**
	 * Find the first custom icon for a page in the supplied search order.
	 *
	 * @param string $name Page route name
	 * @param string[] $directories Board-relative directories in lookup order
	 * @return string Board-relative icon path, or an empty string if no icon matches
	 */
	private function find_page_icon($name, array $directories)
	{
		$icons = $this->get_page_icons();
		foreach ($directories as $directory)
		{
			foreach (icon_storage::EXTENSIONS as $extension)
			{
				$path = $directory . '/pages_' . $name . '.' . $extension;
				if (isset($icons[$path]))
				{
					return $path;
				}
			}
		}

		return '';
	}

	/**
	* Get installed style names grouped by page route and resolved icon path.
	* An empty path represents the built-in icon on routes with a custom icon.
	*
	* @param array $installed_styles Installed style and inheritance data
	* @return array
	*/
	public function get_page_icon_styles(array $installed_styles)
	{
		$routes = array();
		foreach (array_keys($this->get_page_icons()) as $path)
		{
			if (preg_match('/^pages_(.+)\.[^.]+$/uD', basename($path), $matches))
			{
				$routes[$matches[1]] = true;
			}
		}

		$paths = array();
		foreach ($installed_styles as $style)
		{
			$directories = $this->get_page_icon_directories($style);
			$name = htmlspecialchars_decode($style['style_name'], ENT_QUOTES);
			foreach (array_keys($routes) as $route)
			{
				$path = $this->find_page_icon($route, $directories);
				$paths[$route][$path][] = $name;
			}
		}

		return array_filter($paths, static function (array $icons) {
			return count($icons) > 1 || !isset($icons['']);
		});
	}

	/**
	* Get custom page templates (pages_*.html)
	* Includes files from the board styles and the extension
	*
	* @return array Array of template file paths
	* @access public
	*/
	public function get_page_templates()
	{
		return $this->find('styles', 'pages_', '.html');
	}

	/**
	* Get the installed styles and their template inheritance data.
	*
	* @return array
	*/
	public function get_installed_styles()
	{
		$sql = 'SELECT style_name, style_path, style_parent_id, style_parent_tree
			FROM ' . STYLES_TABLE . '
			ORDER BY style_name, style_id';
		$result = $this->db->sql_query($sql);
		$styles = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		return $styles;
	}

	/**
	* Get installed style names keyed by the Pages template they can load.
	*
	* @param array|null $installed_styles Installed style data, if already loaded
	* @return array
	*/
	public function get_page_template_styles($installed_styles = null)
	{
		$templates = array();
		$templates_by_style = array();
		foreach (array_keys($this->get_page_templates()) as $path)
		{
			// The controller resolver searches the extension and board style roots.
			if (preg_match('#^(?:ext/phpbb/pages/)?styles/([^/]+)/(?:template|theme)/(pages_[A-Za-z\d_-]+\.html)$#D', $path, $matches) && strlen($matches[2]) <= 255)
			{
				$templates_by_style[$matches[1]][$matches[2]] = true;
				$templates[$matches[2]] = array();
			}
		}

		foreach ($installed_styles ?? $this->get_installed_styles() as $style)
		{
			$paths = array($style['style_path'], 'all');
			if ($style['style_parent_id'])
			{
				$paths = array_merge($paths, explode('/', $style['style_parent_tree']));
			}

			$available = array();
			foreach ($paths as $path)
			{
				$available += $templates_by_style[$path] ?? array();
			}
			foreach (array_keys($available) as $template)
			{
				$templates[$template][] = htmlspecialchars_decode($style['style_name'], ENT_QUOTES);
			}
		}
		ksort($templates);
		return $templates;
	}

	/**
	* Find files
	*
	* @param string $path The path to search in
	* @param string $prefix The prefix to search for
	* @param string $suffix The suffix to search for
	* @return array Array of found file paths
	* @access protected
	*/
	protected function find($path, $prefix, $suffix)
	{
		$finder = $this->extension_manager->get_finder();

		return $finder
			->set_extensions(array('phpbb/pages'))
			->prefix($prefix)
			->suffix($suffix)
			->core_path("$path/")
			->extension_directory("/$path")
			// Icons have a separate cache. The template picker reflects current files.
			->find(false)
		;
	}

	/**
	* Get all page link location data for generating page links
	*
	* @param array $page_ids Optional array of page ids
	* @param int $location_id Optional link location identifier
	* @param bool $use_cache Whether to allow cached results for the full board
	* @return array Array of page link location data for the specified pages, or all pages
	* @access public
	*/
	public function get_page_links($page_ids = array(), $location_id = 0, $use_cache = true)
	{
		$where = array();
		if (!empty($page_ids))
		{
			$where[] = $this->db->sql_in_set('ppl.page_id', $page_ids);
		}
		if ($location_id)
		{
			$where[] = 'ppl.page_link_id = ' . (int) $location_id;
		}
		$sql_array = array(
			'SELECT'		=> 'ppl.page_id, ppl.page_link_id, pl.page_link_location, pl.page_link_event_name, p.page_route, p.page_title, p.page_icon_font, p.page_display, p.page_display_to_guests, p.page_description, p.page_description_display',
			'FROM'			=> array($this->pages_pages_links_table => 'ppl'),
			'LEFT_JOIN'		=> array(
				array(
					'FROM'	=> array($this->pages_links_table => 'pl'),
					'ON'	=> 'pl.page_link_id = ppl.page_link_id',
				),
				array(
					'FROM'	=> array($this->pages_table => 'p'),
					'ON'	=> 'p.page_id = ppl.page_id',
				),
			),
			'WHERE'			=> implode(' AND ', $where),
			'ORDER_BY'		=> 'ppl.link_order ASC, ppl.page_id ASC, ppl.page_link_id ASC',
		);

		// Cache the full board query for one hour.
		$cache_ttl = $use_cache && !$where ? 3600 : 0;

		$sql = $this->db->sql_build_query('SELECT', $sql_array);
		$result = $this->db->sql_query($sql, $cache_ttl);

		$rows = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		foreach ($rows as &$row)
		{
			$row['page_title'] = utf8_decode_ncr($row['page_title']);
			$row['page_description'] = utf8_decode_ncr($row['page_description']);
		}
		unset($row);

		return $rows;
	}

	/**
	* Insert page link location data for a page
	*
	* @param int $page_id Page identifier
	* @param array $link_ids Page link location identifiers
	* @return page_interface $this object for chaining calls
	* @throws \OutOfBoundsException
	* @access public
	*/
	public function insert_page_links($page_id, $link_ids)
	{
		$this->begin_page_link_update();
		if (!$this->page_id_exists($page_id))
		{
			$this->db->sql_transaction('commit');
			throw new \OutOfBoundsException('PAGE_NOT_FOUND');
		}

		$link_ids = array_unique(array_map('intval', $link_ids));
		$current = array_column($this->get_page_links(array($page_id)), 'page_link_id');
		$removed = array_diff($current, $link_ids);
		$added = array_diff($link_ids, $current);

		if ($removed)
		{
			$sql = 'DELETE FROM ' . $this->pages_pages_links_table . '
				WHERE page_id = ' . (int) $page_id . '
					AND ' . $this->db->sql_in_set('page_link_id', $removed);
			$this->db->sql_query($sql);
		}

		if ($added)
		{
			$sql = 'SELECT page_link_id, MAX(link_order) AS last_position
				FROM ' . $this->pages_pages_links_table . '
				WHERE ' . $this->db->sql_in_set('page_link_id', $added) . '
				GROUP BY page_link_id';
			$result = $this->db->sql_query($sql);
			$last_positions = array_column($this->db->sql_fetchrowset($result), 'last_position', 'page_link_id');
			$this->db->sql_freeresult($result);

			$sql_ary = array();
			foreach ($added as $link_id)
			{
				$sql_ary[] = array(
					'page_id'		=> (int) $page_id,
					'page_link_id'	=> $link_id,
					'link_order'	=> (int) ($last_positions[$link_id] ?? 0) + 1,
				);
			}

			$this->db->sql_multi_insert($this->pages_pages_links_table, $sql_ary);
		}
		$this->db->sql_transaction('commit');
		$this->cache->destroy('sql', $this->pages_pages_links_table);

		return $this;
	}

	/**
	* Save the order of all pages assigned to a single location.
	*
	* @param int $location_id
	* @param array $page_ids Ordered page identifiers
	* @param string $original_order Comma-separated identifiers from when the form opened
	* @return bool Whether the submitted order was accepted
	*/
	public function save_page_link_order($location_id, array $page_ids, $original_order)
	{
		$location_id = (int) $location_id;
		if ($location_id <= 0)
		{
			return false;
		}

		$page_ids = array_values(array_map('intval', $page_ids));
		$sorted = $page_ids;
		sort($sorted);

		$this->begin_page_link_update();
		$current = array_map('intval', array_column($this->get_page_links(array(), $location_id), 'page_id'));
		$expected = $current;
		sort($expected);
		if (count($current) < 2 || $original_order !== implode(',', $current) || $sorted !== $expected)
		{
			$this->db->sql_transaction('commit');
			return false;
		}

		// Update the whole location in one statement, without rewriting link assignments.
		$positions = array();
		foreach ($page_ids as $index => $page_id)
		{
			$positions[] = 'WHEN ' . $page_id . ' THEN ' . ($index + 1);
		}
		$sql = 'UPDATE ' . $this->pages_pages_links_table . '
			SET link_order = CASE page_id ' . implode(' ', $positions) . ' END
			WHERE page_link_id = ' . $location_id . '
				AND ' . $this->db->sql_in_set('page_id', $page_ids);
		$this->db->sql_query($sql);
		$this->db->sql_transaction('commit');
		$this->cache->destroy('sql', $this->pages_pages_links_table);

		return true;
	}

	/**
	* Serialize assignment changes and reordering before reading the current order.
	*/
	protected function begin_page_link_update()
	{
		$this->db->sql_transaction('begin');
		// Lock the small location table using an update that works across supported databases.
		$this->db->sql_query('UPDATE ' . $this->pages_links_table . ' SET page_link_location = page_link_location');
	}

	/**
	* Remove page link location data for a page
	* This method usually need not be called outside of this class
	*
	* @param int $page_id Page identifier
	* @return page_interface $this object for chaining calls
	* @throws \OutOfBoundsException
	* @access protected
	*/
	protected function remove_page_links($page_id)
	{
		// Throw an exception if page identifier is invalid
		if (!$this->page_id_exists($page_id))
		{
			throw new \OutOfBoundsException('PAGE_NOT_FOUND');
		}

		// Delete the page's links from the database
		$sql = 'DELETE FROM ' . $this->pages_pages_links_table . '
			WHERE page_id = ' . (int) $page_id;
		$this->db->sql_query($sql);

		return $this;
	}

	/**
	* Get page link location names and identifiers
	*
	* @return array Array of page link location names and identifiers
	* @access public
	*/
	public function get_link_locations()
	{
		$sql = 'SELECT page_link_id, page_link_location
			FROM ' . $this->pages_links_table . '
			ORDER BY page_link_id ASC';
		$result = $this->db->sql_query($sql);

		$rows = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		return $rows;
	}

	/**
	 * Get the total number of pages matching the visibility filter.
	 *
	 * @param string $status Visibility filter
	 * @return int
	 * @access public
	 */
	public function get_total_pages($status = 'all')
	{
		$sql = 'SELECT COUNT(*) AS pages
			FROM ' . $this->pages_table . '
			WHERE ' . $this->get_page_status_condition($status);
		$result = $this->db->sql_query($sql);
		$pages = $this->db->sql_fetchfield('pages');
		$this->db->sql_freeresult($result);

		return (int) $pages;
	}

	private function get_page_status_condition(string $status): string
	{
		switch ($status)
		{
			case 'published':
				return 'page_display <> 0 AND page_display_to_guests <> 0';
			case 'members':
				return 'page_display <> 0 AND page_display_to_guests = 0';
			case 'private':
				return 'page_display = 0';
			default:
				return '1 = 1';
		}
	}

	/**
	* Check if a page identifier exists in the database
	*
	* @param int $id Page identifier
	* @return bool $row True if page exists, false otherwise
	* @access protected
	*/
	protected function page_id_exists($id)
	{
		$sql = 'SELECT 1
			FROM ' . $this->pages_table . '
			WHERE page_id = ' . (int) $id;
		$result = $this->db->sql_query_limit($sql, 1);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return (bool) $row;
	}
}
