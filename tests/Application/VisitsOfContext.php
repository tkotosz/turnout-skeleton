<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\Application\VisitsOf\Data\WhoseVisits;
use App\Application\VisitsOf\ReadModel\VisitCount;
use App\Application\VisitsOf\VisitsOf;
use App\Domain\InvalidName;
use Behat\Behat\Context\Context;
use Behat\Step\Then;
use Behat\Step\When;
use Turnout\Pipelines;
use Webmozart\Assert\Assert;

/** The use case VisitsOf: run on its command, its answer checked from what it gave (`LastResult`). */
final class VisitsOfContext implements Context
{
    /** @param Pipelines $pipelines runs a use case, its steps made as the kernel makes them */
    public function __construct(private readonly Pipelines $pipelines, private readonly LastResult $lastResult)
    {
    }

    #[When('someone asks how many times :name has visited')]
    public function someoneAsks(string $name): void
    {
        $this->lastResult->value = $this->pipelines->run(VisitsOf::class, new WhoseVisits($name));
    }

    #[Then('they are told :name has visited :visits times')]
    public function theyAreTold(string $name, int $visits): void
    {
        Assert::natural($visits);
        Assert::eq($this->lastResult->value, new VisitCount($name, $visits));
    }

    #[Then('the question is refused: :name is not a name')]
    public function theQuestionIsRefused(string $name): void
    {
        Assert::eq($this->lastResult->value, new InvalidName($name));
    }
}
