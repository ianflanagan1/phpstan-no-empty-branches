<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoEmptyBranches\Tests\data;

use Iterator;
use RuntimeException;

final class Allowed
{
    private function __construct()
    {
    }

    public function branchesThatAct(?int $order): ?int
    {
        if ($order === null) {
            return null;
        } elseif ($order === 1) {
            // A comment beside a statement
            $order = 2;
        } else {
            $order = 3;
        }

        if ($order === 2) {
            {
                $order = 4;
            }
        }

        if ($order === 4) {
            ;
            {
            }
            $order = 5;
        }

        try {
            return random_int(1, $order);
        } catch (RuntimeException) {
            return null;
        }
    }

    public function anEmptyFunction(): void
    {
    }

    /**
     * @param Iterator<int, int> $items
     */
    public function emptyLoops(Iterator $items): void
    {
        while ($items->valid()) {
        }

        do {
        } while ($items->valid());

        for ($i = 0; $i < 3; $i++) {
        }

        foreach ($items as $item) {
        }
    }

    public function anEmptyTryOrFinallyOrCase(int $count): void
    {
        try {
        } finally {
        }

        switch ($count) {
            case 1:
            default:
        }
    }

    public function outputOnly(bool $isPaid): void
    {
        if ($isPaid) {
            ?>paid<?php
        }
    }
}

declare(ticks=1) {
}
