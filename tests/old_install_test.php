<?php
/**
 *
 * National Flags extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Checks for moving an install made under the old name. Run with php tests/old_install_test.php.
 *
 */

namespace phpbb\extension
{
	class base
	{
		public $container;
		public $purge_state = false;

		public function purge_step($old_state)
		{
			return $this->purge_state;
		}
	}
}

namespace phpbb\filesystem\exception
{
	class filesystem_exception extends \RuntimeException
	{
	}
}

namespace
{
	define('ANONYMOUS', 1);
	require dirname(__DIR__) . '/ext.php';

	/** Just enough of phpBB's database driver for the queries ext.php makes. */
	class old_install_db
	{
		public $flags = [];
		public $migrations = [];

		public function sql_query($sql)
		{
			if (preg_match('/^SELECT .* FROM phpbb_(\w+)$/', $sql, $match))
			{
				return ['flags' => $this->flags, 'migrations' => $this->migrations][$match[1]] ?? [];
			}
			if (preg_match("/^UPDATE phpbb_flags\s+SET flag_image = '(.+)'\s+WHERE flag_id = (\d+)$/", $sql, $match))
			{
				$this->flags[(int) $match[2]]['flag_image'] = $match[1];
			}
			else if (preg_match("/^UPDATE phpbb_migrations SET (.+) WHERE migration_name = '(.+)'$/s", $sql, $match))
			{
				$this->migrations = array_map(function ($row) use ($match) {
					return $row['migration_name'] === $match[2] ? unserialize($match[1]) : $row;
				}, $this->migrations);
			}
			else if (preg_match("/^DELETE FROM phpbb_migrations\s+WHERE migration_name = '(.+)'$/", $sql, $match))
			{
				$this->migrations = array_filter($this->migrations, function ($row) use ($match) {
					return $row['migration_name'] !== $match[1];
				});
			}
			return [];
		}

		public function sql_fetchrowset($rows)
		{
			return array_values($rows);
		}

		public function sql_build_array($type, $values)
		{
			return serialize($values);
		}

		public function sql_escape($value)
		{
			return $value;
		}

		public function sql_freeresult($rows)
		{
		}

		public function sql_transaction($action)
		{
		}
	}

	/** phpBB's filesystem calls, failing on request. */
	class old_install_filesystem
	{
		public $fail = false;
		public $fail_rename = false;

		public function mkdir($path)
		{
			$this->check($this->fail);
			is_dir($path) || mkdir($path, 0700, true);
		}

		public function copy($source, $target)
		{
			$this->check($this->fail);
			copy($source, $target);
		}

		public function rename($source, $target)
		{
			$this->check($this->fail || $this->fail_rename);
			rename($source, $target);
		}

		public function remove($path)
		{
			$this->check($this->fail);
			array_map('unlink', glob($path . '/*'));
			!is_dir($path) || rmdir($path);
		}

		private function check($fail)
		{
			if ($fail)
			{
				throw new \phpbb\filesystem\exception\filesystem_exception('FILESYSTEM_CANNOT_COPY_FILES');
			}
		}
	}

	class old_install_container
	{
		public $services;
		public $root;

		public function get($name)
		{
			return $this->services[$name];
		}

		public function getParameter($name)
		{
			return $name === 'core.root_path' ? $this->root : 'phpbb_';
		}
	}

	class old_install_log
	{
		public $entries = [];

		public function add($mode, $user_id, $ip, $operation, $time, $data)
		{
			$this->entries[] = [$operation, $data[0]];
		}
	}

	class old_install_ext extends \phpbbmodders\nationalflags\ext
	{
		public function images()
		{
			$this->move_old_images();
		}

		public function records()
		{
			$this->move_old_install();
		}
	}

	$checks = 0;
	$check = function ($condition, $label) use (&$checks) {
		++$checks;
		if (!$condition)
		{
			throw new \RuntimeException($label);
		}
	};

	$roots = [];
	$board = function ($images) use (&$roots) {
		$root = sys_get_temp_dir() . '/nationalflags-' . bin2hex(random_bytes(8)) . '/';
		$roots[] = $root;
		mkdir($root . 'store', 0700, true);
		mkdir($root . 'ext/rmcgirr83/nationalflags/flags', 0700, true);
		mkdir($root . 'ext/phpbbmodders/nationalflags/flags', 0700, true);
		file_put_contents($root . 'ext/phpbbmodders/nationalflags/flags/us.png', 'bundled');
		$ext = new old_install_ext;
		$ext->container = new old_install_container;
		$ext->container->root = $root;
		$ext->container->services = [
			'dbal.conn'		=> new old_install_db,
			'filesystem'	=> new old_install_filesystem,
			'log'			=> new old_install_log,
			'user'			=> (object) ['data' => ['user_id' => 2], 'ip' => '127.0.0.1'],
		];
		foreach ($images as $id => $image)
		{
			$ext->container->services['dbal.conn']->flags[$id] = ['flag_id' => $id, 'flag_name' => 'Flag ' . $id, 'flag_image' => $image];
			if (strpos($image, '/') === false)
			{
				file_put_contents($root . 'ext/rmcgirr83/nationalflags/flags/' . $image, 'old ' . $id);
			}
		}
		return $ext;
	};

