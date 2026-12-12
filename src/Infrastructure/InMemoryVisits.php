<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Application\VisitsOf\ReadModel\VisitCount;
use App\Application\VisitsOf\ReadModel\VisitCounts;
use App\Domain\VisitorName;
use App\Domain\Visits;

/**
 * Visits counted in memory, and read from there (the read model of `VisitsOf`): for the
 * application's tests, which the contract tests keep honest.
 */
final class InMemoryVisits implements Visits, VisitCounts
{
    /** @var array<string, int<1, max>> visits by name */
    private array $counts = [];

    public function count(VisitorName $name): int
    {
        return $this->counts[$name->asString()] = ($this->counts[$name->asString()] ?? 0) + 1;
    }

    public function of(VisitorName $name): VisitCount
    {
        return new VisitCount($name->asString(), $this->counts[$name->asString()] ?? 0);
    }
}
