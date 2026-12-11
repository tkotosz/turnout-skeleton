<?php

declare(strict_types=1);

namespace App\Presentation\Cli\Visit;

use App\Application\Visit\Error\InvalidName;
use Tkotosz\NoThrow\NoThrow;
use Turnout\Console\Outcome;

/** The name is not 1 to 50 letters: a usage error (exit code 2). */
final readonly class ReportInvalidName
{
    #[NoThrow]
    public function __invoke(InvalidName $invalid): Outcome
    {
        return Outcome::invalid(['name' => '1 to 50 letters']);
    }
}
