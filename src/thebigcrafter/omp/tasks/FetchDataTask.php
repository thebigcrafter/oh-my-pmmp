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
use thebigcrafter\omp\pool\InstalledPluginsPool;
use thebigcrafter\omp\pool\PoggitPluginsPool;
use thebigcrafter\omp\types\API;
use thebigcrafter\omp\types\Dependency;
use thebigcrafter\omp\types\Plugin;
use thebigcrafter\omp\types\PluginVersion;
use thebigcrafter\omp\utils\Utils;
use function count;
use function is_array;
use function is_int;
use function is_numeric;
use function is_string;
use function json_decode;
use function strval;

class FetchDataTask extends AsyncTask
{
    public function onRun() : void
    {
        $releasesResponse = Internet::getURL(PoggitArchive::RELEASES_URL);
        $downloadsResponse = Internet::getURL(PoggitArchive::DOWNLOADS_URL);
        if (!$releasesResponse instanceof InternetRequestResult || !$downloadsResponse instanceof InternetRequestResult) {
            $this->setResult(null);
            return;
        }

        $releases = json_decode($releasesResponse->getBody(), true);
        $downloads = json_decode($downloadsResponse->getBody(), true);
        if (!is_array($releases) || !is_array($downloads)) {
            $this->setResult(null);
            return;
        }

        $this->setResult(["releases" => $releases, "downloads" => $downloads]);
    }

    public function onCompletion() : void
    {
        $data = $this->getResult();
        if (!is_array($data) || !is_array($data["releases"] ?? null)) {
            OhMyPMMP::getInstance()->getLogger()->warning(Language::translate("messages.pool.fetch_failed", []));
            return;
        }
        $downloads = PoggitArchive::normalizeDownloads($data["downloads"] ?? null);
        if ($downloads === null) {
            OhMyPMMP::getInstance()->getLogger()->warning(Language::translate("messages.pool.fetch_failed", []));
            return;
        }

        $plugins = [];
        foreach ($data["releases"] as $pl) {
            if (!is_array($pl)
                || (!is_string($pl["id"] ?? null) && !is_numeric($pl["id"] ?? null))
                || !is_string($pl["name"] ?? null)
                || !is_string($pl["version"] ?? null)
                || !is_array($pl["api"] ?? null)) {
                continue;
            }

            $apiRanges = [];
            foreach ($pl["api"] as $apiRange) {
                if (!is_array($apiRange)
                    || !is_string($apiRange["from"] ?? null)
                    || !is_string($apiRange["to"] ?? null)
                    || !Utils::isVersionInRange($apiRange["to"], $apiRange["from"], $apiRange["to"])) {
                    continue;
                }

                $apiRanges[] = new API($apiRange["from"], $apiRange["to"]);
            }
            if ($apiRanges === []) {
                continue;
            }

            $artifact = PoggitArchive::getVerifiedArtifact($pl, $downloads);
            if ($artifact === null) {
                continue;
            }

            if (OhMyPMMP::getInstance()->getConfig()->get("skipIncompatiblePlugins")
                && !Utils::isVersionInAnyRange(OhMyPMMP::getInstance()->getServer()->getApiVersion(), $apiRanges)) {
                continue;
            }

            $plugin = $plugins[$pl["name"]] ?? null;
            if ($plugin === null) {
                $license = is_string($pl["license"] ?? null) ? $pl["license"] : "";
                $plugin = new Plugin($license);
                $plugins[$pl["name"]] = $plugin;
            }

            $dependencies = [];
            foreach (is_array($pl["deps"] ?? null) ? $pl["deps"] : [] as $dependency) {
                if (!is_array($dependency)
                    || !is_string($dependency["name"] ?? null)
                    || !is_string($dependency["version"] ?? null)) {
                    continue;
                }

                $dependencyReleaseId = $dependency["depRelId"] ?? null;
                if (!is_string($dependencyReleaseId) && !is_int($dependencyReleaseId)) {
                    $dependencyReleaseId = "";
                }

                $dependencies[] = new Dependency(
                    $dependency["name"],
                    $dependency["version"],
                    strval($dependencyReleaseId),
                    (bool) ($dependency["isHard"] ?? false)
                );
            }

            $releasePage = PoggitArchive::getReleasePageUrl($pl);
            $plugin->addVersion(
                $pl["version"],
                new PluginVersion(
                    $releasePage,
                    $artifact["url"],
                    is_numeric($pl["downloads"] ?? null) ? (int) $pl["downloads"] : 0,
                    is_numeric($pl["score"] ?? null) ? (int) $pl["score"] : null,
                    $releasePage,
                    $releasePage,
                    $apiRanges,
                    $dependencies,
                    $artifact["sha256"]
                )
            );
        }

        PoggitPluginsPool::replacePool($plugins);
        InstalledPluginsPool::refresh();
        OhMyPMMP::getInstance()->getLogger()->info(Language::translate("messages.pool.fetched", ["amount" => count($plugins)]));
    }
}
