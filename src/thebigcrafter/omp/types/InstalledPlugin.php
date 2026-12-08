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

namespace thebigcrafter\omp\types;

final class InstalledPlugin
{
    public function __construct(
        private readonly string $installedVersion,
        private readonly ?string $availableVersion
    ) {}

    public function getInstalledVersion() : string
    {
        return $this->installedVersion;
    }

    public function getAvailableVersion() : ?string
    {
        return $this->availableVersion;
    }
}
