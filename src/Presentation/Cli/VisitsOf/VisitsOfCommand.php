<?php

declare(strict_types=1);

namespace App\Presentation\Cli\VisitsOf;

use App\Application\VisitsOf\VisitsOf;
use App\Presentation\Cli\Answer\ReportInvalidName;
use Turnout\Console\Command;
use Turnout\Console\Outcome;
use Turnout\Console\SomethingBroke;
use Turnout\Pipeline\Pipeline;

/**
 * `app:visits <name>`: the name read from the command line, the use case run, how many visits
 * said (none counted by asking); a name refused (exit code 2), as a visit's is.
 */
#[Command('app:visits', 'Tells how many times a name has visited')]
final readonly class VisitsOfCommand
{
    /** @return Pipeline<VisitsOfInput, Outcome, never> */
    public function __invoke(): Pipeline
    {
        return Pipeline::for(VisitsOfInput::class, 'Visits of command')
            ->pipe(ToWhoseVisits::class)
            ->pipe(VisitsOf::class)
            ->pipe(SayVisitCount::class)
            ->pipeError(ReportInvalidName::class)
            ->pipeError(SomethingBroke::class);
    }
}
