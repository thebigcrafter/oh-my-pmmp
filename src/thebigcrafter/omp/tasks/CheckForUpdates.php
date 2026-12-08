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
use function json_decode;
use function is_array;
use function is_string;
use function version_compare;

final class CheckForUpdates extends AsyncTask
{
    private string $highestVersion;
    private string $releaseUrl;
    public function __construct(private readonly string $name, private readonly string $currentVersion)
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
        if (!is_array($releases) || !is_array($downloads)) {
            return;
        }

        foreach ($releases as $release) {
            if (!is_array($release)
                || ($release["name"] ?? null) !== $this->name
                || !is_string($release["version"] ?? null)
                || version_compare($release["version"], $this->highestVersion, "<=")) {
                continue;
            }

            if (PoggitArchive::getVerifiedArtifact($release, $downloads) === null) {
                continue;
            }

            $this->highestVersion = $release["version"];
            $this->releaseUrl = PoggitArchive::getReleasePageUrl($release);
        }

        if ($this->highestVersion !== $this->currentVersion) {
            $this->setResult(["version" => $this->highestVersion, "url" => $this->releaseUrl]);
        }
    }

    public function onCompletion() : void
    {
        $result = $this->getResult();
        if (!is_array($result) || !is_string($result["version"] ?? null) || !is_string($result["url"] ?? null)) {
            return;
        }

        OhMyPMMP::getInstance()->getLogger()->notice(
            Language::translate(
                "messages.new_update",
                ["name" => $this->name, "version" => $result["version"], "download_url" => $result["url"]]
            )
        );
    }
}
