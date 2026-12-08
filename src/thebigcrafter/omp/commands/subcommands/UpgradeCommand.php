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

use CortexPE\Commando\args\RawStringArgument;
use CortexPE\Commando\BaseSubCommand;
use CortexPE\Commando\exception\ArgumentOrderException;
use pocketmine\command\CommandSender;
use thebigcrafter\omp\helpers\PluginHelper;
use thebigcrafter\omp\Language;
use thebigcrafter\omp\types\PluginType;
use thebigcrafter\omp\utils\Utils;

class UpgradeCommand extends BaseSubCommand
{
    /**
     * @throws ArgumentOrderException
     */
    protected function prepare() : void
    {
        $this->setPermission("oh-my-pmmp.upgrade");

        $this->registerArgument(0, new RawStringArgument("name", false));
    }

    /**
     * @param array<string> $args
     */
    public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
    {
        $name = $args["name"];
        if (!Utils::isValidPluginName($name)
            || (!PluginHelper::exists($name, PluginType::FILE_TYPE) && !PluginHelper::exists($name, PluginType::FOLDER_TYPE))) {
            $sender->sendMessage(Language::translate("commands.upgrade.failed", ["name" => $name]));
            return;
        }

        InstallCommand::installPlugin($sender, $name, upgrade: true);
    }
}
