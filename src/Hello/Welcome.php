<?php

declare(strict_types=1);

namespace App\Hello;

use Tkotosz\NoThrow\NoThrow;
use Turnout\Console\Outcome;

/** The greeting, as a line on the command line: `Hello, ada!`. */
final readonly class Welcome
{
    #[NoThrow]
    public function __invoke(HelloInput $input): Outcome
    {
        return Outcome::text("Hello, $input->name!");
    }
}
