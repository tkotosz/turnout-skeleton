<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\Domain\Visits;
use App\Tests\TestName;
use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;

/**
 * Shared steps: the visits counted so far, set up and checked through the `Visits` adapter (the
 * in-memory one, in TestContainer). Steps more than one feature uses live in a shared context
 * like this one, named after what it sets up; the steps of one use case live in its own context.
 */
final class VisitsContext implements Context
{
    public function __construct(private readonly Visits $visits)
    {
    }

    #[Given(':name has visited :times times')]
    public function hasVisited(string $name, int $times): void
    {
        for ($visit = 1; $visit <= $times; $visit++) {
            $this->visits->count(TestName::of($name));
        }
    }
}
