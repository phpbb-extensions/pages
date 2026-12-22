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

		return $this->create_page()->import($row);
	}

	/**
	 * Get all pages
	 *
	 * @param int $limit
	 * @param int $start
	 * @return array Array of page data entities
	 * @throws \InvalidArgumentException If stored page data is invalid
	 * @access public
	 */
	public function get_pages($limit = 0, $start = 0)
	{
		$entities = array();

		// Load all page data from the database
		$sql = 'SELECT *
			FROM ' . $this->pages_table . '
			ORDER BY page_order ASC, page_id ASC';
		$result = $this->db->sql_query_limit($sql, $limit, $start);

		while ($row = $this->db->sql_fetchrow($result))
		{
			// Import each page row into an entity
			$entities[] = $this->create_page()->import($row);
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
		// Remove any existing page link data for this page
		// An exception will be thrown if page identifier is invalid
		$this->remove_page_links($page_id);

		// Delete the page from the database
		$sql = 'DELETE FROM ' . $this->pages_table . '
			WHERE page_id = ' . (int) $page_id;
		$this->db->sql_query($sql);

		// Return true/false if a page was deleted
		return (bool) $this->db->sql_affectedrows();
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
		$icons = $this->get_page_icons();
		$styles = array($this->user->style['style_path']);
		if (!empty($this->user->style['style_parent_id']))
		{
			$styles = array_merge($styles, array_reverse(explode('/', $this->user->style['style_parent_tree'])));
		}

		$directories = array();
		foreach (array_merge($styles, array('all')) as $style)
		{
			$directories[] = icon_storage::DIRECTORY . '/' . $style;
		}
		foreach ($styles as $style)
		{
			$directories[] = 'styles/' . $style . '/theme/images';
		}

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
			// The icon scan has its own cache so the ACP purge can refresh it.
			->find($suffix !== '')
		;
	}

	/**
	* Get all page link location data for generating page links
	*
	* @param array $page_ids Optional array of page ids
	* @return array Array of page link location data for the specified pages, or all pages
	* @access public
	*/
	public function get_page_links($page_ids = array())
	{
		$sql_array = array(
			'SELECT'		=> 'ppl.*, pl.page_link_location, pl.page_link_event_name, p.page_route, p.page_title, p.page_icon_font, p.page_display, p.page_display_to_guests, p.page_description, p.page_description_display',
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
			'WHERE'			=> (!empty($page_ids)) ? $this->db->sql_in_set('ppl.page_id', $page_ids) : '',
			'ORDER_BY'		=> 'p.page_order ASC, ppl.page_link_id ASC',
		);

		// Cache the SQL query for 1 hour if page_ids is empty
		$cache_ttl = empty($page_ids) ? 3600 : 0;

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
		// First remove any existing page link data for this page
		$this->remove_page_links($page_id);

		$sql_ary = array();
		foreach ($link_ids as $link_id)
		{
			$sql_ary[] = array(
				'page_id'		=> (int) $page_id,
				'page_link_id'	=> (int) $link_id,
			);
		}

		if (count($sql_ary))
		{
			// Insert the new page link data for this page
			$this->db->sql_multi_insert($this->pages_pages_links_table, $sql_ary);
		}

		return $this;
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

		// Destroy cached page links
		$this->cache->destroy('sql', $this->pages_pages_links_table);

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
	 * Get the total number of pages
	 *
	 * @return int
	 * @access public
	 */
	public function get_total_pages()
	{
		$sql = 'SELECT COUNT(*) AS pages
			FROM ' . $this->pages_table;
		$result = $this->db->sql_query($sql);
		$pages = $this->db->sql_fetchfield('pages');
		$this->db->sql_freeresult($result);

		return (int) $pages;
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
