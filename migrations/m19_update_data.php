<?php
/**
 *
 * National Flags extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\nationalflags\migrations;

/**
 * Remove the unused allow_flags setting again. m7 removed it, but saving the
 * ACP settings used to add it back.
 */
class m19_update_data extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return !isset($this->config['allow_flags']);
	}

	static public function depends_on()
	{
		return ['\phpbbmodders\nationalflags\migrations\m18_update_data'];
	}

	public function update_data()
	{
		return [
			['config.remove', ['allow_flags']],
		];
	}
}
