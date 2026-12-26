<?php
/**
 *
 * National Flags extension for the phpBB Forum Software package
 *
 * @copyright (c) 2020 Rich Mcgirr (RMcGirr83)
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace phpbbmodders\nationalflags\migrations;

/* On boards that ran the released m13, whose non-UTF-8 name matched nothing, this query finds nothing to update.
 *  Migration file m15 renames the flag there.
 */
class m14_update_data extends \phpbb\db\migration\migration
{
	static public function depends_on()
	{
		return ['\phpbbmodders\nationalflags\migrations\m13_update_data'];
	}

	public function update_data()
	{
		return [
			['custom', [
				[&$this, 'flag_update_image']
			]],
		];
	}

	public function flag_update_image()
	{
		if ($this->db_tools->sql_table_exists($this->table_prefix . 'flags'))
		{
			$sql_ary = [
				[
					'flag_name'		=> 'Curacao',
					'flag_image'	=> 'cw.png',
				],
			];
			foreach ($sql_ary as $num => $flag)
			{
				$sql = 'UPDATE ' . $this->table_prefix . 'flags
					SET ' . $this->db->sql_build_array('UPDATE', [
								'flag_name'	=> (string) $flag['flag_name']]
							) .
					" WHERE flag_image = '" . (string) $flag['flag_image'] . "'";
				$this->db->sql_query($sql);
			}
		}
	}
}
