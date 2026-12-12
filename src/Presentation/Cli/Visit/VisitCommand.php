<?php

declare(strict_types=1);

namespace App\Presentation\Cli\Visit;

use App\Application\Visit\Visit;
use App\Presentation\Cli\Answer\ReportInvalidName;
use Turnout\Console\Command;
use Turnout\Console\Outcome;
use Turnout\Console\SomethingBroke;
use Turnout\Pipeline\Pipeline;

/**
 * `app:visit <name>`: the visitor read from the command line, the use case run, the greeting said;
 * a name refused (exit code 2). It makes its pipeline (`__invoke()`), every error answered with an
 * Outcome; `Cli` lists it.
 */
#[Command('app:visit', 'Counts a visit and greets the visitor')]
final readonly class VisitCommand
{
    /** @return Pipeline<VisitInput, Outcome, never> */
    public function __invoke(): Pipeline
    {
        return Pipeline::for(VisitInput::class, 'Visit command')
            ->pipe(ToVisitor::class)
            ->pipe(Visit::class)
            ->pipe(SayGreeting::class)
            ->pipeError(ReportInvalidName::class)
            ->pipeError(SomethingBroke::class);
    }
}
