<?php
/**
*
* Pages extension for the phpBB Forum Software package.
*
* @copyright (c) 2014 phpBB Limited <https://www.phpbb.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

namespace phpbb\pages\acp;

class pages_module
{
	public $page_title;
	public $tpl_name;
	public $u_action;

	/**
	 * Main ACP module
	 *
	 * @param int $id
	 * @param string $mode
	 * @throws \Exception
	 */
	public function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \phpbb\language\language $lang */
		$lang = $phpbb_container->get('language');

		/** @var \phpbb\request\request $request */
		$request = $phpbb_container->get('request');

		$lang->add_lang('pages_acp', 'phpbb/pages');

		/** @var \phpbb\pages\controller\admin_interface $admin_controller */
		$admin_controller = $phpbb_container->get('phpbb.pages.admin.controller');
		$admin_controller->set_page_url($this->u_action);

		$this->tpl_name = 'manage_pages';
		$this->page_title = 'ACP_PAGES_MANAGE';

		$action = $request->variable('action', '');
		switch ($action)
		{
			case 'add':
				$this->tpl_name = 'pages_add_edit';
				$this->page_title = 'ACP_PAGES_CREATE_PAGE';
				$admin_controller->add_page();
				return;

			case 'edit':
				$this->tpl_name = 'pages_add_edit';
				$this->page_title = 'ACP_PAGES_EDIT_PAGE';
				$admin_controller->edit_page($request->variable('page_id', 0));
				return;

			case 'preview':
				$admin_controller->preview_page();
				return;

			case 'delete':
				$page_id = $request->variable('page_id', 0);
				if (confirm_box(true))
				{
					$admin_controller->delete_page($page_id);
					return;
				}

				confirm_box(false, $lang->lang('ACP_PAGES_DELETE_CONFIRM'), build_hidden_fields(array(
					'page_id'	=> $page_id,
					'mode'		=> $mode,
					'action'	=> $action,
					'status'	=> $request->variable('status', 'all'),
					'q'			=> $request->variable('q', '', true),
					'start'		=> $request->variable('start', 0),
				)));
				break;

			case 'purge_icons':
				$admin_controller->purge_icons();
				break;

			case 'order_links':
				$this->tpl_name = 'pages_order_links';
				$this->page_title = 'ACP_PAGES_ORDER_LINKS';
				$admin_controller->order_links();
				return;
		}

		$admin_controller->display_pages();
	}
}
