<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\Domain\Visits;
use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Webmozart\Assert\Assert;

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
        Assert::stringNotEmpty($name);
        for ($visit = 1; $visit <= $times; $visit++) {
            $this->visits->count($name);
        }
    }

    #[Then('no visit is counted for :name')]
    public function noVisitIsCountedFor(string $name): void
    {
        Assert::stringNotEmpty($name);
        Assert::same($this->visits->count($name), 1, 'this is the first visit counted');
    }
}
