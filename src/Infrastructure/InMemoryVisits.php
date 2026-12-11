<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Domain\Visits;

/** Visits counted in memory: for the application's tests, which the contract tests keep honest. */
final class InMemoryVisits implements Visits
{
    /** @var array<string, int<1, max>> visits by name */
    private array $counts = [];

    public function count(string $name): int
    {
        return $this->counts[$name] = ($this->counts[$name] ?? 0) + 1;
    }
}
