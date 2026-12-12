<?php

declare(strict_types=1);

namespace App\Application\VisitsOf;

use App\Application\VisitsOf\Component\CheckName;
use App\Application\VisitsOf\Component\FindVisitCount;
use App\Application\VisitsOf\Data\WhoseVisits;
use App\Application\VisitsOf\ReadModel\VisitCount;
use App\Domain\InvalidName;
use Turnout\Pipeline\BrokenPipe;
use Turnout\Pipeline\Pipeline;

/**
 * A use case that only reads: how many times a name has visited, without counting a visit. It
 * reads through a read model of its own (`ReadModel/`), not the store `Visit` changes.
 */
final readonly class VisitsOf
{
    /** @return Pipeline<WhoseVisits, VisitCount, InvalidName|BrokenPipe> */
    public function __invoke(): Pipeline
    {
        return Pipeline::for(WhoseVisits::class, 'Visits of')
            ->pipe(CheckName::class)
            ->pipe(FindVisitCount::class);
    }
}
