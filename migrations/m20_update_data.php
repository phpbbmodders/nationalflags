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
 * Correct the name of the flag of Namibia, which was "Nambia".
 */
class m20_update_data extends \phpbb\db\migration\migration
{
	static public function depends_on()
	{
		return ['\phpbbmodders\nationalflags\migrations\m19_update_data'];
	}

	public function update_data()
	{
		return [
			['custom', [[$this, 'correct_namibia']]],
		];
	}

	/**
	 * Rename the flag, unless the board already has another one with the right name.
	 */
	public function correct_namibia()
	{
		$flags_table = $this->table_prefix . 'flags';

		$sql = 'SELECT flag_id
			FROM ' . $flags_table . "
			WHERE flag_name = 'Namibia'";
		$result = $this->db->sql_query($sql);
		$exists = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$exists)
		{
			$sql = 'UPDATE ' . $flags_table . "
				SET flag_name = 'Namibia'
				WHERE flag_name = 'Nambia'";
			$this->db->sql_query($sql);
		}
	}
}
