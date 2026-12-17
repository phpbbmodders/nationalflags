<?php
/**
 *
 * National Flags extension for the phpBB Forum Software package
 *
 * @copyright (c) 2015 Rich Mcgirr (RMcGirr83)
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\nationalflags\migrations;

class m3_add_data extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['nationalflags_version']) && version_compare($this->config['nationalflags_version'], '1.0.1', '>=');
	}

	static public function depends_on()
	{
		return ['\phpbbmodders\nationalflags\migrations\m2_initial_data'];
	}

	public function update_data()
	{
		return [
			['config.add', ['flags_num_display', 10]],
			['config.add', ['flags_display_index', true]],
			['config.update', ['nationalflags_version', '1.0.1']],
		];
	}
}
