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
use Generator;
use pocketmine\command\CommandSender;
use SOFe\AwaitGenerator\Await;
use Symfony\Component\Filesystem\Exception\IOException;
use Symfony\Component\Filesystem\Path;
use thebigcrafter\omp\Language;
use thebigcrafter\omp\OhMyPMMP;
use thebigcrafter\omp\utils\Filesystem;
use thebigcrafter\omp\utils\Utils;

class EnableCommand extends BaseSubCommand
{
    /**
     * @throws ArgumentOrderException
     */
    protected function prepare() : void
    {
        $this->setPermission("oh-my-pmmp.enable");

        $this->registerArgument(0, new RawStringArgument("name", false));
    }

    /**
     * @param array<string> $args
     */
    public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
    {
        $name = $args["name"];
        if (!Utils::isValidPluginName($name)) {
            $sender->sendMessage(Language::translate("commands.enable.failed", ["name" => $name]));
            return;
        }

        $newPluginFilePath = Utils::generatePluginFilePathWithName($name);
        $oldPluginFilePath = Path::join(OhMyPMMP::getInstance()->getServer()->getPluginPath(), "..", "disabled_plugins", "$name.phar");

        if (!Filesystem::exists($oldPluginFilePath)) {
            $sender->sendMessage(Language::translate("commands.enable.failed", ["name" => $name]));
            return;
        }
        if (Filesystem::exists($newPluginFilePath)) {
            $sender->sendMessage(Language::translate("commands.enable.already_exists", ["name" => $name]));
            return;
        }

        Await::f2c(function () use ($oldPluginFilePath, $newPluginFilePath, $name, $sender) : Generator {
            try {
                yield from Filesystem::rename($oldPluginFilePath, $newPluginFilePath);
            } catch (IOException $e) {
                $sender->sendMessage(Language::translate("messages.operation.failed", ["reason" => $e->getMessage()]));
                return;
            }

            $sender->sendMessage(Language::translate("commands.enable.successfully", ["name" => $name]));
        });
    }
}
