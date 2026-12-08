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

namespace thebigcrafter\omp\tasks;

use pocketmine\scheduler\AsyncTask;
use pocketmine\utils\Internet;
use pocketmine\utils\InternetRequestResult;
use thebigcrafter\omp\constants\PoggitArchive;
use thebigcrafter\omp\Language;
use thebigcrafter\omp\OhMyPMMP;
use thebigcrafter\omp\types\API;
use thebigcrafter\omp\utils\Utils;
use function basename;
use function dirname;
use function file_put_contents;
use function hash;
use function hash_equals;
use function is_array;
use function is_file;
use function is_string;
use function json_decode;
use function preg_match;
use function realpath;
use function rename;
use function rtrim;
use function str_ends_with;
use function str_starts_with;
use function strlen;
use function strtolower;
use function tempnam;
use function unlink;
use function version_compare;
use const DIRECTORY_SEPARATOR;
use const LOCK_EX;

final class CheckForUpdates extends AsyncTask
{
    private string $highestVersion;
    private string $releaseUrl;
    public function __construct(
        private readonly string $name,
        private readonly string $currentVersion,
        private readonly string $serverApiVersion,
        private readonly bool $autoUpdate = false,
        private readonly ?string $pluginFilePath = null
    )
    {
        $this->highestVersion = $currentVersion;
        $this->releaseUrl = "";
    }

    public function onRun() : void
    {
        $res = Internet::getURL(PoggitArchive::RELEASES_URL);
        $downloadsRes = Internet::getURL(PoggitArchive::DOWNLOADS_URL);
        if (!$res instanceof InternetRequestResult || !$downloadsRes instanceof InternetRequestResult) {
            return;
        }

        $releases = json_decode($res->getBody(), true);
        $downloads = json_decode($downloadsRes->getBody(), true);
        if (!is_array($releases)) {
            return;
        }
        $downloads = PoggitArchive::normalizeDownloads($downloads);
        if ($downloads === null) {
            return;
        }

        $latestArtifact = null;
        foreach ($releases as $release) {
            if (!is_array($release)
                || ($release["name"] ?? null) !== $this->name
                || !is_string($release["version"] ?? null)
                || !$this->isNewerPluginVersion($release["version"])
                || !$this->isCompatibleWithServerApi($release)) {
                continue;
            }

            $artifact = PoggitArchive::getVerifiedArtifact($release, $downloads);
            if ($artifact === null) {
                continue;
            }

            $this->highestVersion = $release["version"];
            $this->releaseUrl = PoggitArchive::getReleasePageUrl($release);
            $latestArtifact = $artifact;
        }

        if ($this->highestVersion !== $this->currentVersion) {
            $result = ["version" => $this->highestVersion, "url" => $this->releaseUrl];
            if ($this->autoUpdate && $this->pluginFilePath !== null && $latestArtifact !== null) {
                $artifactResponse = Internet::getURL($latestArtifact["url"]);
                if ($artifactResponse instanceof InternetRequestResult) {
                    $artifactContent = $artifactResponse->getBody();
                    if (hash_equals($latestArtifact["sha256"], hash("sha256", $artifactContent))) {
                        $result["artifact"] = $artifactContent;
                        $result["sha256"] = $latestArtifact["sha256"];
                    }
                }
            }

            $this->setResult($result);
        }
    }

    public function onCompletion() : void
    {
        $result = $this->getResult();
        if (!is_array($result) || !is_string($result["version"] ?? null) || !is_string($result["url"] ?? null)) {
            return;
        }

        if ($this->autoUpdate && $this->replacePluginArchive($result)) {
            OhMyPMMP::getInstance()->getLogger()->debug(Language::translate(
                "messages.auto_update.completed",
                ["version" => $result["version"]]
            ));
            return;
        }

        OhMyPMMP::getInstance()->getLogger()->notice(
            Language::translate(
                "messages.new_update",
                ["name" => $this->name, "version" => $result["version"], "download_url" => $result["url"]]
            )
        );
    }

    /**
     * @param array<string, mixed> $result
     */
    private function replacePluginArchive(array $result) : bool
    {
        $artifact = $result["artifact"] ?? null;
        $sha256 = $result["sha256"] ?? null;
        if (!is_string($artifact)
            || !is_string($sha256)
            || $this->pluginFilePath === null
            || !is_file($this->pluginFilePath)
            || !str_ends_with(strtolower($this->pluginFilePath), ".phar")
            || !hash_equals($sha256, hash("sha256", $artifact))) {
            return false;
        }

        $pluginDirectory = realpath(OhMyPMMP::getInstance()->getServer()->getPluginPath());
        $pluginFilePath = realpath($this->pluginFilePath);
        if ($pluginDirectory === false
            || $pluginFilePath === false
            || !str_starts_with($pluginFilePath, rtrim($pluginDirectory, "/\\") . DIRECTORY_SEPARATOR)) {
            return false;
        }

        $temporaryFilePath = @tempnam(dirname($pluginFilePath), basename($pluginFilePath) . ".update-");
        if ($temporaryFilePath === false) {
            return false;
        }

        if (@file_put_contents($temporaryFilePath, $artifact, LOCK_EX) !== strlen($artifact)) {
            @unlink($temporaryFilePath);
            return false;
        }

        if (@rename($temporaryFilePath, $pluginFilePath)) {
            return true;
        }

        $backupFilePath = @tempnam(dirname($pluginFilePath), basename($pluginFilePath) . ".backup-");
        if ($backupFilePath === false) {
            @unlink($temporaryFilePath);
            return false;
        }

        @unlink($backupFilePath);
        if (!@rename($pluginFilePath, $backupFilePath)) {
            @unlink($temporaryFilePath);
            return false;
        }

        if (!@rename($temporaryFilePath, $pluginFilePath)) {
            @rename($backupFilePath, $pluginFilePath);
            @unlink($temporaryFilePath);
            return false;
        }

        @unlink($backupFilePath);
        return true;
    }

    /**
     * @param array<string, mixed> $release
     */
    private function isCompatibleWithServerApi(array $release) : bool
    {
        if (!is_array($release["api"] ?? null)) {
            return false;
        }

        $ranges = [];
        foreach ($release["api"] as $range) {
            if (!is_array($range)
                || !is_string($range["from"] ?? null)
                || !is_string($range["to"] ?? null)
                || !version_compare($range["to"], $range["from"], ">=")) {
                continue;
            }

            $ranges[] = new API($range["from"], $range["to"]);
        }

        return Utils::isVersionInAnyRange($this->serverApiVersion, $ranges);
    }

    private function isNewerPluginVersion(string $version) : bool
    {
        $versionIsDateBased = preg_match('/\\A[0-9]{4}\\.[0-9]{1,2}\\.[0-9]+\\z/', $version) === 1;
        $highestVersionIsDateBased = preg_match('/\\A[0-9]{4}\\.[0-9]{1,2}\\.[0-9]+\\z/', $this->highestVersion) === 1;
        if ($versionIsDateBased !== $highestVersionIsDateBased) {
            return $highestVersionIsDateBased;
        }

        return version_compare($version, $this->highestVersion, ">");
    }
}
