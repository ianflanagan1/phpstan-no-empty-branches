<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoEmptyBranches\Tests\data;

trait UsedByAClass
{
    public function settle(bool $isPaid): void
    {
        if ($isPaid) {
        }
    }
}
