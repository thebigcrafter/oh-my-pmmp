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
use Exception;
use Generator;
use pocketmine\command\CommandSender;
use SOFe\AwaitGenerator\Await;
use Symfony\Component\Filesystem\Path;
use thebigcrafter\omp\helpers\PharHelper;
use thebigcrafter\omp\helpers\PoggitHelper;
use thebigcrafter\omp\Language;
use thebigcrafter\omp\OhMyPMMP;
use thebigcrafter\omp\pool\InstalledPluginsPool;
use thebigcrafter\omp\pool\PoggitPluginsPool;
use thebigcrafter\omp\types\API;
use thebigcrafter\omp\utils\Internet;
use thebigcrafter\omp\utils\Utils;
use function hash;
use function hash_equals;
use function is_null;

class InstallCommand extends BaseSubCommand
{
    /**
     * @param array<string> $args
     */
    public function onRun(CommandSender $sender, string $aliasUsed, array $args) : void
    {
        self::installPlugin($sender, $args["name"], $args["version"] ?? null);
    }

    /**
     * Run the install flow shared by the command and the in-game browser.
     */
    public static function installPlugin(CommandSender $sender, string $name, ?string $version = null, bool $upgrade = false) : void
    {
        if (!Utils::isValidPluginName($name)) {
            $sender->sendMessage(Language::translate("commands.install.failed_1", ["name" => $name]));
            return;
        }

        $plugin = PoggitPluginsPool::getItem($name);

        if (!PoggitHelper::pluginExist($name)) {
            $sender->sendMessage(Language::translate($upgrade ? "commands.upgrade.failed" : "commands.install.failed_1", ["name" => $name]));
            return;
        }

        $pluginVersion = $plugin->getVersion($version);
        if (is_null($pluginVersion["plugin"])) {
            $sender->sendMessage(Language::translate("commands.install.failed_2", ["version" => (string) $version]));
            return;
        }

        $info = $pluginVersion["plugin"];
        $latestVersion = (string) $pluginVersion["version"];
        $apiRanges = $info->getSupportedAPIs();
        $serverApi = OhMyPMMP::getInstance()->getServer()->getApiVersion();
        if (!Utils::isVersionInAnyRange($serverApi, $apiRanges)) {
            $sender->sendMessage(Language::translate("commands.install.incompatible", [
                "name" => $name,
                "serverApi" => $serverApi,
                "pluginApi" => API::formatRanges($apiRanges)
            ]));
            return;
        }

        Await::f2c(function () use ($latestVersion, $name, $sender, $info, $upgrade) : Generator {
            try {
                $res = yield from Internet::fetch($info->getArtifactUrl());
                if (!hash_equals($info->getSha256(), hash("sha256", $res))) {
                    throw new Exception("Downloaded plugin checksum does not match the archive manifest");
                }

                $pharPath = Path::join(OhMyPMMP::getInstance()->getServer()->getDataPath(), "plugins", "$name.phar");
                yield from PharHelper::create($pharPath, $res);
                InstalledPluginsPool::refresh();
                $sender->sendMessage(Language::translate(
                    $upgrade ? "commands.upgrade.successfully" : "commands.install.successfully",
                    ["name" => $name, "version" => $latestVersion]
                ));
            } catch (Exception $e) {
                $sender->sendMessage(Language::translate("messages.operation.failed", ["reason" => $e->getMessage()]));
            }
        });
    }

    /**
     * @throws ArgumentOrderException
     */
    protected function prepare() : void
    {
        $this->setPermission("oh-my-pmmp.install");

        $this->registerArgument(0, new RawStringArgument("name", false));
        $this->registerArgument(1, new RawStringArgument("version", true));
    }
}
