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

class m5_update_data extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['nationalflags_version']) && version_compare($this->config['nationalflags_version'], '1.0.3', '>=');
	}

	static public function depends_on()
	{
		return ['\phpbbmodders\nationalflags\migrations\m4_add_data'];
	}

	public function update_data()
	{
		return [
			['config.update', ['nationalflags_version', '1.0.3']],
			['config.add', ['flags_display_to_guests', true]],
		];
	}
}