	try
	{
		// Uploads in the old extension's folder go to store, whatever the file was called
		$ext = $board([1 => 'us.png', 2 => 'mine.png', 3 => 'mine (1).PNG', 4 => 'drapé.gif', 5 => '../../../../secret.png']);
		$root = $ext->container->root;
		file_put_contents($root . 'secret.png', 'secret');
		$ext->images();
		$db = $ext->container->get('dbal.conn');
		$check($db->flags[1]['flag_image'] === 'us.png', 'A bundled flag keeps its image');
		foreach ([2 => 'png', 3 => 'png', 4 => 'gif'] as $id => $type)
		{
			$image = $db->flags[$id]['flag_image'];
			$check((bool) preg_match('#^upload/[a-f0-9]{32}\.' . $type . '$#D', $image), 'An old upload gets a store name: ' . $image);
			$check(file_get_contents($root . 'store/phpbbmodders_nationalflags/' . substr($image, 7)) === 'old ' . $id, 'The image is copied to store');
		}
		$check($db->flags[5]['flag_image'] === '../../../../secret.png', 'A path is not followed');
		$check(scandir($root . 'ext/phpbbmodders/nationalflags/flags') === ['.', '..', 'us.png'], 'Nothing is written to the extension folder');
		$check(is_file($root . 'ext/rmcgirr83/nationalflags/flags/mine.png'), 'The old folder is left alone');
		$before = $db->flags;
		$ext->images();
		$check($db->flags === $before, 'A second run changes nothing');

		// A store folder that can't be written to is logged and doesn't throw
		$ext = $board([1 => 'us.png', 2 => 'mine.png']);
		$ext->container->get('filesystem')->fail = true;
		$ext->images();
		$check($ext->container->get('dbal.conn')->flags[2]['flag_image'] === 'mine.png', 'A failed copy leaves the flag unchanged');
		$check($ext->container->get('log')->entries === [['LOG_FLAG_IMAGE_NOT_MOVED', 'Flag 2']], 'A failed copy is logged');

		// Uploads in the old store folder: renamed, or copied when that fails
		$managed = str_repeat('a', 32) . '.png';
		foreach ([false, true] as $fail_rename)
		{
			$ext = $board([1 => 'upload/' . $managed]);
			$root = $ext->container->root;
			mkdir($root . 'store/rmcgirr83_nationalflags');
			file_put_contents($root . 'store/rmcgirr83_nationalflags/' . $managed, 'managed');
			$ext->container->get('filesystem')->fail_rename = $fail_rename;
			$ext->images();
			$check(is_file($root . 'store/phpbbmodders_nationalflags/' . $managed), 'An upload in the old store folder is moved');
			$check($ext->container->get('dbal.conn')->flags[1]['flag_image'] === 'upload/' . $managed, 'It keeps its name');
		}

		// Deleting the data removes the uploads, but only after the last step
		$uploads = $root . 'store/phpbbmodders_nationalflags';
		$ext->purge_state = true;
		$check($ext->purge_step(false) === true && is_dir($uploads), 'The uploads stay until the data is deleted');
		$ext->purge_state = false;
		$ext->container->get('filesystem')->fail = true;
		$check($ext->purge_step(false) === false && is_dir($uploads), 'Uploads that cannot be deleted do not stop the purge');
		$ext->container->get('filesystem')->fail = false;
		$check($ext->purge_step(false) === false && !is_dir($uploads), 'The uploads are deleted with the data');
		$check($ext->purge_step(false) === false, 'Having no uploads is fine');

		// Migration history: renamed, and a leftover old row is dropped instead of duplicated
		$ext = $board([]);
		$old = '\\rmcgirr83\\nationalflags\\migrations\\';
		$new = '\\phpbbmodders\\nationalflags\\migrations\\';
		$row = function ($name, $depends_on = []) {
			return ['migration_name' => $name, 'migration_depends_on' => serialize($depends_on)];
		};
		$db = $ext->container->get('dbal.conn');
		$db->migrations = [$row($new . 'm1'), $row($old . 'm1'), $row($old . 'm2', [$old . 'm1'])];
		$ext->records();
		$check(array_values($db->migrations) === [$row($new . 'm1'), $row($new . 'm2', [$new . 'm1'])], 'Migration history has no old or duplicate rows');

		echo $checks . " old install checks passed.\n";
	}
	finally
	{
		foreach ($roots as $root)
		{
			$files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
			foreach ($files as $file)
			{
				$file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
			}
			rmdir($root);
		}
	}
}
