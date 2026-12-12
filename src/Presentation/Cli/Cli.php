<?php

declare(strict_types=1);

namespace App\Presentation\Cli;

use App\Presentation\Cli\Visit\VisitCommand;
use App\Presentation\Cli\VisitsOf\VisitsOfCommand;
use Turnout\Console\Commands;

/** The console commands `vendor/bin/turnout` lists beside its own: each a class making its pipeline, listed by hand. */
final readonly class Cli implements Commands
{
    public function commands(): array
    {
        return [
            VisitCommand::class,
            VisitsOfCommand::class,
        ];
    }
}
