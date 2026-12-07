<?php

namespace thebigcrafter\omp\utils;

use Symfony\Component\Filesystem\Path;
use thebigcrafter\omp\OhMyPMMP;

class Utils
{
	/**
	 * <p>Generate an <b>absolute</b> plugin folder path with it name.</p>
	 * <p>For example, with <i>$name = "oh-my-pmmp"</i>, it will be <i>/root/Server/plugins/oh-my-pmmp</i></p>
	 *
	 * @param string $name
	 * @return string
	 */
	public static function generatePluginFolderPathWithName(string $name): string
	{
		return Path::join(OhMyPMMP::getInstance()->getServer()->getDataPath(), "plugins/$name");
	}

	/**
	 * <p>Generate an <b>absolute</b> plugin PHAR file path with it name.</p>
	 * <p>For example, with <i>$name = "oh-my-pmmp"</i>, it will be <i>/root/Server/plugins/oh-my-pmmp.phar</i></p>
	 *
	 * @param string $name
	 * @return string
	 */
	public static function generatePluginFilePathWithName(string $name): string
	{
		return Path::join(OhMyPMMP::getInstance()->getServer()->getDataPath(), "plugins", "$name.phar");
	}

	/**
	 * <p>Check whether a version falls within the supported API range</p>
	 * <p>For example, if the range is <i>5.0.0</i> to <i>5.10.0</i>, a server API version of <i>5.9.0</i> returns true</p>
	 *
	 * @param string $checkVersion
	 * @param string $minVersion
	 * @param string $maxVersion
	 * @return bool
	 */
	public static function isVersionInRange(string $checkVersion, string $minVersion, string $maxVersion) : bool
	{
		return version_compare($checkVersion, $minVersion, ">=") && version_compare($checkVersion, $maxVersion, "<=");
	}

}