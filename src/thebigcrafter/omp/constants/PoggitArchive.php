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
use function is_array;
use function is_int;
use function is_string;
use function parse_url;
use function preg_match;
use function preg_replace;
use function str_starts_with;
use function strtolower;
use function trim;

final class PoggitArchive
{
    public const BASE_URL = "https://poggit-archive.github.io";
    public const RELEASES_URL = self::BASE_URL . "/data/api/v1/releases.json";
    public const DOWNLOADS_URL = self::BASE_URL . "/data/api/v1/downloads-plugins.json";
    public const ARTIFACT_REPOSITORY = "poggit-archive/artifacts";

    /**
     * @return array<int|string, mixed>|null
     */
    public static function normalizeDownloads(mixed $downloads) : ?array
    {
        if (!is_array($downloads)) {
            return null;
        }

        $normalized = [];
        foreach ($downloads as $releaseId => $artifact) {
            if (!is_array($artifact)) {
                continue;
            }

            $normalized[$releaseId] = $artifact;
        }

        return $normalized;
    }

    /**
     * @param array<string, mixed> $release
     */
    public static function getReleasePageUrl(array $release) : string
    {
        $projectId = self::numericIdToString($release["project_id"] ?? null);
        $releaseId = self::numericIdToString($release["id"] ?? null);
        $projectName = $release["project_name"] ?? $release["name"] ?? null;
        if ($projectId === null || $releaseId === null || !is_string($projectName) || trim($projectName) === "") {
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
     * @param array<string, mixed>     $release
     * @param array<int|string, mixed> $downloads
     * @return array{url: string, sha256: string}|null
     */
    public static function getVerifiedArtifact(array $release, array $downloads) : ?array
    {
        $releaseId = self::numericIdToString($release["id"] ?? null);
        if ($releaseId === null) {
            return null;
        }

        $artifact = $downloads[$releaseId] ?? null;
        if (!is_array($artifact)) {
            return null;
        }

        $artifactId = self::numericIdToString($artifact["id"] ?? null);
        $artifactName = $artifact["name"] ?? null;
        $artifactVersion = $artifact["version"] ?? null;
        $releaseName = $release["name"] ?? null;
        $releaseVersion = $release["version"] ?? null;
        if ($artifactId !== $releaseId
            || !is_string($artifactName)
            || !is_string($artifactVersion)
            || !is_string($releaseName)
            || !is_string($releaseVersion)
            || $artifactName !== $releaseName
            || $artifactVersion !== $releaseVersion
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

    private static function numericIdToString(mixed $value) : ?string
    {
        if (is_int($value)) {
            return $value >= 0 ? (string) $value : null;
        }

        return is_string($value) && ctype_digit($value) ? $value : null;
    }
}
