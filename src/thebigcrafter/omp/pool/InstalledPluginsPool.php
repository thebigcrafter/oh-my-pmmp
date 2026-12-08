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

namespace thebigcrafter\omp\pool;

use DirectoryIterator;
use Phar;
use pocketmine\plugin\PluginDescription;
use Symfony\Component\Filesystem\Path;
use thebigcrafter\omp\OhMyPMMP;
use thebigcrafter\omp\types\InstalledPlugin;
use thebigcrafter\omp\utils\Utils;
use Throwable;
use function file_get_contents;
use function is_dir;
use function is_file;
use function is_string;
use function ksort;
use function str_ends_with;
use function strtolower;
use function version_compare;
use const SORT_FLAG_CASE;
use const SORT_NATURAL;

final class InstalledPluginsPool
{
    /** @var array<string, InstalledPlugin> */
    private static array $pool = [];

    /**
     * Rebuilds the installed plugin list and compares it with the cached archive catalog.
     */
    public static function refresh() : void
    {
        $server = OhMyPMMP::getInstance()->getServer();
        $installedVersions = [];

        self::scanDirectory(Path::join($server->getPluginPath(), "..", "disabled_plugins"), $installedVersions);
        self::scanDirectory($server->getPluginPath(), $installedVersions);

        $pool = [];
        foreach ($installedVersions as $name => $installedVersion) {
            $pool[$name] = new InstalledPlugin($installedVersion, self::getAvailableVersion($name, $installedVersion));
        }

        ksort($pool, SORT_NATURAL | SORT_FLAG_CASE);
        self::$pool = $pool;
    }

    /**
     * @return array<string, InstalledPlugin>
     */
    public static function getPool() : array
    {
        return self::$pool;
    }

    /**
     * @param array<string, string> $installedVersions
     */
    private static function scanDirectory(string $directory, array &$installedVersions) : void
    {
        if (!is_dir($directory)) {
            return;
        }

        try {
            foreach (new DirectoryIterator($directory) as $entry) {
                if ($entry->isDot()) {
                    continue;
                }

                $path = $entry->getPathname();
                try {
                    if ($entry->isDir()) {
                        $manifestPath = Path::join($path, "plugin.yml");
                        $manifest = is_file($manifestPath) ? @file_get_contents($manifestPath) : false;
                    } elseif ($entry->isFile() && str_ends_with(strtolower($entry->getFilename()), ".phar")) {
                        $phar = @new Phar($path);
                        $manifest = isset($phar["plugin.yml"]) ? $phar["plugin.yml"]->getContent() : false;
                    } else {
                        continue;
                    }

                    if (!is_string($manifest)) {
                        continue;
                    }

                    $description = new PluginDescription($manifest);
                    $installedVersions[$description->getName()] = $description->getVersion();
                } catch (Throwable) {
                    continue;
                }
            }
        } catch (Throwable) {
            // An unreadable plugin directory should not prevent the server from starting.
        }
    }

    private static function getAvailableVersion(string $name, string $installedVersion) : ?string
    {
        $catalogPlugin = PoggitPluginsPool::getItem($name);
        if ($catalogPlugin === null) {
            return null;
        }

        $availableVersion = null;
        foreach ($catalogPlugin->getVersions() as $version => $release) {
            if (!version_compare($version, $installedVersion, ">")) {
                continue;
            }

            $api = $release->getSupportedAPI();
            if (!Utils::isVersionInRange(
                OhMyPMMP::getInstance()->getServer()->getApiVersion(),
                $api->getMinimumSupportedVersion(),
                $api->getMaximumSupportedVersion()
            )) {
                continue;
            }

            if ($availableVersion === null || version_compare($version, $availableVersion, ">")) {
                $availableVersion = $version;
            }
        }

        return $availableVersion;
    }
}
