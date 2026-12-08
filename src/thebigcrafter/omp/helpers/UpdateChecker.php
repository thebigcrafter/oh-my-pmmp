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

namespace thebigcrafter\omp\helpers;

use thebigcrafter\omp\OhMyPMMP;
use thebigcrafter\omp\tasks\CheckForUpdates;

class UpdateChecker
{
    /** Init a update checker */
    public static function init(OhMyPMMP $plugin) : void
    {
        $autoUpdate = $plugin->getConfig()->get("autoUpdate", false) === true;
        $plugin->getServer()->getAsyncPool()->submitTask(new CheckForUpdates(
            $plugin->getDescription()->getName(),
            $plugin->getDescription()->getVersion(),
            $plugin->getServer()->getApiVersion(),
            $autoUpdate,
            $autoUpdate ? $plugin->getInstalledPharPath() : null
        ));
    }
}
