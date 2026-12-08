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

use function array_map;
use function implode;

class API {
    public function __construct(private readonly string $from, private readonly string $to) {}

    public function getMinimumSupportedVersion() : string {
        return $this->from;
    }

    public function getMaximumSupportedVersion() : string {
        return $this->to;
    }

    /**
     * @param API[] $ranges
     */
    public static function formatRanges(array $ranges) : string {
        return implode(", ", array_map(
            static fn(API $range) : string => $range->getMinimumSupportedVersion() . " -> " . $range->getMaximumSupportedVersion(),
            $ranges
        ));
    }
}
