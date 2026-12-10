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
	 * Get all pages
	 *
	 * @param int $limit
	 * @param int $start
	 * @return array Array of page data entities
	 * @access public
	 */
	public function get_pages($limit = 0, $start = 0);

	/**
	* Add a page
	*
	* @param \phpbb\pages\entity\page_interface $entity Page entity with new data to insert
	* @return \phpbb\pages\entity\page_interface Added page entity
	* @throws \LogicException
	* @throws \OutOfBoundsException
	* @access public
	*/
	public function add_page($entity);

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
	*/
	public function get_page_icons();

	/**
	* Get a custom page link icon (pages_*.gif)
	* Added by the user to the core style/theme/images directories
	*
	* @param string $name The page name (uses the route name)
	* @return string The icon name
	* @access public
	*/
	public function get_page_icon($name);

	/**
	 * Get custom icon paths keyed by route for previews in the current board style.
	 *
	 * @return array
	 */
	public function get_page_icon_paths();

	/**
	* Get custom page templates (pages_*.html)
	* Includes files from the board styles and the extension
	*
	* @return array Array of template file paths
	* @access public
	*/
	public function get_page_templates();

	/**
	* Get all page link location data for generating page links
	*
	* @param array $page_ids Optional array of page ids
	* @return array Array of page link location data for the specified pages, or all pages
	* @access public
	*/
	public function get_page_links($page_ids = array());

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
	* Get page link location names and identifiers
	*
	* @return array Array of page link location names and identifiers
	* @access public
	*/
	public function get_link_locations();

	/**
	 * Get the total number of pages
	 *
	 * @return int
	 * @access public
	 */
	public function get_total_pages();
}
