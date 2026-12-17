<?php
/**
 *
 * National Flags extension for the phpBB Forum Software package
 *
 * @copyright (c) 2018 Rich Mcgirr (RMcGirr83)
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\nationalflags\migrations;

class m10_update_data extends \phpbb\db\migration\migration
{
	static public function depends_on()
	{
		return ['\phpbbmodders\nationalflags\migrations\m9_update_data'];
	}

	public function update_data()
	{
		return [
			['config.add', ['flags_viewforum', true]],
			['config.add', ['flags_forumrow', true]],
			['config.add', ['flags_search', true]],
			['config.add', ['flags_memberlist', true]],
		];
	}
}
