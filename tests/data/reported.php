<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoEmptyBranches\Tests\data;

use InvalidArgumentException;
use PhpParser\Error as ParserError;
use Throwable;

final class Reported
{
    public function ifs(?int $order, bool $isPaid): int
    {
        if ($order === null) {
        }

        if ($isPaid) {
            // Nothing to do
        } else {
            return 1;
        }

        if ($isPaid) {
            ;
        }

        if ($isPaid);

        if ($isPaid) {
            {
                /* nested */
            }
        }

        if ($isPaid):
        endif;

        return 2;
    }

    public function others(int $count): int
    {
        if ($count === 1) {
            return 1;
        } elseif ($count === 2) {
            return 2;
        } elseif ($count === 3) {
            // Three is fine
        } elseif ($count === 4) {
        } else {
            # So is the rest
        }

        if ($count === 5) {
            return 5;
        } else if ($count === 6) {
        }

        return 0;
    }

    public function catches(): int
    {
        try {
            return random_int(1, 6);
        } catch (InvalidArgumentException | ParserError) {
        } catch (Throwable $e) {
            // Can't happen
        } finally {
        }

        return 0;
    }
}

$inAClosure = static function (bool $isPaid): void {
    if ($isPaid) {
    }
};

foreach ([true, false] as $isPaid) {
    if ($isPaid) {
    }
}
