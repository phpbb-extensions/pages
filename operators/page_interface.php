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

/**
* Interface for our pages operator
*
* This describes all the methods we'll have for working with a set of pages
*/
interface page_interface
{
	/**
	 * Create an empty page entity.
	 *
	 * @return \phpbb\pages\entity\page_interface
	 */
	public function create_page();

	/**
	 * Get one page by identifier or route.
	 *
	 * @param int $id Page identifier
	 * @param string $route Page route
	 * @return \phpbb\pages\entity\page_interface
	 * @throws \OutOfBoundsException If the page is missing
	 * @throws \InvalidArgumentException If stored page data is invalid
	 */
	public function get_page($id = 0, $route = '');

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
	public function get_pages($limit = 0, $start = 0, $status = 'all', $after_id = 0);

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
	public function add_page($entity);

	/**
	 * Persist changes to an existing page.
	 *
	 * @param \phpbb\pages\entity\page_interface $entity Page entity
	 * @return \phpbb\pages\entity\page_interface Persisted page entity
	 * @throws \LogicException If the entity is new
	 * @throws \OutOfBoundsException If the page is missing
	 * @throws \InvalidArgumentException If stored page data is invalid
	 */
	public function save_page($entity);

	/**
	* Delete a page
	*
	* @param int $page_id The page identifier to delete
	* @return bool True if row was deleted, false otherwise
	* @throws \OutOfBoundsException
	* @access public
	*/
	public function delete_page($page_id);

	/**
	* Get all custom page link icons (SVG, PNG and GIF)
	* Added by the user to images/pages or legacy style directories
	*
	* @return array Array of icon image paths
	* @access public
	* @deprecated 3.1.0 - To be removed eventually
	*/
	public function get_page_icons();

	/**
	* Get a custom page link icon (pages_*.gif)
	* Added by the user to the core style/theme/images directories
	*
	* @param string $name The page name (uses the route name)
	* @return string The icon name
	* @access public
	* @deprecated 3.1.0 - To be removed eventually
	*/
	public function get_page_icon($name);

	/**
	 * Get the board-relative path to a custom page link icon.
	 *
	 * @param string $name Page route name
	 * @return string Icon path, or an empty string when no icon matches
	 */
	public function get_page_icon_path($name);

	/**
	 * Get installed style names grouped by page route and resolved icon path.
	 * An empty path represents the built-in icon on routes with a custom icon.
	 *
	 * @param array $installed_styles Installed style and inheritance data
	 * @return array
	 */
	public function get_page_icon_styles(array $installed_styles);

	/**
	* Get custom page templates (pages_*.html)
	* Includes files from the board styles and the extension
	*
	* @return array Array of template file paths
	* @access public
	*/
	public function get_page_templates();

	/**
	* Get the installed styles and their template inheritance data.
	*
	* @return array
	*/
	public function get_installed_styles();

	/**
	* Get installed style names keyed by the Pages template they can load.
	*
	* @param array|null $installed_styles Installed style data, if already loaded
	* @return array
	*/
	public function get_page_template_styles($installed_styles = null);

	/**
	* Get all page link location data for generating page links
	*
	* @param array $page_ids Optional array of page ids
	* @param int $location_id Optional link location identifier
	* @param bool $use_cache Whether to allow cached results for the full board
	* @return array Array of page link location data for the specified pages, or all pages
	* @access public
	*/
	public function get_page_links($page_ids = array(), $location_id = 0, $use_cache = true);

	/**
	* Insert page link location data for a page
	*
	* @param int $page_id Page identifier
	* @param array $link_ids Page link location identifiers
	* @return page_interface $this object for chaining calls
	* @throws \OutOfBoundsException
	* @access public
	*/
	public function insert_page_links($page_id, $link_ids);

	/**
	 * Save the order of all pages assigned to a single location.
	 *
	 * @param int $location_id
	 * @param array $page_ids Ordered page identifiers
	 * @param string $original_order Comma-separated identifiers from when the form opened
	 * @return bool Whether the submitted order was accepted
	 */
	public function save_page_link_order($location_id, array $page_ids, $original_order);

	/**
	* Get page link location names and identifiers
	*
	* @return array Array of page link location names and identifiers
	* @access public
	*/
	public function get_link_locations();

	/**
	 * Get the total number of pages matching the visibility filter.
	 *
	 * @param string $status Visibility filter
	 * @return int
	 * @access public
	 */
	public function get_total_pages($status = 'all');
}
