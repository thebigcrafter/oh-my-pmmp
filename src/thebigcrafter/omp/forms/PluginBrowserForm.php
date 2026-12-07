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

namespace thebigcrafter\omp\forms;

use Closure;
use dktapps\pmforms\CustomForm;
use dktapps\pmforms\CustomFormResponse;
use dktapps\pmforms\element\CustomFormElement;
use dktapps\pmforms\element\Label;
use dktapps\pmforms\MenuForm;
use dktapps\pmforms\MenuOption;
use Generator;
use pocketmine\player\Player;
use SOFe\AwaitGenerator\Await;
use thebigcrafter\omp\commands\subcommands\InstallCommand;
use thebigcrafter\omp\Language;
use thebigcrafter\omp\pool\PoggitPluginsPool;
use thebigcrafter\omp\types\Dependency;
use thebigcrafter\omp\types\Plugin;
use thebigcrafter\omp\types\PluginVersion;
use function array_keys;
use function array_map;
use function implode;
use function is_int;
use function sort;
use function sprintf;
use function strtoupper;
use function substr;
use function usort;
use function version_compare;
use const SORT_FLAG_CASE;
use const SORT_NATURAL;

final class PluginBrowserForm
{
    public static function open(Player $player) : void
    {
        Await::g2c(self::groupsForm($player));
    }

    private static function groupsForm(Player $player) : Generator
    {
        $groups = self::groupByFirstLetter();
        if ($groups === []) {
            $player->sendMessage(Language::translate("forms.no_plugins", []));
            return;
        }

        $groupNames = array_keys($groups);
        $selectedGroup = yield from self::menu(
            $player,
            Language::translate("forms.groups.title", []),
            Language::translate("forms.groups.content", []),
            array_map(static fn(string $group) => new MenuOption($group), $groupNames)
        );
        if (!is_int($selectedGroup) || !isset($groupNames[$selectedGroup])) {
            return;
        }

        $groupName = $groupNames[$selectedGroup];
        yield from self::pluginsForm($player, $groupName, $groups[$groupName]);
    }

    /**
     * @param string[] $pluginNames
     */
    private static function pluginsForm(Player $player, string $group, array $pluginNames) : Generator
    {
        $selectedPlugin = yield from self::menu(
            $player,
            Language::translate("forms.plugins.title", ["group" => $group]),
            Language::translate("forms.plugins.content", []),
            array_map(static fn(string $name) => new MenuOption($name), $pluginNames)
        );
        if (!is_int($selectedPlugin) || !isset($pluginNames[$selectedPlugin])) {
            return;
        }

        $pluginName = $pluginNames[$selectedPlugin];
        $plugin = PoggitPluginsPool::getItem($pluginName);
        if ($plugin !== null) {
            yield from self::versionsForm($player, $pluginName, $plugin);
        }
    }

    private static function versionsForm(Player $player, string $pluginName, Plugin $plugin) : Generator
    {
        $versions = $plugin->getVersionsOnly();
        usort($versions, static fn(string $left, string $right) : int => version_compare($right, $left));
        if ($versions === []) {
            return;
        }

        $selectedVersion = yield from self::menu(
            $player,
            Language::translate("forms.versions.title", ["plugin" => $pluginName]),
            Language::translate("forms.versions.content", []),
            array_map(static fn(string $version) => new MenuOption($version), $versions)
        );
        if (!is_int($selectedVersion) || !isset($versions[$selectedVersion])) {
            return;
        }

        $versionName = $versions[$selectedVersion];
        $versionData = $plugin->getVersion($versionName)["plugin"];
        if ($versionData === null) {
            return;
        }

        $action = yield from self::menu(
            $player,
            Language::translate("forms.actions.title", ["plugin" => $pluginName, "version" => $versionName]),
            Language::translate("forms.actions.content", []),
            [
                new MenuOption(Language::translate("forms.actions.info", [])),
                new MenuOption(Language::translate("forms.actions.install", []))
            ]
        );

        if ($action === 0) {
            yield from self::showInfo($player, $pluginName, $versionName, $plugin, $versionData);
            yield from self::versionsForm($player, $pluginName, $plugin);
            return;
        }

        if ($action === 1) {
            if (!$player->hasPermission("oh-my-pmmp.install")) {
                $player->sendMessage(Language::translate("forms.install.no_permission", []));
                return;
            }

            InstallCommand::installPlugin($player, $pluginName, $versionName);
        }
    }

