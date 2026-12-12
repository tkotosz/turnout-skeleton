<?php

declare(strict_types=1);

namespace App\Tests\Ports\Cli;

use App\Application\VisitsOf\Data\WhoseVisits;
use App\Application\VisitsOf\ReadModel\VisitCount;
use App\Application\VisitsOf\VisitsOf;
use App\Domain\InvalidName;
use App\Presentation\Cli\VisitsOf\VisitsOfCommand;
use App\Presentation\Cli\VisitsOf\VisitsOfInput;
use App\Tests\TestContainer;
use PHPUnit\Framework\TestCase;
use Turnout\Console\Outcome;
use Turnout\Pipelines;
use Turnout\Testing\StandIn;

/**
 * A port test: `app:visits <name>` run on its input object, a stand-in in place of its use case.
 * It checks the command's own work only: the input read into the command, each Outcome.
 */
final class VisitsOfCommandTest extends TestCase
{
    public function testTheInputIsReadIntoTheCommand(): void
    {
        $visitsOf = StandIn::giving(new VisitCount('ada', 3));

        self::ask(new VisitsOfInput('ada'), $visitsOf);

        self::assertEquals(new WhoseVisits('ada'), $visitsOf->received());
    }

    public function testTheCountIsSaid(): void
    {
        self::assertEquals(
            Outcome::text('ada has visited 3 times.'),
            self::ask(new VisitsOfInput('ada'), StandIn::giving(new VisitCount('ada', 3))),
        );
        self::assertEquals(
            Outcome::text('ada has visited 1 time.'),
            self::ask(new VisitsOfInput('ada'), StandIn::giving(new VisitCount('ada', 1))),
        );
    }

    public function testANameRefusedIsAUsageError(): void
    {
        self::assertEquals(
            Outcome::invalid(['name' => '1 to 50 letters']),
            self::ask(new VisitsOfInput('r2d2'), StandIn::giving(new InvalidName('r2d2'))),
        );
    }

    private static function ask(VisitsOfInput $input, StandIn $visitsOf): mixed
    {
        return TestContainer::create()
            ->get(Pipelines::class)
            ->with([VisitsOf::class => $visitsOf])
            ->run(VisitsOfCommand::class, $input);
    }
}
