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

namespace thebigcrafter\omp\types;

class PluginVersion {
    /**
     * @param API[]        $apiRanges
     * @param Dependency[] $deps
     */
    public function __construct(
        private readonly string $html_url,
        private readonly string $artifact_url,
        private readonly int    $downloads,
        private readonly ?int   $score,
        private readonly string $description_url,
        private readonly string $changelog_url,
        private readonly array $apiRanges,
        private readonly array $deps,
        private readonly string $sha256
    ) {}

    public function getHtmlUrl() : string {
        return $this->html_url;
    }
    public function getArtifactUrl() : string {
        return $this->artifact_url;
    }
    public function getSha256() : string {
        return $this->sha256;
    }
    public function getDownloads() : int {
        return $this->downloads;
    }
    public function getScore() : int {
        return $this->score ? $this->score : 0;
    }
    public function getDescriptionUrl() : string {
        return $this->description_url;
    }
    public function getChangelogUrl() : string {
        return $this->changelog_url;
    }

    /**
     * @return API[]
     */
    public function getSupportedAPIs() : array {
        return $this->apiRanges;
    }

    /**
     * @return Dependency[]
     */
    public function getDependencies() : array {
        return $this->deps;
    }
}
