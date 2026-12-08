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

namespace thebigcrafter\omp;

use Exception;
use Symfony\Component\Filesystem\Filesystem;
use thebigcrafter\omp\constants\Languages;
use thebigcrafter\omp\lang\Locale;
use function array_merge;
use function fclose;
use function file_get_contents;
use function is_array;
use function is_dir;
use function is_resource;
use function json_decode;
use function json_encode;
use function mkdir;
use function stream_get_contents;
use const JSON_PRETTY_PRINT;
use const JSON_UNESCAPED_UNICODE;

class Language
{
    private static ?Locale $language = null;

    /**
     * Load a specified language in `plugin_data/oh-my-pmmp/lang/*`
     */
    public static function loadLanguages(string $selectedLanguage) : void
    {
        self::saveAndLoadLanguageFiles();
        $plugin = OhMyPMMP::getInstance();
        try {
            Locale::setLanguageFromJSON($selectedLanguage, $plugin->getDataFolder() . "lang/$selectedLanguage.json");
        } catch (Exception $e) {
            $plugin->getLogger()->warning("Could not load the configured translation; falling back to bundled English.");
            $plugin->getConfig()->set("language", Languages::DEFAULT_LANGUAGE);
            $plugin->saveConfig();

            $resource = $plugin->getResource("lang/" . Languages::DEFAULT_LANGUAGE . ".json");
            if (!is_resource($resource)) {
                throw $e;
            }

            $json = stream_get_contents($resource);
            fclose($resource);
            if ($json === false) {
                throw $e;
            }

            Locale::setLanguageFromJSONContents(Languages::DEFAULT_LANGUAGE, $json);
        }
    }

    /**
     * Save all languages file in `resources/lang/*` and load them to `plugin_data/oh-my-pmmp/lang/`
     */
    private static function saveAndLoadLanguageFiles() : void
    {
        $fs = new Filesystem();
        $langFolder = OhMyPMMP::getInstance()->getDataFolder() . "lang/";

        if (!is_dir($langFolder)) {
            @mkdir($langFolder);
        }

        foreach (Languages::AVAILABLE_LANGUAGES as $lang) {
            $languageFilePath = OhMyPMMP::getInstance()->getDataFolder() . "lang/$lang.json";

            if (!$fs->exists($languageFilePath)) {
                OhMyPMMP::getInstance()->saveResource("lang/$lang.json");
                continue;
            }

            $resource = OhMyPMMP::getInstance()->getResource("lang/$lang.json");
            if (!is_resource($resource)) {
                continue;
            }

            $defaultJson = stream_get_contents($resource);
            fclose($resource);
            $defaultTranslations = json_decode($defaultJson ?: "", true);
            $customTranslations = json_decode(file_get_contents($languageFilePath) ?: "", true);
            if (!is_array($defaultTranslations) || !is_array($customTranslations)) {
                continue;
            }

            $mergedTranslations = array_merge($defaultTranslations, $customTranslations);
            if ($mergedTranslations !== $customTranslations) {
                $json = json_encode($mergedTranslations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                if ($json !== false) {
                    $fs->dumpFile($languageFilePath, $json . "\n");
                }
            }
        }
    }

    public static function getLanguage() : Locale
    {
        /** @var string $selectedLanguage */
        $selectedLanguage = OhMyPMMP::getInstance()->getConfig()->get("language");
        if (self::$language === null) {
            self::$language = new Locale($selectedLanguage);
        }
        return self::$language;
    }

    /**
     * @param array<string, string|int> $placeholders
     */
    public static function translate(string $key, array $placeholders) : string
    {
        /** @var string $translation */
        $translation = self::getLanguage()->getText($key, $placeholders);
        return $translation;
    }
}
