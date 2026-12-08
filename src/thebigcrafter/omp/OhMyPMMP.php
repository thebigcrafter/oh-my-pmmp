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

use pocketmine\plugin\PluginBase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Filesystem\Path;
use thebigcrafter\omp\commands\OMPCommand;
use thebigcrafter\omp\constants\Languages;
use thebigcrafter\omp\helpers\UpdateChecker;
use thebigcrafter\omp\pool\InstalledPluginsPool;
use thebigcrafter\omp\tasks\FetchDataTask;
use thebigcrafter\omp\trait\SingletonTrait;
use function in_array;
use function is_string;
use function rtrim;
use function str_ends_with;
use function str_starts_with;
use function strlen;
use function strtolower;
use function substr;

class OhMyPMMP extends PluginBase
{
    use SingletonTrait;
    public function onLoad() : void
    {
        self::setInstance($this);
        $config = $this->getConfig();
        $selectedLanguage = $config->get("language", Languages::DEFAULT_LANGUAGE);
        if (!is_string($selectedLanguage) || !in_array($selectedLanguage, Languages::AVAILABLE_LANGUAGES, true)) {
            $this->getLogger()->warning("Unsupported language setting; using en_US.");
            $selectedLanguage = Languages::DEFAULT_LANGUAGE;
            $config->set("language", $selectedLanguage);
            $this->saveConfig();
        }

        Language::loadLanguages($selectedLanguage);
        $this->createFolders();
    }

    public function onEnable() : void
    {
        $this->saveDefaultConfig();
        UpdateChecker::init($this);
        $this->fetchData();

        $this->getServer()->getCommandMap()->register("OhMyPMMP", new OMPCommand($this, "ohmypmmp", "Oh My PMMP", ["omp", "oh-my-pmmp"]));
    }

    /**
     * Returns the installed PHAR path, or null if this plugin was loaded from a source directory.
     */
    public function getInstalledPharPath() : ?string
    {
        $file = $this->getFile();
        if (!str_starts_with($file, "phar://")) {
            return null;
        }

        $path = rtrim(substr($file, strlen("phar://")), "/\\");
        return str_ends_with(strtolower($path), ".phar") ? $path : null;
    }

    /**
     * Fetch the Poggit Archive catalog and refresh installed plugin upgrade status.
     */
    public function fetchData() : void
    {
        InstalledPluginsPool::refresh();
        $this->getLogger()->info(Language::translate("messages.pool.fetching", []));
        $this->getServer()->getAsyncPool()->submitTask(new FetchDataTask());
    }

    /**
     * Create necessary folders if they haven't existed yet
     */
    private function createFolders() : void
    {
        $fs = new Filesystem();
        $disabledPluginsFolderPath = Path::join($this->getServer()->getPluginPath(), "..", "disabled_plugins");

        if (!$fs->exists($disabledPluginsFolderPath)) {
            $fs->mkdir($disabledPluginsFolderPath);
        }
    }
}
