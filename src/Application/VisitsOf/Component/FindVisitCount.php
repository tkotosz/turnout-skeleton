<?php

declare(strict_types=1);

namespace App\Application\VisitsOf\Component;

use App\Application\VisitsOf\ReadModel\VisitCount;
use App\Application\VisitsOf\ReadModel\VisitCounts;
use App\Domain\VisitorName;

/** How many times the name has visited, read from the read model. The store can be down: that throws. */
final readonly class FindVisitCount
{
    public function __construct(private VisitCounts $counts)
    {
    }

    public function __invoke(VisitorName $name): VisitCount
    {
        return $this->counts->of($name);
    }
}
