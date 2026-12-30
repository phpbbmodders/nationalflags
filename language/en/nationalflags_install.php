<?php
/**
 *
 * National Flags extension for the phpBB Forum Software package
 *
 * @copyright (c) 2026, phpBB Modders, https://www.phpbbmodders.com/
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 * Extension enablement requirements [English].
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

$lang = array_merge($lang, array(
	'NATIONALFLAGS_NOT_ENABLEABLE' => 'National Flags could not be enabled. It requires phpBB 3.3.19 or later and PHP 8.1 or later.',
	'NATIONALFLAGS_DISABLE_OLD'    => 'Disable the old National Flags extension (%s) first, without deleting its data. Its flags and settings are moved to this one when it is enabled. Note: the old National Flags extension directory must stay on the filesystem until the new extension is enabled!',
));
