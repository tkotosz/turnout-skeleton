<?php

declare(strict_types=1);

namespace App\Tests\Application;

use App\Application\Visit\Data\Visitor;
use App\Application\Visit\Error\InvalidName;
use App\Application\Visit\Visit;
use App\Domain\Greeting;
use App\Domain\Visits;
use Behat\Behat\Context\Context;
use Behat\Step\Given;
use Behat\Step\Then;
use Behat\Step\When;
use Tkotosz\Container\Container;
use Turnout\Pipeline\DomainError;
use Turnout\Pipeline\Pipeline;
use Webmozart\Assert\Assert;

/**
 * The application tests (Behat, `application` suite): the scenarios of features/ run through the
 * use cases, given their commands, on the application's own container with the in-memory
 * adapters (TestContainer). No request, no console: what the application decides, on its own.
 *
 * Behat makes the container, and this context, anew for each scenario, and gives the context and
 * each step the services they name by type: a step asks for the use case it runs, or the
 * adapter it sets up. Every step is defined here, in this context; checks use webmozart/assert
 * (PHPUnit's assertions fail outside its runner).
 */
final class ApplicationContext implements Context
{
    /** what the last use case gave: its value or its domain error */
    private mixed $result = null;

    /** @param Container $container makes the steps of the use cases run */
    public function __construct(private readonly Container $container)
    {
    }

    #[Given(':name has visited :times times')]
    public function hasVisited(string $name, int $times, Visits $visits): void
    {
        Assert::stringNotEmpty($name);
        for ($visit = 1; $visit <= $times; $visit++) {
            $visits->count($name);
        }
    }

    #[When(':name visits')]
    public function visits(string $name, Visit $visit): void
    {
        $this->result = $this->run($visit(), new Visitor($name));
    }

    #[Then(':name is greeted with :greeting')]
    public function isGreetedWith(string $name, string $greeting): void
    {
        Assert::isInstanceOf($this->result, Greeting::class);
        Assert::same($this->result->name, $name);
        Assert::same($this->result->text(), $greeting);
    }

    #[Then('the visit is refused: :name is not a name')]
    public function theVisitIsRefused(string $name): void
    {
        Assert::eq($this->result, new InvalidName($name));
    }

    #[Then('no visit is counted for :name')]
    public function noVisitIsCountedFor(string $name, Visits $visits): void
    {
        Assert::stringNotEmpty($name);
        Assert::same($visits->count($name), 1, 'this is the first visit counted');
    }

    /**
     * A use case's pipeline, its steps made by the container, run on a command.
     *
     * @template TIn of object
     * @template TOut
     * @template TErr of DomainError
     * @param Pipeline<TIn, TOut, TErr> $pipeline
     * @param TIn $command
     * @return TOut|TErr
     */
    private function run(Pipeline $pipeline, object $command): mixed
    {
        return $pipeline->resolve($this->container->get(...))($command);
    }
}
