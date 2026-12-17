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

class m7_update_data extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['nationalflags_version']) && version_compare($this->config['nationalflags_version'], '2.0.0', '>=');
	}

	static public function depends_on()
	{
		return ['\phpbbmodders\nationalflags\migrations\m6_update_data'];
	}

	public function update_data()
	{
		return [
			['config.update', ['nationalflags_version', '2.0.0']],
			['config.remove', ['allow_flags']],
			['config.add', ['flag_position', 0]],
		];
	}

	public function update_schema()
	{
		return [
			'add_columns'	=> [
				$this->table_prefix . 'flags'        => [
					'flag_default'	=> ['BOOL', 0],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'drop_columns'	=> [
				$this->table_prefix . 'flags'        => [
					'flag_default',
				],
			],
		];
	}
}
