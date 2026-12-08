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

namespace thebigcrafter\omp\commands\subcommands;

use CortexPE\Commando\BaseSubCommand;
use pocketmine\command\CommandSender;
use thebigcrafter\omp\Language;
use thebigcrafter\omp\pool\InstalledPluginsPool;

final class InstalledCommand extends BaseSubCommand
{
    protected function prepare() : void
    {
        $this->setPermission("oh-my-pmmp.list");
    }

    /**
     * @param array<string> $args
     */
    public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
    {
        $plugins = InstalledPluginsPool::getPool();
        if ($plugins === []) {
            $sender->sendMessage(Language::translate("commands.installed.empty", []));
            return;
        }

        foreach ($plugins as $name => $plugin) {
            $sender->sendMessage(Language::translate("commands.installed.entry", [
                "name" => $name,
                "installedVersion" => $plugin->getInstalledVersion()
            ]));

            $availableVersion = $plugin->getAvailableVersion();
            if ($availableVersion !== null) {
                $sender->sendMessage(Language::translate("commands.installed.update", [
                    "name" => $name,
                    "availableVersion" => $availableVersion
                ]));
            }
        }
    }
}
