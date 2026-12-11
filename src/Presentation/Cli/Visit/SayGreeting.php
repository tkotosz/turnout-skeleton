<?php

declare(strict_types=1);

namespace App\Presentation\Cli\Visit;

use App\Domain\Greeting;
use Tkotosz\NoThrow\NoThrow;
use Turnout\Console\Outcome;

/** The greeting, as a line: `Hello, ada! This is your 3rd visit.` */
final readonly class SayGreeting
{
    #[NoThrow]
    public function __invoke(Greeting $greeting): Outcome
    {
        return Outcome::text($greeting->text());
    }
}
