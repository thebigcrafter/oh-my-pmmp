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

namespace thebigcrafter\omp\commands;

use CortexPE\Commando\BaseCommand;
use pocketmine\command\CommandSender;
use pocketmine\lang\Translatable;
use pocketmine\player\Player;
use pocketmine\utils\TextFormat;
use thebigcrafter\omp\commands\subcommands\DisableCommand;
use thebigcrafter\omp\commands\subcommands\EnableCommand;
use thebigcrafter\omp\commands\subcommands\ExtractCommand;
use thebigcrafter\omp\commands\subcommands\InstallCommand;
use thebigcrafter\omp\commands\subcommands\InstalledCommand;
use thebigcrafter\omp\commands\subcommands\ListCommand;
use thebigcrafter\omp\commands\subcommands\RemoveCommand;
use thebigcrafter\omp\commands\subcommands\ShowCommand;
use thebigcrafter\omp\commands\subcommands\UpdateCommand;
use thebigcrafter\omp\commands\subcommands\UpgradeCommand;
use thebigcrafter\omp\commands\subcommands\VersionCommand;
use thebigcrafter\omp\forms\PluginBrowserForm;
use thebigcrafter\omp\Language;
use thebigcrafter\omp\OhMyPMMP;

class OMPCommand extends BaseCommand
{
    protected function prepare() : void
    {
        $this->setPermission("oh-my-pmmp.cmds");
        $this->setErrorFormats([
            BaseCommand::ERR_INVALID_ARG_VALUE => TextFormat::RED . Language::translate("commands.errors.invalid_argument", [
                "value" => "{value}",
                "position" => "{position}"
            ]),
            BaseCommand::ERR_TOO_MANY_ARGUMENTS => TextFormat::RED . Language::translate("commands.errors.too_many_arguments", []),
            BaseCommand::ERR_INSUFFICIENT_ARGUMENTS => TextFormat::RED . Language::translate("commands.errors.insufficient_arguments", []),
            BaseCommand::ERR_NO_ARGUMENTS => TextFormat::RED . Language::translate("commands.errors.no_arguments", [])
        ]);

        $plugin = OhMyPMMP::getInstance();
        $subcommands = [
            new VersionCommand($plugin, "version", Language::translate("commands.version.description", []), ["v", "-v", "--version"]),
            new RemoveCommand($plugin, "remove", Language::translate("commands.remove.description", []), ["r", "-r", "--remove"]),
            new ListCommand($plugin, "list", Language::translate("commands.list.description", []), ["l", "-l", "--list"]),
            new InstalledCommand($plugin, "installed", Language::translate("commands.installed.description", []), ["il"]),
            new ShowCommand($plugin, "show", Language::translate("commands.show.description", []), ["s", "-s", "--show"]),
            new InstallCommand($plugin, "install", Language::translate("commands.install.description", []), ["i", "-i", "--install"]),
            new ExtractCommand($plugin, "extract", Language::translate("commands.extract.description", []), ["e", "-e", "--extract"]),
            new UpdateCommand($plugin, "update", Language::translate("commands.update.description", []), ["ud", "-ud", "--update"]),
            new EnableCommand($plugin, "enable", Language::translate("commands.enable.description", [])),
            new DisableCommand($plugin, "disable", Language::translate("commands.disable.description", [])),
            new UpgradeCommand($plugin, "upgrade", Language::translate("commands.upgrade.description", []), ["u", "-u", "--upgrade"])
        ];

        foreach ($subcommands as $subcommand) {
            $this->registerSubcommand($subcommand);
        }
    }

    /**
     * @param array<string> $args
     */
    public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
    {
        if ($sender instanceof Player) {
            PluginBrowserForm::open($sender);
            return;
        }

        $this->sendUsage();
    }

    protected function sendUsage() : void
    {
        $usage = $this->getUsage();
        if ($usage instanceof Translatable) {
            $usage = $this->currentSender->getServer()->getLanguage()->translateString($usage);
        }

        $this->currentSender->sendMessage(Language::translate("commands.usage", ["usage" => $usage]));
    }
}