    private static function showInfo(Player $player, string $pluginName, string $versionName, Plugin $plugin, PluginVersion $version) : Generator
    {
        $api = $version->getSupportedAPI();
        $dependencies = array_map(
            static fn(Dependency $dependency) : string => sprintf(
                "%s v%s (%s)",
                $dependency->getName(),
                $dependency->getVersion(),
                $dependency->isHard() ? "required" : "optional"
            ),
            $version->getDependencies()
        );

        $fields = [
            Language::translate("commands.show.form.name", ["name" => $pluginName]),
            Language::translate("commands.show.form.version", ["version" => $versionName]),
            Language::translate("commands.show.form.versions", ["versions" => implode(", ", $plugin->getVersionsOnly())]),
            Language::translate("commands.show.form.homepage", ["homepage" => $version->getHtmlUrl()]),
            Language::translate("commands.show.form.license", ["license" => $plugin->getLicense()]),
            Language::translate("commands.show.form.download_url", ["download_url" => $version->getArtifactUrl()]),
            Language::translate("commands.show.form.downloads", ["downloads" => (string) $version->getDownloads()]),
            Language::translate("commands.show.form.score", ["score" => (string) $version->getScore()]),
            Language::translate("commands.show.form.description_url", ["description_url" => $version->getDescriptionUrl()]),
            Language::translate("commands.show.form.changelog_url", ["changelog_url" => $version->getChangelogUrl()]),
            Language::translate("commands.show.form.api", [
                "from" => $api->getMinimumSupportedVersion(),
                "to" => $api->getMaximumSupportedVersion()
            ]),
            Language::translate("commands.show.form.deps", []) . implode(", ", $dependencies)
        ];
        $elements = [];
        foreach ($fields as $index => $field) {
            $elements[] = new Label("info_" . $index, $field);
        }

        yield from self::custom($player, $pluginName, $elements);
    }

    /**
     * @return array<string, string[]>
     */
    private static function groupByFirstLetter() : array
    {
        $names = array_keys(PoggitPluginsPool::getPool());
        sort($names, SORT_NATURAL | SORT_FLAG_CASE);

        $groups = [];
        foreach ($names as $name) {
            $group = strtoupper(substr($name, 0, 1));
            $groups[$group][] = $name;
        }

        return $groups;
    }

    /**
     * @param MenuOption[] $options
     */
    private static function menu(Player $player, string $title, string $text, array $options) : Generator
    {
        return yield from Await::promise(static function (Closure $resolve) use ($options, $player, $text, $title) : void {
            $player->sendForm(new MenuForm(
                $title,
                $text,
                $options,
                static function (Player $player, int $selectedOption) use ($resolve) : void {
                    $resolve($selectedOption);
                },
                static function (Player $player) use ($resolve) : void {
                    $resolve(null);
                }
            ));
        });
    }

    /**
     * @param CustomFormElement[] $elements
     */
    private static function custom(Player $player, string $title, array $elements) : Generator
    {
        return yield from Await::promise(static function (Closure $resolve) use ($elements, $player, $title) : void {
            $player->sendForm(new CustomForm(
                $title,
                $elements,
                static function (Player $player, CustomFormResponse $result) use ($resolve) : void {
                    $resolve($result);
                },
                static function (Player $player) use ($resolve) : void {
                    $resolve(null);
                }
            ));
        });
    }
}
