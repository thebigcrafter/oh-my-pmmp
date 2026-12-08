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

namespace thebigcrafter\omp\constants;

use function ctype_digit;
use function hash_equals;
use function parse_url;
use function preg_match;
use function preg_replace;
use function strtolower;
use function str_starts_with;
use function trim;

final class PoggitArchive
{
    public const BASE_URL = "https://poggit-archive.github.io";
    public const RELEASES_URL = self::BASE_URL . "/data/api/v1/releases.json";
    public const DOWNLOADS_URL = self::BASE_URL . "/data/api/v1/downloads-plugins.json";
    public const ARTIFACT_REPOSITORY = "poggit-archive/artifacts";

    /**
     * @param array<string, mixed> $release
     */
    public static function getReleasePageUrl(array $release) : string
    {
        $projectId = (string) ($release["project_id"] ?? "");
        $releaseId = (string) ($release["id"] ?? "");
        $projectName = (string) ($release["project_name"] ?? $release["name"] ?? "");
        if (!ctype_digit($projectId) || !ctype_digit($releaseId) || $projectName === "") {
            return self::BASE_URL . "/";
        }

        $slug = preg_replace("/[^a-z0-9]+/", "-", strtolower($projectName));
        $slug = trim($slug ?? "", "-");
        if ($slug === "") {
            return self::BASE_URL . "/";
        }

        return self::BASE_URL . "/plugins/" . $projectId . "-" . $slug . "/" . $releaseId . "/";
    }

    /**
     * @param array<string, mixed> $release
     * @param array<string, mixed> $downloads
     * @return array{url: string, sha256: string}|null
     */
    public static function getVerifiedArtifact(array $release, array $downloads) : ?array
    {
        $releaseId = (string) ($release["id"] ?? "");
        if (!ctype_digit($releaseId)) {
            return null;
        }

        $artifact = $downloads[$releaseId] ?? null;
        if (!is_array($artifact)
            || (string) ($artifact["id"] ?? "") !== $releaseId
            || ($artifact["name"] ?? null) !== ($release["name"] ?? null)
            || ($artifact["version"] ?? null) !== ($release["version"] ?? null)
            || ($artifact["status"] ?? null) !== "uploaded"
            || ($artifact["remote_repo"] ?? null) !== self::ARTIFACT_REPOSITORY) {
            return null;
        }

        $url = $artifact["remote_url"] ?? null;
        $sha256 = $artifact["remote_sha256"] ?? null;
        $sourceSha256 = $artifact["sha256"] ?? null;
        if (!is_string($url)
            || !is_string($sha256)
            || !is_string($sourceSha256)
            || preg_match("/\\A[a-f0-9]{64}\\z/i", $sha256) !== 1
            || !hash_equals(strtolower($sourceSha256), strtolower($sha256))) {
            return null;
        }

        $parts = parse_url($url);
        if ($parts === false
            || ($parts["scheme"] ?? null) !== "https"
            || ($parts["host"] ?? null) !== "github.com"
            || isset($parts["user"])
            || isset($parts["pass"])
            || isset($parts["port"])
            || !str_starts_with($parts["path"] ?? "", "/poggit-archive/artifacts/releases/download/")) {
            return null;
        }

        return ["url" => $url, "sha256" => strtolower($sha256)];
    }
}
