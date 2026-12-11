<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\Application\Visit\Data\Visitor;
use App\Application\Visit\Error\InvalidName;
use App\Application\Visit\Visit;
use App\Domain\Greeting;
use Behat\Behat\Context\Context;
use Behat\Step\Then;
use Behat\Step\When;
use Turnout\Pipelines;
use Webmozart\Assert\Assert;

/**
 * The steps of the Visit use case (features/visit.feature): the `When` that runs it, named by
 * class as a pipeline names it, and the `Then`s about what it answered. Its result goes to the
 * scenario's LastResult, so a shared context can check it too.
 */
final class VisitContext implements Context
{
    /** @param Pipelines $pipelines runs a use case, its steps made as the kernel makes them */
    public function __construct(private readonly Pipelines $pipelines, private readonly LastResult $lastResult)
    {
    }

    #[When(':name visits')]
    public function visits(string $name): void
    {
        $this->lastResult->value = $this->pipelines->run(Visit::class, new Visitor($name));
    }

    #[Then(':name is greeted with :greeting')]
    public function isGreetedWith(string $name, string $greeting): void
    {
        $greeted = $this->lastResult->value;
        Assert::isInstanceOf($greeted, Greeting::class);
        Assert::same($greeted->name, $name);
        Assert::same($greeted->text(), $greeting);
    }

    #[Then('the visit is refused: :name is not a name')]
    public function theVisitIsRefused(string $name): void
    {
        Assert::eq($this->lastResult->value, new InvalidName($name));
    }
}
