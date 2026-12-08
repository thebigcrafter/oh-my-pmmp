<?php

/*
 * This file is part of oh-my-pmmp.
 *
 * (c) thebigcrafter <hello@thebigcrafter.team>
 *
 * This source file is subject to the GPL-3.0 license that is bundled
 * with this source code in the file LICENSE.
 */

declare(strict_types=1);

namespace thebigcrafter\omp\utils;

use InvalidArgumentException;
use Symfony\Component\Filesystem\Path;
use thebigcrafter\omp\OhMyPMMP;
use thebigcrafter\omp\types\API;
use function preg_match;
use function str_ends_with;
use function trim;
use function version_compare;

class Utils
{
    /**
     * <p>Generate an <b>absolute</b> plugin folder path with it name.</p>
     * <p>For example, with <i>$name = "oh-my-pmmp"</i>, it will be <i>/root/Server/plugins/oh-my-pmmp</i></p>
     */
    public static function generatePluginFolderPathWithName(string $name) : string
    {
        self::assertValidPluginName($name);

        return Path::join(OhMyPMMP::getInstance()->getServer()->getDataPath(), "plugins/$name");
    }

    /**
     * <p>Generate an <b>absolute</b> plugin PHAR file path with it name.</p>
     * <p>For example, with <i>$name = "oh-my-pmmp"</i>, it will be <i>/root/Server/plugins/oh-my-pmmp.phar</i></p>
     */
    public static function generatePluginFilePathWithName(string $name) : string
    {
        self::assertValidPluginName($name);

        return Path::join(OhMyPMMP::getInstance()->getServer()->getDataPath(), "plugins", "$name.phar");
    }

    public static function isValidPluginName(string $name) : bool
    {
        return $name !== ""
            && $name !== "."
            && $name !== ".."
            && trim($name) === $name
            && !str_ends_with($name, ".")
            && preg_match('/\\A[A-Za-z0-9 _.-]+\\z/', $name) === 1;
    }

    private static function assertValidPluginName(string $name) : void
    {
        if (!self::isValidPluginName($name)) {
            throw new InvalidArgumentException("Invalid plugin name");
        }
    }

    /**
     * <p>Check whether a version falls within the supported API range</p>
     * <p>For example, if the range is <i>5.0.0</i> to <i>5.10.0</i>, a server API version of <i>5.9.0</i> returns true</p>
     */
    public static function isVersionInRange(string $checkVersion, string $minVersion, string $maxVersion) : bool
    {
        return version_compare($checkVersion, $minVersion, ">=") && version_compare($checkVersion, $maxVersion, "<=");
    }

    /**
     * @param API[] $ranges
     */
    public static function isVersionInAnyRange(string $checkVersion, array $ranges) : bool
    {
        foreach ($ranges as $range) {
            if (self::isVersionInRange(
                $checkVersion,
                $range->getMinimumSupportedVersion(),
                $range->getMaximumSupportedVersion()
            )) {
                return true;
            }
        }

        return false;
    }

}
