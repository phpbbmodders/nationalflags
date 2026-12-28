<?php
/**
 *
 * National Flags extension for the phpBB Forum Software package
 *
 * @copyright (c) 2015 Rich McGirr (RMcGirr83)
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\nationalflags\acp;

class nationalflags_info
{
	public function module()
	{
		return [
			'filename'	=> '\phpbbmodders\nationalflags\acp\nationalflags_module',
			'title'	=> 'ACP_FLAGS',
			'version'	=> '1.0.0',
			'modes'	=> [
				'config'	=> ['title' => 'ACP_FLAG_SETTINGS', 'auth' => 'ext_phpbbmodders/nationalflags && acl_a_board', 'cat' => ['ACP_CAT_FLAGS']],
				'manage'		=> ['title' => 'ACP_FLAGS', 'auth' => 'ext_phpbbmodders/nationalflags && acl_a_board', 'cat' => ['ACP_CAT_FLAGS']],
			],
		];
	}
}
