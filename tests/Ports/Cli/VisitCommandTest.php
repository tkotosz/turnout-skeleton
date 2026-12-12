<?php

declare(strict_types=1);

namespace App\Tests\Ports\Cli;

use App\Application\Visit\Data\Visitor;
use App\Application\Visit\Visit;
use App\Domain\Greeting;
use App\Domain\InvalidName;
use App\Presentation\Cli\Visit\VisitCommand;
use App\Presentation\Cli\Visit\VisitInput;
use App\Tests\TestContainer;
use App\Tests\TestName;
use PHPUnit\Framework\TestCase;
use Turnout\Console\Outcome;
use Turnout\Pipelines;
use Turnout\Testing\StandIn;

/**
 * A port test: the console command's pipeline run on its input object, a stand-in in place of its
 * use case. It checks the command's own work only: the input read into the use case's command,
 * and each result and error turned into an Outcome (what is printed, the exit code).
 */
final class VisitCommandTest extends TestCase
{
    public function testTheInputIsReadIntoTheVisitor(): void
    {
        $visit = StandIn::giving(new Greeting(TestName::of('ada'), 1));

        self::visit(new VisitInput('ada'), $visit);

        self::assertEquals(new Visitor('ada'), $visit->received());
    }

    public function testTheGreetingIsSaid(): void
    {
        self::assertEquals(
            Outcome::text('Hello, ada! This is your 2nd visit.'),
            self::visit(new VisitInput('ada'), StandIn::giving(new Greeting(TestName::of('ada'), 2))),
        );
    }

    public function testANameRefusedIsAUsageError(): void
    {
        self::assertEquals(
            Outcome::invalid(['name' => '1 to 50 letters']),
            self::visit(new VisitInput('r2d2'), StandIn::giving(new InvalidName('r2d2'))),
        );
    }

    private static function visit(VisitInput $input, StandIn $visit): mixed
    {
        return TestContainer::create()
            ->get(Pipelines::class)
            ->with([Visit::class => $visit])
            ->run(VisitCommand::class, $input);
    }
}
