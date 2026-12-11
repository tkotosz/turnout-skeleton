<?php

declare(strict_types=1);

namespace App\Tests\Ports\Cli;

use App\Domain\Visits;
use App\Infrastructure\InMemoryVisits;
use App\Presentation\Cli\Visit\VisitCommand;
use App\Presentation\Cli\Visit\VisitInput;
use PHPUnit\Framework\TestCase;
use Tkotosz\Container\Container;
use Turnout\Console\Outcome;

/**
 * A port test: the console command's pipeline run on its input object, the use case behind it as
 * it is, on the in-memory adapters. It checks the translation only: the input read into the
 * command, the result and each error turned into an Outcome (what is printed, the exit code).
 */
final class VisitCommandTest extends TestCase
{
    public function testTheGreetingIsSaid(): void
    {
        self::assertEquals(Outcome::text('Hello, ada! This is your 1st visit.'), self::visit(new VisitInput('ada')));
    }

    public function testANameRefusedIsAUsageError(): void
    {
        self::assertEquals(Outcome::invalid(['name' => '1 to 50 letters']), self::visit(new VisitInput('r2d2')));
    }

    private static function visit(VisitInput $input): Outcome
    {
        $container = new Container([Visits::class => new InMemoryVisits()]);

        return new VisitCommand()()->resolve($container->get(...))->run($input);
    }
}
